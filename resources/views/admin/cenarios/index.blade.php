@extends('layouts.app')
@section('title', 'Cenários - SIMULARE')
@section('content')
<section class="section">
  <div class="container">
    <div class="section-header" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
      <div>
        <h2 class="section-title">Cenários</h2>
        <p class="section-subtitle">Gerencie cenários cadastrados</p>
      </div>
      <a href="{{ route('admin.cenarios.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Novo Cenário
      </a>
    </div>

    <form method="GET" action="{{ route('admin.cenarios.index') }}" style="margin-bottom: var(--spacing-6); display:flex; gap: var(--spacing-3);">
      <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Buscar por nome, versão, descrição..."
             class="input" style="flex:1; padding: var(--spacing-4); border-radius: var(--border-radius-lg); border:1px solid var(--gray-200);" />
      <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i> Buscar</button>
    </form>

    <div class="features-grid">
      @forelse($cenarios as $cenario)
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-diagram-project"></i></div>
          <h4 class="feature-title">{{ $cenario->nome }}</h4>
          <p class="feature-description" style="min-height: 3.5rem;">
            Versão {{ $cenario->versao ?? '—' }}<br>{{ Str::limit($cenario->descricao, 140) }}
          </p>
          <div class="card-actions">
            <a class="link" href="{{ route('admin.cenarios.show', $cenario) }}"><i class="far fa-eye"></i> Ver</a>
            <a class="link" href="{{ route('admin.cenarios.edit', $cenario) }}"><i class="far fa-pen-to-square"></i> Editar</a>
            <form method="POST" action="{{ route('admin.cenarios.destroy', $cenario) }}" onsubmit="return confirm('Tem certeza que deseja excluir este cenário?');">
              @csrf @method('DELETE')
              <button class="link" type="submit" style="background:none;border:none;padding:0;"><i class="far fa-trash-can"></i> Excluir</button>
            </form>
          </div>
        </div>
      @empty
        <div class="feature-card">
          <p class="feature-description">Nenhum cenário encontrado.</p>
          <a class="btn btn-primary" href="{{ route('admin.cenarios.create') }}"><i class="fas fa-plus"></i> Criar primeiro cenário</a>
        </div>
      @endforelse
    </div>

    <div style="margin-top: var(--spacing-6);">
      {{ $cenarios->links() }}
    </div>
  </div>
</section>
@endsection
