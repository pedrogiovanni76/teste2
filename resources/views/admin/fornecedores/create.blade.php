@extends('layouts.app')
@section('title', 'Criar Fornecedor - SIMULARE')
@section('content')
<section class="section"><div class="container">
  <div class="section-header" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
    <h2 class="section-title"><i class="fas fa-truck"></i> Criar Fornecedor</h2>
    <a href="{{ route('admin.fornecedores.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Voltar</a>
  </div>

  <form method="POST" action="{{ route('admin.fornecedores.store') }}" class="feature-card" style="display:grid; gap: var(--spacing-4);">
    @csrf
    <div>
      <label class="label">Nome</label>
      <input class="input" name="nome" value="{{ old('nome') }}" required>
      @error('nome')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar</button>
    </div>
  </form>
</div></section>
@endsection
