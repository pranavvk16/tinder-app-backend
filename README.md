# Tinder Backend API

Laravel-based backend for a Tinder-like app with user profiles, images, interactions, popular user notifications.

## Quick Setup

1. `copy .env.example .env` (Windows) or `cp .env.example .env` (Unix)
2. `composer install`
3. `npm install`
4. `php artisan key:generate`
5. `php artisan migrate`
6. `php artisan db:seed`

## Run

-   `php artisan serve`
-   `php artisan queue:work`

## API Endpoints Overview

-   Health check: `GET /api/health` [`HealthCheckController.php`](app/Http/Controllers/HealthCheckController.php)
-   People API: `GET /api/people` [`PeopleController.php`](app/Http/Controllers/Api/PeopleController.php)
