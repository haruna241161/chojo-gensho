<?php
// 引数: $dir, $card（date, title, end/thumb/href は任意）, $no（FILE番号）, $is_hidden
$format = fn($d, $f) => strtolower(date($f, strtotime($d))); // $d は日付、$f は表示の形
?>
<li<?= $is_hidden ? ' hidden' : ''; // 条件 ? A : B 「条件が正しければA、違えばB」 ?>>
  <a href="<?= htmlspecialchars($card['href'] ?? '#'); // ?? 左が無ければ右を使う ?>">
    <div class="activity_list_info">
      <p>file.<?= sprintf('%03d', $no); // FILE番号を3桁にする(1 → 001) ?></p>
      <p>
        <time datetime="<?= $card['date']; ?>"><?= $format($card['date'], 'Y.m.d D'); ?></time>
        <?php if (!empty($card['end'])): ?>
          - <time datetime="<?= $card['end']; ?>"><?= $format($card['end'], 'm.d D'); ?></time>
        <?php endif; ?>
      </p>
    </div>

    <div class="activity_list_thumb">
      <?php if (!empty($card['thumb'])): ?>
        <img src="<?= $dir; ?>assets/images/activity/<?= htmlspecialchars($card['thumb']); // < や " などの記号がHTMLとして解釈されないように変換 ?>" alt="<?= htmlspecialchars($card['title']); ?>" loading="lazy">
      <?php endif; ?>
    </div>

    <h3><?= htmlspecialchars($card['title']); ?></h3>
  </a>
</li>
