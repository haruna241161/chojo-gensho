<?php
$dir = '../';
$title = 'CONTACT | 超常現象';
$current = 'contact';
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <?php include_once $dir . 'assets/php/layout/meta-head.php'; ?>
  <meta property="og:url" content="https://chojo-gensho.site/contact/" />
  <link rel="canonical" href="https://chojo-gensho.site/contact/" />
</head>

<body>
  <div class="container">

    <?php include_once $dir . 'assets/php/layout/header.php'; ?>
    <?php include_once $dir . 'assets/php/layout/menu.php'; ?>

    <main>

      <?php
      $head_en = 'contact';
      $head_jp = 'お問い合わせ';
      include_once $dir . 'assets/php/components/head-page.php';
      ?>

      <section class="contact">
        <div class="section-inner">
          <div class="section-content">

            <ul class="contact_status">
              <li class="is-current" aria-current="step"><p>input</p><span>入力</span></li>
              <li><p>confirm</p><span>確認</span></li>
              <li><p>done</p><span>送信・完了</span></li>
            </ul>

            <div class="contact_body">

              <div class="contact_tabs">
                <button type="button" class="contact_tabs_btn is-active" data-tabs="band" aria-pressed="true">
                  <span class="contact_tabs_en">band</span>
                  <span class="contact_tabs_jp">出演依頼・取材など</span>
                  <?php include $dir . 'assets/php/components/deco-bracket.php' ?>

                </button>

                <button type="button" class="contact_tabs_btn" data-tabs="circle" aria-pressed="false">
                  <span class="contact_tabs_en">circle</span>
                  <span class="contact_tabs_jp">見学・入部のご相談</span>
                  <?php include $dir . 'assets/php/components/deco-bracket.php' ?>
                </button>
              </div>

              <?php
              foreach (['band', 'circle'] as $type) {
                include $dir . 'assets/php/components/form-contact.php';
              }
              ?>

            </div>

          </div>
        </div>
      </section>

    </main>

    <?php include_once $dir . 'assets/php/layout/footer.php'; ?>

  </div>
</body>
</html>