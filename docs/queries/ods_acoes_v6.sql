SELECT p.id_projeto, odsp.id_objetivo_desenvolvimento_sustentavel + 1 AS ods
FROM projetos.objetivo_desenvolvimento_sustentavel_projeto odsp
LEFT JOIN projetos.projeto p ON p.id_projeto = odsp.id_projeto 
WHERE
    p.id_tipo_situacao_projeto IN (105, 103)
    AND p.ano > 2020
    AND p.titulo !~* '(^|[^[:alnum:]_])test[[:alnum:]_]*([^[:alnum:]_]|$)'
    AND p.titulo !~* '(^|[^[:alnum:]_])EXTENSÃO_TESTE[[:alnum:]_]*([^[:alnum:]_]|$)'
    AND UPPER(TRIM(p.titulo)) !~ '^A+$'
    AND UPPER(TRIM(p.titulo)) !~ '^J+$'
    AND p.id_tipo_projeto = 3
    AND p.ativo = TRUE