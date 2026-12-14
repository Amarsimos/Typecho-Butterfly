# MikuLogin

把 Typecho 后台的登录页、注册页换成 Butterfly-Miku 主题的风格（演唱会后台通行证）。

Typecho 的后台页面不会加载主题代码，所以需要这个小插件把主题里的 `css/miku-login.css` 注入进去。插件本身只有一个钩子（`admin/header.php` 的 `header`），只在 `login.php` 和 `register.php` 生效，其他后台页面不受影响。

## 安装

1. 把本目录整个复制到站点的 `usr/plugins/MikuLogin/`（目录名必须是 `MikuLogin`）。
2. 后台「控制台 → 插件」里启用 **MikuLogin**。

## 说明

- 背景图读取主题设置里的「首页大图（日间 / 夜间）」，留空时用「主页顶图」。
- 日夜模式沿用访客在前台切换过的选择（Butterfly 存在 localStorage 的 `theme`），没有记录时跟随系统。
- 主题设置里关闭「中文圆体」时，登录页也不加载圆体。
- 换成别的主题时，因为找不到 `css/miku-login.css`，插件自动不生效；停用插件即恢复原样。
