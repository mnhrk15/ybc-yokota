<?php defined('YBC') or exit; ?>
  <a class="skip-link" href="#main">本文へ移動</a>

  <!-- ============ SVG sprite (Lucide-derived strokes) ============ -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <defs>
      <symbol id="i-arrow-right" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>
      </symbol>
      <symbol id="i-chevron-right" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="m9 6 6 6-6 6"/>
      </symbol>
      <symbol id="i-chevron-up" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="m18 15-6-6-6 6"/>
      </symbol>
      <symbol id="i-calendar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
      </symbol>
      <symbol id="i-instagram" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <rect x="2" y="2" width="20" height="20" rx="5"/>
        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
      </symbol>
      <symbol id="i-line" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 11.5c0-4.69-4.04-8.5-9-8.5S3 6.81 3 11.5c0 4.21 3.21 7.73 7.55 8.39.29.06.69.19.79.43.09.21.06.55.03.77l-.13.77c-.04.23-.18.9.79.49.96-.41 5.21-3.07 7.11-5.26h0c1.31-1.44 1.86-2.9 1.86-5.09z"/>
      </symbol>
      <symbol id="i-map-pin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/>
        <circle cx="12" cy="10" r="3"/>
      </symbol>
      <symbol id="i-search" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
      </symbol>
    </defs>
  </svg>

  <!-- ============ Header ============ -->
  <header class="site-header" id="siteHeader">
    <div class="site-header__inner">
      <a class="site-header__logo" href="<?= $page['nav'] === 'top' ? '#top' : '/' ?>" aria-label="YOKOTA CORPORATION GROUP">
        <picture>
          <source type="image/webp" srcset="assets/images/logo.webp">
          <img class="site-header__logo-img"
               src="assets/images/logo.png"
               alt=""
               width="204" height="70"
               decoding="async">
        </picture>
      </a>

      <nav class="global-nav" aria-label="グローバルナビゲーション">
        <ul class="global-nav__list">
          <li class="global-nav__item<?= $page['nav'] === 'top' ? ' global-nav__item--active' : '' ?>"><a href="<?= $page['nav'] === 'top' ? '#top' : '/' ?>">トップページ</a></li>
          <li class="global-nav__item<?= $page['nav'] === 'news' ? ' global-nav__item--active' : '' ?>"><a href="/news.php">お知らせ</a></li>
          <li class="global-nav__item<?= $page['nav'] === 'shoplist' ? ' global-nav__item--active' : '' ?>"><a href="/shoplist.php">店舗案内</a></li>
          <li class="global-nav__item<?= $page['nav'] === 'profile' ? ' global-nav__item--active' : '' ?>"><a href="/profile.php">会社案内</a></li>
          <li class="global-nav__item<?= $page['nav'] === 'history' ? ' global-nav__item--active' : '' ?>"><a href="/history.php">会社沿革</a></li>
          <li class="global-nav__item<?= $page['nav'] === 'recruit' ? ' global-nav__item--active' : '' ?>"><a href="https://www.ybc-yokota.com/recruit/renewal/">採用情報</a></li>
          <li class="global-nav__item<?= $page['nav'] === 'contact' ? ' global-nav__item--active' : '' ?>"><a href="https://www.ybc-yokota.com/recruit/contact/">お問い合わせ</a></li>
        </ul>
      </nav>

      <div class="site-header__cta">
        <a class="btn btn--primary" href="https://www.ybc-yokota.com/recruit/contact/">
          <span>ご応募はこちら</span>
          <svg class="btn__icon" width="16" height="16" aria-hidden="true"><use href="#i-chevron-right"/></svg>
        </a>
      </div>

      <button class="nav-toggle" id="navToggle" type="button" aria-expanded="false" aria-controls="mobileMenu" aria-label="メニューを開く">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <div class="mobile-menu" id="mobileMenu" hidden>
    <nav aria-label="モバイルナビゲーション">
      <ul class="mobile-menu__list">
        <li><a href="<?= $page['nav'] === 'top' ? '#top' : '/' ?>">トップページ</a></li>
        <li><a href="/news.php">お知らせ</a></li>
        <li><a href="/shoplist.php">店舗案内</a></li>
        <li><a href="/profile.php">会社案内</a></li>
        <li><a href="/history.php">会社沿革</a></li>
        <li><a href="https://www.ybc-yokota.com/recruit/renewal/">採用情報</a></li>
        <li><a href="https://www.ybc-yokota.com/recruit/contact/">お問い合わせ</a></li>
      </ul>
    </nav>
    <a class="btn btn--primary mobile-menu__cta" href="https://www.ybc-yokota.com/recruit/contact/">
      <span>ご応募はこちら</span>
      <svg class="btn__icon" width="16" height="16" aria-hidden="true"><use href="#i-chevron-right"/></svg>
    </a>
  </div>

  <main id="main">
