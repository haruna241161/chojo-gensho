<?php // 引数: $member（no / slug / name / part の配列）. ?>
<li>
  <p class="member_num">No.<?= $member['no']; ?></p>
  <div class="member_panels">
    <div class="member_img">
      <img src="<?= $dir; ?>assets/images/about/member_<?= $member['slug']; ?>.webp"
        alt="<?= $member['slug']; ?>" loading="lazy" width="1080" height="1440">
        <span class="member_bar" aria-hidden="true"></span>
    </div>
    <div class="member_info">
      <p><?= $member['part']; ?></p>
      <h3><?php include $dir . 'assets/php/components/sign-' . $member['slug'] . '.php'; ?></h3>
    </div>
  </div>
</li>