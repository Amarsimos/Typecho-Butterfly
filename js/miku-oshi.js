/* Typecho-Butterfly-Miku — penlight colour picker.
 * Loaded from includes/miku_stage.php only when it is needed, outside the PJAX containers,
 * so its listeners are bound once. Shared helpers come from js/miku.js (window.miku). */
(() => {
  if (window.__mikuOshi) return;
  window.__mikuOshi = true;
  const { reduceMotion, readSetting, flagOff, vcFor, showToast } = window.miku || {};
  if (!reduceMotion) return;

  /* Penlight colour: the visitor picks a VOCALOID and the site's main colour follows.
   * The head script in includes/header_com.php applies the saved choice before first paint. */
  const OSHI = [
    ['miku', '初音ミク', '#39c5bb'], ['rin', '鏡音リン', '#ffcc11'], ['len', '鏡音レン', '#ffee11'],
    ['luka', '巡音ルカ', '#ffbbcc'], ['kaito', 'KAITO', '#3366cc'], ['meiko', 'MEIKO', '#dd4444']
  ];
  const oshiOff = () => flagOff('oshi');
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
    let closing = 0;
    const close = () => {
      if (panel.hidden || closing) return;
      if (button()) button().setAttribute('aria-expanded', 'false');
      if (reduceMotion.matches) { panel.hidden = true; return; }
      panel.classList.add('is-closing');
      closing = setTimeout(() => { panel.hidden = true; panel.classList.remove('is-closing'); closing = 0; }, 180);
    };
    const open = (btn) => {
      clearTimeout(closing); closing = 0;
      panel.classList.remove('is-closing');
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
      btn.addEventListener('click', (e) => { e.stopPropagation(); panel.hidden || closing ? open(btn) : close(); });
      hide.insertBefore(btn, document.getElementById('darkmode'));
    };
    mount();
    document.addEventListener('pjax:complete', mount);

    panel.addEventListener('click', (e) => {
      const b = e.target.closest('button[data-oshi]');
      if (!b) return;
      const k = b.dataset.oshi;
      const root = document.documentElement;
      const apply = () => { if (k === 'miku') root.removeAttribute('data-oshi'); else root.setAttribute('data-oshi', k); };
      if (k === current() || reduceMotion.matches) apply();
      else if (document.startViewTransition) {
        root.classList.add('miku-oshifx');
        document.startViewTransition(apply).finished.finally(() => root.classList.remove('miku-oshifx'));
      } else window.miku.colorFade(apply);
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
})();
