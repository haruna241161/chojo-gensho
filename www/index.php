<?php
$dir = './';
$title = '超常現象 OFFICIAL';
$current = 'top';

$members = [
  ['no' => 1, 'slug' => 'yanokei', 'name' => 'YANOKEI', 'part' => 'Gt.'],
  ['no' => 2, 'slug' => 'rinko',   'name' => 'RINKO',   'part' => 'Dr.'],
  ['no' => 3, 'slug' => 'nazyu',   'name' => 'NAZYU',   'part' => 'Vo.'],
  ['no' => 4, 'slug' => 'haru',    'name' => 'HARU',    'part' => 'Ba.'],
];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <?php include_once $dir . 'assets/php/layout/meta-head.php'; ?>
  <meta property="og:url" content="https://chojo-gensho.site/" />
  <link rel="canonical" href="https://chojo-gensho.site/" />
</head>

<body class="is-first-view">
  <div class="container">

    <?php include_once $dir . 'assets/php/layout/header.php'; ?>
    <?php include_once $dir . 'assets/php/layout/menu.php'; ?>

    <div class="loading">
      <div class="loading_shade is-top"></div>
      <div class="loading_shade is-bottom"></div>
      <div class="loading_bar"><span></span></div>
      <p class="loading_num">0%</p>
    </div>

    <main>

      <section class="hero">
        <div class="hero_inner section-inner">
          <h1>
            <span>超常現象 OFFICIAL</span>
            <?php include $dir . 'assets/php/components/logo.php'?>
          </h1>
          <div class="hero_video">
            <img src="<?= $dir; ?>assets/images/common/dummy_sp.jpg" alt="" class="sp-only" width="16" height="9">
            <img src="<?= $dir; ?>assets/images/common/dummy_pc.jpg" alt="" class="pc-only" width="2" height="3">
            <!-- <video src="<?= $dir; ?>動画のパス.mp4" autoplay muted loop playsinline></video> -->
          </div>
          <div class="hero_scroll" aria-hidden="true"><span>scroll down</span></div>
        </div>
      </section>

      <section class="concept section">
        <span class="concept_light" aria-hidden="true"></span>
        <div class="section-inner section-content">
          <h2><span>これは音楽か、</span><span>それとも4人が起こす</span><span>奇異な現象か。</span></h2>
          <div class="concept_text">
            <p>千葉デザイナー学院・音楽サークル発の4人組バンド。飛び抜けて珍妙なリーダー・YANOKEIを中心に、純粋に音楽を愛するクセの強い4人が集結した。既存の楽曲への深いリスペクトを軸に、予測不能なアプローチと奇異なセンス、そして圧倒的な熱量で音をかき鳴らす。</p>
            <p>普段の賑やかで愛嬌のある日常と、ひとたび楽器を持った瞬間に放たれる鋭利でソリッドなサウンド。その極端なギャップと未知の周波数が交差するとき、聴く人の脳裏に忘れられない違和感と奇妙な高揚感をもたらす。</p>
          </div>
        </div>
      </section>

      <section class="member section">
        <div class="section-inner">

          <?php
          $head_en = 'member'; $head_jp = 'メンバー';
          include $dir . 'assets/php/components/head-section.php';
          ?>

          <div class="section-content">

            <ul class="member_list">

              <?php
              // $members の中身を、1つずつ取り出して $member と呼ぶ。そのたびに { } の中を実行する
              foreach ($members as $member) { include $dir . 'assets/php/components/card-member-top.php'; }
              ?>

            </ul>

            <div class="member_bottom">
              <?php
              $btn_href = 'about/'; $btn_label = 'who are they?';
              include $dir . 'assets/php/components/btn-next.php';
              ?>
              <div class="member_controls">
                <button id="js-member-prev" aria-label="前のメンバーへ">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="40" viewBox="0 0 24 40" fill="none">
                    <path d="M19.8211 -1.17374e-06L24 4.21666L8.35786 20L24 35.7833L19.8211 40L-8.74228e-07 20L19.8211 -1.17374e-06Z" stroke="currentColor" stroke-width="1" />
                  </svg>
                </button>
                <button id="js-member-next" aria-label="次のメンバーへ">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="40" viewBox="0 0 24 40" fill="none">
                    <path d="M4.17893 -1.17374e-06L-3.49728e-07 4.21666L15.6421 20L-1.72955e-06 35.7833L4.17893 40L24 20L4.17893 -1.17374e-06Z" stroke="currentColor" stroke-width="1" />
                  </svg>
                </button>
              </div>
            </div>

          </div>
        </div>
      </section>

      <section class="setlist section">
        <div class="section-inner">

          <?php
          $head_en = 'setlist'; $head_jp = '演奏曲';
          include $dir . 'assets/php/components/head-section.php';
          ?>

          <ul class="section-content">
            <li>
              <time datetime="2026-10-03">2026.10.03 sat - 04 sun</time>
              <h3>チバコレ2026</h3>
                <iframe title="チバコレ2026のプレイリスト" data-testid="embed-iframe" src="https://open.spotify.com/embed/playlist/2FBEYg153LZjYY66jzSd7e?utm_source=generator&theme=0&si=3f3d3bcd2f0b426c" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe>
                <?php include $dir . 'assets/php/components/deco-bracket.php'; ?>
            </li>
            <li>
              <time datetime="2025-09-27">2025.09.27 sat - 28 sun</time>
              <h3>チバコレ2025</h3>
              <iframe title="チバコレ2025のプレイリスト" data-testid="embed-iframe" src="https://open.spotify.com/embed/playlist/2dWIvr0PVFhNtugCkqSvEC?utm_source=generator&theme=0&si=76f0383a550e4fae" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe>
              <?php include $dir . 'assets/php/components/deco-bracket.php'; ?>
            </li>
          </ul>

        </div>
      </section>

      <?php include $dir . 'assets/php/components/section-live.php'; ?>

      <section class="activity section">
        <div class="section-inner">

          <?php
          $head_en = 'activity'; $head_jp = '活動記録';
          include $dir . 'assets/php/components/head-section.php';
          ?>

          <div class="section-content">
            <ul class="activity_list">

              <li>
                <a href="#">
                  <div class="card-thumb">
                    <img src="<?= $dir; ?>assets/images/activity/thumb_play_01.webp" alt="現役千葉デ生として最後の学園祭ステージ" loading="lazy" width="1000" height="667">
                  </div>
                  <div class="activity_list_info">
                    <time datetime="2026-10-03">2026.10.03 sat - 2026.10.04 sun</time>
                    <h3>現役千葉デ生として最後の学園祭ステージ</h3>
                  </div>
                </a>
              </li>

              <li>
                <a href="#">
                  <div class="card-thumb">
                    <img src="<?= $dir; ?>assets/images/activity/thumb_studio_01.webp" alt="スタジオ練" loading="lazy" width="1000" height="563">
                  </div>
                  <div class="activity_list_info">
                    <time datetime="2026-10-22">2026.10.22 thu</time>
                    <h3>スタジオ練</h3>
                  </div>
                </a>
              </li>

              <li>
                <a href="#">
                  <div class="card-thumb">
                    <img src="<?= $dir; ?>assets/images/activity/thumb_daily_01.webp" alt="遅ればせながら学園祭の打ち上げ" loading="lazy" width="1000" height="667">
                  </div>
                  <div class="activity_list_info">
                    <time datetime="2026-11-13">2026.11.13 fri</time>
                    <h3>遅ればせながら学園祭の打ち上げ</h3>
                  </div>
                </a>
              </li>
            </ul>

            <?php
            $btn_href = 'activity/'; $btn_label = 'view all log';
            include $dir . 'assets/php/components/btn-next.php';
            ?>
          </div>
        </div>
      </section>

      <section class="news section">
        <div class="section-inner">

          <?php
          $head_en = 'news'; $head_jp = '最新情報';
          include $dir . 'assets/php/components/head-section.php';
          ?>

          <div class="section-content">
            <ul>
              <li>
                <time datetime="2026-10-06">2026.10.06 tue</time>
                <p>Key. 鈴名を迎え、「ビッグバン飯テロ部」始動</p>
              </li>
              <li>
                <time datetime="2026-10-03">2026.10.03 sat - 04 sun</time>
                <p>千葉デザイナー学院・チバコレ2026 イベントステージに出演しました。</p>
              </li>
              <li>
                <time datetime="2026-06-19">2026.06.19 fri</time>
                <p>超常現象 OFFICIALを開設しました。</p>
              </li>
            </ul>
          </div>
        </div>
      </section>

      <?php
      $head_jp = 'お問い合わせ';
      include $dir . 'assets/php/components/section-contact.php';
      ?>

    </main>

    <div class="photo">
      <div class="photo_track section-inner">
        <ul>
          <li><img src="<?= $dir; ?>assets/images/top/photo_01.webp" alt="超常現象の集合写真オフショット" loading="lazy" width="3" height="4"></li>
          <li><img src="<?= $dir; ?>assets/images/top/photo_02.webp" alt="超常現象に見下ろされる写真" loading="lazy" width="4" height="3"></li>
          <li><img src="<?= $dir; ?>assets/images/top/photo_03.webp" alt="超常現象女性陣おふざけシーン" loading="lazy" width="3" height="4"></li>
          <li><img src="<?= $dir; ?>assets/images/top/photo_04.webp" alt="Nazyu&Haru なかよし2ショット" loading="lazy" width="1" height="1"></li>
          <li><img src="<?= $dir; ?>assets/images/top/photo_05.webp" alt="ヤンキー座りYanokei" loading="lazy" width="4" height="3"></li>
          <li><img src="<?= $dir; ?>assets/images/top/photo_06.webp" alt="ゲーセンのひととき" loading="lazy" width="3" height="4"></li>
          <li><img src="<?= $dir; ?>assets/images/top/photo_07.webp" alt="なぜか吹き飛んでいるYanokei" loading="lazy" width="4" height="3"></li>
        </ul>
        <ul aria-hidden="true">
          <li><img src="<?= $dir; ?>assets/images/top/photo_01.webp" alt="" loading="lazy" width="3" height="4"></li>
          <li><img src="<?= $dir; ?>assets/images/top/photo_02.webp" alt="" loading="lazy" width="4" height="3"></li>
          <li><img src="<?= $dir; ?>assets/images/top/photo_03.webp" alt="" loading="lazy" width="3" height="4"></li>
          <li><img src="<?= $dir; ?>assets/images/top/photo_04.webp" alt="" loading="lazy" width="1" height="1"></li>
          <li><img src="<?= $dir; ?>assets/images/top/photo_05.webp" alt="" loading="lazy" width="4" height="3"></li>
          <li><img src="<?= $dir; ?>assets/images/top/photo_06.webp" alt="" loading="lazy" width="3" height="4"></li>
          <li><img src="<?= $dir; ?>assets/images/top/photo_07.webp" alt="" loading="lazy" width="4" height="3"></li>
        </ul>
      </div>
    </div>

    <?php include_once $dir . 'assets/php/layout/footer.php'; ?>

  </div>
</body>
</html>