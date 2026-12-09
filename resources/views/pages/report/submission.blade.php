@extends('templates.template')

@section('styles')
@endsection
@section('content')
<div class="page-body row">
    <div class="m-0 p-0 mb-4 row">
        <div class="btn-list col-12 col-md-6 p-0 m-0">
            <a href="{{route('report.edit', $submission->id_relatorio)}}" class="btn">Voltar página</a>
        </div>
    </div>
    <div class="card mb-4 form-fieldset p-0">
        <div class="card-header bg-light d-flex justify-content-between">
            <h3 class="card-title fw-bold">Detalhes da submissão</h3>
            <button class="btn btn-teal rounded-2 px-2 btn-sm" data-bs-toggle="offcanvas"
                data-bs-target="#modal-edit-submission" aria-controls="offcanvasExample">Trocar responsável ou reenviar
                email</button>
            <x-modal.offcanvas route="{{ route('report.edit_submission_post', $submission->id) }}"
                id="modal-edit-submission" class="offcanvas-end" title="Trocar responsável ou reenviar email">
                <x-slot:content>
                    <div class="alert">
                        Para reenviar o e-mail, escolha um novo membro ou mantenha o atual.
                    </div>
                    <x-form-elements.select.select title="Selecione um membro" id="new_user" name="new_user">
                        <x-slot:options>
                            @foreach ($submission->acao->equipe as $item)
                            @if ($item->user)
                            <option value="{{$item->id_usuario}}" {{ $item->id_usuario == $submission->id_usuario ?
                                'selected' : '' }}>{{$item->user->name}}</option>
                            @endif
                            @endforeach
                        </x-slot:options>
                    </x-form-elements.select.select>
                </x-slot:content>
            </x-modal.offcanvas>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-md-2">
                    <span class="text-muted d-block">Responsável</span>
                    <strong class="fs-4">{{ $submission->id_usuario == null ? "Não se aplica" : ($submission->user->name
                        ?? 'Usuário
                        #'.$submission->id_usuario) }}</strong>
                </div>
                <div class="col-12 col-md-4">
                    <span class="text-muted d-block">Título da Ação</span>
                    <strong>{{ $submission->acao != null ? $submission->acao->titulo : "Não se aplica" }}</strong>
                </div>
                <div class="col-6 col-md-2">
                    <span class="text-muted d-block">Data finalização</span>
                    <strong>{!! $submission->finalizada_em == null
                        ? '<span class="badge bg-danger">Não finalizado</span>'
                        : '<span class="badge bg-success">' . date('d/m/Y H:i:s', strtotime($submission->finalizada_em))
                            .
                            '</span>'
                        !!}</strong>
                </div>
                <div class="col-6 col-md-2">
                    <span class="text-muted d-block">Progresso do relatório</span>
                    {{-- <strong>{{ $relatorio->prazo ? date('d/m/Y H:i', strtotime($relatorio->prazo)) : '-'
                        }}</strong> --}}
                    <div class="row g-2 align-items-center">
                        <div class="col-auto">{{ $submission->progress }}%</div>
                        <div class="col">
                            <div class="progress progress-sm">
                                <div class="progress-bar" style="width: {{ $submission->progress }}%" role="progressbar"
                                    aria-valuenow="{{ $submission->progress }}" aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-2 text-md-end">
                    <span class="text-muted d-block">Progresso da avaliação</span>
                    {{-- <span class="badge bg-primary fs-3">{{ $submissoes->total() }}</span> --}}
                    <div class="row g-2 align-items-center">
                        <div class="col-auto">{{ $submission->evaluationProgress }}%</div>
                        <div class="col">
                            <div class="progress progress-sm">
                                <div class="progress-bar" style="width: {{ $submission->evaluationProgress }}%"
                                    role="progressbar" aria-valuenow="{{ $submission->evaluationProgress }}"
                                    aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if ($submission->acao)
    <div class="table-responsive p-0">
        <table class="table table-bordered align-middle mb-0 text-nowrap">
            <thead>
                <th>Nome</th>
                <th>Email</th>
                <th>Categoria</th>
                <th>tipo de membro</th>
                <th>status</th>
                <th>data inicio</th>
                <th>data fim</th>
            </thead>
            <tbody>
                @foreach ($submission->acao->equipe as $item)
                <tr class="{{$item->id_usuario == $submission->id_usuario ? 'bg-warning-lt' : ''}}">
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->user->email ?? '-'}}</td>
                    <td>{{ $item->categoria_membro ?? '-' }}</td>
                    <td>{{ $item->tipo_membro ?? '-' }}</td>
                    <td>{{ $item->status ?? '-' }}</td>
                    <td>{{ $item->data_inicio ? date('d/m/Y' ,strtotime($item->data_inicio)) : '-' }}</td>
                    <td>{{ $item->data_fim ? date('d/m/Y' ,strtotime($item->data_fim)) : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-center mt-5">
        {{-- {{ $submissoes->links() }} --}}
    </div>
    @endif
</div>
@endsection
@section('scripts')
@endsection