@php
    try {
        $demandesEnAttente = \App\Models\Location::where('statut', 'en_attente')->count();
    } catch (\Throwable $e) {
        $demandesEnAttente = 0;
    }
    $utilisateur = auth()->user();
    $initiales = $utilisateur
        ? mb_strtoupper(mb_substr($utilisateur->prenom ?: $utilisateur->nom, 0, 1).mb_substr($utilisateur->nom ?: '', 0, 1))
        : 'AD';
    $titrePage = trim($__env->yieldContent('title', 'Administration'));
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titrePage }} - Location de véhicules</title>
    <script>document.documentElement.classList.add('js-reveal');</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Public Sans', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: { DEFAULT: '#1572e8', dark: '#0f56b3', violet: '#6861ce' }
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="{{ asset('assets/admin.css') }}?v=4">
</head>
<body class="admin-body">
<div class="bg-decor" aria-hidden="true">
    <span class="blob blob-1"></span>
    <span class="blob blob-2"></span>
    <span class="blob blob-3"></span>
</div>

<aside class="sidebar" id="sidebar">
    <a class="sidebar-brand" href="{{ route('admin.dashboard') }}">
        <span class="brand-logo"><i class="fa-solid fa-car-side"></i></span>
        <span class="brand-text">
            <span class="brand-title">CITECH Location</span>
            <span class="brand-sub">Administration</span>
        </span>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-section">Pilotage</div>
        <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-gauge-high"></i><span class="nav-label">Tableau de bord</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('admin.locations.*') ? 'active' : '' }}" href="{{ route('admin.locations.index') }}">
            <i class="fa-solid fa-file-signature"></i><span class="nav-label">Demandes</span>
            @if ($demandesEnAttente > 0)
                <span class="nav-badge">{{ $demandesEnAttente }}</span>
            @endif
        </a>

        <div class="nav-section">Gestion</div>
        <a class="sidebar-link {{ request()->routeIs('admin.vehicules.*') ? 'active' : '' }}" href="{{ route('admin.vehicules.index') }}">
            <i class="fa-solid fa-car"></i><span class="nav-label">Voitures</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
            <i class="fa-solid fa-layer-group"></i><span class="nav-label">Catégories</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}" href="{{ route('admin.clients.index') }}">
            <i class="fa-solid fa-users"></i><span class="nav-label">Clients</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <span><strong>CITECH</strong> · TP Location de véhicules</span>
    </div>
</aside>
<div class="sidebar-overlay" id="sidebar-overlay"></div>

<div class="main-wrap">
    <header class="topbar">
        <button type="button" class="icon-btn" id="btn-sidebar" aria-label="Afficher ou masquer le menu">
            <i class="fa-solid fa-bars-staggered"></i>
        </button>
        <div class="topbar-title">
            <span class="crumb"><a href="{{ route('admin.dashboard') }}">Accueil</a> <i class="fa-solid fa-angle-right" style="font-size:9px;"></i> {{ $titrePage }}</span>
            <h2>{{ $titrePage }}</h2>
        </div>
        <div class="topbar-right">
            <div class="clock" id="clock"></div>
            <div class="user-menu" id="user-menu">
                <button type="button" class="user-btn" id="user-menu-btn" aria-label="Menu utilisateur">
                    <span class="avatar">{{ $initiales }}</span>
                    <span>
                        <span class="u-name">{{ $utilisateur->nom_complet ?? 'Administrateur' }}</span><br>
                        <span class="u-role">Administrateur</span>
                    </span>
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="user-dropdown">
                    <div class="dd-head">
                        <div class="dd-name">{{ $utilisateur->nom_complet ?? 'Administrateur' }}</div>
                        <div class="dd-mail">{{ $utilisateur->email ?? '' }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dd-item"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main class="content">
        <div class="page">
            @yield('content')
        </div>
    </main>

    <footer class="admin-footer">
        <span>© {{ date('Y') }} <strong>CITECH Location</strong> · Administration</span>
        <span>Fait avec <i class="fa-solid fa-heart" style="color:#f25961;"></i> pour la gestion de la flotte</span>
    </footer>
</div>

@if (session('succes'))
    <div class="toast-stack" id="toast-stack">
        <div class="toast">
            <span class="toast-icon"><i class="fa-solid fa-circle-check"></i></span>
            <div class="toast-body">{{ session('succes') }}</div>
            <button type="button" class="toast-close" aria-label="Fermer"><i class="fa-solid fa-xmark"></i></button>
            <span class="toast-bar"></span>
        </div>
    </div>
@endif
@if (session('erreur'))
    <div class="toast-stack" id="toast-stack">
        <div class="toast erreur">
            <span class="toast-icon"><i class="fa-solid fa-circle-exclamation"></i></span>
            <div class="toast-body">{{ session('erreur') }}</div>
            <button type="button" class="toast-close" aria-label="Fermer"><i class="fa-solid fa-xmark"></i></button>
            <span class="toast-bar"></span>
        </div>
    </div>
@endif

<script src="{{ asset('assets/admin.js') }}?v=4"></script>
@stack('scripts')
</body>
</html>
