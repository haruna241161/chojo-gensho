<?php
$dir = '../';
$title = 'DISCOGRAPHY | 超常現象';
$current = 'discography';
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <?php include_once $dir . 'assets/php/layout/meta-head.php'; ?>
  <meta property="og:url" content="https://chojo-gensho.site/discography/" />
  <link rel="canonical" href="https://chojo-gensho.site/discography/" />
</head>

<body>
  <div class="container">

    <?php include_once $dir . 'assets/php/layout/header.php'; ?>
    <?php include_once $dir . 'assets/php/layout/menu.php'; ?>

    <main>

      <?php
      $head_en = "disco\u{200B}graphy"; //（ダブルクォート必須）入りきらない時だけ disco / graphy で改行
      $head_jp = '楽曲一覧';
      include_once $dir . 'assets/php/components/head-page.php';
      ?>

      <section class="disco">
        <div class="section-inner">
          <div class="section-content">

            <ul class="disco_list">
              <?php
              $cards = [
                [ 'thumb' => 'dummy.jpg', 'title' => 'dummy', 'date' => '2026-12-24', 'category' => 'シングル' ],
                [ 'thumb' => 'dummy.jpg', 'title' => 'dummy', 'date' => '2026-12-24', 'category' => 'シングル' ],
              ];

              foreach ($cards as $card) {
                include $dir . 'assets/php/components/card-discography.php';
              }
              ?>
            </ul>

          </div>
        </div>
      </section>

    </main>

    <?php include_once $dir . 'assets/php/layout/footer.php'; ?>

  </div>
</body>
</html>