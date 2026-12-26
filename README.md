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


## Week 7:Laravel の CRUD(ブログ・商品管理・イベント予約)

### 機能
| 機能 | URL | できること |
|---|---|---|
| ブログ | /posts | 記事の一覧・投稿・詳細・編集・削除 |
| 商品管理 | /products | 商品の一覧・登録・詳細・編集・削除 |
| イベント | /events | イベントの一覧・詳細 |
| 予約 | /events/{id} | イベント詳細ページから予約を作成(名前・メール・人数・日時) |
| 予約一覧 | /reservations | 予約の一覧・キャンセル |

- 全画面で共通のテンプレート(layouts/app.blade.php)と Bootstrap を使用
- 入力が空のときは、日本語のエラーメッセージを表示(バリデーション)
- イベントは phpMyAdmin で events テーブルに直接登録

### テーブル定義

#### posts(記事)
| カラム | 型 | 説明 |
|---|---|---|
| id | bigint | 番号 |
| title | string | タイトル |
| content | text | 本文 |
| created_at / updated_at | timestamp | 作成・更新日時 |

#### products(商品)
| カラム | 型 | 説明 |
|---|---|---|
| id | bigint | 番号 |
| name | string | 商品名 |
| price | integer | 値段(円) |
| description | text | 説明 |
| stock | integer | 在庫数 |
| category | string | カテゴリ |
| created_at / updated_at | timestamp | 作成・更新日時 |

#### events(イベント)
| カラム | 型 | 説明 |
|---|---|---|
| id | bigint | 番号 |
| name | string | イベント名 |
| place | string | 場所 |
| event_date | date | 開催日 |
| description | text | 説明 |
| created_at / updated_at | timestamp | 作成・更新日時 |

#### reservations(予約)
| カラム | 型 | 説明 |
|---|---|---|
| id | bigint | 番号 |
| event_id | bigint | どのイベントへの予約か(events の id) |
| name | string | 名前 |
| email | string | メール |
| people | integer | 人数 |
| reserved_at | datetime | 日時 |
| created_at / updated_at | timestamp | 作成・更新日時 |

### スクリーンショット

#### 記事一覧
![記事一覧](docs/images/posts.png)

#### 商品一覧
![商品一覧](docs/images/products.png)

#### イベント詳細と予約フォーム
![イベント詳細](docs/images/events.png)

#### 予約一覧
![予約一覧](docs/images/reservations.png)

### 追加対応(要件チェック後)

| 追加したこと | 内容 |
|---|---|
| 記事のカテゴリー | posts テーブルに category 列を追加(文字列・初期値「未分類」)。作成・編集フォームで入力し、一覧と詳細に表示 |
| ページネーション | 記事一覧を2件ずつ表示し、下にページ切り替えボタンを表示 |
| コントローラー | 処理を routes/web.php からコントローラーに移動。web.php には URL と担当コントローラーだけを書く形にした |

#### コントローラーの分担

| コントローラー | 担当 | メソッド |
|---|---|---|
| PostController | ブログ記事 | index / create / store / show / edit / update / destroy |
| ProductController | 商品管理 | index / create / store / show / edit / update / destroy |
| EventController | イベント | index / show / reserve |
| ReservationController | 予約 | index / cancel |

#### posts テーブルに追加した列

| カラム | 型 | 説明 |
|---|---|---|
| category | string | カテゴリー(初期値「未分類」) |