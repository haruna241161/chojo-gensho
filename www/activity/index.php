<?php
$dir = '../';
$title = 'ACTIVITY | 超常現象';
$current = 'activity';
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <?php include_once $dir . 'assets/php/layout/meta-head.php'; ?>
  <meta property="og:url" content="https://chojo-gensho.site/activity/" />
  <link rel="canonical" href="https://chojo-gensho.site/activity/" />
</head>

<body>
  <div class="container">

    <?php include_once $dir . 'assets/php/layout/header.php'; ?>
    <?php include_once $dir . 'assets/php/layout/menu.php'; ?>

    <main>

      <?php
      $head_en = 'activity';
      $head_jp = '活動記録';
      include_once $dir . 'assets/php/components/head-page.php';
      ?>

      <?php
      $anchors = [
        'play'   => ['en' => 'play',   'jp' => 'ライブ・演奏'],
        'studio' => ['en' => 'studio', 'jp' => 'スタジオ練習'],
        'daily'  => ['en' => 'daily',  'jp' => 'その他・日常'],
      ];
      include $dir . 'assets/php/components/anchor-nav.php';
      ?>

      <?php
      // 記事データ（新しい順）
      // date: 開催日 / end: 最終日（2日以上のときだけ） / thumb: 画像 / href: リンク ※date・title以外は省略OK
      $activities = [
        'play' => [
          [
            'href' => '#', // リンク
            'date' => '2026-10-03',
            'end' => '2026-10-04',
            'title' => '現役千葉デ生として最後の学園祭ステージ',
            'thumb' => 'thumb_play_01.webp'
          ],
          [
            'date' => '2025-12-26',
            'title' => '憂、燦々 cover',
            'thumb' => 'thumb_play_01.webp'
          ],
          [
            'date' => '2025-09-27',
            'end' => '2025-09-28',
            'title' => '超常現象初ステージ出演',
            'thumb' => 'thumb_play_01.webp'
          ]
        ],
        'studio' => [
          [
            'href' => '#', // リンク
            'date' => '2026-10-22',
            'title' => 'スタジオ練',
            'thumb' => 'thumb_studio_01.webp'
          ],
          [
            'date' => '2026-09-30',
            'title' => 'スタジオ練',
            'thumb' => 'thumb_studio_01.webp'
          ],
          [
            'date' => '2026-08-06',
            'title' => 'スタジオ練',
            'thumb' => 'thumb_studio_01.webp'
          ]
        ],
        'daily' => [
          [
            'date' => '2026-11-13',
            'title' => '遅ればせながら学園祭の打ち上げ',
            'thumb' => 'thumb_daily_01.webp'
          ],
          [
            'date' => '2026-10-02',
            'title' => 'ステージリハしました',
            'thumb' => 'thumb_daily_01.webp'
          ],
          [
            'date' => '2026-09-30',
            'title' => '学祭準備期間のご様子',
            'thumb' => 'thumb_daily_01.webp'
          ],
          [
            'date' => '2026-09-30',
            'title' => '学祭準備期間のご様子',
            'thumb' => 'thumb_daily_01.webp'
          ],
        ],
      ];

      foreach ($anchors as $id => $item) {
        $jp = $item['jp'];
        $cards = $activities[$id];
        $limit = $id === 'play' ? 4 : 3;  // 最初に表示する件数
        include $dir . 'assets/php/components/section-activity.php';
      }
      ?>

    </main>

    <?php include_once $dir . 'assets/php/layout/footer.php'; ?>

  </div>
</body>
</html>