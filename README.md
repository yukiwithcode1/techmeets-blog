# Laravel Docker 環境

Docker Compose で Laravel の開発環境を作るプロジェクトです。

## 構成
- nginx（Webサーバー）
- app（PHP 8.2-FPM + Composer）
- db（MySQL 8.0）
- phpMyAdmin（DB管理画面）

## 必要なもの
- Docker Desktop

## セットアップ手順

1. .env.example をコピーして .env を作り、MYSQL_ROOT_PASSWORD に好きなパスワードを書く

        cp .env.example .env

2. コンテナを起動する

        docker compose up -d --build

3. app コンテナに入り、Laravel の準備をする

        docker compose exec app bash
        composer install
        cp .env.example .env
        php artisan key:generate

4. src/.env の DB 設定を次のようにする（DB_PASSWORD は手順1と同じパスワード）

        DB_CONNECTION=mysql
        DB_HOST=db
        DB_PORT=3306
        DB_DATABASE=laravel
        DB_USERNAME=root
        DB_PASSWORD=（手順1と同じパスワード）

5. マイグレーションを実行する

        php artisan migrate

## 確認
- Laravel: http://localhost
- phpMyAdmin: http://localhost:8080

## 注意
- .env は GitHub に上げません（パスワードが入っているため）。
- 時刻は日本時間（Asia/Tokyo）に設定しています。
