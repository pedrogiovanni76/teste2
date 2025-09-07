@extends('layouts.app')
@section('title', 'Detalhes do Insumo - SIMULARE')
@section('content')
<section class="section"><div class="container">
  <div class="section-header" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
    <h2 class="section-title"><i class="fas fa-box"></i> {{ $insumo->nome }}</h2>
    <div style="display:flex;gap:var(--spacing-2);">
      <a class="btn btn-secondary" href="{{ route('admin.insumos.edit', $insumo) }}"><i class="far fa-pen-to-square"></i> Editar</a>
      <form method="POST" action="{{ route('admin.insumos.destroy', $insumo) }}" onsubmit="return confirm('Excluir este insumo?');">
        @csrf @method('DELETE')
        <button class="btn btn-danger" type="submit"><i class="far fa-trash-can"></i> Excluir</button>
      </form>
    </div>
  </div>

  <div class="feature-card" style="display:grid; gap: var(--spacing-4);">
    <div><strong>Descrição:</strong><br>{{ $insumo->descricao ?? '—' }}</div>
    <div><strong>Cenário:</strong> {{ $insumo->cenario->nome ?? '—' }}</div>
    <div><strong>Fornecedor:</strong> {{ $insumo->fornecedor->nome ?? '—' }}</div>
    <div><strong>Unidade:</strong> {{ $insumo->unidade ?? '—' }}</div>
    <div><strong>Custo Unitário:</strong> {{ number_format($insumo->custo_unitario ?? 0, 2, ',', '.') }}</div>
  </div>
</div></section>
@endsection
