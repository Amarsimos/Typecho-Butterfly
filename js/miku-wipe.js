/* Typecho-Butterfly-Miku — page transition: tri-colour wipe.
 * Loaded from includes/miku_stage.php only when it is needed, outside the PJAX containers,
 * so its listeners are bound once. Shared helpers come from js/miku.js (window.miku). */
(() => {
  if (window.__mikuWipe) return;
  window.__mikuWipe = true;
  const { reduceMotion, readSetting, flagOff, vcFor, showToast } = window.miku || {};
  if (!reduceMotion) return;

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
})();
