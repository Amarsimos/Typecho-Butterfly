<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<div id="miku-stage-progress" aria-hidden="true"></div>
<div id="miku-live-hud" class="is-playing" role="region" aria-label="Magical Mirai Live Stage HUD">
  <button type="button" class="hud-eq-btn" title="切换舞台频谱动效">
    <span class="hud-dot"></span>
    <span>STAGE</span>
    <span class="hud-eq" aria-hidden="true">
      <span></span><span></span><span></span><span></span><span></span>
    </span>
  </button>
  <span class="hud-sep" aria-hidden="true"></span>
  <button type="button" class="hud-spark-btn" title="切换点击应援星芒">✦</button>
</div>
<script>
  (() => {
    if (window.__mikuStageInit) return;
    window.__mikuStageInit = true;

    const progressBar = document.getElementById('miku-stage-progress');
    const hud = document.getElementById('miku-live-hud');
    const eqBtn = hud && hud.querySelector('.hud-eq-btn');
    const sparkBtn = hud && hud.querySelector('.hud-spark-btn');

    let sparkEnabled = localStorage.getItem('miku_stage_spark') !== 'off';
    let eqEnabled = localStorage.getItem('miku_stage_eq') !== 'off';

    const syncHud = () => {
      if (hud) hud.classList.toggle('is-playing', eqEnabled);
      if (sparkBtn) sparkBtn.classList.toggle('is-off', !sparkEnabled);
    };
    syncHud();

    if (eqBtn) {
      eqBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        eqEnabled = !eqEnabled;
        localStorage.setItem('miku_stage_eq', eqEnabled ? 'on' : 'off');
        syncHud();
      });
    }

    if (sparkBtn) {
      sparkBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        sparkEnabled = !sparkEnabled;
        localStorage.setItem('miku_stage_spark', sparkEnabled ? 'on' : 'off');
        syncHud();
      });
    }

    const updateProgress = () => {
      if (!progressBar) return;
      const doc = document.documentElement;
      const max = doc.scrollHeight - window.innerHeight;
      const pct = max > 0 ? Math.min(100, Math.max(0, (window.scrollY / max) * 100)) : 0;
      progressBar.style.width = pct.toFixed(1) + '%';
    };

    window.addEventListener('scroll', updateProgress, { passive: true });
    window.addEventListener('resize', updateProgress, { passive: true });
    document.addEventListener('pjax:complete', updateProgress);
    updateProgress();

    const bindCardSpotlight = () => {
      const cards = document.querySelectorAll('#recent-posts > .recent-post-item');
      cards.forEach((card) => {
        if (card.dataset.mikuTiltReady === 'true') return;
        card.dataset.mikuTiltReady = 'true';

        card.addEventListener('pointermove', (e) => {
          const rect = card.getBoundingClientRect();
          if (!rect.width || !rect.height) return;
          const x = e.clientX - rect.left;
          const y = e.clientY - rect.top;
          card.style.setProperty('--mx', x.toFixed(1) + 'px');
          card.style.setProperty('--my', y.toFixed(1) + 'px');
          const rx = ((y / rect.height) - 0.5) * -4.5;
          const ry = ((x / rect.width) - 0.5) * 4.5;
          card.style.transform = `perspective(900px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translate(-2px, -2px)`;
        });

        card.addEventListener('pointerleave', () => {
          card.style.transform = '';
        });
      });
    };

    bindCardSpotlight();
    document.addEventListener('pjax:complete', bindCardSpotlight);

    document.addEventListener('click', (e) => {
      if (!sparkEnabled) return;
      if (e.target && e.target.closest && e.target.closest('#miku-live-hud')) return;
      for (let i = 0; i < 4; i++) {
        const el = document.createElement('span');
        el.className = 'miku-stage-spark' + (i === 3 ? ' is-accent' : '');
        const angle = (Math.PI / 2) * i + (Math.random() * 0.5 - 0.25);
        const dist = 18 + Math.random() * 18;
        el.style.left = e.clientX + 'px';
        el.style.top = e.clientY + 'px';
        el.style.setProperty('--dx', (Math.cos(angle) * dist).toFixed(1) + 'px');
        el.style.setProperty('--dy', (Math.sin(angle) * dist).toFixed(1) + 'px');
        document.body.appendChild(el);
        setTimeout(() => el.remove(), 560);
      }
    });
  })();
</script>
