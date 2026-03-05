# ITShowcase

Project catalog built with Laravel, MySQL, Nginx, Vite, and Alpine.js.

## Requirements

- Docker Engine 24+
- Docker Compose CLI v5.1.0+

## Quick Start

1. Clone the repository:

```bash
git clone https://github.com/nurrizqifp/katalog.git
cd katalog
```

2. Copy the environment file and adjust values:

```bash
cp .env.example .env
```

3. Build and start all services:

```bash
docker compose up -d --build
```

4. Generate application key:

```bash
docker compose exec app php artisan key:generate
```

5. Run migrations and seed data:

```bash
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --force
```

## Running Tests

```bash
docker compose exec app php artisan test
```

## Stack

- Laravel 11
- MySQL 8.0
- Nginx 1.25
- Vite 5
- Alpine.js 3
