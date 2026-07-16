<?php
define('YBC', true);
require __DIR__ . '/_data/news.php';
require __DIR__ . '/_data/shops.php';
$page = [
  'title'       => 'YOKOTA CORPORATION GROUP｜横浜・横須賀の美容室・サロングループ',
  'description' => '神奈川（横浜・横須賀エリア）を中心にヘア・まつ毛・ネイル・エステの複数ブランドサロンを展開する美容企業、ヨコタコーポレーショングループ。',
  'path'        => '/',
  'nav'         => 'top',
];
require __DIR__ . '/_includes/head.php';
require __DIR__ . '/_includes/header.php';
?>

    <!-- ============ Hero ============ -->
    <section class="hero">
      <picture>
        <source type="image/webp" media="(max-width: 768px)" srcset="assets/images/hero-sp.webp">
        <source media="(max-width: 768px)" srcset="assets/images/hero-sp.jpg">
        <source type="image/webp" srcset="assets/images/hero.webp">
        <img class="hero__bg"
             src="assets/images/hero.jpg"
             alt=""
             width="1557" height="672"
             loading="eager"
             decoding="async"
             fetchpriority="high">
      </picture>

      <div class="hero__content">
        <div class="hero__copy">
          <h1 class="hero__title">
            ヨコタコーポレーション<br>
            <span class="hero__title-en">group</span><br>
            <span class="hero__title-en hero__title-en--lg">OFFICIAL</span>
          </h1>
        </div>
      </div>

      <aside class="hero__side" aria-label="SNSリンク">
        <ul class="hero__sns">
          <li class="hero__sns-item">
            <a class="hero__sns-link" href="https://www.instagram.com/yokota_corporation/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
              <span class="hero__sns-icon"><svg width="14" height="14" aria-hidden="true"><use href="#i-instagram"/></svg></span>
              <span class="hero__sns-label">INSTAGRAM</span>
              <span class="hero__sns-bar" aria-hidden="true"></span>
            </a>
          </li>
          <li class="hero__sns-item">
            <a class="hero__sns-link" href="https://page.line.me/ros3143v?openQrModal=true" target="_blank" rel="noopener noreferrer" aria-label="LINE">
              <span class="hero__sns-icon"><svg width="14" height="14" aria-hidden="true"><use href="#i-line"/></svg></span>
              <span class="hero__sns-label">LINE</span>
              <span class="hero__sns-bar" aria-hidden="true"></span>
            </a>
          </li>
        </ul>
        <div class="hero__scroll" aria-hidden="true">
          <span class="hero__scroll-circle">SCROLL</span>
          <span class="hero__scroll-line"></span>
        </div>
      </aside>
    </section>

    <!-- ============ Concept (OUR BRAND) ============ -->
    <section class="concept">
      <div class="l-container concept__inner">
        <div class="concept__text">
          <span class="eyebrow">OUR BRAND</span>
          <h2 class="concept__title">
            一人ひとりの美しさを、<br>
            トータルでデザインする。
          </h2>
          <p class="concept__lead">
            ヨコタコーポレーションは、ヘア・まつ毛・ネイル・エステの<br>
            トータルビューティーサービスで、"自分らしい毎日"を<br>
            支えるトータルビューティーグループです。<br>
            お客様のライフスタイルに合わせた上質なひとときを、<br>
            心からの想いに寄り添ってご提案しています。
          </p>
          <a class="link-button" href="https://www.ybc-yokota.com/recruit/contact/">
            <span>転職をお考えの方へ</span>
            <svg class="link-button__arrow" width="18" height="18" aria-hidden="true"><use href="#i-chevron-right"/></svg>
          </a>
        </div>

        <div class="concept__gallery">
          <figure class="concept__gallery-item concept__gallery-item--a">
            <img src="assets/images/concept-01.jpg"
                 alt="FLAiR chocolat のヘアスタイル"
                 width="1000" height="750"
                 loading="lazy" decoding="async">
          </figure>
          <figure class="concept__gallery-item concept__gallery-item--b">
            <img src="assets/images/concept-02.jpg"
                 alt="Blue-Sky のモデル"
                 width="1125" height="844"
                 loading="lazy" decoding="async">
          </figure>
          <figure class="concept__gallery-item concept__gallery-item--c">
            <img src="assets/images/concept-03.jpg"
                 alt="サロン内装"
                 width="1280" height="960"
                 loading="lazy" decoding="async">
          </figure>
          <figure class="concept__gallery-item concept__gallery-item--d">
            <img src="assets/images/concept-04.jpg"
                 alt="サロンのシャンプースペース"
                 width="1280" height="853"
                 loading="lazy" decoding="async">
          </figure>
        </div>
      </div>
    </section>

    <!-- ============ Salon (SALON LIST) ============ -->
    <section class="salon">
      <div class="l-container salon__inner">
        <div class="salon__text">
          <span class="eyebrow">SALON LIST</span>
          <h2 class="salon__title">サロンを探す</h2>
          <p class="salon__lead">
            神奈川・横浜エリアを中心に、<br>
            複数のサロンを展開しています。
          </p>
          <a class="btn btn--ghost-line" href="/shoplist.php">
            <span>エリアから探す</span>
            <svg class="btn__icon" width="16" height="16" aria-hidden="true"><use href="#i-chevron-right"/></svg>
          </a>
        </div>

        <div class="salon__cards">
<?php
$featured = [];
foreach ($shops as $s) {
  if (!empty($s['featured'])) {
    $featured[$s['featured']['order']] = $s['featured'];
  }
}
ksort($featured);
?>
<?php foreach ($featured as $f): ?>
          <article class="salon-card">
            <a class="salon-card__thumb" href="<?= htmlspecialchars($f['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
              <img src="<?= htmlspecialchars($f['image'], ENT_QUOTES, 'UTF-8') ?>"
                   alt="<?= htmlspecialchars($f['alt'], ENT_QUOTES, 'UTF-8') ?>"
                   width="<?= (int)$f['image_w'] ?>" height="<?= (int)$f['image_h'] ?>"
                   loading="lazy" decoding="async">
            </a>
            <p class="salon-card__brand"><span>YOKOTA</span><em>group</em></p>
            <h3 class="salon-card__name"><?= htmlspecialchars($f['name'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="salon-card__location"><?= htmlspecialchars($f['location'], ENT_QUOTES, 'UTF-8') ?></p>
            <p class="salon-card__tag"><?= htmlspecialchars($f['tag'], ENT_QUOTES, 'UTF-8') ?></p>
          </article>
<?php endforeach; ?>

          <a class="salon__all" href="/shoplist.php" aria-label="すべてのサロンを見る">
            <span class="salon__all-icon"><svg width="22" height="22" aria-hidden="true"><use href="#i-map-pin"/></svg></span>
            <span class="salon__all-text">すべての<br>サロンを見る</span>
          </a>
        </div>
      </div>
    </section>

    <!-- ============ Info (News / Instagram / Recruit) ============ -->
    <section class="info">
      <div class="l-container info__inner">

        <!-- News -->
        <div class="info__col info__news">
          <header class="info__head">
            <span class="eyebrow">NEWS</span>
            <h3 class="info__heading">お知らせ</h3>
          </header>
          <ul class="news-list">
<?php foreach (array_slice($news, 0, 4) as $n): ?>
            <li class="news-list__item">
              <span class="news-list__date"><?= htmlspecialchars($n['date'], ENT_QUOTES, 'UTF-8') ?></span>
              <span class="news-list__tag"><?= htmlspecialchars($n['tag'], ENT_QUOTES, 'UTF-8') ?></span>
<?php if (isset($n['link'])): ?>
              <a class="news-list__title" href="<?= htmlspecialchars($n['link'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($n['title'], ENT_QUOTES, 'UTF-8') ?></a>
<?php else: ?>
              <span class="news-list__title"><?= htmlspecialchars($n['title'], ENT_QUOTES, 'UTF-8') ?></span>
<?php endif; ?>
            </li>
<?php endforeach; ?>
          </ul>
          <a class="btn btn--ghost-line btn--sm" href="/news.php">
            <span>一覧を見る</span>
            <svg class="btn__icon" width="14" height="14" aria-hidden="true"><use href="#i-chevron-right"/></svg>
          </a>
        </div>

        <!-- Instagram -->
        <div class="info__col info__insta">
          <header class="info__head">
            <span class="eyebrow">INSTAGRAM</span>
            <p class="info__handle">@yokota_corporation</p>
          </header>
          <div class="insta-wrap">
            <ul class="insta-grid">
              <li class="insta-grid__item">
                <a href="https://www.instagram.com/yokota_corporation/" target="_blank" rel="noopener noreferrer" aria-label="Instagram投稿 1">
                  <img src="assets/images/instagram/post-01.jpg" alt="" width="600" height="600" loading="lazy" decoding="async">
                </a>
              </li>
              <li class="insta-grid__item">
                <a href="https://www.instagram.com/yokota_corporation/" target="_blank" rel="noopener noreferrer" aria-label="Instagram投稿 2">
                  <img src="assets/images/instagram/post-02.jpg" alt="" width="600" height="600" loading="lazy" decoding="async">
                </a>
              </li>
              <li class="insta-grid__item">
                <a href="https://www.instagram.com/yokota_corporation/" target="_blank" rel="noopener noreferrer" aria-label="Instagram投稿 3">
                  <img src="assets/images/instagram/post-03.jpg" alt="" width="600" height="600" loading="lazy" decoding="async">
                </a>
              </li>
              <li class="insta-grid__item">
                <a href="https://www.instagram.com/yokota_corporation/" target="_blank" rel="noopener noreferrer" aria-label="Instagram投稿 4">
                  <img src="assets/images/instagram/post-04.jpg" alt="" width="600" height="600" loading="lazy" decoding="async">
                </a>
              </li>
              <li class="insta-grid__item">
                <a href="https://www.instagram.com/yokota_corporation/" target="_blank" rel="noopener noreferrer" aria-label="Instagram投稿 5">
                  <img src="assets/images/instagram/post-05.jpg" alt="" width="600" height="600" loading="lazy" decoding="async">
                </a>
              </li>
              <li class="insta-grid__item">
                <a href="https://www.instagram.com/yokota_corporation/" target="_blank" rel="noopener noreferrer" aria-label="Instagram投稿 6">
                  <img src="assets/images/instagram/post-06.jpg" alt="" width="600" height="600" loading="lazy" decoding="async">
                </a>
              </li>
            </ul>
            <span class="insta-mark" aria-hidden="true">
              <svg width="22" height="22"><use href="#i-instagram"/></svg>
            </span>
          </div>
          <a class="btn btn--ghost-line btn--sm" href="https://www.instagram.com/yokota_corporation/" target="_blank" rel="noopener noreferrer">
            <span>Instagramを見る</span>
            <svg class="btn__icon" width="14" height="14" aria-hidden="true"><use href="#i-chevron-right"/></svg>
          </a>
        </div>

        <!-- Recruit -->
        <div class="info__col info__recruit">
          <picture>
            <source type="image/webp" srcset="assets/images/recruit.webp">
            <img class="recruit__photo"
                 src="assets/images/recruit.jpg"
                 alt="スタッフ"
                 width="1122" height="1402"
                 loading="lazy"
                 decoding="async">
          </picture>
          <div class="recruit__veil" aria-hidden="true"></div>
          <div class="recruit__body">
            <span class="eyebrow">RECRUIT</span>
            <h3 class="recruit__copy">
              美容の仕事で、<br>
              誰かの人生を輝かせる。
            </h3>
            <p class="recruit__lead">
              ヨコタコーポレーションでは、<br>
              ヘア・まつ毛・ネイル・エステの<br>
              仲間を募集しています。
            </p>
            <a class="btn btn--ghost-line btn--sm" href="https://www.ybc-yokota.com/recruit/renewal/">
              <span>採用情報を見る</span>
              <svg class="btn__icon" width="14" height="14" aria-hidden="true"><use href="#i-chevron-right"/></svg>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ About band ============ -->
    <section class="about">
      <picture>
        <source type="image/webp" srcset="assets/images/about-banner.webp">
        <img class="about__bg"
             src="assets/images/about-banner.jpg"
             alt=""
             width="2172" height="724"
             loading="lazy"
             decoding="async">
      </picture>
      <div class="about__veil" aria-hidden="true"></div>
      <div class="l-container about__inner">
        <div class="about__text">
          <span class="eyebrow">YOKOTA CORPORATION GROUP</span>
          <h2 class="about__title">わたしたちについて</h2>
          <p class="about__lead">美容を通じて、地域と人の未来をつくるトータルビューティーグループ</p>
        </div>
        <a class="btn btn--ghost-line btn--lg" href="/profile.php">
          <span>会社案内を見る</span>
          <svg class="btn__icon" width="16" height="16" aria-hidden="true"><use href="#i-chevron-right"/></svg>
        </a>
      </div>
    </section>

<?php require __DIR__ . '/_includes/footer.php'; ?>
