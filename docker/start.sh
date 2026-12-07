#!/bin/sh

set -e

echo "Inicializando AlergTO..."

# Configurar a porta do Render
PORT="${PORT:-10000}"

sed -i "s/^Listen 80$/Listen ${PORT}/" \
    /etc/apache2/ports.conf

sed -i "s/<VirtualHost \*:10000>/<VirtualHost *:${PORT}>/" \
    /etc/apache2/sites-available/000-default.conf

# Verificar a chave da aplicação
if [ -z "${APP_KEY:-}" ]; then
    echo "ERRO: APP_KEY não configurada."
    exit 1
fi

# Preparar o cache do Laravel
php artisan config:cache
php artisan view:cache

echo "AlergTO iniciado na porta ${PORT}."

exec apache2-foreground