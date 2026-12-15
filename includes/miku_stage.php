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
        echo '<script>window.mikuLive = ' . json_encode($mikuLiveConf, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) . ';</script>' . "\n";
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
        echo '<script>window.mikuCut = ' . json_encode(array('day' => $mikuCutDay, 'night' => $mikuCutNight, 'mode' => $mikuCutMode), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) . ';</script>' . "\n";
    }
}
?>
<script src="<?php $this->options->themeUrl('js/miku.js?v3.11.0'); ?>"></script>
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
    echo '<script>window.mikuMusic = ' . json_encode($mikuMusicConf, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) . ';</script>' . "\n";
    if ($mikuMusicReady) {
    echo '<script src="'; $this->options->themeUrl('js/miku-music.js?v1.0.1'); echo '" defer></script>' . "\n";
    }
}
?>
