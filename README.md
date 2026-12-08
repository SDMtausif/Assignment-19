# Corporate — Laravel 12 + Vue 3 + Inertia

A responsive corporate agency landing page built with Laravel, Vue 3, Inertia.js and Tailwind CSS.
This is a clean starter project inspired by modern Bootstrap corporate templates. The original Google Drive template was unavailable, so this is an original, formal corporate design rather than an exact reproduction.

## Requirements
- PHP 8.2+ with PDO MySQL, Mbstring, OpenSSL, Tokenizer, XML, Ctype, JSON and Fileinfo extensions
- Composer
- Node.js 20+
- MySQL 8 (or SQLite for local development)

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
# Configure DB_* in .env if using MySQL
php artisan migrate
npm install
npm run build
php artisan serve
```

Open http://127.0.0.1:8000

For development, run these in separate terminals:
```bash
php artisan serve
npm run dev
```

## Stack
- Laravel 12
- Vue 3 Composition API
- Inertia Laravel + Inertia Vue 3
- Vite
- Tailwind CSS 4

## Project structure
- `app/Http/Controllers/HomeController.php` — renders the Inertia page
- `app/Http/Controllers/ContactController.php` — validates and stores contact submissions
- `app/Models/ContactMessage.php` — contact message model
- `resources/js/Pages/Home.vue` — page composition
- `resources/js/Components/` — reusable page sections
- `resources/css/app.css` — responsive styling and animations
- `routes/web.php` — web routes

## Contact form
The contact form posts to `/contact`, validates the submitted data, stores it in `contact_messages`, and redirects back with a flash message.

## Before production
Configure a real mail provider, add spam protection/rate limiting, set `APP_ENV=production`, `APP_DEBUG=false`, and configure HTTPS.
# Assignment-18
