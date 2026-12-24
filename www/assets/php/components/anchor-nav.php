<?php // 引数: $anchors（'飛び先のid' => ['en' => 英字, 'jp' => 日本語]） ?>
<nav class="anchor-nav" aria-label="ページ内ナビゲーション">
  <ul>
    <?php foreach ($anchors as $id => $item): ?>
      <li>
        <a class="anchor-nav_link" href="#<?= $id; ?>">
          <?php $arrow_class = 'anchor-nav_arrow'; include $dir . 'assets/php/components/icon-arrow.php'; ?>
          <span class="anchor-nav_en"><?= $item['en']; ?></span>
          <span class="anchor-nav_jp"><?= $item['jp']; ?></span>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>