<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion administrateur - Location de véhicules</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/admin.css') }}?v=3">
</head>
<body class="login-body">
<div class="bg-decor" aria-hidden="true">
    <span class="blob blob-1"></span>
    <span class="blob blob-2"></span>
    <span class="blob blob-3"></span>
</div>

<div class="login-card">
    <div class="login-logo"><i class="fa-solid fa-car-side"></i></div>
    <h1>Espace administrateur</h1>
    <p class="sous">Location de véhicules · CITECH</p>

    @if ($errors->any())
        <div class="login-erreur"><i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <label for="email">Email</label>
        <div class="login-field">
            <i class="fa-regular fa-envelope"></i>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@location.test" required autofocus>
        </div>

        <label for="password">Mot de passe</label>
        <div class="login-field">
            <i class="fa-solid fa-lock"></i>
            <input id="password" type="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-login">
            <i class="fa-solid fa-right-to-bracket" style="margin-right:6px;"></i> Se connecter
        </button>
    </form>

    <p class="login-foot"><i class="fa-solid fa-shield-halved"></i> Accès réservé aux administrateurs</p>
</div>

<script src="{{ asset('assets/admin.js') }}?v=3"></script>
</body>
</html>
