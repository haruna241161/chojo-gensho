<?php // 引数: $btn_href（$dir からの相対パス）, $btn_label（ボタンの文言） ?>
<a href="<?= $dir . $btn_href; ?>" class="btn-next">
  <span class="btn-next_inner">
    <?php $arrow_class = 'arrow-l'; include $dir . 'assets/php/components/icon-arrow.php'; ?>
    <?= $btn_label; ?>
    <?php $arrow_class = 'arrow-r'; include $dir . 'assets/php/components/icon-arrow.php'; ?>
  </span>
</a>