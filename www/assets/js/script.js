const BP_PC = 1024;

// GSAPプラグインの登録(全ページ共通、最初に1回だけ)
if (window.gsap) {
  gsap.registerPlugin(...[window.ScrollTrigger, window.ScrambleTextPlugin].filter(Boolean));
}

// 動きを減らす設定かどうか(reduceMotion.matches で、そのときの最新の値が取れる)
const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)');

// GSAP と、指定したプラグインが読み込まれているか
// 使い方: canUse('ScrollTrigger') / canUse('ScrollTrigger', 'ScrambleTextPlugin')
const canUse = (...plugins) => window.gsap && plugins.every((name) => window[name]);

// ======== COMMON ========

// SPだけ、指定した要素の先頭までスクロールする（ヘッダー分の余白は、CSSの scroll-margin-top）
function scrollToOnSp(el) {
  if (matchMedia(`(min-width: ${BP_PC}px)`).matches) return;
  el.scrollIntoView({ behavior: reduceMotion.matches ? 'auto' : 'smooth', block: 'start' });
}

// ヘッダーのwidthを計算
function initHeaderSide() {  // PC時の左ヘッダー右端位置を測り、CSS変数 --header-w に反映する
  // 基準になるヘッダー要素を取得（無ければ以降の処理は行わない）
  const header = document.querySelector('.header');
  if (!header) return;

  // 現在の画面幅とヘッダー位置から --header-w を更新する内部関数
  const set = () => {
    // PCブレイクポイント（1024px以上）かどうかを判定
    const isPc = matchMedia(`(min-width: ${BP_PC}px)`).matches;
    // PCならヘッダーの右端座標（小数点丸め）、SP等は 0 にする
    const w = isPc ? Math.round(header.getBoundingClientRect().right) : 0;
    // ページ全体（:root / html）のCSS変数へ書き込む
    document.documentElement.style.setProperty('--header-w', `${w}px`);
  };

  // 初回描画時に1回実行して初期値を確定させる
  set();
  // .header 自体のサイズ変化を監視し、変わったら再計算する（下層ページの読み込み差対策）
  new ResizeObserver(set).observe(header);
  // ウィンドウリサイズ時にも再計算する（スクロール阻害を防ぐため passive 指定）
  addEventListener('resize', set, { passive: true });
  // Webフォント読み込み完了後にも再計算し、文字幅確定によるズレを直す
  document.fonts?.ready.then(set);
}

// 枠 日付時刻取得
function initClock() {
  const dateEl = document.querySelector('#js-date');
  const timeEl = document.querySelector('#js-time');
  if (!dateEl || !timeEl) return; // || = OR　表示先の要素がどちらかでも無ければ終了

  const days = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];
  const pad = (n) => String(n).padStart(2, '0');  // 9 時や 5 秒のように1桁の数字を 09 05 に揃える

  const update = () => {
    const d = new Date();   // 今の日時
    dateEl.textContent = `${d.getFullYear()}.${pad(d.getMonth() + 1)}.${pad(d.getDate())} ${days[d.getDay()]}`;
    timeEl.textContent = `${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;
  }

  update();                       // 読み込み直後に1回すぐ表示
  setInterval(update, 1000); // 以降1秒ごとに更新
}

// シャッフルテキスト
function scrambleIn(links, delay = 0) {
  // GSAPかプラグインが無い、または対象のリンクが0個、または動きを減らす設定ならなら何もしない
  if (!canUse('ScrambleTextPlugin') || !links.length || reduceMotion.matches) return;

  // forEach → 配列の中身を1個ずつ取り出して処理する
  // スクランブル中も、読み上げ用の名前は元の文字にしておく
  links.forEach((a) => a.setAttribute('aria-label', a.textContent.trim()));

  // fromTo(対象, 開始の状態, 終了の状態)
  gsap.fromTo(links,
    { autoAlpha: 0 },   // 最初は非表示
    {
      autoAlpha: 1,
      duration: 0.8,
      delay,
      stagger: 0.08,    // 1つずつ時間差で出す
      ease: 'none',
      scrambleText: {
        text: '{original}',  // 元の文字に確定する
        chars: '!<>-_\\/[]{}—=+*^?#_',
        speed: 0.6,
        revealDelay: 0.2,    // 先頭から確定するまでの待ち
      },
    });
}

// ハンバーガーメニュー
function initMenu() {
  const btn = document.querySelector('#js-menu-btn');
  const panel = document.querySelector('#js-menu-panel');
  if (!btn || !panel) return;
  const label = btn.querySelector('span');

  btn.setAttribute('aria-controls', panel.id);  // 「このボタンはこのパネルを操作する」ことを支援技術に伝える

  let scrambled = !document.querySelector('.hero'); // トップ以外は最初から「済み」扱い

  // 開閉
  const setMenu = (open) => {  // 引数open → trueなら開く、falseなら閉じる関数
    // el.classList.toggle('x', true/false) → trueならクラスを付ける、falseなら外す
    btn.classList.toggle('is-active', open);
    panel.classList.toggle('is-open', open);
    btn.setAttribute('aria-expanded', open);  // aria-expanded →「開いているか」を支援技術に伝える
    label.textContent = open ? 'close' : 'menu';

    // 初めて開いた時だけ、ナビをスクランブルで出す
    if (open && !scrambled) { // && = AND　開く時、かつ、まだスクランブルしていない時
      scrambled = true;
      scrambleIn([...panel.querySelectorAll('.menu_nav a')], 0.15);
    }
  }

  setMenu(false);   // 最初は閉じた状態にする
  // ボタンクリックで開閉する
  btn.addEventListener('click', () => setMenu(!panel.classList.contains('is-open')));
  // Escキーで閉じる
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') setMenu(false);   // === = 完全に等しいか
  });
}

// セクション見出しアニメーション
function initSectionHead() {
  if (!canUse('ScrollTrigger', 'ScrambleTextPlugin') || reduceMotion.matches) return; // 動きを減らす設定では、演出せずそのまま表示する

  document.querySelectorAll('.section-head').forEach((head) => {
    const group = head.querySelector('hgroup'); // 中央部分
    const en = head.querySelector('h2');        // 英語見出し
    const jp = head.querySelector('p');         // 日本語見出し
    if (!group || !en || !jp) return;

    gsap.set(en, { autoAlpha: 0 });

    gsap.timeline({
      scrollTrigger: {
        trigger: head,
        start: 'top 90%'
      },
      defaults: {
        duration: 0.5,
        ease: 'power3.inOut'
      },
      onComplete: () => ScrollTrigger.refresh(),    // 見出しが開き終わったら発火位置を測り直す
    })
      .from(group, {
        height: 0,
        clearProps: 'height'
      })
      .from(group, {
        width: 0,
        paddingLeft: 0,
        paddingRight: 0,
        clearProps: 'width,paddingLeft,paddingRight'
      })
      .from(jp, {
        clipPath: 'inset(0% 50% 0% 50%)',
        clearProps: 'clipPath'
      }, '<')
      .add(() => scrambleIn([en]));
  });
}

// コンタクトバナー・ライブアーカイブ シャッフルテキスト
function initHeadingScramble() {  // contact-banner h2 と live a のシャッフル
  if (!canUse('ScrollTrigger', 'ScrambleTextPlugin') || reduceMotion.matches) return;

  document.querySelectorAll('.contact-banner h2, .live_link_label').forEach((el) => {
    gsap.set(el, { autoAlpha: 0 });   // 発火前は隠しておく

    ScrollTrigger.create({
      trigger: el,
      start: 'top 90%',
      once: true,
      onEnter: () => scrambleIn([el]),
    });
  });
}

// ライブアーカイブ パララックス
function initParallax() {
  if (!canUse('ScrollTrigger') || reduceMotion.matches) return;

  document.querySelectorAll('.live_video').forEach((box) => {
    gsap.fromTo(box.querySelectorAll('img, video'),
      { yPercent: -24 },   // 自分の高さに対する割合での縦移動
      {
        yPercent: 24, ease: 'none',
        scrollTrigger: { trigger: box, start: 'top bottom', end: 'bottom top', scrub: true }
      });
  });
}

// コンタクトバナー フェードイン
function initContactBanner() {
  if (!canUse('ScrollTrigger') || reduceMotion.matches) return;
  if (!document.querySelector('.contact-banner a')) return;

  gsap.from('.contact-banner a', {
    y: 40,
    autoAlpha: 0,
    duration: .6,
    ease: 'power3.inOut',
    scrollTrigger: {
      trigger: '.contact-banner a',
      start: 'top 80%',
      once: true,
    },
  });
}

// ======== TOPページ ========

// ローディング画面
function initLoading() {
  const loading = document.querySelector('.loading');
  if (!loading) return;

  if (!window.gsap || reduceMotion.matches) {
    loading.remove();
    return;
  }

  const num = loading.querySelector('.loading_num');
  const state = { p: 0 };

  gsap.timeline({ onComplete: () => loading.remove() })
    // 数値を0→100にする
    .to(state, {
      p: 100,
      duration: 2,
      onUpdate: () => { num.textContent = `${Math.round(state.p)}%`; },
    })
    // 同時にバーを伸ばす
    .from('.loading_bar span', {
      scaleX: 0, duration: 2
    }, 0)
    // 数値とバーを消す
    .to('.loading_num, .loading_bar', {
      autoAlpha: 0,
      duration: .3
    })
    // 上下に開く
    .to('.loading_shade.is-top', {
      yPercent: -100,
      duration: .9,
      ease: 'power4.inOut'
    })
    .to('.loading_shade.is-bottom', {
      yPercent: 100,
      duration: .9,
      ease: 'power4.inOut'
    }, '<');
}

// ヒーロー動画縮小
function initHero() {
  const hero = document.querySelector('.hero');
  // ヒーローまたはGSAPが無ければ、is-first-view を外して終了
  if (!hero) {
    document.body.classList.remove('is-first-view');
    return;
  }

  const video = hero.querySelector('.hero_video');
  const inner = hero.querySelector('.hero_inner');

  // ① PC/SP動画の出し分け
  const mq = matchMedia(`(min-width: ${BP_PC}px)`);
  const switchVideo = () => {
    video.querySelectorAll('video').forEach((v) => {
      const isShown = v.classList.contains(mq.matches ? 'pc-only' : 'sp-only');
      if (isShown) v.play().catch(() => { });
      else v.pause();
    });
  };
  switchVideo();
  mq.addEventListener('change', switchVideo);

  // GSAPが無い、または動きを減らす設定なら、縮小演出はしない
  if (!canUse('ScrollTrigger') || reduceMotion.matches) {
    document.body.classList.remove('is-first-view');
    return;
  }

  // ② 縮小のゴール（CSS本来のサイズ・余白を測る）

  // 測り方
  // 1. 今の style を saved に保存する
  // 2. style を空にして、CSS本来のサイズを測る
  // 3. 保存した style を元に戻す(最後の [a, b] = saved は分割代入で、配列の中身を2つの変数に一度に入れる書き方)
  // 4. 測った値を返す
  const measure = () => {
    const saved = [video.style.cssText, inner.style.cssText]; // style属性を一度空にしてCSSの値を測り、元に戻す
    video.style.cssText = inner.style.cssText = '';
    const cs = getComputedStyle(inner);
    const v = {
      width: video.offsetWidth,
      height: video.offsetHeight,
      padTop: parseFloat(cs.paddingTop),
      padLeft: parseFloat(cs.paddingLeft),
      padRight: parseFloat(cs.paddingRight),
    };
    [video.style.cssText, inner.style.cssText] = saved;
    return v;
  };

  // 縮小の進捗40%までは body に is-first-view を付ける（ロゴ・フレーム・メニューの切り替え用）
  const toggleFv = (self) => {
    const isFv = self.progress < 0.4;   // self.progress → ScrollTrigger が渡してくる進捗(0〜1)
    document.body.classList.toggle('is-first-view', isFv);
  }

  // ③ スクロールに合わせて「全画面 → 本来のサイズ」へ縮小
  gsap.timeline({
    defaults: { ease: 'none' },
    scrollTrigger: {
      trigger: hero,
      start: 'top top',           // 要素の上端が画面の上端に来たら開始
      end: '+=150%',              // 画面の高さの1.5倍ぶんスクロールしたら終了
      pin: true,                  // その間、要素を画面に固定する
      scrub: true,
      refreshPriority: 1,         // ほかより先に位置を計算する（pinを最優先）
      invalidateOnRefresh: true,  // リサイズ時に値を計算し直す
      onUpdate: toggleFv,         // スクロール中と再計測時に toggleFv を実行
      onRefresh: toggleFv,
    },
  })
    // 動画：画面いっぱい → 本来のサイズ
    .fromTo(video,
      { width: () => document.documentElement.clientWidth, height: () => innerHeight, maxHeight: () => innerHeight },
      { width: () => measure().width, height: () => measure().height, maxHeight: () => measure().height }, 0)
    // 余白：0 → 本来の値（動画と同時に動く）
    .fromTo(inner,
      { paddingTop: 0, paddingLeft: 0, paddingRight: 0 },
      { paddingTop: () => measure().padTop, paddingLeft: () => measure().padLeft, paddingRight: () => measure().padRight }, 0);
}

// コンセプト スクロールアニメーション
function initConcept() {
  if (!canUse('ScrollTrigger') || reduceMotion.matches || !document.querySelector('.concept')) return;

  gsap.timeline({
    scrollTrigger: {
      trigger: '.concept',
      start: 'top 70%',         // 要素の上端が画面の70%の位置に到達
      end: 'center center',     // 要素の中央が画面中央に到達
      scrub: 1,                 // スクロール位置とアニメーションの進捗を同期
    },
  })
    .from('.concept_light', {
      scale: 0,
      x: '-150%',
      autoAlpha: 0,
      duration: 1
    })
    .from('.concept h2, .concept_text', {
      autoAlpha: 0,
      stagger: .2,                // 0.2秒ずつ実行
      duration: .5
    }, 0.5)                       // タイムラインの先頭から0.5の位置で開始
}

// ページ送り
function initTopMember() {
  const cards = document.querySelectorAll('.member_list > li');
  const prev = document.querySelector('#js-member-prev');
  const next = document.querySelector('#js-member-next');
  if (!cards.length || !prev || !next) return;

  let current = 0;  // 今一番上のカードの番号

  const show = (i) => {
    current = (i + cards.length) % cards.length; // 端まで来たら反対側へ
    cards.forEach((card, n) => {
      // 今のカードからの距離（0=表示中、1=次、2=その次…）
      const distance = (n - current + cards.length) % cards.length;  // 一番上からの距離
      // 距離が近いほど上に重ねる（表示中が4、次が3、その次が2、最後が1）
      card.style.zIndex = cards.length - distance;
      card.classList.toggle('is-active', distance === 0);   // 距離0のカードだけ is-active が付く
    });
  };

  // 最初は0番目を表示し、ボタンで前後に切り替え
  show(0);
  prev.addEventListener('click', () => show(current - 1));
  next.addEventListener('click', () => show(current + 1));
}

// ======== ABOUTページ ========

// タブ・パネル切り替え
function initMemberTabs() {
  const tabs = document.querySelectorAll('.member_tabs_btn');
  const panels = document.querySelectorAll('.member_panel');
  const card = document.querySelector('.member_panels');
  if (!card || !tabs.length || tabs.length !== panels.length) return;

  const select = (index, animate) => {
    if (animate && tabs[index].classList.contains('is-active')) return;  // 今のタブは何もしない
    tabs.forEach((tab, i) => {
      tab.classList.toggle('is-active', i === index);
      tab.setAttribute('aria-pressed', i === index);
    });
    panels.forEach((panel, i) => panel.classList.toggle('is-active', i === index));

    if (!animate) return;

    // SPだけ、切り替えたらカードの先頭に戻す
    scrollToOnSp(card);

    if (canUse() && !reduceMotion.matches) {
      const panel = panels[index];
      const img = panel.querySelector('.member_panel_img');

      // 途中で切り替えたときのために、前回のアニメ跡をリセットしてから始める
      gsap.set([panel, img], { clearProps: 'transform,opacity,visibility' });

      // 中身：フェードイン
      gsap.from(panel, {
        autoAlpha: 0,
        y: 8,
        duration: .4,
        clearProps: 'transform,opacity,visibility'
      });
      // 画像：回転
      gsap.from(img, {
        rotation: 0,
        duration: .6,
        ease: 'power3.out',
        clearProps: 'transform'
      });
    }
  };

  tabs.forEach((tab, i) => tab.addEventListener('click', () => select(i, true)));
  select(0);
}

// Swiper設定
function initSounds() {
  const box = document.querySelector('.sounds_content');
  const list = box?.querySelector('.swiper-wrapper');
  const pager = box?.querySelector('.sounds_pagination');
  if (!list || !pager || !window.Swiper) return;

  // 4枚だけだとループが足りないので、JSでコピーして12枚にする（点は元の枚数ぶん）
  const originals = [...list.children];
  const count = originals.length;
  for (let i = 0; i < 2; i++) {
    originals.forEach((li) => list.append(li.cloneNode(true)));
  }

  const swiper = new Swiper('#js-sounds', {
    slidesPerView: 'auto',
    centeredSlides: true, // アクティブなスライドをコンテナの中央に配置する
    loop: true,
    loopAdditionalSlides: 4,
    autoplay: reduceMotion.matches ? false : { // 動きを減らす設定の人には自動再生しない
      delay: 4000,
      disableOnInteraction: false // クリック・スワイプ後も自動再生を継続
    },
    spaceBetween: '-20%', // スライドの間隔
    breakpoints: {
      1024: { spaceBetween: '-10%' },
    },
    slideToClickedSlide: true,
    speed: 600,
  });

  // 再生中は自動切り替えを止めて、止まったら再開する
    box.addEventListener('play', () => {
    box.classList.add('is-playing');
    swiper.autoplay?.stop();
  }, true);
  box.addEventListener('pause', () => {
    box.classList.remove('is-playing');
    if (!reduceMotion.matches) swiper.autoplay?.start();
  }, true);

  // 真ん中の動画だけ、クリックで再生・停止
  box.addEventListener('click', (e) => {
    const video = e.target.closest('video');
    if (!video || !video.closest('.swiper-slide-active')) return;
    video.paused ? video.play() : video.pause();
  });

  // ページネーション作成
  const dots = Array.from({ length: count }, (_, i) => {
    const dot = document.createElement('button');
    dot.type = 'button';
    dot.setAttribute('aria-label', `${i + 1}本目の動画へ`);
    dot.addEventListener('click', () => swiper.slideToLoop(i));
    pager.append(dot);
    return dot;
  });

  const update = () => {
    dots.forEach((dot, i) => dot.classList.toggle('is-active', i === swiper.realIndex % count));
    box.querySelectorAll('video').forEach((v) => v.pause());
  };
  swiper.on('slideChange', update);
  update();
}

// 活動史ページ切り替え
function initHistory() {
  const area = document.querySelector('.history .section-content');
  const years = document.querySelectorAll('.history_item'); // 0番目が一番新しい年
  const prev = document.querySelector('#js-history-prev');
  const next = document.querySelector('#js-history-next');
  if (!years.length || !prev || !next) return;

  let current = 0;

  const show = (index) => {
    years.forEach((li, i) => li.classList.toggle('is-active', i === index));

    if (index !== current) {
      scrollToOnSp(area);   // ← 追加（最初の表示では動かさない）

      if (canUse() && !reduceMotion.matches) {
        gsap.from(years[index].children, {
          autoAlpha: 0,
          duration: .4,
          clearProps: 'opacity,visibility'
        });
      }
    }

    current = index;
    prev.disabled = current === 0;                    // 一番新しい年では「前へ」を押せない
    next.disabled = current === years.length - 1;     // 一番古い年では「次へ」を押せない
  };

  prev.addEventListener('click', () => show(current - 1));   // 前へ → 新しい年
  next.addEventListener('click', () => show(current + 1));   // 次へ → 古い年
  show(0);
}

// ======== ACTIVITYページ ========
function initViewMore() {   // viewmore：隠れている記事をすべて表示して、ボタンを消す
  document.querySelectorAll('.view-more').forEach((btn) => {
    btn.addEventListener('click', () => {
      btn.closest('section').querySelectorAll('.activity_list > li[hidden]').forEach((li) => li.hidden = false);
      btn.remove();
      window.ScrollTrigger?.refresh(); // 高さが変わるので発火位置を測り直す
    });
  });
}

// ======== CONTACTページ ========

// タブ切り替え
function initContactTabs() {
  const tabs = document.querySelectorAll('.contact_tabs_btn');
  const forms = document.querySelectorAll('.contact_form');

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      // btn === tab → このボタンが押されたボタンか調べる
      // setAttribute → ↑の答えをボタンに書き込み
      tabs.forEach((btn) => {
        btn.setAttribute('aria-pressed', btn === tab);
        btn.classList.toggle('is-active', btn === tab);
      });
      // .hidden = ... → true なら隠し、false なら表示、!== → 同じではない
      forms.forEach((form) => form.hidden = form.id !== 'form-' + tab.dataset.tabs);
    });
  });
}

// プライバシーポリシーに同意する
function initContactAgree() {
  document.querySelectorAll('.contact_form').forEach((form) => {
    const agree = form.querySelector('.contact_field_agree input');
    const submitBtn = form.querySelector('.btn-next');

    agree.addEventListener('change', () => {
      submitBtn.disabled = !agree.checked;
    });
  });
}

// ====== 実行 ======
document.addEventListener('DOMContentLoaded', () => {
  initLoading();

  // 全ページ共通
  initHeaderSide();
  initClock();
  initMenu();
  initSectionHead();
  initHeadingScramble();
  initParallax();
  initContactBanner();

  // TOPページ
  initHero();
  initConcept();
  initTopMember();

  // ABOUTページ
  initMemberTabs();
  initSounds();
  initHistory();

  // ACTIVITYページ
  initViewMore();

  // CONTACTページ
  initContactTabs();
  initContactAgree();
});