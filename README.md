# FINE SENSE — WordPress オリジナルテーマ

渋谷の少人数・完全予約制ヘアサロンをイメージした架空サイト「FINE SENSE」の WordPress オリジナルテーマです。  
静的HTML/CSS/JavaScriptで制作した3ページ構成のWebサイトをベースに、WordPressのテンプレート階層へ組み込み、管理画面からの記事更新に対応

## デモ・関連リンク
* **静的サイト版（ブラウザプレビュー / GitHub Pages）：**  
  https://gnipeli-byte.github.io/FINE-SENSE_static/
* **WordPressテーマ コード（本リポジトリ）：**  
  https://github.com/gnipeli-byte/FINE-SENSE_wp/

## 実装した主な機能・技術ポイント
* **オリジナルテーマ構築・パーツ分割**
  * `style.css` / `index.php` / `footer.php` による共通パーツの切り出し（`get_footer()`）
  * `wp_head()` / `wp_footer()` および `get_theme_file_uri()` によるアセット（CSS・JS・画像・Webフォント）の適切なパス解決
* **テンプレート階層による下層ページの実装**
  * トップページ（`index.php`）
  * スタイルギャラリーページ（`page-styles.php` / スラッグ：`styles`）
  * 料金メニューページ（`page-hair-menu.php` / スラッグ：`hair-menu`）
* **WordPressループを用いた動的コンテンツ出力**
  * トップページの「News（お知らせ）」セクションに `WP_Query`（サブループ・`wp_reset_postdata()`）を実装し、管理画面の「投稿」から日時・カテゴリー・本文を更新可能に設計
* **UI・フロントエンド連携**
  * `<dialog>` 要素とJavaScriptを用いた予約プレビューモーダルおよびスタイル詳細モーダルの動作維持
  * `<picture>` 要素（WebP / JPEG 出し分け）を用いたレスポンシブ画像表示

## ファイル構成
```text
fine-sense-wp/
├── style.css            # テーマ認識用メタ情報
├── index.php            # トップページテンプレート（Newsサブループ実装）
├── footer.php           # 共通フッター・モーダル・JS読み込みパーツ
├── page-hair-menu.php   # 固定ページ「Hair Menu」専用テンプレート
├── page-styles.php      # 固定ページ「Styles-More Styles」専用テンプレート
├── index.min.css        # トップページ用CSS
├── hair-menu.min.css    # Hair Menuページ用CSS
├── styles-page.min.css  # Stylesページ用CSS
├── script.js            # 共通UI・予約モーダル制御JS
├── style-gallery.js     # スタイル詳細モーダル制御JS
└── assets/              # 画像（WebP / JPEG）・ファビコン・Webフォント
```

## 開発環境
* Local（ローカルWordPress開発環境）
* PHP 8.3 / WordPress 6.x
* Visual Studio Code / Git / GitHub
