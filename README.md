<div align="center">

# 🌌 Aurora Star 极光主题

现代化极简 **WordPress 主题** · 全量资源自托管 · 零外部 CDN 依赖

![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759b?style=flat-square&logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4?style=flat-square&logo=php&logoColor=white)
![License](https://img.shields.io/badge/License-GPL%20v2-orange?style=flat-square)
![Version](https://img.shields.io/badge/Version-2.6.3-6366f1?style=flat-square)

</div>

---

## ✨ 功能特性

| 功能 | 说明 |
|------|------|
| 🌓 **暗黑 / 明亮双模式** | 一键切换，localStorage 记忆，跟随系统偏好，支持夜间（20:00–6:00）自动切换 |
| 📑 **文章浮动目录** | 服务端提取 h2-h4（利于 SEO），滚动高亮、阅读进度条、大类折叠随阅读进度自动展开 |
| 💻 **代码高亮** | Prism.js 自托管，37 种常用语言，支持行号、一键复制、语言标签 |
| 🖼️ **图片灯箱** | 点击放大、滚轮/按钮缩放、拖动平移、旋转、前后切换、触屏双指缩放 |
| 🎨 **Font Awesome 7** | 全量自托管，菜单项可直接填写图标类名（如 `fa-solid fa-home`） |
| 🧭 **全局浮动导航** | 右下角返回顶部 + 分享（微博 / QQ / 复制链接） |
| 🔧 **短码系统** | `[button]` `[alert]` `[tabs]` `[accordion]` `[code]` `[youtube]` `[icon]` 等 |
| ✍️ **Markdown 写作** | 内置 Markdown 编辑器（工具栏 + 实时预览，图片按钮可从媒体库选图并自动恢复焦点）、`.md` 批量导入、GFM 扩展（表格 / 任务列表 / 脚注 / 目录）、批量重新渲染、WP-CLI，**无需再装插件** |
| 📌 **文章置顶** | 后台文章列表一键置顶 / 取消置顶；置顶文章在博客首页优先展示；CMS 精选头条可配置为“置顶文章优先” |
| 🔐 **后台入口随机码** | 页脚后台入口带 192 位随机码；wp-login.php 无码 / 错码 / 空码返回 404；支持设置页复制链接、重新生成、隐藏公开入口与紧急禁用常量 |
| 🌌 **极光背景** | 浅色/暗色主题各自适配的极光背景图，一键开关 |
| 🏷️ **备案信息** | ICP + 公安备案（带本地化徽章），**单独成行**，留空自动隐藏 |
| 🔗 **友情链接** | 独立的「友情链接」菜单位置，页脚自动渲染；未分配时不输出 |
| 💬 **评论增强** | Gravatar 头像（可设默认图案）；昵称后显示国旗 + IP 归属地、操作系统与浏览器版本 |
| 🌐 **多厂商 IP 库** | 兼容 MaxMind DB 格式的任意 IP 库（DB-IP / GeoLite2 / IPinfo）；后台一键上传，自动署名 |
| 📤 **IP 库后台上传** | 后台直接上传/更新 IP 库，识别 `.tar.gz` / `.gz` / `.zip` / `.mmdb`，显示构建时间 |
| 🇨🇳 **简体中文** | 内置 zh_CN 语言包，前后台界面全面中文化 |
| 🖼️ **特色图** | 文章页大图 + 列表缩略图，可单独关闭文章内显示 |
| 🩻 **默认特色图** | 没有特色图的文章自动回退到指定图片；列表与文章页可分别开关 |
| 🧱 **列表布局可切** | 卡片 / 列表 / 紧凑网格三种，桌面列数 2–4 可调，首页 / 归档 / 搜索可分别开关 |
| 🧩 **CMS 首页布局** | 博客首页可切「主栏 + 侧栏」：精选头条、最新文章、资源下载；侧栏五个模块可配置、可拖拽排序（后台「Aurora Star 主题 → 首页布局」） |
| 📥 **资源下载模块** | 首页 CMS 布局里展示 [aurora-star-filemanager](https://github.com/chinachat/aurora-star-filemanager) 的最新下载（版本 / 大小 / 下载次数 / 立即下载）；插件未启用时自动隐藏 |
| 🎞️ **全栏滑块推荐** | 首页顶部横跨整栏的轮播（可放多条链接）；箭头 / 圆点 / 自动播放 / 触屏滑动；后台可增删、拖拽排序，每条可配图片、标题、描述、按钮文字 |
| 📝 **自动摘要** | 没手写摘要时按字数从正文自动提取（中文友好，句末断句）；默认 120 字，可调 20–400 |

## 🚀 快速开始

### 安装

1. 从 [Releases](https://github.com/chinachat/aurora-star/releases) 下载 `aurora-star.zip`
2. WordPress 后台 → **外观 → 主题 → 添加新主题 → 上传主题**
3. 上传 zip → 安装 → **启用**
4. 进入 **外观 → 自定义 → Aurora Star 主题设置** 完成个性化配置

> 也可手动将 `aurora-star` 文件夹上传至 `wp-content/themes/` 目录。

### 最低要求

- WordPress ≥ 6.0
- PHP ≥ 7.4

## 📚 使用文档

完整使用说明请参阅 [使用文档](使用文档.md)，涵盖：

- 主题设置（自定义器）全部选项
- 暗黑模式 / 浮动目录 / 代码高亮 / 灯箱的使用
- 菜单图标配置
- 全部短代码参数与示例
- 首页 CMS 布局（主栏 + 侧栏、五个可配置模块、拖拽排序）
- 全栏滑块推荐（多条链接、拖拽排序、图片 / 标题 / 描述 / 按钮）
- 自动摘要（按字数截断、句末断句、中文友好）
- 常见问题排障

## 💡 快速上手

### 短代码示例

```text
[button href="https://example.com" color="primary" size="lg"]立即查看[/button]

[alert type="success" title="操作成功"]数据已保存。[/alert]

[tabs]
[tab title="介绍"]第一个标签的内容。[/tab]
[tab title="用法"]第二个标签的内容。[/tab]
[/tabs]

[code lang="php"]echo "Hello World";[/code]
```

### 菜单图标

在外观 → 菜单的菜单项「图标」字段填写 Font Awesome 类名：

```
fa-solid fa-house     首页
fa-solid fa-folder    归档
fa-brands fa-github   GitHub
```

## 🧩 首页 CMS 布局

后台 **Aurora Star 主题 → 首页布局** 勾选「启用 CMS 首页」，博客首页就会换成「主栏 + 侧栏」的 CMS 布局
（默认关闭；关掉即恢复原来的文章网格）。

**主栏**

- **精选头条** —— 默认展示首页第一篇文章；可在「首页布局」中把来源改为「置顶文章优先」
  （展示最近发布的已发布置顶文章，没有置顶时回退首页首篇；仅第一页，可关）
- **最新文章** —— 通栏列表（缩略图在左）+ 分页
- **资源下载** —— 来自 [aurora-star-filemanager](https://github.com/chinachat/aurora-star-filemanager) 的最新下载；
  可设标题和条数，插件未启用时自动隐藏、不留空位

**侧栏五个模块**（可启用、可配置、可拖拽排序）

| 模块 | 可配置项 |
|---|---|
| 站点信息 | 标题、简介、是否显示统计（文章 / 下载 / 标签 / 建站天数） |
| 推荐文章 | 标题、条数（1–12）、排序依据（最新发布 / 阅读最多 / 评论最多） |
| 标签云 | 标题、数量（4–60）；字号按文章数自动分四档 |
| 日历 | 标题（WordPress 自带日历，有文章的日期可点） |
| 友情链接 | 标题、链接列表（每行一条 `名称 \| https://...`）、是否新标签页打开 |

**排序**：按住模块左侧的 `≡` 手柄上下拖动，或用每行右侧的 ↑ ↓ 按钮；改完点「保存更改」。

> 只在「设置 → 阅读」中作为文章页的首页（博客首页）生效，静态首页不受影响。
> 设置保存在 `aurora_star_home` 选项里，走 WordPress Settings API。

## 🎞️ 全栏滑块推荐

首页顶部的轮播推荐。**同一个滑块**会出现在 CMS 首页（横跨主栏 + 侧栏）和三种文章列表布局
（卡片 / 列表 / 紧凑网格）的顶部；是否在归档 / 搜索页显示也可在设置里勾选。

- 后台：**Aurora Star 主题 → 首页布局 → 全栏滑块推荐**
  - 启用开关、轮播间隔（0–30 秒，0 = 不自动播放）
  - 可增删多条幻灯片：**角标 · 标题 · 描述 · 链接 · 按钮文字 · 图片**（媒体库选图或 URL）· 是否新窗口
  - 每条可启用停用；按住 `≡` 手柄拖动排序，或用 ↑ ↓ 按钮
  - 不配图 → 主色渐变兜底；只渲染「启用 + 标题 + 链接」齐全的条目；没有就不输出整块
- 前台：左右箭头 / 圆点 / `01 / 04` 计数 / 自动播放（悬停、聚焦暂停）/ 触屏滑动 / 键盘 ← →
  / 系统「减弱动态效果」时自动停播

## 📝 自动摘要

文章没有手写「摘要」时，自动从正文提取一段纯文本摘要：

- 按**字符**截断（默认 120 字，20–400 可调），优先在句末标点处断句 → 中文文章也正常
  （WordPress 自带的 wp_trim_excerpt 按空格分词，中文整段会被当成 1 个词）
- 先剥掉短代码、区块注释、HTML 标签，再压缩空白
- **手写摘要永远优先**；关闭「自动摘要」后只显示手写摘要
- 用在：列表卡片摘要、精选头条摘要、资源下载描述
- 位置：**外观 → 自定义 → Aurora Star 主题设置 → 文章 → 自动摘要 / 自动摘要字数**
## 💬 评论增强

评论区会显示 Gravatar 头像，并在昵称后附带徽章：

```
[头像] 张三  [🇨🇳 中国 · 广东 · 深圳]  [🪟 Windows 10/11]  [🌐 Chrome 120.0.0.0]
       2026-09-12 12:00
```

| 项目 | 数据来源 | 是否需要额外配置 |
|---|---|---|
| 头像 | Gravatar（`get_avatar()`），可在自定义器里选择默认图案 | 否 |
| 操作系统 / 浏览器 | 评论自带 `comment_agent`，**纯本地正则解析** | 否 |
| 国旗 + IP 归属地 | 本地 MaxMind GeoLite2 数据库 | **需要自行放置 mmdb** |

### 开启 IP 归属地

主题**不附带**数据库，也不绑定厂商——兼容**所有 MaxMind DB（mmdb）格式**的库。

> ⚠️ **MaxMind GeoLite2 现对部分地区不再开放注册**。拿不到账号的话，直接用
> **DB-IP Lite**（免注册、直接下载、每月更新）即可。

**方式一：后台直接上传（推荐）**

1. 从 <https://db-ip.com/db/lite.php> 直接下载（无需注册）：
   - 城市级：`dbip-city-lite-YYYY-MM.mmdb.gz`（gz ≈ 60 MB）
   - 国家级：`dbip-country-lite-YYYY-MM.mmdb.gz`（**gz 仅 4 MB，几乎不受上传限制**）
2. 进入 **后台 → Aurora Star 主题 → IP 归属地数据库**，选择文件后点「上传并安装」
3. 面板会显示数据库类型、**构建时间**、大小、节点数，便于确认是否已更新

支持官方下载的 `.tar.gz`，也支持 `.gz` / `.zip` / 直接上传 `.mmdb`。
上传后**先校验再替换**，校验失败会保留原有数据库，不会把功能弄坏。

**方式二：手动放置**

```php
add_filter( 'aurora_star_geoip_db_path', function () {
    return WP_CONTENT_DIR . '/uploads/geoip/ip-database.mmdb';
} );
```

**查找优先级**：过滤器 > 后台上传（`uploads/aurora-star-geoip/ip-database.mmdb`）> 主题目录。

详见 [`assets/geoip/README.md`](assets/geoip/README.md)。

> 未放置数据库时该功能静默关闭，评论区不会报错。
> 归属地查询**全部在本地完成**，不会把访客 IP 发送给任何第三方。
> **署名要求**：DB-IP Lite（CC BY 4.0）与 GeoLite2（CC BY-SA 4.0）都要求在展示其数据的
> 页面保留署名。主题会自动在页脚输出对应来源的署名链接，可在自定义器里关闭。

### 性能

归属地查询单次约 1 ms。为避免拖慢页面，解析结果会写入评论 meta（`_aurora_star_geo`），
**每条评论只查一次**；新评论在提交时即完成解析，已有评论会在首次被浏览时补上并缓存。

## 🔌 开发者钩子

| 过滤器 | 说明 |
|---|---|
| `aurora_star_code_scan` | 覆盖代码块扫描结果。正文由小工具/插件在渲染期生成代码块时使用：<br>`add_filter( 'aurora_star_code_scan', function ( $scan ) { $scan['has_code'] = true; return $scan; } );` |
| `aurora_star_prism_languages` | 覆盖入队的 Prism 语言组件（默认按正文实际用到的语言 + 自动识别集合计算） |
| `aurora_star_allow_svg_upload` | 默认 `false`。SVG 可携带脚本，开放前请确认上传权限仅限可信用户 |
| `aurora_star_should_track_view` | 返回 `false` 可完全关闭当前请求的阅读数统计 |
| `aurora_star_count_logged_in_views` | 默认 `false`（登录用户不计数），设为 `true` 可统计登录用户 |
| `aurora_star_geoip_db_path` | GeoLite2 / DB-IP 等数据库路径 |
| `aurora_star_comment_avatar_html` | 覆盖评论头像 HTML（如接入 CDN 头像） |
| `aurora_star_persist_comment_geo` | 返回 `false` 可关闭归属地写库（改为每次渲染实时查询） |
| `aurora_star_theme_url` | 页脚主题署名的链接地址，默认指向 GitHub 仓库 |
| `aurora_star_footer_links_new_tab` | 返回 `false` 可让页脚菜单链接在本页打开 |
| `aurora_star_content_width` | 内容宽度，默认 800 |

### 阅读数说明

- 统计对象：**单篇文章**的正常 GET 请求；预览、自定义器预览、Feed、robots、REST、AJAX、Cron 均不计入。
- 去重：基于 `aurora_star_views` Cookie 记住最近 **50** 篇已读文章（体积恒定约 200 字节）。
  超出 50 篇后最早的记录会被淘汰，此时重访那些旧文章会再计一次 —— 这是有界 Cookie 的固有取舍，
  换来的是不会像无上限追加那样在超过 4KB 后被浏览器整体丢弃、导致去重彻底失效。
- 反爬：空 User-Agent 与常见爬虫 / 监控探针 / 脚本客户端不计入。
- **页面缓存**：整页缓存命中时 PHP 不执行，阅读数不会增长；若需要缓存下的统计，请改用前端 beacon + REST 接口。
- 计数写入采用单条 `UPDATE ... meta_value + 1`，避免并发下丢失计数。

> 语言包放在主题的 `languages/` 目录时，文件名必须**严格等于 locale**（如 `zh_CN.mo`），
> 不能写成 `aurora-star-zh_CN.mo`——后者只有放在 `wp-content/languages/themes/` 下才会被识别。

## 🗂️ 项目结构

```
aurora-star/
├── style.css              # 主题信息 + 主样式
├── functions.php          # 入口文件
├── header.php / footer.php / index.php / single.php ...
├── template-parts/        # 文章卡片、首页 CMS 模板片段（home-cms.php）
├── inc/
│   ├── setup.php          # 主题初始化
│   ├── enqueue.php        # 资源加载
│   ├── customizer.php     # 设置选项
│   ├── layout.php         # 列表布局（卡片 / 列表 / 紧凑网格）
│   ├── excerpt.php        # 自动摘要（按字数截断，中文友好）
│   ├── home.php           # 首页 CMS 布局：设置 / 清洗 / 侧栏模块渲染
│   ├── home-admin.php     # 首页布局后台页（模块配置 + 拖拽排序）
│   ├── thumbnail.php      # 特色图与默认特色图回退
│   ├── shortcodes.php     # 短码系统
│   ├── toc.php            # 服务端目录生成
│   ├── menu-walker.php    # 菜单图标
│   ├── comments.php       # 评论增强（头像 / 归属地 / UA）
│   ├── geoip-admin.php    # IP 数据库后台上传与状态
│   ├── admin-menu.php     # 后台一级菜单
│   └── markdown/          # Markdown 发布模块（见其中 README）
├── assets/
│   ├── css/               # 主题样式（含暗色、灯箱、目录、home.css 首页布局、home-admin.css）
│   ├── js/                # 主题脚本（暗黑模式、目录、灯箱、代码高亮、home-admin.js 模块排序等）
│   ├── img/               # 极光背景图、默认头像
│   ├── geoip/             # GeoLite2 数据库放置目录（见其中 README）
│   ├── icons/             # Font Awesome 7（自托管）
│   ├── markdown/          # Markdown 模块的后台与前台资源
│   └── vendor/
│       ├── prism/             # Prism.js（自托管）
│       ├── maxmind-db-reader/ # MaxMind DB 读取库（Apache-2.0）
│       └── flag-icons/        # 国旗 SVG（MIT）
└── languages/             # 简体中文语言包
```

## 📦 发行说明

**v2.6.3** — 修复：只有 1 张幻灯片时「按图片比例自适应高度」不生效

- `assets/js/slider.js` 里 `slides.length < 2` 的提前 return 写在了自动高度代码**前面** →
  只启用 1 张幻灯片时，滑块还停在固定 320px、图片仍被裁剪
- 修：把「按第一张图的原始比例撑高」挪到提前 return 之前（只有 1 张也自适应）
- 无头 Chrome 验证：单张时 视口高 366px = 宽 764 ÷ 2.089；多张仍是 526px（1100÷2.089）

**v2.6.2** — 滑块图片适配：按图片比例自适应高度 + 图片焦点

- 之前滑块固定 320px 高、`background-size:cover` 会把 1920×919 这类图上下裁掉一大截（只露出中间一条）
- 新增 **「图片适配 → 按图片原比例自适应高度」（默认开）**：JS 读第一张有图幻灯片的原图比例，
  滑块高度 = 宽度 ÷ 比例（限制在 280–640px 之间）→ 图片完整显示、不裁剪；关闭则固定 320px
- 每张幻灯片新增 **图片焦点**：居中 / 顶部 / 底部 / 左侧 / 右侧 → `background-position`，
  图片需要裁剪时决定保留哪一块
- 注意：上传的整页截图若自带浏览器滚动条（如 1920×919 右侧那条白竖条），那是图片本身的内容，
  不是遮罩 / 布局——裁掉再传即可

**v2.6.1** — 全栏滑块推荐：遮罩优化

- 遮罩从「左侧整块黑渐变」改成：**径向遮罩**（文案周围略暗、右侧保持通透）+ **底部微渐隐**
  - 原先 `linear-gradient(90deg, rgba(6,8,20,.78) → .48 → .08)` 把左侧一半压得很黑、很闷
  - 现在 `radial-gradient(120% 135% at 6% 55%, .62 → .36 → 0)` + 底部 `linear-gradient(180deg, .06 → 0 → .26)`
  - 标题 / 描述加了轻微 text-shadow，亮色图片上也能读
- 只改 `assets/css/slider.css` 的遮罩与文字阴影，其它不变

**v2.6.0** — 全栏滑块推荐（多链接、可拖拽）+ 自动摘要

- **全栏滑块推荐**：首页顶部的轮播
  - 位置：CMS 首页横跨「主栏 + 侧栏」，三种列表布局（卡片 / 列表 / 紧凑网格）顶部与容器同宽；
    归档 / 搜索页可在设置里勾选是否显示
  - 配置在 **Aurora Star 主题 → 首页布局 → 全栏滑块推荐**：启用开关、轮播间隔（0–30 秒）；
    可增删多条幻灯片（角标 / 标题 / 描述 / 链接 / 按钮文字 / 图片（媒体库选图）/ 新窗口），
    每条可启用停用，`≡` 拖拽排序 + ↑↓ 按钮
  - 没配图用主色渐变兜底；只渲染「启用 + 标题 + 链接」齐全的条目；没有就整块不输出
  - 前台：箭头 / 圆点 / `01 / 04` 计数 / 自动播放（悬停、聚焦暂停）/ 触屏左右滑 / 键盘 ← → /
    系统「减弱动态效果」时不自动播放
  - 新增 `assets/css/slider.css`、`assets/js/slider.js`
- **自动摘要**：文章没手写摘要时从正文自动提取（按字符，中文友好）
  - WordPress 自带 wp_trim_excerpt 按空格分词，中文整段算 1 个词 → 不会截断；改成按字数截断
  - 默认 120 字（20–400 可调），优先在句末标点断句；先剥短码 / 区块注释 / HTML
  - 用在列表卡片、精选头条、资源下载描述；手写摘要优先；关闭后只显示手写摘要
  - 位置：自定义器 → 文章 → 自动摘要 / 自动摘要字数；新增 `inc/excerpt.php`
- 测试：新增 `test-excerpt.php`（30 项）；`test-home.php` 加 20 项滑块设置断言；
  `test-home-render.php` 加 16 项滑块渲染断言
- 同步上游 v2.5.0 后补齐了旧测试桩（wp_generate_password / 后台入口 footer 函数 / wp_timezone /
  get_userdata / user_can）
**v2.5.0** — 后台登录入口随机码门禁

- 新增主题设置 **后台登录入口** 面板：显示带随机码的登录链接，可复制、重新生成随机码；重新生成后旧链接与旧门禁 Cookie 全部失效。
- `wp-login.php` 无随机码、随机码为空或错误时返回标准 **HTTP 404**，并且不输出登录表单；随机码为 `random_bytes(24)` 的 48 位十六进制字符串（192 bit）。
- 通过入口验证后写入 12 小时 HttpOnly 门禁 Cookie 并重定向去除地址栏随机码；登录表单、注销后重定向、有效 reset key 的找回密码邮件链接、退出、邮件确认、受密码保护文章提交等正常流程保持可用。
- 页脚底部新增“后台入口”链接；默认公开显示（便于直接登录），可在设置页取消“向所有未登录访客显示”，此时只有已登录且可编辑文章的用户可见，访客需使用已保存的书签链接。
- 应急恢复：在 `wp-config.php` 加入 `define( 'AURORA_STAR_DISABLE_ADMIN_GATE', true );` 可暂时关闭门禁；也可用 `wp option get aurora_star_admin_gate_token` 读取当前随机码。
- 安全提示：若页脚对未登录访客公开，随机码会出现在公开 HTML 中，只能减少通用扫描命中；要真正隐藏登录入口，请关闭公开显示并妥善保存链接。随机码不能替代强密码、双因素认证或登录限速。

**v2.4.0** — 文章置顶与 Markdown 媒体库选图

- **文章置顶**：后台文章列表新增「置顶」列，可一键置顶 / 取消置顶（沿用 WordPress 原生 sticky 数据与核心权限）；
  文章卡片和文章页显示置顶徽标。可在 **Aurora Star 主题 → 首页布局 → 精选头条 → 精选来源** 中选择
  “首页第一篇文章”或“置顶文章优先”。
- **CMS 精选去重**：精选头条可能来自置顶文章，不再按位置跳过列表首篇，而是按文章 ID 去重。
- **Markdown 编辑器媒体库选图**：工具栏「图片」按钮打开 WordPress 媒体库（`wp.media`），
  选中后按打开前保存的光标 / 选区插入 `![alt](url)`；关闭或取消媒体框后自动把焦点和光标还给编辑框。
  媒体库仅在文章编辑页按需加载，并对 alt / URL 做 Markdown 转义。
- **编辑器行为测试**：新增 Node DOM-mock 测试 `tests/js/editor-media.test.cjs`，并接入 CI。

**v2.3.2** — 安全与解析器质量修复

- **封堵 Markdown 存储型 XSS**：Markdown 原文 / 目录等内部元数据不再由 REST 向低权限用户开放写入；
  `/preview`、读取时回退渲染、保存与批量重渲染统一按“原文来源”应用 KSES，不再因管理员重存而被提升为可信 HTML。
- **修复导入越权**：导入时按目标文章检查 `edit_post` / 创建与发布权限，限制作者改派，并禁止写入下划线开头的受保护元数据。
- **解析器加固**：括号配对改为线性扫描，强调分隔符按字符分栈，引用 / 列表限制最大嵌套；输入上限 512 KB，
  预览与导入在解析前拒绝超限内容；补齐 ZIP 流式解压与累计大小 / 条目上限。
- **修复正确性与数据完整性**：嵌套占位符（链接里的行内代码 / HTML / 图片 alt）、front matter 标题逗号、
  引号内逗号与块标量、短码属性、反斜杠 round-trip、导入日期时区、目录缓存参数、已关闭 Markdown 仍被批量重渲染。
- **隐私与可访问性**：关闭头像后不再回退请求 Gravatar；GeoIP 缓存带数据库版本且不缓存无数据库时的负结果；
  密码保护文章不输出目录；为子菜单、灯箱、目录按钮、首页标题和 CMS 后台控件补齐键盘 / 读屏支持。
- **测试**：新增仓库内 `tests/run-unit.php`（纯 PHP，不依赖 Composer）与 `tests/integration/run.php`
  （WordPress + WP-CLI 集成回归），并加入 `.github/workflows/ci.yml`。此前发行说明提到的测试文件未随仓库发布，
  自本版起以仓库内可复跑的测试为准。

**v2.3.1** — 修复「首页布局」打不开（后台子页注册顺序）

- **问题**：后台「Aurora Star 主题 → 首页布局」打开是空白页。
  原因是 `home-admin.php` 的 `admin_menu` 回调与主题主菜单同为优先级 10、且先于它执行：
  父菜单 `aurora-star-settings` 还没注册时，`add_submenu_page()` 用 `get_plugin_page_hookname()`
  把子页 hook 算成了 `admin_page_aurora-star-home`；页面加载时却按 `…_page_aurora-star-home` 找回调 →
  回调不触发，页面一片空白
- **修复**：把 `add_action( 'admin_menu', 'aurora_star_home_admin_menu', 20 )` 提到优先级 20，
  确保主题顶级菜单先注册；并加了注释说明这一坑
- 新增回归断言（test-home.php 第 8 节）：admin_menu 优先级 > 10、父菜单与子页 slug / 权限 / 回调
- 其余功能不变（v2.3.0 的 CMS 首页、五个侧栏模块、拖拽排序照旧）

**v2.3.0** — 新增 CMS 首页布局：主栏 + 可配置、可拖拽排序的侧栏模块

- **新功能：CMS 首页布局** —— 在「Aurora Star 主题 → 首页布局」开启后，博客首页改为「主栏 + 侧栏」
  - 主栏：精选头条（首页第一篇，可关）+ 最新文章（通栏列表）+ 资源下载模块（aurora-star-filemanager）
  - 侧栏五个模块：**站点信息 / 推荐文章 / 标签云 / 日历 / 友情链接**，每个都可启用、可配置
  - **拖拽排序**：按住模块左侧 `≡` 手柄拖动；另有 ↑ ↓ 按钮可键盘调整；改完点保存
  - 设置存 option `aurora_star_home`，走 Settings API（nonce、manage_options 由 settings_fields() / options.php 保证）
  - 资源下载模块来自 aurora-star-filemanager 插件；插件未启用时自动隐藏，不留空位
  - 关闭后恢复原来的文章网格；只在博客首页（is_home()）生效
- 新增 `inc/home.php`（设置 / schema / 清洗 / 模块渲染）、`inc/home-admin.php`（后台页）、
  `template-parts/home-cms.php`、`assets/css/home.css`、`assets/css/home-admin.css`、`assets/js/home-admin.js`
- 新增测试：`test-home.php`（54 项）与 `test-home-render.php`（41 项）
- 样式只用主题 CSS 变量，明暗模式自动跟随；≤1000px 自动折成单栏

**v2.2.2** — 全量安全审计，并固化安全基线

- **审计结论：未发现可被利用的安全漏洞。** 覆盖 38 个 PHP 文件（约 12,000 行），
  逐一确认了入口权限、文件上传与解包、输出转义、SQL、动态 CSS 注入、
  短码属性注入、路径拼接、包含与动态执行、kses、CSRF、开放重定向、ABSPATH 守卫等 13 类风险面
  > **更正（v2.3.2）**：该结论不准确。后续复核与动态复现确认了 Markdown 原文 / 目录元数据导致的存储型 XSS、
  > 导入越权与解析器拒绝服务等问题，均已在本版修复。安全结论请以可复跑的测试与本版变更记录为准。
- **几处值得一提的设计**：零 `nopriv` 入口；零外部 HTTP 请求（GeoLite2 全本地读取，
  SSRF 面为零）；两个解包点都写死输出路径、条目名不参与路径拼接（免疫 Zip Slip）；
  SVG 上传默认关闭且需 `unfiltered_html`
- **新增 `test-security.php`（35 项）**：把审计结论固化成断言，包括「未转义的裸 `echo`
  只允许出现在 4 处白名单」「归档条目名不得用作路径」「所有 `$wpdb` 调用必须过 prepare」
  「每条 REST 路由必须有非 `__return_true` 的权限回调」等；**新增一处即测试失败**
- 该测试已用「植入 5 类违规的副本」验证过检出能力，对真实主题零误报
- 补充 `maybe_suppress_kses()` 的注释：它只是把核心 kses 从优先级 10 挪到 11、**并未移除**，
  真正的过滤在 `sanitize_for_save()`，避免后人误读为放行开关
- 记录 4 项非漏洞的加固建议（解压体积上限、阅读数灌水、kses 注释、模块白名单略宽）
- **本次不涉及任何功能或行为变更**

**v2.2.1** — 修复 `[button]` 等短码在 Markdown 文章里链接失效

- **修复**（严重）Markdown 文章里写 `[button href="https://example.com"]查看[/button]`，
  按钮渲染出来却是 `href="#"`，点了没反应。原因是解析器的**自动链接**把属性里的裸 URL
  转成了 `<a>`：

  ```html
  渲染后: <p>[button href="<a href="https://example.com">https://example.com</a>"]查看[/button]</p>
  结果:   <a class="aurora-star-btn …" href="#">
  ```

  `shortcode_parse_atts()` 再也读不到 `href`，于是回退成默认的 `#`。
  相对路径 `/about` 和锚点 `#top` 不受影响——它们没有协议头，不会被自动链接
- **修复** 解析器现在会先**保护短码标签**再走行内语法。按形状判断（不依赖 WordPress
  的短码表）：`[/name]`、`[name …属性…]`、`[name/]`；刻意**不**匹配裸标签 `[name]`，
  也**不**匹配后面紧跟 `(` 或 `[` 的方括号，因此 Markdown 自己的链接语法完全不受影响
  （`[文字](url)`、`[点 击这里](url)`、`[文字][ref]`、`[ref]`、`![图](url)` 全部照常）
- **修复** `[button]` 的 `href` 是唯一没走 `aurora_star_clean_attr()` 的属性，
  被 `&quot;` 转义或被引号包住时 `esc_url()` 会直接甩掉整个值 → `href=""`。
  现在与其它属性一致；顺带把**弯引号**（`“ ” ‘ ’`，从 Word / 文档里粘来）也一并去掉
- **注意**：解析器版本升到 **1.0.2**，**旧文章需要重新渲染**才会拿到修复
  （后台会提示「解析器已更新」，到 **Markdown 发布 → 批量重新渲染** 跑一次即可）
- **验证** 新增 `test-shortcode-markdown.php`（27 项）：短码原样保留、属性里的 URL
  不被自动链接、Markdown 链接语法全部放行、方括号外的裸 URL 仍自动链接；
  短代码套件新增 R13–R15 覆盖 `href` 的各种写法

**v2.2.0** — 默认特色图：没有特色图时自动回退

- **新增** 自定义器 → 文章 → **默认特色图**：文章没有设置特色图时自动使用这张图
- **新增** 两个位置可分别开关：「默认图用于列表缩略图」「默认图用于文章页顶部大图」。
  只想让列表有图、不想每篇文章顶部都顶一张通用大图时，关掉后者即可
- **实现** 存的是**附件 ID** 而非图片 URL，因此走 `wp_get_attachment_image()`，
  自动带 `srcset` / `sizes` / `alt` / `width` / `height`，并按主题注册的尺寸
  （列表 640×360、大图 1600×800）裁剪
- **健壮性** 附件被删除或改成非图片时自动失效，回退到原来的占位图标；
  文章自己的特色图永远优先
- **重构** 新增 `inc/thumbnail.php`；`content-card.php` / `single.php` / `page.php`
  不再直接用 `has_post_thumbnail()`，改走 `aurora_star_should_show_*()` 与
  `aurora_star_thumbnail_html()`
- **验证** 新增 `test-thumbnail.php`（47 项）：回退、优先级、失效兜底、
  两个位置开关互不干扰、与总开关的关系、模板接线

**v2.1.0** — 列表布局可切换：卡片 / 列表 / 紧凑网格

- **新增** 自定义器 → **列表布局**：三种布局共用同一份模板标记，只换容器修饰类
  - **卡片**（默认）：现有的响应式网格
  - **列表**：缩略图在左的通栏行，摘要压到 2 行；窄屏自动回退成上图下文
  - **紧凑网格**：小卡、无摘要，适合信息密集的归档页
- **新增** 桌面端列数可调：自适应（手机 1 / 平板 2 / 桌面 3）或固定 2 / 3 / 4 栏。
  手机始终 1 栏、平板 2 栏；列表布局固定单栏，该选项自动忽略
- **新增** 「显示摘要」开关（卡片与列表生效；紧凑网格固定不显示）
- **新增** 作用范围可分别开关：首页 / 博客列表、归档（分类/标签/日期/作者）、搜索结果。
  关掉某一项，该页回到主题内置的响应式卡片网格
- **实现** 模板里不再写死 `class="post-grid"`，改调 `aurora_star_post_grid_class()`；
  列数覆盖走 `wp_head` 优先级 20 的动态 CSS（排在所有样式表之后）；
  新增 `inc/layout.php` 承载全部布局逻辑
- **验证** 新增 `test-layout.php`（55 项）：选项集合、范围开关、容器 class、
  非法值回退、动态 CSS 产物、模板接线、CSS 与模板是否对得上

**v2.0.2** — 修复 Markdown 代码块与主题代码高亮打架（配色错乱）

- **修复**（观感严重）Markdown 模块的 `assets/markdown/frontend.css` 是一份**只考虑浅色**的样式表，
  且它排在 Prism 主题与 `highlight.css` **之后**加载。其中
  `.mdp-markdown-post .mdp-pre { background: #f6f8fa }`（特异性 0,2,0）
  压过了 Prism 的 `pre[class*=language-] { background: #272822 }`（0,1,1）——
  底色被换成浅灰，而 Prism 的 token 配色仍是深色主题（正文色 `#f8f8f2`），
  于是**浅底浅字**；同一篇文章里短码 `[code]` 的代码块是深色、Markdown 代码块是浅色，
  观感割裂；dark 模式更是刺眼白块
- **修复** 该文件里的表格边框、行内代码、目录、脚注也全是写死的浅色值（`#e0e0e0`、`#f6f8fa`、`#3c434a` 等），
  同样不跟随明暗模式。现在**代码块与表格观感完全交给主题**
  （Prism 主题 + `highlight.css` + `main.css`），模块样式表只保留主题未覆盖的结构样式
  （表格滚动容器、任务列表、`[mdp_toc]` 目录、脚注），且一律改用主题的 CSS 变量
  `var(--aurora-star-*)`，自动跟随明暗模式
- **副作用**：模块样式表不再需要排在 Prism 之后，加载顺序从此无关紧要
- **验证** 新增 `test-css-layering.php`：断言模块样式表不给 `<pre>`/`<code>` 设观感属性、
  不含写死的浅色、颜色一律走主题变量，并全主题扫查有无 `.mdp-pre`/`.mdp-code`
  的高特异性选择器会再次压过 Prism；`test-doc-render.php` 扩展为同时验证
  「整篇 Markdown」与「`[markdown]` 区块」两条渲染路径

**v2.0.1** — 修复行内 `<code>` 里的短码被当成真短码执行

线上文章 https://8u8.club 的「使用文档」页面从第 8.1 节起整段变成转义文本、
8.2–10.6 的标题全部消失，就是这个问题。

- **修复**（严重）Markdown 里写 `` `[code]` `` 会渲染成 `<code>[code]</code>`。
  它不在 `<pre>` 内，于是被 `aurora_star_protect_code_shortcode()` 当成真短码，
  一路吞到文档里下一个 `[/code]`——中间整段正文被 base64 化并渲染成一个代码块，
  标题等结构全部被转义成文本。同理 `` `[markdown]` `` 会被真的执行成空块。
  现在 `aurora_star_escape_pre_content()` 同时处理 `<pre>` 与行内 `<code>`，
  两者里的方括号都转成实体
- **修复** 标题锚点与 GitHub 不再一致：`slugify()` 会把连续的 `-` 折叠成一个，
  而 GitHub（以及文档里手写的目录锚点）不折叠。「4. 暗黑 / 明亮模式」生成
  `4-暗黑-明亮模式`，而文档链接是 `#4-暗黑--明亮模式`，于是目录点了没反应。
  现在对齐 GitHub 算法，不再折叠
- **提示** 旧文章里已经生成的标题 id 需要重新渲染才会更新：
  解析器版本已升到 1.0.1，后台会提示，用 **Markdown 发布 → 批量重新渲染** 即可
- **验证** 新增 `test-doc-render.php`：把主题自己的 `使用文档.md` 与 `README.md`
  过一遍真实管线，断言正文无被转义 HTML、无未执行短码、页内锚点全部有目标、
  无 `<p><pre>` 非法嵌套；短代码测试新增 R10–R12

**v2.0.0** — Markdown 发布插件并入主题

- **集成** 独立插件 `wp-markdown-publisher` 的全部功能并入主题 `inc/markdown/`：
  Markdown 编辑器（工具栏 + 实时预览）、`.md` / `.zip` 批量导入、front matter、
  GFM 扩展（表格 / 任务列表 / 脚注 / 目录）、批量重新渲染、REST 接口、WP-CLI。
  **插件已退役，无需再安装**
- **兼容** 选项名与文章元数据键名原样保留（`mdp_settings`、`_mdp_markdown` 等），
  已有文章的 Markdown 原文、渲染状态与全部设置无缝继承；主题与插件可随时互换。
  文章正文始终保存渲染后的 HTML，即使日后停用本主题，内容也不会丢
- **守卫** 检测到独立插件仍在启用时，主题内置模块整体让路并给出后台提示，
  避免"双重渲染"；`mdp()` 快捷函数带 `function_exists` 守卫保留，已有自定义代码不受影响
- **解耦** 主题与模块在 `the_content` 的过滤器优先级不再撞档：
  预渲染从 8 降到 7、`maybe_render_source` 从 7 降到 6，
  执行顺序从"靠注册顺序"变成"靠优先级显式确定"，原先那类冲突从根上消失
- **生命周期** 用 `after_switch_theme` 对应插件的激活钩子，
  用 `switch_theme` 对应 `uninstall.php` 的清理
- **验证** 199 项 Markdown 模块断言全部通过（集成 47 + 守卫与接线 41 +
  解析器 69 + 导入 83），主题原有测试同步全绿

**v1.5.4** — 与 Markdown 发布器共存时的 `[code]` 修复

- **修复** `[code]` 正文里只要有空行，用在 Markdown 发布器（`wp-markdown-publisher`）
  的 `[markdown]` 区块或 Markdown 文章里时，代码块会出现字面量 `&lt;/p&gt;` 与 `&lt;p&gt;`。
  插件先把正文渲染成 HTML 段落，含空行的短码被拆成两段并注入 `</p>`/`<p>`。
  现由 `aurora_star_repair_code_paragraphs()` 把这类**孤立**段落标签还原成空行；
  成对出现在同一行的 `<p>foo</p>`（HTML 教学示例）不受影响
- **修复** 块级用法下（短码标签独占一行），Markdown 渲染器产出的
  `<p>[code …]</p>` 段落包裹只会被 `[code]` 保护过滤器吃掉一半，残留的 `<p>`
  让 `wpautop` 补出 `<p><pre>…</pre></p>` 这种非法嵌套（浏览器会提前闭合 `<p>`，
  多出一个空段落）。现把开/闭标签外层的整对 `<p>` 一起吃掉，
  且只在开标签确实带 `<p>` 时才吃闭标签后的 `</p>`，
  不误伤 `<p>文字 [code]…[/code]</p>` 这种行内用法
- **验证** 新增主题 × 插件集成测试：用真实 WP 核心（`shortcodes.php` /
  `formatting.php` / `kses.php`）、真实主题文件与**真实插件类**
  （`Mdp_Markdown` / `Mdp_Shortcodes` / `Mdp_Frontend`）按真实注册顺序跑
  `the_content` 管线，47 项断言全部通过
- 配套修复见 Markdown 发布器 **v1.0.1**

**v1.5.3** — 不让代码块里的短码被执行

- **修复** `[button]` / `[code]` / `[youtube]` 等短码写在 `<pre>` 代码块里时会被真的执行，
  代码示例因此变成渲染后的 UI。WordPress 核心并不保护 `<pre>` 内的短码，
  Gutenberg 代码块、Markdown 插件输出的代码块、粘贴的文档都会踩到。
  现于 `the_content` 优先级 8 把 `<pre>` 内的 `[` `]` 转义为实体：
  页面仍显示为 `[` `]`，但 `do_shortcode` 不再匹配
- **修复** 短码属性里的引号被转义成 `&quot;` 时产生垃圾值：
  `lang="&quot;python&quot;"` 会得到 `language-quotpythonquot`（无效类名、无法高亮），
  `color="&quot;primary&quot;"` 会得到 `aurora-star-btn-quotprimaryquot`。
  现先还原 HTML 实体再去掉包裹的引号，覆盖 `[code]` 的 `lang`、`[button]` 的
  `color`/`size`/`target`/`rel`/`class`/`icon`、`[icon]` 的 `name`/`size`/`color`
- **验证** 新增 7 项针对 https://8u8.club 线上页面实际问题的复现用例，
  短代码测试增至 73 项；其余修复均确认不会误伤正文里正常使用的短码

**v1.5.2** — 修复 `[code]` 与目录锚点的冲突

- **修复** 代码示例被「标题补锚点」功能污染：`aurora_star_heading_ids` 也在
  `the_content` 优先级 9，而它注册更早（`setup.php` 先加载），因此会先于
  `[code]` 保护过滤器执行，把代码示例里的 `<h2>` 当成真标题、注入
  `id="aurora-star-toc-N-…"`。现在保护过滤器提到优先级 **8**，早于 `do_blocks`
  与标题锚点，代码示例不再被改动，目录编号也不会被代码里的标题挤占
- 顺带一并避免了 `wptexturize` 把代码里的引号变成弯引号、`...` 变成省略号、
  `--` 变成破折号，以及 `convert_smilies` 把 `:-)` 变成表情图

**v1.5.1** — 修复短代码布局问题

- **修复** `[code]` **多行代码被破坏**（严重）：`wpautop` 在 `do_shortcode` 之前运行，
  会把代码里的换行变成 `<br />`、空行变成 `</p><p>`；这些标记随后被转义成字面量，
  于是代码块里显示成 `<br />` 与 `</p>` 垃圾文本。现改为在 `wpautop` 之前
  把 `[code]` 内容 base64 化，短码执行时再还原 —— 换行与空行均原样保留
- **修复** 嵌套在 `[tabs]` / `[accordion]` / `[alert]` 里的块级短码，
  其区块首尾会被 `wpautop` 顶出多余的 `<br />`（多出空白行）
- **验证** 新增 43 项短代码测试，用**真实的 WordPress 核心函数**
  （`wpautop` / `shortcode_unautop` / `do_shortcode` / `wptexturize` / `do_blocks`）
  按真实优先级顺序跑完整 `the_content` 管线，覆盖单行/多行/含空行/内嵌 HTML 的
  `[code]`、嵌套在 tabs 与 alert 中的代码块、区块编辑器短码块、
  相邻块级短码、以及占位短码不泄漏

**v1.5.0** — 页脚重构与友情链接

- **新增** 「友情链接」菜单位置，页脚自动渲染；未分配菜单时不输出任何内容
- **变更** 页脚改为**多行布局**：版权 / 备案 / 署名各自成行，不再全挤在一行用「·」分隔
- **变更** 备案与公安备案**单独占一行**（两者仍同行，用「·」分隔）
- **新增** 页脚主题名指向 [GitHub 仓库](https://github.com/chinachat/aurora-star)，
  可用 `aurora_star_theme_url` 过滤器改成自己的地址
- **变更** 页脚导航与友情链接的菜单链接**一律新标签页打开**（主导航不受影响），
  可用 `aurora_star_footer_links_new_tab` 过滤器关闭
- **修复** 备案链接的 `rel` 补上 `noopener`，避免新标签页拿到 `window.opener`

**v1.4.0** — 兼容多厂商 IP 库

- **新增** 兼容 MaxMind DB（mmdb）格式的**任意** IP 库：DB-IP Lite、GeoLite2、IPinfo 等，
  按文件内容识别，不再绑定 MaxMind
- **新增** 多 schema 兜底解析：同时支持 `country.iso_code`（MaxMind / DB-IP）与
  `country` / `country_code` / `country_name` / `region_name` / `city_name` 等扁平字段（IPinfo 系）
- **新增** 页脚自动输出 IP 数据来源署名，并按数据库类型匹配对应品牌
  （DB-IP Lite 的 CC BY 4.0 明确要求在展示数据的页面回链 db-ip.com），可关闭
- **变更** 上传槽位统一为 `ip-database.mmdb`，上传新库即替换旧库，
  不再按厂商命名（原先 DB-IP 会被存成 `GeoLite2-City.mmdb`，造成误解）；
  v1.3.0 的旧文件名仍被识别，升级无感
- **文档** 说明 GeoLite2 注册已对部分地区关闭，主推免注册的 DB-IP Lite
  （城市库 gz 约 60 MB，国家库 gz 仅 4 MB）

**v1.3.0** — IP 数据库后台上传

- **新增** 后台「Aurora Star 主题 → IP 归属地数据库」面板，可直接上传/更新 GeoLite2
- **新增** 自动识别 `.tar.gz`（MaxMind 官方格式）/ `.gz` / `.zip` / `.mmdb`，按文件头判断而非扩展名
- **新增** 上传后**先校验再替换**：检查 MaxMind 元数据标记并用 Reader 实际打开，
  校验失败保留原库，一次坏上传不会弄坏归属地功能
- **新增** 数据库信息面板：类型、**构建时间**（超过 45 天提示该更新了）、大小、节点数、IP 版本
- **新增** 上传库存放在 `wp-content/uploads/aurora-star-geoip/`，
  优先级高于主题目录，升级主题不会丢失；支持一键删除回退
- **修复** `tar` 大小字段解析：`octdec()` 在 PHP 8.1+ 对非八进制填充会触发 deprecation，
  改为正则提取八进制位并处理 base-256 编码

**v1.2.0** — 评论增强

- **新增** 评论区昵称后显示徽章：国旗 + IP 归属地、操作系统、浏览器版本
- **新增** Gravatar 头像默认图案可选（神秘人 / 几何图形 / 像素风等）
- **新增** 自定义器「评论」设置区，可分别开关归属地与系统/浏览器显示
- **新增** 自托管 SVG 旗帜资源（271 面，符合主题「零外部 CDN」原则）
- **新增** 内置 MaxMind DB Reader（Apache-2.0），归属地查询全本地完成，不外发 IP
- **性能** 归属地按评论缓存到 meta，每条评论只查一次；新评论在提交时解析
- **修复** 评论布局：原先 `.comment-body` 为 flex 导致头像/正文/回复挤成三列，
  已改为「头像 + 主内容」两列结构
- **无障碍** 元信息徽章整组标注，图片装饰性 `alt` 留空避免读屏重复

**v1.1.5** — 代码审查修复

- **修复** `[tabs]` / `[accordion]` 短码缺少前端切换脚本（手风琴内容此前完全不可见）
- **修复** `[youtube]` 短码视频 ID 被强制小写导致播放失败
- **修复** `[code line="true"]` 在关闭全局行号时静默失效
- **修复** 语言包文件名不合规（`aurora-star-zh_CN.mo` → `zh_CN.mo`），此前从未被加载
- **修复** 暗黑模式在页脚初始化导致的暗色首屏白闪
- **修复** 灯箱正则破坏 `<img>` 标签（`/ data-lightbox>`、属性值内含 `>` 时被误改）
- **修复** 灯箱触屏手势因 `passive` 监听器失效
- **修复** 主色之外的派生色 `--aurora-star-primary-soft` 未随主色更新
- **修复** 移动端带子菜单的父级页面无法访问
- **修复** 目录元框在区块编辑器下无法保存（已注册 meta + 侧栏面板）
- **修复** 菜单图标在非完整表单提交时被静默删除
- **性能** Prism 仅在正文含代码块时加载，并按实际语言按需加载
- **性能** 目录/灯箱的 `MutationObserver` 收窄作用域并防抖，滚动回调按帧合并
- **重构** 阅读数：去重 Cookie 改为有界列表（恒定约 200 字节）、加爬虫过滤、改用原子 `UPDATE` 自增、`setcookie` 提前到 `template_redirect` 避免 headers already sent
- **清理** 删除死代码：`template-parts/content.php`、`aurora_star_shortcode_content()`、`aurora_star_shortcodes_admin_notice()`
- **无障碍** 弹层关闭时同步 `inert`、标签页补全 ARIA 关系与方向键支持、封面卡片补阅读数读屏文本
- **安全** SVG 上传默认关闭（需通过 `aurora_star_allow_svg_upload` 过滤器显式开启）

**v1.1.4** — 补充通用行号 CSS
**v1.1.3** — 修复 Gutenberg 代码块行号不显示
**v1.1.2** — 禁用 Prism 自动高亮，消除行号竞态
**v1.1.1** — 代码高亮增加行号开关与自动换行设置

**v1.1.0** — 搜索与备案增强

- 页头新增搜索按钮与搜索面板（自动聚焦、ESC/点击外部关闭）
- 公安备案徽章本地化（官方徽章图已自托管，零外链）
- 新增 README 与主题预览图（screenshot.png）

**v1.0.0** — 首个正式版本

- 暗黑/明亮双模式、浮动目录、代码高亮、图片灯箱、菜单图标、短码系统
- 极光背景、备案信息、特色图开关、全局浮动导航
- 简体中文语言包

## 🤝 贡献

欢迎提交 [Issue](https://github.com/chinachat/aurora-star/issues) 反馈问题或 [Pull Request](https://github.com/chinachat/aurora-star/pulls) 贡献代码。

## 📄 许可证

[GPL v2 or later](http://www.gnu.org/licenses/gpl-2.0.html)

- 图标：[Font Awesome Free](https://fontawesome.com)（CC BY 4.0 / SIL OFL 1.1 / MIT）
- 代码高亮：[Prism.js](https://prismjs.com)（MIT）
- 国旗：[flag-icons](https://github.com/lipis/flag-icons)（MIT）
- MaxMind DB 读取：[maxmind-db/reader](https://github.com/maxmind/MaxMind-DB-Reader-php)（Apache-2.0）
- IP 数据库：由使用者自行获取。**GeoLite2 受 MaxMind EULA / CC BY-SA 4.0 约束，
  DB-IP Lite 受 CC BY 4.0 约束，两者都要求署名**——主题会在页脚自动输出对应署名链接

> Apache-2.0 与 GPLv3 兼容、但与 GPLv2 不兼容。本主题声明为 “GPL v2 **or later**”，
> 因此整体可按 GPLv3 分发。若你需要严格的 GPLv2-only 分发，请替换掉
> `assets/vendor/maxmind-db-reader/`（该库仅在开启 IP 归属地时才会被载入）。

---

<div align="center">

Made with ❤️ by [chinachat](https://github.com/chinachat)

</div>
