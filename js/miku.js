/* Typecho-Butterfly-Miku — interactions.
 * Loaded once from includes/miku_stage.php, outside the PJAX containers,
 * so every listener here is bound exactly once and survives page switches. */
(() => {
  if (window.__mikuInit) return;
  window.__mikuInit = true;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  /* Theme colours for Mermaid and Chart.js, read from the CSS tokens so day and
   * night follow css/miku.css. includes/mermaid.php and includes/chartjs.php call these. */
  const token = (name) => getComputedStyle(document.documentElement).getPropertyValue(name).trim();
  const PALETTE = ['--vc-miku', '--vc-luka', '--vc-rin', '--vc-kaito', '--vc-meiko', '--vc-len'];
  const alpha = (hex, a) => {
    const m = /^#?([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/i.exec(hex);
    return m ? 'rgba(' + parseInt(m[1], 16) + ', ' + parseInt(m[2], 16) + ', ' + parseInt(m[3], 16) + ', ' + a + ')' : hex;
  };

  window.mikuMermaidTheme = (isDark) => ({
    theme: 'base',
    themeVariables: Object.assign({
      darkMode: isDark,
      fontFamily: token('--miku-font-body'),
      fontSize: '15px',
      primaryTextColor: token('--miku-ink-strong'),
      textColor: token('--miku-ink-strong'),
      lineColor: token('--miku-teal-ink'),
      primaryBorderColor: token('--miku-teal'),
      secondaryBorderColor: token('--miku-pink'),
      tertiaryBorderColor: '#e0b54a',
      noteBorderColor: '#e0b54a'
    }, isDark ? {
      background: '#0c1730',
      mainBkg: '#10294a',
      primaryColor: '#10294a',
      secondaryColor: '#3a1634',
      tertiaryColor: '#2c2914',
      noteBkgColor: '#2c2914',
      noteTextColor: '#fdfdfd',
      edgeLabelBackground: '#0c1730',
      clusterBkg: '#0a1a33',
      clusterBorder: token('--miku-teal')
    } : {
      background: '#ffffff',
      mainBkg: '#e6f8f6',
      primaryColor: '#e6f8f6',
      secondaryColor: '#ffe4f1',
      tertiaryColor: '#fff4d6',
      noteBkgColor: '#fff4d6',
      noteTextColor: '#1d282d',
      edgeLabelBackground: '#ffffff',
      clusterBkg: '#f6fcfc',
      clusterBorder: token('--miku-teal')
    })
  });

  /* Chart.js: datasets that set no colour get the VOCALOID palette. */
  window.mikuChartTheme = (Chart, isDark) => {
    window.__mikuChartPalette = PALETTE.map(token);
    window.__mikuChartSurface = token('--miku-surface');
    Chart.defaults.color = token('--miku-ink');
    Chart.defaults.borderColor = isDark ? 'rgba(47, 227, 216, 0.16)' : 'rgba(11, 127, 121, 0.14)';
    Chart.defaults.font.family = token('--miku-font-body');
    if (Chart.defaults.plugins && Chart.defaults.plugins.tooltip) {
      Object.assign(Chart.defaults.plugins.tooltip, {
        backgroundColor: isDark ? 'rgba(0, 8, 33, 0.92)' : 'rgba(29, 40, 45, 0.92)',
        borderColor: token('--miku-teal'),
        borderWidth: 1,
        cornerRadius: 10,
        padding: 10
      });
    }
    if (Chart.__mikuPalette) return;
    Chart.__mikuPalette = true;
    Chart.register({
      id: 'mikuPalette',
      beforeUpdate(chart) {
        const palette = window.__mikuChartPalette || [];
        if (!palette.length) return;
        const type = chart.config.type;
        chart.data.datasets.forEach((ds, i) => {
          const perPoint = ['pie', 'doughnut', 'polarArea'].indexOf(ds.type || type) !== -1;
          const c = palette[i % palette.length];
          if (ds.backgroundColor == null) {
            ds.backgroundColor = perPoint
              ? (ds.data || []).map((_, j) => palette[j % palette.length])
              : alpha(c, (ds.type || type) === 'line' ? 0.18 : 0.72);
          }
          if (ds.borderColor == null) ds.borderColor = perPoint ? window.__mikuChartSurface : c;
          if (ds.pointBackgroundColor == null && (ds.type || type) === 'line') ds.pointBackgroundColor = c;
          if (ds.borderRadius == null && (ds.type || type) === 'bar') ds.borderRadius = 6;
        });
      }
    });
  };

  const readSetting = (key, fallback) => {
    try {
      const value = localStorage.getItem(key);
      return value === null ? fallback : value;
    } catch (e) {
      return fallback;
    }
  };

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
  const eggsOff = () => (document.documentElement.getAttribute('data-miku-off') || '').split(' ').indexOf('egg') !== -1;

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

  /* Miku days: 3/9 and her birthday 8/31 put a badge on the home hero.
   * localStorage miku_day=39|birthday previews it on other days. */
  const mikuDay = () => {
    const d = new Date();
    const forced = readSetting('miku_day', '');
    if (forced === '39' || (d.getMonth() === 2 && d.getDate() === 9)) return ['3.9', 'ミクの日 · Thank you!'];
    if (forced === 'birthday' || (d.getMonth() === 7 && d.getDate() === 31)) return ['8.31', 'HAPPY BIRTHDAY MIKU'];
    return null;
  };
  const badgeHero = () => {
    const info = document.querySelector('#page-header.full_page #site-info');
    const day = mikuDay();
    if (!info || !day || eggsOff() || info.querySelector('.miku-day-badge')) return;
    const badge = document.createElement('div');
    badge.className = 'miku-day-badge';
    const b = document.createElement('b');
    b.textContent = day[0];
    badge.append(b, day[1]);
    info.prepend(badge);
  };

  /* Seasonal skin: the head script sets <html data-season>; add the falling layer and a hero badge. */
  if (!document.getElementById('miku-season')) {
    const layer = document.createElement('div');
    layer.id = 'miku-season';
    layer.setAttribute('aria-hidden', 'true');
    document.body.appendChild(layer);
  }
  const seasonHero = () => {
    const season = document.documentElement.getAttribute('data-season');
    const info = document.querySelector('#page-header.full_page #site-info');
    if (!season || !info || info.querySelector('.miku-season-badge')) return;
    const badge = document.createElement('div');
    badge.className = 'miku-season-badge';
    const b = document.createElement('b');
    b.textContent = season === 'snow' ? '❄' : '✿';
    badge.append(b, season === 'snow' ? 'SNOW SEASON · 雪' : 'SAKURA SEASON · 桜');
    info.prepend(badge);
  };

  const onPage = () => { paintTags(); badgeHero(); seasonHero(); };
  onPage();
  document.addEventListener('pjax:complete', onPage);

  /* NEXT LIVE: a ticket in the sidebar counting down to Miku's birthday (8/31) or a custom show.
   * The card node is built once and moved into each new sidebar after a PJAX switch. */
  const live = window.mikuLive;
  if (live) {
    const DAY = 864e5;
    const parse = (str) => {
      const m = /^(\d{4})-(\d{1,2})-(\d{1,2})(?:[ T](\d{1,2}):(\d{2}))?/.exec(str || '');
      return m ? new Date(+m[1], m[2] - 1, +m[3], +(m[4] || 0), +(m[5] || 0)) : null;
    };
    const target = () => {
      if (live.mode !== 'birthday') return parse(live.date);
      const now = new Date();
      const y = now.getFullYear();
      const t = new Date(y, 7, 31);
      return now - t >= DAY ? new Date(y + 1, 7, 31) : t;
    };
    const name = live.mode === 'birthday' ? '初音ミク HAPPY BIRTHDAY' : live.name;
    const card = document.createElement('div');
    card.className = 'card-widget miku-live';
    card.innerHTML = '<div class="item-headline"><i class="fas fa-ticket-alt"></i><span>下一场</span></div>' +
      '<div class="miku-live-name"></div><div class="miku-live-date"></div><div class="miku-live-count" aria-live="off"></div>';
    const nameEl = card.querySelector('.miku-live-name');
    if (live.url && /^(https?:\/\/|\/)/i.test(live.url)) {
      const a = document.createElement('a');
      a.href = live.url;
      a.target = '_blank';
      a.rel = 'noopener';
      a.textContent = name;
      nameEl.appendChild(a);
    } else {
      nameEl.textContent = name;
    }
    const pad = (n) => String(n).padStart(2, '0');
    const render = () => {
      const t = target();
      if (!t || isNaN(t)) { card.hidden = true; return; }
      const diff = t - Date.now();
      card.hidden = diff < -7 * DAY;
      card.querySelector('.miku-live-date').textContent = t.getFullYear() + '.' + pad(t.getMonth() + 1) + '.' + pad(t.getDate()) + ' ' +
        ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'][t.getDay()] + (t.getHours() || t.getMinutes() ? ' ' + pad(t.getHours()) + ':' + pad(t.getMinutes()) : '');
      const box = card.querySelector('.miku-live-count');
      card.classList.toggle('is-on', diff <= 0 && diff > -DAY);
      if (diff <= 0) {
        box.innerHTML = '<p class="miku-live-on">' + (diff > -DAY ? 'NOW ON STAGE ✦' : 'THANK YOU ✦') + '</p>';
        return;
      }
      const s = Math.floor(diff / 1000);
      const cells = [[Math.floor(s / 86400), 'DAYS'], [Math.floor(s / 3600) % 24, 'HRS'], [Math.floor(s / 60) % 60, 'MIN'], [s % 60, 'SEC']];
      box.innerHTML = cells.map(([v, l], i) => '<span><b>' + (i ? pad(v) : v) + '</b><small>' + l + '</small></span>').join('');
    };
    const place = () => {
      const anchor = document.querySelector('#aside-content .card-info');
      if (anchor) anchor.after(card);
    };
    render();
    place();
    document.addEventListener('pjax:complete', place);
    setInterval(() => { if (!document.hidden && card.isConnected && !card.hidden) render(); }, 1000);
  }

  /* 39: when the back-to-top percentage reads exactly 39, the button says thanks. */
  const goUp = document.getElementById('go-up');
  const percent = goUp && goUp.querySelector('.scroll-percent');
  if (percent) {
    new MutationObserver(() => {
      goUp.classList.toggle('is-39', !eggsOff() && goUp.classList.contains('show-percent') && percent.textContent.trim() === '39');
    }).observe(percent, { childList: true, characterData: true, subtree: true });
  }

  /* Typing 39 or "miku" anywhere outside a text field shows a small thank-you. */
  let typed = '';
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
  document.addEventListener('keydown', (e) => {
    if (e.ctrlKey || e.metaKey || e.altKey || e.key.length !== 1 || eggsOff()) return;
    const t = e.target;
    if (t && (t.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName))) return;
    typed = (typed + e.key.toLowerCase()).slice(-4);
    if (!/39$|miku$/.test(typed)) return;
    typed = '';
    showToast('サンキュー！ 读到这里，谢谢你 ✦');
  });

  /* Penlight colour: the visitor picks a VOCALOID and the site's main colour follows.
   * The head script in includes/header_com.php applies the saved choice before first paint. */
  const OSHI = [
    ['miku', '初音ミク', '#39c5bb'], ['rin', '鏡音リン', '#ffcc11'], ['len', '鏡音レン', '#ffee11'],
    ['luka', '巡音ルカ', '#ffbbcc'], ['kaito', 'KAITO', '#3366cc'], ['meiko', 'MEIKO', '#dd4444']
  ];
  const oshiOff = () => (document.documentElement.getAttribute('data-miku-off') || '').split(' ').includes('oshi');
  /* The menu (#rightside-config-hide) is swapped by PJAX, so the button is re-added after every
   * page switch; the panel lives on <body>, which PJAX keeps. */
  if (!oshiOff()) {
    const panel = document.createElement('div');
    panel.className = 'miku-oshi-panel';
    panel.hidden = true;
    panel.setAttribute('role', 'group');
    panel.setAttribute('aria-label', '应援色');
    panel.innerHTML = '<h4>PENLIGHT<small>应援色</small></h4><ul>' + OSHI.map(([k, name, c]) =>
      '<li><button type="button" data-oshi="' + k + '" style="--c:' + c + '"><i></i>' + name + '</button></li>').join('') + '</ul>';
    document.body.appendChild(panel);

    const button = () => document.getElementById('miku-oshi-btn');
    const current = () => document.documentElement.getAttribute('data-oshi') || 'miku';
    const mark = () => panel.querySelectorAll('button').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.oshi === current())));
    const close = () => {
      panel.hidden = true;
      if (button()) button().setAttribute('aria-expanded', 'false');
    };
    const open = (btn) => {
      mark();
      panel.hidden = false;
      const r = btn.getBoundingClientRect();
      panel.style.left = Math.max(8, r.left - panel.offsetWidth - 10) + 'px';
      panel.style.top = Math.max(8, Math.min(window.innerHeight - panel.offsetHeight - 8, r.bottom - panel.offsetHeight)) + 'px';
      btn.setAttribute('aria-expanded', 'true');
      (panel.querySelector('[aria-pressed="true"]') || panel.querySelector('button')).focus();
    };
    const mount = () => {
      const hide = document.getElementById('rightside-config-hide');
      if (!hide || button()) return;
      const btn = document.createElement('button');
      btn.id = 'miku-oshi-btn';
      btn.type = 'button';
      btn.title = '应援色';
      btn.setAttribute('aria-haspopup', 'true');
      btn.setAttribute('aria-expanded', 'false');
      btn.innerHTML = '<svg viewBox="0 0 16 16" aria-hidden="true"><rect class="glow" x="5.5" y="0.5" width="5" height="10" rx="2.5"/><rect x="6" y="10" width="4" height="5.5" rx="1" fill="currentColor"/></svg>';
      btn.addEventListener('click', (e) => { e.stopPropagation(); panel.hidden ? open(btn) : close(); });
      hide.insertBefore(btn, document.getElementById('darkmode'));
    };
    mount();
    document.addEventListener('pjax:complete', mount);

    panel.addEventListener('click', (e) => {
      const b = e.target.closest('button[data-oshi]');
      if (!b) return;
      const k = b.dataset.oshi;
      if (k === 'miku') document.documentElement.removeAttribute('data-oshi');
      else document.documentElement.setAttribute('data-oshi', k);
      try { k === 'miku' ? localStorage.removeItem('miku_oshi') : localStorage.setItem('miku_oshi', k); } catch (err) { /* private mode */ }
      mark();
      showToast('应援色：' + b.textContent + ' ✦');
    });
    document.addEventListener('click', (e) => { if (!panel.hidden && !panel.contains(e.target)) close(); });
    document.addEventListener('keydown', (e) => {
      if (e.key !== 'Escape' || panel.hidden) return;
      close();
      if (button()) button().focus();
    });
    window.addEventListener('resize', close, { passive: true });
    document.addEventListener('pjax:send', close);
  }

  /* ---------- 切页转场：三色彩条（后台「切页转场」选「三色彩条」时）----------
   * PJAX 切页时，三条斜色带（黄、粉、主色）从左扫进来盖住旧页面，新页面到了再从右边扫出去。
   * 主色那条跟着应援色走。系统开了「减少动态效果」时不播放；后台可关。 */
  {
    const wipeOff = () => document.documentElement.getAttribute('data-miku-transition') !== 'wipe';
    let wipe = null;
    let timer = 0;
    document.addEventListener('pjax:send', () => {
      if (wipeOff() || reduceMotion.matches) return;
      if (!wipe) {
        wipe = document.createElement('div');
        wipe.id = 'miku-wipe';
        wipe.setAttribute('aria-hidden', 'true');
        wipe.innerHTML = '<i></i><i></i><i></i>';
        document.body.appendChild(wipe);
        void wipe.offsetWidth; /* commit the start position so the first sweep animates */
      }
      clearTimeout(timer);
      wipe.className = 'is-in';
    });
    const out = () => {
      if (!wipe || !wipe.classList.contains('is-in')) return;
      wipe.className = 'is-in is-out';
      timer = setTimeout(() => { wipe.className = ''; }, 700);
    };
    document.addEventListener('pjax:complete', out);
    document.addEventListener('pjax:error', out);
  }

  const flagOff = (flag) => (document.documentElement.getAttribute('data-miku-off') || '').split(' ').includes(flag);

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

  /* ---------- 日夜切换动画 ----------
   * 截住日夜按钮的点击，在浏览器自带的视图过渡里再点一次，让 js/main.js 照常切换；
   * 新配色从按钮位置圆形扩散开。不支持视图过渡的浏览器什么都不改。 */
  {
    let passing = false;
    document.addEventListener('click', (e) => {
      const btn = e.target.closest && e.target.closest('#darkmode');
      if (!btn || passing || !document.startViewTransition || flagOff('themefx') || reduceMotion.matches) return;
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

  /* ---------- 切页转场：舞台切换（默认）----------
   * 点链接切页时，葱绿网点斜片从左、夜空蓝锯齿斜片从右砸进来，粉条斜划，中间甩出要去的页面名；
   * 新页面到了，两块斜片沿对角线往左上、右下飞走。css/miku.css「舞台切换」。
   * 砸进来那 0.38 秒一定播完，所以页面很快时也会等到它结束再碎开。 */
  {
    const root = document.documentElement;
    const stage = () => root.getAttribute('data-miku-transition') === 'stage' && !reduceMotion.matches;
    let cut = null;
    let label = '';
    let labelAt = 0;
    let t0 = 0;
    let timer = 0;
    const clean = (s) => (s || '').replace(/\s+/g, ' ').trim();
    document.addEventListener('click', (e) => {
      const a = e.target.closest && e.target.closest('a[href]');
      if (!a) return;
      const card = a.closest('.recent-post-item');
      const title = card && card.querySelector('.article-title');
      label = clean(title ? title.textContent : (a.getAttribute('title') || a.textContent));
      labelAt = performance.now();
    }, true);
    document.addEventListener('pjax:send', () => {
      if (performance.now() - labelAt > 1000) label = ''; /* back / forward buttons: no click to name the page */
      if (!stage()) { label = ''; return; }
      if (!cut) {
        cut = document.createElement('div');
        cut.id = 'miku-cut';
        cut.setAttribute('aria-hidden', 'true');
        const pic = window.mikuCut;
        cut.innerHTML = '<i class="cut-teal"></i><i class="cut-navy"></i>' +
          (pic ? '<i class="cut-pic"><img alt="" decoding="async"></i>' : '') +
          '<i class="cut-pink"></i>' +
          '<div class="cut-text"><small>NEXT STAGE ✦</small><b></b></div><span class="cut-spark">✦</span>';
        if (pic) cut.setAttribute('data-pic', pic.mode);
        document.body.appendChild(cut);
      }
      const img = cut.querySelector('.cut-pic img');
      if (img) {
        const src = root.getAttribute('data-theme') === 'dark' ? window.mikuCut.night : window.mikuCut.day;
        if (img.getAttribute('src') !== src) img.setAttribute('src', src);
      }
      const text = label.length > 22 ? label.slice(0, 21) + '…' : label;
      const big = cut.querySelector('b');
      big.style.fontSize = '';
      big.textContent = text || 'NOW LOADING';
      /* shrink long names to fit: the box is laid out even while hidden */
      const room = window.innerWidth * 0.86;
      if (big.scrollWidth > room) {
        big.style.fontSize = Math.max(20, parseFloat(getComputedStyle(big).fontSize) * room / big.scrollWidth) + 'px';
      }
      label = '';
      clearTimeout(timer);
      cut.className = '';
      void cut.offsetWidth; /* restart the slam-in */
      cut.className = 'is-in';
      t0 = performance.now();
    });
    /* 页面空闲时先把转场图片下载好，第一次切页就能立刻显示 */
    if (window.mikuCut) {
      const warm = () => {
        if (!stage()) return;
        new Image().src = window.mikuCut.day;
        if (window.mikuCut.night !== window.mikuCut.day) new Image().src = window.mikuCut.night;
      };
      const idle = () => (window.requestIdleCallback ? requestIdleCallback(warm, { timeout: 4000 }) : setTimeout(warm, 1500));
      if (document.readyState === 'complete') idle(); else window.addEventListener('load', idle, { once: true });
    }
    const out = () => {
      if (!cut || !cut.classList.contains('is-in')) return;
      clearTimeout(timer);
      timer = setTimeout(() => {
        cut.className = 'is-out';
        root.classList.remove('miku-entering');
        void root.offsetWidth;
        root.classList.add('miku-entering');
        timer = setTimeout(() => {
          cut.className = '';
          root.classList.remove('miku-entering');
        }, 900);
      }, Math.max(0, 380 - (performance.now() - t0)));
    };
    document.addEventListener('pjax:complete', out);
    document.addEventListener('pjax:error', out);
  }

})();
