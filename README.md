# Shopping Admin Panel (Laravel + Livewire + API)

Admin panel and mobile API for an e-commerce catalog used by the [Shopping-By-KMP](https://github.com/razaghimahdi/Shopping-By-KMP) client.

## Stack

- Laravel 11, Livewire 3, Jetstream, Sanctum
- Spatie Permission
- Vite 6 + Tailwind 3 (guest/auth assets)
- Sneat Bootstrap theme for the admin shell
- Docker via Laravel Sail (`compose.yaml`)

## Features

| Feature | Admin panel | Mobile API |
| --- | --- | --- |
| Dashboard | Yes | Home feed |
| Users | Yes | Profile / address |
| Categories | Yes | Home / filter |
| Products + gallery | Yes | List / detail / wishlist |
| Orders | Yes | List + checkout |
| Comments | Yes | List / create |
| Banners | Yes | Home |
| Notifications | Yes | List / unread |
| Search / filter | Admin lists | Yes |

## Docker (recommended)

```bash
cp .env.example .env
docker run --rm -v "$(pwd):/app" -w /app composer:2 composer install --ignore-platform-reqs
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

App: http://localhost  
Mailpit: http://localhost:8025

Useful commands:

```bash
./vendor/bin/sail artisan test
./vendor/bin/sail npm run dev
./vendor/bin/sail artisan migrate
```

## Local install (without Docker)

```bash
composer install
cp .env.example .env
php artisan key:generate
# point DB_* to your local MySQL, then:
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

## API

Base path: `/api/v1`

- Public: `POST /login`, `POST /register` (throttled)
- Authenticated (Sanctum bearer): home, products, basket, checkout (`POST /basket/buy`), orders, comments, addresses, notifications

Postman collection: [assets/Shoping.postman_collection.json](assets/Shoping.postman_collection.json)

## Tests

```bash
php artisan test
# or
./vendor/bin/sail artisan test
```
