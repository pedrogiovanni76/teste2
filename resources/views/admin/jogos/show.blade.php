@extends('layouts.app')

@section('title', 'Jogo: ' . $jogo->nome)
@section('content')
<div class="container py-4">

  {{-- Breadcrumb + voltar --}}
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="{{ route('admin.jogos.index') }}">Jogos</a></li>
      <li class="breadcrumb-item active" aria-current="page">{{ $jogo->nome }}</li>
    </ol>
  </nav>

  {{-- Header / Hero --}}
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
          <h1 class="h3 mb-1">
            {{ $jogo->nome }}
            <span class="ms-2 align-middle badge {{ $jogo->status === 'ativo' ? 'bg-success' : 'bg-secondary' }}">
              {{ $jogo->status }}
            </span>
          </h1>
          <div class="text-muted">
            Código: <code>{{ $jogo->codigo }}</code>
          </div>
        </div>

        <div class="d-flex gap-2">
          @can('update_jogo')
            @if (Route::has('jogos.edit'))
              <a href="{{ route('admin.jogos.edit', $jogo) }}" class="btn btn-primary">
                Editar jogo
              </a>
            @endif
            @if(Route::has('admin.jogos.usuarios.index'))
              <a href="{{ route('admin.jogos.usuarios.index', $jogo) }}" class="btn btn-outline-primary">
                Usuários do jogo
              </a>
            @endif
          @endcan
        @if(Route::has('admin.jogos.empresas.index'))
          <a href="{{ route('admin.jogos.empresas.index', $jogo) }}" class="btn btn-outline-primary">
            Empresas do jogo
          </a>
        @endif
          <a href="{{ route('admin.jogos.index') }}" class="btn btn-outline-secondary">Voltar</a>
        </div>
      </div>

      {{-- Meta cards --}}
      <div class="row g-3 mt-3">
        <div class="col-6 col-md-3">
          <div class="p-3 border rounded-3 bg-light h-100">
            <div class="text-muted small mb-1">Período atual</div>
            <div class="fs-5 fw-semibold">{{ $jogo->periodo_atual }}</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="p-3 border rounded-3 bg-light h-100">
            <div class="text-muted small mb-1">Cenário</div>
            <div class="fw-semibold">{{ $jogo->cenario?->nome ?? '—' }}</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="p-3 border rounded-3 bg-light h-100">
            <div class="text-muted small mb-1">Empresas</div>
            <div class="fs-5 fw-semibold">{{ $empresas->count() }}</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="p-3 border rounded-3 bg-light h-100">
            <div class="text-muted small mb-1">Usuários no jogo</div>
            <div class="fs-5 fw-semibold">{{ $totalUsuarios }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Filtro rápido (client-side) --}}
  <div class="d-flex align-items-center justify-content-between mb-2">
    <h2 class="h5 mb-0">Empresas & usuários</h2>
    <div class="ms-auto" style="max-width: 280px;">
      <input id="filtro" type="text" class="form-control" placeholder="Filtrar por nome/empresa">
    </div>
  </div>

  {{-- Empresas + usuários (accordion) --}}
  @if ($empresas->isEmpty())
    <div class="text-muted">Nenhuma empresa vinculada a este jogo.</div>
  @else
    <div class="accordion" id="empresasAccordion">
      @foreach ($empresas as $idx => $empresa)
        @php
          $collapseId = 'empresa-'.$empresa->id;
          $open = $idx === 0 ? 'show' : '';
        @endphp

        <div class="accordion-item empresa-item mb-2">
          <h2 class="accordion-header" id="heading-{{ $collapseId }}">
            <button class="accordion-button {{ $open ? '' : 'collapsed' }}" type="button"
                    data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}"
                    aria-expanded="{{ $open ? 'true' : 'false' }}"
                    aria-controls="{{ $collapseId }}">
              <div class="d-flex w-100 justify-content-between align-items-center">
                <div class="me-3">
                  <span class="fw-semibold empresa-nome">{{ $empresa->nome }}</span>
                  @if($empresa->codigo)
                    <span class="text-muted small ms-2">({{ $empresa->codigo }})</span>
                  @endif
                </div>
                <span class="badge bg-primary">{{ $empresa->users->count() }} usuário(s)</span>
              </div>
            </button>
          </h2>
          <div id="{{ $collapseId }}" class="accordion-collapse collapse {{ $open }}" aria-labelledby="heading-{{ $collapseId }}" data-bs-parent="#empresasAccordion">
            <div class="accordion-body p-0">
              @if ($empresa->users->isEmpty())
                <div class="p-3 text-muted">Nenhum usuário alocado nesta empresa para este jogo.</div>
              @else
                <ul class="list-group list-group-flush">
                  @foreach ($empresa->users as $u)
                    <li class="list-group-item d-flex justify-content-between align-items-center user-item">
                      <div>
                        <div class="fw-semibold user-nome">{{ $u->name }}</div>
                        <div class="text-muted small">{{ $u->email }}</div>
                      </div>
                      @if ($u->pivot?->created_at)
                        <span class="text-muted small">
                          desde {{ \Carbon\Carbon::parse($u->pivot->created_at)->format('d/m/Y H:i') }}
                        </span>
                      @endif
                    </li>
                  @endforeach
                </ul>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif

  {{-- Ações secundárias (exemplo; ajuste para suas rotas/políticas) --}}
  <div class="mt-4 d-flex gap-2">
    @can('update_jogo')
      @if (Route::has('admin.jogos.edit'))
        <a href="{{ route('admin.jogos.edit', $jogo) }}" class="btn btn-primary">Editar jogo</a>
      @endif
    @endcan
    <a href="{{ route('admin.jogos.index') }}" class="btn btn-outline-secondary">Voltar</a>
  </div>
</div>

@push('scripts')
<script>
  // Filtro simples por texto (empresa/usuário/email)
  (function(){
    const input = document.getElementById('filtro');
    if (!input) return;

    input.addEventListener('input', function(){
      const term = this.value.toLowerCase();
      document.querySelectorAll('.empresa-item').forEach(card => {
        const empresaNome = (card.querySelector('.empresa-nome')?.textContent || '').toLowerCase();

        // Se houver usuários, checa se algum bate também
        const usuarios = Array.from(card.querySelectorAll('.user-item'));
        const matchUsuario = usuarios.some(li => {
          const nome = (li.querySelector('.user-nome')?.textContent || '').toLowerCase();
          const email = (li.querySelector('.text-muted.small')?.textContent || '').toLowerCase();
          return nome.includes(term) || email.includes(term);
        });

        const show = !term || empresaNome.includes(term) || matchUsuario;
        card.style.display = show ? '' : 'none';
      });
    });
  })();
</script>
@endpush
@endsection