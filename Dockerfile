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

# 受付(Nginx)用の箱: 画面のかざりを入れる
FROM nginx:alpine AS web
COPY src/public /var/www/html/public
COPY --from=node-builder /app/public/build /var/www/html/public/build

# 段階3: 完成品だけを入れる箱
FROM php:8.2-fpm-alpine
WORKDIR /var/www/html

# PHP からデータベースにつなぐ部品と、写真を WebP に変える部品
RUN apk upgrade --no-cache && apk add --no-cache tzdata fcgi libpng libjpeg-turbo libwebp \
    && apk add --no-cache --virtual .gd-build libpng-dev libjpeg-turbo-dev libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo pdo_mysql gd exif \
    && apk del .gd-build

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

# 「もしもし?」と聞かれたら返事をする
RUN echo "ping.path = /ping" >> /usr/local/etc/php-fpm.d/zz-docker.conf

USER appuser

# 30秒ごとに「もしもし?」と聞く。3回返事がなければ「不健康」
HEALTHCHECK --interval=30s --timeout=3s --retries=3 \
  CMD SCRIPT_NAME=/ping SCRIPT_FILENAME=/ping REQUEST_METHOD=GET \
      cgi-fcgi -bind -connect 127.0.0.1:9000 | grep -q pong || exit 1
