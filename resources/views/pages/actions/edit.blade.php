@extends('templates.template')

@section('styles')
@endsection
@section('content')
<div class="page-body row">
  <div class="m-0 p-0 row mb-4">
    <div class="btn-list col-12 col-md-6 p-0 m-0">
      <a href="{{route('actions.index')}}" class="btn">Voltar página</a>
    </div>
  </div>
  <div class="card form-fieldset">
    <div>
      <p class="text-muted mt-3 border-start border-3 ps-3">
        <strong>Área de edição: </strong> Apenas o campo que indica se a ação pertence a uma Empresa Júnior (EJ) pode ser editado.
      </p>
    </div>
    <form class="card-body row p-0" method="POST" action="{{route('actions.update', $action->id)}}">
      @csrf
      <x-form-elements.select.select title="Essa açõa é uma EJ?" id="is_ej" name="is_ej" class="col-12"
        required="true">
        <x-slot:options>
          <option value="0" {{ $action->is_ej == 0 ? 'selected' : '' }}>Não</option>
          <option value="1" {{ $action->is_ej == 1 ? 'selected' : '' }}>Sim</option>
        </x-slot:options>
      </x-form-elements.select.select>
      <div class="p-2">
        <hr class="m-0 mb-2">
      </div>
      <div class="d-flex justify-content-end w-100">
        <button type="submit" class="btn btn-green">
          Salvar
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
@section('scripts')
@endsection