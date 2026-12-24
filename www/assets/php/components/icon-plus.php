<span class="<?= $plus_class ?? ''; ?>">
  <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
    <path d="M0 10.6667H21.3333M10.6667 21.3333V0" stroke-width="1.5" stroke-linejoin="round" stroke="currentColor"/>
  </svg>

  <?php include $dir . 'assets/php/components/deco-bracket.php'; ?>
</span>
<?php unset($plus_class); // 次の include に引き継がない ?>