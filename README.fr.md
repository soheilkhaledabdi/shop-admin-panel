# Panneau d’administration boutique

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 11" />
  <img src="https://img.shields.io/badge/Livewire-3-FB70A9?style=for-the-badge&logo=livewire&logoColor=white" alt="Livewire 3" />
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3" />
  <img src="https://img.shields.io/badge/Docker-Sail-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker Sail" />
  <img src="https://img.shields.io/badge/API-Sanctum-v1-0A7EA4?style=for-the-badge" alt="API Sanctum" />
</p>

<p align="center">
  <strong>Panneau admin + API mobile</strong> pour un catalogue e-commerce.<br/>
  Conçu pour le client multiplateforme
  <a href="https://github.com/razaghimahdi/Shopping-By-KMP">Shopping-By-KMP</a>
  (Android / iOS / Desktop).
</p>

<p align="center">
  <a href="./README.md">English</a> ·
  <a href="./README.fa.md">فارسی</a> ·
  <a href="./README.zh.md">中文</a> ·
  <a href="./README.fr.md">Français</a>
</p>

---

## Sommaire

- [Présentation](#présentation)
- [Architecture](#architecture)
- [Stack technique](#stack-technique)
- [Fonctionnalités](#fonctionnalités)
- [Démarrage rapide avec Docker](#démarrage-rapide-avec-docker)
- [Installation locale](#installation-locale-sans-docker)
- [Commandes Sail utiles](#commandes-sail-utiles)
- [Aperçu de l’API](#aperçu-de-lapi)
- [Structure du projet](#structure-du-projet)
- [Tests](#tests)
- [Environnement](#environnement)
- [Contribution](#contribution)
- [Licence](#licence)

---

## Présentation

Ce dépôt fournit :

1. **Panneau d’administration** — pages Livewire pour le catalogue, les commandes, les utilisateurs, les bannières, les commentaires et les notifications
2. **API REST (`/api/v1`)** — authentification Bearer Sanctum pour l’application mobile
3. **Workflow Docker** — Laravel Sail avec MySQL, Redis et Mailpit

Idéal pour des démos, l’apprentissage de Laravel + Livewire, ou comme backend d’une boutique Compose Multiplatform.

---

## Architecture

```text
┌──────────────────────┐         ┌─────────────────────────────┐
│  Admin (navigateur)  │         │  Client mobile / KMP        │
│  Livewire + Sneat    │         │  Jeton Sanctum Bearer       │
└──────────┬───────────┘         └──────────────┬──────────────┘
           │ routes web                         │ /api/v1/*
           ▼                                    ▼
┌──────────────────────────────────────────────────────────────┐
│                     Application Laravel 11                   │
│  Controllers · Livewire · CheckoutService · Models           │
└──────────────────────────────┬───────────────────────────────┘
                               │
               ┌───────────────┼───────────────┐
               ▼               ▼               ▼
            MySQL            Redis          Mailpit
```

---

## Stack technique

| Couche | Outils |
| --- | --- |
| Backend | Laravel 11, PHP 8.3, Eloquent |
| UI admin | Livewire 3, Jetstream, thème Sneat (Bootstrap) |
| Auth | Sanctum, Fortify / session Jetstream |
| Permissions | Spatie Permission + drapeaux staff |
| Build front | Vite 6, Tailwind 3 (pages invité / auth) |
| Infra | Sail (`compose.yaml`), MySQL 8, Redis, Mailpit |
| Qualité | Tests Feature PHPUnit, Laravel Pint |

---

## Fonctionnalités

| Fonctionnalité | Panneau admin | API mobile |
| --- | :---: | :---: |
| Tableau de bord & stats | Oui | Fil d’accueil |
| Utilisateurs | Oui | Profil |
| Adresses | — | Oui |
| Catégories | Oui | Accueil / filtres |
| Produits + galerie | Oui | Liste / détail / wishlist / like |
| Panier & paiement | — | Oui |
| Commandes | Oui | Liste |
| Modération des commentaires | Oui | Liste / création |
| Bannières | Oui | Accueil |
| Notifications | Oui | Liste / non lues |
| Recherche / filtres | Recherche listes | Oui |

---

## Démarrage rapide avec Docker

**Prérequis :** Docker Desktop (ou Docker Engine + Compose)

```bash
# 1) Cloner
git clone https://github.com/soheilkhaledabdi/shop-admin-panel.git
cd shop-admin-panel

# 2) Environnement
cp .env.example .env

# 3) Dépendances PHP
docker run --rm -v "$(pwd):/app" -w /app composer:2 \
  composer install --ignore-platform-reqs

# 4) Démarrer la stack
./vendor/bin/sail up -d

# 5) Initialiser l’app
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

| Service | URL |
| --- | --- |
| Application | http://localhost |
| Vite (dev) | http://localhost:5173 |
| Interface Mailpit | http://localhost:8025 |
| MySQL | `localhost:3306` |
| Redis | `localhost:6379` |

> Astuce : créez un alias — `alias sail='./vendor/bin/sail'`

---

## Installation locale (sans Docker)

**Prérequis :** PHP 8.1+, Composer, Node 20+, MySQL

```bash
composer install
cp .env.example .env
php artisan key:generate

# Éditez .env → DB_HOST=127.0.0.1 et vos identifiants MySQL
php artisan migrate --seed

npm install && npm run build
php artisan serve
```

Ouvrez http://127.0.0.1:8000

---

## Commandes Sail utiles

```bash
./vendor/bin/sail up -d              # démarrer les conteneurs
./vendor/bin/sail down               # arrêter les conteneurs
./vendor/bin/sail artisan migrate    # migrations
./vendor/bin/sail artisan test       # tests
./vendor/bin/sail npm run dev        # Vite HMR
./vendor/bin/sail npm run build      # assets de production
./vendor/bin/sail shell              # bash dans le conteneur app
./vendor/bin/sail artisan tinker     # REPL
```

---

## Aperçu de l’API

Chemin de base : **`/api/v1`**

En-tête d’auth :

```http
Authorization: Bearer {token}
```

### Public

| Méthode | Endpoint | Description |
| --- | --- | --- |
| `POST` | `/login` | Connexion (limité) |
| `POST` | `/register` | Inscription (limité) |

### Authentifié

| Zone | Endpoints |
| --- | --- |
| Profil | `GET/POST /profile`, `GET/POST /address` |
| Catalogue | `GET /home`, `GET /product`, `GET /product/{id}`, `GET /search` |
| Social | `GET /product/{id}/like`, `GET/POST /comment` |
| Panier | `GET /basket`, `POST /basket/add`, `POST /basket/delete`, `POST /basket/buy` |
| Commandes | `GET /orders` |
| Notifications | `GET /notifications`, `GET /notifications/unread` |

Collection Postman : [`assets/Shoping.postman_collection.json`](assets/Shoping.postman_collection.json)

---

## Structure du projet

```text
app/
  Http/Controllers/api/v1/   # API mobile
  Livewire/                  # Pages admin
  Services/CheckoutService.php
  Models/
compose.yaml                 # Sail : app + mysql + redis + mailpit
docker/                      # Images PHP
resources/views/livewire/    # Vues Blade admin
routes/web.php               # Routes admin
routes/api.php               # Routes API v1
tests/Feature/               # Tests Feature
```

---

## Tests

```bash
php artisan test
# ou
./vendor/bin/sail artisan test
```

Couverture actuelle : inscription / connexion API, checkout (stock + snapshot commande), contrôle d’accès admin.

---

## Environnement

Copiez [`.env.example`](.env.example). Clés importantes pour Sail :

| Variable | Défaut (Sail) | Rôle |
| --- | --- | --- |
| `APP_URL` | `http://localhost` | URL publique |
| `DB_HOST` | `mysql` | Hôte DB dans Compose |
| `DB_DATABASE` | `shop` | Nom de la base |
| `DB_USERNAME` / `DB_PASSWORD` | `sail` / `password` | Identifiants DB |
| `REDIS_HOST` | `redis` | Cache / file |
| `MAIL_HOST` | `mailpit` | Boîte mail locale |
| `WWWUSER` / `WWWGROUP` | `1000` | Propriétaire des fichiers |

---

## Contribution

1. Forkez le dépôt
2. Créez une branche : `git checkout -b feature/my-change`
3. Committez avec un message clair
4. Ouvrez une pull request

Les rapports de bugs et suggestions sont les bienvenus.

---

## Licence

MIT — libre pour apprendre ou démarrer votre propre backend boutique.

---

<p align="center">
  Pour apprendre et livrer ·
  <a href="./README.md">English</a> ·
  <a href="./README.fa.md">فارسی</a> ·
  <a href="./README.zh.md">中文</a>
</p>
