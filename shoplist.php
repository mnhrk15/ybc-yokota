<?php
define('YBC', true);
require __DIR__ . '/_data/shops.php';
$page = [
  'title'       => '店舗案内｜横浜・横須賀の美容室・サロン｜YOKOTA CORPORATION GROUP',
  'description' => '横浜（上大岡・二俣川・みなとみらい）・横須賀（横須賀中央・久里浜）エリアに展開するヨコタコーポレーショングループの美容室・サロンのご案内。各店舗の住所・電話番号・営業時間の一覧です。',
  'path'        => '/shoplist.php',
  'nav'         => 'shoplist',
  'body_class'  => 'page-shoplist',
];
require __DIR__ . '/_includes/head.php';
require __DIR__ . '/_includes/header.php';

// 表示店舗をエリア別に振り分ける（visible => false の店舗は除外）
$areas = [
  'yokohama' => ['en' => 'YOKOHAMA', 'label' => '横浜エリア', 'shops' => []],
  'yokosuka' => ['en' => 'YOKOSUKA', 'label' => '横須賀エリア', 'shops' => []],
];
$total = 0;
foreach ($shops as $s) {
  if (empty($s['visible'])) {
    continue;
  }
  $area_key = isset($s['area']) ? $s['area'] : '';
  // 未定義エリア（タイポや新エリア）は無ラベルの幻セクション生成や件数膨張を避けるため表示対象外。
  // 新エリアを追加する場合は上の $areas に 'en'/'label' 付きで定義を追加すること。
  if (!isset($areas[$area_key])) {
    continue;
  }
  $areas[$area_key]['shops'][] = $s;
  $total++;
}
?>

    <!-- ============ Page hero ============ -->
    <section class="page-hero">
      <div class="l-container">
        <span class="eyebrow">SHOP LIST</span>
        <h1 class="page-hero__title">店舗案内</h1>
        <p class="page-hero__lead">
          横浜・横須賀エリアに<?= (int)$total ?>店舗のサロンを展開しています。<br>
          各店舗の住所・電話番号・営業時間をご案内します。
        </p>
      </div>
    </section>

    <!-- ============ Shop list ============ -->
<?php foreach ($areas as $area): ?>
<?php if (empty($area['shops'])): ?>
<?php continue; ?>
<?php endif; ?>
    <section class="shop-area">
      <div class="l-container">
        <header class="shop-area__head">
          <span class="eyebrow"><?= htmlspecialchars($area['en'], ENT_QUOTES, 'UTF-8') ?></span>
          <h2 class="shop-area__title"><?= htmlspecialchars($area['label'], ENT_QUOTES, 'UTF-8') ?></h2>
        </header>
        <ul class="shop-grid">
<?php foreach ($area['shops'] as $s): ?>
<?php $map_url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($s['name'] . ' ' . $s['branch'] . ' ' . $s['address']); ?>
          <li class="shop-grid__item">
            <article class="shop-card" id="<?= htmlspecialchars($s['id'], ENT_QUOTES, 'UTF-8') ?>">
<?php if ($s['url'] !== ''): ?>
              <a class="shop-card__thumb" href="<?= htmlspecialchars($s['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                <img src="<?= htmlspecialchars($s['image'], ENT_QUOTES, 'UTF-8') ?>"
                     alt="<?= htmlspecialchars($s['name'] . ' ' . $s['branch'], ENT_QUOTES, 'UTF-8') ?>"
                     width="<?= (int)$s['image_w'] ?>" height="<?= (int)$s['image_h'] ?>"
                     loading="lazy" decoding="async">
              </a>
<?php else: ?>
              <span class="shop-card__thumb">
                <img src="<?= htmlspecialchars($s['image'], ENT_QUOTES, 'UTF-8') ?>"
                     alt="<?= htmlspecialchars($s['name'] . ' ' . $s['branch'], ENT_QUOTES, 'UTF-8') ?>"
                     width="<?= (int)$s['image_w'] ?>" height="<?= (int)$s['image_h'] ?>"
                     loading="lazy" decoding="async">
              </span>
<?php endif; ?>
              <p class="shop-card__brand"><?= htmlspecialchars($s['brand'], ENT_QUOTES, 'UTF-8') ?></p>
              <h3 class="shop-card__name">
                <?= htmlspecialchars($s['name'], ENT_QUOTES, 'UTF-8') ?>
                <span class="shop-card__branch"><?= htmlspecialchars($s['branch'], ENT_QUOTES, 'UTF-8') ?></span>
              </h3>
              <p class="shop-card__category">— <?= htmlspecialchars($s['category'], ENT_QUOTES, 'UTF-8') ?></p>
              <dl class="shop-card__data">
                <div class="shop-card__row">
                  <dt>住所</dt>
                  <dd><?= htmlspecialchars($s['address'], ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
                <div class="shop-card__row">
                  <dt>TEL</dt>
                  <dd><a href="tel:<?= htmlspecialchars($s['tel'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($s['tel'], ENT_QUOTES, 'UTF-8') ?></a></dd>
                </div>
                <div class="shop-card__row">
                  <dt>営業時間</dt>
                  <dd>
                    <?= htmlspecialchars($s['hours'], ENT_QUOTES, 'UTF-8') ?>
<?php if ($s['closed'] !== ''): ?>
                    <br><?= htmlspecialchars($s['closed'], ENT_QUOTES, 'UTF-8') ?>
<?php endif; ?>
                  </dd>
                </div>
              </dl>
              <div class="shop-card__actions">
<?php if ($s['url'] !== ''): ?>
                <a class="btn btn--ghost-line shop-card__site" href="<?= htmlspecialchars($s['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                  <span>公式サイト</span>
                  <svg class="btn__icon" width="14" height="14" aria-hidden="true"><use href="#i-chevron-right"/></svg>
                </a>
<?php endif; ?>
                <a class="shop-card__map" href="<?= htmlspecialchars($map_url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                  <svg width="14" height="14" aria-hidden="true"><use href="#i-map-pin"/></svg>
                  <span>Googleマップ</span>
                </a>
              </div>
            </article>
          </li>
<?php endforeach; ?>
        </ul>
      </div>
    </section>
<?php endforeach; ?>

<?php require __DIR__ . '/_includes/footer.php'; ?>
