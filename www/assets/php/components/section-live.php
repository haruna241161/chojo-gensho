<section class="live">
  <div class="live_inner section-inner">
    <div class="live_video">
      <img src="<?= $dir; ?>assets/images/common/dummy.webp" alt="" loading="lazy" width="817" height="540">
      <!-- <video src="<?= $dir; ?>動画のパス.mp4" autoplay muted loop playsinline></video> -->
      <h2>演奏</h2>
      <a class="live_link" href="<?= $dir; ?>activity/" aria-label="live archive">
        <span class="live_link_inner">
          <?php $arrow_class = 'arrow-l'; include $dir . 'assets/php/components/icon-arrow.php'; ?>
          <span class="live_link_label">live archive</span>
          <?php $arrow_class = 'arrow-r'; include $dir . 'assets/php/components/icon-arrow.php'; ?>
        </span>
      </a>
    </div>
  </div>
</section>