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

## Week 8:認証(Breeze)+セキュリティ

### 機能一覧

| 機能 | 内容 |
|---|---|
| ユーザー登録・ログイン | Laravel Breeze(Blade)を導入。/register・/login・/dashboard・/profile |
| ログインユーザーのみ投稿 | 記事の作成・編集・削除のルートを auth ミドルウェアのグループに入れた。未ログインはログイン画面へ |
| 自分の投稿のみ編集・削除 | posts に user_id を追加。保存時にログインユーザーの ID を記録し、edit / update / destroy で投稿者と違えば 403 |
| コメント(練習課題1) | 記事の詳細ページにコメント欄。一覧は誰でも閲覧可、投稿はログインユーザーのみ、削除は自分のコメントのみ |
| セキュリティ対策 | XSS は Blade の {{ }} でエスケープ、CSRF は全フォームに @csrf、SQLインジェクションは Eloquent(プリペアドステートメント)、パスワードは Breeze が bcrypt でハッシュ化 |

### 追加したテーブル・カラム

| テーブル | カラム | 型 | 説明 |
|---|---|---|---|
| posts | user_id | foreignId(nullable) | 投稿者(users.id)。Breeze 導入前の記事は空 |
| comments | id | bigint | 主キー |
| comments | post_id | foreignId | どの記事へのコメントか(記事削除で一緒に削除) |
| comments | user_id | foreignId | 書いた人(users.id) |
| comments | body | text | コメント本文 |
| comments | created_at / updated_at | timestamp | 作成・更新日時 |

### セットアップ手順

1. リポジトリを clone して、`laravel-docker-app` フォルダに移動する
2. `src/.env.example` をコピーして `src/.env` を作る
3. Docker を起動する:`docker compose up -d`
4. PHP の部品を入れる:`docker compose exec app composer install`
5. アプリの鍵を作る:`docker compose exec app php artisan key:generate`
6. テーブルを作る:`docker compose exec app php artisan migrate`
7. 画面のデザインを作る(Mac/Windows 側で実行。Node.js が必要):`npm --prefix src install` → `npm --prefix src run build`
8. ブラウザで http://localhost/register を開いて会員登録し、http://localhost/posts から使う

### 補足

- Breeze が上書きする `layouts/app.blade.php` の代わりに、ブログ・商品・イベントの画面は `layouts/blog.blade.php` を使っている
- Docker の app コンテナには Node.js が入っていないため、npm はホスト側で実行する


## Week 9:設計・責務分離(Repository / Service / Policy)

### やったこと

| 内容 | 説明 |
|---|---|
| 記事機能のリファクタリング(基本課題) | DB の読み書きを PostRepository、保存とログの段取りを PostService に分け、PostController は受付だけにした |
| 認可を Policy に移した | 自分の記事だけ編集・削除できるチェックを、abort(403) から PostPolicy と Gate::authorize に変えた |
| タスク管理(練習課題1) | 最初から Repository / Service の形で作成。自分のタスクだけ追加・完了切り替え・削除できる。ルートは Route::resource |
| 商品管理のリファクタリング(練習課題2) | ProductController の重複していた入力チェックと保存処理をまとめ、ProductRepository と ProductService に分けた |

### 追加したファイル

| 場所 | ファイル |
|---|---|
| app/Repositories | PostRepository.php / TaskRepository.php / ProductRepository.php |
| app/Services | PostService.php / TaskService.php / ProductService.php |
| app/Policies | PostPolicy.php |

### 追加したテーブル

| テーブル | カラム | 型 | 説明 |
|---|---|---|---|
| tasks | id | bigint | 主キー |
| tasks | user_id | foreignId | 誰のタスクか(ユーザー削除で一緒に削除) |
| tasks | title | string | やること |
| tasks | is_done | boolean(初期値 false) | 完了したかどうか |
| tasks | created_at / updated_at | timestamp | 作成・更新日時 |

### 使い方

- `docker compose exec app php artisan migrate` で tasks テーブルを作る
- ログインして http://localhost/tasks を開く