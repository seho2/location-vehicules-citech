<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Administration') - Location de véhicules</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; background: #f3f5f9; color: #1f2937; }
        a { color: #2563eb; text-decoration: none; }
        header.topbar { background: #111827; color: #fff; padding: 0 24px; display: flex; align-items: center; justify-content: space-between; height: 56px; }
        header.topbar .brand { font-weight: 700; font-size: 18px; }
        header.topbar nav a { color: #d1d5db; margin-left: 18px; font-size: 14px; }
        header.topbar nav a:hover { color: #fff; }
        header.topbar form { display: inline; margin-left: 18px; }
        header.topbar button.lien { background: none; border: none; color: #fca5a5; cursor: pointer; font-size: 14px; }
        main { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        h1 { font-size: 22px; margin: 0 0 16px; }
        .carte { background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,.08); margin-bottom: 20px; }
        .grille { display: grid; gap: 16px; }
        .grille-4 { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
        .stat { background: #fff; border-radius: 10px; padding: 18px; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .stat .nombre { font-size: 30px; font-weight: 700; color: #2563eb; }
        .stat .libelle { font-size: 13px; color: #6b7280; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; vertical-align: middle; }
        th { color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: .04em; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 6px; border: none; cursor: pointer; font-size: 14px; background: #2563eb; color: #fff; }
        .btn:hover { background: #1d4ed8; }
        .btn-secondaire { background: #e5e7eb; color: #111827; }
        .btn-secondaire:hover { background: #d1d5db; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-success { background: #16a34a; }
        .btn-success:hover { background: #15803d; }
        .btn-petit { padding: 5px 10px; font-size: 12px; }
        .actions { display: flex; gap: 6px; flex-wrap: wrap; }
        .actions form { display: inline; margin: 0; }
        label { display: block; font-size: 13px; font-weight: 600; margin: 12px 0 4px; }
        input[type=text], input[type=email], input[type=password], input[type=number], input[type=date], input[type=file], select, textarea {
            width: 100%; padding: 9px 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; background: #fff;
        }
        .ligne { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 0 16px; }
        .erreur { color: #b91c1c; font-size: 13px; margin-top: 4px; }
        .alerte { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .alerte-succes { background: #dcfce7; color: #166534; }
        .alerte-erreur { background: #fee2e2; color: #991b1b; }
        .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .badge-disponible, .badge-validee { background: #dcfce7; color: #166534; }
        .badge-loue, .badge-en_cours { background: #dbeafe; color: #1e40af; }
        .badge-maintenance { background: #fef3c7; color: #92400e; }
        .badge-en_attente { background: #fef3c7; color: #92400e; }
        .badge-refusee, .badge-annulee { background: #fee2e2; color: #991b1b; }
        .badge-terminee { background: #e5e7eb; color: #374151; }
        .photo-mini { width: 64px; height: 44px; object-fit: cover; border-radius: 6px; background: #e5e7eb; }
        .vide { color: #6b7280; font-style: italic; padding: 12px 0; }
        .filtres { display: flex; gap: 10px; flex-wrap: wrap; align-items: end; margin-bottom: 16px; }
        .filtres > div { min-width: 170px; }
        .filtres label { margin-top: 0; }
    </style>
</head>
<body>
<header class="topbar">
    <div class="brand">CITECH Location</div>
    <nav>
        <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
        <a href="{{ route('admin.categories.index') }}">Catégories</a>
        <a href="{{ route('admin.vehicules.index') }}">Voitures</a>
        <a href="{{ route('admin.locations.index') }}">Demandes</a>
        <a href="{{ route('admin.clients.index') }}">Clients</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="lien">Déconnexion</button>
        </form>
    </nav>
</header>
<main>
    @if (session('succes'))
        <div class="alerte alerte-succes">{{ session('succes') }}</div>
    @endif
    @if (session('erreur'))
        <div class="alerte alerte-erreur">{{ session('erreur') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>
