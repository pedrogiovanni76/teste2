@extends('layouts.app')

@section('content')
<div class="container py-4">
  <h1 class="mb-3">Todos os jogos</h1>

  <form class="row g-2 mb-3" method="get" action="{{ route('admin.jogos.index') }}">
    <div class="col-auto">
      <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Buscar por nome ou código">
    </div>
    <div class="col-auto">
      <button class="btn btn-primary">Buscar</button>
    </div>
  </form>

  @can('create_jogo')
    <a href="{{ route('admin.jogos.create') }}" class="btn btn-primary mb-3">Criar jogo</a>
  @endcan

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>Nome</th>
          <th>Código</th>
          <th>Cenário</th>
          <th>Status</th>
          <th>Período</th>
          <th>#Empresas</th>
          <th>#Usuários</th>
          <th>Criado em</th>
          <th style="width: 1%;">Ações</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($jogos as $jogo)
          <tr>
            <td>{{ $jogo->nome }}</td>
            <td><code>{{ $jogo->codigo }}</code></td>
            <td>{{ $jogo->cenario?->nome ?? '—' }}</td>
            <td>
              <span class="badge {{ $jogo->status === 'ativo' ? 'bg-success' : 'bg-secondary' }}">
                {{ $jogo->status }}
              </span>
            </td>
            <td>{{ $jogo->periodo_atual }}</td>
            <td>{{ $jogo->empresas_count }}</td>
            <td>{{ $jogo->usuarios_count }}</td>
            <td>{{ optional($jogo->created_at)->format('d/m/Y H:i') }}</td>
            <td class="text-nowrap">
              <a href="{{ route('admin.jogos.show', $jogo) }}" class="btn btn-sm btn-outline-primary">Ver</a>
              @can('update_jogo')
                <a href="{{ route('admin.jogos.edit', $jogo) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
              @endcan
              @can('delete_jogo')
                <form action="{{ route('admin.jogos.destroy', $jogo) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Tem certeza que deseja excluir este jogo? Esta ação não pode ser desfeita.')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                </form>
              @endcan
            </td>
          </tr>
        @empty
          <tr><td colspan="9" class="text-muted">Nenhum jogo encontrado.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{ $jogos->links() }}
</div>
@endsection