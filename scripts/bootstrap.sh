#!/usr/bin/env bash
# Melengkapi paket overlay menjadi project Laravel 12 utuh, lalu migrasi + seed.
# Aman dijalankan ulang. Variabel: DB_HOST DB_PORT DB_DATABASE DB_USERNAME DB_PASSWORD
set -euo pipefail
cd "$(dirname "$0")/.."

if [ ! -f artisan ]; then
  composer create-project laravel/laravel /tmp/laravel "12.*" --no-interaction
  cp -rn /tmp/laravel/. .          # -n: file milik paket ini tidak ditimpa
  rm -rf vendor
fi

composer install --no-interaction --prefer-dist
[ -f .env ] || cp .env.example .env

setenv() { # setenv KEY VALUE
  if grep -qE "^#? ?$1=" .env; then sed -i -E "s|^#? ?$1=.*|$1=$2|" .env; else echo "$1=$2" >> .env; fi
}
setenv APP_LOCALE id
setenv APP_TIMEZONE Asia/Jakarta
setenv DB_CONNECTION mysql
setenv DB_HOST "${DB_HOST:-127.0.0.1}"
setenv DB_PORT "${DB_PORT:-3306}"
setenv DB_DATABASE "${DB_DATABASE:-rkas}"
setenv DB_USERNAME "${DB_USERNAME:-root}"
setenv DB_PASSWORD "${DB_PASSWORD:-}"

php artisan key:generate --force
for i in $(seq 1 30); do
  php artisan migrate:fresh --seed --force && break
  echo "Menunggu database ($i)..."; sleep 3
done
