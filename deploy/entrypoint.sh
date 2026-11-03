#!/usr/bin/env sh
# Prepara o Laravel com o .env desta barbearia (só existe em tempo de execução) e segue o comando.
set -eu

: "${APP_KEY:?APP_KEY vazia no .env desta barbearia}"
: "${DB_URL:?DB_URL vazia no .env desta barbearia}"
: "${MARCA:?MARCA vazia no .env desta barbearia}"

php artisan storage:link --force >/dev/null 2>&1 || true
php artisan config:cache >/dev/null
php artisan route:cache >/dev/null
php artisan view:cache >/dev/null

exec "$@"
