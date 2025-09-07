@extends('layouts.app')

@section('title', 'Editar Jogo: ' . $jogo->nome)

@section('content')
<div class="container py-4">

  {{-- Breadcrumb + voltar --}}
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="{{ route('admin.jogos.index') }}">Jogos</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.jogos.show', $jogo) }}">{{ $jogo->nome }}</a></li>
      <li class="breadcrumb-item active" aria-current="page">Editar</li>
    </ol>
  </nav>

  {{-- Alerts --}}
  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="alert alert-danger">
      <div class="fw-semibold mb-1">Corrija os erros abaixo:</div>
      <ul class="mb-0">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  {{-- Card: Dados do jogo --}}
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Dados do jogo</h1>
        <a href="{{ route('admin.jogos.show', $jogo) }}" class="btn btn-outline-secondary">Voltar</a>
      </div>

      <form action="{{ route('admin.jogos.update', $jogo) }}" method="POST" class="row g-3">
        @csrf
        @method('PUT')

        <div class="col-md-6">
          <label class="form-label">Nome</label>
          <input type="text" name="nome" value="{{ old('nome', $jogo->nome) }}" class="form-control" required>
          @error('nome') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="ativo"   @selected(old('status',$jogo->status)==='ativo')>Ativo</option>
            <option value="inativo" @selected(old('status',$jogo->status)==='inativo')>Inativo</option>
          </select>
          @error('status') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
          <label class="form-label">Cenário</label>
          <select name="cenario_id" class="form-select" required>
            @foreach ($cenarios as $c)
              <option value="{{ $c->id }}" @selected(old('cenario_id', $jogo->cenario_id)==$c->id)>{{ $c->nome }}</option>
            @endforeach
          </select>
          @error('cenario_id') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
          <label class="form-label">Código</label>
          <input type="text" class="form-control" value="{{ $jogo->codigo }}" disabled>
        </div>

        <div class="col-md-3">
          <label class="form-label">Período atual</label>
          <input type="number" class="form-control" value="{{ $jogo->periodo_atual }}" disabled>
          <div class="form-text">O período inicia em 1 e avança por ação do sistema.</div>
        </div>

        <div class="col-12">
          <button class="btn btn-primary">Salvar alterações</button>
        </div>
      </form>
    </div>
  </div>

  <div class="row g-4">
    {{-- Card: Empresas do jogo --}}
    <div class="col-lg-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Empresas do jogo</h2>
          </div>

          {{-- Adicionar empresa ao jogo --}}
          <form action="{{ route('admin.jogos.empresas.store', $jogo) }}" method="POST" class="row g-2 align-items-end mb-3">
            @csrf
            <div class="col-8">
              <label class="form-label">Adicionar empresa existente</label>
              <select name="empresa_id" class="form-select" required>
                <option value="">Selecione...</option>
                @foreach ($todasEmpresas as $e)
                  <option value="{{ $e->id }}">{{ $e->nome }} @if($e->codigo) ({{ $e->codigo }}) @endif</option>
                @endforeach
              </select>
            </div>
            <div class="col-4">
              <button class="btn btn-primary w-100">Vincular</button>
            </div>
          </form>

          {{-- Lista de empresas já vinculadas --}}
          @if ($empresas->isEmpty())
            <div class="text-muted">Nenhuma empresa vinculada.</div>
          @else
            <div class="table-responsive">
              <table class="table table-striped align-middle">
                <thead>
                  <tr>
                    <th>Empresa</th>
                    <th class="text-center"># Usuários</th>
                    <th style="width:1%;">Ações</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($empresas as $empresa)
                    <tr>
                      <td>
                        <div class="fw-semibold">{{ $empresa->nome }}</div>
                        @if($empresa->codigo)<div class="text-muted small">{{ $empresa->codigo }}</div>@endif
                      </td>
                      <td class="text-center">
                        {{ method_exists($empresa,'users') ? $empresa->users->where('pivot.jogo_id',$jogo->id)->count() : '-' }}
                      </td>
                      <td class="text-nowrap">
                        <form action="{{ route('admin.jogos.empresas.destroy', [$jogo, $empresa]) }}" method="POST"
                              onsubmit="return confirm('Desvincular esta empresa do jogo?');">
                          @csrf @method('DELETE')
                          <button class="btn btn-sm btn-outline-danger">Desvincular</button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </div>

    {{-- Card: Usuários do jogo --}}
    <div class="col-lg-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Usuários do jogo</h2>
            @if (Route::has('admin.jogos.usuarios.index'))
              <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.jogos.usuarios.index', $jogo) }}">
                Ver lista completa
              </a>
            @endif
          </div>

          {{-- Adicionar usuário ao jogo --}}
          <form action="{{ route('admin.jogos.usuarios.store', $jogo) }}" method="POST" class="row g-2 align-items-end mb-3" id="formAddUser">
            @csrf
            <div class="col-12">
              <label class="form-label">Usuário</label>
              <select name="user_id" class="form-select" required>
                <option value="">Selecione...</option>
                @foreach ($usuariosDisponiveis as $u)
                  <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Papel</label>
              <select name="papel" class="form-select" id="papelAdd">
                <option value="diretor">Diretor (padrão)</option>
                <option value="coordenador">Coordenador</option>
                <option value="observador">Observador</option>
                <option value="mediador">Mediador (sem empresa)</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Empresa (não para mediador)</label>
              <select name="empresa_id" class="form-select" id="empresaAdd">
                <option value="">Selecione...</option>
                @foreach ($empresas as $e)
                  <option value="{{ $e->id }}">{{ $e->nome }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-12">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="ativo" id="ativoAdd" checked>
                <label class="form-check-label" for="ativoAdd">Ativo</label>
              </div>
            </div>

            <div class="col-12">
              <button class="btn btn-primary">Adicionar usuário</button>
            </div>
          </form>

          {{-- Lista/editar usuários já no jogo --}}
          @if ($jogoUsuarios->isEmpty())
            <div class="text-muted">Nenhum usuário vinculado ao jogo.</div>
          @else
            <div class="table-responsive">
              <table class="table table-striped align-middle">
                <thead>
                  <tr>
                    <th>Usuário</th>
                    <th>Papel</th>
                    <th>Empresa</th>
                    <th>Ativo</th>
                    <th style="width:1%;">Ações</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($jogoUsuarios as $ju)
                    <tr>
                      <td>
                        <div class="fw-semibold">{{ $ju->user?->name }}</div>
                        <div class="text-muted small">{{ $ju->user?->email }}</div>
                      </td>

                      <td class="text-nowrap">
                        <form action="{{ route('admin.jogos.usuarios.update', [$jogo, $ju]) }}" method="POST" class="d-flex gap-2 align-items-center">
                          @csrf @method('PUT')
                          <select name="papel" class="form-select form-select-sm papelSel" style="min-width: 150px;">
                            <option value="diretor"     @selected($ju->papel==='diretor')>Diretor</option>
                            <option value="coordenador" @selected($ju->papel==='coordenador')>Coordenador</option>
                            <option value="observador"  @selected($ju->papel==='observador')>Observador</option>
                            <option value="mediador"    @selected($ju->papel==='mediador')>Mediador</option>
                          </select>
                      </td>

                      <td style="min-width: 180px;">
                          <select name="empresa_id" class="form-select form-select-sm empresaSel">
                            <option value="">—</option>
                            @foreach ($empresas as $e)
                              <option value="{{ $e->id }}" @selected($ju->empresa_id === $e->id)>{{ $e->nome }}</option>
                            @endforeach
                          </select>
                      </td>

                      <td class="text-center">
                        <div class="form-check d-inline-block">
                          <input type="checkbox" class="form-check-input" name="ativo" value="1" id="ativo-{{ $ju->id }}" @checked($ju->ativo)>
                          <label class="form-check-label" for="ativo-{{ $ju->id }}"></label>
                        </div>
                      </td>

                      <td class="text-nowrap">
                          <button class="btn btn-sm btn-primary">Salvar</button>
                        </form>

                        <form action="{{ route('admin.jogos.usuarios.destroy', [$jogo, $ju]) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Remover este usuário do jogo?');">
                          @csrf @method('DELETE')
                          <button class="btn btn-sm btn-outline-danger">Remover</button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
// Desabilita seleção de empresa quando papel = mediador (forms: add e linhas de edição)
(function(){
  const toggleEmpresa = (papelSelect, empresaSelect) => {
    const isMediador = papelSelect.value === 'mediador';
    empresaSelect.disabled = isMediador;
    if (isMediador) empresaSelect.value = '';
  };

  // Form de adicionar
  const papelAdd = document.getElementById('papelAdd');
  const empresaAdd = document.getElementById('empresaAdd');
  if (papelAdd && empresaAdd) {
    toggleEmpresa(papelAdd, empresaAdd);
    papelAdd.addEventListener('change', () => toggleEmpresa(papelAdd, empresaAdd));
  }

  // Linhas de edição
  document.querySelectorAll('select.papelSel').forEach((sel, idx) => {
    const empresaSel = document.querySelectorAll('select.empresaSel')[idx];
    if (!empresaSel) return;
    toggleEmpresa(sel, empresaSel);
    sel.addEventListener('change', () => toggleEmpresa(sel, empresaSel));
  });
})();
</script>
@endpush
@endsection
