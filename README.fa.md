# پنل ادمین فروشگاه

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 11" />
  <img src="https://img.shields.io/badge/Livewire-3-FB70A9?style=for-the-badge&logo=livewire&logoColor=white" alt="Livewire 3" />
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3" />
  <img src="https://img.shields.io/badge/Docker-Sail-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker Sail" />
  <img src="https://img.shields.io/badge/API-Sanctum-v1-0A7EA4?style=for-the-badge" alt="API Sanctum" />
</p>

<p align="center">
  <strong>پنل مدیریت + API موبایل</strong> برای کاتالوگ فروشگاهی.<br/>
  هماهنگ با کلاینت چندپلتفرمه
  <a href="https://github.com/razaghimahdi/Shopping-By-KMP">Shopping-By-KMP</a>
  (اندروید / iOS / دسکتاپ).
</p>

<p align="center">
  <a href="./README.md">English</a> ·
  <a href="./README.fa.md">فارسی</a> ·
  <a href="./README.zh.md">中文</a> ·
  <a href="./README.fr.md">Français</a>
</p>

---

## فهرست مطالب

- [معرفی](#معرفی)
- [معماری](#معماری)
- [استک فنی](#استک-فنی)
- [قابلیت‌ها](#قابلیت‌ها)
- [راه‌اندازی سریع با Docker](#راه‌اندازی-سریع-با-docker)
- [نصب بدون Docker](#نصب-بدون-docker)
- [دستورات پرکاربرد Sail](#دستورات-پرکاربرد-sail)
- [نمای کلی API](#نمای-کلی-api)
- [ساختار پروژه](#ساختار-پروژه)
- [تست](#تست)
- [متغیرهای محیطی](#متغیرهای-محیطی)
- [مشارکت](#مشارکت)
- [مجوز](#مجوز)

---

## معرفی

این مخزن شامل موارد زیر است:

1. **پنل ادمین** — صفحات Livewire برای محصولات، سفارش‌ها، کاربران، بنر، نظرات و اعلان‌ها
2. **REST API (`/api/v1`)** — احراز هویت Bearer با Sanctum برای اپ موبایل
3. **جریان کاری مبتنی بر Docker** — Laravel Sail همراه با MySQL، Redis و Mailpit

مناسب برای دمو، یادگیری Laravel + Livewire، یا بک‌اند یک فروشگاه Compose Multiplatform.

---

## معماری

```text
┌──────────────────────┐         ┌─────────────────────────────┐
│  ادمین (مرورگر)      │         │  کلاینت موبایل / KMP         │
│  Livewire + Sneat    │         │  توکن Sanctum               │
└──────────┬───────────┘         └──────────────┬──────────────┘
           │ مسیرهای web                        │ /api/v1/*
           ▼                                    ▼
┌──────────────────────────────────────────────────────────────┐
│                     اپلیکیشن Laravel 11                      │
│  Controllers · Livewire · CheckoutService · Models           │
└──────────────────────────────┬───────────────────────────────┘
                               │
               ┌───────────────┼───────────────┐
               ▼               ▼               ▼
            MySQL            Redis          Mailpit
```

---

## استک فنی

| لایه | ابزارها |
| --- | --- |
| بک‌اند | Laravel 11، PHP 8.3، Eloquent |
| رابط ادمین | Livewire 3، Jetstream، قالب Sneat (Bootstrap) |
| احراز هویت | Sanctum، Fortify / نشست Jetstream |
| دسترسی‌ها | Spatie Permission + فلگ‌های staff |
| بیلد فرانت | Vite 6، Tailwind 3 (صفحات مهمان / ورود) |
| زیرساخت | Sail (`compose.yaml`)، MySQL 8، Redis، Mailpit |
| کیفیت | تست‌های Feature با PHPUnit، Laravel Pint |

---

## قابلیت‌ها

| قابلیت | پنل ادمین | API موبایل |
| --- | :---: | :---: |
| داشبورد و آمار | بله | فید خانه |
| کاربران | بله | پروفایل |
| آدرس‌ها | — | بله |
| دسته‌بندی‌ها | بله | خانه / فیلتر |
| محصولات + گالری | بله | لیست / جزئیات / علاقه‌مندی / لایک |
| سبد و تسویه | — | بله |
| سفارش‌ها | بله | لیست |
| مدیریت نظرات | بله | لیست / ثبت |
| بنرها | بله | خانه |
| اعلان‌ها | بله | لیست / خوانده‌نشده |
| جستجو / فیلتر | جستجوی لیست‌ها | بله |

---

## راه‌اندازی سریع با Docker

**پیش‌نیاز:** Docker Desktop (یا Docker Engine + Compose)

```bash
# ۱) کلون
git clone https://github.com/soheilkhaledabdi/shop-admin-panel.git
cd shop-admin-panel

# ۲) محیط
cp .env.example .env

# ۳) وابستگی‌های PHP
docker run --rm -v "$(pwd):/app" -w /app composer:2 \
  composer install --ignore-platform-reqs

# ۴) بالا آوردن استک
./vendor/bin/sail up -d

# ۵) آماده‌سازی اپ
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

| سرویس | آدرس |
| --- | --- |
| اپلیکیشن | http://localhost |
| Vite (توسعه) | http://localhost:5173 |
| رابط Mailpit | http://localhost:8025 |
| MySQL | `localhost:3306` |
| Redis | `localhost:6379` |

> نکته: یک‌بار alias بسازید — `alias sail='./vendor/bin/sail'`

---

## نصب بدون Docker

**پیش‌نیاز:** PHP 8.1+، Composer، Node 20+، MySQL

```bash
composer install
cp .env.example .env
php artisan key:generate

# فایل .env را ویرایش کنید → DB_HOST=127.0.0.1 و اطلاعات MySQL
php artisan migrate --seed

npm install && npm run build
php artisan serve
```

آدرس: http://127.0.0.1:8000

---

## دستورات پرکاربرد Sail

```bash
./vendor/bin/sail up -d              # شروع کانتینرها
./vendor/bin/sail down               # توقف کانتینرها
./vendor/bin/sail artisan migrate    # مایگریشن
./vendor/bin/sail artisan test       # تست‌ها
./vendor/bin/sail npm run dev        # Vite HMR
./vendor/bin/sail npm run build      # بیلد پروداکشن
./vendor/bin/sail shell              # شل داخل کانتینر اپ
./vendor/bin/sail artisan tinker     # REPL
```

---

## نمای کلی API

مسیر پایه: **`/api/v1`**

هدر احراز هویت:

```http
Authorization: Bearer {token}
```

### عمومی

| متد | اندپوینت | توضیح |
| --- | --- | --- |
| `POST` | `/login` | ورود (با محدودیت نرخ) |
| `POST` | `/register` | ثبت‌نام (با محدودیت نرخ) |

### نیازمند احراز هویت

| بخش | اندپوینت‌ها |
| --- | --- |
| پروفایل | `GET/POST /profile`، `GET/POST /address` |
| کاتالوگ | `GET /home`، `GET /product`، `GET /product/{id}`، `GET /search` |
| اجتماعی | `GET /product/{id}/like`، `GET/POST /comment` |
| سبد | `GET /basket`، `POST /basket/add`، `POST /basket/delete`، `POST /basket/buy` |
| سفارش | `GET /orders` |
| اعلان | `GET /notifications`، `GET /notifications/unread` |

کالکشن Postman: [`assets/Shoping.postman_collection.json`](assets/Shoping.postman_collection.json)

---

## ساختار پروژه

```text
app/
  Http/Controllers/api/v1/   # API موبایل
  Livewire/                  # صفحات ادمین
  Services/CheckoutService.php
  Models/
compose.yaml                 # Sail: app + mysql + redis + mailpit
docker/                      # ایمیج‌های PHP
resources/views/livewire/    # ویوهای Blade ادمین
routes/web.php               # مسیرهای ادمین
routes/api.php               # مسیرهای API v1
tests/Feature/               # تست‌های Feature
```

---

## تست

```bash
php artisan test
# یا
./vendor/bin/sail artisan test
```

پوشش فعلی شامل ثبت‌نام / ورود API، تسویه سبد (موجودی + snapshot سفارش) و کنترل دسترسی ادمین است.

---

## متغیرهای محیطی

از [`.env.example`](.env.example) کپی بگیرید. کلیدهای مهم برای Sail:

| متغیر | پیش‌فرض (Sail) | کاربرد |
| --- | --- | --- |
| `APP_URL` | `http://localhost` | آدرس عمومی |
| `DB_HOST` | `mysql` | هاست دیتابیس داخل Compose |
| `DB_DATABASE` | `shop` | نام دیتابیس |
| `DB_USERNAME` / `DB_PASSWORD` | `sail` / `password` | اطلاعات ورود DB |
| `REDIS_HOST` | `redis` | کش / صف |
| `MAIL_HOST` | `mailpit` | گیرنده ایمیل محلی |
| `WWWUSER` / `WWWGROUP` | `1000` | مالکیت فایل در کانتینر |

---

## مشارکت

1. مخزن را Fork کنید
2. برنچ بسازید: `git checkout -b feature/my-change`
3. با پیام واضح Commit کنید
4. Pull Request باز کنید

گزارش باگ و پیشنهاد بهبود خوش‌آمد است.

---

## مجوز

MIT — آزاد برای یادگیری یا نقطه شروع بک‌اند فروشگاه خودتان.

---

<p align="center">
  برای یادگیری و ساخت ·
  <a href="./README.md">English</a> ·
  <a href="./README.zh.md">中文</a> ·
  <a href="./README.fr.md">Français</a>
</p>
