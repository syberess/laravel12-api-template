# Laravel 12 API Starter Template 🚀

A modern Laravel 12 backend architecture featuring:

- Clean Architecture (Controller → Service → Repository)
- JWT Authentication
- Global Exception Handling
- Dynamic Response Macros
- API Versioning (V1)
- Ready-to-use Filterable Trait & DTO Layer

## Installation

```bash
git clone https://github.com/syberess/laravel12-api-template.git
cd laravel12-api-template
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan serve
