/* Typecho-Butterfly-Miku — NOW PLAYING card.
 * Loaded from includes/miku_stage.php only when the backend switch is on; window.mikuMusic holds the settings.
 * The card is built once and moved into each new sidebar after a PJAX switch, so the music keeps playing
 * (APlayer's <audio> element is never attached to the page, so moving its container does not pause it). */
(() => {
  const conf = window.mikuMusic;
  if (!conf || window.__mikuMusicInit) return;
  window.__mikuMusicInit = true;

  const APLAYER = '/npm/aplayer@1.10.1/dist/APlayer.min';
  const METING_API = 'https://api.i-meto.com/meting/api?server=:server&type=:type&id=:id&r=:r';

  const loadCss = (href) => {
    const link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = href;
    document.head.appendChild(link);
  };
  const loadJs = (src) => new Promise((resolve, reject) => {
    const s = document.createElement('script');
    s.src = src;
    s.onload = resolve;
    s.onerror = reject;
    document.head.appendChild(s);
  });

  const songs = () => {
    if (conf.mode === 'custom') return Promise.resolve((conf.list || []).map((s) => Object.assign({}, s, { name: plain(s.name), artist: plain(s.artist) })));
    if (!conf.id) return Promise.resolve([]);
    const url = (conf.api || METING_API)
      .replace(':server', encodeURIComponent(conf.server))
      .replace(':type', encodeURIComponent(conf.type))
      .replace(':id', encodeURIComponent(conf.id))
      .replace(':r', String(Math.random()));
    return fetch(url).then((r) => r.json()).then((list) => (Array.isArray(list) ? list : []).map((s) => ({
      name: plain(s.name || s.title || ''),
      artist: plain(s.artist || s.author || ''),
      url: s.url,
      cover: s.cover || s.pic || '',
      lrc: s.lrc || ''
    })));
  };

  /* APlayer writes the song name and artist with innerHTML: they come from a third-party API (or the admin's list),
   * so swap the characters that could form markup for their full-width look-alikes. Not HTML-escaped, because the
   * playlist template escapes again and would show the entities. */
  function plain(t) {
    return String(t == null ? '' : t).replace(/[<>&]/g, (c) => ({ '<': '＜', '>': '＞', '&': '＆' })[c]);
  }

  const card = document.createElement('div');
  card.className = 'card-widget miku-now-playing';
  card.innerHTML = '<div class="item-headline"><i class="fas fa-music"></i><span>正在播放</span>' +
    '</div><div class="miku-player"></div>';

  const place = () => {
    const anchor = document.querySelector('#aside-content .card-info');
    const aside = document.querySelector('#aside-content .sticky_layout') || document.querySelector('#aside-content');
    if (anchor) anchor.after(card);
    else if (aside) aside.prepend(card);
  };

  let started = false;
  const start = () => {
    if (started) return;
    started = true;
    place();
    loadCss(conf.cdn + APLAYER + '.css');
    Promise.all([loadJs(conf.cdn + APLAYER + '.js'), songs()]).then(([, audio]) => {
      const box = card.querySelector('.miku-player');
      if (!audio.length || typeof window.APlayer !== 'function') {
        box.innerHTML = '<p class="miku-player-empty">歌单是空的，或者暂时连不上音乐接口。</p>';
        return;
      }
      const ap = new window.APlayer({
        container: box,
        audio,
        listFolded: true,
        listMaxHeight: '220px',
        lrcType: audio.some((s) => s.lrc) ? 3 : 0,
        preload: 'none',
        volume: 0.6,
        theme: getComputedStyle(document.documentElement).getPropertyValue('--miku-teal').trim() || '#39c5bb'
      });
      const playing = (on) => card.classList.toggle('is-playing', on);
      ap.on('play', () => playing(true));
      ap.on('pause', () => playing(false));
      ap.on('ended', () => playing(!ap.audio.paused));
      window.mikuPlayer = ap;
      const eq = document.createElement('span');
      eq.className = 'miku-eq';
      eq.setAttribute('aria-hidden', 'true');
      eq.innerHTML = '<i></i><i></i><i></i><i></i>';
      const pic = box.querySelector('.aplayer-pic');
      if (pic) pic.appendChild(eq);
      new MutationObserver(() => {
        const c = getComputedStyle(document.documentElement).getPropertyValue('--miku-teal').trim();
        if (c) ap.theme(c);
      }).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme', 'data-oshi'] });
    }).catch(() => {
      card.querySelector('.miku-player').innerHTML = '<p class="miku-player-empty">播放器没能加载。</p>';
    });
  };

  start();
  document.addEventListener('pjax:complete', place);
})();
