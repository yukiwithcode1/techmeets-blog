# 段階1: PHP の部品をそろえる
FROM composer:latest AS composer-builder
WORKDIR /app
COPY src/composer.json src/composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-scripts

# 段階2: 画面のかざりのファイルを作る
FROM node:20 AS node-builder
WORKDIR /app
COPY src/package*.json ./
RUN npm ci
COPY src/resources ./resources
COPY src/vite.config.js src/tailwind.config.js src/postcss.config.js ./
RUN npm run build

# 段階3: 完成品だけを入れる箱
FROM php:8.2-fpm-alpine
WORKDIR /var/www/html

# PHP からデータベースにつなぐ部品
RUN apk upgrade --no-cache && apk add --no-cache tzdata \
    && docker-php-ext-install pdo pdo_mysql

# 写真は10MBまで、時計は東京(開発用の箱と同じ)
RUN printf "upload_max_filesize=10M\npost_max_size=10M\n" > /usr/local/etc/php/conf.d/uploads.ini \
    && cp /usr/share/zoneinfo/Asia/Tokyo /etc/localtime

# ブログを動かす人(root ではない、できることが少ない人)
RUN addgroup -g 1000 appuser && adduser -D -u 1000 -G appuser appuser

COPY src/ .
COPY --from=composer-builder /app/vendor ./vendor
COPY --from=node-builder /app/public/build ./public/build

# appuser が書きこめるのは、この2つの場所だけ
RUN rm -f bootstrap/cache/*.php && php artisan package:discover \
    && chown -R appuser:appuser storage bootstrap/cache

USER appuser
