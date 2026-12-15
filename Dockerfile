FROM dunglas/frankenphp:latest-php8.4

WORKDIR /app

COPY Caddyfile /etc/caddy/Caddyfile
COPY . /app
