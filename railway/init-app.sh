#!/bin/bash
# Runs before each Railway deploy. Keep this free of closures-related artisan failures.
set -e

php artisan migrate --database=main --force
php artisan clients:migrate --force || true
php artisan storage:link || true

mkdir -p storage/framework/{cache,sessions,views} storage/logs storage/app/public
chmod -R ug+rwx storage bootstrap/cache 2>/dev/null || true

if [ "${RAILWAY_RUN_WORKER}" = "true" ]; then
  nohup php artisan queue:work database --sleep=3 --tries=3 --max-time=3600 >> storage/logs/worker.log 2>&1 &
fi

if [ "${RAILWAY_RUN_SCHEDULER}" = "true" ]; then
  (
    while true; do
      php artisan schedule:run --no-interaction >> storage/logs/scheduler.log 2>&1
      sleep 60
    done
  ) &
fi

if [ "${RAILWAY_SEED}" = "true" ]; then
  php artisan db:seed --force --class=SuperAdminSeeder
fi

php artisan optimize:clear
php artisan config:cache
php artisan event:cache
php artisan view:cache
# Route cache is skipped: some legacy routes may still use closures.
