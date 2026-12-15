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

$mikuSeason = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuSeason',
    array('auto' => '按日期自动（默认）：12–2 月「雪」，3–4 月「桜」，6–8 月「夏祭り」，9–11 月「夜空」，5 月不换', 'snow' => '一直用「雪」', 'sakura' => '一直用「桜」', 'summer' => '一直用「夏祭り」', 'autumn' => '一直用「夜空」', 'off' => '关闭'),
    'auto',
    '季节皮肤',
    '「雪」（雪ミク）：冰蓝底色、页面飘雪；「桜」（桜ミク）：淡粉底色、飘落樱花瓣；「夏祭り」：夏天是マジカルミライ和 8/31 生日的季节，页面上方偶尔绽开小烟花，8/31 当天更勤；「夜空」：秋天是 MIKU EXPO 巡演的季节，偶尔划过一颗流星。每季首屏多一枚徽章。只换底色和装饰，不改主色和应援色。访客系统开启「减少动态效果」时没有动画。'
);
$form->addInput($mikuSeason->multiMode());

$mikuLoading = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuLoading', $mikuSwitch, 'on', '加载画面',
    '打开页面时显示双马尾转圈和「NOW LOADING ✦」，页面加载完（最多 2.5 秒）自动淡出；开启 PJAX 时，切换页面超过 0.3 秒才会出现。'
);
$form->addInput($mikuLoading->multiMode());

$mikuTransition = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuTransition',
    array('stage' => '舞台切换（默认）', 'light' => '轻量', 'wipe' => '三色彩条', 'off' => '关闭'),
    'stage', '切页转场',
    '开启 PJAX 时切换页面的效果。舞台切换：葱绿和夜空蓝两块锯齿斜片砸进来，中间甩出要去的页面名，新页面到了再碎开飞走（每次切页最多多等 0.35 秒）；轻量：旧内容淡出，新内容淡入上浮，不遮挡屏幕；三色彩条：黄、粉、主色三条斜色带横扫全屏。访客系统开了「减少动态效果」时都不播放；没开 PJAX 时没有效果。'
);
$form->addInput($mikuTransition->multiMode());

$mikuCutPic = new Typecho_Widget_Helper_Form_Element_Text(
    'mikuCutPic',
    NULL,
    '',
    '舞台切换的图片',
    '切页转场选「舞台切换」时，夜空蓝那块斜片里放的图。留空则用首页大图（日夜各自跟随）。请用你有权使用的图片，放在上传目录里，不要提交到公开仓库。'
);
$form->addInput($mikuCutPic);

$mikuCutPicMode = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuCutPicMode',
    array('cover' => '铺满斜片（默认，适合普通插画）', 'figure' => '立绘切入（适合透明背景的 PNG）', 'off' => '不放图片'),
    'cover', '舞台切换图片的显示方式',
    '铺满斜片：图片裁进斜片的锯齿形状里，叠一层夜空蓝，保证白字看得清。立绘切入：人物完整地从右下角切进来，描一圈白边。'
);
$form->addInput($mikuCutPicMode->multiMode());

$mikuReveal = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuReveal', $mikuSwitch, 'on', '滚动浮现',
    '文章卡片、侧边栏卡片、归档条目第一次滚进视野时轻轻淡入上浮，每张只播一次；打开页面时已经在屏幕里的不播。'
);
$form->addInput($mikuReveal->multiMode());

$mikuThemeFx = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuThemeFx', $mikuSwitch, 'on', '日夜切换动画',
    '点右下角的日夜按钮时，新配色从按钮位置圆形扩散到全屏（0.5 秒）。用浏览器自带的视图过渡，不支持的浏览器照旧直接切换。'
);
$form->addInput($mikuThemeFx->multiMode());

$mikuTrackLen = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuTrackLen', $mikuSwitch, 'on', '阅读时长写成曲长',
    '首页文章卡片的日期旁边、文章页头的「阅读时长」改成歌曲时长的写法，例如 ♪ 03:12（中文按每分钟 400 字估算）。'
);
$form->addInput($mikuTrackLen->multiMode());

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

$mikuConfetti = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuConfetti', $mikuSwitch, 'on', '评论成功的彩纸',
    '访客发表评论、页面跳回评论处时，从屏幕上方撒一把 V 家六色的彩纸，并提示「サンキュー！ 评论已送达」。访客系统开启「减少动态效果」时只显示提示。'
);
$form->addInput($mikuConfetti->multiMode());

$mikuKeys = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuKeys', $mikuSwitch, 'on', '键盘快捷键',
    'J / K 下一篇和上一篇，/ 打开搜索，T 切换日夜，? 显示快捷键说明。光标在输入框里时不生效。'
);
$form->addInput($mikuKeys->multiMode());

$mikuStageLog = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuStageLog', $mikuSwitch, 'on', '归档出勤表',
    '归档页顶部的日历热力图：过去一年每天发了几篇，颜色越深越多；3 月 9 日和 8 月 31 日带一圈粉色。'
);
$form->addInput($mikuStageLog->multiMode());

$mikuCheer = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuCheer', $mikuSwitch, 'on', '挥应援棒',
    '文末的应援棒按钮：访客点一下计数加一，同一访客每篇文章每天只算一次（只记 IP 的加密摘要，不存 IP）。计数存在数据库的 miku_cheer 表里。'
);
$form->addInput($mikuCheer->multiMode());

$mikuCard = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuCard', $mikuSwitch, 'on', '分享卡片',
    '把文章链接发到微信、QQ、Twitter 等处时的预览图：服务器自动画一张门票样式的图（标题、日期、站点名）。第一次被请求时生成，之后存在 usr/cache/miku-card/。'
);
$form->addInput($mikuCard->multiMode());

$mikuTodaySong = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuTodaySong', $mikuSwitch, 'on', '今日の一曲',
    '侧边栏卡片：从你文章里写过的 [song] 歌曲卡片中每天挑一首，点了去那篇文章。一首都没写过时不显示。'
);
$form->addInput($mikuTodaySong->multiMode());

$mikuPwa = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuPwa', $mikuSwitch, 'on', '装到桌面 / 离线页',
    '访客可以把博客装到手机主屏幕或电脑桌面（图标是葱绿 ✦）；看过的页面断网也能打开，没看过的显示「圏外」提示页。联网时总是先取最新内容。关掉后，访客下次打开时会自动注销并清空缓存。网站需要是 HTTPS。'
);
$form->addInput($mikuPwa->multiMode());

$mikuDupTitle = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuDupTitle', $mikuSwitch, 'on', '去掉正文里重复的标题',
    '正文最开头的一级或二级标题和文章标题一模一样时（Obsidian 里常这样写），不再显示，目录也从下面的章节开始。'
);
$form->addInput($mikuDupTitle->multiMode());

$mikuProse = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuProse', $mikuSwitch, 'on', '正文列表和表格增强',
    '多层列表分层显示（第一层 ✦、第二层粉色圆点、第三层短横线，嵌套的列表左边一条竖线）；表格表头葱绿、隔行浅色、整行悬停高亮，手机上左右滑动时第一列固定。'
);
$form->addInput($mikuProse->multiMode());

$mikuAutoCover = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuAutoCover', $mikuSwitch, 'on', '自动海报封面',
    '没有设封面、正文里也没有图片的文章，首页卡片和侧边栏缩略图用自动生成的海报封面（三色几何 + 大号编号，每篇不同），不再都用同一张默认图。'
);
$form->addInput($mikuAutoCover->multiMode());

$mikuPostHead = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuPostHead', $mikuSwitch, 'on', '文章页头海报',
    '没有封面图的文章，页头在葱绿渐变上加网点、斜向光带和大号空心「TRACK 编号」。有封面图的文章不受影响。'
);
$form->addInput($mikuPostHead->multiMode());

$mikuTicker = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuTicker', $mikuSwitch, 'on', '首屏字幕带',
    '首页大图下沿一条慢速横向滚动的字幕带（魔法未来官网常用的样式）。访客系统开了「减少动态效果」时不滚动。'
);
$form->addInput($mikuTicker->multiMode());

$mikuTickerText = new Typecho_Widget_Helper_Form_Element_Text(
    'mikuTickerText', null, '', '字幕带文字',
    '留空就是「站名 ✦ 昼の企画展 ✦ 夜のライブ ✦ NOW ON STAGE」。'
);
$form->addInput($mikuTickerText);

$mikuBeam = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuBeam', $mikuSwitch, 'on', '夜间舞台灯',
    '夜间模式下，首页大图上有三道舞台追光（葱绿、粉、白）缓慢来回扫动。白天不显示；访客系统开了「减少动态效果」时停在原位不动。'
);
$form->addInput($mikuBeam->multiMode());

/* NEXT LIVE：侧边栏倒计时卡片（js/miku.js「NEXT LIVE」） */
$mikuLive = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuLive',
    array('birthday' => '倒数到初音ミク生日 8 月 31 日（默认）', 'custom' => '倒数到下面填的活动', 'off' => '关闭'),
    'birthday',
    'NEXT LIVE 倒计时卡片',
    '侧边栏作者卡片下面的一张演唱会门票，倒数天、时、分、秒；到了当天显示 NOW ON STAGE。自定义活动结束 7 天内显示 THANK YOU，之后卡片自动隐藏。'
);
$form->addInput($mikuLive->multiMode());

$mikuLiveName = new Typecho_Widget_Helper_Form_Element_Text(
    'mikuLiveName', NULL, '', '活动名',
    '「倒数到下面填的活动」时使用，例如 マジカルミライ 2027 东京场。'
);
$form->addInput($mikuLiveName);

$mikuLiveDate = new Typecho_Widget_Helper_Form_Element_Text(
    'mikuLiveDate', NULL, '', '开演时间',
    '格式 2027-08-31 或 2027-08-31 18:00，按访客浏览器的本地时间计算。'
);
$form->addInput($mikuLiveDate);

$mikuLiveUrl = new Typecho_Widget_Helper_Form_Element_Text(
    'mikuLiveUrl', NULL, '', '活动链接（可选）',
    '填了以后，点卡片上的活动名会打开这个地址。'
);
$form->addInput($mikuLiveUrl);

/* NOW PLAYING：侧边栏音乐卡片。播放器用 APlayer（从上面「jsDelivr 镜像」加载），歌单来自 Meting 接口或手写列表 */
$mikuMusic = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuMusic',
    array('off' => '关闭（默认）', 'meting' => '从音乐平台歌单读取（Meting）', 'custom' => '使用下面手写的歌曲列表'),
    'off',
    'NOW PLAYING 音乐卡片',
    '在侧边栏作者卡片下面放一张演唱会风格的播放器卡片。开启 PJAX 时，切换页面音乐不会中断。'
);
$form->addInput($mikuMusic->multiMode());

$mikuMusicServer = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuMusicServer',
    array('netease' => '网易云音乐', 'tencent' => 'QQ 音乐', 'kugou' => '酷狗音乐'),
    'netease',
    '音乐平台',
    '「从音乐平台歌单读取」时使用。'
);
$form->addInput($mikuMusicServer->multiMode());

$mikuMusicType = new Typecho_Widget_Helper_Form_Element_Select(
    'mikuMusicType',
    array('playlist' => '歌单', 'album' => '专辑', 'song' => '单曲', 'artist' => '歌手热门'),
    'playlist',
    'ID 类型',
    '下面填的 ID 是歌单、专辑、单曲还是歌手。'
);
$form->addInput($mikuMusicType->multiMode());

$mikuMusicId = new Typecho_Widget_Helper_Form_Element_Text(
    'mikuMusicId', NULL, '', '歌单 ID',
    '例如网易云歌单链接 music.163.com/#/playlist?id=<b>123456</b> 里的数字。'
);
$form->addInput($mikuMusicId);

$mikuMusicApi = new Typecho_Widget_Helper_Form_Element_Text(
    'mikuMusicApi', NULL, '', 'Meting 接口地址（可选）',
    '留空使用公共接口 https://api.i-meto.com/meting/api?server=:server&type=:type&id=:id&r=:r 。公共接口不保证一直可用，自建的 Meting API 填在这里，保留 :server :type :id 占位符。'
);
$form->addInput($mikuMusicApi);

$mikuMusicList = new Typecho_Widget_Helper_Form_Element_Textarea(
    'mikuMusicList', NULL, '', '手写歌曲列表',
    '「使用下面手写的歌曲列表」时使用。一行一首：<code>歌名 | 歌手 | 音频地址 | 封面地址</code>，封面可省略。音频要能被浏览器直接播放（mp3、m4a 等）。'
);
$form->addInput($mikuMusicList);
