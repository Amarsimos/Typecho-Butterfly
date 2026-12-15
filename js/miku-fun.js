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
    if (e.ctrlKey || e.metaKey || e.altKey || e.key.length !== 1 || eggsOff()) return;
    const t = e.target;
    if (t && (t.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName))) return;
    typed = (typed + e.key.toLowerCase()).slice(-4);
    if (!/39$|miku$/.test(typed)) return;
    typed = '';
    showToast('サンキュー！ 读到这里，谢谢你 ✦');
  });
})();
