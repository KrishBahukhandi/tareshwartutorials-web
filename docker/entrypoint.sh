#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-10000}"

# Render assigns the port at runtime, so Apache's listen port and the vhost
# both get patched at container start rather than baked in at build time.
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/__PORT__/${PORT}/" /etc/apache2/sites-available/000-default.conf

if [ "${NOTES_RUNTIME:-bundled}" = "bundled" ]; then
    export BUNDLED_NOTES_ONLY=true
    export DB_CONNECTION=sqlite
    export DB_URL=
    export DB_DATABASE="$PWD/storage/app/private/notes.sqlite"
    export FILESYSTEM_DISK=local
    export PUBLIC_FILES_DISK=public
    export CACHE_STORE=file
    export SESSION_DRIVER=file
    export QUEUE_CONNECTION=sync
    export APP_DEBUG=false
    export APP_URL="${NOTES_PUBLIC_URL:-https://app.tareshwartutorials.com}"

    install -d -o www-data -g www-data "$(dirname "$DB_DATABASE")"
    touch "$DB_DATABASE"
    chown www-data:www-data "$DB_DATABASE"
fi

php artisan config:cache --no-interaction
php artisan migrate --force --no-interaction
php artisan db:seed --class=ChapterNotesSeeder --force --no-interaction
php artisan route:cache --no-interaction
php artisan view:cache --no-interaction

if [ -n "${SUPABASE_DB_URL:-}" ]; then
    if ! timeout --kill-after=2s 10s php artisan practice:check-database --no-interaction; then
        printf '%s\n' 'Supabase progress database check did not succeed. Starting the site with bundled notes.'
    elif ! timeout --kill-after=2s 45s php artisan practice:prepare-admin --no-interaction; then
        printf '%s\n' 'Private practice setup incomplete. Bundled student content remains available.'
    fi
fi

if [ "${NOTES_RUNTIME:-bundled}" != "bundled" ]; then
    php artisan storage:link --no-interaction
fi

# Render's free tier spins the service down after ~15 min without inbound
# traffic, giving the next visitor a 20s+ cold start. Requesting our own
# public URL every 5 minutes keeps the idle timer from ever firing. The
# request must go through the public URL (not localhost) so it registers
# as traffic at Render's edge. Set SELF_PING_URL to override which URL is
# pinged; the loop is skipped entirely when both it and APP_URL are unset.
PING_URL="${SELF_PING_URL:-${APP_URL:+${APP_URL}/up}}"
if [ -n "${PING_URL}" ]; then
    (
        while true; do
            sleep 300
            curl -fsS --max-time 30 --retry 2 --retry-delay 5 "${PING_URL}" > /dev/null 2>&1 || true
        done
    ) &
fi

exec apache2-foreground
