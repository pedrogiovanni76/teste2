@extends('layouts.app')

@section('title', 'Home - SIMULARE EMPRESARIAL')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-container">
        <div class="hero-content">
            <h1 class="hero-title">
                Bem-vindo ao <span class="highlight">SIMULARE EMPRESARIAL</span>
            </h1>
            <p class="hero-subtitle">
                Plataforma completa para simulação empresarial e gestão de jogos educacionais
            </p>
            <div class="hero-actions">
                <a href="{{ route('admin.jogos.index') }}" class="btn btn-primary">
                    <i class="fas fa-play"></i>
                    Iniciar Simulação
                </a>
                <a href="" class="btn btn-secondary">
                    <i class="fas fa-info-circle"></i>
                    Saiba Mais
                </a>
            </div>
        </div>
        <div class="hero-image">
            <div class="floating-card card-1">
                <i class="fas fa-chart-pie"></i>
                <span>Análise de Dados</span>
            </div>
            <div class="floating-card card-2">
                <i class="fas fa-users"></i>
                <span>Gestão de Equipes</span>
            </div>
            <div class="floating-card card-3">
                <i class="fas fa-trophy"></i>
                <span>Ranking</span>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="stats-container">
        <div class="stat-card" data-stat="games">
            <div class="stat-icon">
                <i class="fas fa-gamepad"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $stats['active_games'] ?? 0 }}</h3>
                <p class="stat-label">Jogos Ativos</p>
            </div>
        </div>

        <div class="stat-card" data-stat="users">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $stats['total_users'] ?? 0 }}</h3>
                <p class="stat-label">Usuários Cadastrados</p>
            </div>
        </div>

        <div class="stat-card" data-stat="scenarios">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $stats['total_scenarios'] ?? 0}}</h3>
                <p class="stat-label">Cenários Criados</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-gamepad"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $stats['total_games'] }}</h3>
                <p class="stat-label">Jogos Totais</p>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="features-container">
        <div class="section-header">
            <h2 class="section-title">Principais Funcionalidades</h2>
            <p class="section-subtitle">Descubra tudo o que nossa plataforma pode oferecer</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-gamepad"></i>
                </div>
                <h3 class="feature-title">Gestão de Jogos</h3>
                <p class="feature-description">
                    Crie, gerencie e monitore jogos empresariais com facilidade e eficiência.
                </p>
                <a href="{{ route('admin.jogos.index') }}" class="feature-link">
                    Explorar <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="feature-title">Cenários Dinâmicos</h3>
                <p class="feature-description">
                    Configure cenários realistas com insumos e fornecedores personalizáveis.
                </p>
                <a href="{{ route('admin.cenarios.index') }}" class="feature-link">
                    Configurar <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h3 class="feature-title">Análise de Resultados</h3>
                <p class="feature-description">
                    Acompanhe o desempenho dos participantes com relatórios detalhados.
                </p>
                <a href="" class="feature-link">
                    Ver Relatórios <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="feature-title">Colaboração</h3>
                <p class="feature-description">
                    Facilite a colaboração entre equipes e mediadores em tempo real.
                </p>
                {{-- <a href="{{ route('') }}" class="feature-link"> --}}
                    Colaborar <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Recent Activity Section -->
{{-- <section class="activity-section">
    <div class="activity-container">
        <div class="section-header">
            <h2 class="section-title">Atividades Recentes</h2>
            <a href="{{ route('activities.index') }}" class="btn btn-outline">Ver Todas</a>
        </div> --}}

        {{-- <div class="activity-list">
            @forelse($recent_activities ?? [] as $activity)
            <div class="activity-item">
                <div class="activity-icon {{ $activity->type ?? 'success' }}">
                    <i class="fas fa-{{ $activity->icon ?? 'check' }}"></i>
                </div>
                <div class="activity-content">
                    <h4 class="activity-title">{{ $activity->title }}</h4>
                    <p class="activity-description">{{ $activity->description }}</p>
                    <span class="activity-time">{{ $activity->created_at->diffForHumans() }}</span>
                </div>
            </div>
            @empty
            <div class="activity-item">
                <div class="activity-icon success">
                    <i class="fas fa-check"></i>
                </div>
                <div class="activity-content">
                    <h4 class="activity-title">Novo jogo criado</h4>
                    <p class="activity-description">Jogo "Coordenação Industrial" foi criado com sucesso</p>
                    <span class="activity-time">Há 2 horas</span>
                </div>
            </div>

            <div class="activity-item">
                <div class="activity-icon info">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="activity-content">
                    <h4 class="activity-title">Novos usuários registrados</h4>
                    <p class="activity-description">15 novos usuários se cadastraram hoje</p>
                    <span class="activity-time">Há 4 horas</span>
                </div>
            </div>

            <div class="activity-item">
                <div class="activity-icon warning">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="activity-content">
                    <h4 class="activity-title">Atualização do sistema</h4>
                    <p class="activity-description">Sistema será atualizado para nova versão</p>
                    <span class="activity-time">Há 6 horas</span>
                </div>
            </div>
            @endforelse
        </div> --}}
    </div>
</section>
@endsection

@push('scripts')
{{-- <script>
    // Home page specific scripts
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-update stats every 30 seconds
        setInterval(function() {
            fetch('{{ route('api.stats') }}')
                .then(response => response.json())
                .then(data => {
                    BladeIntegration.updateStats(data);
                })
                .catch(error => console.log('Stats update failed:', error));
        }, 30000);
    });
</script> --}}
@endpush