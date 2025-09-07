{{-- resources/views/jogos/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Novo Jogo')

@section('content')
<div class="container py-4">
  <h1 class="mb-3">Novo Jogo</h1>

  <form action="{{ route('admin.jogos.store') }}" method="POST" class="row g-3">
    @csrf

    <div class="col-12">
      <label class="form-label">Nome</label>
      <input type="text" name="nome" value="{{ old('nome') }}" class="form-control" required>
      @error('nome') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
      <label class="form-label">Cenário</label>
      <select name="cenario_id" class="form-select" required>
        <option value="">Selecione…</option>
        @foreach ($cenarios as $c)
          <option value="{{ $c->id }}" @selected(old('cenario_id')==$c->id)>{{ $c->nome }}</option>
        @endforeach
      </select>
      @error('cenario_id') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="">(Padrão: inativo)</option>
        <option value="ativo"   @selected(old('status')==='ativo')>Ativo</option>
        <option value="inativo" @selected(old('status')==='inativo')>Inativo</option>
      </select>
      @error('status') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    {{-- Se quiser permitir informar um código manual: 
    <div class="col-md-6">
      <label class="form-label">Código (opcional)</label>
      <input type="text" name="codigo" value="{{ old('codigo') }}" class="form-control" placeholder="Deixe em branco para gerar automaticamente">
      @error('codigo') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    --}}

    <div class="col-12">
      <button class="btn btn-primary">Salvar</button>
      <a href="{{ route('admin.jogos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
  </form>
</div>
@endsection