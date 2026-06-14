<?php
define('YBC', true);
require __DIR__ . '/_data/news.php';

// id 指定があれば該当記事を引く（関数を使わず foreach + if で検索）。
$req_id  = isset($_GET['id']) ? $_GET['id'] : '';
$article = null;
foreach ($news as $n):
  if (isset($n['slug']) && $n['slug'] === $req_id):
    $article = $n;
  endif;
endforeach;

// 未知の id は一覧へ戻す（head.php を読み込む前にリダイレクト）。
if ($req_id !== '' && $article === null):
  header('Location: /news.php', true, 302);
  exit;
endif;

if ($article !== null):
  // ---- 詳細ページ ----
  $page = [
    'title'       => $article['title'] . '｜お知らせ｜YOKOTA CORPORATION GROUP',
    'description' => isset($article['lead']) ? $article['lead'] : $article['title'],
    'path'        => '/news.php?id=' . $article['slug'],
    'nav'         => 'news',
    'body_class'  => 'page-article',
  ];
else:
  // ---- 一覧ページ ----
  $page = [
    'title'       => 'お知らせ｜YOKOTA CORPORATION GROUP（美容室・サロングループ）',
    'description' => '株式会社ヨコタコーポレーションからのお知らせ・受賞・イベント情報の一覧です。',
    'path'        => '/news.php',
    'nav'         => 'news',
    'body_class'  => 'page-news',
  ];
endif;
require __DIR__ . '/_includes/head.php';
require __DIR__ . '/_includes/header.php';
?>
<?php if ($article !== null): ?>
    <!-- ============ Page hero (article) ============ -->
    <section class="page-hero">
      <div class="l-container">
        <span class="eyebrow">NEWS</span>
        <h1 class="page-hero__title"><?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="page-hero__lead">
          <time datetime="<?= htmlspecialchars($article['datetime'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($article['date'], ENT_QUOTES, 'UTF-8') ?></time>
          　<?= htmlspecialchars($article['tag'], ENT_QUOTES, 'UTF-8') ?>
        </p>
      </div>
    </section>

    <!-- ============ Article body ============ -->
    <section class="profile-section">
      <div class="l-container">
        <div class="article-body">
<?php foreach ($article['body'] as $block): ?>
<?php if ($block['type'] === 'p'): ?>
          <p><?= htmlspecialchars($block['text'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php endforeach; ?>
        </div>

        <div class="article-foot">
          <a class="btn btn--ghost-line btn--sm" href="/news.php">
            <span>お知らせ一覧へ戻る</span>
            <svg class="btn__icon" width="14" height="14" aria-hidden="true"><use href="#i-chevron-right"/></svg>
          </a>
<?php if (isset($article['old_url'])): ?>
          <p class="article-foot__legacy">
            当時の写真・詳細は、この記事の旧ページ（ブログアーカイブ）でご覧いただけます。<br>
            <a href="<?= htmlspecialchars($article['old_url'], ENT_QUOTES, 'UTF-8') ?>" rel="noopener">ブログアーカイブでこの記事を見る</a>
          </p>
<?php endif; ?>
        </div>
      </div>
    </section>
<?php else: ?>
    <!-- ============ Page hero (list) ============ -->
    <section class="page-hero">
      <div class="l-container">
        <span class="eyebrow">NEWS</span>
        <h1 class="page-hero__title">お知らせ</h1>
        <p class="page-hero__lead">
          ヨコタコーポレーショングループからのお知らせ・受賞・イベント情報の一覧です。
        </p>
      </div>
    </section>

    <!-- ============ News list ============ -->
    <section class="profile-section">
      <div class="l-container">
        <ul class="news-list">
<?php foreach ($news as $n): ?>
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

        <p class="article-foot__legacy news-archive-note">
          さらに過去の記事は、ブログアーカイブでご覧いただけます。<br>
          <a href="https://www.ybc-yokota.com/blog/topics/" rel="noopener">ブログアーカイブ（過去の記事）を見る</a>
        </p>
      </div>
    </section>
<?php endif; ?>
<?php require __DIR__ . '/_includes/footer.php'; ?>
