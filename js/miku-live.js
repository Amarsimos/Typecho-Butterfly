/* Typecho-Butterfly-Miku — NEXT LIVE countdown.
 * Loaded from includes/miku_stage.php only when it is needed, outside the PJAX containers,
 * so its listeners are bound once. Shared helpers come from js/miku.js (window.miku). */
(() => {
  if (window.__mikuLive) return;
  window.__mikuLive = true;
  const { reduceMotion, readSetting, flagOff, vcFor, showToast } = window.miku || {};
  if (!reduceMotion) return;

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
})();
