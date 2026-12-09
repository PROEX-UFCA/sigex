@extends('templates.template')

@section('styles')
@endsection
@section('content')
@php
    $userId = (string) auth()->user()->uuid;
    
    $isEquipe = $action->equipe->contains(function ($membro) use ($userId) {
        return trim((string) $membro->id_usuario) === $userId;
    });
    
    $isCoordinator = $action->equipe->contains(function ($membro) use ($userId) {
        $isSameUser = trim((string) $membro->id_usuario) === $userId;
        $categoria = trim(strtoupper($membro->categoria_membro));
        
        $validCategories = [
            'COORDENADOR(A)', 
            'COORDENADOR(A) ADJUNTO(A)', 
        ];
        
        return $isSameUser && in_array($categoria, $validCategories);
    });

    $canEditImages = auth()->user()->can('editar_imagens') && $isCoordinator;
    $canAddAgenda = auth()->user()->can('adicionar_agenda') && $isCoordinator;
    $canEditAgenda = auth()->user()->can('editar_agenda') && $isCoordinator;
    $canRemoveAgenda = auth()->user()->can('remover_agenda') && $isCoordinator;
@endphp
<div class="page-body row">  
  <div class="container-xl">
    <div class="row g-5">
      <div class="col-12 col-md-3 col-lg-2">

        <div class="sticky-top" style="top: 1rem; z-index: 1020;"> 
          <a href="{{ url()->previous() }}" class="btn w-100 mb-3">
            Voltar página
          </a>
        </div>

        <div class="sticky-top" style="top: 4rem;"> 
            <div class="nav flex-column nav-pills " id="v-tabs" role="tablist" aria-orientation="vertical">
              <button class="nav-link text-start active" id="acao-tab" data-bs-toggle="tab" data-bs-target="#acao-pane" type="button" role="tab" aria-selected="true">
                <i class="ti ti-info-circle me-2"></i>Ação
              </button>
              <button class="nav-link text-start" id="imagem-destaque-tab" data-bs-toggle="tab" data-bs-target="#imagem-destaque-pane" type="button" role="tab" aria-selected="false">
                <i class="ti ti-photo me-2"></i>Capa
              </button>
              <button class="nav-link text-start" id="galeria-tab" data-bs-toggle="tab" data-bs-target="#galeria-pane" type="button" role="tab" aFria-selected="false">
                <i class="ti ti-library-photo me-2"></i>Galeria
              </button>
              <button class="nav-link text-start" id="membros-tab" data-bs-toggle="tab" data-bs-target="#membros-pane" type="button" role="tab" aria-selected="false">
                <i class="ti ti-users me-2"></i>Equipe
              </button>
              <button class="nav-link text-start" id="cronograma-externo-tab" data-bs-toggle="tab" data-bs-target="#cronograma-externo-pane" type="button" role="tab" aria-selected="false">
                <i class="ti ti-calendar me-2"></i>Cronograma
              </button>
              @if($isEquipe)
              <button class="nav-link text-start" id="agenda-interna-tab" data-bs-toggle="tab" data-bs-target="#agenda-interna-pane" type="button" role="tab" aria-selected="false">
                <i class="ti ti-notebook me-2"></i>Agenda
              </button>
              @endif
              @if($isCoordinator)
              <button class="nav-link text-start" id="parcerias-tab" data-bs-toggle="tab" data-bs-target="#parcerias-pane" type="button" role="tab" aria-selected="false">
                <i class="ti ti-world-heart me-2"></i>Parcerias
              </button>
              @endif
            </div>
          </div>
        </div>
          
        <div class="col-12 col-md-9">
          <div class="tab-content" id="v-tabs-content">
            
            <div class="tab-pane fade show active" id="acao-pane" role="tabpanel" tabindex="0">
              <div class="card card-lg mb-3">
                <div class="card-body p-5">
                  <div class="markdown mb-6">
                    <h1>{{$action->titulo}}</h1>
                    
                    <p class="p-0 fw-bold text-cyan">Resumo da ação:</p>
                    <div class="card mb-5 p-0 px-5 overflow-hidden line-clamp-3 [&>*]:!m-0 [&>*]:!p-0 [&>p]:!mb-1">
                      {!! $action->resumo !!}
                    </div>

                    <h4 class="text-cyan mb-3 border-bottom pb-2">Informações Gerais</h4>
                    <div class="datagrid mb-5">
                      <div class="datagrid-item">
                        <div class="datagrid-title">Id do projeto</div>
                        <div class="datagrid-content">{{$action->id_projeto}}</div>
                      </div>
                      <div class="datagrid-item">
                        <div class="datagrid-title">Ano</div>
                        <div class="datagrid-content">{{$action->ano}}</div>
                      </div>
                      <div class="datagrid-item">
                        <div class="datagrid-title">Situação</div>
                        <div class="datagrid-content">
                          <span class="status status-azure" style="font-size: 12px;">{{$action->situacao}}</span>
                        </div>
                      </div>
                      <div class="datagrid-item">
                        <div class="datagrid-title">Tipo da ação</div>
                        <div class="datagrid-content">{{$action->tipo_acao}}</div>
                      </div>
                      <div class="datagrid-item">
                        <div class="datagrid-title">Área temática</div>
                        <div class="datagrid-content">{{$action->area_tematica}}</div>
                      </div>
                      <div class="datagrid-item">
                        <div class="datagrid-title">Centro/Departamento</div>
                        <div class="datagrid-content">{{$action->centro_departamento_sigla}}</div>
                      </div>
                      <div class="datagrid-item">
                        <div class="datagrid-title">Palavras chave</div>
                        <div class="datagrid-content">{{$action->palavras_chave}}</div>
                      </div>
                    </div>

                    <h4 class="text-cyan mb-3 border-bottom pb-2">Datas e Prazos</h4>
                    <div class="datagrid mb-5">
                      <div class="datagrid-item">
                        <div class="datagrid-title">Data de cadastro</div>
                        <div class="datagrid-content">{{$action->data_cadastro ? \Carbon\Carbon::parse($action->data_cadastro)->format('d/m/Y') : '/'}}</div>
                      </div>
                      <div class="datagrid-item">
                        <div class="datagrid-title">Data de início</div>
                        <div class="datagrid-content">{{$action->data_inicio ? \Carbon\Carbon::parse($action->data_inicio)->format('d/m/Y') : '-' }}</div>
                      </div>
                      <div class="datagrid-item">
                        <div class="datagrid-title">Data do fim</div>
                        <div class="datagrid-content">{{$action->data_fim ? \Carbon\Carbon::parse($action->data_fim)->format('d/m/Y') : '-' }}</div>
                      </div>
                      <div class="datagrid-item">
                        <div class="datagrid-title">Última atualização</div>
                        <div class="datagrid-content">{{$action->data_atualizacao ? \Carbon\Carbon::parse($action->data_atualizacao)->format('d/m/Y') : '-' }}</div>
                      </div>
                    </div>

                    <h4 class="text-cyan mb-3 border-bottom pb-2">Recursos e Financiamento</h4>
                    <div class="datagrid mb-3">
                      <div class="datagrid-item">
                        <div class="datagrid-title">Modalidade/Edital</div>
                        <div class="datagrid-content">{{$action->modalidade_edital}}</div>
                      </div>
                      <div class="datagrid-item">
                        <div class="datagrid-title">Financiamento interno?</div>
                        <div class="datagrid-content">{{$action->financiamento_interno}}</div>
                      </div>
                      <div class="datagrid-item">
                        <div class="datagrid-title">Financiamento externo?</div>
                        <div class="datagrid-content">{{$action->financiamento_externo}}</div>
                      </div>
                      <div class="datagrid-item">
                        <div class="datagrid-title">Bolsas solicitadas</div>
                        <div class="datagrid-content">{{$action->bolsas_solicitadas}}</div>
                      </div>
                      <div class="datagrid-item">
                        <div class="datagrid-title">Bolsas concedidas</div>
                        <div class="datagrid-content">{{$action->bolsas_concedidas}}</div>
                      </div>
                    </div>

                  </div>
                  
                  <h4 class="text-cyan mb-3 border-bottom pb-2">Objetivos de Desenvolvimento Sustentável</h3>
                  <div class="card-body">
                    @if(!empty($action->ods))
                      @php
                        $odsArray = array_map('trim', explode(';', $action->ods));
                    @endphp

                      <div class="w-100 w-lg-75 mx-auto">
                        <div class="row row-cols-3 row-cols-md-6 g-1 justify-content-center align-items-center p-2 shadow-sm">
                          
                          @for ($i = 1; $i <= 17; $i++)
                            @php
                              $isActive = in_array((string)$i, $odsArray);
                              $imgName = $isActive ? "{$i}.png" : "{$i}_light.png";
                            @endphp
                            
                            <div class="col">
                              <img 
                                src="https://sig.ufca.edu.br/sigaa/img/ODS/{{ $imgName }}" 
                                class="img-fluid w-100" 
                                alt="ODS {{ $i }}"
                                title="ODS {{ $i }}"
                              >
                            </div>
                          @endfor
                            <div class="col">
                              <img 
                                src="https://sig.ufca.edu.br/sigaa/img/ODS/ods_.png" 
                                class="img-fluid w-100" 
                                alt="Logo ODS Geral"
                              >
                            </div>

                        </div>
                      </div>

                    @else
                      <div class="alert alert-info mb-0">
                        Nenhum ODS vinculado a esta ação no momento.
                      </div>
                    @endif
                  </div>

                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="imagem-destaque-pane" role="tabpanel" tabindex="0">
              <div class="card card-lg mb-3">
                <div class="card-body p-5">
                  <div class="d-flex align-items-center flex-wrap justify-content-between mb-2">
                    <h3 class="m-0">Capa Ilustrativa da Ação</h3>
                    @if($canEditImages)
                    <div>
                      <button class="btn" data-bs-toggle="offcanvas" data-bs-target="#modal-add-imagem-destaque"
                        aria-controls="offcanvasExample">
                        Inserir
                      </button>
                      <x-modal.offcanvas route="{{ route('actions.addBanner', $action->id) }}" id="modal-add-imagem-destaque"
                      class="offcanvas-end" title="Adicionar imagem">
                        <x-slot:content>
                          <div class="text-start">
                            <label for="imagem-destaque" class="form-label fw-bold">Anexe uma imagem que será a capa do seu projeto no portal.</label>
                            <div class="input-group">
                              <input type="file" class="form-control" id="imagem-destaque" name="imagem-destaque" accept=".jpg,.png,.jpeg,.webp">
                            </div>
                            <div>
                              <p class="text-muted mt-3 border-start border-3 border-info ps-3">
                                O texto alternativo é essencial para que usuários com deficiencias visuais possam também entender o que a imagem diz sobre seu projeto. Inserir essa descrição garante que leitores de tela possam indicar à pessoa o que está sendo representado.
                              </p>
                              <label for="alt_capa" class="form-label fw-bold mt-3">Texto Alternativo (Recurso de Acessibilidade)</label>
                              <input type="text" class="form-control" id="alt_capa" name="alt_capa" placeholder="Ex: Fotografia de estudantes em sala de aula...">
                            </div>
                            <small class="text-muted mt-1 d-block italic">Formatos aceitos: JPG, PNG ou WEBP.</small>
                            <small class="text-muted mt-1 d-block italic">Tamanho máximo: 2MB</small>
                          </div>
                        </x-slot:content>
                      </x-modal.offcanvas>
  
                      @if($action->img)
                      <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-trigger="hover" title="Remover capa">
                        <button type="button" class="btn btn-sm btn-danger py-2 px-2" data-bs-toggle="modal" data-bs-target="#modal-delete-capa">
                          <i class="ti ti-trash"></i>
                        </button>
                      </span>
  
                      <div class="modal fade" id="modal-delete-capa" tabindex="-1" aria-labelledby="modalLabelDeleteCapa" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                              <h5 class="modal-title" id="modalLabelDeleteCapa">Confirmar Exclusão</h5>
                              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-start text-wrap">
                              Tem certeza que deseja remover a capa ilustrativa desta ação?<br><br>
                              <span class="text-muted small">Esta ação removerá a imagem atual e o projeto voltará a exibir a imagem padrão no portal.</span>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                              <form action="{{ route('actions.deleteBanner', $action->id) }}" method="POST" class="m-0 p-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Sim, remover capa</button>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>
                      @endif
                    </div>

                    <div>
                      <p class="text-muted mt-3 border-start border-3 border-info ps-3">
                        A imagem escolhida será a capa da ação no portal SIGEX. Certifique-se de inserir uma imagem com o formato "paisagem" para uma melhor visualização.
                      </p>
                    </div>
                    @endif
                </div>
                  @if ($action->img)
                  <p><img src="{{ asset('storage/' . $action->img) }}" alt="{{ $action->alt_capa }}" style="max-height: 300px; object-fit: cover;"></p>

                  <div class="d-flex align-items-center gap-2 mt-3">
                    <p class="mb-0 me-2"><strong>Texto alternativo: </strong>{{ $action->alt_capa ?? 'Sem texto alternativo' }}</p>
                    
                    @if($canEditImages)
                      <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2" data-bs-toggle="modal" data-bs-target="#modal-edit-capa-alt" title="Editar texto alternativo">
                        <i class="ti ti-pencil"></i>
                      </button>

                      <div class="modal fade" id="modal-edit-capa-alt" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-sm">
                          <div class="modal-content">
                            <form action="{{ route('actions.updateBannerAlt', $action->id) }}" method="POST" class="m-0">
                              @csrf
                              @method('PUT')
                              <div class="modal-header bg-light text-dark">
                                <h5 class="modal-title fs-5">Editar Texto Alternativo</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body text-start">
                                <label class="form-label fw-bold">Descrição da Capa</label>
                                <input type="text" name="alt_capa" class="form-control" value="{{ $action->alt_capa }}" required placeholder="Descreva esta imagem...">
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary btn-sm">Salvar Alteração</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    @endif
                  </div>
                @else
                  <div class="alert alert-warning">
                    Ainda não foi enviada uma capa.
                  </div>
                @endif
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="galeria-pane" role="tabpanel" tabindex="0">
              <div class="card card-lg mb-3">
                <div class="card-body p-5">
                  <div class="d-flex align-items-center flex-wrap justify-content-between mb-2">
                    <h3 class="m-0">Galeria da Ação</h3>
                    @if($canEditImages)
                    <button class="btn" data-bs-toggle="offcanvas" data-bs-target="#modal-add-image-gallery" aria-controls="offcanvasExample">
                      Inserir
                    </button>
                    <x-modal.offcanvas route="{{ route('actions.storeGallery', $action->id) }}" id="modal-add-image-gallery"
                    class="offcanvas-end" title="Adicionar imagem">
                      <x-slot:content>
                        <div class="text-start">
                          <label for="imagens-galeria" class="form-label fw-bold">Anexe uma imagem à galeria do seu projeto no portal.</label>
                          <div class="input-group">
                            <input type="file" multiple class="form-control" id="imagens-galeria" name="imagens[]" accept=".jpg,.png,.jpeg,.webp">
                            <p class="text-muted mt-3 border-start border-3 border-info ps-3">
                              O texto alternativo é essencial para que usuários com deficiencias visuais possam também entender o que a imagem diz sobre seu projeto. Inserir essa descrição garante que leitores de tela possam indicar à pessoa o que está sendo representado.
                            </p>
                          </div>
                          <div id="galeria-alt-container" class="mt-3"></div>
                          <small class="text-muted mt-1 d-block italic">Formatos aceitos: JPG, PNG ou WEBP.</small>
                          <small class="text-muted mt-1 d-block italic">Tamanho máximo: 2MB</small>
                        </div>
                      </x-slot:content>
                    </x-modal.offcanvas>
                    @endif
                  </div>

                  <div>
                    <table class="table table-striped table-bordered align-middle mb-0 text-nowrap">
                      <thead>
                        <th>Imagem</th>
                        <th>Texto Alternativo</th>
                        <th></th>
                      </thead>
                      <tbody>
                        @foreach ($action->galeria as $item)
                        <tr>
                          <td class="text-center">
                            <p>
                              <img src="{{ asset('storage/' . $item->caminho_imagem) }}" alt="{{ $item->texto_alternativo }}" style="max-height: 250px; object-fit: cover;">
                            </p>
                          </td>

                          <td class="text-wrap" style="min-width: 250px; max-width:300px;">
                            <div class="d-flex align-items-center justify-content-center gap-3">
                              <span>{{ $item->texto_alternativo ?? 'Sem texto alternativo' }}</span>
                              
                              @if($canEditImages)
                                <button type="button" class="btn btn-sm btn-icon btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-edit-alt-{{ $item->id }}" title="Editar texto alternativo">
                                  <i class="ti ti-pencil"></i>
                                </button>

                                <div class="modal fade" id="modal-edit-alt-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                  <div class="modal-dialog modal-dialog-centered modal-sm">
                                    <div class="modal-content">
                                      <form action="{{ route('actions.updateGalleryAlt', $item->id) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header bg-light text-dark">
                                          <h5 class="modal-title fs-5">Editar Texto Alternativo</h5>
                                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-start">
                                          <label class="form-label fw-bold">Descrição da Imagem</label>
                                          <input type="text" name="texto_alternativo" class="form-control" value="{{ $item->texto_alternativo }}" required placeholder="Descreva esta imagem...">
                                        </div>
                                        <div class="modal-footer">
                                          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                                          <button type="submit" class="btn btn-primary btn-sm">Salvar Alteração</button>
                                        </div>
                                      </form>
                                    </div>
                                  </div>
                                </div>
                              @endif
                            </div>
                          </td>

                          @if($canEditImages)
                          <td class="text-center">
                            <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-trigger="hover" title="Deletar">
                              <button type="button" class="btn btn-sm btn-danger btn-icon" data-bs-toggle="modal" data-bs-target="#modal-delete-gallery-{{ $item->id }}">
                                <i class="ti ti-trash"></i>
                              </button>
                            </span>

                            <div class="modal fade" id="modal-delete-gallery-{{ $item->id }}" tabindex="-1" aria-labelledby="modalLabelGallery{{ $item->id }}" aria-hidden="true">
                              <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                  <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title" id="modalLabelGallery{{ $item->id }}">Confirmar Exclusão</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body text-start text-wrap">
                                    Tem certeza que deseja deletar a imagem da galeria?<br><br>
                                    <span class="text-muted small">Esta ação removerá permanentemente a imagem.</span>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    <form action="{{ route('actions.deleteGalleryImage', $item->id) }}" method="POST" class="m-0 p-0">
                                      @csrf
                                      @method('DELETE')
                                      <button type="submit" class="btn btn-danger">Sim, deletar imagem</button>
                                    </form>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </td>
                          @endif
                        </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
            
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="membros-pane" role="tabpanel" tabindex="0">
              <div class="card card-lg mb-3">
                <div class="card-body p-5">
                  <div class="d-flex align-items-center flex-wrap justify-content-between mb-2">
                    <h3 class="m-0">Equipe da ação</h3>
                  </div>
                  <div class="table-responsive p-0 mb-5">
                    <table class="table table-striped table-bordered align-middle mb-0 text-nowrap">
                      <thead>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Telefone</th>
                        <th>Matricula/Siape</th>
                        <th>Centro/Departamento</th>
                        <th>Categoria</th>
                        <th>Id pessoa</th>
                        <th>tipo de membro</th>
                        <th>status</th>
                        <th>data inicio</th>
                        <th>data fim</th>
                      </thead>
                      <tbody>
                        @foreach ($action->equipe as $item)
                        <tr>
                          <td>{{ $item->user->name ?? '-' }}</td>
                          <td>{{ $item->user->email ?? '-'}}</td>
                          <td>{{ $item->user->phone ?? '-' }}</td>
                          <td>{{ $item->user->matricula_siape ?? '-' }}</td>
                          <td>{{ $item->user->centro_departamento ?? '-' }}</td>
                          <td>{{ $item->categoria_membro ?? '-' }}</td>
                          <td>{{ $item->id_pessoa ?? '-' }}</td>
                          <td>{{ $item->tipo_membro ?? '-' }}</td>
                          <td>{{ $item->status ?? '-' }}</td>
                          <td>{{ $item->data_inicio ?? '-' }}</td>
                          <td>{{ $item->data_fim ?? '-' }}</td>
                        </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="cronograma-externo-pane" role="tabpanel" tabindex="0">
              <div class="card card-lg mb-3">
                <div class="card-body p-5">
                  <div class="d-flex align-items-center flex-wrap justify-content-between mb-2">
                    <h3 class="m-0">Cronograma Externo da Ação</h3>
                    @if($canAddAgenda)
                    <button class="btn" data-bs-toggle="offcanvas" data-bs-target="#modal-add-agenda"
                      aria-controls="offcanvasExample">
                      Inserir
                    </button>
                    <x-modal.offcanvas route="{{ route('actions.storeSchedule', $action->id) }}" id="modal-add-agenda"
                      class="offcanvas-end" title="Adicionar cronograma externo">
                      <x-slot:content>
                        @include('components.form-elements.input.input', [
                        'title' => 'Título do evento',
                        'type' => 'text',
                        'class' => 'mb-3',
                        'name' => 'titulo',
                        'required' => 'true',
                        'placeholder' => 'Digite o título do evento',
                        'value' => old('titulo') ?? '',
                        ])
                        @include('components.form-elements.input.input', [
                        'title' => 'Local ou formato do evento',
                        'type' => 'text',
                        'class' => 'mb-3',
                        'name' => 'local_formato',
                        'required' => 'true',
                        'placeholder' => 'Digite o local ou formato do evento',
                        'value' => old('local_formato') ?? '',
                        ])
                        @include('components.form-elements.input.input', [
                        'title' => 'Data e hora de início do evento',
                        'type' => 'datetime-local',
                        'class' => 'mb-3',
                        'name' => 'data_hora_inicio',
                        'required' => 'true',
                        'placeholder' => 'Digite a data e hora de início',
                        'value' => old('data_hora_inicio') ?? '',
                        ])
                        @include('components.form-elements.input.input', [
                        'title' => 'Data e hora do fim do evento',
                        'type' => 'datetime-local',
                        'class' => 'mb-3',
                        'name' => 'data_hora_fim',
                        'required' => 'true',
                        'placeholder' => 'Digite a data e hora do fim',
                        'value' => old('data_hora_fim') ?? '',
                        ])
                        @include('components.form-elements.textarea.textarea', [
                        'title' => 'Descrição do evento',
                        'class' => 'mb-3',
                        'name' => 'descricao',
                        'required' => 'true',
                        'placeholder' => 'Descricao do evento',
                        'value' => old('descricao') ?? '',
                        ])
                      </x-slot:content>
                    </x-modal.offcanvas>
                    <div>
                      <p class="text-muted mt-3 border-start border-3 border-info ps-3">
                        Use essa seção para inserir a programação da ação, ela será disponibilizada para instituições e pessoas interessadas no portal do SIGEX.
                      </p>
                    </div>
                    @endif
                  </div>


                  <div class="table-responsive p-0 mb-3">
                    <table class="table table-striped table-bordered align-middle mb-0 text-nowrap">
                      <thead>
                        <th>Evento</th>
                        <th>Data/Hora de início</th>
                        <th>Data/Hora de fim</th>
                        <th>Local</th>
                        <th>Descrição</th>
                        <th></th>
                        <th></th>
                      </thead>
                      <tbody>
                        @foreach ($action->agenda as $item)
                        <tr>
                          <td>{{ $item->titulo_evento }}</td>
                          <td>{{ $item->data_hora_inicio ? \Carbon\Carbon::parse($item->data_hora_inicio)->format('d/m/Y \à\s H:i') : '/' }}</td>
                          <td>{{ $item->data_hora_fim ? \Carbon\Carbon::parse($item->data_hora_fim)->format('d/m/Y \à\s H:i') : '/' }}</td>
                          <td>{{ $item->local_formato }}</td>
                          <td>{{ $item->descricao }}</td>
                        
                        @if($canEditAgenda)
                          <td>
                            <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-trigger="hover" title="Editar">
                              <button type="button" class="btn btn-sm btn-primary btn-icon" data-bs-toggle="offcanvas" data-bs-target="#modal-edit-agenda-{{ $item->id }}" aria-controls="offcanvasExample">
                                <i class="ti ti-pencil"></i>
                              </button>

                            <x-modal.offcanvas route="{{ route('actions.updateSchedule', $item->id) }}" id="modal-edit-agenda-{{ $item->id }}" class="offcanvas-end" title="Editar cronograma externo">
                              <x-slot:content>
                                @method('PUT')
                                
                                @include('components.form-elements.input.input', [
                                  'title' => 'Título do evento',
                                  'type' => 'text',
                                  'class' => 'mb-3',
                                  'name' => 'titulo',
                                  'required' => 'true',
                                  'placeholder' => 'Digite o título do evento',
                                  'value' => old('titulo') ?? $item->titulo_evento,
                                ])
                                
                                @include('components.form-elements.input.input', [
                                  'title' => 'Local ou formato do evento',
                                  'type' => 'text',
                                  'class' => 'mb-3',
                                  'name' => 'local_formato',
                                  'required' => 'true',
                                  'placeholder' => 'Digite o local ou formato do evento',
                                  'value' => old('local_formato') ?? $item->local_formato,
                                ])
                                
                                @include('components.form-elements.input.input', [
                                  'title' => 'Data e hora de início do evento',
                                  'type' => 'datetime-local',
                                  'class' => 'mb-3',
                                  'name' => 'data_hora_inicio',
                                  'required' => 'true',
                                  'value' => old('data_hora_inicio') ?? $item->data_hora_inicio,
                                ])
                                
                                @include('components.form-elements.input.input', [
                                  'title' => 'Data e hora do fim do evento',
                                  'type' => 'datetime-local',
                                  'class' => 'mb-3',
                                  'name' => 'data_hora_fim',
                                  'required' => 'true',
                                  'value' => old('data_hora_fim') ?? $item->data_hora_fim,
                                ])
                                
                                @include('components.form-elements.textarea.textarea', [
                                  'title' => 'Descrição do evento',
                                  'class' => 'mb-3',
                                  'name' => 'descricao',
                                  'required' => 'true',
                                  'placeholder' => 'Descricao do evento',
                                  'value' => old('descricao') ?? $item->descricao,
                                ])
                              </x-slot:content>
                            </x-modal.offcanvas>
                          </td>
                        @endif

                        @if($canRemoveAgenda)
                        <td>
                          <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-trigger="hover" title="Deletar">
                            <button type="button" class="btn btn-sm btn-danger btn-icon" data-bs-toggle="modal" data-bs-target="#modal-delete-agenda-{{ $item->id }}">
                              <i class="ti ti-trash"></i>
                            </button>
                          </span>

                          <div class="modal fade" id="modal-delete-agenda-{{ $item->id }}" tabindex="-1" aria-labelledby="modalLabelAgenda{{ $item->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                              <div class="modal-content">
                                
                                <div class="modal-header bg-danger text-white">
                                  <h5 class="modal-title" id="modalLabelAgenda{{ $item->id }}">Confirmar Exclusão</h5>
                                  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                
                                <div class="modal-body text-start text-wrap">
                                  Tem certeza que deseja deletar o evento <strong>{{ $item->titulo_evento }}</strong> do cronograma externo? <br><br>
                                  <span class="text-muted small">Esta ação removerá permanentemente o evento do sistema.</span>
                                </div>
                                
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                  
                                  <form action="{{ route('actions.deleteSchedule', $item->id) }}" method="POST" class="m-0 p-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Sim, Deletar Evento</button>
                                  </form>
                                </div>
                                
                              </div>
                            </div>
                          </div>
                        </td>
                        @endif

                        </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            @if($isEquipe)
            <div class="tab-pane fade show" id="agenda-interna-pane" role="tabpanel" tabindex="0">
              <div class="card card-lg mb-3">
                <div class="card-body p-5">
                  <div class="d-flex align-items-center flex-wrap justify-content-between mb-2">
                    <h3 class="m-0">Agenda Interna da Ação</h3>
                    @if($canAddAgenda)
                    <button class="btn" data-bs-toggle="offcanvas" data-bs-target="#modal-add-internal-agenda"
                    aria-controls="offcanvasExample">
                    Inserir
                    </button>
                        <x-modal.offcanvas route="{{ route('actions.storeInternalSchedule', $action->id) }}" id="modal-add-internal-agenda"
                        class="offcanvas-end" title="Adicionar à agenda interna">
                        <x-slot:content>
                          @include('components.form-elements.input.input', [
                          'title' => 'Título da reunião',
                          'type' => 'text',
                          'class' => 'mb-3',
                          'name' => 'titulo',
                          'required' => 'true',
                          'placeholder' => 'Digite o título da reunião',
                          'value' => old('titulo') ?? '',
                          ])
                          @include('components.form-elements.input.input', [
                          'title' => 'Local ou formato da reunião',
                          'type' => 'text',
                          'class' => 'mb-3',
                          'name' => 'local_formato',
                          'required' => 'true',
                          'placeholder' => 'Digite o local ou formato da reunião',
                          'value' => old('local_formato') ?? '',
                          ])
                          @include('components.form-elements.input.input', [
                          'title' => 'Data e hora de início da reunião',
                          'type' => 'datetime-local',
                          'class' => 'mb-3',
                          'name' => 'data_hora_inicio',
                          'required' => 'true',
                          'placeholder' => 'Digite a data e hora de início',
                          'value' => old('data_hora_inicio') ?? '',
                          ])
                          @include('components.form-elements.input.input', [
                          'title' => 'Data e hora do fim da reunião',
                          'type' => 'datetime-local',
                          'class' => 'mb-3',
                          'name' => 'data_hora_fim',
                          'required' => 'true',
                          'placeholder' => 'Digite a data e hora do fim',
                          'value' => old('data_hora_fim') ?? '',
                          ])
                          @include('components.form-elements.textarea.textarea', [
                          'title' => 'Descrição da reunião',
                          'class' => 'mb-3',
                          'name' => 'descricao',
                          'required' => 'true',
                          'placeholder' => 'Descrição da reunião',
                          'value' => old('descricao') ?? '',
                          ])
                          @include('components.form-elements.textarea.textarea', [
                          'title' => 'Pautas da reunião',
                          'class' => 'mb-3',
                          'name' => 'pauta_interna',
                          'required' => 'true',
                          'placeholder' => 'Primeira pauta; Segunda pauta; ...',
                          'value' => old('pauta_interna') ?? '',
                          ])
                        </x-slot:content>
                      </x-modal.offcanvas>
                    @endif
                  </div>

                  <div>
                    <p class="text-muted mb-4 border-start border-3 border-info ps-3">
                      Use essa seção para inserir reuniões e compromissos internos da ação, promovendo organização da sua equipe. As informações inseridas são privadas.
                    </p>
                  </div>

                  <div class="table-responsive p-0 mb-3">
                    <table class="table table-striped table-bordered align-middle mb-0 text-nowrap">
                      <thead>
                        <th>Ocasião</th>
                        <th>Data/Hora de início</th>
                        <th>Data/Hora de fim</th>
                        <th>Local</th>
                        <th>Descrição</th>
                        <th>Pautas</th>
                        <th></th>
                      </thead>
                      <tbody>
                        @foreach ($action->agendaInterna as $item)
                        <tr>
                          <td>{{ $item->titulo_evento }}</td>
                          <td>{{ $item->data_hora_inicio ? \Carbon\Carbon::parse($item->data_hora_inicio)->format('d/m/Y \à\s H:i') : '/' }}</td>
                          <td>{{ $item->data_hora_fim ? \Carbon\Carbon::parse($item->data_hora_fim)->format('d/m/Y \à\s H:i') : '/' }}</td>
                          <td>{{ $item->local_formato }}</td>
                          <td>{{ $item->descricao }}</td>
                          <td>{{ $item->pauta_interna }}</td>
                        
                        @if($canEditAgenda)
                          <td>
                            <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-trigger="hover" title="Editar">
                              <button type="button" class="btn btn-sm btn-primary btn-icon" data-bs-toggle="offcanvas" data-bs-target="#modal-edit-internal-agenda-{{ $item->id }}" aria-controls="offcanvasExample">
                                <i class="ti ti-pencil"></i>
                              </button>
                            </span>

                            <x-modal.offcanvas route="{{ route('actions.updateInternalSchedule', $item->id) }}" id="modal-edit-internal-agenda-{{ $item->id }}" class="offcanvas-end" title="Editar cronograma externo">
                              <x-slot:content>
                                @method('PUT')
                                
                                @include('components.form-elements.input.input', [
                                  'title' => 'Título do evento',
                                  'type' => 'text',
                                  'class' => 'mb-3',
                                  'name' => 'titulo',
                                  'required' => 'true',
                                  'placeholder' => 'Digite o título do evento',
                                  'value' => old('titulo') ?? $item->titulo_evento,
                                ])
                                
                                @include('components.form-elements.input.input', [
                                  'title' => 'Local ou formato do evento',
                                  'type' => 'text',
                                  'class' => 'mb-3',
                                  'name' => 'local_formato',
                                  'required' => 'true',
                                  'placeholder' => 'Digite o local ou formato do evento',
                                  'value' => old('local_formato') ?? $item->local_formato,
                                ])
                                
                                @include('components.form-elements.input.input', [
                                  'title' => 'Data e hora de início do evento',
                                  'type' => 'datetime-local',
                                  'class' => 'mb-3',
                                  'name' => 'data_hora_inicio',
                                  'required' => 'true',
                                  'value' => old('data_hora_inicio') ?? $item->data_hora_inicio,
                                ])
                                
                                @include('components.form-elements.input.input', [
                                  'title' => 'Data e hora do fim do evento',
                                  'type' => 'datetime-local',
                                  'class' => 'mb-3',
                                  'name' => 'data_hora_fim',
                                  'required' => 'true',
                                  'value' => old('data_hora_fim') ?? $item->data_hora_fim,
                                ])
                                
                                @include('components.form-elements.textarea.textarea', [
                                  'title' => 'Descrição do evento',
                                  'class' => 'mb-3',
                                  'name' => 'descricao',
                                  'required' => 'true',
                                  'placeholder' => 'Descricao do evento',
                                  'value' => old('descricao') ?? $item->descricao,
                                ])

                                @include('components.form-elements.textarea.textarea', [
                                'title' => 'Pautas da reunião',
                                'class' => 'mb-3',
                                'name' => 'pauta_interna',
                                'required' => 'true',
                                'placeholder' => 'Pautas da reunião',
                                'value' => old('pauta_interna') ?? $item->pauta_interna,
                                ])
                              </x-slot:content>
                            </x-modal.offcanvas>
                          </td>
                        @endif

                        @if($canRemoveAgenda)
                          <td>
                            <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-trigger="hover" title="Deletar">
                              <button type="button" class="btn btn-sm btn-danger btn-icon" data-bs-toggle="modal" data-bs-target="#modal-delete-internal-agenda-{{ $item->id }}">
                                <i class="ti ti-trash"></i>
                              </button>
                            </span>

                            <div class="modal fade" id="modal-delete-internal-agenda-{{ $item->id }}" tabindex="-1" aria-labelledby="modalLabelInternalAgenda{{ $item->id }}" aria-hidden="true">
                              <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                  
                                  <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title" id="modalLabelInternalAgenda{{ $item->id }}">Confirmar Exclusão</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  
                                  <div class="modal-body text-start text-wrap">
                                    Tem certeza que deseja deletar o evento <strong>{{ $item->titulo_evento }}</strong> do evento interno? <br><br>
                                    <span class="text-muted small">Esta ação removerá permanentemente o evento do sistema.</span>
                                  </div>
                                  
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    
                                    <form action="{{ route('actions.deleteInternalSchedule', $item->id) }}" method="POST" class="m-0 p-0">
                                      @csrf
                                      @method('DELETE')
                                      <button type="submit" class="btn btn-danger">Sim, Deletar Evento</button>
                                    </form>
                                  </div>
                                  
                                </div>
                              </div>
                            </div>
                          </td>
                        @endif

                        </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>

                </div>
              </div>
            </div>
            @endif

            @if($isCoordinator)
            <div class="tab-pane fade" id="parcerias-pane" role="tabpanel" tabindex="0">
              <div class="card card-lg mb-3">
                <div class="card-body p-5">
                  <div class="d-flex align-items-center flex-wrap justify-content-between mb-3 gap-2">
                    <h3 class="m-0">Parcerias da ação</h3>

                    <button type="button" class="btn btn-yellow fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modal-buscar-parcerias">
                        <i class="ti ti-search me-2"></i> Buscar parcerias?
                    </button>
                </div>

                <div class="modal fade" id="modal-buscar-parcerias" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header bg-light">
                                <div>
                                    <h5 class="modal-title fs-3 text-brown m-0">
                                        <i class="ti ti-building-community me-2"></i> Instituições Externas Disponíveis
                                    </h5>
                                    <small class="text-muted">Área temática desta ação: <strong>{{ $action->area_tematica }}</strong></small>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                            </div>

                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <input type="text" id="filtro-instituicoes-parceria" class="form-control" placeholder="Filtrar por nome ou área de interesse...">
                                </div>

                                @forelse($instituicoesExternas as $inst)
                                    @php
                                        $cleanInstId = trim((string) $inst->id);
                                        $matchExistente = $action->matches->first(function ($m) use ($cleanInstId) {
                                            return trim((string) $m->id_instituicao) === $cleanInstId;
                                        });
                                        $temAfinidade = in_array($action->area_tematica, $inst->areas_interesse ?? []);
                                    @endphp

                                    <div class="card mb-3 shadow-sm instituicao-parceria-card {{ $temAfinidade ? 'border-start border-4 border-yellow' : '' }}">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                                        <h4 class="m-0 text-brown">{{ $inst->nome }}</h4>
                                                        @if($temAfinidade)
                                                            <span class="badge bg-yellow-lt text-dark">
                                                                <i class="ti ti-star me-1"></i> Interesse na área da ação
                                                            </span>
                                                        @endif
                                                    </div>

                                                    <div class="text-muted small mb-2">
                                                        <span class="me-3"><i class="ti ti-mail me-1"></i> {{ $inst->email }}</span>
                                                        <span class="me-3"><i class="ti ti-phone me-1"></i> {{ $inst->telefone_contato }}</span>
                                                        <span><i class="ti ti-map-pin me-1"></i> {{ $inst->logradouro }}, {{ $inst->numero }} - CEP: {{ $inst->cep }}</span>
                                                    </div>

                                                    <div>
                                                        <strong class="small text-muted d-block mb-1">Áreas temáticas de interesse:</strong>
                                                        @if(!empty($inst->areas_interesse))
                                                            <div class="d-flex flex-wrap gap-1">
                                                                @foreach($inst->areas_interesse as $interesse)
                                                                    <span class="badge {{ $interesse === $action->area_tematica ? 'bg-yellow text-dark' : 'bg-secondary-lt' }}">
                                                                        {{ $interesse }}
                                                                    </span>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <span class="text-muted fst-italic small">Nenhuma área de interesse informada.</span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="align-self-center">
                                                    @if(!$matchExistente)
                                                        <form action="{{ route('actions.match.propose', ['id_acao' => $action->id, 'id_instituicao' => $cleanInstId]) }}" method="POST" class="m-0">
                                                            @csrf
                                                            <button type="submit" class="btn btn-yellow fw-bold shadow-sm">
                                                                <i class="ti ti-heart-handshake me-1"></i> Propor Parceria
                                                            </button>
                                                        </form>
                                                    @elseif($matchExistente->concluida)
                                                        <span class="badge bg-secondary p-2">Parceria Concluída</span>
                                                    @elseif($matchExistente->mutual)
                                                        <span class="badge bg-success p-2"><i class="ti ti-check me-1"></i> Parceria Ativa</span>
                                                    @elseif($matchExistente->solicitante === 'instituicao')
                                                        <form action="{{ route('actions.match.confirm', $matchExistente->id) }}" method="POST" class="m-0">
                                                            @csrf
                                                            <button type="submit" class="btn btn-success btn-sm fw-bold">
                                                                <i class="ti ti-check me-1"></i> Aceitar Interesse da Instituição
                                                            </button>
                                                        </form>
                                                    @else
                                                        <button class="btn btn-secondary btn-sm opacity-75" disabled>
                                                            <i class="ti ti-clock me-1"></i> Convite Enviado
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="alert alert-secondary mb-0">
                                        Nenhuma instituição externa ativa cadastrada no momento.
                                    </div>
                                @endforelse
                            </div>

                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                            </div>
                        </div>
                    </div>
                </div>
                  @if($action->matches->where('mutual', true)->count() > 0)
                    <div class="table-responsive p-0 mb-5">
                      <table class="table table-striped table-bordered align-middle mb-0 text-nowrap">
                        <thead>
                          <th>Instituição</th>
                          <th>Email</th>
                          <th>Telefone</th>
                          <th>Endereço</th>
                          <th>Status da parceria</th>
                          <th></th>

                        </thead>
                        <tbody>
                          @foreach ($action->matches as $item)
                          <tr>
                            <td>{{ $item->instituicao->nome }}</td>
                            <td>{{ $item->instituicao->email }}</td>
                            <td>{{ $item->instituicao->telefone_contato }}</td>
                            
                            <td>{{ $item->instituicao->logradouro }}, {{ $item->instituicao->numero }} - {{ $item->instituicao->cep }}</td>
                            
                            <td>
                                @if($item->concluida)
                                    <span class="badge bg-secondary">Concluída</span>
                                @else
                                    <span class="badge bg-success">Ativa</span>
                                @endif
                            </td>


                            <td>
                              @if(!$item->concluida)
                                  <button type="button" class="btn btn-sm btn-danger fw-bold" data-bs-toggle="modal" data-bs-target="#modal-end-match-{{ $item->id }}">
                                      <i class="ti ti-trash me-1"></i> Concluir
                                  </button>

                                  <div class="modal fade" id="modal-end-match-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-sm modal-dialog-centered">
                                      <div class="modal-content text-wrap">
                                        <div class="modal-body text-center py-4">
                                          <i class="ti ti-alert-triangle text-danger fs-1 mb-2"></i>
                                          <h3>Encerrar Parceria?</h3>
                                          <div class="text-muted">Tem certeza que deseja finalizar esta parceria com <strong>{{ $item->instituicao->nome }}</strong>? Esta operação não pode ser desfeita.</div>
                                        </div>
                                        <div class="modal-footer">
                                          <button type="button" class="btn btn-secondary me-auto btn-cancel" data-bs-dismiss="modal">Cancelar</button>
                                          <form action="{{ route('actions.match.end', $item->id) }}" class="form-end-match" method="POST" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-end-match">Sim, concluir</button>
                                          </form>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                              @endif
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  @else
                    <div class="alert alert-secondary shadow-sm border-0 mt-3">
                        <i class="ti ti-info-circle me-2"></i> Esta ação ainda não possui parcerias registradas.
                    </div>
                  @endif
                </div>
              </div>
            </div>
            @endif
          </div>
        </div>

      </div> 
    </div>
</div>
@endsection
@section('scripts')
<script>
  document.addEventListener("DOMContentLoaded", function() {
      
    document.querySelectorAll('.form-end-match').forEach(function(form) {
        
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('.btn-end-match');
            const cancelBtn = this.closest('.modal-footer').querySelector('.btn-cancel');

            if (submitBtn) {
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Processando...';
                submitBtn.disabled = true;
            }
            
            if (cancelBtn) {
                cancelBtn.disabled = true;
            }
            
        });
    });

      let hash = window.location.hash;
      if (hash) {
          let tabTarget = document.querySelector('button[data-bs-target="' + hash + '"]');
          if (tabTarget) {
              new bootstrap.Tab(tabTarget).show();
              window.scrollTo(0, 0);
          }
      }

      const tabs = document.querySelectorAll('button[data-bs-toggle="tab"]');
      tabs.forEach(tab => {
          tab.addEventListener('shown.bs.tab', event => {
              window.history.replaceState(null, null, event.target.dataset.bsTarget);
          });
      });
      
      const isEquipe = @json($isEquipe);

      if (!isEquipe) {
          document.querySelectorAll('.nav-link').forEach(link => {
              const text = link.textContent.trim();

              if (text.includes('Minhas ações')) {
                  link.classList.remove('active');
                  if (link.parentElement) link.parentElement.classList.remove('active');
              }

              if (text.includes('Módulos')) {
                  link.classList.add('active');
                  if (link.parentElement) link.parentElement.classList.add('active');
              }
          });
      }
  });

  const inputGaleria = document.getElementById('imagens-galeria');
  const container = document.getElementById('galeria-alt-container');

  const MAX_SIZE_MB = 2;
  const tiposPermitidos = ['image/png', 'image/jpeg', 'image/webp'];

  if (inputGaleria) {
      inputGaleria.addEventListener('change', function(event) {
          container.innerHTML = '';

          const arquivos = Array.from(event.target.files);

          if (arquivos.length === 0) return;

          for (const file of arquivos) {
              if (!tiposPermitidos.includes(file.type)) {
                  inputGaleria.value = '';
                  container.innerHTML = '';

                  alert(`O arquivo "${file.name}" não é válido. Use PNG, JPG ou WEBP.`);
                  return;
              }

              const sizeMB = file.size / (1024 * 1024);

              if (sizeMB > MAX_SIZE_MB) {
                  inputGaleria.value = '';
                  container.innerHTML = '';

                  alert(`O arquivo "${file.name}" ultrapassa 2MB.`);
                  return;
              }
          }

          arquivos.forEach((file) => {
              container.innerHTML += `
                  <div class="mb-2 p-2 border rounded bg-light">
                      <label class="form-label fw-bold text-dark mb-1">
                          Texto Alternativo para "${file.name}"
                      </label>
                      <input
                          type="text"
                          name="textos_alternativos[]"
                          class="form-control"
                          placeholder="Descreva esta imagem para deficientes visuais"
                          required
                      >
                  </div>
              `;
          });
      });
  }
    
  document.getElementById('filtro-instituicoes-parceria')?.addEventListener('input', function (e) {
    const termo = e.target.value.toLowerCase();
    document.querySelectorAll('.instituicao-parceria-card').forEach(card => {
        card.style.display = card.textContent.toLowerCase().includes(termo) ? '' : 'none';
    });
  });
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const pdfInput = document.getElementById('imagem-destaque');
    const MAX_SIZE_MB = 2;

    pdfInput.addEventListener('change', function(event) {
        handleFile(event.target.files[0]);
    });

    function handleFile(file) {
        if (!file) return;

        const tiposPermitidos = ['image/png', 'image/jpeg', 'image/webp'];

        if (!tiposPermitidos.includes(file.type)) {
            pdfInput.value = '';
            window.alert('Por favor, selecione uma imagem válida (PNG, JPG ou WEBP).')
            return;
        }

        const sizeMB = file.size / (1024 * 1024);
        if (sizeMB > MAX_SIZE_MB) {
            pdfInput.value = '';
            window.alert('O arquivo ultrapassa 2MB.')
            return;
        }
    }
});
</script>
@endsection