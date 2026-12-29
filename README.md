# COACHTECHお問い合わせフォーム

## 概要

- お問い合わせ入力・確認・送信・完了
- 管理者ログイン・ログアウト（Laravel Fortify）
- ログイン後の確認・検索・削除
- タグ追加・編集・更新・削除
- 公開API実装
- テスト（CRUD / 認証 / API）実装

## ER図

```mermaid
erDiagram
    categories ||--o{ contacts : "has"
    contacts ||--o{ contact_tag : "has"
    tags ||--o{ contact_tag : "has"

    users {
        bigint id PK
        varchar(255) name "NOT NULL"
        varchar(255) email UK "NOT NULL"
        timestamp email_verified_at "NULL"
        varchar(255) password "NOT NULL"
        varchar(100) remember_token "NULL"
        timestamp created_at "NULL"
        timestamp updated_at "NULL"
    }

    categories {
        bigint id PK
        varchar(255) content "NOT NULL"
        timestamp created_at "NULL"
        timestamp updated_at "NULL"
    }

    contacts {
        bigint id PK
        bigint category_id FK "NOT NULL"
        varchar(255) first_name "NOT NULL"
        varchar(255) last_name "NOT NULL"
        tinyint gender "NOT NULL (1:男性, 2:女性, 3:その他)"
        varchar(255) email "NOT NULL"
        varchar(11) tel "NOT NULL"
        varchar(255) address "NOT NULL"
        varchar(255) building "NULL"
        varchar(120) detail "NOT NULL"
        timestamp created_at "NULL"
        timestamp updated_at "NULL"
    }

    tags {
        bigint id PK
        varchar(50) name UK "NOT NULL"
        timestamp created_at "NULL"
        timestamp updated_at "NULL"
    }

    contact_tag {
        bigint id PK
        bigint contact_id FK "NOT NULL"
        bigint tag_id FK "NOT NULL"
        timestamp created_at "NULL"
        timestamp updated_at "NULL"
    }
```

## 環境構築手順

### 1. リポジトリをクローンしてディレクトリへ移動

```bash
git clone git@github.com:naco82/contact-form.git
cd contact-form
```

### 2. 環境変数ファイルを作成

```bash
cp .env.example .env
```

### 3. Composer依存パッケージのインストール

```bash
docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v "$(pwd):/var/www/html" \
  -w /var/www/html \
  -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
  laravelsail/php82-composer:latest \
  composer install
```

### 4. Dockerコンテナ（Laravel Sail）を起動

```bash
./vendor/bin/sail up -d
```

### 5. アプリケーションキーの生成

```bash
./vendor/bin/sail artisan key:generate
```

### 6. データベースのマイグレーションと初期データ投入

```bash
./vendor/bin/sail artisan migrate --seed
```

※ 既存のデータベースをリセットして再投入する場合は以下を実行してください。

```bash
./vendor/bin/sail artisan migrate:fresh --seed
```

### 7. フロントエンドのセットアップ

Sailコンテナが起動している状態で実行してください。

```bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
```

※ `./vendor/bin/sail npm run dev` は実行したままにしてください。

## 使用技術

- PHP: 8.2
- Laravel: 10.x
- DB: MySQL 8.0
- フロントエンド: Vite, Tailwind CSS ^3.4.0
- 開発ツール: Docker / Laravel Sail / phpMyAdmin

## 開発環境URL

- お問い合わせフォーム：http://localhost
- ログイン画面：http://localhost/login
- 管理者画面：http://localhost/admin
- phpMyAdmin：http://localhost:8080

## 作成者

櫻田佳奈子
