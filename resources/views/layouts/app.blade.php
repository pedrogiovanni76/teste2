<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIMULARE EMPRESARIAL')</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <div class="header-content">
                <!-- Logo -->
                <div class="logo">
                    <h1><a href="{{ route('home') }}">{{ config('app.name', 'Simulare Empresarial') }}</a></h1>
                    <span class="logo-subtitle">Sistema de Simulação</span>
                </div>

                <!-- Navigation -->
                <nav class="main-nav">
                    <ul class="nav-list">
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link">
                                <i class="fas fa-gamepad"></i>
                                Jogos
                                <i class="fas fa-chevron-down dropdown-icon"></i>
                            </a>
                            <div class="dropdown-menu">
                                <a href="{{ route('admin.jogos.index') }}" class="dropdown-item">
                                    <i class="fas fa-list"></i>
                                    Lista de Jogos
                                </a>
                                <a href="{{ route('admin.jogos.create') }}" class="dropdown-item">
                                    <i class="fas fa-plus-circle"></i>
                                    Criar Novo Jogo
                                </a>
                                {{-- <a href="{{ route('jogos.history') }}" class="dropdown-item">
                                    <i class="fas fa-history"></i>
                                    Histórico
                                </a> --}}
                            </div>
                        </li>

                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link">
                                <i class="fas fa-chart-line"></i>
                                Cenários
                                <i class="fas fa-chevron-down dropdown-icon"></i>
                            </a>
                            <div class="dropdown-menu">
                                <a href="{{ url('/cenarios') }}" class="dropdown-item">
                                    <i class="fas fa-diagram-project"></i>
                                    Criar Cenário
                                </a>
                                <a href="{{ url('/insumos') }}" class="dropdown-item">
                                    <i class="fas fa-boxes-stacked"></i>
                                    Criar Insumo
                                </a>
                                <a href="{{ url('/fornecedores') }}" class="dropdown-item">
                                    <i class="fas fa-truck"></i>
                                    Criar Fornecedor
                                </a>
                            </div>
                        </li>

                        @can('manage-users')
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link">
                                <i class="fas fa-users"></i>
                                Usuários
                                <i class="fas fa-chevron-down dropdown-icon"></i>
                            </a>
                            {{-- <div class="dropdown-menu">
                                <a href="{{ route('users.create') }}" class="dropdown-item">
                                    <i class="fas fa-user-plus"></i>
                                    Adicionar Usuário
                                </a>
                                <a href="{{ route('users.index') }}" class="dropdown-item">
                                    <i class="fas fa-users-cog"></i>
                                    Gerenciar Usuários
                                </a>
                            </div> --}}
                        </li>
                        @endcan

                        <li class="nav-item">
                            {{-- <a href="{{ route('guide') }}" class="nav-link"> --}}
                                {{-- <i class="fas fa-question-circle"></i>
                                Guia do Mediador
                            </a> --}}
                        </li>
                    </ul>
                </nav>

                <!-- User Info -->
                <div class="user-info">
                    <div class="user-details">
                        <span class="user-email">{{ Auth::user()->email ?? 'admin@admin.com' }}</span>
                        <a href="" class="logout-btn"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i>
                            Sair
                        </a>
                        <form id="logout-form" action="" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3 class="footer-title">SIMULARE EMPRESARIAL</h3>
                    <p class="footer-description">
                        Plataforma completa para simulação empresarial e educação corporativa.
                    </p>
                </div>

                <div class="footer-section">
                    <h4 class="footer-subtitle">Links Úteis</h4>
                    <ul class="footer-links">
                        {{-- <li><a href="{{ route('terms') }}">Termos de Uso</a></li>
                        <li><a href="{{ route('privacy') }}">Política de Privacidade</a></li>
                        <li><a href="{{ route('support') }}">Suporte</a></li> --}}
                    </ul>
                </div>

                <div class="footer-section">
                    <h4 class="footer-subtitle">Contato</h4>
                    <ul class="footer-links">
                        <li><a href="mailto:{{ config('mail.contact', 'contato@simulare.com') }}">
                            {{ config('mail.contact', 'contato@simulare.com') }}
                        </a></li>
                        <li><a href="tel:{{ config('app.phone', '+5511999999999') }}">
                            {{ config('app.phone', '(11) 99999-9999') }}
                        </a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
    
    <!-- Laravel Integration Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(Auth::check())
                // Update user info
                BladeIntegration.updateUserInfo({
                    name: '{{ Auth::user()->name ?? '' }}',
                    email: '{{ Auth::user()->email ?? '' }}',
                    avatar: '{{ Auth::user()->avatar ?? '' }}'
                });
            @endif
            
            @if(isset($stats))
                // Update statistics if available
                BladeIntegration.updateStats({!! json_encode($stats) !!});
            @endif
        });
    </script>
</body>
</html>