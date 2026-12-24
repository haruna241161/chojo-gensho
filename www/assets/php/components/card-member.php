<?php
// [名前, パート, 誕生日, 好きなアーティスト, ギア, エフェクター]
// ギア・エフェクターは「名前 => URL」（URLが '' ならリンクなし）
$members = [
  ['yanokei', 'ギター', '2005.11.13',
    ['King Gnu', 'Daft Punk', 'millennium parade', '星野源', 'Queen'],
    ['PLAYTECH-FV430(METALLIC RED)' => 'https://www.soundhouse.co.jp/products/detail/item/96795/?gad_source=1&gad_campaignid=17414037480&gbraid=0AAAAAD_jRDwYehAP5Xx0CO9VXqP-byP-E&gclid=CjwKCAiAt6_YBhA7EiwAeGntHDqScO9MTCX28GnVCTITAss1MwPpqjkMlM4VnBli8Df4UxLY3kAm3BoCOZEQAvD_BwE',
      'Bacchus BST-1R' => 'https://www.deviser.co.jp/products/bst-1r-bst-1m',
      'Morris MF-256 TS' => ''],
    ['BOSS GT-1' => 'https://www.boss.info/jp/products/gt-1/',
      'PLAYTECH / YOYO Tremolo' => 'https://www.soundhouse.co.jp/products/detail/item/393309/'],
  ],
  ['nazyu', 'ボーカル', '2005.06.23',
    ['米津玄師', 'キタニタツヤ', 'ONE OK ROCK', 'なとり', 'ASIAN KUNG-FU GENERATION'],
  ],
  ['haru', 'ベース', '2005.05.14',
    ['礼賛', 'クリープハイプ', '椎名林檎', '東京事変', 'ヨルシカ'],
    ['Ibanez GSR280QA-TKS(Transparent Black Sunburst)' => 'https://www.ibanez.com/jp/products/detail/gsr280qa_4h_01.html'],
    ['ZOOM B1X FOUR' => 'https://zoomcorp.com/ja/jp/multi-effects/bass-effects/b1-four-b1x-four/'],
  ],
  ['rinko', 'ドラム', '2005.11.09',
    ['ちゃんみな', 'シンガーズハイ', 'Chevon', 'メガテラ・ゼロ', 'UVERworld'],
  ],
];
?>

<div class="member_panels">
  <?php foreach ($members as $i => $m): ?>
    <?php $sign = $dir . 'assets/php/components/sign-' . $m[0] . '.php'; // 名前.svg ?>

    <div class="member_panel<?= $i ? '' : ' is-active'; ?>" data-member="<?= $m[0] ?>">
      <div class="member_panel_img">
        <img src="<?= $dir ?>assets/images/about/member_<?= $m[0] ?>.webp" alt="<?= $m[0] ?>"
          loading="lazy" width="1080" height="1440">
        <h3 class="sp-only"><?php include $sign; ?></h3>
      </div>

      <div class="member_panel_body">
        <h3 class="pc-only"><?php include $sign; ?></h3>

        <dl class="member_panel_prof">
          <div><dt>part</dt><dd><?= $m[1] ?></dd></div>
          <div><dt>date of birth</dt><dd><?= $m[2] ?></dd></div>

          <?php foreach (['gear' => $m[4] ?? [], 'effector' => $m[5] ?? []] as $title => $items): // gearとeffectorは中身がある場合のみ表示 ?>
            <?php if ($items): ?>
              <div>
                <dt><?= $title ?></dt>
                <dd>
                  <ul>
                    <?php foreach ($items as $name => $url): ?>
                      <li>
                        <?php if ($url): ?>
                          <a href="<?= $url ?>">
                            <?= $name ?>
                            <?php include $dir . 'assets/php/components/icon-link.php'; ?>
                          </a>
                        <?php else: ?>
                          <?= $name ?>
                        <?php endif; ?>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </dd>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>

          <div>
            <dt>favorites</dt>
            <dd>
              <ul class="member_panel_fav">
                <?php foreach ($m[3] as $artist): ?>
                  <li><?= $artist ?></li>
                <?php endforeach; ?>
              </ul>
            </dd>
          </div>
        </dl>
      </div>
    </div>

  <?php endforeach; ?>
</div>