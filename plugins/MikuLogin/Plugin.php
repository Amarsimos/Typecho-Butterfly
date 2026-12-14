<?php

namespace TypechoPlugin\MikuLogin;

use Typecho\Common;
use Typecho\Plugin\PluginInterface;
use Typecho\Widget\Helper\Form;
use Widget\Options;

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

/**
 * 把后台登录页、注册页换成 Butterfly-Miku 主题的初音未来风格（演唱会后台通行证）。样式文件在主题的 css/miku-login.css，换成别的主题时自动不生效。
 *
 * @package MikuLogin
 * @author Butterfly-Miku
 * @version 1.0.0
 */
class Plugin implements PluginInterface
{
    public static function activate()
    {
        \Typecho\Plugin::factory('admin/header.php')->header = __CLASS__ . '::header';
    }

    public static function deactivate()
    {
    }

    public static function config(Form $form)
    {
    }

    public static function personalConfig(Form $form)
    {
    }

    /**
     * 只在登录页和注册页追加主题样式，其他后台页面原样返回。
     */
    public static function header($header)
    {
        $script = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        if ($script !== 'login.php' && $script !== 'register.php') {
            return $header;
        }

        $options = Options::alloc();
        if (!is_file($options->themeFile($options->theme, 'css/miku-login.css'))) {
            return $header;
        }

        $cssUrl = function ($url) {
            $url = str_replace(['\\', '"', "\n", "\r", '<', '>'], ['\\\\', '\\"', '', '', '', ''], (string) $url);
            return 'url("' . $url . '")';
        };
        $day = trim((string) ($options->mikuHeroDay ?: $options->headerimg));
        $night = trim((string) ($options->mikuHeroNight ?: $day));
        $vars = '';
        if ($day !== '') {
            $vars .= '--login-hero-day:' . $cssUrl($day) . ';';
        }
        if ($night !== '') {
            $vars .= '--login-hero-night:' . $cssUrl($night) . ';';
        }

        $site = json_encode([
            'title' => (string) $options->title,
            'url' => (string) $options->siteUrl,
        ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);

        $out = $header . "\n" . '<link rel="stylesheet" href="'
            . htmlspecialchars(Common::url('css/miku-login.css?v1.0.1', $options->themeUrl)) . '">';
        if ($options->mikuFontCjk !== 'off' && $options->jsdelivrLink) {
            $out .= "\n" . '<link rel="stylesheet" href="https://' . htmlspecialchars((string) $options->jsdelivrLink)
                . '/npm/@chinese-fonts/hcqyt@2.0.0/dist/ChillRoundFRegular/result.css" media="print" onload="this.media=\'all\'">';
        }
        if ($vars !== '') {
            $out .= "\n<style>:root{" . $vars . '}</style>';
        }
        /* 日夜：沿用前台 Butterfly 存在 localStorage 里的选择，没有就跟随系统。
         * 标题：把 Typecho 的 Logo 换成站点名，链接改回本站首页。 */
        $out .= "\n<script>(function(){var d=document.documentElement,v;"
            . "try{var t=JSON.parse(localStorage.getItem('theme'));if(t&&Date.now()<=t.expiry)v=t.value}catch(e){}"
            . "if(!v&&window.matchMedia&&matchMedia('(prefers-color-scheme: dark)').matches)v='dark';"
            . "d.setAttribute('data-theme',v==='dark'?'dark':'light');d.classList.add('miku-login');"
            . "var s=" . $site . ";"
            . "document.addEventListener('DOMContentLoaded',function(){var a=document.querySelector('.typecho-login h1 a');"
            . "if(a){a.textContent=s.title;a.href=s.url;a.removeAttribute('class')}});})();</script>";

        return $out;
    }
}
