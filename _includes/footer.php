<?php defined('YBC') or exit; ?>
  </main>

  <!-- ============ Footer ============ -->
  <footer class="site-footer">
    <div class="l-container">
      <div class="site-footer__top">
        <a class="site-footer__logo" href="<?= $page['nav'] === 'top' ? '#top' : '/' ?>" aria-label="YOKOTA CORPORATION GROUP">
          <picture>
            <source type="image/webp" srcset="assets/images/logo.webp">
            <img class="site-footer__logo-img"
                 src="assets/images/logo.png"
                 alt=""
                 width="204" height="70"
                 loading="lazy"
                 decoding="async">
          </picture>
        </a>
        <p class="site-footer__desc">
          ヨコタコーポレーショングループは、ヘア・まつ毛・ネイル・エステの<br>
          トータルビューティーサービスを展開する美容企業です。<br>
          神奈川（横浜・横須賀エリア）を中心に複数ブランドのサロンを運営し、<br>
          お客さま一人ひとりの「美」と「心地よさ」をサポートしています。
        </p>
        <div class="site-footer__sns">
          <a class="site-footer__sns-icon" href="https://www.instagram.com/yokota_corporation/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
            <svg width="18" height="18" aria-hidden="true"><use href="#i-instagram"/></svg>
          </a>
          <a class="site-footer__sns-icon site-footer__sns-icon--line" href="https://page.line.me/ros3143v?openQrModal=true" target="_blank" rel="noopener noreferrer" aria-label="LINE">
            <svg width="18" height="18" aria-hidden="true"><use href="#i-line"/></svg>
          </a>
        </div>
      </div>

      <div class="site-footer__nav">
        <div class="footer-col">
          <h4 class="footer-col__title">サイト・店舗</h4>
          <ul class="footer-col__list">
            <li><a href="<?= $page['nav'] === 'top' ? '#top' : '/' ?>">トップページ</a></li>
            <li><a href="/news.php">お知らせ</a></li>
            <li><a href="/shoplist.php">店舗案内</a></li>
            <li><a href="https://www.ybc-yokota.com/recruit/contact/">お問い合わせ</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4 class="footer-col__title">会社案内</h4>
          <ul class="footer-col__list">
            <li><a href="/profile.php">会社案内</a></li>
            <li><a href="/history.php">会社沿革</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4 class="footer-col__title">採用情報</h4>
          <ul class="footer-col__list">
            <li><a href="https://www.ybc-yokota.com/recruit/renewal/">採用情報</a></li>
            <li><a href="https://www.ybc-yokota.com/recruit/requirements/">募集要項</a></li>
<?php /*
   リクルートブログ（/blog/topic/ = 旧 Movable Type アーカイブ・最終2019年頃）は stale 資産のため非掲載。
   施主が再開を希望した場合は、リニューアル版ブログ（news.php と同様の自前テンプレ、または /recruit/ 配下の
   新規ページ）を用意し、下記の href を差し替えて、この <li> を有効化（コメント解除）する:
            <li><a href="（リニューアル版リクルートブログのURL）">リクルートブログ</a></li>
*/ ?>
            <li><a href="https://www.ybc-yokota.com/recruit/contact/">ご応募はこちら</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4 class="footer-col__title">ブランドサイト</h4>
          <ul class="footer-col__list">
<?php
            // 全店舗ぶんのサロン公式サイトを店舗データ（_data/shops.php = shoplist・トップカードと共通の単一ソース）から
            // 自動生成する。footer は全ページ共通だが shops を読まないページ（news/history 等）もあるため require_once で
            // 確実に読み込む（既に読込済みのページは realpath 一致で二重実行されない）。visible=false や url 空（Dearest 等）は除外。
            require_once __DIR__ . '/../_data/shops.php';
            foreach ($shops as $s):
              if (empty($s['visible']) || $s['url'] === '') continue;
?>
            <li><a href="<?= htmlspecialchars($s['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($s['name'] . ' ' . $s['branch'], ENT_QUOTES, 'UTF-8') ?></a></li>
<?php endforeach; ?>
          </ul>
        </div>
      </div>

      <div class="site-footer__bottom">
        <p class="site-footer__copy">© 2011-2026 株式会社ヨコタコーポレーション All Rights Reserved.</p>
      </div>
    </div>
  </footer>

  <button class="to-top" id="toTop" type="button" aria-label="ページの先頭へ戻る">
    <svg width="18" height="18" aria-hidden="true"><use href="#i-chevron-up"/></svg>
  </button>

  <script src="js/main.js" defer></script>
</body>
</html>
