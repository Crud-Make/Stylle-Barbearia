# Imagem de produção: a mesma para toda barbearia. O que muda entre elas (MARCA, banco, chaves) vem
# do .env de cada instalação, nunca da imagem.
#
# O front (backend/public/build) e as rotas do Wayfinder são gerados ANTES, fora da imagem
# (deploy/sobe.sh roda o npm run build): buildar o Vite dentro da VPS gastaria quase 1 GB de RAM
# numa máquina que divide memória com outros sistemas.
FROM dunglas/frankenphp:1-php8.5-bookworm

RUN install-php-extensions pdo_pgsql pgsql redis intl bcmath opcache pcntl zip \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY deploy/php.ini $PHP_INI_DIR/conf.d/zz-barbearia.ini
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Dependências primeiro: mudar só código não reinstala o vendor.
COPY backend/composer.json backend/composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress

COPY backend/ ./
RUN composer dump-autoload --optimize --no-dev --no-interaction \
    && php artisan package:discover --ansi \
    && test -f public/build/manifest.json \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

COPY deploy/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

# HTTP puro na porta 8080: o HTTPS fica no Caddy da VPS, na frente.
ENV SERVER_NAME=":8080" APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr

EXPOSE 8080
ENTRYPOINT ["entrypoint"]
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
