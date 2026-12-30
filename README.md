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
php artisan serve --host=127.0.0.1 --port=8000
```

Site web admin : http://127.0.0.1:8000
API : http://127.0.0.1:8000/api

Le terminal doit afficher `Server running on [http://127.0.0.1:8000]`. Garder ce terminal ouvert pendant les tests de l'application mobile. Vérification rapide :

```bash
curl -X POST http://127.0.0.1:8000/api/login -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"email\":\"client@location.test\",\"password\":\"password\"}"
```

Réponse attendue : un jeton `token` et l'utilisateur `client@location.test`.

Pour MySQL : modifier `DB_CONNECTION=mysql`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` dans `.env`, puis relancer `php artisan migrate:fresh --seed`.

Tests : `php artisan test` (28 tests).

## Lancer l'application Flutter

Sans `--dart-define`, l'application utilise l'API en ligne (Vercel, HTTPS) et n'a pas besoin du backend local :

```bash
cd mobile
flutter pub get
flutter run -d emulator-5554
```

Pour utiliser le backend local (démarré avec `php artisan serve --host=127.0.0.1 --port=8000`) :

```bash
# 1. Rediriger le port 8000 de l'émulateur vers le PC (une seule fois par démarrage de l'émulateur)
adb reverse tcp:8000 tcp:8000

# 2. Lancer l'application avec l'adresse locale
flutter run -d emulator-5554 --dart-define=API_URL=http://127.0.0.1:8000/api
```

- `adb reverse` fait passer les requêtes par ADB : l'adresse reste `http://127.0.0.1:8000/api`, quel que soit le réseau de l'émulateur.
- Alternative sans `adb reverse` : `--dart-define=API_URL=http://10.0.2.2:8000/api` (10.0.2.2 est l'adresse du PC vue par l'émulateur ; elle dépend du réseau de l'émulateur).
- Téléphone réel en USB : lancer `adb reverse tcp:8000 tcp:8000` puis `--dart-define=API_URL=http://127.0.0.1:8000/api`. En Wi-Fi : remplacer par l'adresse IP du PC, par exemple `http://192.168.1.20:8000/api`, et lancer le backend avec `php artisan serve --host=0.0.0.0`.
- L'application autorise le HTTP clair uniquement pour `10.0.2.2`, `127.0.0.1` et `localhost` (`android/app/src/main/res/xml/network_security_config.xml`). Toutes les autres adresses, dont l'API Vercel, doivent être en HTTPS.

## Déploiement Vercel

Le dossier `backend/` contient `vercel.json` et `api/index.php`. Le site est en ligne sur https://citech-location-api.vercel.app.

La base de données permanente est un Postgres Neon (intégration Marketplace du projet Vercel `citech-location-api`). Le serveur local et Vercel utilisent la même base. Les variables de connexion se trouvent dans le fichier `.env` local et dans les variables d'environnement du projet Vercel (`DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE=require`). Le fichier `.env` et les secrets ne sont pas dans GitHub.

Pour créer les tables sur une base vide : `php artisan migrate:fresh --seed --force`.
