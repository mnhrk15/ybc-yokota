# ybc-yokota（本体）デプロイ手順（さくらのマネージドサーバ / SSH + rsync）

作成: 2026-06-14（セッション5）。RENEWAL_PLAN.md §5・§8 を前提とする。
本番反映は RENEWAL_PLAN §5 のリリース順序（Phase 5）と本書の公開チェックリストに従うこと。

## 0. 最重要ルール（先に読む）

- **本体ドキュメントルートには、リポジトリ管理外の資産が大量に同居している**:
  `/blog/`（Movable Type のNEWS・リクルートブログ・求人特集の記事すべて）、`/recruit/`
  の旧ページ群、`mailformpro/`、過去画像 等。
- したがって **本体ルートへの `--delete` 付き同期は絶対に行わない**（これらが全削除される）。
- 本体ルートは「**リポジトリ管理対象のファイル/ディレクトリを明示列挙した限定同期**」とする。
- 必ず `-n`（ドライラン）で差分を確認してから本実行する。

## 1. デプロイマッピング（本体ルートのみ・限定同期）

| リポジトリ側（明示列挙） | 本番側 | `--delete` |
|---|---|---|
| `index.php shoplist.php profile.php history.php news.php robots.txt sitemap.xml .htaccess _includes _data css js assets` | ドキュメントルート直下 | **不可（同居資産があるため）** |

```bash
# 必ず -n（ドライラン）で差分を確認してから --delete を付けずに実行する
rsync -avzn --exclude .git --exclude docs \
  index.php shoplist.php profile.php history.php news.php robots.txt sitemap.xml .htaccess \
  _includes _data css js assets \
  サーバー:/path/to/docroot/
```

同期前にサーバー側で対象ファイル/ディレクトリをドキュメントルート**外**へバックアップする
（例: `~/backup/YYYYMMDD/`。web root 配下に置くと旧HTML・PHPソースが公開URLで露出するため不可
— RENEWAL_PLAN §8）。

### 1-1. ルート `.htaccess` の扱い（重要・上書き配置）

本リポジトリの `.htaccess` は本番ルートの既存 `.htaccess` を**上書き**配置する。本番実体（2026-06-23 取得スナップショット）を
確認した結果、現行ルート `.htaccess` の中身は **① `.htaccess`/`.htpasswd` 自体の保護 ② 迷惑アクセスの IP/ホスト拒否リスト
③ HTTP→HTTPS 強制リダイレクト** の3点のみで、**`/blog/` 等の rewrite や旧 .html→.php の 301 は存在しない**。
この①②③はリポジトリ版 `.htaccess` の冒頭に保全済みで、そこへリニューアルの規則（旧.html→.php 301／`_includes`・`_data` の 403／
セキュリティヘッダ nosniff・SAMEORIGIN／www 雛形）を足してある。したがって上書きしても現行の迷惑遮断と常時SSLは失われない。

- **上書き前に必ず本番の現行 `.htaccess` を取得し、リポジトリ版と `diff` すること。** スナップショット取得（2026-06-23）
  以降に IP 拒否リストへ追記がある可能性があるため、新規 `deny from …` 行があればリポジトリ版へマージしてから配置する。
- 常時SSL（http→https）の実体は③の RewriteRule。HSTS はこの③が前提のため、www 統一の確定後に有効化可（`.htaccess` 内コメント参照）。
- 注意: `/recruit/` は**独自の `.htaccess`** を持ち、そこで `RewriteEngine On` するためルートの③（https 強制）を**継承しない**。
  `/recruit/*` の https 強制は採用リポジトリ側 DEPLOY で別途手当てする（採用 `docs/DEPLOY.md` 参照）。

## 2. /blog/（過去記事）の扱い — 触れない＝自動保全

- 2026-06 調査時点で、ブログ3系統はいずれも **200 で生存・リポジトリ管理外**:
  - `/blog/topics/` … 本体NEWS。**MT 5.12 の静的HTML**出力（最終 2020-07）。例: `/blog/topics/2020/07/post-6.html`
  - `/blog/topic/` … リクルートブログ。**PHP 動的出力**（最終 2019頃・約53記事・index_2〜index_7.php）。例: `/blog/topic/2019/05/post-45.php`
  - `/blog/feature/` … 求人特集。**PHP 動的出力**。例: `/blog/feature/2016/10/be-star-magazine-201504.php`
- **過去記事URLを404にしないことが絶対条件**。上記の限定同期は `/blog/` を一切列挙しないため、
  サーバー上の `/blog/` はそのまま残る（＝保全される）。`/blog/topic/`・`/blog/feature/` は
  PHP実行環境の継続が前提（現状の本番は PHP 稼働中）。
- 新トップ／お知らせ一覧（`/news.php`）の NEWS は `_data/news.php` 配列で管理し、各記事は
  自前の詳細ページ `/news.php?id={slug}` を持つ（一覧・詳細は単一の `news.php` が ?id で分岐）。
  当時の写真は施主確認（2026-07-14・掲載可）を経て `assets/news/{slug}/` へ移植済み（post-6 の口コミ画面のみ
  参照元画像の消失により未掲載）。旧アーカイブ記事（`/blog/topics/…`）は出典記録として温存するが、各詳細は自前ホストで完結し
  旧ブログへの誘導リンクは出力しない（`old_url` はデータ保持のみ＝描画しない。施主決定。`_data/news.php` 冒頭注記参照）
  （旧→新の 301 はしない＝新旧併存・canonical と内部リンクで新を正とする方針）。MT への新規投稿はしない。
  MT 管理画面（mt.cgi）は一般的パスでは 404。EOL CMS のセキュリティリスクがあるため、所在を施主に
  確認し不要なら無効化を推奨（RENEWAL_PLAN §6）。

## 3. DirectoryIndex の罠（公開時の必須確認）

- 本体トップは `index.php`。本番スナップショット（2026-06-23）のルート直下に `index.html`/`index.htm` は
  **存在しない**ため、`index.php` を上書き配置すれば `/` は新トップを返す見込み（さくら既定 DirectoryIndex は
  `index.html index.htm index.php` 系で、下記の旧候補はいずれも対象外）。
- ただし旧トップ候補として `index.swf`（約1MB）・`index2.html`・`index_old.html`・`index_test.html`・
  `index_*.php`（`index_test.php` / `index_20150224.php` 等）・`index.php.bad`・`index.php.org` が残存する。
  これらは既定 DirectoryIndex の対象外で `/` に自動配信されないが、(a) 公開後に
  `curl -sI https://www.ybc-yokota.com/` と本文取得で配信元が**新 `index.php`（新マークアップ）**であることを必ず確認、
  (b) 独自の `DirectoryIndex` をサーバに追加しないこと、(c) バックアップ後に上記旧 `index*` 群を web root 外へ退避（ハイジーン）を推奨。
  なお `index.html`/`index.htm` が再出現していないことも念のため確認する。
- 旧 `.html`（shoplist/profile/company/access/operation/history/history02/history03）は `.htaccess`
  の 301 で新 `.php` へ転送されるが、Redirect が効かない環境では旧HTMLが見え続けるため、
  下記チェックリストで 301 を curl 全件確認する。

## 4. robots.txt / sitemap.xml / www 統一

- `robots.txt`・`sitemap.xml` は本リポジトリで新設済み（実サイトには未設置だった）。限定同期に含めて配置する。
- 公開後、`https://www.ybc-yokota.com/robots.txt`・`/sitemap.xml` が 200 で返ることを確認し、
  Google Search Console に sitemap を登録する。
- **www 統一**: `.htaccess` 末尾に non-www → www の 301 雛形を**コメントアウトで用意**してある。
  さくらのコントロールパネルで既に www 強制リダイレクトを設定していないことを確認してから有効化すること
  （二重リダイレクト／ループ防止。RENEWAL_PLAN §9・§10.10）。

## 5. 公開時チェックリスト（本体）

1. 同期前にサーバー側対象を web root 外へバックアップ（`~/backup/YYYYMMDD/`）。
2. 配信元が新 `index.php` であること（DirectoryIndex の罠・§3 参照。`index.html`/`index.htm` は本番に不在だが
   再出現していないことも確認し、旧 `index*` 群はバックアップ後に web root 外へ退避）。
3. **前段CDN（さくらウェブアクセラレータ）のキャッシュをパージしてから、以降 4〜9 の curl 検証を行う**。
   本番は `server: nginx` ＋ `via: ApacheTrafficServer`（さくらウェブアクセラレータ）で、旧 `.html` 等は
   `cache-control: s-maxage=300` / `x-cache: HIT` のエッジキャッシュ対象（実測）。rsync で差し替えても
   TTL（最大300秒）切れまでエッジは旧コンテンツ・旧URLの応答を返すため、**パージしないと下記の検証が旧
   キャッシュで誤判定する**（反映済みでも旧表示／未反映でも成功に見える）。
   - さくらのコントロールパネルでウェブアクセラレータのキャッシュをパージ（または対象URLを個別パージ）。
   - 各 curl は `-sI` で `x-cache: MISS` ／ `age` が十分小さいことを確認する。確実を期す場合は `-H 'Cache-Control: no-cache'` を併用。
   - 動的フォーム `/recruit/contact/` も `x-cache: HIT` の共有キャッシュ対象になりうるため、フォームを
     キャッシュ対象から外せるか／パージ運用について施主・事業者に確認する。
4. 旧 `.html` → 新 `.php` の 301 を curl 全件確認:
   `shoplist / profile / company(#greeting) / access(#access) / operation(#operation) / history / history02 / history03`。
   - http 発の旧 `.html` は「http→https（③）→.php（RedirectMatch）」の**2〜3ホップ**になる（旧 .html は --delete なし同期で
     サーバに残存するため）。`curl -sIL http://www.ybc-yokota.com/shoplist.html` で**最終到達が https の `.php`（200）**であること、
     リダイレクト総数が 2〜3 の許容範囲（無限ループしていない）ことを確認する。
5. `/_includes/`・`/_data/` への直アクセスが 403（または白画面 exit）。
6. `/blog/` のサンプル記事が 200 のまま（例: `/blog/topics/2020/07/post-6.html`・`/blog/topic/2019/05/post-45.php`）。
7. `robots.txt`・`sitemap.xml` が 200。Search Console に sitemap 登録。
8. （施主確認後）www 統一を有効化し、`http://ybc-yokota.com/` → `https://www.ybc-yokota.com/` の 301 を確認。
9. トップ／フッターの「お知らせ」から `/news.php`（一覧・200）へ遷移し、各見出しが自前詳細
   `/news.php?id={slug}`（200）を開くこと。未知 id（例 `?id=xxx`）が `/news.php` へ 302 で戻ること。
   各詳細は自前ホストで完結し、**旧ブログ（`/blog/topics/…`）への誘導リンクは出力しない方針**
   （施主決定。`old_url` は出典記録としてデータに保持のみ＝描画しない）。
   記事内の写真（`assets/news/{slug}/…`）が表示されること（例: `?id=styling-collection` の受賞写真）。
   旧 `/blog/topics/…` 記事自体は 200 のまま温存される点は §2・本チェックリスト 6 で別途確認する。

## 6. git との関係（本番に配置するブランチ）

- **本番ドキュメントルートへ rsync するのは `main` ブランチ（リニューアル成果 `feature/php-include` をマージ済みの状態）の作業ツリー。**
  リニューアルの全成果は現状 `feature/php-include` 上にあるため、**公開前に `feature/php-include` を `main` へマージして push** すること。
  未マージの旧 `main` を誤って同期すると、リニューアル前のコードが本番に出る。
- rsync（§1）実行直前に、配置元リポジトリで以下を必ず目視確認してから同期する:
  - `git branch --show-current` が `main`（`feature/php-include` マージ済み）であること
  - `git status` がクリーン（未コミットの変更が無い）であること
  - `git rev-parse --short HEAD` が `feature/php-include` をマージしたコミットを指すこと
- リポジトリが常に正。サーバー上での直接編集は原則禁止（やむを得ず編集した場合はリポジトリへ逆反映）。
- ローカルの `php -S` は `.htaccess`（301 / 403）を解釈しないため、301/403 の検証は本番でのみ curl で行う。
