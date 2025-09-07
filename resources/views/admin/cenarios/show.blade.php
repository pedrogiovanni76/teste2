@extends('layouts.app')
@section('title', 'Detalhes do Cenário - SIMULARE')
@section('content')
<section class="section"><div class="container">
  <div class="section-header" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
    <h2 class="section-title"><i class="fas fa-diagram-project"></i> {{ $cenario->nome }}</h2>
    <div style="display:flex;gap:var(--spacing-2);">
      <a class="btn btn-secondary" href="{{ route('admin.cenarios.edit', $cenario) }}"><i class="far fa-pen-to-square"></i> Editar</a>
      <form method="POST" action="{{ route('admin.cenarios.destroy', $cenario) }}" onsubmit="return confirm('Excluir este cenário?');">
        @csrf @method('DELETE')
        <button class="btn btn-danger" type="submit"><i class="far fa-trash-can"></i> Excluir</button>
      </form>
    </div>
  </div>

  <div class="feature-card" style="display:grid; gap: var(--spacing-4);">
    <div><strong>Versão:</strong> {{ $cenario->versao ?? '—' }}</div>
    <div><strong>Descrição:</strong><br>{{ $cenario->descricao ?? '—' }}</div>
    <div><strong>Insumos:</strong> {{ $cenario->insumos()->count() }}</div>
  </div>
</div></section>
@endsection
