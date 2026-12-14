<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit;
/* miku: 主题自己的小工具函数。由 includes/header_com.php 开头 require_once，模板里都能用。 */

if (!function_exists('mikuTrackLength')) {
    /**
     * 把文章的阅读时长写成歌曲时长「03:12」。
     * 和文章页「阅读时长」同一个速度：中文每分钟 400 字；另外把英文单词按每分钟 220 个算进去。
     */
    function mikuTrackLength($text)
    {
        $text = strip_tags((string) $text);
        $cjk = preg_match_all('/[\x{4e00}-\x{9fa5}\x{3040}-\x{30ff}]/u', $text);
        $words = preg_match_all('/[A-Za-z0-9]+/', $text);
        $seconds = max(1, (int) round($cjk * 60 / 400 + $words * 60 / 220));
        return sprintf('%02d:%02d', intdiv($seconds, 60), $seconds % 60);
    }
}
