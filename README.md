# TP CITECH - Application de location de véhicules

Un seul projet Laravel qui contient le site web de l'administrateur et l'API, plus une application mobile Flutter pour le client.

## Structure

- `backend/` : projet Laravel 12 (site admin Blade + API Sanctum + base SQLite par défaut, compatible MySQL).
- `mobile/` : application Flutter (connexion, inscription, voitures, détail, demande de location, mes locations, profil).

## Comptes de démonstration

- Administrateur (site web) : `admin@location.test` / `password`
- Client (application mobile) : `client@location.test` / `password`

## Lancer le backend en local

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Site web admin : http://127.0.0.1:8000
API : http://127.0.0.1:8000/api

Pour MySQL : modifier `DB_CONNECTION=mysql`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` dans `.env`, puis relancer `php artisan migrate:fresh --seed`.

Tests : `php artisan test` (28 tests).

## Lancer l'application Flutter

```bash
cd mobile
flutter pub get
flutter run --dart-define=API_URL=http://10.0.2.2:8000/api
```

- Émulateur Android : `http://10.0.2.2:8000/api` (valeur par défaut).
- Téléphone réel : remplacer par l'adresse IP du PC, par exemple `http://192.168.1.20:8000/api`, et lancer le backend avec `php artisan serve --host=0.0.0.0`.

## Déploiement Vercel

Le dossier `backend/` contient `vercel.json` et `api/index.php`. Le site est en ligne sur https://citech-location-api.vercel.app.

La base de données permanente est un Postgres Neon (intégration Marketplace du projet Vercel `citech-location-api`). Le serveur local et Vercel utilisent la même base. Les variables de connexion se trouvent dans le fichier `.env` local et dans les variables d'environnement du projet Vercel (`DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE=require`). Le fichier `.env` et les secrets ne sont pas dans GitHub.

Pour créer les tables sur une base vide : `php artisan migrate:fresh --seed --force`.
