<div class="menu sp-only" id="js-menu-panel">
  <div class="menu_inner">

    <ul class="menu_nav">
      <?php $nav = include $dir . 'assets/php/layout/nav-items.php'; ?>

      <?php foreach ($nav as $slug => $item) : //「名前（top や about）」を $slug に、「中身（path と label と jp）」を $item に、同時に取り出す ?>
        <li<?= $current === $slug ? ' class="is-active"' : ''; // 今のページ（各ページの冒頭で決めている $current）と取り出した名前が同じなら class="is-active" を付ける ?>>
          <a href="<?= $dir . $item['path']; ?>"><?= $item['label']; ?></a>
          <?php include $dir . 'assets/php/components/deco-bracket.php'; ?>
        </li>
      <?php endforeach; ?>
    </ul>

    <div class="menu_sns">
      <span>links</span>
      <ul>
        <li>
          <a href="#">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
              <title>Instagram</title>
              <path d="M24 32C28.4182 32 32 28.4182 32 24C32 19.5817 28.4182 16 24 16C19.5817 16 16 19.5817 16 24C16 28.4182 19.5817 32 24 32Z" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
              <path d="M6 32V16C6 10.4772 10.4772 6 16 6H32C37.5228 6 42 10.4772 42 16V32C42 37.5228 37.5228 42 32 42H16C10.4772 42 6 37.5228 6 32Z" stroke-width="1.66667" stroke="currentColor"/>
              <path d="M35 13.0163L35.0167 12.9978" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
            </svg>
          </a>
        </li>
        <li>
          <a href="#">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
              <title>YouTube</title>
              <path d="M28 24L21 28V20L28 24Z" fill="currentColor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
              <path d="M4 25.415V22.5848C4 16.7941 4 13.8988 5.81098 12.0358C7.62198 10.1729 10.4731 10.0923 16.1754 9.93098C18.8775 9.85456 21.6376 9.7998 24 9.7998C26.3624 9.7998 29.1226 9.85456 31.8246 9.93098C37.5268 10.0923 40.378 10.1729 42.189 12.0358C44 13.8988 44 16.7941 44 22.5848V25.415C44 31.2056 44 34.101 42.189 35.9638C40.378 37.8268 37.527 37.9074 31.8248 38.0688C29.1226 38.1452 26.3624 38.2 24 38.2C21.6376 38.2 18.8773 38.1452 16.1752 38.0688C10.473 37.9074 7.62194 37.8268 5.81096 35.9638C4 34.101 4 31.2056 4 25.415Z" stroke-width="1.66667" stroke="currentColor"/>
            </svg>
          </a>
        </li>
        <li>
          <a href="#">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
              <title>Spotify</title>
              <path d="M14 30C14 30 23 28 32 32" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
              <path d="M13 24C13 24 25 21 35 27" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
              <path d="M12 18C18 17.0001 28 16.0001 38 22" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
              <path d="M24 44C12.9543 44 4 35.0456 4 24C4 12.9543 12.9543 4 24 4C35.0456 4 44 12.9543 44 24C44 35.0456 35.0456 44 24 44Z" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
            </svg>
          </a>
        </li>
      </ul>
    </div>

  </div>
</div>