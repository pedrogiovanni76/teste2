@extends('layouts.app')
@section('title', 'Criar Cenário - SIMULARE')
@section('content')
<section class="section"><div class="container">
  <div class="section-header" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
    <h2 class="section-title"><i class="fas fa-diagram-project"></i> Criar Cenário</h2>
    <a href="{{ route('admin.cenarios.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Voltar</a>
  </div>

  <form method="POST" action="{{ route('admin.cenarios.store') }}" class="feature-card" style="display:grid; gap: var(--spacing-4);">
    @csrf
    <div>
      <label class="label">Nome</label>
      <input class="input" name="nome" value="{{ old('nome') }}" required>
      @error('nome')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="label">Versão</label>
      <input class="input" name="versao" value="{{ old('versao') }}">
      @error('versao')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="label">Descrição</label>
      <textarea class="input" name="descricao" rows="4">{{ old('descricao') }}</textarea>
      @error('descricao')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar</button>
    </div>
  </form>
</div></section>
@endsection
