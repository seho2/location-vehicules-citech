<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion administrateur - Location de véhicules</title>
    <style>
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; background: #111827; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .boite { background: #fff; padding: 32px; border-radius: 12px; width: 100%; max-width: 380px; box-shadow: 0 10px 30px rgba(0,0,0,.3); }
        h1 { font-size: 20px; margin: 0 0 4px; text-align: center; }
        p.sous { text-align: center; color: #6b7280; font-size: 13px; margin: 0 0 20px; }
        label { display: block; font-size: 13px; font-weight: 600; margin: 12px 0 4px; }
        input { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; box-sizing: border-box; }
        button { margin-top: 20px; width: 100%; padding: 11px; border: none; border-radius: 6px; background: #2563eb; color: #fff; font-size: 15px; font-weight: 600; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .erreur { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; font-size: 13px; margin-bottom: 12px; }
    </style>
</head>
<body>
<div class="boite">
    <h1>Espace administrateur</h1>
    <p class="sous">Location de véhicules - CITECH</p>

    @if ($errors->any())
        <div class="erreur">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">Se connecter</button>
    </form>
</div>
</body>
</html>
