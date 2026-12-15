/* Typecho-Butterfly-Miku — interactions.
 * Loaded once from includes/miku_stage.php, outside the PJAX containers,
 * so every listener here is bound exactly once and survives page switches. */
(() => {
  if (window.__mikuInit) return;
  window.__mikuInit = true;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  const readSetting = (key, fallback) => {
    try {
      const value = localStorage.getItem(key);
      return value === null ? fallback : value;
    } catch (e) {
      return fallback;
    }
  };
  const flagOff = (flag) => (document.documentElement.getAttribute('data-miku-off') || '').split(' ').includes(flag);

  /* Reading progress bar and hero fade-out, one rAF-throttled scroll handler. */
  const progressBar = document.getElementById('miku-stage-progress');
  let ticking = false;

  const update = () => {
    ticking = false;
    const y = window.scrollY;
    const max = document.documentElement.scrollHeight - window.innerHeight;
    const progress = max > 0 ? Math.min(1, Math.max(0, y / max)) : 0;
    if (progressBar) progressBar.style.transform = 'scaleX(' + progress.toFixed(4) + ')';
    const corner = document.getElementById('rightside');
    if (corner) corner.style.setProperty('--miku-p', progress.toFixed(3));

    const hero = document.querySelector('#page-header.full_page');
    if (hero) {
      const height = hero.offsetHeight || window.innerHeight;
      const ratio = Math.min(1, Math.max(0, y / height));
      hero.style.setProperty('--hero-dim', (ratio * 0.62).toFixed(3));
      hero.style.setProperty('--hero-fade', Math.max(0, 1 - ratio * 2.2).toFixed(3));
      hero.classList.toggle('is-leaving', ratio > 0.45);
    }
  };

  const requestUpdate = () => {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(update);
  };

  window.addEventListener('scroll', requestUpdate, { passive: true });
  window.addEventListener('resize', requestUpdate, { passive: true });
  document.addEventListener('pjax:complete', requestUpdate);
  update();

  /* Click sparks. Off when the visitor prefers reduced motion or has switched them off. */
  document.addEventListener('click', (e) => {
    const switchedOff = (document.documentElement.getAttribute('data-miku-off') || '').split(' ');
    if (reduceMotion.matches || switchedOff.indexOf('spark') !== -1 || readSetting('miku_stage_spark', 'on') === 'off') return;
    for (let i = 0; i < 4; i++) {
      const spark = document.createElement('span');
      spark.className = 'miku-stage-spark' + (i === 3 ? ' is-accent' : '');
      const angle = (Math.PI / 2) * i + (Math.random() * 0.5 - 0.25);
      const distance = 18 + Math.random() * 18;
      spark.style.left = e.clientX + 'px';
      spark.style.top = e.clientY + 'px';
      spark.style.setProperty('--dx', (Math.cos(angle) * distance).toFixed(1) + 'px');
      spark.style.setProperty('--dy', (Math.sin(angle) * distance).toFixed(1) + 'px');
      document.body.appendChild(spark);
      setTimeout(() => spark.remove(), 560);
    }
  });

  /* Tags take a VOCALOID character colour. Names that mention a character get
   * that character; any other tag gets a stable colour from a hash of its name,
   * so one tag has the same colour on every page. */
  const VC = ['miku', 'rin', 'len', 'luka', 'kaito', 'meiko'];
  const VC_NAMES = [
    [/初音|ミク|miku/i, 'miku'],
    [/鏡音リン|镜音铃|kagamine\s*rin/i, 'rin'],
    [/鏡音レン|镜音连|kagamine\s*len/i, 'len'],
    [/巡音|ルカ|luka/i, 'luka'],
    [/kaito|カイト/i, 'kaito'],
    [/meiko|メイコ/i, 'meiko']
  ];
  const vcFor = (name) => {
    for (const [re, key] of VC_NAMES) if (re.test(name)) return key;
    let h = 0x811c9dc5; /* FNV-1a over the UTF-8 bytes */
    for (const b of new TextEncoder().encode(name)) h = Math.imul(h ^ b, 0x01000193) >>> 0;
    return VC[h % VC.length];
  };
  const paintTags = () => {
    document.querySelectorAll('.tag-cloud-list a, #aside-content .card-tag-cloud a, .post-meta__tags').forEach((a) => {
      const name = (a.textContent || '').trim();
      if (name) a.setAttribute('data-vc', vcFor(name));
    });
    /* Commenters get a penlight colour from their nickname: the same name is always the same colour. */
    document.querySelectorAll('#comments .comment-author').forEach((box) => {
      const nick = box.querySelector('.vnick');
      const name = nick ? nick.textContent.trim() : '';
      if (name) box.setAttribute('data-vc', vcFor(name));
    });
  };

  let toastTimer = 0;
  const showToast = (text) => {
    document.querySelectorAll('.miku-toast').forEach((n) => n.remove());
    clearTimeout(toastTimer);
    const toast = document.createElement('div');
    toast.className = 'miku-toast';
    toast.setAttribute('role', 'status');
    toast.textContent = text;
    document.body.appendChild(toast);
    toastTimer = setTimeout(() => toast.remove(), 3300);
  };

  /* Shared with the on-demand modules (miku-fun, miku-oshi, miku-cut, …). */
  /* 颜色平滑过渡：给不支持视图过渡的浏览器用，换色前后 0.45 秒内所有颜色走过渡 */
  let fadeTimer = 0;
  const colorFade = (fn) => {
    const root = document.documentElement;
    root.classList.add('miku-colorfade');
    fn();
    clearTimeout(fadeTimer);
    fadeTimer = setTimeout(() => root.classList.remove('miku-colorfade'), 450);
  };

  window.miku = { reduceMotion, readSetting, flagOff, vcFor, showToast, colorFade };

  /* Seasonal skin: the head script sets <html data-season>; add the falling layer and a hero badge. */
  if (!document.getElementById('miku-season')) {
    const layer = document.createElement('div');
    layer.id = 'miku-season';
    layer.setAttribute('aria-hidden', 'true');
    layer.innerHTML = '<i></i><i></i><i></i><i></i>'; /* summer fireworks / autumn shooting stars */
    document.body.appendChild(layer);
  }
  const seasonHero = () => {
    const season = document.documentElement.getAttribute('data-season');
    const info = document.querySelector('#page-header.full_page #site-info');
    if (!season || !info || info.querySelector('.miku-season-badge')) return;
    const badge = document.createElement('div');
    badge.className = 'miku-season-badge';
    const b = document.createElement('b');
    const [mark, text] = {
      snow: ['❄', 'SNOW SEASON · 雪'],
      sakura: ['✿', 'SAKURA SEASON · 桜'],
      summer: ['✺', 'SUMMER FES · 夏祭り'],
      autumn: ['☾', 'NIGHT SKY · 夜空']
    }[season] || ['✦', ''];
    b.textContent = mark;
    b.setAttribute('aria-hidden', 'true');
    badge.append(b, text);
    info.prepend(badge);
  };

  /* 手机浏览器地址栏的颜色：日间用主色（跟应援色走），夜间用夜空蓝。
   * js/main.js 切日夜时会写一次固定的颜色，这里在它之后改回来。 */
  const bar = document.querySelector('meta[name="theme-color"]');
  const syncBar = () => {
    if (!bar) return;
    const dark = document.documentElement.getAttribute('data-theme') === 'dark';
    const color = dark ? '#000821' : getComputedStyle(document.documentElement).getPropertyValue('--miku-teal').trim();
    if (color && bar.getAttribute('content') !== color) bar.setAttribute('content', color);
  };
  syncBar();
  new MutationObserver(syncBar).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme', 'data-oshi'] });
  if (bar) new MutationObserver(syncBar).observe(bar, { attributes: true, attributeFilter: ['content'] });

  const onPage = () => { paintTags(); seasonHero(); };
  onPage();
  document.addEventListener('pjax:complete', onPage);

  /* 只有图标的链接补上名字，读屏软件不再只念「链接」 */
  const SHARE = { weibo: '分享到微博', qq: '分享到 QQ', qzone: '分享到 QQ 空间', wechat: '分享到微信', douban: '分享到豆瓣', twitter: '分享到 Twitter', facebook: '分享到 Facebook', linkedin: '分享到 LinkedIn', google: '分享到 Google' };
  const nameIcons = () => {
    document.querySelectorAll('a.extend.next:not([aria-label])').forEach((a) => a.setAttribute('aria-label', '下一页'));
    document.querySelectorAll('a.extend.prev:not([aria-label])').forEach((a) => a.setAttribute('aria-label', '上一页'));
    document.querySelectorAll('.social-share-icon:not([aria-label])').forEach((a) => {
      const k = Object.keys(SHARE).find((n) => a.classList.contains('icon-' + n));
      if (k) { a.setAttribute('aria-label', SHARE[k]); if (!a.title) a.title = SHARE[k]; }
    });
  };
  nameIcons();
  window.addEventListener('load', nameIcons, { once: true }); /* 分享按钮是 social-share.js 在 load 时生成的 */
  document.addEventListener('pjax:complete', () => setTimeout(nameIcons, 300));

  /* 出勤表在窄屏上横向滚动：一开始就停在最近的一周 */
  const stageLogEnd = () => document.querySelectorAll('.miku-stagelog-scroll').forEach((el) => { el.scrollLeft = el.scrollWidth; });
  stageLogEnd();
  document.addEventListener('pjax:complete', stageLogEnd);

  /* ---------- 切页转场：轻量（默认）----------
   * 切页时旧内容 0.15 秒淡出，新内容淡入上浮（css/miku.css「轻量动效」）。只加减 <html> 上的两个 class。 */
  {
    const root = document.documentElement;
    const light = () => root.getAttribute('data-miku-transition') === 'light' && !reduceMotion.matches;
    let timer = 0;
    document.addEventListener('pjax:send', () => {
      if (!light()) return;
      clearTimeout(timer);
      root.classList.remove('miku-entering');
      root.classList.add('miku-leaving');
    });
    const enter = () => {
      if (!root.classList.contains('miku-leaving')) return;
      root.classList.remove('miku-leaving');
      void root.offsetWidth; /* restart the entrance animation */
      root.classList.add('miku-entering');
      timer = setTimeout(() => root.classList.remove('miku-entering'), 900);
    };
    document.addEventListener('pjax:complete', enter);
    document.addEventListener('pjax:error', enter);
  }

  /* ---------- 滚动浮现 ----------
   * 屏幕以下的卡片先藏起来，第一次滚进视野时淡入上浮，播完就把 class 去掉，不留 transform。 */
  if ('IntersectionObserver' in window) {
    const REVEAL = '#recent-posts > .recent-post-item, #aside-content .card-widget, .article-sort-item, .category-lists li, .flink-list > *';
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        io.unobserve(el);
        el.classList.add('is-in');
        setTimeout(() => el.classList.remove('miku-reveal', 'is-in'), 700);
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    const scan = () => {
      if (flagOff('reveal') || reduceMotion.matches) return;
      const fold = window.innerHeight;
      document.querySelectorAll(REVEAL).forEach((el) => {
        if (el.dataset.mikuSeen) return;
        el.dataset.mikuSeen = '1';
        if (el.getBoundingClientRect().top < fold) return; /* already on screen: leave it alone */
        el.classList.add('miku-reveal');
        io.observe(el);
      });
    };
    /* measure only after load: while the page is still parsing, the layout above the fold is not final */
    if (document.readyState === 'complete') scan(); else window.addEventListener('load', scan, { once: true });
    document.addEventListener('pjax:complete', () => requestAnimationFrame(scan));
  }

  /* ---------- 按时间切日夜（后台「跟随系统且按时间自动深色」）----------
   * 页面开着时每分钟看一次：到了深色时段（或系统变成深色）就平滑切到夜间并提示开演；
   * 访客手动切换过（js/main.js 记 2 天）就不动。 */
  if (window.mikuAutoTheme) {
    const check = (quiet) => {
      if (document.hidden || window.saveToLocal.get('theme') !== undefined) return;
      const dark = window.mikuAutoTheme();
      if (dark === (document.documentElement.getAttribute('data-theme') === 'dark')) return;
      const go = () => (dark ? window.activateDarkMode() : window.activateLightMode());
      if (reduceMotion.matches) go(); else colorFade(go);
      if (!quiet) showToast(dark ? '夜のライブ、開演 ✦' : '昼の企画展、開場 ✦');
    };
    setInterval(() => check(false), 60000);
    document.addEventListener('visibilitychange', () => check(false));
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => check(true));
  }

  /* ---------- 日夜切换动画 ----------
   * 截住日夜按钮的点击，在浏览器自带的视图过渡里再点一次，让 js/main.js 照常切换；
   * 新配色从按钮位置圆形扩散开。不支持视图过渡的浏览器什么都不改。 */
  {
    let passing = false;
    document.addEventListener('click', (e) => {
      const btn = e.target.closest && e.target.closest('#darkmode');
      if (!btn || passing || flagOff('themefx') || reduceMotion.matches) return;
      if (!document.startViewTransition) {
        /* 不支持视图过渡：让 js/main.js 照常切换，颜色在 0.4 秒内过渡 */
        colorFade(() => {});
        return;
      }
      e.stopPropagation();
      const r = btn.getBoundingClientRect();
      const x = r.left + r.width / 2;
      const y = r.top + r.height / 2;
      const radius = Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y));
      const root = document.documentElement;
      root.classList.add('miku-themefx');
      const vt = document.startViewTransition(() => {
        passing = true;
        try { btn.click(); } finally { passing = false; }
      });
      vt.ready.then(() => {
        root.animate(
          { clipPath: ['circle(0px at ' + x + 'px ' + y + 'px)', 'circle(' + radius + 'px at ' + x + 'px ' + y + 'px)'] },
          { duration: 500, easing: 'cubic-bezier(0.4, 0, 0.2, 1)', pseudoElement: '::view-transition-new(root)' }
        );
      }).catch(() => {});
      vt.finished.finally(() => root.classList.remove('miku-themefx'));
    }, true);
  }
})();
