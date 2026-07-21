#!/usr/bin/env sh
set -e

echo "Esperando a Postgres en $DB_HOST:$DB_PORT..."
until python -c "import socket,os,sys; s=socket.socket(); s.settimeout(2)
try:
    s.connect((os.environ['DB_HOST'], int(os.environ['DB_PORT']))); s.close()
except Exception: sys.exit(1)" 2>/dev/null; do
  sleep 1
done
echo "Postgres disponible."

python manage.py migrate --noinput
python manage.py seed
python manage.py collectstatic --noinput

exec gunicorn config.wsgi:application --bind 0.0.0.0:8000 --workers 3
