<?php

// Point d'entrée pour Vercel (runtime vercel-php).
// La base SQLite est copiée dans /tmp (seul dossier modifiable sur Vercel)
// si elle n'existe pas encore dans cette instance.

$dbPath = getenv('DB_DATABASE') ?: '/tmp/database.sqlite';

if (str_starts_with($dbPath, '/tmp') && ! file_exists($dbPath)) {
    $seed = __DIR__.'/../database/database.sqlite';
    if (file_exists($seed)) {
        copy($seed, $dbPath);
    }
}

if (! is_dir('/tmp/views')) {
    @mkdir('/tmp/views', 0777, true);
}

// Vercel exécute le script dans /api : on rétablit le chemin réel des URL
// pour que Laravel garde le préfixe /api des routes.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

require __DIR__.'/../public/index.php';
