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

    let lastScrollY = window.scrollY;
    let waveBoost = 0;

    const updateProgress = () => {
      if (!progressBar) return;
      const doc = document.documentElement;
      const max = doc.scrollHeight - window.innerHeight;
      const y = window.scrollY;
      const pct = max > 0 ? Math.min(100, Math.max(0, (y / max) * 100)) : 0;
      progressBar.style.width = pct.toFixed(1) + '%';

      const delta = Math.abs(y - lastScrollY);
      lastScrollY = y;
      waveBoost = Math.min(18, waveBoost + delta * 0.14);

      const hero = document.querySelector('#page-header.full_page');
      if (hero) {
        const h = hero.offsetHeight || window.innerHeight;
        const ratio = Math.min(1, Math.max(0, y / h));
        hero.style.setProperty('--hero-dim', (ratio * 0.52).toFixed(3));
        hero.style.setProperty('--hero-blur', (ratio * 14).toFixed(1) + 'px');

        const fadeOpacity = Math.max(0, 1 - ratio * 2.2).toFixed(3);
        const siteInfo = hero.querySelector('#site-info');
        const scrollDown = hero.querySelector('#scroll-down');
        if (siteInfo) {
          siteInfo.style.opacity = fadeOpacity;
          siteInfo.style.pointerEvents = ratio > 0.45 ? 'none' : '';
        }
        if (scrollDown) {
          scrollDown.style.opacity = fadeOpacity;
          scrollDown.style.pointerEvents = ratio > 0.45 ? 'none' : '';
        }
      }
    };

    let waveRaf = null;
    let wavePhase = 0;

    const mountSoundwaveEdge = () => {
      if (waveRaf) {
        cancelAnimationFrame(waveRaf);
        waveRaf = null;
      }
      const hero = document.querySelector('#page-header.full_page');
      const content = document.getElementById('content-inner');
      const old = document.getElementById('miku-soundwave-edge');
      if (old) old.remove();
      if (!hero || !content) return;

      const canvas = document.createElement('canvas');
      canvas.id = 'miku-soundwave-edge';
      content.appendChild(canvas);
      const ctx = canvas.getContext('2d');

      const resize = () => {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const w = content.clientWidth || window.innerWidth;
        canvas.width = w * dpr;
        canvas.height = 56 * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      };
      resize();
      window.addEventListener('resize', resize, { passive: true });

      const draw = () => {
        const w = content.clientWidth || window.innerWidth;
        const h = 56;
        ctx.clearRect(0, 0, w, h);

        waveBoost *= 0.92;
        wavePhase += 0.045 + waveBoost * 0.006;
        const amp = 5 + waveBoost;
        const baseY = 30;
        const bgFill = getComputedStyle(content).backgroundColor || '#f5f7fa';

        // Secondary subtle harmonic wave
        ctx.beginPath();
        for (let x = 0; x <= w; x += 6) {
          const y = baseY - 3 + Math.sin(x * 0.014 - wavePhase * 1.3) * (amp * 0.6);
          if (x === 0) ctx.moveTo(x, y);
          else ctx.lineTo(x, y);
        }
        ctx.strokeStyle = 'rgba(57, 197, 187, 0.35)';
        ctx.lineWidth = 1.5;
        ctx.stroke();

        // Main curtain filled soundwave
        ctx.beginPath();
        ctx.moveTo(0, h);
        for (let x = 0; x <= w; x += 4) {
          const y = baseY
            + Math.sin(x * 0.01 + wavePhase) * amp
            + Math.sin(x * 0.025 + wavePhase * 1.7) * (amp * 0.35);
          ctx.lineTo(x, y);
        }
        ctx.lineTo(w, h);
        ctx.closePath();
        ctx.fillStyle = bgFill;
        ctx.fill();

        // Crisp glowing Miku-teal waveform laser stroke on top
        ctx.beginPath();
        for (let x = 0; x <= w; x += 4) {
          const y = baseY
            + Math.sin(x * 0.01 + wavePhase) * amp
            + Math.sin(x * 0.025 + wavePhase * 1.7) * (amp * 0.35);
          if (x === 0) ctx.moveTo(x, y);
          else ctx.lineTo(x, y);
        }
        ctx.strokeStyle = '#39c5bb';
        ctx.lineWidth = 2.2;
        ctx.stroke();

        waveRaf = requestAnimationFrame(draw);
      };
      draw();
    };

    window.addEventListener('scroll', updateProgress, { passive: true });
    window.addEventListener('resize', updateProgress, { passive: true });
    document.addEventListener('pjax:complete', () => {
      updateProgress();
      mountSoundwaveEdge();
    });
    updateProgress();
    mountSoundwaveEdge();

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
