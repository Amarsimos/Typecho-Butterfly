<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

/**
 * 「初音未来主题」设置分组。
 * 由 config/custom_config.php 在 themeConfig() 末尾 include，$form 来自那里。
 * 前台读取这些选项的地方：includes/header_com.php（<html> 上的 data-miku-* 属性、首页大图、中文字体）。
 */
$mikuSwitch = array('on' => '开启（默认）', 'off' => '关闭');

$mikuHeroDay = new Typecho_Widget_Helper_Form_Element_Text(
    'mikuHeroDay',
    NULL,
    '',
    '首页大图（日间）',
    '填图片地址，例如 /usr/uploads/miku/hero.webp。留空则使用「文章置顶及公共部分」里的「主页顶图」。<br>手机端仍由那里的「移动端主页顶图」控制。'
);
$mikuHeroDay->setAttribute('id', 'miku');
$form->addInput($mikuHeroDay);

$mikuHeroNight = new Typecho_Widget_Helper_Form_Element_Text(
    'mikuHeroNight',
    NULL,
    '',
    '首页大图（夜间）',
    '夜间模式单独用一张图。留空则和日间用同一张。'
);
$form->addInput($mikuHeroNight);

$mikuTitlePos = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuTitlePos',
    array(
        'corner' => '左下角（默认，不挡住画面中心）',
        'center' => '居中（标题后面加一层暗角）',
    ),
    'corner',
    '首屏标题位置',
    '站点标题、双马尾分隔线和副标题在首页大图上的位置。'
);
$form->addInput($mikuTitlePos->multiMode());

$mikuHeroDeco = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuHeroDeco', $mikuSwitch, 'on', '首屏装饰',
    '首页大图上空心的 01 和两颗闪烁的 ✦。'
);
$form->addInput($mikuHeroDeco->multiMode());

$mikuFontCjk = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuFontCjk', $mikuSwitch, 'on', '中文圆体（寒蝉全圆体）',
    '全站中文使用开源圆体。字体从「jsDelivr 源」加载，首次访问会多下载一些字体文件。关闭后使用访客系统自带的字体。'
);
$form->addInput($mikuFontCjk->multiMode());

$mikuLabels = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuLabels', $mikuSwitch, 'on', '英文栏目标题',
    'NEWS、SETLIST、CREDIT、PREV / NEXT TRACK、ENCORE、CALL & RESPONSE 等英文大字标题。关闭后只显示中文。'
);
$form->addInput($mikuLabels->multiMode());

$mikuH2Number = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuH2Number', $mikuSwitch, 'on', '文章二级标题自动编号',
    '在每个二级标题前加 01、02、03。如果你习惯自己在标题里写序号，建议关闭。'
);
$form->addInput($mikuH2Number->multiMode());

$mikuTwintail = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuTwintail', $mikuSwitch, 'on', '头像双马尾',
    '侧边栏作者头像两侧的发饰、双马尾和右下角的 01。'
);
$form->addInput($mikuTwintail->multiMode());

$mikuPenlight = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuPenlight', $mikuSwitch, 'on', '夜间页脚应援棒',
    '夜间模式下页脚上方的一排应援棒。'
);
$form->addInput($mikuPenlight->multiMode());

$mikuLoading = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuLoading', $mikuSwitch, 'on', '加载画面',
    '打开页面时显示双马尾转圈和「NOW LOADING ✦」，页面加载完（最多 2.5 秒）自动淡出；开启 PJAX 时，切换页面超过 0.3 秒才会出现。'
);
$form->addInput($mikuLoading->multiMode());

$mikuOshi = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuOshi', $mikuSwitch, 'on', '应援色切换',
    '右下角齿轮菜单里多一个应援棒按钮，访客可以在初音ミク、鏡音リン、鏡音レン、巡音ルカ、KAITO、MEIKO 六种代表色之间切换全站主色，选择记在访客自己的浏览器里。'
);
$form->addInput($mikuOshi->multiMode());

$mikuProgress = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuProgress', $mikuSwitch, 'on', '阅读进度',
    '页面顶部的进度条，以及「回到顶部」按钮外面的进度环。'
);
$form->addInput($mikuProgress->multiMode());

$mikuSpark = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuSpark', $mikuSwitch, 'on', '点击星芒',
    '点击页面时飞出的 ✦。访客系统开启「减少动态效果」时始终不显示。'
);
$form->addInput($mikuSpark->multiMode());

$mikuEgg = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuEgg', $mikuSwitch, 'on', '彩蛋',
    '悬停「回到顶部」时变成晃动的大葱；阅读进度正好 39% 时按钮说「サンキュー！」；在页面上键入 39 或 miku 弹出感谢提示；3 月 9 日和 8 月 31 日首页大图上多一枚徽章。'
);
$form->addInput($mikuEgg->multiMode());
