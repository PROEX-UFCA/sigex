WITH projetos_curricularizados AS (
    SELECT DISTINCT
        p.id_projeto,
        t.id_turma,
        t.data_inicio::date AS data_inicio,
        t.data_fim::date AS data_fim
    FROM projetos.projeto p
    INNER JOIN extensao.atividade a
        ON a.id_projeto = p.id_projeto
    INNER JOIN extensao.turma_atividade ta
        ON ta.id_atividade = a.id_atividade
    INNER JOIN ensino.turma t
        ON t.id_turma = ta.id_turma
    WHERE
        p.id_tipo_situacao_projeto IN (105, 103)
        AND p.ano > 2020
        AND p.titulo !~* '(^|[^[:alnum:]_])test[[:alnum:]_]*([^[:alnum:]_]|$)'
        AND p.titulo !~* '(^|[^[:alnum:]_])EXTENSÃO_TESTE[[:alnum:]_]*([^[:alnum:]_]|$)'
        AND UPPER(TRIM(p.titulo)) !~ '^A+$'
        AND UPPER(TRIM(p.titulo)) !~ '^J+$'
        AND p.id_tipo_projeto = 3
        AND p.ativo = TRUE
),


alunos_turma AS (
    SELECT DISTINCT
        t.id_turma,
        mc.id_discente,
        d.id_pessoa
    FROM ensino.turma t
    INNER JOIN ensino.situacao_turma st
        ON t.id_situacao_turma = st.id_situacao_turma
    INNER JOIN ensino.matricula_componente mc
        ON t.id_turma = mc.id_turma
    INNER JOIN ensino.situacao_matricula sm
        ON mc.id_situacao_matricula = sm.id_situacao_matricula
    INNER JOIN public.discente d
        ON d.id_discente = mc.id_discente
    INNER JOIN extensao.turma_atividade ta
        ON ta.id_turma = t.id_turma
    WHERE
        st.id_situacao_turma IN (1, 2, 3)
        AND sm.matricula_valida_no_semestre = TRUE
),


membros_discentes AS (
    SELECT DISTINCT ON (p.id_projeto, pc.id_turma, mp.id_pessoa)
        p.id_projeto,
        p2.id_pessoa,
        p2.nome_ascii,
        p2.sexo,
        -- DATAS DA TURMA EM QUE O DISCENTE ESTÁ MATRICULADO
        pc.data_inicio AS data_inicio,
        pc.data_fim AS data_fim,
        CASE
            WHEN pc.data_fim < CURRENT_DATE
                THEN 'FINALIZADO'
            ELSE 'ATIVO'
        END AS status,
        cm.descricao AS tipo_membro,
        fm.descricao AS categoria_membro
    FROM projetos.membro_projeto mp
    -- TURMAS VINCULADAS AO PROJETO
    INNER JOIN projetos_curricularizados pc
        ON pc.id_projeto = mp.id_projeto
    -- VERIFICA SE O MEMBRO ESTÁ MATRICULADO EXATAMENTE NAQUELA TURMA
    INNER JOIN alunos_turma at
        ON at.id_turma = pc.id_turma
        AND at.id_pessoa = mp.id_pessoa
    INNER JOIN projetos.projeto p
        ON p.id_projeto = mp.id_projeto
    LEFT JOIN projetos.categoria_membro cm
        ON cm.id_categoria_membro = mp.id_categoria_membro
    LEFT JOIN projetos.funcao_membro fm
        ON fm.id_funcao_membro = mp.id_funcao_membro
    LEFT JOIN comum.pessoa p2
        ON p2.id_pessoa = mp.id_pessoa
    WHERE
        mp.id_categoria_membro = 2
        AND fm.id_funcao_membro IN (105, 106, 99)
    ORDER BY
        p.id_projeto,
        pc.id_turma,
        mp.id_pessoa,
        mp.data_fim DESC NULLS LAST
)


SELECT *
FROM membros_discentes


