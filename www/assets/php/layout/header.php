<div class="frame" aria-hidden="true">
  <div class="frame_info">
    <time id="js-date">0000.00.00</time>
    <time id="js-time">00:00:00</time>
  </div>
</div>

<header class="header">
  <div class="header_inner">

    <div class="header_logo">
      <a href="<?= $dir; ?>">
        <?php include $dir . 'assets/php/components/logo.php'; ?>
      </a>
    </div>

    <button id="js-menu-btn" class="menu-btn sp-only">
      <div class="menu-btn_bar">
        <svg xmlns="http://www.w3.org/2000/svg" width="88" height="24" viewBox="0 0 88 24" fill="none">
          <path d="M1.05389 0H0V24H1.05389V0Z" fill="currentColor"/>
          <path d="M2.10702 0H1.58008V24H2.10702V0Z" fill="currentColor"/>
          <path d="M3.68906 0H3.16211V24H3.68906V0Z" fill="currentColor"/>
          <path d="M6.32382 0H5.79688V24H6.32382V0Z" fill="currentColor"/>
          <path d="M8.95859 0H8.43164V24H8.95859V0Z" fill="currentColor"/>
          <path d="M10.5383 0H9.48438V24H10.5383V0Z" fill="currentColor"/>
          <path d="M12.1207 0H11.5938V24H12.1207V0Z" fill="currentColor"/>
          <path d="M14.2277 0H13.1738V24H14.2277V0Z" fill="currentColor"/>
          <path d="M16.8629 0H16.3359V24H16.8629V0Z" fill="currentColor"/>
          <path d="M17.9156 0H17.3887V24H17.9156V0Z" fill="currentColor"/>
          <path d="M21.6039 0H19.4961V24H21.6039V0Z" fill="currentColor"/>
          <path d="M22.6578 0H22.1309V24H22.6578V0Z" fill="currentColor"/>
          <path d="M23.7125 0H23.1855V24H23.7125V0Z" fill="currentColor"/>
          <path d="M26.8742 0H25.8203V24H26.8742V0Z" fill="currentColor"/>
          <path d="M28.4547 0H27.9277V24H28.4547V0Z" fill="currentColor"/>
          <path d="M29.5094 0H28.9824V24H29.5094V0Z" fill="currentColor"/>
          <path d="M33.1976 0H31.0898V24H33.1976V0Z" fill="currentColor"/>
          <path d="M34.2516 0H33.7246V24H34.2516V0Z" fill="currentColor"/>
          <path d="M35.3062 0H34.7793V24H35.3062V0Z" fill="currentColor"/>
          <path d="M37.4133 0H36.3594V24H37.4133V0Z" fill="currentColor"/>
          <path d="M39.5203 0H37.9395V24H39.5203V0Z" fill="currentColor"/>
          <path d="M41.1012 0H40.5742V24H41.1012V0Z" fill="currentColor"/>
          <path d="M43.2101 0H42.1562V24H43.2101V0Z" fill="currentColor"/>
          <path d="M44.2633 0H43.7363V24H44.2633V0Z" fill="currentColor"/>
          <path d="M46.898 0H46.3711V24H46.898V0Z" fill="currentColor"/>
          <path d="M48.4797 0H47.4258V24H48.4797V0Z" fill="currentColor"/>
          <path d="M50.0601 0H49.5332V24H50.0601V0Z" fill="currentColor"/>
          <path d="M53.2219 0H52.168V24H53.2219V0Z" fill="currentColor"/>
          <path d="M55.857 0H55.3301V24H55.857V0Z" fill="currentColor"/>
          <path d="M56.9098 0H56.3828V24H56.9098V0Z" fill="currentColor"/>
          <path d="M58.4918 0H57.9648V24H58.4918V0Z" fill="currentColor"/>
          <path d="M61.1254 0H59.0176V24H61.1254V0Z" fill="currentColor"/>
          <path d="M62.7066 0H62.1797V24H62.7066V0Z" fill="currentColor"/>
          <path d="M64.2867 0H63.7598V24H64.2867V0Z" fill="currentColor"/>
          <path d="M66.3957 0H65.3418V24H66.3957V0Z" fill="currentColor"/>
          <path d="M69.0309 0H68.5039V24H69.0309V0Z" fill="currentColor"/>
          <path d="M70.0836 0H69.5566V24H70.0836V0Z" fill="currentColor"/>
          <path d="M73.7718 0H71.6641V24H73.7718V0Z" fill="currentColor"/>
          <path d="M74.8258 0H74.2988V24H74.8258V0Z" fill="currentColor"/>
          <path d="M75.8805 0H75.3535V24H75.8805V0Z" fill="currentColor"/>
          <path d="M76.9332 0H76.4062V24H76.9332V0Z" fill="currentColor"/>
          <path d="M80.0961 0H77.9883V24H80.0961V0Z" fill="currentColor"/>
          <path d="M82.2043 0H81.1504V24H82.2043V0Z" fill="currentColor"/>
          <path d="M85.366 0H83.7852V24H85.366V0Z" fill="currentColor"/>
          <path d="M86.4195 0H85.8926V24H86.4195V0Z" fill="currentColor"/>
          <path d="M87.9992 0H86.9453V24H87.9992V0Z" fill="currentColor"/>
        </svg>
      </div>
      <span>menu</span>
    </button>

    <div class="header_bottom pc-only">
      <nav class="header_nav" aria-label="ヘッダーナビゲーション">
        <ul>
          <?php $nav = include $dir . 'assets/php/layout/nav-items.php'; ?>

          <?php foreach ($nav as $slug => $item) : ?>
            <li<?= $current === $slug ? ' class="is-active"' : ''; ?>>
              <a href="<?= $dir . $item['path']; ?>"><?= $item['label']; ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <div class="header_sns">
        <p>links</p>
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
</header>