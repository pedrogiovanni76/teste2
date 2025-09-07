@extends('layouts.app')
@section('title', 'Insumos - SIMULARE')
@section('content')
<section class="section">
  <div class="container">
    <div class="section-header" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
      <div>
        <h2 class="section-title">Insumos</h2>
        <p class="section-subtitle">Cadastre insumos vinculando ao cenário e fornecedor</p>
      </div>
      <a href="{{ route('admin.insumos.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Novo Insumo</a>
    </div>

    <form method="GET" action="{{ route('admin.insumos.index') }}" style="margin-bottom: var(--spacing-6); display:flex; gap: var(--spacing-3);">
      <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Buscar insumos..."
             class="input" style="flex:1; padding: var(--spacing-4); border-radius: var(--border-radius-lg); border:1px solid var(--gray-200);" />
      <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i> Buscar</button>
    </form>

    <div class="features-grid">
      @forelse($insumos as $insumo)
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-box"></i></div>
          <h4 class="feature-title">{{ $insumo->nome }}</h4>
          <p class="feature-description" style="min-height:3.5rem;">
            {{ Str::limit($insumo->descricao, 140) }}<br>
            <small>Cenário: {{ $insumo->cenario->nome ?? '—' }} • Fornecedor: {{ $insumo->fornecedor->nome ?? '—' }}</small><br>
            <small>Unidade: {{ $insumo->unidade ?? '—' }} • Custo: {{ number_format($insumo->custo_unitario ?? 0, 2, ',', '.') }}</small>
          </p>
          <div class="card-actions">
            <a class="link" href="{{ route('admin.insumos.show', $insumo) }}"><i class="far fa-eye"></i> Ver</a>
            <a class="link" href="{{ route('admin.insumos.edit', $insumo) }}"><i class="far fa-pen-to-square"></i> Editar</a>
            <form method="POST" action="{{ route('admin.insumos.destroy', $insumo) }}" onsubmit="return confirm('Excluir este insumo?');">@csrf @method('DELETE')
              <button class="link" type="submit" style="background:none;border:none;padding:0;"><i class="far fa-trash-can"></i> Excluir</button>
            </form>
          </div>
        </div>
      @empty
        <div class="feature-card">
          <p class="feature-description">Nenhum insumo encontrado.</p>
          <a class="btn btn-primary" href="{{ route('admin.insumos.create') }}"><i class="fas fa-plus"></i> Criar insumo</a>
        </div>
      @endforelse
    </div>

    <div style="margin-top: var(--spacing-6);">{{ $insumos->links() }}</div>
  </div>
</section>
@endsection
