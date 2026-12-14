# VergeFlow

Multi-tenant Laravel 10 e-commerce platform with separate MySQL databases per store.

## Architecture

| Database | Purpose |
|----------|---------|
| `vergeflow_main` | Super admins, company admins, client registry |
| `vergeflow_vault64_1` (or `vergeflow_client_{id}`) | Products, orders, customers for one store |

## Local setup

1. PHP 8.2+, Composer, MySQL 8.
2. Copy `.env.example` to `.env`, set `MAIN_DB_*` and `CLIENT_DB_*`.
3. `composer install`
4. `php artisan key:generate`
5. `php artisan migrate --database=main`
6. `php artisan clients:migrate --force`
7. `php artisan serve`

## Demo logins (after seeding)

| Portal | URL | Email | Password |
|--------|-----|-------|----------|
| Super admin | `/super-admin/login` | `superadmin@vergeflow.com` | seeded password |
| Store admin | `/admin/login` | `admin@vergeflow.com` | `password` |
| Customer | `/login` | `customer@vergeflow.com` | `password` |

## Key features

- Per-tenant databases and themes
- COD + Stripe PaymentIntents checkout
- Shiprocket integration (per-client credentials in Admin → API integrations)
- Super-admin **Database** explorer (read-only in production)
- Company-level SMTP via Admin → Email configuration

## Railway deployment

See **[RAILWAY.md](RAILWAY.md)** for production variables, volume mount, worker/scheduler, and Stripe webhook setup.

## Tests

```bash
php artisan test
```

## Legacy docs

Older notes (`TRACKMATE_*`, `EMAIL_*`, etc.) in the repo root are historical. Use this README and `RAILWAY.md` as the source of truth.
