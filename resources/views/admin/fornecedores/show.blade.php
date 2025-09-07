@extends('layouts.app')
@section('title', 'Detalhes do Fornecedor - SIMULARE')
@section('content')
<section class="section"><div class="container">
  <div class="section-header" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
    <h2 class="section-title"><i class="fas fa-truck"></i> {{ $fornecedor->nome }}</h2>
    <div style="display:flex;gap:var(--spacing-2);">
      <a class="btn btn-secondary" href="{{ route('admin.fornecedores.edit', $fornecedor) }}"><i class="far fa-pen-to-square"></i> Editar</a>
      <form method="POST" action="{{ route('admin.fornecedores.destroy', $fornecedor) }}" onsubmit="return confirm('Excluir este fornecedor?');">
        @csrf @method('DELETE')
        <button class="btn btn-danger" type="submit"><i class="far fa-trash-can"></i> Excluir</button>
      </form>
    </div>
  </div>

  <div class="feature-card" style="display:grid; gap: var(--spacing-4);">
    <div><strong>Nome:</strong> {{ $fornecedor->nome }}</div>
    <div><strong>Total de Insumos:</strong> {{ $fornecedor->insumos()->count() }}</div>
  </div>
</div></section>
@endsection
