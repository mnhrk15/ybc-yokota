<?php
define('YBC', true);
require __DIR__ . '/_data/news.php';

// id 指定があれば該当記事を引く（関数を使わず foreach + if で検索）。
// id は文字列のみ受け付ける（?id[]=… の配列入力は '' 扱いで一覧へ）。
$req_id  = (isset($_GET['id']) && is_string($_GET['id'])) ? $_GET['id'] : '';
$article = null;
if ($req_id !== ''):
  foreach ($news as $n):
    if (isset($n['slug']) && $n['slug'] === $req_id):
      $article = $n;
      break; // 最初の一致を採用（重複slug混入時の last-wins を防ぐ）
    endif;
  endforeach;
endif;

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
<?php foreach ((isset($article['body']) ? $article['body'] : []) as $block): ?>
<?php $block_type = isset($block['type']) ? $block['type'] : ''; ?>
<?php if ($block_type === 'p' && isset($block['lines']) && is_array($block['lines'])): ?>
<?php // 複数行段落（受賞者名簿など）。各行を個別にエスケープして <br> で連結する。 ?>
          <p><?php
            $esc_lines = [];
            foreach ($block['lines'] as $body_line) {
              $esc_lines[] = htmlspecialchars($body_line, ENT_QUOTES, 'UTF-8');
            }
            echo implode('<br>', $esc_lines);
          ?></p>
<?php elseif ($block_type === 'p'): ?>
          <p><?= htmlspecialchars(isset($block['text']) ? $block['text'] : '', ENT_QUOTES, 'UTF-8') ?></p>
<?php elseif ($block_type === 'h'): ?>
          <h2 class="article-body__heading"><?= htmlspecialchars(isset($block['text']) ? $block['text'] : '', ENT_QUOTES, 'UTF-8') ?></h2>
<?php elseif ($block_type === 'img' && isset($block['src'], $block['w'], $block['h'])): ?>
          <figure class="article-body__figure">
            <img src="<?= htmlspecialchars($block['src'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars(isset($block['alt']) ? $block['alt'] : '', ENT_QUOTES, 'UTF-8') ?>" width="<?= (int)$block['w'] ?>" height="<?= (int)$block['h'] ?>" loading="lazy" decoding="async">
          </figure>
<?php endif; ?>
<?php endforeach; ?>
        </div>

        <div class="article-foot">
          <a class="btn btn--ghost-line btn--sm" href="/news.php">
            <span>お知らせ一覧へ戻る</span>
            <svg class="btn__icon" width="14" height="14" aria-hidden="true"><use href="#i-chevron-right"/></svg>
          </a>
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
      </div>
    </section>
<?php endif; ?>
<?php require __DIR__ . '/_includes/footer.php'; ?>
