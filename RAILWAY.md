# VergeFlow on Railway

## Services

- **VergeFlow** — Laravel web app
- **MySQL** — platform + tenant databases on one server

Do not add a separate phpMyAdmin service on the free plan. Use **Super Admin → Database** in the app.

## Required variables (VergeFlow service)

Copy from [`railway/variables.example.env`](railway/variables.example.env). Minimum:

- `APP_KEY`, `APP_URL`
- `MAIN_DB_*`, `CLIENT_DB_*` (reference `${{MySQL.*}}`)
- `MAIN_DB_DATABASE=vergeflow_main` (recommended naming)
- `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`
- Real SMTP: `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`

Set `RAILWAY_SEED=false` after first boot.

## Background jobs (single container)

On the free plan, enable in-process worker + scheduler:

```
RAILWAY_RUN_WORKER=true
RAILWAY_RUN_SCHEDULER=true
QUEUE_CONNECTION=database
```

[`railway/init-app.sh`](init-app.sh) starts `queue:work` and `schedule:run` in the background when these are set.

## Persistent uploads

Mount a Railway **volume** at `/app/storage`. Without it, product images are lost on redeploy.

## Stripe webhook

Register in Stripe Dashboard:

```
https://YOUR-APP.up.railway.app/stripe/webhook
```

Production **requires** `STRIPE_WEBHOOK_SECRET`; unsigned payloads are rejected.

## Database naming

| Local | Railway (recommended) |
|-------|------------------------|
| `vergeflow_main` | `vergeflow_main` |
| `vergeflow_vault64_1` | `vergeflow_vault64_1` |

Railway MySQL also creates a default `railway` database; the app can use `vergeflow_main` as `MAIN_DB_DATABASE`.

## Deploy from CLI

```powershell
cd C:\xampp\htdocs\VergeFlow
railway up -y -s VergeFlow -e production
```

## Health check

- `GET /health` — load balancer probe (DB + writable storage)
- `GET /health/ready` — ops readiness (mail, queue, Stripe config warnings)

## Production checklist (after first deploy)

1. Set `RAILWAY_SEED=false` (stop re-seeding on every deploy)
2. Set `RAILWAY_RUN_WORKER=true` and `RAILWAY_RUN_SCHEDULER=true`
3. Set `QUEUE_CONNECTION=database`
4. Add real SMTP: `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_USERNAME`, `MAIL_PASSWORD`
5. Add Stripe: `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`
6. Mount a Railway **volume** at `/app/storage` for persistent uploads
7. Visit `/health/ready` and fix any `needs_*` checks

## CLI database access

```powershell
railway connect MySQL --tunnel-only --port 33077
```

Then connect with native MySQL client or phpMyAdmin tunnel entry.
