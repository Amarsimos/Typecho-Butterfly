<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit;
/* miku: 断网时显示的「圏外」页（Miku_Pwa_Handle 输出，离线脚本安装时就存进缓存）。
 * 不依赖任何外部文件：样式全写在这里。列出缓存里存着的、断网也能打开的页面。 */
$mikuOffE = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$mikuOffSite = (string) Helper::options()->title;
$mikuOffHome = rtrim((string) Helper::options()->siteUrl, '/') . '/';
?><!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<meta name="theme-color" content="#39c5bb">
<title>圏外 · <?php echo $mikuOffE($mikuOffSite); ?></title>
<style>
  :root {
    --bg1: #e6f6ff; --bg2: #fdeef6; --card: #fff; --ink: #1d282d; --muted: #5f747c;
    --teal: #39c5bb; --teal-ink: #0b7f79; --pink: #e12885; --line: #bdebe7;
    color-scheme: light;
  }
  html[data-theme="dark"] {
    --bg1: #0b1b3f; --bg2: #14123a; --card: #111a3a; --ink: #eef6ff; --muted: #a9bfd0;
    --teal: #2fe3d8; --teal-ink: #2fe3d8; --pink: #ff5aa5; --line: #24406a;
    color-scheme: dark;
  }
  * { box-sizing: border-box; }
  body {
    margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
    background: linear-gradient(180deg, var(--bg1), var(--bg2));
    color: var(--ink);
    font: 15px/1.7 "ChillRoundM", "Fredoka", "PingFang SC", "Hiragino Sans GB", "Microsoft YaHei", sans-serif;
  }
  main {
    position: relative; width: min(520px, 100%); padding: 34px 30px 26px;
    background: var(--card); border: 2px solid var(--line); border-radius: 24px;
  }
  .kicker { margin: 0; color: var(--teal-ink); font-size: 12px; font-weight: 700; letter-spacing: .28em; }
  .kicker::before { content: "✦ "; color: var(--teal); }
  h1 { margin: 6px 0 2px; font-size: 56px; line-height: 1.1; letter-spacing: .08em; }
  h1 small { display: block; margin-top: 6px; color: var(--muted); font-size: 14px; font-weight: 400; letter-spacing: .02em; }
  .bars { display: flex; gap: 6px; margin: 16px 0 18px; }
  .bars i { height: 6px; flex: 1; border-radius: 3px; background: var(--teal); }
  .bars i:nth-child(2) { background: var(--pink); }
  .bars i:nth-child(3) { background: #ffd34f; }
  .signal { position: absolute; top: 30px; right: 30px; display: flex; align-items: flex-end; gap: 4px; height: 26px; }
  .signal i { width: 6px; border-radius: 3px; background: var(--line); }
  .signal i:nth-child(1) { height: 25%; background: var(--pink); }
  .signal i:nth-child(2) { height: 50%; } .signal i:nth-child(3) { height: 75%; } .signal i:nth-child(4) { height: 100%; }
  p { margin: 0 0 14px; }
  .actions { display: flex; flex-wrap: wrap; gap: 10px; margin: 4px 0 6px; }
  .btn {
    display: inline-flex; align-items: center; min-height: 42px; padding: 0 20px; border-radius: 999px;
    border: 2px solid var(--teal); background: var(--teal); color: #fff; font: inherit; font-weight: 700;
    text-decoration: none; cursor: pointer;
  }
  .btn.ghost { background: transparent; color: var(--teal-ink); }
  .btn:focus-visible { outline: 2px solid var(--teal-ink); outline-offset: 2px; }
  section { margin-top: 18px; padding-top: 14px; border-top: 2px dashed var(--line); }
  h2 { margin: 0 0 8px; font-size: 13px; color: var(--muted); letter-spacing: .12em; }
  ul { margin: 0; padding: 0; list-style: none; }
  li a { display: block; padding: 7px 0; color: var(--ink); text-decoration: none; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
  li a::before { content: "♪ "; color: var(--teal); }
  li a:hover { color: var(--teal-ink); }
  @media (max-width: 420px) { h1 { font-size: 44px; } main { padding: 28px 22px 22px; } }
</style>
<script>
  /* 跟随访客在博客里选过的日夜（主题存在 localStorage 的 theme），没选过就跟系统 */
  (function () {
    var t = null;
    try { var v = JSON.parse(localStorage.getItem('theme')); t = v && (v.value || v); } catch (e) {}
    if (t !== 'dark' && t !== 'light') t = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    document.documentElement.setAttribute('data-theme', t);
  })();
</script>
</head>
<body>
<main>
  <div class="signal" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
  <p class="kicker">OUT OF SERVICE</p>
  <h1>圏外<small>电波没能传到会场</small></h1>
  <div class="bars" aria-hidden="true"><i></i><i></i><i></i></div>
  <p>现在连不上网络，这一页还没有存下来。检查一下网络，再试一次吧。</p>
  <div class="actions">
    <button class="btn" type="button" onclick="location.reload()">重新连接</button>
    <a class="btn ghost" href="<?php echo $mikuOffE($mikuOffHome); ?>">回到首页</a>
  </div>
  <section id="saved" hidden>
    <h2>断网也能看的页面</h2>
    <ul></ul>
  </section>
</main>
<script>
  addEventListener('online', function () { location.reload(); });
  var SUFFIX = <?php echo json_encode(' - ' . $mikuOffSite, JSON_UNESCAPED_UNICODE); ?>;
  if (window.caches) {
    caches.match(<?php echo json_encode(Miku_Pwa_Url('miku_offline=' . MIKU_PWA_VER) . '&index=1', JSON_UNESCAPED_SLASHES); ?>)
      .then(function (r) { return r ? r.json() : []; })
      .then(function (list) {
        if (!list.length) return;
        var ul = document.querySelector('#saved ul');
        list.slice(0, 12).forEach(function (p) {
          var a = document.createElement('a');
          a.href = p.url;
          a.textContent = p.title.replace(SUFFIX, '') || p.title;
          var li = document.createElement('li');
          li.appendChild(a);
          ul.appendChild(li);
        });
        document.getElementById('saved').hidden = false;
      }).catch(function () {});
  }
</script>
</body>
</html>
