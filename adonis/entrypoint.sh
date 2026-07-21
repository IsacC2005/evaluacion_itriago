#!/usr/bin/env sh
set -e

echo "Esperando a Postgres en $DB_HOST:$DB_PORT..."
until node -e "require('net').connect(Number(process.env.DB_PORT),process.env.DB_HOST).on('connect',()=>process.exit(0)).on('error',()=>process.exit(1))" 2>/dev/null; do
  sleep 1
done
echo "Postgres disponible."

node ace migration:run --force
node ace db:seed

exec node ace serve --no-assets
