@extends('layouts.app')
@section('title', 'Editar Cenário - SIMULARE')
@section('content')
<section class="section"><div class="container">
  <div class="section-header" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
    <h2 class="section-title"><i class="fas fa-diagram-project"></i> Editar Cenário</h2>
    <a href="{{ route('admin.cenarios.show', $cenario) }}" class="btn btn-secondary"><i class="fas fa-eye"></i> Ver</a>
  </div>

  <form method="POST" action="{{ route('admin.cenarios.update', $cenario) }}" class="feature-card" style="display:grid; gap: var(--spacing-4);">
    @csrf @method('PUT')
    <div>
      <label class="label">Nome</label>
      <input class="input" name="nome" value="{{ old('nome', $cenario->nome) }}" required>
      @error('nome')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="label">Versão</label>
      <input class="input" name="versao" value="{{ old('versao', $cenario->versao) }}">
      @error('versao')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="label">Descrição</label>
      <textarea class="input" name="descricao" rows="4">{{ old('descricao', $cenario->descricao) }}</textarea>
      @error('descricao')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar</button>
      <a href="{{ route('admin.cenarios.index') }}" class="btn btn-secondary">Voltar</a>
    </div>
  </form>
</div></section>
@endsection
