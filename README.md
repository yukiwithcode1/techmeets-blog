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

## Week 10:API とフロントエンド(Vue.js)

### やったこと

| 内容 | 説明 |
|---|---|
| 投稿の API(基本課題) | 一覧・1件取得・新規作成を JSON で返す。返す項目は PostResource でそろえた |
| Vue.js の画面(基本課題) | axios で API を呼び出し、タイトル・本文・投稿者を一覧表示する |
| CORS の設定(基本課題) | フロントエンドの URL だけを許可した |
| 投稿フォーム(練習課題1) | 画面から記事を投稿し、保存したあとに一覧を取り直す |
| コンポーネント分割(練習課題2) | 一覧・1件分の表示・フォームの3つに分けた |

### API

| メソッド | URL | できること |
|---|---|---|
| GET | /api/posts | 記事の一覧 |
| GET | /api/posts/{id} | 記事を1件取得 |
| POST | /api/posts | 記事の新規作成(認証なし。テスト用ユーザーの投稿になる) |

### 動かし方

初めての場合は、先に上の「セットアップ手順」を終わらせておく。

Laravel(API)

1. Docker を起動する:`docker compose up -d`
2. PHP の部品を入れる:`docker compose exec app composer install`
3. テーブルを作る:`docker compose exec app php artisan migrate`
4. テスト用ユーザーを作る:`docker compose exec app php artisan db:seed`
5. http://localhost/api/posts を開き、JSON が表示されれば成功

my-frontend(Vue.js。Node.js 22.18 以上の 22 系、または 24.12 以上が必要)

1. 部品を入れる:`npm --prefix my-frontend install`
2. 起動する:`npm --prefix my-frontend run dev`
3. http://localhost:5173 を開く

### コンポーネント分割の理由

画面を「記事を取ってきて並べる PostList」「1件分を見せる PostCard」「新しい記事を送る PostForm」の3つに分けました。仕事ごとに分けると、直す場所がすぐ分かるからです。たとえば記事の見た目を変えたいときは PostCard を1か所直せば、すべての記事に反映されます。PostForm は投稿が終わったことを知らせるだけにして、一覧の取り直しは PostList に任せました。

## Week 11:AWS へのデプロイ

### 使ったもの

| サービス | 役割 |
|---|---|
| EC2(Ubuntu、t3.micro) | Laravel を Docker で動かすサーバー |
| Elastic IP | EC2 を止めても変わらない住所 |
| RDS(MySQL 8.4) | 記事やユーザーを保存するデータベース |
| S3 | 記事の画像の保存場所 |

公開した URL:http://3.114.120.14/posts (使わないときは EC2 と RDS を停止しています)

### デプロイ手順

1. EC2 に SSH で入り、Docker をインストールする
2. リポジトリを取得する:`git clone https://github.com/yukiwithcode1/techmeets-blog.git`
3. `cd techmeets-blog` で移動し、直下の `.env` に `COMPOSE_FILE=docker-compose.prod.yml` と書く(DB は RDS を使うので、nginx と app だけを動かす)
4. `cp src/.env.example src/.env` のあと、次の値を書く
   - `APP_ENV=production`、`APP_DEBUG=false`、`APP_URL`
   - RDS の接続先:`DB_CONNECTION=mysql`、`DB_HOST`、`DB_PORT`、`DB_DATABASE`、`DB_USERNAME`、`DB_PASSWORD`
   - S3 の設定:`FILESYSTEM_DISK=s3`、`AWS_DEFAULT_REGION`、`AWS_BUCKET`
5. 起動する:`docker compose up -d --build`
6. PHP の部品を入れる:`docker compose exec app composer install --no-dev`
7. 書き込みの許可をつける:`docker compose exec app chown -R www-data:www-data storage bootstrap/cache`
8. 画面の CSS と JS を作る:`docker run --rm -v "$(pwd)/src:/app" -w /app node:lts sh -c "npm ci && npm run build"`
9. アプリのキーを作る:`docker compose exec app php artisan key:generate`
10. テーブルを作る:`docker compose exec app php artisan migrate --force`

### セキュリティグループの設計理由

| 対象 | ポート | 許可する相手 | 理由 |
|---|---|---|---|
| EC2 | 22(SSH) | 自分の IP だけ | サーバーを操作する入り口なので、自分だけが入れればよい。全員に開けると、総当たりの攻撃を受けやすくなる |
| EC2 | 80(HTTP) | 全員(0.0.0.0/0) | ブログは誰でも見られるようにしたいから |
| RDS | 3306(MySQL) | EC2 のセキュリティグループだけ | データベースを使うのは Laravel だけ。インターネットから直接さわれないようにする |

443(HTTPS)は Week 13 で全員に開けました。使わないポートは開けていません。

### S3 の画像

- 記事の投稿画面で画像を選ぶと S3 に保存し、場所を `posts.image_path` に入れる
- バケットは公開せず、30分だけ使える URL(`temporaryUrl`)で表示する
- アクセスキーの代わりに、EC2 に IAM ロールをつけた。キーを `.env` に書かないので、もれる心配がない。許可したのは、このバケットの中の操作だけ


## Week 12:外部 API 連携(Stripe・メール・Webhook)

### できること

| 機能 | 内容 |
|---|---|
| 投げ銭 | 記事のページの「応援する」ボタンから、Stripe のテスト決済で500円を払える |
| 応援の履歴 | だれが・どの記事を・いくら応援したかを `supports` テーブルに保存する |
| 登録メール | 会員登録をすると、お礼のメールが送られる(Mailpit で確認) |
| Webhook | Stripe からの決済完了のお知らせを受け取り、決済 ID をログに残す |

### 動かし方

1. `src/.env` に次の値を書く(値は GitHub に載せない)
   - `STRIPE_KEY`、`STRIPE_SECRET`、`STRIPE_WEBHOOK_SECRET`
   - `MAIL_MAILER=smtp`、`MAIL_HOST=mailpit`、`MAIL_PORT=1025`
2. `docker compose up -d`
3. `docker compose exec app composer install`
4. `docker compose exec app php artisan migrate`
5. メールの確認:http://localhost:8025

Webhook を試すときは、Stripe CLI で次を実行し、表示された `whsec_` で始まる値を `STRIPE_WEBHOOK_SECRET` に入れる。

```
stripe listen --events payment_intent.succeeded --forward-to localhost/api/webhook/stripe
stripe trigger payment_intent.succeeded
```

### 気をつけたところ

- Stripe が使えないときは、英語のエラー画面ではなく日本語の案内を出し、くわしい理由はログに残す
- 同じ決済を二重に保存しないように、`stripe_session_id` を重複できない列にした
- Webhook は署名を確かめ、合わないものは 400 で断る

### 教材とちがうところ

- `payment_method_types` は新しい Stripe API で使えなくなったので、`allowed_payment_method_types` を使った
- `stripe listen` は、受け取るイベントの指定が必要になったので、`--events` をつけた

## Week 13:独自ドメインと HTTPS

公開したブログ:https://yukiwithcode.com/posts

### お客さんが来てからの流れ

1. DNS が `yukiwithcode.com` を `3.114.120.14` に変える
2. EC2 の Nginx が受け付ける(80番と443番)
3. Nginx が `127.0.0.1:8000` のブログに渡す

`http://` や `www` ありで来た人は、`https://yukiwithcode.com` に案内する。

### 動作確認のコマンド

| コマンド | 出たもの | 意味 |
|---|---|---|
| `dig yukiwithcode.com +short` | `3.114.120.14` | ドメインが自分のサーバー(EC2)につながっている |
| `curl -I https://yukiwithcode.com/posts` | `200 OK`、`Server: nginx` | ページが開けた。返事をしたのは受付の Nginx |
| `curl -I http://yukiwithcode.com/posts` | `301`、`Location: https://...` | 引っこしの案内。https の住所に行く |
| `sudo certbot certificates` | `Expiry Date: 2027-03-30` | 証明書の期限。`certbot.timer` が動いていて、自動で更新される |

### つまずいたところ

https にしたら、ログイン画面のかざり(CSS)が消えた。CSS の住所が `http://` のままで、Safari が受け取らなかったから。`trustProxies` と `APP_URL` を直したら元に戻った。

## Week 14:テストと品質管理

### 動かし方

| コマンド | すること |
|---|---|
| `docker compose exec app php artisan test` | 全部のテストを動かす |
| `docker compose exec app php artisan test --coverage` | テストで通ったコードの割合も出す |
| `cd my-frontend && npx eslint src/` | 画面のコードの書き方を点検する |
| `cd my-frontend && npm audit` | 画面の部品に危ない物がないか調べる |
| `docker compose exec app composer audit` | Laravel の部品に危ない物がないか調べる |

テストはメモリの中の SQLite で動くので、ブログの記事は消えない。カバレッジには PCOV を使う(`docker compose build` が必要)。

### 足した機能

- いいねボタン(もう一度押すと取り消し)。先にテストを書いてから作った。押すと花火が出て、ページは開き直さない
- 記事一覧に、いいねの数を出した
- 記事をさがす欄と、人気順の並べかえ。1ページに10件出す
- カテゴリーごとに色を付けた(未分類は灰色)
- ログインしているかどうかの表示と、ログイン・ログアウトのボタン
- ページの案内を日本語にした

いいねの表を作るため、`docker compose exec app php artisan migrate` が必要。

### 教材とちがうところ

- 割引と税込みの計算は、切り捨てではなく四捨五入にした。小数の計算で1円ずれることがあったから
- ESLint は、TypeScript も読めるように `typescript-eslint` を足した
- `phpunit.xml` のデータベースの設定は、`env` のほかに `server` にも書いた。まちがって本物のデータベースを消さないため

## Week 15:自動チェックと自動公開(CI/CD)

`main` に合体すると、GitHub が下の順番で動く。途中で失敗したら、そこで止まって公開されない。

1. コードのチェック(PHP CS Fixer、PHPStan)
2. テスト(PHPUnit)。カバレッジも出る
3. 公開(サーバーに届けて、`https://yukiwithcode.com` を新しくする)

指示書は `.github/workflows/pipeline.yml`。

### 手元で動かすとき

| コマンド | すること |
|---|---|
| `docker compose exec app vendor/bin/php-cs-fixer fix` | コードの見た目をそろえる |
| `docker compose exec app vendor/bin/phpstan analyse --memory-limit=1G` | まちがいを探す |
| `cd my-frontend && npm test` | Vue の側の計算をテストする |
| `cd my-frontend && npx cypress run` | ブラウザを自動で動かして確かめる(先に `npm run dev`) |

### 教材とちがうところ

- サーバーの入り口(SSH)は、ふだん自分の家からしか入れない。GitHub が届ける間だけ開けて、終わったら閉める
- サーバーで失敗したら、続きをせずに止まるようにした

### つまずいたところ

Mac ではテストに合格したのに、GitHub では失敗した。画面の見た目のファイルが Mac にしかなかったから。テストではそのファイルを使わないようにしたら合格した。

## Week 16:ブログを1つの箱にして届ける(Docker 応用)

`main` に合体すると、GitHub が「チェック → テスト → 箱作り → 公開」の順で動く。サーバーは、できあがった箱を Docker Hub から受け取って動かすだけになった。

- ブログの箱: `sureiyax8521/techmeets-blog`
- 受付(Nginx)の箱: `sureiyax8521/techmeets-blog-web`

### やったこと

- 完成品だけを箱に入れて、軽くした
- 箱の中のブログは、できることが少ないユーザー(`appuser`)で動かす
- 弱点のある部品を Trivy で調べて、新しくした
- 30秒ごとに、ブログが返事をするか確かめる
- 受付とブログの記録を1か所に集めた。`docker compose logs -f fluentd` で見られる

### 前の箱に戻すとき(サーバーの中で)

`IMAGE_TAG=戻したい箱の番号 docker compose -f docker-compose.prod.yml up -d`

番号は Docker Hub の Tags で見られる。

## Week 17:ブログを速くする(パフォーマンス最適化)

遅い所を数字で見つけて、直して、もう一度測った。

| 直したこと | 前 | 後 |
|---|---|---|
| 記事一覧で、データベースに聞きに行く回数 | 14回 | 5回 |
| 「旅行」の記事をさがすときに見る件数(記事 約3万件) | 29,980件 | 12件 |
| 写真1枚の重さ(WebP に変える) | 1,414KB | 187KB |
| 「人気の記事」を出す時間(記事 約3万件) | 89.7ミリ秒 | 1.7ミリ秒 |

- 写真は CloudFront から届ける
- 一覧の写真は、見える所まで来たら読みこむ
- いいねや記事が変わったら、「人気の記事」の古い答えを消す
- Redis は Mac の中だけで使う。公開中のサーバーは小さいので、答えはデータベースに置く
