<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Espace propriétaire') · Cadastre</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    @vite(['resources/css/app.css','resources/css/property.css','resources/js/app.js'])
    @stack('styles')
</head>
<body>

<div class="owner-shell">

    <!-- ================= SIDEBAR ================= -->
    <aside class="owner-sidebar">
        <div class="sidebar-brand">
            <div class="mark">C</div>
            <div>
                <div class="brand-name">Cadastre</div>
                <div class="brand-sub">Espace propriétaire</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <span class="nav-group-label">Aperçu</span>
            <a href="{{ route('owner.dashboard') }}" class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> Tableau de bord
            </a>
            <span class="nav-group-label">Gestion</span>
            <a href="{{ route('owner.properties') }}" class="nav-link {{ request()->routeIs('owner.properties') ? 'active' : '' }}">
                <i class="bi bi-houses"></i> Mes biens
            </a>
            <a href="{{ route('owner.properties.create') }}" class="nav-link {{ request()->routeIs('owner.properties.create') ? 'active' : '' }}">
                <i class="bi bi-plus-square"></i> Ajouter un bien
            </a>
            <a href="{{ route('owner.contracts') }}" class="nav-link {{ request()->routeIs('owner.contracts') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Contrats
            </a>
            <a href="{{ route('owner.requests.index') }}" class="nav-link {{ request()->routeIs('owner.requests.*') ? 'active' : '' }}">
                <i class="bi bi-inbox"></i> Demandes reçues
            </a>
            <a href="{{ route('owner.payments') }}" class="nav-link {{ request()->routeIs('owner.payments') ? 'active' : '' }}">
                <i class="bi bi-cash-coin"></i> Paiements
            </a>

            <span class="nav-group-label">Compte</span>
            <a href="{{ route('owner.profile') }}" class="nav-link {{ request()->routeIs('owner.profile') ? 'active' : '' }}">
                <i class="bi bi-person"></i> Profil
            </a>
        </nav>

        <div class="sidebar-foot">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="nav-link logout-link" type="submit">
                    <i class="bi bi-box-arrow-left"></i> Déconnexion
                </button>
            </form>
        </div>
    </aside>

    <!-- ================= MAIN ================= -->
    <div class="owner-main">

        <!-- ================= NAVBAR ================= -->
        <header class="owner-navbar">
            <button class="sidebar-toggle" id="sidebarToggle" type="button">
                <i class="bi bi-list"></i>
            </button>

            <div class="navbar-title">
                <span class="owner-eyebrow">@yield('eyebrow', 'Registre du propriétaire')</span>
                <h1>@yield('page-title', 'Tableau de bord')</h1>
            </div>

            <div class="navbar-actions">
                <button class="nav-icon-btn" type="button" title="Notifications">
                    <i class="bi bi-bell"></i>
                </button>
                <div class="navbar-user">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div class="user-meta">
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">Propriétaire</div>
                    </div>
                </div>
            </div>
        </header>

        <main class="owner-content">
            @if (session('success'))
                <div class="alert-ledger alert-success">
                    <i class="bi bi-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @yield('content')
        </main>

    </div>
</div>

<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', function () {
        document.querySelector('.owner-shell').classList.toggle('sidebar-collapsed');
    });
</script>

@stack('scripts')
</body>
</html>