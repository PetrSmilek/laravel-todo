# Laravel Todo List

A simple CRUD todo list application built with Laravel.

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
# Set up your DB credentials in .env
php artisan migrate
php artisan serve
```

The application will be available at `http://localhost:8000`.

## Technologies

- Laravel 12
- PHP 8.2.8
- Blade templating engine
- Bootstrap 5
- PostgreSQL (configurable via `.env`)
