<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('public/noqq.php'); ?>
<?php if (!$this->user->hasLogin()) : ?>
  <?php $this->need('public/defend.php'); ?>
<?php endif; ?>
<!DOCTYPE HTML>
<?php
require_once __DIR__ . '/miku_functions.php';
/* miku: 后台「初音未来主题」的选项。关掉的功能写到 <html> 上，供 css/miku.css 和 js/miku.js 判断 */
$mikuOff = array();
foreach (array('mikuProse' => 'prose', 'mikuAutoCover' => 'autocover', 'mikuPostHead' => 'posthead', 'mikuTicker' => 'ticker', 'mikuBeam' => 'beam', 'mikuHeroDeco' => 'herodeco', 'mikuLabels' => 'labels', 'mikuH2Number' => 'h2num', 'mikuTwintail' => 'twintail', 'mikuPenlight' => 'penlight', 'mikuOshi' => 'oshi', 'mikuTrackLen' => 'tracklen', 'mikuLoading' => 'loading', 'mikuReveal' => 'reveal', 'mikuThemeFx' => 'themefx', 'mikuProgress' => 'progress', 'mikuSpark' => 'spark', 'mikuEgg' => 'egg', 'mikuConfetti' => 'confetti', 'mikuKeys' => 'keys') as $mikuKey => $mikuFlag) {
    if ($this->options->$mikuKey === 'off') $mikuOff[] = $mikuFlag;
}
$mikuTitlePos = $this->options->mikuTitlePos === 'center' ? 'center' : 'corner';
$mikuSeason = in_array($this->options->mikuSeason, array('snow', 'sakura', 'summer', 'autumn', 'off'), true) ? $this->options->mikuSeason : 'auto';
$mikuHeroDay = trim((string) $this->options->mikuHeroDay) !== '' ? trim((string) $this->options->mikuHeroDay) : (string) $this->options->headerimg;
$mikuHeroNight = trim((string) $this->options->mikuHeroNight) !== '' ? trim((string) $this->options->mikuHeroNight) : $mikuHeroDay;
$mikuCssUrl = function ($url) {
    return "url('" . str_replace(array('\\', "'", '<', "\n", "\r"), array('%5C', '%27', '%3C', '', ''), (string) $url) . "')";
};
?>
<html lang="zh-CN" data-theme="light" class="" data-miku-title="<?php echo $mikuTitlePos; ?>" data-miku-off="<?php echo implode(' ', $mikuOff); ?>" data-miku-season="<?php echo $mikuSeason; ?>" data-miku-transition="<?php echo in_array($this->options->mikuTransition, array('light', 'wipe', 'off'), true) ? $this->options->mikuTransition : 'stage'; ?>">

<head>
  <?php if ($mikuSeason !== 'off') : ?>
  <script>
    /* miku: 季节皮肤（css/miku.css「季节皮肤」）。localStorage miku_season=snow|sakura|summer|autumn|none 可以预览 */
    (function () {
      var root = document.documentElement, mode = root.getAttribute('data-miku-season'), d = new Date(), m = d.getMonth() + 1, v = '', all = /^(snow|sakura|summer|autumn)$/;
      if (all.test(mode)) v = mode;
      else v = (m === 12 || m <= 2) ? 'snow' : m <= 4 ? 'sakura' : m === 5 ? '' : m <= 8 ? 'summer' : 'autumn';
      try { var f = localStorage.getItem('miku_season'); if (all.test(f)) v = f; else if (f === 'none') v = ''; } catch (e) {}
      if (v) root.setAttribute('data-season', v);
      if (m === 8 && d.getDate() === 31) root.setAttribute('data-season-fest', '');
    })();
  </script>
  <?php endif; ?>
  <?php if (!in_array('loading', $mikuOff)) : ?>
  <script>
    /* miku: 加载画面（css/miku.css「加载画面」）。footer.php 的 PJAX 钩子会调用 preloader.initLoading / endLoading */
    (function () {
      var root = document.documentElement, timer = 0;
      var done = function () { clearTimeout(timer); root.classList.remove('miku-loading'); };
      root.classList.add('miku-loading');
      window.addEventListener('load', done);
      timer = setTimeout(done, 2500);
      window.preloader = {
        initLoading: function () { clearTimeout(timer); if (root.getAttribute('data-miku-transition') === 'stage' && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) return; timer = setTimeout(function () { root.classList.add('miku-loading'); timer = setTimeout(done, 8000); }, 300); },
        endLoading: done
      };
    })();
  </script>
  <?php endif; ?>
  <?php if (!in_array('oshi', $mikuOff)) : ?>
  <script>try{var mikuOshi=localStorage.getItem('miku_oshi');if(/^(rin|len|luka|kaito|meiko)$/.test(mikuOshi))document.documentElement.setAttribute('data-oshi',mikuOshi)}catch(e){}</script>
  <?php endif; ?>
  <meta content="always" name="referrer">
  <?php if (trim((string) $this->options->Sitefavicon) !== "") : ?>
  <link rel="icon" type="image/png" href="<?php $this->options->Sitefavicon() ?>">
  <?php else : /* miku: 没设网站图标时用主题自带的葱绿 ✦ */ ?>
  <link rel="icon" type="image/svg+xml" href="<?php $this->options->themeUrl('img/miku-star.svg'); ?>">
  <?php endif; ?>
  <meta charset="<?php $this->options->charset(); ?>">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="renderer" content="webkit">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
  <meta name="theme-color" content="<?php $this->options->themeColor() ?>">
  <?php if (function_exists('Miku_Pwa_On')) : /* miku: 装到桌面 / 离线页 */ ?>
  <?php if (Miku_Pwa_On()) : ?>
  <link rel="manifest" href="<?php echo htmlspecialchars(Miku_Pwa_Url('miku_manifest=' . MIKU_PWA_VER)); ?>">
  <link rel="apple-touch-icon" href="<?php echo htmlspecialchars(Miku_Pwa_Url('miku_icon=180')); ?>">
  <?php endif; ?>
  <script>
    (() => {
      if (!('serviceWorker' in navigator) || !window.isSecureContext) return;
      const sw = <?php echo json_encode(Miku_Pwa_Url('miku_sw=1'), JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP); ?>;
      <?php if (Miku_Pwa_On()) : ?>
      /* 等页面加载完再注册，不和首屏抢网络；外部资源迟迟不完时最多等 4 秒 */
      let done = false;
      const go = () => { if (done) return; done = true; navigator.serviceWorker.register(sw).catch(() => {}); };
      if (document.readyState === 'complete') go(); else { addEventListener('load', go, { once: true }); setTimeout(go, 4000); }
      <?php else : ?>
      /* 后台关掉了：让已装的离线脚本更新成「注销自己、清空缓存」的版本；更新失败就直接注销 */
      navigator.serviceWorker.getRegistrations().then((rs) => rs.forEach((r) => {
        const w = r.active || r.waiting || r.installing;
        if (w && w.scriptURL.indexOf('miku_sw=') > -1) r.update().catch(() => r.unregister());
      }));
      <?php endif; ?>
    })();
  </script>
  <?php endif; ?>
  <title><?php $this->archiveTitle(array(
            'category'  =>  _t('分类 %s 下的文章'),
            'search'    =>  _t('包含关键字 %s 的文章'),
            'tag'       =>  _t('标签 %s 下的文章'),
            'author'    =>  _t('%s 发布的文章')
          ), '', ' - '); ?><?php $this->options->title(); ?></title>
  <!-- 使用url函数转换相关路径 -->
  <link rel="preconnect" href="//<?php $this->options->jsdelivrLink() ?>" />
  <!--<link rel="stylesheet" href="https://cdn.jsdmirror.com/npm/justifiedGallery/dist/css/justifiedGallery.min.css">-->
  <link rel="stylesheet" href="<?php $this->options->themeUrl('index.css?v1.7.3'); ?>">
  <link rel="stylesheet" href="<?php $this->options->themeUrl('css/style.css?v1.8.2'); ?>">
  <link rel="stylesheet" href="<?php $this->options->themeUrl('css/miku.css?v3.34.3'); ?>">
  <?php /* miku: 文章页样式。文章和独立页面同步加载；其他页面异步加载，PJAX 切到文章时已经在缓存里 */ ?>
  <?php if ($this->is('single')) : ?>
  <link rel="stylesheet" href="<?php $this->options->themeUrl('css/miku-post.css?v1.12.2'); ?>">
  <?php else : ?>
  <link rel="stylesheet" href="<?php $this->options->themeUrl('css/miku-post.css?v1.12.2'); ?>" media="print" onload="this.media='all'">
  <?php endif; ?>
  <?php
  /* miku: 按需加载的样式。独立页面、分类 / 标签列表、404 同步加载 miku-pages.css，首页和文章页异步加载（PJAX 切过去时已在缓存里）；
   * 卡片和转场的样式只在后台打开了对应功能时加载。 */
  $mikuLiveSet = (string) $this->options->mikuLive;
  $mikuCssLive = $mikuLiveSet !== 'off' && ($mikuLiveSet !== 'custom' || (trim((string) $this->options->mikuLiveName) !== '' && trim((string) $this->options->mikuLiveDate) !== ''));
  $mikuCssMusic = in_array((string) $this->options->mikuMusic, array('meting', 'custom'), true);
  $mikuCssCut = $this->options->EnablePjax === 'on' && !in_array($this->options->mikuTransition, array('light', 'off'), true);
  ?>
  <?php if (!$this->is('index') && !$this->is('post')) : ?>
  <link rel="stylesheet" href="<?php $this->options->themeUrl('css/miku-pages.css?v1.2.0'); ?>">
  <?php else : ?>
  <link rel="stylesheet" href="<?php $this->options->themeUrl('css/miku-pages.css?v1.2.0'); ?>" media="print" onload="this.media='all'">
  <?php endif; ?>
  <?php if ($mikuCssLive || $mikuCssMusic || $this->options->mikuTodaySong !== 'off') : ?>
  <link rel="stylesheet" href="<?php $this->options->themeUrl('css/miku-widgets.css?v1.1.0'); ?>">
  <?php endif; ?>
  <?php if ($mikuCssCut) : ?>
  <link rel="stylesheet" href="<?php $this->options->themeUrl('css/miku-cut.css?v1.0.0'); ?>">
  <?php endif; ?>
  <?php if ($this->options->mikuFontCjk !== 'off'): ?>
  <!-- miku: 中文圆体（寒蝉全圆体，SIL OFL 1.1）。按字切片，只下载页面用到的部分；异步加载，不阻塞渲染 -->
  <link rel="stylesheet" href="https://<?php $this->options->jsdelivrLink() ?>/npm/@chinese-fonts/hcqyt@2.0.0/dist/ChillRoundFRegular/result.css" media="print" onload="this.media='all'">
  <?php endif; ?>
  <?php /* miku: 首页大图的样式放进 <head>。它原本只在首页模板里输出，开启 PJAX 后从其他页面跳回首页会丢图 */ ?>
  <?php if ($mikuHeroDay !== ''): ?>
  <style>
    #page-header.full_page { background-image: <?php echo $mikuCssUrl($mikuHeroDay); ?>; }
    [data-theme="dark"] #page-header.full_page { background-image: <?php echo $mikuCssUrl($mikuHeroNight); ?>; }
    .error404 #error-wrap .error-content .error-img { background-image: <?php echo $mikuCssUrl($mikuHeroDay); ?>; }
    [data-theme="dark"] .error404 #error-wrap .error-content .error-img { background-image: <?php echo $mikuCssUrl($mikuHeroNight); ?>; }
    <?php if (!empty($this->options->mobileHeaderImg)): ?>
    @media screen and (max-width: 768px) {
      #page-header.full_page,
      [data-theme="dark"] #page-header.full_page { background-image: <?php echo $mikuCssUrl($this->options->mobileHeaderImg); ?>; }
    }
    <?php endif; ?>
  </style>
  <?php endif; ?>
  <!--魔改美化-->
  <?php if (!empty($this->options->beautifyBlock) && in_array('ShowBeautifyChange', $this->options->beautifyBlock)) : ?>
    <link rel="stylesheet" href="<?php $this->options->themeUrl('css/custom.css?v1.8.1'); ?>">
  <?php endif; ?>
  <!--百度统计-->
  <?php if ($this->options->baidustatistics != "") : ?>
    <script>
      var _hmt = _hmt || [];
      (function() {
        var hm = document.createElement("script");
        hm.src = "https://hm.baidu.com/hm.js?<?php $this->options->baidustatistics(); ?>";
        var s = document.getElementsByTagName("script")[0];
        s.parentNode.insertBefore(hm, s);
      })();
    </script>
  <?php endif; ?>
  <!--谷歌AdSense广告-->
  <?php if ($this->options->googleadsense != "") : ?>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?php $this->options->googleadsense(); ?>" crossorigin="anonymous"></script>
  <?php endif; ?>
  <!--图标库-->
  <link href="https://at.alicdn.com/t/font_3159629_5bvsat8p5l.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://lib.baomitu.com/font-awesome/6.5.1/css/all.min.css">
  <!--其余静态文件-->
  <link rel="stylesheet" href="<?php cdnBaseUrl() ?>/css/fancybox.css">
  <link rel="stylesheet" href="<?php cdnBaseUrl() ?>/css/OwO.min.css">
  <?php if (!empty($this->options->beautifyBlock) && in_array('showSnackbar', $this->options->beautifyBlock)) : ?>
    <link rel="stylesheet" href="<?php $this->options->themeUrl('/css/snackbar.min.css') ?>" media="print" onload="this.media='all'">
    <script src="<?php $this->options->themeUrl('js/snackbar.min.js') ?>"></script>
  <?php endif; ?>
  <?php if (!empty($this->options->beautifyBlock) && in_array('showLazyloadBlur', $this->options->beautifyBlock)) : ?>
    <style>
      <?php if ($this->options->themeFontSize != "") : ?> :root {
        --global-font-size: <?php $this->options->themeFontSize() ?>;
      }

      <?php endif ?>img[data-lazy-src]:not(.loaded) {
        filter: blur(10px) brightness(1);
      }

      img[data-lazy-src].error {
        filter: none;
      }

      <?php $this->options->CustomCSS() ?>
    </style>
  <?php endif; ?>
  <?php if (!empty($this->options->sidebarBlock) && !in_array('ShowMobileSide', $this->options->sidebarBlock)) : ?>
    <style>
      @media screen and (max-width:900px) {

        #aside-content .card-info,
        #aside-content .card-announcement,
        #aside-content .card-recent-post,
        #aside-content #card-newest-comments,
        #aside-content .card-categories,
        #aside-content .card-tags,
        #aside-content .card-archives,
        #aside-content .card-webinfo {
          display: none;
        }
      }

      ins.adsbygoogle[data-ad-status="unfilled"] {
        display: none !important;
      }
    </style>
  <?php endif; ?>
  <!--额外的-->
  <script>
    const GLOBAL_CONFIG = {
      root: "/",
      algolia: void 0,
      localSearch: {
        path: <?php echo json_encode(rtrim($this->options->themeUrl, '/') . '/api/api.php?action=search'); ?>,
        languages: {
          hits_empty: "未找到与 “${query}” 相关内容",
          query_too_short: "请输入至少 2 个字的关键词",
          search_error: "搜索失败，请稍后重试"
        }
      },
      translate: {
        defaultEncoding: <?php $this->options->DefaultEncoding() ?>,
        translateDelay: 0,
        msgToTraditionalChinese: "繁",
        msgToSimplifiedChinese: "简"
      },
      noticeOutdate: void 0,
      highlight: {
        plugin: "highlighjs",
        highlightCopy: !0,
        highlightLang: !0,
        highlightHeightLimit: <?php
          if ($this->options->CodeBlockHeightLimit === null) {
            echo 200;
          } elseif (is_numeric($this->options->CodeBlockHeightLimit) && intval($this->options->CodeBlockHeightLimit) > 0) {
            echo intval($this->options->CodeBlockHeightLimit);
          } else {
            echo 'false';
          }
        ?>
      },
      copy: {
        success: "复制成功",
        error: "复制错误",
        noSupport: "浏览器不支持"
      },
      relativeDate: {
        homepage: !0,
        post: !0
      },
      runtime: "天",
      date_suffix: {
        just: "",
        min: "",
        hour: "",
        day: "",
        month: ""
      },
      copyright: undefined,
      lightbox: "fancybox",
      Snackbar: {
        "chs_to_cht": "你已切换为繁体",
        "cht_to_chs": "你已切换为简体",
        "day_to_night": "你已切换为深色模式",
        "night_to_day": "你已切换为浅色模式",
        "bgLight": "#49b1f5",
        "bgDark": "#121212",
        "position": "<?php $this->options->SnackbarPosition() ?>"
      },
      source: {
        justifiedGallery: {
          js: "https://<?php $this->options->jsdelivrLink() ?>/npm/flickr-justified-gallery@2.1.2/dist/fjGallery.min.js",
          css: "https://<?php $this->options->jsdelivrLink() ?>/npm/flickr-justified-gallery@2.1.2/dist/fjGallery.min.css"
        }
      },
      isPhotoFigcaption: <?php echo ($this->options->PhotoFigcaption === 'on') ? 'true' : 'false'; ?>,
      islazyload: !0,
      isAnchor: <?php echo ($this->options->AnchorAutoUpdate === 'off') ? 'false' : 'true'; ?>,
      percent: {
        toc: !0,
        rightside: !0
      },
      turnstile: '<?php echo $this->options->turnstileSiteKey ?>',
    }
    var saveToLocal = {
      set: function setWithExpiry(key, value, ttl) {
        const now = new Date()
        const expiryDay = ttl * 86400000
        const item = {
          value: value,
          expiry: now.getTime() + expiryDay,
        }
        localStorage.setItem(key, JSON.stringify(item))
      },
      get: function getWithExpiry(key) {
        const itemStr = localStorage.getItem(key)

        if (!itemStr) {
          return undefined
        }
        const item = JSON.parse(itemStr)
        const now = new Date()

        if (now.getTime() > item.expiry) {
          localStorage.removeItem(key)
          return undefined
        }
        return item.value
      }
    }
    const getScript = url => new Promise((resolve, reject) => {
      const script = document.createElement('script')
      script.src = url
      script.async = true
      script.onerror = reject
      script.onload = script.onreadystatechange = function() {
        const loadState = this.readyState
        if (loadState && loadState !== 'loaded' && loadState !== 'complete') return
        script.onload = script.onreadystatechange = null
        resolve()
      }
      document.head.appendChild(script)
    })
  </script>
  <?php
  $disableToc = !empty($GLOBALS['BUTTERFLY_DISABLE_TOC']);
  $currentShowToc = (($this->is('single') || $this->is('page')) && !$disableToc) ? getThemeFieldValue($this->cid, 'ShowToc', 'show') : 'off';
  ?>
  <script id="config-diff" data-pjax>
    var GLOBAL_CONFIG_SITE = {
      isPost: !0,
      isHome: !0,
      isHighlightShrink: !0,
      isToc: <?php echo $currentShowToc === 'off' ? 0 : 1; ?>,
    }
  </script>
  <?php if ($this->is('post')) : ?>
    <script id="config_change" data-pjax>
      var GLOBAL_CONFIG_SITE = {
        isPost: !0,
        isHome: !0,
        isHighlightShrink: !1,
        isToc: <?php echo $currentShowToc === 'off' ? 0 : 1; ?>,
      }
    </script>
  <?php else : ?>
    <script id="config_change" data-pjax>
      var GLOBAL_CONFIG_SITE = {
        isPost: !1,
        isHome: !0,
        isHighlightShrink: !1,
        isToc: <?php echo $currentShowToc === 'off' ? 0 : 1; ?>,
      }
    </script>
  <?php endif; ?>
  <noscript>
    <style type="text/css">
      #nav {
        opacity: 1
      }

      .justified-gallery img {
        opacity: 1
      }

      #recent-posts time,
      #post-meta time {
        display: inline !important
      }
    </style>
  </noscript>
  <script>
    (e => {
      e.saveToLocal = {
        set: (e, t, a) => {
          if (0 === a) return;
          const o = {
            value: t,
            expiry: Date.now() + 864e5 * a
          };
          localStorage.setItem(e, JSON.stringify(o))
        },
        get: e => {
          const t = localStorage.getItem(e);
          if (!t) return;
          const a = JSON.parse(t);
          if (!(Date.now() > a.expiry)) return a.value;
          localStorage.removeItem(e)
        }
      }, 
      e.getScript = (e, t = {}) => new Promise(((a, o) => {
        const c = document.createElement("script");
        c.src = e, c.async = !0, c.onerror = o, c.onload = c.onreadystatechange = function() {
          const e = this.readyState;
          e && "loaded" !== e && "complete" !== e || (c.onload = c.onreadystatechange = null, a())
        }, Object.keys(t).forEach((e => {
          c.setAttribute(e, t[e])
        })), document.head.appendChild(c)
      })), 
      e.getCSS = (e, t = !1) => new Promise(((a, o) => {
        const c = document.createElement("link");
        c.rel = "stylesheet", c.href = e, t && (c.id = t), c.onerror = o, c.onload = c.onreadystatechange = function() {
          const e = this.readyState;
          e && "loaded" !== e && "complete" !== e || (c.onload = c.onreadystatechange = null, a())
        }, document.head.appendChild(c)
      })), 
      e.activateDarkMode = () => {
        document.documentElement.setAttribute("data-theme", "dark"), null !== document.querySelector('meta[name="theme-color"]') && document.querySelector('meta[name="theme-color"]').setAttribute("content", "#0d0d0d")
      }, 
      e.activateLightMode = () => {
        document.documentElement.setAttribute("data-theme", "light"), null !== document.querySelector('meta[name="theme-color"]') && document.querySelector('meta[name="theme-color"]').setAttribute("content", "#ffffff")
      };
      const t = saveToLocal.get("theme");
      
      // 1. 将 PHP 输出包裹在引号中并转为整数，防止后台配置为空时 JS 语法报错崩溃
      const darkModeSetting = parseInt('<?php $this->options->darkModeSelect() ?>', 10);
      
      // 2. 统一判断模式
      const isDarkMode = darkModeSetting === 4,
            isLightMode = darkModeSetting === 1,
            isSystemMode = darkModeSetting === 2,
            isTimeMode = !isDarkMode && !isLightMode && !isSystemMode;

      // 按时间模式：系统是深色，或者现在在深色时段，就用深色。手动切换过时页面载入以手动为准，miku.js 到点再接管
      if (isTimeMode) {
        const media = window.matchMedia("(prefers-color-scheme: dark)");
        e.mikuAutoTheme = () => { const h = new Date().getHours(); return media.matches || <?php darkTimeFunc() ?>; };
      }
      
      if (void 0 === t) {
        if (isLightMode) {
          activateLightMode();
        } 
        else if (isDarkMode) {
          activateDarkMode();
        } 
        else if (isSystemMode) {
          // 跟随系统模式
          const media = window.matchMedia("(prefers-color-scheme: dark)");
          media.matches ? activateDarkMode() : activateLightMode();
      
          // 【重要修复】只在“跟随系统”模式下，才注册系统主题切换监听器
          media.addEventListener("change", e => {
            if (void 0 === saveToLocal.get("theme")) {
              e.matches ? activateDarkMode() : activateLightMode();
            }
          });
        } 
        else if (isTimeMode) {
          e.mikuAutoTheme() ? activateDarkMode() : activateLightMode();
        }
      } else {
        // 用户手动切换过，以本地缓存为准
        "light" === t ? activateLightMode() : activateDarkMode();
      }
      const d = saveToLocal.get("aside-status");
      void 0 !== d && ("hide" === d ? document.documentElement.classList.add("hide-aside") : document.documentElement.classList.remove("hide-aside"));
      /iPad|iPhone|iPod|Macintosh/.test(navigator.userAgent) && document.documentElement.classList.add("apple")
    })(window)
  </script>
  <style type="text/css" data-typed-js-css="true">
    .typed-cursor {
      opacity: 1;
    }

    .typed-cursor.typed-cursor--blink {
      animation: typedjsBlink 0.7s infinite;
      -webkit-animation: typedjsBlink 0.7s infinite;
      animation: typedjsBlink 0.7s infinite;
    }

    @keyframes typedjsBlink {
      50% {
        opacity: 0.0;
      }
    }

    @-webkit-keyframes typedjsBlink {
      0% {
        opacity: 1;
      }

      50% {
        opacity: 0.0;
      }

      100% {
        opacity: 1;
      }
    }
  </style>
  <!--额外的-->

  <?php if ($this->options->EnableCustomColor === 'true') : ?>
    <style>
      ::-webkit-scrollbar-thumb {
        background-color: <?php $this->options->CustomColorMain() ?> !important;
      }

      :root {
        --btn-hover-color: <?php $this->options->CustomColorButtonHover() ?>;
        --btn-bg: <?php $this->options->CustomColorButtonBG() ?>;
        --text-bg-hover: <?php $this->options->CustomColorButtonBG() ?>;
        --hr-before-color: <?php $this->options->CustomColorButtonBG() ?>;
        --text-bg-hover: <?php $this->options->CustomColorMain() ?>;
        --hr-border: <?php $this->options->CustomColorMain() ?>;
      }

      ::selection,
      #aside-content #card-toc .toc-content .toc-link.active {
        background: <?php $this->options->CustomColorSelection() ?>;
      }

      #page-header.nav-fixed #nav #site-name:hover,
      #page-header.nav-fixed #nav #toggle-menu:hover,
      #page-header.nav-fixed #nav #menus .menus_items .menus_item a:hover,
      #aside-content #card-toc .toc-content .toc-link:hover,
      #recent-posts>.recent-post-item>.recent-post-info>.article-title:hover,
      #aside-content .aside-list>.aside-list-item .content>.comment:hover,
      #aside-content .aside-list>.aside-list-item .content>.title:hover,
      .widget-list a:hover,
      .post-copyright-info a:hover,
      .article-sort-item-title:hover,
      .search-dialog .search-nav,
      #page-header.nav-fixed #nav a:hover,
      .search-dialog .search-nav .search-close-button:hover {
        color: <?php $this->options->CustomColorMain() ?>;
      }

      #nav .site-page:not(.child):after {
        background-color: <?php $this->options->CustomColorMain() ?>
      }

      #local-search .search-dialog .local-search-box input {
        border: 2px solid <?php $this->options->CustomColorMain() ?> !important;
      }

      #aside-content .card-archives ul.card-archive-list>.card-archive-list-item a:hover,
      #aside-content .card-categories ul.card-category-list>.card-category-list-item a:hover {
        background-color: var(--btn-bg);
      }

      #aside-content .card-tag-cloud a:hover {
        color: <?php $this->options->CustomColorMain() ?> !important;
      }
    </style>
  <?php endif ?>
  <?php $mikuCardOn = $this->is('single') && $this->options->mikuCard !== 'off' && function_exists('Miku_Card_Url'); ?>
  <?php $this->header('generator=&' . ($mikuCardOn ? '&social=0' : '')); ?>
  <?php if ($mikuCardOn) : /* miku: 分享卡片。自己输出一套社交标签，卡片类型改成大图 */
    $mikuCardImg = htmlspecialchars(Miku_Card_Url($this), ENT_QUOTES, 'UTF-8');
    $mikuDesc = trim(preg_replace('/\[\/?(?:lyrics|song)[^\]]*\]/u', ' ', (string) $this->getArchiveDescription())); ?>
  <meta property="og:type" content="article" />
  <meta property="og:url" content="<?php echo htmlspecialchars((string) $this->getArchiveUrl(), ENT_QUOTES, 'UTF-8'); ?>" />
  <meta name="twitter:title" property="og:title" itemprop="name" content="<?php echo htmlspecialchars((string) ($this->getArchiveTitle() ?? $this->options->title)); ?>" />
  <meta name="twitter:description" property="og:description" itemprop="description" content="<?php echo htmlspecialchars(preg_replace('/\s+/u', ' ', $mikuDesc)); ?>" />
  <meta property="og:site_name" content="<?php echo htmlspecialchars((string) $this->options->title); ?>" />
  <meta property="og:image" content="<?php echo $mikuCardImg; ?>" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:image" content="<?php echo $mikuCardImg; ?>" />
  <meta name="twitter:domain" content="<?php echo htmlspecialchars((string) $this->options->siteDomain, ENT_QUOTES, 'UTF-8'); ?>" />
  <?php endif; ?>
  <?php $this->options->CustomHead() ?>
  <?php if (is_array($this->options->beautifyBlock) && in_array('showNoAlertSearch', $this->options->beautifyBlock)) : ?>
    <style>
      #dSearch {
        display: inline-block;
      }

      #dSearch>input {
        border: none;
        opacity: 1;
        outline: none;
        width: 35px;
        text-indent: 2px;
        transition: all .5s;
        background: transparent;
      }

      #page-header.nav-fixed #nav ::placeholder,
      #page-header.nav-fixed #nav input {
        color: var(--font-color);
      }

      #nav ::placeholder,
      #nav input {
        color: var(--light-grey);
      }

      #page-header.not-top-img #nav ::placeholder,
      #page-header.not-top-img #nav input {
        color: var(--font-color);
        text-shadow: none;
      }

      #page-header.nav-fixed #nav a:hover {
        color: unset;
      }
    </style>
  <?php endif ?>
  <?php if ($this->options->TextAlignJustify === 'on'): ?>
    <style>#article-container { text-align: justify; }</style>
  <?php endif; ?>
  <?php
    $codeHeightLimit = ($this->options->CodeBlockHeightLimit === null)
      ? 200
      : (is_numeric($this->options->CodeBlockHeightLimit) ? intval($this->options->CodeBlockHeightLimit) : 0);
    if ($codeHeightLimit > 0):
  ?>
    <style>#article-container .code-expand-btn:not(.expand-done)~table, #article-container .code-expand-btn:not(.expand-done)~pre { height: <?php echo $codeHeightLimit; ?>px; }</style>
  <?php endif; ?>
  <?php /* miku: 上游在这里输出首页大图；Miku 线已在本文件开头按日 / 夜分别输出（mikuHeroDay / mikuHeroNight），不再重复 */ ?>
</head>

<body>
  <?php renderFileCachePermissionWarning(); ?>
  <script src="<?php $this->options->themeUrl('/js/main.js?v1.8.3'); ?>"> </script>
  <script src="<?php $this->options->themeUrl('/js/utils.js?v1.7.3'); ?>"> </script>
  <script src="<?php $this->options->themeUrl('/js/external-link-confirm.js?v1.0.0'); ?>"> </script>
  <script src="<?php $this->options->themeUrl('/js/tw_cn.js?v1.7.3'); ?>"> </script>
  <?php if (is_array($this->options->beautifyBlock) && !in_array('showNoAlertSearch', $this->options->beautifyBlock)) : ?>
    <script src="<?php $this->options->themeUrl('/js/local-search.js'); ?>"> </script>
  <?php endif ?>

  <script src="<?php cdnBaseUrl() ?>/js/instantpage.min.js" type = "module"></script>
  <script src="<?php cdnBaseUrl() ?>/js/medium-zoom.min.js"> </script>
  <script src="<?php cdnBaseUrl() ?>/js/dream-msg.min.js"></script>
  <script src="<?php cdnBaseUrl() ?>/js/lazyload.iife.min.js"></script>
  <script src="<?php cdnBaseUrl() ?>/js/fancybox.umd.js"></script>
  <script src="<?php cdnBaseUrl() ?>/js/OwO.min.js"></script>
  <script src="<?php cdnBaseUrl() ?>/js/artplayer.js"> </script>

  <!--[if lt IE 8]>
    <div class="browsehappy" role="dialog"><?php _e('当前网页 <strong>不支持</strong> 你正在使用的浏览器. 为了正常的访问, 请 <a href="http://browsehappy.com/">升级你的浏览器</a>'); ?>.</div>
<![endif]-->
  <!--移动导航栏-->
  <div id="sidebar">
    <div id="menu-mask" style="display: none;"></div>
    <div id="sidebar-menus" class="">
      <div class="avatar-img is-center">
        <img src="<?php echo getAuthorAvatarUrl(); ?>" onerror="this.onerror=null;this.src='https://<?php $this->options->jsdelivrLink() ?>/npm/hexo-butterfly@1.0.0/themes/butterfly/source/img/friend_404.gif'" alt="avatar">
      </div>
      <div class="site-data">
        <div class="card-info-data site-data is-center">
          <a href="<?php $this->options->archivelink() ?>">
            <div class="headline">文章</div>
            <div class="length-num">
              <?php Typecho_Widget::widget('Widget_Stat')->to($stat); ?><?php $stat->publishedPostsNum() ?>
            </div>
          </a>
          <a href="<?php $this->options->tagslink() ?>">
            <div class="headline">标签</div>
            <div class="length-num"><?php echo tagsNum(); ?></div>
          </a>
          <a href="<?php $this->options->categorylink() ?>">
            <div class="headline">
              分类
            </div>
            <div class="length-num">
              <?php Typecho_Widget::widget('Widget_Stat')->to($stat); ?><?php $stat->categoriesNum() ?>
            </div>
          </a>
        </div>
      </div>
      <hr>
      <div class="menus_items">
        <div class="menus_item">
          <a class="site-page" href="<?php $this->options->siteUrl(); ?>"><i class="fa-fw fas fa-home"></i><span> 首页</span></a>
        </div>
        <?php if ($this->options->EnableAutoHeaderLink === 'on') : ?>
          <?php $this->widget('Widget_Contents_Page_List')->to($pages); ?> <?php while ($pages->next()) : ?>
            <div class="menus_item">
              <a<?php if ($this->is('page', $pages->slug)) : ?><?php endif; ?> class="site-page" href="<?php $pages->permalink(); ?>">
                <?php switch ($pages->title) {
                                                                                case "友链":
                                                                                  echo "<i class='fa-fw fas fa-link'></i>";
                                                                                  break;
                                                                                case "关于":
                                                                                  echo "<i class='fa-fw fas fa-user'></i>";
                                                                                  break;
                                                                                case "留言":
                                                                                  echo "<i class='fa-fw fas fa-comment-dots'></i>";
                                                                                  break;
                                                                                case "归档":
                                                                                  echo "<i class='fa-fw fas fa-archive'></i>";
                                                                                  break;
                                                                                case "标签":
                                                                                  echo "<i class='fa-fw fas fa-tags'></i>";
                                                                                  break;
                                                                                case "分类":
                                                                                  echo "<i class='fa-fw fas fa-folder-open'></i>";
                                                                                  break;
                                                                                case "留言板":
                                                                                  echo "<i class='fa-fw fa fa-comment-dots'></i>";
                                                                                  break;
                                                                                default:
                                                                                  echo "<i class='fa-fw fa fa-coffee'></i>";
                                                                              } ?>
                <span><?php $pages->title(); ?></span>
                </a>
            </div>
          <?php endwhile; ?>
        <?php endif; ?>
        <?php $this->options->CustomHeaderLink() ?>
      </div>
    </div>
  </div>
  <!--移动导航栏-->
