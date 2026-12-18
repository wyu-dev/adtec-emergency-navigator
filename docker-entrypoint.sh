#!/usr/bin/env bash
set -e

mkdir -p /data /var/www/html/storage/app

# Materialize Firebase service account JSON from Fly secret if provided
if [ -n "${FIREBASE_CREDENTIALS_JSON:-}" ]; then
    printf '%s' "$FIREBASE_CREDENTIALS_JSON" > /var/www/html/storage/app/firebase-credentials.json
    chown www-data:www-data /var/www/html/storage/app/firebase-credentials.json
fi

# Ensure persistent SQLite database exists
DB_PATH="${DB_DATABASE:-/data/database.sqlite}"
if [ ! -f "$DB_PATH" ]; then
    touch "$DB_PATH"
fi
chown www-data:www-data "$DB_PATH" /data

php artisan migrate --force --no-interaction

# Seed initial assembly point & admin settings only if empty
php artisan tinker --execute="if (App\Models\AssemblyPoint::count() === 0) { Artisan::call('db:seed', ['--force' => true]); }" || true

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
