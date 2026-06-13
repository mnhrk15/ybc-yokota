<?php
define('YBC', true);
require __DIR__ . '/_data/history.php';
$page = [
  'title'       => '会社沿革｜美容室・トータルビューティー企業 ヨコタコーポレーション',
  'description' => '株式会社ヨコタコーポレーションの会社沿革。昭和32年のヨコタ理美容室設立から、横浜・横須賀エリアでのサロン展開、トータルビューティーグループとしての歩みをご紹介します。',
  'path'        => '/history.php',
  'nav'         => 'history',
  'body_class'  => 'page-history',
];
require __DIR__ . '/_includes/head.php';
require __DIR__ . '/_includes/header.php';
?>

    <!-- ============ Page hero ============ -->
    <section class="page-hero">
      <div class="l-container">
        <span class="eyebrow">HISTORY</span>
        <h1 class="page-hero__title">会社沿革</h1>
        <p class="page-hero__lead">
          昭和32年、小さな美容室1店舗から始まったヨコタコーポレーション。<br>
          地域とともに歩んできた半世紀以上のあゆみをご紹介します。
        </p>
      </div>
    </section>

    <!-- ============ People ============ -->
    <section class="profile-section" aria-label="受け継がれる想い">
      <div class="l-container">
        <div class="history-people">
          <figure class="history-people__item">
            <img src="assets/images/history/yokota-haruo.jpg"
                 alt="創業者 横田 治男"
                 width="230" height="325"
                 loading="lazy" decoding="async">
            <figcaption><span>創業者</span>横田 治男</figcaption>
          </figure>
          <figure class="history-people__item">
            <img src="assets/images/history/motto.jpg"
                 alt="創業者 横田治男 直筆の座右の銘"
                 width="230" height="325"
                 loading="lazy" decoding="async">
            <figcaption><span>直筆</span>座右の銘</figcaption>
          </figure>
          <figure class="history-people__item">
            <img src="assets/images/history/yokota-toru.jpg"
                 alt="代表取締役社長 横田 徹"
                 width="230" height="325"
                 loading="lazy" decoding="async">
            <figcaption><span>代表取締役社長</span>横田 徹</figcaption>
          </figure>
        </div>
      </div>
    </section>

    <!-- ============ Timeline ============ -->
<?php $era_romaji = ['昭和' => 'SHOWA', '平成' => 'HEISEI', '令和' => 'REIWA']; ?>
<?php $current_era = ''; ?>
<?php foreach ($history as $h): ?>
<?php if ($h['era'] !== $current_era): ?>
<?php if ($current_era !== ''): ?>
        </ol>
      </div>
    </section>
<?php endif; ?>
    <section class="history-era<?= $current_era === '' ? '' : ' profile-section--soft' ?>">
      <div class="l-container">
        <h2 class="history-era__title"><span class="eyebrow"><?= isset($era_romaji[$h['era']]) ? $era_romaji[$h['era']] : '' ?></span><?= htmlspecialchars($h['era'], ENT_QUOTES, 'UTF-8') ?></h2>
        <ol class="timeline">
<?php $current_era = $h['era']; ?>
<?php endif; ?>
          <li class="timeline__item">
            <p class="timeline__date">
              <?= htmlspecialchars($h['wareki'], ENT_QUOTES, 'UTF-8') ?><?= (int)$h['month'] ?>月
              <span class="timeline__ad"><?= (int)$h['ad'] ?></span>
            </p>
            <div class="timeline__body">
<?php foreach ($h['text'] as $line): ?>
              <p><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></p>
<?php endforeach; ?>
            </div>
          </li>
<?php endforeach; ?>
        </ol>
      </div>
    </section>

    <p class="history-note l-container">※平成26年以降の沿革は順次更新予定です。</p>

<?php require __DIR__ . '/_includes/footer.php'; ?>
