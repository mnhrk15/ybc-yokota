<?php
define('YBC', true);
require __DIR__ . '/_data/shops.php';
$page = [
  'title'       => '会社案内｜美容室・トータルビューティー企業 ヨコタコーポレーション',
  'description' => '株式会社ヨコタコーポレーションの会社案内。会社概要・経営理念・代表挨拶・事業部のご紹介・本社アクセス（京急線・市営地下鉄 上大岡駅 徒歩3分）をご覧いただけます。',
  'path'        => '/profile.php',
  'nav'         => 'profile',
  'body_class'  => 'page-profile',
];
require __DIR__ . '/_includes/head.php';
require __DIR__ . '/_includes/header.php';

// 店舗数と運営ブランド一覧は _data/shops.php から自動算出（表記揺れ防止）
$total = 0;
$brands = [];
foreach ($shops as $s) {
  if (empty($s['visible'])) {
    continue;
  }
  $total++;
  if (!in_array($s['brand'], $brands, true)) {
    $brands[] = $s['brand'];
  }
}

// 本社アクセスの道順12ステップ（写真の番号バッジは画像内に埋込済み）
// ※「大樹生命上大岡ビル」は旧サイトでは「三井生命ビル」表記（2019年の社名変更前）。
//   1FのJTB入居が現在も正しいかは施主確認事項。
$access_steps = [
  ['img' => 'assets/images/profile/access/step-01.jpg', 'text' => '「三井住友銀行」に向かって歩き、公衆電話前まで出たら、右に曲がり直進して下さい。'],
  ['img' => 'assets/images/profile/access/step-02.jpg', 'text' => 'すぐに右手に交番があり、正面の信号を渡って下さい。'],
  ['img' => 'assets/images/profile/access/step-03.jpg', 'text' => '吉田不動産の手前の信号です。'],
  ['img' => 'assets/images/profile/access/step-04.jpg', 'text' => '上大岡仁正クリニックを右手に過ぎます。'],
  ['img' => 'assets/images/profile/access/step-05.jpg', 'text' => 'Ｙ字路の、左の道を進んで下さい。'],
  ['img' => 'assets/images/profile/access/step-06.jpg', 'text' => '右手に「ＴＡＮＡＫＡ」があります。'],
  ['img' => 'assets/images/profile/access/step-07.jpg', 'text' => 'その先に「吉野家」があるので、そのまま真っ直ぐ通過して下さい。'],
  ['img' => 'assets/images/profile/access/step-08.jpg', 'text' => '「住まいの情報モール」まで進まれましたら、横断歩道を左へ渡ります。'],
  ['img' => 'assets/images/profile/access/step-09.jpg', 'text' => 'こちらの横断歩道になります。'],
  ['img' => 'assets/images/profile/access/step-10.jpg', 'text' => '正面に見える、大樹生命上大岡ビルの５階になります。'],
  ['img' => 'assets/images/profile/access/step-11.jpg', 'text' => 'JTBが1Fに入っているビルです。'],
  ['img' => 'assets/images/profile/access/step-12.jpg', 'text' => 'エントランスを通って左手のエレベーターを使い、5階まで上がって頂くとヨコタコーポレーションがあります。'],
];

$map_address = '神奈川県横浜市港南区上大岡西1-13-8 大樹生命上大岡ビル';
$map_embed   = 'https://www.google.com/maps?q=' . rawurlencode($map_address) . '&output=embed';
$map_link    = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('株式会社ヨコタコーポレーション ' . $map_address);
?>

    <!-- ============ Page hero ============ -->
    <section class="page-hero">
      <div class="l-container">
        <span class="eyebrow">COMPANY PROFILE</span>
        <h1 class="page-hero__title">会社案内</h1>
        <p class="page-hero__lead">
          昭和32年の創業以来、美容を通じて地域の皆さまに寄り添ってきた<br>
          ヨコタコーポレーションの会社概要・理念・アクセスをご案内します。
        </p>
      </div>
    </section>

    <!-- ============ In-page nav ============ -->
    <nav class="page-subnav" aria-label="ページ内ナビゲーション">
      <div class="l-container">
        <ul class="page-subnav__list">
          <li><a href="#overview">会社概要</a></li>
          <li><a href="#philosophy">経営理念</a></li>
          <li><a href="#greeting">代表挨拶</a></li>
          <li><a href="#operation">事業部のご紹介</a></li>
          <li><a href="#access">アクセス</a></li>
        </ul>
      </div>
    </nav>

    <!-- ============ Overview ============ -->
    <section class="profile-section" id="overview">
      <div class="l-container">
        <header class="profile-section__head">
          <span class="eyebrow">OVERVIEW</span>
          <h2 class="profile-section__title">会社概要</h2>
        </header>
        <dl class="profile-table">
          <div class="profile-table__row">
            <dt>社名</dt>
            <dd>株式会社ヨコタコーポレーション</dd>
          </div>
          <div class="profile-table__row">
            <dt>代表取締役社長</dt>
            <dd>横田 徹</dd>
          </div>
          <div class="profile-table__row">
            <dt>所在地</dt>
            <dd>神奈川県横浜市港南区上大岡西1-13-8 大樹生命上大岡ビル5F<br>TEL: <a href="tel:045-845-3777">045-845-3777</a></dd>
          </div>
          <div class="profile-table__row">
            <dt>事業内容</dt>
            <dd>美容室経営（神奈川エリア<?= (int)$total ?>店舗）</dd>
          </div>
          <div class="profile-table__row">
            <dt>設立</dt>
            <dd>昭和32年</dd>
          </div>
          <div class="profile-table__row">
            <dt>資本金</dt>
            <dd>1,000万円</dd>
          </div>
          <div class="profile-table__row">
            <dt>従業員数</dt>
            <dd>110名</dd>
          </div>
          <!-- 関連会社 株式会社ヨコタクリエイティブ: 現行 profile.html では非表示(コメントアウト)。
               現在も関連会社として掲載してよいか施主確認が取れるまで本番同様に非表示。確認取れ次第このコメントを解除する。 -->
          <!--
          <div class="profile-table__row">
            <dt>関連会社</dt>
            <dd>株式会社ヨコタクリエイティブ</dd>
          </div>
          -->
        </dl>
      </div>
    </section>

    <!-- ============ Philosophy ============ -->
    <section class="profile-section profile-section--soft" id="philosophy">
      <div class="l-container">
        <header class="profile-section__head">
          <span class="eyebrow">PHILOSOPHY</span>
          <h2 class="profile-section__title">経営理念</h2>
        </header>
        <div class="philosophy-grid">
          <div class="philosophy-block">
            <h3 class="philosophy-block__title">経営理念</h3>
            <ol class="philosophy-list">
              <li>社員は広く深い心と、熱い魂を持ち、自己の人間形成と仲間作りを目指し、集うすべての人に慶びと感動を与える。</li>
              <li>美容文化事業に愛と誇りを持ち、文化的社会の実現と美容業界の発展に貢献する。</li>
              <li>全てのお客様をより美しく健康で楽しく、心身ともに豊かにしてさしあげる。</li>
              <li>適正かつ広平な利益を常に確保する。<?php /* 原文ママ（「公平」の可能性あり・施主確認事項） */ ?></li>
              <li>ヨコタグループは社員第一主義という考え方で全てのスタッフ（仲間）とその家族の夢と豊かな生活の実現を果たす。</li>
            </ol>
          </div>
          <div class="philosophy-block">
            <h3 class="philosophy-block__title">クレド</h3>
            <ol class="philosophy-list philosophy-list--credo">
              <li>
                <span class="philosophy-list__label">何より人を大切に</span>
                <span class="philosophy-list__desc">社員、お客様、仲間、地域の人を大切にすること。</span>
              </li>
              <li>
                <span class="philosophy-list__label">スピードが技術</span>
                <span class="philosophy-list__desc">正確な技術は当たり前。スピードが加わりプロの技術となる。</span>
              </li>
              <li>
                <span class="philosophy-list__label">全てがチームワーク</span>
                <span class="philosophy-list__desc">ひとりでは何も出来ない。共通のゴールを目指し互いの努力や力量を補うこと。</span>
              </li>
              <li>
                <span class="philosophy-list__label">いつもスマイル</span>
                <span class="philosophy-list__desc">人を喜ばせることがサービス業の使命。まわりの人に笑顔で挨拶し、ハイテンションでいること。</span>
              </li>
              <li>
                <span class="philosophy-list__label">ベストを尽くせ</span>
                <span class="philosophy-list__desc">自分の今できる最大限の力を出し惜しみせず発揮せよ。</span>
              </li>
              <li>
                <span class="philosophy-list__label">仲間を育てよ</span>
                <span class="philosophy-list__desc">プロとは人を育てることができる人。</span>
              </li>
              <li>
                <span class="philosophy-list__label">NO.1になれ</span>
                <span class="philosophy-list__desc">チャレンジ精神が自分の未来をつくる。今できうる、どんなことでも一番を目指せ。</span>
              </li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ Greeting ============ -->
    <section class="profile-section" id="greeting">
      <div class="l-container">
        <header class="profile-section__head">
          <span class="eyebrow">GREETING</span>
          <h2 class="profile-section__title">代表挨拶</h2>
        </header>
        <div class="greeting__grid">
          <div class="greeting__text">
            <h3 class="greeting__subtitle">学生の皆さまへ</h3>
            <p>
              夢を見つけたい。夢の実現に向けて歩み出したい。仲間に恵まれて社会人としてのスタートを切りたい。ヨコタコーポレーションGroupに入社する学生は皆それぞれの思いを胸に抱えています。学生時代から明確な人生設計ができる人はほんのひと握りですし、社会人としての経験を積む上で目標や夢は変化するものです。我々はそんな皆さんの人生の応援ができるような企業を目指しています。ヨコタは一人ひとりが主人公になれる会社です。同じ思いを持った仲間とわくわくするような社会人としての一歩を踏み出してみませんか。
            </p>
            <h3 class="greeting__subtitle">ご家族の皆さまへ</h3>
            <p>
              昭和32年、小さな美容室1店舗からスタートした株式会社ヨコタコーポレーション。ここ数十年、業界は変化し続けその度に試行錯誤しながらサロン運営を行ってまいりましたが、創業当時から変わらぬ思いがひとつだけあります。それは企業にとって一番の財産は「人」であるということ。思いを共有できる仲間がいてこそ企業は成長し存続することができるのです。企業への入社はヒトが自立に向け歩み出す第一歩です。人間性を向上させ、ひとりひとりが社会に貢献できるようにご子息ご令嬢を育てていきたいと考えています。そして私どもが掲げる経営理念のもと、スタッフまたそのご家族、お客様から感謝を集める企業として発展する所存ですので、安心して弊社にお任せくださいませ。
            </p>
            <p class="greeting__close">
              ヨコタコーポレーションでは、挨拶をするときは笑顔で握手。<br>
              社員思いの社長をはじめ、スタッフ同士が家族のような会社です。
            </p>
            <p class="greeting__sign">代表取締役社長　横田 徹</p>
          </div>
          <figure class="greeting__portrait">
            <img src="assets/images/profile/president.jpg"
                 alt="代表取締役社長 横田 徹"
                 width="185" height="350"
                 loading="lazy" decoding="async">
          </figure>
        </div>
      </div>
    </section>

    <!-- ============ Operation ============ -->
    <section class="profile-section profile-section--soft" id="operation">
      <div class="l-container">
        <header class="profile-section__head">
          <span class="eyebrow">OPERATION</span>
          <h2 class="profile-section__title">事業部のご紹介</h2>
        </header>
        <p class="operation__lead">
          株式会社ヨコタコーポレーションの営業管理部として、横浜・横須賀エリアに展開している美容院の運営を行っております。<br>
          運営ブランド: <?= htmlspecialchars(implode('、', $brands), ENT_QUOTES, 'UTF-8') ?>
        </p>
        <h3 class="operation__subtitle">店舗運営のコンセプト</h3>
        <ul class="pillar-grid">
          <li class="pillar">
            <p class="pillar__no">01</p>
            <h4 class="pillar__title">高単価サロン</h4>
            <p class="pillar__desc">最高の技術と接客を追求</p>
          </li>
          <li class="pillar">
            <p class="pillar__no">02</p>
            <h4 class="pillar__title">人材育成</h4>
            <p class="pillar__desc">美容業界の発展</p>
          </li>
          <li class="pillar">
            <p class="pillar__no">03</p>
            <h4 class="pillar__title">ファミリーサロン</h4>
            <p class="pillar__desc">お客様とスタッフのための美容室ビジネス</p>
          </li>
        </ul>
        <p class="operation__close">お客様に愛される美容室作りを行っております。</p>
        <div class="staff-grid">
          <figure class="staff-card">
            <img src="assets/images/profile/staff-sato.jpg"
                 alt="部長 佐藤 直基"
                 width="290" height="440"
                 loading="lazy" decoding="async">
            <figcaption><span>部長</span>佐藤 直基</figcaption>
          </figure>
          <!-- 次長 西田 洋一: 現行 operation.html では非表示(コメントアウト)。在籍・現肩書の施主確認が取れるまで
               本番同様に非表示とする。確認取れ次第このコメントを解除する(退職・肩書変更ならブロックごと削除/修正)。 -->
          <!--
          <figure class="staff-card">
            <img src="assets/images/profile/staff-nishida.jpg"
                 alt="次長 西田 洋一"
                 width="290" height="440"
                 loading="lazy" decoding="async">
            <figcaption><span>次長</span>西田 洋一</figcaption>
          </figure>
          -->
        </div>
      </div>
    </section>

    <!-- ============ Access ============ -->
    <section class="profile-section" id="access">
      <div class="l-container">
        <header class="profile-section__head">
          <span class="eyebrow">ACCESS</span>
          <h2 class="profile-section__title">アクセス</h2>
        </header>
        <dl class="profile-table">
          <div class="profile-table__row">
            <dt>所在地</dt>
            <dd>神奈川県横浜市港南区上大岡西1-13-8 大樹生命上大岡ビル5F</dd>
          </div>
          <div class="profile-table__row">
            <dt>TEL / FAX</dt>
            <dd>TEL: <a href="tel:045-845-3777">045-845-3777</a>　FAX: 045-842-0740</dd>
          </div>
          <div class="profile-table__row">
            <dt>交通</dt>
            <dd>京急線・横浜市営地下鉄「上大岡駅」徒歩3分</dd>
          </div>
        </dl>
        <div class="access-map">
          <iframe src="<?= htmlspecialchars($map_embed, ENT_QUOTES, 'UTF-8') ?>"
                  title="株式会社ヨコタコーポレーション 所在地マップ"
                  loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"
                  allowfullscreen></iframe>
        </div>
        <p class="access-map__link">
          <a class="shop-card__map" href="<?= htmlspecialchars($map_link, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
            <svg width="14" height="14" aria-hidden="true"><use href="#i-map-pin"/></svg>
            <span>Googleマップで開く</span>
          </a>
        </p>
        <h3 class="access__subtitle">上大岡駅でのご案内</h3>
        <div class="access-route">
          <div class="access-route__block">
            <h4>京急線でお越しの方</h4>
            <p>
              ホームに下りたら、「出口 市営地下鉄のりかえ」の階段又はエスカレーターでくだってください。すると大きな改札口があるので、そちらの改札口を出て、左の大通りに出て下さい（「三井住友銀行」が目印です）。
            </p>
            <p class="access-route__note">※エスカレーター上りの「出口 京急百貨店ウィング上大岡３階入口」とお間違えないようにご注意下さい。</p>
          </div>
          <div class="access-route__block">
            <h4>市営地下鉄でお越しの方</h4>
            <p>
              あざみ野方面の端「出口 京急線方面のりかえ」の階段又はエスカレーターを昇って下さい。右側の改札機を出て、目の前にある京急線上大岡駅方面の「出口２」の長い階段又はエスカレーターを昇って下さい。昇り終えると京急上大岡駅改札前に出られ、後ろ手に「三井住友銀行」があるので、そちらの大通りに出て下さい。
            </p>
            <p class="access-route__note">※京急線上大岡駅方面で「出口３」の短い階段の方ですと京急百貨店に出てしまうのでご注意下さい。</p>
          </div>
        </div>
        <h3 class="access__subtitle">上大岡駅から当社までのルート</h3>
        <ol class="access-steps">
<?php foreach ($access_steps as $step): ?>
          <li class="access-steps__item">
            <figure>
              <img src="<?= htmlspecialchars($step['img'], ENT_QUOTES, 'UTF-8') ?>"
                   alt=""
                   width="220" height="160"
                   loading="lazy" decoding="async">
              <figcaption><?= htmlspecialchars($step['text'], ENT_QUOTES, 'UTF-8') ?></figcaption>
            </figure>
          </li>
<?php endforeach; ?>
        </ol>
      </div>
    </section>

<?php require __DIR__ . '/_includes/footer.php'; ?>
