<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<div id="miku-stage-progress" aria-hidden="true"></div>
<?php
/* miku: NEXT LIVE 倒计时卡片的设置，交给 js/miku.js */
$mikuLiveMode = in_array($this->options->mikuLive, array('custom', 'off'), true) ? $this->options->mikuLive : 'birthday';
if ($mikuLiveMode !== 'off') {
    $mikuLiveConf = array('mode' => $mikuLiveMode);
    if ($mikuLiveMode === 'custom') {
        $mikuLiveConf['name'] = trim((string) $this->options->mikuLiveName);
        $mikuLiveConf['date'] = trim((string) $this->options->mikuLiveDate);
        $mikuLiveConf['url'] = trim((string) $this->options->mikuLiveUrl);
    }
    if ($mikuLiveMode === 'birthday' || ($mikuLiveConf['name'] !== '' && $mikuLiveConf['date'] !== '')) {
        echo '<script>window.mikuLive = ' . json_encode($mikuLiveConf, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE) . ';</script>' . "\n";
    }
}
?>
<?php
/* miku: 舞台切换转场的图片（config/miku_config.php「舞台切换的图片」）。留空用首页大图，和 includes/header_com.php 同样的取法 */
$mikuCutMode = in_array($this->options->mikuCutPicMode, array('figure', 'off'), true) ? $this->options->mikuCutPicMode : 'cover';
if ($mikuCutMode !== 'off') {
    $mikuCutDay = trim((string) $this->options->mikuCutPic);
    $mikuCutNight = $mikuCutDay;
    if ($mikuCutDay === '') {
        $mikuCutDay = trim((string) $this->options->mikuHeroDay) !== '' ? trim((string) $this->options->mikuHeroDay) : trim((string) $this->options->headerimg);
        $mikuCutNight = trim((string) $this->options->mikuHeroNight) !== '' ? trim((string) $this->options->mikuHeroNight) : $mikuCutDay;
    }
    if ($mikuCutDay !== '') {
        echo '<script>window.mikuCut = ' . json_encode(array('day' => $mikuCutDay, 'night' => $mikuCutNight, 'mode' => $mikuCutMode), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE) . ';</script>' . "\n";
    }
}
?>
<script src="<?php $this->options->themeUrl('js/miku.js?v4.7.0'); ?>"></script>
<?php
/* miku: 按需加载的脚本。用不到的功能不下载：图表配色只在开了 Mermaid / Chart.js 时加载，
 * 转场只加载后台选中的那一种（并且要开 PJAX），倒计时、应援色关掉就不加载。 */
$mikuJs = function ($file) { echo '<script src="'; $this->options->themeUrl('js/' . $file); echo '" defer></script>' . "\n"; };
if ($this->options->EnableMermaid === 'on' || $this->options->EnableChartJs === 'on') {
    echo '<script src="'; $this->options->themeUrl('js/miku-charts.js?v1.0.0'); echo '"></script>' . "\n";
}
if (isset($mikuLiveConf) && ($mikuLiveMode === 'birthday' || ($mikuLiveConf['name'] !== '' && $mikuLiveConf['date'] !== ''))) $mikuJs('miku-live.js?v1.0.0');
if ($this->options->mikuOshi !== 'off') $mikuJs('miku-oshi.js?v1.1.0');
if ($this->options->EnablePjax === 'on') {
    $mikuTr = in_array($this->options->mikuTransition, array('light', 'wipe', 'off'), true) ? $this->options->mikuTransition : 'stage';
    if ($mikuTr === 'stage') $mikuJs('miku-cut.js?v1.0.0');
    if ($mikuTr === 'wipe') $mikuJs('miku-wipe.js?v1.0.0');
}
$mikuJs('miku-fun.js?v1.3.1');
?>
<?php
/* miku: NOW PLAYING 音乐卡片（config/miku_config.php「NOW PLAYING」；js/miku-music.js 负责画卡片和播放器） */
$mikuMusicMode = (string) $this->options->mikuMusic;
if ($mikuMusicMode === 'meting' || $mikuMusicMode === 'custom') {
    $mikuMusicConf = array('cdn' => 'https://' . $this->options->jsdelivrLink, 'mode' => $mikuMusicMode);
    if ($mikuMusicMode === 'meting') {
        $mikuMusicConf['server'] = (string) $this->options->mikuMusicServer ?: 'netease';
        $mikuMusicConf['type'] = (string) $this->options->mikuMusicType ?: 'playlist';
        $mikuMusicConf['id'] = trim((string) $this->options->mikuMusicId);
        $mikuMusicConf['api'] = trim((string) $this->options->mikuMusicApi);
    } else {
        $mikuMusicConf['list'] = array();
        foreach (preg_split('/\r\n|\r|\n/', (string) $this->options->mikuMusicList) as $mikuLine) {
            $mikuCols = array_map('trim', explode('|', $mikuLine));
            if (count($mikuCols) >= 3 && $mikuCols[2] !== '') {
                $mikuMusicConf['list'][] = array('name' => $mikuCols[0], 'artist' => $mikuCols[1], 'url' => $mikuCols[2], 'cover' => isset($mikuCols[3]) ? $mikuCols[3] : '');
            }
        }
    }
    // 没填歌单 ID、或手写列表一首也没有时不出卡片
    $mikuMusicReady = $mikuMusicMode === 'meting' ? $mikuMusicConf['id'] !== '' : count($mikuMusicConf['list']) > 0;
    if ($mikuMusicReady)
    echo '<script>window.mikuMusic = ' . json_encode($mikuMusicConf, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE) . ';</script>' . "\n";
    if ($mikuMusicReady) {
    echo '<script src="'; $this->options->themeUrl('js/miku-music.js?v1.0.2'); echo '" defer></script>' . "\n";
    }
}
?>
