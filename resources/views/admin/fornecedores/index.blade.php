@extends('layouts.app')
@section('title', 'Fornecedores - SIMULARE')
@section('content')
<section class="section">
  <div class="container">
    <div class="section-header" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
      <div>
        <h2 class="section-title">Fornecedores</h2>
        <p class="section-subtitle">Cadastre e gerencie fornecedores</p>
      </div>
      <a href="{{ route('admin.fornecedores.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Novo Fornecedor</a>
    </div>

    <form method="GET" action="{{ route('admin.fornecedores.index') }}" style="margin-bottom: var(--spacing-6); display:flex; gap: var(--spacing-3);">
      <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Buscar fornecedores..."
             class="input" style="flex:1; padding: var(--spacing-4); border-radius: var(--border-radius-lg); border:1px solid var(--gray-200);" />
      <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i> Buscar</button>
    </form>

    <div class="features-grid">
      @forelse($fornecedores as $fornecedor)
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-truck"></i></div>
          <h4 class="feature-title">{{ $fornecedor->nome }}</h4>
          <p class="feature-description"><small>Insumos: {{ $fornecedor->insumos()->count() }}</small></p>
          <div class="card-actions">
            <a class="link" href="{{ route('admin.fornecedores.show', $fornecedor) }}"><i class="far fa-eye"></i> Ver</a>
            <a class="link" href="{{ route('admin.fornecedores.edit', $fornecedor) }}"><i class="far fa-pen-to-square"></i> Editar</a>
            <form method="POST" action="{{ route('admin.fornecedores.destroy', $fornecedor) }}" onsubmit="return confirm('Excluir este fornecedor?');">@csrf @method('DELETE')
              <button class="link" type="submit" style="background:none;border:none;padding:0;"><i class="far fa-trash-can"></i> Excluir</button>
            </form>
          </div>
        </div>
      @empty
        <div class="feature-card">
          <p class="feature-description">Nenhum fornecedor encontrado.</p>
          <a class="btn btn-primary" href="{{ route('admin.fornecedores.create') }}"><i class="fas fa-plus"></i> Criar fornecedor</a>
        </div>
      @endforelse
    </div>

    <div style="margin-top: var(--spacing-6);">{{ $fornecedores->links() }}</div>
  </div>
</section>
@endsection
