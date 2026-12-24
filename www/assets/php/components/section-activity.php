<?php
// 引数: $dir, $id, $jp, $cards（記事の配列）, $limit（最初に表示する件数）
?>
<section class="activity <?= $id; ?>" id="<?= $id; ?>">
  <div class="<?= $id; ?>_inner section-inner">

    <div class="<?= $id; ?>_content">

      <hgroup>
        <h2><?= $id; ?></h2>
        <p><?= $jp; ?></p>
      </hgroup>

      <ul class="activity_list">
        <?php
        foreach ($cards as $i => $card) {
          $no = $i + 1;
          $is_hidden = $i >= $limit;
          include $dir . 'assets/php/components/card-activity.php';
        }
        ?>
      </ul>

      <?php if (count($cards) > $limit): ?>
        <button type="button" class="viewmore">
          <?php $plus_class = 'viewmore_plus'; include $dir . 'assets/php/components/icon-plus.php'; ?>
          <span>view more</span>
        </button>
      <?php endif; ?>

    </div>

  </div>
</section>
