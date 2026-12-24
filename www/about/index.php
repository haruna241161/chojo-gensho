<?php
$dir = '../';
$title = 'ABOUT | 超常現象';
$current = 'about';
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <?php include_once $dir . 'assets/php/layout/meta-head.php'; ?>
  <meta property="og:url" content="https://chojo-gensho.site/about/" />
  <link rel="canonical" href="https://chojo-gensho.site/about/" />
  <!-- swiper -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.css">
  <script src="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.js" defer></script>
</head>

<body>
  <div class="container">

    <?php include_once $dir . 'assets/php/layout/header.php'; ?>
    <?php include_once $dir . 'assets/php/layout/menu.php'; ?>

    <main>
      <?php
      $head_en = 'about';
      $head_jp = '超常現象とは？';
      include_once $dir . 'assets/php/components/head-page.php';
      ?>

      <section class="member">
        <div class="member_inner section-inner">

          <?php
          $head_en = 'member'; $head_jp = 'メンバー';
          include $dir . 'assets/php/components/head-section.php';
          ?>

          <div class="member_content">
            <?php include $dir . 'assets/php/components/card-member.php'; ?>

            <div class="member_tabs">
              <?php foreach ($members as $m): // card-member.phpの配列から取得 ?>
                <button type="button" class="member_tabs_btn" data-member="<?= $m[0]; ?>" aria-pressed="false">
                  <div class="member_tabs_img">
                    <img src="<?= $dir; ?>assets/images/about/member_<?= $m[0]; ?>.webp" alt="<?= $m[0]; ?>">
                  </div>
                  <?php include $dir . 'assets/php/components/deco-bracket.php'; ?>
                </button>
              <?php endforeach; ?>
              </div>
          </div>

        </div>
      </section>

      <section class="sounds">
        <div class="sounds_inner section-inner">
          <?php
          $head_en = 'sounds'; $head_jp = '音づくり';
          include $dir . 'assets/php/components/head-section.php';
          ?>

          <div class="sounds_content">
            <div class="swiper js-sounds">
              <ul class="swiper-wrapper">
                <?php for ($n = 1; $n <= 4; $n++): ?>
                  <li class="swiper-slide">
                    <video playsinline preload="none" poster="<?= $dir; ?>assets/images/common/dummy_sp.jpg">
                      <source src="<?= $dir; ?>assets/videos/sound_0<?= $n; ?>.mp4" type="video/mp4">
                    </video>
                  </li>
                <?php endfor; ?>
              </ul>
            </div>

            <div class="sounds_pagination"></div>

            <svg class="sounds_play" xmlns="http://www.w3.org/2000/svg" width="236" height="168" viewBox="0 0 236 168" fill="none">
              <path d="M.5 .71 233.71 84 .5 167.29Z" stroke="currentColor" stroke-width="1" />
            </svg>
          </div>
        </div>
      </section>

      <section class="history">
        <div class="history_inner section-inner">

          <?php
          $head_en = 'history'; $head_jp = '活動史';
          include $dir . 'assets/php/components/head-section.php';
          ?>

          <?php
          $histories = [
            '2026' => [
              'img' => 'assets/images/common/dummy_pc.jpg',
              'events' => [
                ['start' => '2026-10-05', 'text' => 'Key. 鈴名を迎え、派生ユニット「ビッグバン飯テロ部」始動'],
                ['start' => '2026-10-03', 'end' => '2026-10-04', 'text' => '学園祭2026 イベントステージ出演'],
                ['start' => '2026-04-01', 'text' => 'YANOKEI、NAZYU、RINKO、HARUの4人編成にて再始動'],
                ['start' => '2026-03-13', 'text' => '初期メンバー2名が千葉デザイナー学院を卒業'],
              ],
            ],
            '2025' => [
              'img' => 'assets/images/common/dummy_pc.jpg',
              'events' => [
                ['start' => '2025-12-26', 'text' => '「憂、燦々」cover動画投稿'],
                ['start' => '2025-09-27', 'end' => '2025-09-28', 'text' => '学園祭2025 イベントステージ出演'],
                ['start' => '2025-06-02', 'text' => '「超常現象」結成'],
              ],
            ],
          ];
          ?>

          <div class="history_content">
            <ul>
              <?php foreach ($histories as $year => $history): ?>
                <li class="history_item<?= $year === array_key_first($histories) ? ' is-show' : ''; ?>">

                  <div class="history_item_top">
                    <div class="history_item_img">
                      <img src="<?= $dir . $history['img']; ?>" alt="">
                    </div>
                    <h3><?= $year; ?></h3>
                  </div>

                  <dl class="history_item_events">
                    <?php foreach ($history['events'] as $event): ?>
                      <?php
                      $start = strtotime($event['start']);
                      $date = date('Y.m.d', $start) . ' ' . strtoupper(date('D', $start));
                      if (isset($event['end'])) {
                        $end = strtotime($event['end']);
                        $date .= ' - ' . date('m.d', $end) . ' ' . strtoupper(date('D', $end));
                      }
                      ?>
                      <div>
                        <dt><time datetime="<?= $event['start']; ?>"><?= $date; ?></time></dt>
                        <dd><?= $event['text']; ?></dd>
                      </div>
                    <?php endforeach; ?>
                  </dl>

                </li>
              <?php endforeach; ?>
            </ul>

            <div class="history_controls">
              <button id="js-history-prev" aria-label="新しい年の活動史へ">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="40" viewBox="0 0 24 40" fill="none">
                  <path d="M19.8211 -1.17374e-06L24 4.21666L8.35786 20L24 35.7833L19.8211 40L-8.74228e-07 20L19.8211 -1.17374e-06Z" stroke="currentColor" stroke-width="1" />
                </svg>
              </button>
              <button id="js-history-next" aria-label="古い年の活動史へ">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="40" viewBox="0 0 24 40" fill="none">
                  <path d="M4.17893 -1.17374e-06L-3.49728e-07 4.21666L15.6421 20L-1.72955e-06 35.7833L4.17893 40L24 20L4.17893 -1.17374e-06Z" stroke="currentColor" stroke-width="1" />
                </svg>
              </button>
            </div>
          </div>

        </div>
      </section>

      <?php include $dir . 'assets/php/components/section-live.php'; ?>
    </main>

    <?php include_once $dir . 'assets/php/layout/footer.php'; ?>
  </div>
</body>
</html>