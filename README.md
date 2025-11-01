# Sistem Informasi Lembaga Masyarakat dan Sosial (SI-LEMBAGA)

## Prerequisites
- PHP >= 8.0
- Composer
- MySQL
- Node.js and npm

## Installation
1. Run `composer install` to install PHP dependencies.
2. Copy `.env.example` to `.env` and configure your database settings.
3. Run `php artisan key:generate` to generate the application key.
4. Run `php artisan migrate --seed` to set up the database schema and seed initial
5. Run `php artisan serve` to start the development server.