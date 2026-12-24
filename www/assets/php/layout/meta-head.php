<?php
$description = $description ?? "千葉デザイナー学院・音楽サークル発の4人組コピーバンド「超常現象」オフィシャルサイト。クセの強い4人の音と活動記録、演奏動画、プロフィールなどを掲載。";
?>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= $description; ?>" />
<title><?= $title; ?></title>

<meta property="og:site_name" content="超常現象" />
<meta property="og:title" content="超常現象" />
<meta property="og:description" content="<?= $description; ?>" />
<meta property="og:type" content="website" />
<meta property="og:image" content="https://chojo-gensho.site/assets/images/common/ogp.jpg" />

<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="超常現象" />
<meta name="twitter:description" content="<?= $description; ?>" />
<meta name="twitter:image" content="https://chojo-gensho.site/assets/images/common/ogp.jpg" />

<link rel="icon" href="<?= $dir; ?>assets/images/common/favicon.ico" sizes="any" />
<link rel="icon" href="<?= $dir; ?>assets/images/common/favicon.svg" type="image/svg+xml" />
<link rel="apple-touch-icon" href="<?= $dir; ?>assets/images/common/apple-touch-icon.png" />

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+JP:wght@400;500;700&family=Space+Grotesk:wght@400;500;700&family=Space+Mono&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= $dir; ?>assets/css/reset.css">
<link rel="stylesheet" href="<?= $dir; ?>assets/css/common.css?v=<?= filemtime(__DIR__ . '/../../css/common.css'); ?>">
<?php $page_css = __DIR__ . '/../../css/' . $current . '.css'; ?>
<link rel="stylesheet" href="<?= $dir ?>assets/css/<?= $current; ?>.css?v=<?= filemtime($page_css); ?>">

<script src="https://cdn.jsdelivr.net/npm/gsap@3.15/dist/gsap.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.15/dist/ScrollTrigger.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.15/dist/ScrambleTextPlugin.min.js" defer></script>

<script src="<?= $dir; ?>assets/js/script.js" defer></script>