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
//   body     : 本文ブロックの配列。ブロックの種類:
//              ['type' => 'p',   'text' => '…']            … 段落
//              ['type' => 'p',   'lines' => ['…', '…']]     … 複数行段落（<br> 連結。受賞者名簿など）
//              ['type' => 'h',   'text' => '…']            … 小見出し
//              ['type' => 'img', 'src' => 'assets/news/{slug}/….jpg', 'alt' => '…', 'w' => 幅, 'h' => 高さ] … 図版
// ※ 旧記事の写真は施主確認（2026-07-14）で D-1〜D-4 すべて掲載可・受賞者実名も掲載可（D-5）と
//    回答済み。旧ブログ／本番スナップショットから assets/news/{slug}/ へ取得（長辺1200px以内に圧縮）。
//    例外: post-6 の口コミ画面（Hot Pepper Beauty 引用）は掲載可だが、参照元
//    kamifusen-hair.com/blog/ のブログ移転により原画像が消失しており取得不能のためテキストのみ。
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
      // 受賞者名・所属サロン名は旧記事（2017年当時）の原文ママ。
      ['type' => 'img', 'src' => 'assets/news/styling-collection/banner.jpg', 'alt' => 'STYLING COLLECTION 2017 ヨコタコーポレーショングループが出場し数々の賞をいただきました', 'w' => 710, 'h' => 320],
      ['type' => 'p', 'text' => 'STYLING COLLECTION（全日本理美容選手権大会）は、全国1万人の理美容師が参加する日本最大級のヘアコンテスト＆ショーイベントです。全国各地で開催される予選大会を勝ち抜いた理美容師たちが、技術とプライドを懸けて競い合い、日本一を目指します。'],
      ['type' => 'p', 'text' => 'ヨコタコーポレーショングループは本大会に出場し、総合入賞をはじめ多数の賞をいただきましたので、受賞者をご紹介いたします。'],
      ['type' => 'h', 'text' => '【総合入賞者】'],
      ['type' => 'p', 'lines' => [
        '優秀賞',
        '岩田 峻（Blue-Sky 二俣川ドンキホーテ店）',
      ]],
      ['type' => 'img', 'src' => 'assets/news/styling-collection/award-general.jpg', 'alt' => '大会会場での記念写真', 'w' => 900, 'h' => 1200],
      ['type' => 'h', 'text' => '【レディースカット入賞者】'],
      ['type' => 'p', 'lines' => [
        '優秀賞',
        '岩田 峻（Blue-Sky 二俣川ドンキホーテ店）',
        '片野 祐貴（le chocolat latte 【ショコラ・ラテ】）',
      ]],
      ['type' => 'h', 'text' => '【メンズカット入賞者】'],
      ['type' => 'p', 'lines' => [
        '優秀賞',
        '岩田 峻（Blue-Sky 二俣川ドンキホーテ店）',
      ]],
      ['type' => 'h', 'text' => '【ウィッグカット レディース入賞者】'],
      ['type' => 'p', 'lines' => [
        '準優勝',
        '野澤 一江（MINGLE 【ミングル】）',
        '第三位',
        '後藤 望（le chocolat latte 【ショコラ・ラテ】）',
        '第五位',
        '星原 絵理香（Blue-Sky 二俣川ドンキホーテ店）',
        '優秀賞',
        '水篠 諒（MINGLE 【ミングル】）',
        '山本 宗隆（FLAiR ～chocolat～ 【フレア】）',
        '宮城 利枝（MINGLE 【ミングル】）',
        '佐藤 絵里（Quol 【クオール】）',
        '丸山 紗季（le chocolat latte 【ショコラ・ラテ】）',
        '砂川 省壱（Quol 【クオール】）',
        '石田 梨花子（マーリィ AEON久里浜店）',
        '吉井 美波（ショコラ・アン 横須賀中央）',
        '長野 成美（マーリィ AEON久里浜店）',
        '比嘉 里佳（le chocolat latte 【ショコラ・ラテ】）',
      ]],
      ['type' => 'h', 'text' => '【ワインディング ジュニア入賞者】'],
      ['type' => 'p', 'lines' => [
        '第三位',
        '鬼島 愛',
        '第四位',
        '大高 愛莉（MINGLE 【ミングル】）',
        '優秀賞',
        '野田 友紀（le chocolat latte 【ショコラ・ラテ】）',
        '和田 雪（ショコラ・アン 横須賀中央）',
        '佐々木 裕次郎',
        '宍倉 有馬（マーリィ AEON久里浜店）',
        '川本 悠加（マーリィ AEON久里浜店）',
      ]],
      ['type' => 'h', 'text' => '【フォト サロンスタイル入賞者】'],
      ['type' => 'p', 'lines' => [
        '優秀賞',
        '岩田 峻（Blue-Sky 二俣川ドンキホーテ店）',
      ]],
      ['type' => 'h', 'text' => '【デッサン入賞者】'],
      ['type' => 'p', 'lines' => [
        '優秀賞',
        '重田 駿弥（ショコラ・アン 横須賀中央）',
      ]],
      ['type' => 'img', 'src' => 'assets/news/styling-collection/photo-01.jpg', 'alt' => '授賞式での受賞者集合写真', 'w' => 900, 'h' => 1200],
      ['type' => 'img', 'src' => 'assets/news/styling-collection/photo-02.jpg', 'alt' => '賞状を手にした受賞者の記念写真', 'w' => 900, 'h' => 1200],
      ['type' => 'img', 'src' => 'assets/news/styling-collection/photo-03.jpg', 'alt' => '3部門で優秀賞を受賞した記念写真', 'w' => 900, 'h' => 1200],
      ['type' => 'img', 'src' => 'assets/news/styling-collection/photo-04.jpg', 'alt' => 'ウィッグカット部門 入賞者の記念写真', 'w' => 900, 'h' => 1200],
      ['type' => 'img', 'src' => 'assets/news/styling-collection/photo-05.jpg', 'alt' => 'レディースカット部門 優秀賞受賞の記念写真', 'w' => 900, 'h' => 1200],
      ['type' => 'img', 'src' => 'assets/news/styling-collection/photo-06.jpg', 'alt' => 'ワインディング ジュニア部門 入賞者の記念写真', 'w' => 1200, 'h' => 900],
      ['type' => 'img', 'src' => 'assets/news/styling-collection/photo-07.jpg', 'alt' => 'ワインディング ジュニア部門 優秀賞受賞の記念写真', 'w' => 1200, 'h' => 900],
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
      ['type' => 'img', 'src' => 'assets/news/ultra-teens-fes/poster-01.jpg', 'alt' => 'ULTRA TEENS FES（超十代）2016@TOKYO 開催告知ポスター（2016年3月29日・幕張メッセ）', 'w' => 595, 'h' => 841],
      ['type' => 'img', 'src' => 'assets/news/ultra-teens-fes/poster-02.jpg', 'alt' => 'ULTRA TEENS FES（超十代）イベント委員会メンバーのビジュアル', 'w' => 700, 'h' => 897],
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
      ['type' => 'img', 'src' => 'assets/news/salon-de-cinderella/flyer.jpg', 'alt' => '「超十代 サロンDeシンデレラ」応募案内フライヤー（応募資格・応募方法・スケジュール）', 'w' => 595, 'h' => 841],
      ['type' => 'img', 'src' => 'assets/news/salon-de-cinderella/visual.jpg', 'alt' => 'サロンDeシンデレラ ステージの様子', 'w' => 897, 'h' => 700],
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
      ['type' => 'img', 'src' => 'assets/news/spcjapan/yamada.jpg', 'alt' => 'トロフィーと賞状を手にした全国準優勝の山田彩佑（クオール）', 'w' => 700, 'h' => 923],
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
      ['type' => 'img', 'src' => 'assets/news/spcjapan-1/iizuka.jpg', 'alt' => '優秀賞の賞状を手にした飯塚由海（MINGLE）', 'w' => 648, 'h' => 864],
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
      ['type' => 'p', 'text' => 'ハロウィーンの企画として、PKCZ ハロウィーンポスターを店舗に掲示いたしました。当サロンスタッフが「PKCZ ELECTRIC HALLOWEEN 2015 in 横浜アリーナ」に当日ヘアメイクで参加いたしました。'],
      ['type' => 'img', 'src' => 'assets/news/pkcz/poster.jpg', 'alt' => '「U・F・O MIXed by PKCZ ELECTRIC HALLOWEEN」（2015年10月31日・横浜アリーナ）ポスター。当サロンスタッフが当日ヘアメイクで参加', 'w' => 842, 'h' => 1191],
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
      ['type' => 'img', 'src' => 'assets/news/seijinshiki-2016/poster.jpg', 'alt' => '「二十歳の宴 成人式ご予約承ります」ポスター（着付け・ヘアセット・メイクの料金案内）', 'w' => 595, 'h' => 842],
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
      ['type' => 'img', 'src' => 'assets/news/spc-2015/poster.jpg', 'alt' => 'STYLING COLLECTION 全日本理美容選手権出場 in 横浜アリーナ 出場スタッフ紹介ポスター', 'w' => 842, 'h' => 1191],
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
      ['type' => 'img', 'src' => 'assets/news/jusho-2014/poster.jpg', 'alt' => '結果速報 2014 STYLING COLLECTION 全国大会 受賞結果ポスター（メンズカット部門・レディースカット部門・ワインディング部門）', 'w' => 389, 'h' => 550],
    ],
  ],
];
