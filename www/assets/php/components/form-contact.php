<?php
$settings = [
  'band' => [
    'categories' => ['出演依頼', '取材', 'その他'],
    'message'    => '出演依頼の場合は、イベント名・日程・会場をご記入ください。',
  ],
  'circle' => [
    'categories' => ['見学', '入部', 'その他'],
    'message'    => '見学の希望日や、これまでの音楽経験があれば教えてください。未経験の方も歓迎です。',
  ],
];
$set = $settings[$type];

// 共通部分：name => [英語, 日本語, type属性, 記入例]
$inputs = [
  'name'  => ['NAME', 'お名前', 'text', '山田 太郎'],
  'kana'  => ['KANA', 'フリガナ', 'text', 'ヤマダ タロウ'],
  'email' => ['EMAIL', 'メールアドレス', 'email', 'example@example.com'],
];

// CIRCLEだけの選択ボタン
$choices = [
  'grade'  => ['GRADE', '学年', ['1年', '2年', '3年']],
  'course' => ['COURSE', 'コース', ['ゲームCG・キャラデザ', 'WEBデザイン', 'グラフィックデザイン', 'イラストレーション']],
];
?>

<form class="contact_form" id="form-<?= $type ?>" method="post"<?= $type === 'circle' ? ' hidden' : '' ?>>
  <input type="hidden" name="type" value="<?= $type ?>">

  <?php if ($type === 'circle'): ?>
    <?php foreach ($choices as $key => [$en, $ja, $options]): ?>
      <fieldset class="contact_field contact_field_choice is-<?= $key ?>">
        <legend><span class="contact_field_en"><?= $en ?></span> <span><?= $ja ?></span></legend>
        <?php foreach ($options as $option): ?>
          <label><input type="radio" name="<?= $key ?>" value="<?= $option ?>" required><span><?= $option ?></span></label>
        <?php endforeach; ?>
      </fieldset>
    <?php endforeach; ?>
  <?php endif; ?>

  <div class="contact_field">
    <label for="<?= $type ?>-category">
      <span class="contact_field_en">CATEGORY</span>
      <span class="contact_field_ja">お問い合わせ内容</span>
    </label>
    <select id="<?= $type ?>-category" name="category" required>
      <option value="">選択してください</option>
      <?php foreach ($set['categories'] as $category): ?>
        <option value="<?= $category ?>"><?= $category ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <?php foreach ($inputs as $key => [$en, $ja, $inputType, $example]): ?>
    <div class="contact_field">
      <label for="<?= "$type-$key" ?>">
        <span class="contact_field_en"><?= $en ?></span>
        <span class="contact_field_ja"><?= $ja ?></span>
      </label>
      <input type="<?= $inputType ?>" id="<?= "$type-$key" ?>" name="<?= $key ?>" placeholder="<?= $example ?>" required>
    </div>
  <?php endforeach; ?>

  <div class="contact_field">
    <label for="<?= $type ?>-message">
      <span class="contact_field_en">MESSAGE</span>
      <span class="contact_field_ja">メッセージ</span>
    </label>
    <textarea id="<?= $type ?>-message" name="message" rows="5" placeholder="<?= $set['message'] ?>" required></textarea>
  </div>

  <label class="contact_field contact_field_agree">
    <input type="checkbox" name="agree" value="1" required>
    <span><a href="#">プライバシーポリシー</a>に同意する</span>
  </label>

  <button type="submit" class="btn-next" disabled>
    <span class="btn-next_inner">
      <?php $arrow_class = 'arrow-l'; include $dir . 'assets/php/components/icon-arrow.php'; ?>
      CONFIRM
      <?php $arrow_class = 'arrow-r'; include $dir . 'assets/php/components/icon-arrow.php'; ?>
    </span>
  </button>
</form>