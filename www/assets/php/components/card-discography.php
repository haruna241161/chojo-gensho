<?php
// 引数: $dir, $card (thumb, title, date, category)
$format = fn($d, $f) => strtolower(date($f, strtotime($d))); // $d は日付、$f は表示の形
?>

<li>
  <div class="disco_list_thumb">
    <?php if (!empty($card['thumb'])): // thumbが空ではない場合 ?>
      <img src="<?= $dir; ?>assets/images/discography/<?= htmlspecialchars($card['thumb']);?>"
        alt="" loading="lazy" width="1" height="1">
    <?php endif; ?>
  </div>

  <div class="disco_list_info">
    <h2><?= htmlspecialchars($card['title']); ?></h2>

    <p>
      <time datetime="<?= htmlspecialchars($card['date']); ?>"><?= $format($card['date'], 'Y.m.d D'); ?></time>
      <span><?= htmlspecialchars($card['category']); ?></span>
    </p>
  </div>
</li>