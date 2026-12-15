/* Typecho-Butterfly-Miku — page transition: stage cut.
 * Loaded from includes/miku_stage.php only when it is needed, outside the PJAX containers,
 * so its listeners are bound once. Shared helpers come from js/miku.js (window.miku). */
(() => {
  if (window.__mikuCutInit) return;
  window.__mikuCutInit = true;
  const { reduceMotion, readSetting, flagOff, vcFor, showToast } = window.miku || {};
  if (!reduceMotion) return;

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
