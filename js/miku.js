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
})();
