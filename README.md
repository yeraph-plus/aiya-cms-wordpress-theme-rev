## AIYA-CMS Theme for WordPress (Old rev)

欢迎来到 AIYA-CMS 主题的故纸堆仓库，此仓库专用于保存 AIYA-CMS 主题被放弃的分支。

如需了解AIYA-CMS的最近版本，请移步[主仓库](https://github.com/yeraph-plus/aiya-cms-wordpress-theme)。

#### 对于此仓库的说明

1. 此仓库的分支均为独立分支，对应几个完全不同的WP主题，虽然这些主题都被起名为AIYA-CMS。

2. 此仓库的存档均为**弃坑状态**，原因包括但不限于写的太烂麻了、放的太久忘了、抄的太多乱了、今天聪明的自己遇到了昨天小可爱的自己了等。

---

### V2.0主题说明

> 计划使用Tailwindcss4重建，遂不再维护。

AIYA-CMS 主题V2.0，响应式多功能 WordPress 主题，使用 Alpinejs + Tailwindcss 构建。支持白天与暗黑模式、无刷新加载、支持多种页面布局。内置WP优化插件，查询修改、后台安全、加速、SEO一套搞定。

**提示：** 安装主题前请进行数据备份，防止主题不兼容或主题预定义字段重复导致站点数据丢失。

环境要求：

WordPress 版本 >= `6.0`

PHP 版本 >= `8.1`

请前往此仓库 [Release页面](https://github.com/yeraph-plus/aiya-cms-wordpress-theme/releases) 下载主题包（`aiya-cms-theme-release.zip`）和插件包（`aiya-cms-plugin-optimize-release.zip`）。

1. 登录到 WordPress 管理后台。
2. 在[插件]->[安装插件]页面，点击右上角[上传插件],上传安装并启用插件。
3. 在[外观]->[主题]页面，点击右上角[安装新主题],上传安装并启用主题即可。

PS：不建议直接克隆或直接下载仓库的方式使用主题（虽然这样是可用的），最新的提交中会包含一些尚未完成的功能，可能会导致问题。

---

#### 建议/BUG发现/使用问题

提建议建议提 [issues](https://github.com/yeraph-plus/aiya-cms-wordpress-theme/issues) ,或者在我的博客留言，或者任何你能找的到我的地方。

BUG反馈时请附上报错内容、截图、或尽你所能的详细描述出现的问题，这有助于我更快的定位问题。

提PR也行，但是不建议PR，此主题的实现方式比较非主流，不了解代码细节的情况下容易导致灾难性重构。

---

#### 模板文件修改&自定义指南

文件结构说明：

主题的静态资源文件均在 `/assets` 目录下，除 tailwind 以外的前端依赖均为 cdn 版本，无需另外下载。

主题的模板文件均在 `/templates` 目录下，具体的路由逻辑之后会更新文档。

主题的 composer 依赖打包位置在 `/lib/composer.json` ，请勿手动修改  `/lib/vendor` 目录下的文件，根目录下的 `composer.json` 是一些开发工具，如无需要不必下载。

依赖框架：

主题使用了自己的选项框架，并为了重用封装了大量 WordPress 本身的模板方法，这部分代码存放在 [aiya-cms-theme-framework](https://github.com/yeraph-plus/aiya-cms-theme-framework) 仓库（此仓库即为 Releases 页面中的 `plugin-optimize` 插件包）。

样式表修改（tailwind.css）：

需要node环境， tailwind3 需要nodejs版本 ^12.13.0 。

2. git 克隆整个仓库。
3. 进入到项目根目录，执行 `npm install` 安装依赖。
4. 执行命令 `npm run dev` 启动开发环境，监听文件夹修改。
5. 执行命令 `npm run build` 编译发布的css文件。
6. 执行命令 `npm run archive` 打包主题压缩包，上传到 WordPress 即可使用。

