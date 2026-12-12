#!/bin/sh
set -e
cd /var/www/html

# O Render gera APP_KEY sem o prefixo "base64:" exigido pelo Laravel
if [ -z "$APP_KEY" ]; then
  echo "AVISO: APP_KEY não definido; gerando um temporário."
  export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
else
  case "$APP_KEY" in
    base64:*) ;;
    *) export APP_KEY="base64:$APP_KEY" ;;
  esac
fi

if [ -z "$DB_URL" ] && [ -z "$DB_HOST" ]; then
  echo "AVISO: nenhum banco configurado (DB_URL). Usando SQLite temporário — os dados somem a cada deploy!"
fi

# A senha do admin vem SOMENTE da variável ADMIN_PASSWORD (painel do Render).
if [ -z "$ADMIN_PASSWORD" ]; then
  echo "AVISO: ADMIN_PASSWORD não definido; o seeder vai gerar uma senha aleatória (veja abaixo no log)."
fi

php artisan package:discover --ansi
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Cria/atualiza as tabelas (sem apagar dados)
php artisan migrate --force

# Popula o banco apenas na primeira vez (quando ainda não há usuários)
if [ "$(php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tail -n1)" = "0" ]; then
  echo "Banco vazio: executando seeders..."
  php artisan db:seed --force
fi

chown -R www-data:www-data storage bootstrap/cache database
exec apache2-foreground
