# Shopping Admin Panel

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 11" />
  <img src="https://img.shields.io/badge/Livewire-3-FB70A9?style=for-the-badge&logo=livewire&logoColor=white" alt="Livewire 3" />
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3" />
  <img src="https://img.shields.io/badge/Docker-Sail-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker Sail" />
  <img src="https://img.shields.io/badge/API-Sanctum-v1-0A7EA4?style=for-the-badge" alt="API Sanctum" />
</p>

<p align="center">
  <strong>Admin panel + mobile API</strong> for a shopping catalog.<br/>
  Built for the
  <a href="https://github.com/razaghimahdi/Shopping-By-KMP">Shopping-By-KMP</a>
  multiplatform client (Android / iOS / Desktop).
</p>

<p align="center">
  <a href="./README.md">English</a> ·
  <a href="./README.fa.md">فارسی</a> ·
  <a href="./README.zh.md">中文</a> ·
  <a href="./README.fr.md">Français</a>
</p>

---

## Table of contents

- [Overview](#overview)
- [Architecture](#architecture)
- [Tech stack](#tech-stack)
- [Features](#features)
- [Quick start with Docker](#quick-start-with-docker)
- [Local install](#local-install-without-docker)
- [Useful Sail commands](#useful-sail-commands)
- [API overview](#api-overview)
- [Project structure](#project-structure)
- [Testing](#testing)
- [Environment](#environment)
- [Contributing](#contributing)
- [License](#license)

---

## Overview

This repository provides:

1. **Admin panel** — Livewire pages for catalog, orders, users, banners, comments, and notifications
2. **REST API (`/api/v1`)** — Sanctum bearer auth for the mobile / multiplatform shop app
3. **Docker-first workflow** — Laravel Sail with MySQL, Redis, and Mailpit

Ideal for demos, learning Laravel + Livewire, or as a backend for a Compose Multiplatform shop.

---

## Architecture

```text
┌──────────────────────┐         ┌─────────────────────────────┐
│  Admin (Browser)     │         │  Mobile / KMP Client        │
│  Livewire + Sneat    │         │  Sanctum Bearer Token       │
└──────────┬───────────┘         └──────────────┬──────────────┘
           │ web routes                         │ /api/v1/*
           ▼                                    ▼
┌──────────────────────────────────────────────────────────────┐
│                     Laravel 11 Application                   │
│  Controllers · Livewire · CheckoutService · Eloquent Models  │
└──────────────────────────────┬───────────────────────────────┘
                               │
               ┌───────────────┼───────────────┐
               ▼               ▼               ▼
            MySQL            Redis          Mailpit
```

---

## Tech stack

| Layer | Tools |
| --- | --- |
| Backend | Laravel 11, PHP 8.3, Eloquent |
| Admin UI | Livewire 3, Jetstream, Sneat (Bootstrap) |
| Auth | Sanctum, Fortify / Jetstream session |
| Permissions | Spatie Laravel Permission + staff flags |
| Frontend build | Vite 6, Tailwind 3 (guest / auth assets) |
| Infra | Sail (`compose.yaml`), MySQL 8, Redis, Mailpit |
| Quality | PHPUnit Feature tests, Laravel Pint |

---

## Features

| Feature | Admin panel | Mobile API |
| --- | :---: | :---: |
| Dashboard & stats | Yes | Home feed |
| Users | Yes | Profile |
| Addresses | — | Yes |
| Categories | Yes | Home / filter |
| Products + gallery | Yes | List / detail / wishlist / like |
| Basket & checkout | — | Yes |
| Orders | Yes | List |
| Comments moderation | Yes | List / create |
| Banners | Yes | Home |
| Notifications | Yes | List / unread |
| Search / filter | List search | Yes |

---

## Quick start with Docker

**Requirements:** Docker Desktop (or Docker Engine + Compose)

```bash
# 1) Clone
git clone https://github.com/soheilkhaledabdi/shop-admin-panel.git
cd shop-admin-panel

# 2) Environment
cp .env.example .env

# 3) PHP dependencies
docker run --rm -v "$(pwd):/app" -w /app composer:2 \
  composer install --ignore-platform-reqs

# 4) Start stack
./vendor/bin/sail up -d

# 5) App bootstrap
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

| Service | URL |
| --- | --- |
| Application | http://localhost |
| Vite (dev) | http://localhost:5173 |
| Mailpit UI | http://localhost:8025 |
| MySQL | `localhost:3306` |
| Redis | `localhost:6379` |

> Tip: alias Sail once — `alias sail='./vendor/bin/sail'`

---

## Local install (without Docker)

**Requirements:** PHP 8.1+, Composer, Node 20+, MySQL

```bash
composer install
cp .env.example .env
php artisan key:generate

# Edit .env → set DB_HOST=127.0.0.1 and your MySQL credentials
php artisan migrate --seed

npm install && npm run build
php artisan serve
```

Open http://127.0.0.1:8000

---

## Useful Sail commands

```bash
./vendor/bin/sail up -d              # start containers
./vendor/bin/sail down               # stop containers
./vendor/bin/sail artisan migrate    # run migrations
./vendor/bin/sail artisan test       # run tests
./vendor/bin/sail npm run dev        # Vite HMR
./vendor/bin/sail npm run build      # production assets
./vendor/bin/sail shell              # bash inside app container
./vendor/bin/sail artisan tinker     # REPL
```

---

## API overview

Base path: **`/api/v1`** · Live docs: [`/docs/api`](http://localhost/docs/api)

Auth header:

```http
Authorization: Bearer {token}
```

Payment drivers (demo): set `PAYMENT_DRIVER=zarinpal_demo` or `stripe_demo`. Checkout returns `payment.payment_url`; open it with `?action=pay` to finalize.

### Public

| Method | Endpoint | Description |
| --- | --- | --- |
| `POST` | `/login` | Login (throttled) |
| `POST` | `/register` | Register (throttled) |
| `GET` | `/payments/{reference}/demo` | Demo pay / fail |
| `POST` | `/payments/callback/zarinpal` | Zarinpal demo callback |
| `POST` | `/payments/webhook/stripe` | Stripe demo webhook |

### Authenticated

| Area | Endpoints |
| --- | --- |
| Session | `POST /logout` |
| Profile | `GET/POST /profile`, `GET/POST /address` |
| Catalog | `GET /home`, `GET /product`, `GET /product/{id}`, `GET /search?q=` |
| Social | `GET /product/{id}/like`, `GET/POST /comment` |
| Basket | `GET /basket`, `POST /basket/add`, `POST /basket/delete`, `POST /basket/buy` |
| Orders | `GET /orders`, `GET /orders/{code}`, `GET /orders/{code}/invoice` |
| Inbox | `GET /notifications`, `GET /notifications/unread` |

Postman collection: [`assets/Shoping.postman_collection.json`](assets/Shoping.postman_collection.json)

---

## Project structure

```text
app/
  Http/Controllers/api/v1/   # Mobile API
  Livewire/                  # Admin pages
  Services/CheckoutService.php
  Models/
compose.yaml                 # Sail: app + mysql + redis + mailpit
docker/                      # PHP runtime images
resources/views/livewire/    # Admin Blade views
routes/web.php               # Admin routes
routes/api.php               # API v1 routes
tests/Feature/               # Feature tests
```

---

## Testing

```bash
php artisan test
# or
./vendor/bin/sail artisan test
```

Covered areas include API registration / login, checkout (inventory + order snapshot), and admin access control.

---

## Environment

Copy from [`.env.example`](.env.example). Important keys for Sail:

| Variable | Default (Sail) | Purpose |
| --- | --- | --- |
| `APP_URL` | `http://localhost` | Public URL |
| `DB_HOST` | `mysql` | Database host inside Compose |
| `DB_DATABASE` | `shop` | Database name |
| `DB_USERNAME` / `DB_PASSWORD` | `sail` / `password` | DB credentials |
| `REDIS_HOST` | `redis` | Cache / queue |
| `MAIL_HOST` | `mailpit` | Local mail catcher |
| `WWWUSER` / `WWWGROUP` | `1000` | Container file ownership |

---

## Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/my-change`
3. Commit with a clear message
4. Open a pull request

Bug reports and improvements are welcome.

---

## License

MIT — feel free to use this project for learning or as a starting point for your own shop backend.

---

<p align="center">
  Made for learning & shipping ·
  <a href="./README.fa.md">فارسی</a> ·
  <a href="./README.zh.md">中文</a> ·
  <a href="./README.fr.md">Français</a>
</p>
