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
  const paintTags = () => {
    document.querySelectorAll('.tag-cloud-list a, #aside-content .card-tag-cloud a, .post-meta__tags').forEach((a) => {
      const name = (a.textContent || '').trim();
      if (!name) return;
      let vc = null;
      for (const [re, key] of VC_NAMES) if (re.test(name)) { vc = key; break; }
      if (!vc) {
        let h = 0x811c9dc5; /* FNV-1a over the UTF-8 bytes */
        for (const b of new TextEncoder().encode(name)) h = Math.imul(h ^ b, 0x01000193) >>> 0;
        vc = VC[h % VC.length];
      }
      a.setAttribute('data-vc', vc);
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

  const onPage = () => { paintTags(); badgeHero(); };
  onPage();
  document.addEventListener('pjax:complete', onPage);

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
  document.addEventListener('keydown', (e) => {
    if (e.ctrlKey || e.metaKey || e.altKey || e.key.length !== 1 || eggsOff()) return;
    const t = e.target;
    if (t && (t.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName))) return;
    typed = (typed + e.key.toLowerCase()).slice(-4);
    if (!/39$|miku$/.test(typed)) return;
    typed = '';
    document.querySelectorAll('.miku-toast').forEach((n) => n.remove());
    clearTimeout(toastTimer);
    const toast = document.createElement('div');
    toast.className = 'miku-toast';
    toast.setAttribute('role', 'status');
    toast.textContent = 'サンキュー！ 读到这里，谢谢你 ✦';
    document.body.appendChild(toast);
    toastTimer = setTimeout(() => toast.remove(), 3300);
  });

})();
