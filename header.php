<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('includes/header_com.php'); ?>
<body style="zoom: 1;">
    <div id="web_bg"></div>
<div class="page" id="body-wrap">
<?php if (is_array($this->options->beautifyBlock) && in_array('ShowTopimg',$this->options->beautifyBlock)): ?>
<header class="full_page" id="page-header">
        <div id="site-info">
            <h1 id="site-title"><?php $this->options->description() ?></h1>
            <div id="site-subtitle">
                <span id="subtitle"></span>
            </div>
        </div>
        <div id="scroll-down"><i class="fas fa-angle-down scroll-down-effects"></i></div>
<?php if ($this->options->mikuBeam !== 'off') : /* miku: 夜间舞台灯，只在夜间显示，样式在 css/miku.css「舞台灯」 */ ?>
        <div class="miku-beams" aria-hidden="true"><i></i><i></i><i></i></div>
<?php endif; ?>
<?php if ($this->options->mikuTicker !== 'off') : /* miku: 首屏底部的滚动字幕带，样式在 css/miku.css「字幕带」 */
    $mikuTick = trim((string) $this->options->mikuTickerText);
    if ($mikuTick === '') $mikuTick = $this->options->title . ' ✦ 昼の企画展 ✦ 夜のライブ ✦ NOW ON STAGE';
    $mikuTick = htmlspecialchars($mikuTick, ENT_QUOTES, 'UTF-8'); ?>
        <div class="miku-ticker" aria-hidden="true"><div class="miku-ticker-back"></div><div class="miku-ticker-band"><div class="miku-ticker-track"><?php for ($i = 0; $i < 6; $i++) echo '<span>✦ ' . $mikuTick . '&ensp;</span>'; ?></div></div></div>
<?php endif; ?>
<?php else: ?>        
<header class="not-top-img" id="page-header">        
<?php endif; ?>      
<?php  $this->need('public/nav.php'); ?>
</header>
