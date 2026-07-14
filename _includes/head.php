<?php
defined('YBC') or exit;
// 絶対URL（canonical / OGP）の組み立てはここに集約する。デプロイ先が変わる場合はここを調整。
define('BASE_URL', 'https://www.ybc-yokota.com');
$og_image = BASE_URL . (isset($page['og_image']) ? $page['og_image'] : '/assets/images/hero.jpg');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($page['description'], ENT_QUOTES, 'UTF-8') ?>">
  <meta name="theme-color" content="#faf6f0">
  <!-- canonical / og:url はトップページ置き換え前提の想定URL。デプロイ先が変わる場合は要調整 -->
  <link rel="canonical" href="<?= htmlspecialchars(BASE_URL . $page['path'], ENT_QUOTES, 'UTF-8') ?>">
  <link rel="icon" type="image/png" href="assets/images/logo.png">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:description" content="<?= htmlspecialchars($page['description'], ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:url" content="<?= htmlspecialchars(BASE_URL . $page['path'], ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:image" content="<?= htmlspecialchars($og_image, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:locale" content="ja_JP">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Noto+Sans+JP:wght@300;400;500;700&family=Noto+Serif+JP:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "株式会社ヨコタコーポレーション",
    "alternateName": "YOKOTA CORPORATION GROUP",
    "url": "https://www.ybc-yokota.com/",
    "logo": "https://www.ybc-yokota.com/assets/images/logo.png",
    "telephone": "+81-45-845-3777",
    "foundingDate": "1957",
    "address": {
      "@type": "PostalAddress",
      "addressRegion": "神奈川県",
      "addressLocality": "横浜市・横須賀市",
      "addressCountry": "JP"
    },
    "sameAs": [
      "https://www.instagram.com/yokota_corporation/",
      "https://twitter.com/YokotaGroup",
      "https://www.facebook.com/yokota.group"
    ],
    "description": "神奈川（横浜・横須賀エリア）を中心にヘア・まつ毛・ネイル・エステの複数ブランドサロンを展開するトータルビューティーグループ。"
  }
  </script>
</head>
<body id="top"<?php if (!empty($page['body_class'])) echo ' class="' . htmlspecialchars($page['body_class'], ENT_QUOTES, 'UTF-8') . '"'; ?>>
