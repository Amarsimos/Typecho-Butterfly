/* Typecho-Butterfly-Miku — easter eggs and small extras.
 * Loaded from includes/miku_stage.php only when it is needed, outside the PJAX containers,
 * so its listeners are bound once. Shared helpers come from js/miku.js (window.miku). */
(() => {
  if (window.__mikuFun) return;
  window.__mikuFun = true;
  const { reduceMotion, readSetting, flagOff, vcFor, showToast } = window.miku || {};
  if (!reduceMotion) return;

  const eggsOff = () => flagOff('egg');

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
    b.setAttribute('aria-hidden', 'true');
    b.textContent = day[0];
    badge.append(b, day[1]);
    info.prepend(badge);
  };
  badgeHero();
  document.addEventListener('pjax:complete', badgeHero);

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
  document.addEventListener('keydown', (e) => {
    if (e.ctrlKey || e.metaKey || e.altKey || !e.key || e.key.length !== 1 || eggsOff()) return;
    const t = e.target;
    if (t && (t.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName))) return;
    typed = (typed + e.key.toLowerCase()).slice(-4);
    if (!/39$|miku$/.test(typed)) return;
    typed = '';
    showToast('サンキュー！ 读到这里，谢谢你 ✦');
  });

  /* 评论彩纸：评论表单是普通提交，Typecho 跳回文章页并带上 #comment-编号。
   * 提交时记个时间，跳回来看到这个标记和锚点就撒彩纸。 */
  const FLAG = 'miku_commented';
  document.addEventListener('submit', (e) => {
    if (e.target && e.target.id === 'comment-form') {
      try { sessionStorage.setItem(FLAG, String(Date.now())); } catch (err) { /* private mode */ }
    }
  }, true);
  const confetti = () => {
    let at = 0;
    try { at = +sessionStorage.getItem(FLAG) || 0; } catch (err) { return; }
    if (!at || !/^#comment-\d+/.test(location.hash)) return;
    try { sessionStorage.removeItem(FLAG); } catch (err) { /* ignore */ }
    if (Date.now() - at > 120000 || flagOff('confetti')) return;
    showToast('サンキュー！ 评论已送达 ✦');
    if (reduceMotion.matches) return;
    const box = document.createElement('div');
    box.className = 'miku-confetti';
    box.setAttribute('aria-hidden', 'true');
    const colors = ['--vc-miku', '--vc-rin', '--vc-len', '--vc-luka', '--vc-kaito', '--vc-meiko'];
    for (let i = 0; i < 42; i++) {
      const p = document.createElement('i');
      p.style.left = (8 + Math.random() * 84).toFixed(1) + '%';
      p.style.background = 'var(' + colors[i % colors.length] + ')';
      p.style.setProperty('--dx', (Math.random() * 160 - 80).toFixed(0) + 'px');
      p.style.setProperty('--rot', (Math.random() * 720 - 360).toFixed(0) + 'deg');
      p.style.animationDelay = (Math.random() * 0.35).toFixed(2) + 's';
      p.style.animationDuration = (1.6 + Math.random() * 0.9).toFixed(2) + 's';
      if (i % 3 === 0) p.style.borderRadius = '50%';
      box.appendChild(p);
    }
    document.body.appendChild(box);
    setTimeout(() => box.remove(), 3000);
  };
  if (document.readyState === 'complete') confetti(); else window.addEventListener('load', confetti, { once: true });
  document.addEventListener('pjax:complete', confetti);

  /* 键盘快捷键：J / K 下一篇和上一篇（列表页是下一页和上一页），/ 搜索，T 日夜，? 说明。
   * 都是去点页面上现有的链接和按钮，所以照常走 PJAX、转场和日夜动画。 */
  const KEYS = [['J', '下一篇 / 下一页'], ['K', '上一篇 / 上一页'], ['/', '搜索'], ['T', '切换日夜'], ['?', '显示这份说明'], ['Esc', '关闭']];
  let help = null;
  const closeHelp = () => {
    if (!help || !help.classList.contains('is-open')) return;
    help.classList.remove('is-open');
  };
  const openHelp = () => {
    if (!help) {
      help = document.createElement('div');
      help.className = 'miku-keys';
      help.setAttribute('role', 'dialog');
      help.setAttribute('aria-label', '键盘快捷键');
      help.innerHTML = '<div class="miku-keys-card"><h4>REMOTE<small>快捷键</small></h4><dl>' +
        KEYS.map(([k, t]) => '<div><dt><kbd>' + k + '</kbd></dt><dd>' + t + '</dd></div>').join('') + '</dl></div>';
      help.addEventListener('click', (e) => { if (e.target === help) closeHelp(); });
      document.body.appendChild(help);
      void help.offsetWidth; /* let the first opening animate */
    }
    help.classList.add('is-open');
  };
  const clickFirst = (selectors) => {
    for (const sel of selectors) {
      const el = document.querySelector(sel);
      if (el) { el.click(); return true; }
    }
    return false;
  };
  document.addEventListener('keydown', (e) => {
    if (flagOff('keys') || e.ctrlKey || e.metaKey || e.altKey) return;
    const t = e.target;
    if (t && (t.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName))) return;
    if (e.key === 'Escape') { closeHelp(); return; }
    const search = document.querySelector('.search-dialog');
    if (search && getComputedStyle(search).display !== 'none') return;
    let done = false;
    switch (e.key) {
      case 'j': case 'J':
        done = clickFirst(['#pagination .next-post a', '#pagination a.extend.next', '.pagination a.extend.next']); break;
      case 'k': case 'K':
        done = clickFirst(['#pagination .prev-post a', '#pagination a.extend.prev', '.pagination a.extend.prev']); break;
      case '/':
        done = clickFirst(['#search-button .search', '#search-button > *', '#search-button']); break;
      case 't': case 'T':
        done = clickFirst(['#darkmode']); break;
      case '?':
        help && help.classList.contains('is-open') ? closeHelp() : openHelp(); done = true; break;
      default:
        return;
    }
    if (done) e.preventDefault();
  });
  document.addEventListener('pjax:send', closeHelp);

  /* ---------- 挥应援棒（includes/miku_cheer.php；后端 functions.php Miku_Cheer_Handle）----------
   * 点一下：应援棒挥两下、迸出几颗 ✦，计数加一。同一篇今天点过就显示「今天已应援」（本地记一份，服务器也会去重）。 */
  const today = () => { // local date, like the server's date('Ymd'); toISOString() would be UTC
    const d = new Date();
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
  };
  const cheerKey = (cid) => 'miku_cheer_' + cid;
  const markCheer = () => document.querySelectorAll('.miku-cheer').forEach((box) => {
    let done = false;
    try { done = localStorage.getItem(cheerKey(box.dataset.cid)) === today(); } catch (e) { /* private mode */ }
    if (done) setCheered(box);
  });
  const setCheered = (box) => {
    const btn = box.querySelector('.miku-cheer-btn');
    btn.setAttribute('aria-pressed', 'true');
    box.querySelector('.miku-cheer-label').textContent = '今天已应援 ✦';
  };
  document.addEventListener('click', (e) => {
    const btn = e.target.closest && e.target.closest('.miku-cheer-btn');
    if (!btn || btn.getAttribute('aria-pressed') === 'true' || btn.classList.contains('is-busy')) return;
    const box = btn.closest('.miku-cheer');
    btn.classList.add('is-busy');
    if (!reduceMotion.matches) {
      btn.classList.remove('is-wave');
      void btn.offsetWidth;
      btn.classList.add('is-wave');
    }
    const body = new URLSearchParams({ miku_cheer: '1' });
    fetch(box.dataset.url, { method: 'POST', body, credentials: 'same-origin', headers: { 'X-Miku-Cheer': '1' } })
      .then((r) => r.json())
      .then((d) => {
        if (!d.ok) throw new Error('cheer');
        box.querySelector('.miku-cheer-count b').textContent = d.total;
        try { localStorage.setItem(cheerKey(box.dataset.cid), today()); } catch (err) { /* private mode */ }
        setCheered(box);
        if (!d.already) showToast('サンキュー！应援已送达 ✦');
      })
      .catch(() => showToast('应援没送出去，稍后再试'))
      .finally(() => btn.classList.remove('is-busy'));
  });
  markCheer();
  document.addEventListener('pjax:complete', markCheer);
})();
