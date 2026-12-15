FROM dunglas/frankenphp:1-php8.4

WORKDIR /app

COPY Caddyfile /etc/caddy/Caddyfile
COPY . /app
