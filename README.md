# WordPress Development Environment with wp-env

このプロジェクトは、wp-envを使用したWordPress開発環境です。

## セットアップ

### 必要な要件
- Node.js (最新安定版)
- Docker Desktop
- wp-env (`npm install -g @wordpress/env`)

### 環境の開始

```bash
# 依存関係をインストール
npm install

# WordPress環境を開始
npm run env:start
```

環境が起動したら、以下のURLでアクセスできます：
- **フロントエンド**: http://localhost:8888
- **管理画面**: http://localhost:8888/wp-admin
  - ユーザー名: `admin`
  - パスワード: `password`

### 利用可能なコマンド

- `npm run env:start` - 環境を開始
- `npm run env:stop` - 環境を停止
- `npm run env:clean` - 環境をクリーンアップ（データベースをリセット）
- `npm run env:logs` - ログを表示
- `npm run env:cli` - WP-CLIコマンドを実行
- `npm run env:tests-cli` - テスト環境でWP-CLIコマンドを実行

### プロジェクト構造

```
wp-env/
├── .wp-env.json          # wp-env設定ファイル
├── package.json          # Node.js依存関係とスクリプト
├── themes/
│   └── custom-theme/     # カスタムテーマ
│       ├── functions.php
│       ├── style.css
│       ├── index.php
│       ├── header.php
│       ├── footer.php
│       └── js/
│           └── main.js
└── plugins/
    └── custom-plugin/    # カスタムプラグイン
        └── custom-plugin.php
```

### 開発のヒント

1. **テーマ開発**: `themes/custom-theme/` ディレクトリでカスタムテーマを開発
2. **プラグイン開発**: `plugins/custom-plugin/` ディレクトリでカスタムプラグインを開発
3. **デバッグ**: `WP_DEBUG` が有効になっており、ログは `/wp-content/debug.log` に出力されます
4. **WP-CLI**: `npm run env:cli` を使用してWP-CLIコマンドを実行可能

### トラブルシューティング

- 環境が起動しない場合は `npm run env:clean` を実行してからリトライ
- Dockerコンテナの状態を確認: `docker ps`
- ログを確認: `npm run env:logs`

## カスタマイズ

`.wp-env.json` ファイルを編集して：
- WordPressバージョンの変更
- PHPバージョンの変更
- ポート番号の変更
- 追加のプラグインやテーマの設定
- 環境変数の設定

詳細については [wp-env公式ドキュメント](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-env/) を参照してください。
