#!/usr/bin/env bash
set -e

# Genera un .env consistente para CLI y para `artisan serve`.
# (El servidor embebido lee el archivo .env, no solo las variables del entorno.)
if [ ! -f .env ]; then
  cp .env.example .env
fi
if ! grep -q "^APP_KEY=base64" .env; then
  php artisan key:generate --force
fi

# Fuerza la configuración de base de datos hacia Postgres del compose.
set_env() {
  key="$1"; val="$2"
  if grep -qE "^#?\s*${key}=" .env; then
    sed -i -E "s|^#?\s*${key}=.*|${key}=${val}|" .env
  else
    echo "${key}=${val}" >> .env
  fi
}
set_env DB_CONNECTION "pgsql"
set_env DB_HOST "${DB_HOST:-db}"
set_env DB_PORT "${DB_PORT:-5432}"
set_env DB_DATABASE "${DB_DATABASE:-inventory}"
set_env DB_USERNAME "${DB_USERNAME:-inventory}"
set_env DB_PASSWORD "${DB_PASSWORD:-inventory}"

echo "Esperando a Postgres en $DB_HOST:$DB_PORT..."
until php -r "exit(@fsockopen(getenv('DB_HOST'), (int)getenv('DB_PORT')) ? 0 : 1);" 2>/dev/null; do
  sleep 1
done
echo "Postgres disponible."

php artisan migrate --force
php artisan db:seed --force
php artisan config:clear

exec php artisan serve --host=0.0.0.0 --port=8000
