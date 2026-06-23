<?php defined('YBC') or exit;
// お知らせ（NEWS）データ。配列の先頭が最新。新しいお知らせは配列の先頭に追加する。
// トップページ（index.php）は先頭4件を表示。一覧・詳細ページ（news.php）は全件＋slug別の詳細を表示する。
// 各記事は自前の詳細ページ /news.php?id={slug} を持つ（link が内部URL）。
//   slug     : 詳細URLの id（半角英数とハイフン）。重複・変更不可。
//   date     : 一覧表示用の日付（YYYY.MM.DD）。
//   datetime : sitemap lastmod 用（ISO 8601）。
//   tag      : 【お知らせ】【受賞】【イベント】のいずれか。
//   title    : 見出し。
//   lead     : 詳細ページの description / og 用の要約（1〜2文）。
//   link     : 一覧・トップの見出しリンク先（全件 自前詳細）。
//   old_url  : 旧MTブログ記事の絶対URL（出典・当時の写真の参照元として保持）。
//             ※施主決定により旧ブログへの誘導リンクは出力しない（news.php は old_url を描画しない）。
//             将来の画像移植フェーズで当時写真の取得元として参照するためにデータとしてのみ温存する。
//   body     : 本文ブロックの配列。各ブロックは ['type' => 'p', 'text' => '…']（現在は段落のみ）。
// ※ 旧記事の写真（受賞者・スタッフ写真／ポスター／Hot Pepper Beauty 引用の口コミ画面など）は
//    肖像権・著作権の確認中のため本文に転載していない（確認後に body へ ['type'=>'img',…] で追加予定）。
$news = [
  [
    'slug'     => 'post-6',
    'date'     => '2020.07.09',
    'datetime' => '2020-07-09',
    'tag'      => '【お知らせ】',
    'title'    => 'コロナウイルス対策に関する「安心」の口コミを多数頂いております',
    'lead'     => 'ヨコタコーポレーショングループ（髪風船グループ）の新型コロナウイルス対策に対し、お客様から多数の「安心」のお声をいただいています。',
    'link'     => '/news.php?id=post-6',
    'old_url'  => 'https://www.ybc-yokota.com/blog/topics/2020/07/post-6.html',
    'body'     => [
      ['type' => 'p', 'text' => 'ヨコタコーポレーショングループ（髪風船グループ）で実施している新型コロナウイルス対策につきまして、「安心できた」というお声を多数いただいております。お客様からお寄せいただいた「安心・安全」の口コミの一部を、各サロンよりご紹介しておりました。'],
      ['type' => 'p', 'text' => '引き続き、ウイルス予防対策を実施して営業してまいります。マスクを着用しての施術や店頭への消毒液の設置など、感染拡大防止に努めております。皆さまのご理解を賜りますよう、何卒よろしくお願い申し上げます。'],
    ],
  ],
  [
    'slug'     => 'styling-collection',
    'date'     => '2017.09.25',
    'datetime' => '2017-09-25',
    'tag'      => '【受賞】',
    'title'    => 'STYLING COLLECTION（全日本理美容選手権大会）で総合入賞など多数受賞',
    'lead'     => 'STYLING COLLECTION（全日本理美容選手権大会）に出場し、総合入賞をはじめ多数の賞をいただきました。',
    'link'     => '/news.php?id=styling-collection',
    'old_url'  => 'https://www.ybc-yokota.com/blog/topics/2017/09/styling-collection.html',
    'body'     => [
      ['type' => 'p', 'text' => 'STYLING COLLECTION（全日本理美容選手権大会）は、全国1万人の理美容師が参加する日本最大級のヘアコンテスト＆ショーイベントです。全国各地で開催される予選大会を勝ち抜いた理美容師たちが、技術とプライドを懸けて競い合い、日本一を目指します。'],
      ['type' => 'p', 'text' => 'ヨコタコーポレーショングループは本大会に出場し、総合入賞をはじめ、レディースカット・メンズカット・ウィッグカット・ワインディングジュニア・フォトサロンスタイル・デッサンなど各部門で多数の賞をいただきました。'],
    ],
  ],
  [
    'slug'     => 'ultra-teens-fes',
    'date'     => '2016.01.13',
    'datetime' => '2016-01-13',
    'tag'      => '【イベント】',
    'title'    => 'ULTRA TEENS FES「超十代」に参加します',
    'lead'     => '日本最大級の10代向けイベント「ULTRA TEENS FES（超十代）」に参加します。',
    'link'     => '/news.php?id=ultra-teens-fes',
    'old_url'  => 'https://www.ybc-yokota.com/blog/topics/2016/01/ultra-teens-fes.html',
    'body'     => [
      ['type' => 'p', 'text' => 'ヨコタコーポレーショングループは、10代に向けた一大イベント「ULTRA TEENS FES（超十代）」に参加いたします。'],
    ],
  ],
  [
    'slug'     => 'salon-de-cinderella',
    'date'     => '2016.01.12',
    'datetime' => '2016-01-12',
    'tag'      => '【イベント】',
    'title'    => '超十代 サロンDeシンデレラの詳細はこちら',
    'lead'     => '「超十代 サロンDeシンデレラ」企画の詳細をご案内します。',
    'link'     => '/news.php?id=salon-de-cinderella',
    'old_url'  => 'https://www.ybc-yokota.com/blog/topics/2016/01/salon-de-cinderella.html',
    'body'     => [
      ['type' => 'p', 'text' => '「超十代 サロンDeシンデレラ」企画の詳細をご案内いたします。'],
    ],
  ],
  [
    'slug'     => 'spcjapan',
    'date'     => '2015.12.03',
    'datetime' => '2015-12-03',
    'tag'      => '【受賞】',
    'title'    => 'SPC JAPAN ワインディングジュニア部門 全国準優勝 クオール所属 山田彩佑',
    'lead'     => 'SPC JAPAN ワインディングジュニア部門にて、Quol（クオール）所属の山田彩佑が全国準優勝を受賞しました。',
    'link'     => '/news.php?id=spcjapan',
    'old_url'  => 'https://www.ybc-yokota.com/blog/topics/2015/12/spcjapan.html',
    'body'     => [
      ['type' => 'p', 'text' => 'SPC JAPAN ワインディングジュニア部門において、Quol（クオール）所属の山田彩佑が全国準優勝を受賞いたしました。'],
    ],
  ],
  [
    'slug'     => 'spcjapan-1',
    'date'     => '2015.12.03',
    'datetime' => '2015-12-03',
    'tag'      => '【受賞】',
    'title'    => 'SPC JAPAN カラーデザインレディース部門 優秀賞 ミングル所属 飯塚由海',
    'lead'     => 'SPC JAPAN カラーデザインレディース部門にて、MINGLE（ミングル）所属の飯塚由海が優秀賞を受賞しました。',
    'link'     => '/news.php?id=spcjapan-1',
    'old_url'  => 'https://www.ybc-yokota.com/blog/topics/2015/12/spcjapan-1.html',
    'body'     => [
      ['type' => 'p', 'text' => 'SPC JAPAN カラーデザインレディース部門において、MINGLE（ミングル）所属の飯塚由海が優秀賞を受賞いたしました。'],
    ],
  ],
  [
    'slug'     => 'pkcz',
    'date'     => '2015.11.08',
    'datetime' => '2015-11-08',
    'tag'      => '【イベント】',
    'title'    => 'PKCZ ハロウィーンポスター',
    'lead'     => 'ハロウィーンの企画として「PKCZ ハロウィーンポスター」を店舗に掲示しました。',
    'link'     => '/news.php?id=pkcz',
    'old_url'  => 'https://www.ybc-yokota.com/blog/topics/2015/11/pkcz.html',
    'body'     => [
      ['type' => 'p', 'text' => 'ハロウィーンの企画として、PKCZ ハロウィーンポスターを店舗に掲示いたしました。'],
    ],
  ],
  [
    'slug'     => 'seijinshiki-2016',
    'date'     => '2015.11.08',
    'datetime' => '2015-11-08',
    'tag'      => '【お知らせ】',
    'title'    => '2016年 成人式ポスター',
    'lead'     => '2016年の成人式に向けたポスターを店舗に掲示しました。',
    'link'     => '/news.php?id=seijinshiki-2016',
    'old_url'  => 'https://www.ybc-yokota.com/blog/topics/2015/11/2016.html',
    'body'     => [
      ['type' => 'p', 'text' => '2016年の成人式に向けたポスターを店舗に掲示いたしました。'],
    ],
  ],
  [
    'slug'     => 'spc-2015',
    'date'     => '2015.11.08',
    'datetime' => '2015-11-08',
    'tag'      => '【お知らせ】',
    'title'    => '2015 SPC全国大会 出場者ポスター',
    'lead'     => '2015 SPC全国大会に出場するスタッフを紹介するポスターを掲示しました。',
    'link'     => '/news.php?id=spc-2015',
    'old_url'  => 'https://www.ybc-yokota.com/blog/topics/2015/11/2015-spc.html',
    'body'     => [
      ['type' => 'p', 'text' => '2015 SPC全国大会に出場するスタッフを紹介するポスターを店舗に掲示いたしました。'],
    ],
  ],
  [
    'slug'     => 'jusho-2014',
    'date'     => '2014.12.24',
    'datetime' => '2014-12-24',
    'tag'      => '【受賞】',
    'title'    => '2014全国大会で当店スタッフが入賞いたしました',
    'lead'     => '2014年の全国大会で当店スタッフが入賞しました。',
    'link'     => '/news.php?id=jusho-2014',
    'old_url'  => 'https://www.ybc-yokota.com/blog/topics/2014/12/2014.html',
    'body'     => [
      ['type' => 'p', 'text' => '2014年の全国大会において、当店スタッフが入賞いたしました。'],
    ],
  ],
];
