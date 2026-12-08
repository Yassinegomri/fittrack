# FitTrack

Plateforme de coaching sportif en ligne : catalogue de programmes, espace client avec suivi des mesures, espace coach pour gérer programmes et séances, administration des comptes et des abonnements, plus une API sécurisée par jetons Sanctum.

Application **Laravel 13** en **MVC classique** (contrôleurs + vues Blade + CSS/JS natifs, sans Vite, sans Tailwind, sans Livewire), base **MySQL**.

## Fonctionnalités

### Visiteur
- Accueil, catalogue des programmes filtrable (recherche + niveau), fiches programme, page des coachs, à propos.
- Inscription et connexion.

### Client
- Tableau de bord : programme en cours, progression, semaine en cours, bande des 7 jours, prochaines séances, abonnement.
- Rejoindre ou quitter un programme.
- Suivi hebdomadaire : graphique de charge + saisie des mesures (charge, poids).
- Historique des séances.

### Coach
- Tableau de bord : clients suivis, programmes, séances de la semaine.
- CRUD de ses propres programmes (policy : seul le coach propriétaire ou un admin).
- Planification, clôture et annulation de séances avec ses clients.
- Profil coach (spécialité, présentation).

### Administrateur
- Tableau de bord global + graphique des inscriptions sur 6 mois.
- Gestion des utilisateurs (recherche, filtre par rôle, création client/coach/admin).
- Suivi des abonnements (revenu mensuel récurrent, filtres).

### API (Sanctum)
- Connexion par e-mail/mot de passe, jeton Bearer.
- Catalogue public, profil, séances, mesures, CRUD programmes pour les coachs.

## Stack

| Élément | Choix |
| --- | --- |
| Framework | Laravel 13.17 |
| Vues | Blade (`@extends('layouts.app')`, partials, composants anonymes) |
| Styles | `public/css/app.css` (CSS natif) |
| Scripts | `public/js/app.js` (menu mobile + graphiques canvas, sans dépendance) |
| Authentification web | Session (guard `web`) |
| API | Laravel Sanctum 4 (tokens Bearer) |
| Base de données | MySQL / MariaDB |
| Tests | PHPUnit (SQLite en mémoire) |

## Prérequis

- PHP 8.3+ avec les extensions habituelles de Laravel
- Composer
- MySQL / MariaDB (XAMPP par exemple)

## Installation

```bash
# 1. Dépendances
composer install

# 2. Environnement
cp .env.example .env
php artisan key:generate

# 3. Base de données : créer une base nommée fittrack_v2
#    (dans phpMyAdmin ou en CLI)

# 4. Schéma + données de démonstration
php artisan migrate:fresh --seed

# 5. Serveur local
php artisan serve
```

L’application est alors disponible sur <http://localhost:8000>.

Le fichier `.env.example` est déjà réglé pour XAMPP (`DB_HOST=127.0.0.1`, `DB_DATABASE=fittrack_v2`, `DB_USERNAME=root`, mot de passe vide).

## Comptes de démonstration

| Rôle | E-mail | Mot de passe 
| --- | --- | --- |
| Admin | `admin@fittrack.test` | `password` |
| Coachs | `coach1@fittrack.test` … `coach6@fittrack.test` | `password` |
| Clients | `client@fittrack.test`, `client2@fittrack.test` … `client10@fittrack.test` | `password` |

Chaque coach possède au moins un programme, chaque client une inscription, un abonnement et des mesures réparties sur plusieurs semaines.

## Organisation du code

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/            # Auth, Programme, Seance, Mesure (Sanctum)
│   │   ├── Admin/          # TableauDeBord, Utilisateur, Abonnement
│   │   ├── Client/         # TableauDeBord, Programme, Inscription, Seance, Mesure
│   │   ├── Coach/          # TableauDeBord, Programme, Seance
│   │   ├── AuthController.php
│   │   ├── PageController.php
│   │   └── ProfilController.php
│   ├── Middleware/EnsureRole.php
│   ├── Requests/           # Validation centralisée, messages en français
│   └── Resources/          # Réponses JSON de l’API
├── Models/                 # Utilisateur, ProfilCoach, Programme, Inscription, Seance, Mesure, Abonnement
├── Policies/               # ProgrammePolicy, SeancePolicy
└── Providers/AppServiceProvider.php   # Gate « administrer »

database/
├── factories/              # UtilisateurFactory, ProgrammeFactory, InscriptionFactory
├── migrations/             # Une migration par table, ordre chronologique
└── seeders/                # AdminSeeder, CoachSeeder, ProgrammeSeeder, ClientSeeder

resources/views/
├── layouts/app.blade.php
├── partials/               # navigation, flash, erreurs, pagination, pied-de-page, carte-programme
├── components/             # avatar, statistique, coach-carte
├── accueil, coachs, a-propos
├── auth/                   # connexion, inscription
├── programmes/             # index, show
├── client/                 # tableau-de-bord, programme, seances
├── coach/                  # tableau-de-bord, programmes/*, seances/*
├── admin/                  # tableau-de-bord, utilisateurs/*, abonnements/*
└── profil/edit
```

Points de convention :

- Noms de modèles et de tables en français (`programmes`, `inscriptions`, `seances`, `mesures`, `abonnements`, `profils_coachs`), table d’authentification `users` conservée.
- Routes et noms de routes en français (`connexion`, `deconnexion`, `tableau-de-bord`, `programmes`, `client.*`, `coach.*`, `admin.*`).
- Clés de flash `succes` / `erreur`, partials d’erreurs et de pagination maison.
- Autorisations par `role:*` (middleware `EnsureRole`), `can:administrer` (Gate) et policies (`modifier`, `supprimer`, `annuler`).

## Routes principales

| Méthode | URL | Nom | Accès |
| --- | --- | --- | --- |
| GET | `/` | `accueil` | public |
| GET | `/programmes` | `programmes.index` | public |
| GET | `/programmes/{programme}` | `programmes.show` | public |
| GET/POST | `/connexion`, `/inscription` | `connexion`, `inscription` | invité |
| GET | `/client/tableau-de-bord` | `client.tableau-de-bord` | client |
| GET | `/client/programme`, `/client/seances` | `client.programme`, `client.seances.index` | client |
| POST | `/client/mesures` | `client.mesures.store` | client |
| GET | `/coach/tableau-de-bord` | `coach.tableau-de-bord` | coach |
| resource | `/coach/programmes` | `coach.programmes.*` | coach |
| GET/POST/PATCH/DELETE | `/coach/seances…` | `coach.seances.*` | coach |
| GET | `/admin/tableau-de-bord`, `/admin/utilisateurs`, `/admin/abonnements` | `admin.*` | admin |

## API

Authentification :

```bash
curl -X POST http://localhost:8000/api/connexion \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"client@fittrack.test","password":"password"}'
```

La réponse contient `token`. Utilisez-le ensuite :

```bash
curl http://localhost:8000/api/profil -H "Authorization: Bearer <token>" -H "Accept: application/json"
```

| Méthode | URL | Accès | Description |
| --- | --- | --- | --- |
| POST | `/api/connexion` | public | Obtenir un jeton |
| POST | `/api/deconnexion` | token | Révoquer le jeton courant |
| GET | `/api/profil` | token | Profil de l’utilisateur connecté |
| GET | `/api/programmes` | public | Catalogue paginé (`q`, `niveau`) |
| GET | `/api/programmes/{id}` | public | Fiche programme |
| POST/PUT/DELETE | `/api/programmes…` | coach | CRUD des programmes (policy) |
| GET | `/api/seances` | token | Séances du client ou du coach |
| POST | `/api/seances` | coach | Planifier une séance |
| PATCH | `/api/seances/{id}/terminer` | coach | Clôturer une séance |
| DELETE | `/api/seances/{id}` | coach | Annuler une séance |
| GET | `/api/mesures` | client | Mesures hebdomadaires |
| POST | `/api/mesures` | client | Créer/met à jour une mesure |

## Tests

```bash
php artisan test
```

La suite couvre les pages publiques, l’authentification et les redirections par rôle, les policies des programmes et des séances, les inscriptions clients, les mesures (web + API), l’administration et les principaux endpoints API. Les tests utilisent SQLite en mémoire et ne touchent pas la base MySQL de développement.

## Notes

- Aucune étape `npm install` / `npm run build` : le CSS et le JS sont servis depuis `public/`.
- Les images par défaut sont des SVG autonomes (`public/images/`), remplaçables par les visuels réels des coachs et des programmes.
- Les envois de photos de profil sont stockés sur le disque `public` (`storage:link` à exécuter si vous activez les téléversements d’avatars : `php artisan storage:link`).
