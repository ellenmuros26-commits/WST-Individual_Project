# ElleThreads API

REST API built with Laravel, JWT authentication, and Scribe documentation.

## Features

- JWT authentication (register, login, refresh, logout)
- Products and Authors endpoints with filtering, sorting and includes
- Create, replace (PUT), update (PATCH) and delete
- Policies and token abilities (managers vs regular users)
- User management for managers
- Standard JSON error format
- API documentation at `/docs`

## Setup

1. `composer install`
2. `cp .env.example .env`
3. `php artisan key:generate`
4. `php artisan jwt:secret`
5. Set up the database in `.env`, then run `php artisan migrate --seed`
6. `php artisan serve`

## Documentation

- Docs page: http://127.0.0.1:8000/docs
- Postman collection: http://127.0.0.1:8000/docs.postman
- OpenAPI spec: http://127.0.0.1:8000/docs.openapi

## Test accounts

Use any seeded user. The password is `password`.