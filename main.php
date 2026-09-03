<?php
// 数据库连接配置
require_once 'config.php';
include 'redirect.php';
// 静态资源版本号工具（ak_asset）
require_once 'app_helpers.php';
// 博客 / 论坛 RSS 聚合（$AK_BLOG_FEED、$AK_FORUM_FEED）
require_once 'feed_data.php';
?>
<!DOCTYPE html>
<html class="light" lang="zh-CN">

<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8469288664318699"
     crossorigin="anonymous"></script>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>AzureKilnSite</title>
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <!-- Google Fonts -->
    <script src="<?php echo ak_asset('app/js/functions.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/tailwind/tailwind.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/tailwind/tailwind.config.js'); ?>"></script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }

        .glass-effect {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
    </style>
</head>

<body
    class="bg-[#f7f9fb] dark:bg-slate-950 text-on-surface font-body selection:bg-primary-fixed selection:text-on-primary-fixed">

    <!-- ── TopNavBar ──────────────────────────────────────── -->
    <header class="w-full sticky top-0 z-50 bg-[#f7f9fb] dark:bg-slate-950 backdrop-blur-xl bg-opacity-80">
        <nav class="flex justify-between items-center px-8 md:px-12 py-6 max-w-7xl mx-auto">
            <div class="text-2xl font-black tracking-tighter text-[#005ab7] dark:text-[#0072e5] font-['Manrope']">
                AzureKilnSite
            </div>
            <div class="hidden md:flex items-center gap-8">
                <!-- 页内 tab -->
                <button id="tab-home"
                    class="tab-btn text-[#005ab7] dark:text-[#0072e5] border-b-2 border-[#005ab7] pb-1 font-['Manrope'] tracking-tight font-bold transition-all duration-300"
                    onclick="switchPage('home')">首页</button>
                <button id="tab-nav"
                    class="tab-btn text-slate-500 dark:text-slate-400 hover:text-[#005ab7] font-['Manrope'] tracking-tight font-bold transition-all duration-300"
                    onclick="switchPage('nav')">导航</button>
                <!-- 外链 -->
                <a class="text-slate-500 dark:text-slate-400 hover:text-[#005ab7] font-['Manrope'] tracking-tight font-bold hover:opacity-80 transition-opacity duration-300"
                    href="/blog">博客</a>
                <a class="text-slate-500 dark:text-slate-400 hover:text-[#005ab7] font-['Manrope'] tracking-tight font-bold hover:opacity-80 transition-opacity duration-300"
                    href="/forum">论坛</a>
                <a class="text-slate-500 dark:text-slate-400 hover:text-[#005ab7] font-['Manrope'] tracking-tight font-bold hover:opacity-80 transition-opacity duration-300"
                    href="/alist">资源共享云</a>
            </div>
            <div class="flex items-center gap-4">
                <!-- 账户组件：登录态由 app/js/main/auth.js 经 OAuth2 /api/me 检测 -->
                <div class="relative" id="auth-widget">
                    <a id="auth-btn" aria-label="账户"
                        class="flex items-center gap-2 text-[#515f74] dark:text-slate-400 hover:text-[#005ab7] transition-all duration-200"
                        href="https://sso.azurekiln.cn/oauth2/authorize">
                        <span class="material-symbols-outlined text-[26px]" id="auth-btn-icon"
                            data-icon="account_circle">account_circle</span>
                        <span id="auth-user-name" class="hidden md:inline text-sm font-bold max-w-[8rem] truncate"></span>
                    </a>
                    <!-- 登录后悬停菜单 -->
                    <div id="auth-menu" class="hidden absolute right-0 top-full pt-3 w-64 z-50">
                        <div
                            class="bg-surface-container-lowest dark:bg-slate-900 rounded-xl border border-outline-variant overflow-hidden">
                            <div class="px-5 py-4 flex items-center gap-3 border-b border-outline-variant/10">
                                <div id="auth-avatar"
                                    class="w-10 h-10 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center overflow-hidden shrink-0">
                                </div>
                                <div class="min-w-0">
                                    <p id="auth-menu-name" class="text-sm font-bold text-on-surface truncate">未登录</p>
                                    <p id="auth-menu-email" class="text-xs text-secondary truncate"></p>
                                </div>
                            </div>
                            <a id="auth-profile-link" href="#"
                                class="flex items-center gap-3 px-5 py-3 text-sm font-bold text-on-surface hover:bg-surface-container-high transition-colors">
                                <span class="material-symbols-outlined text-lg text-secondary"
                                    data-icon="person">person</span>
                                进入个人中心
                            </a>
                            <a id="auth-logout-link" href="#"
                                class="hidden items-center gap-3 px-5 py-3 text-sm font-bold text-error hover:bg-surface-container-high transition-colors border-t border-outline-variant/10">
                                <span class="material-symbols-outlined text-lg text-secondary"
                                    data-icon="logout">logout</span>
                                退出登录
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        <div class="bg-[#f1f3f5] dark:bg-slate-900 h-[1px] w-full"></div>
    </header>

    <!-- ── 通知栏 ──────────────────────────────────────────── -->
    <div class="w-full bg-surface-container-low dark:bg-slate-900/50 border-b border-outline-variant/10 overflow-hidden transition-all duration-300"
        id="notification-bar" style="display: none;">
        <div class="max-w-7xl mx-auto px-8 py-2 flex items-center justify-center">
            <p class="text-xs text-secondary font-medium tracking-wide flex items-center gap-2">
                <span class="relative flex h-2 w-2">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                </span>
                正在跳转：
            </p>
            <p class="text-xs text-secondary font-medium tracking-wide flex items-center gap-2" id="redirect-url">
                /xxxxxxxx
            </p>
        </div>
    </div>

    <main class="pt-0">

        <!-- ══ 首页 ══════════════════════════════════════════ -->
        <div id="page-home">

            <!-- ── Hero ─────────────────────────────────── -->
            <section
                class="relative px-8 py-20 md:py-32 flex flex-col items-center text-center max-w-7xl mx-auto overflow-hidden">
                <div
                    class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[400px] bg-gradient-to-b from-primary/5 to-transparent rounded-full blur-3xl -z-10">
                </div>
                <span class="font-label text-xs tracking-[0.2em] text-primary mb-6 block uppercase">Digital Atheneum</span>
                <h1
                    class="font-headline text-4xl md:text-6xl font-extrabold tracking-tighter text-on-surface mb-8 max-w-4xl leading-tight">
                    欢迎访问我的网站</h1>
                <p class="font-body text-lg text-secondary max-w-2xl leading-relaxed mb-10">在这里发现深度技术博客、参与社区论坛讨论、获取云端共享资源。
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <button onclick="document.getElementById('home-feeds').scrollIntoView({behavior:'smooth'})"
                        class="px-8 py-4 bg-[#005ab7] text-white rounded-xl font-bold hover:opacity-90 transition-all transform active:scale-95 shadow-lg shadow-primary/20">立即探索内容</button>
                    <button onclick="document.getElementById('about-site').scrollIntoView({behavior:'smooth'})"
                        class="px-8 py-4 bg-surface-container-high text-on-secondary-container rounded-xl font-bold hover:bg-surface-container-highest transition-all transform active:scale-95">了解更多</button>
                </div>
            </section>

            <!-- ── 核心服务 ──────────────────────────────── -->
            <section class="px-8 py-16 max-w-7xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6" id="services-grid"></div>
            </section>

            <!-- ── 最新动态（RSS 聚合）───────────────────── -->
            <section class="px-8 py-16 max-w-7xl mx-auto" id="home-feeds">
                <div class="text-center mb-10">
                    <h2 class="font-headline text-2xl font-bold mb-4 text-on-surface">站点最新动态</h2>
                    <div class="w-12 h-1 bg-primary mx-auto rounded-full"></div>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- 博客最新文章 -->
                    <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/20 p-6 md:p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-primary/5 flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined" data-icon="article">article</span>
                                </div>
                                <div>
                                    <h3 class="font-headline text-lg font-bold text-on-surface">最新博客文章</h3>
                                    <p class="text-xs text-secondary">来自 AzureKilnBlog</p>
                                </div>
                            </div>
                            <a href="/blog" class="text-primary text-sm font-bold flex items-center gap-1 hover:gap-2 transition-all">
                                查看全部 <span class="material-symbols-outlined text-base" data-icon="arrow_forward">arrow_forward</span>
                            </a>
                        </div>
                        <div class="space-y-1" id="blog-feed"></div>
                    </div>
                    <!-- 论坛最新帖子 -->
                    <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/20 p-6 md:p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-primary/5 flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined" data-icon="forum">forum</span>
                                </div>
                                <div>
                                    <h3 class="font-headline text-lg font-bold text-on-surface">论坛最新帖子</h3>
                                    <p class="text-xs text-secondary">来自 AzureKiln Forum</p>
                                </div>
                            </div>
                            <a href="/forum" class="text-primary text-sm font-bold flex items-center gap-1 hover:gap-2 transition-all">
                                前往论坛 <span class="material-symbols-outlined text-base" data-icon="arrow_forward">arrow_forward</span>
                            </a>
                        </div>
                        <div class="space-y-1" id="forum-feed"></div>
                    </div>
                </div>
            </section>

            <!-- ── 社交媒体矩阵 ──────────────────────────── -->
            <section class="px-8 py-12 max-w-7xl mx-auto">
                <div class="text-center mb-10">
                    <h2 class="font-headline text-2xl font-bold mb-4 text-on-surface">社交媒体矩阵</h2>
                    <div class="w-12 h-1 bg-primary mx-auto rounded-full"></div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6" id="social-grid"></div>
            </section>

            <!-- ── 我的应用软件 ──────────────────────────── -->
            <section class="px-8 py-12 max-w-7xl mx-auto">
                <div class="text-center mb-10">
                    <h2 class="font-headline text-2xl font-bold mb-4 text-on-surface">我的应用软件</h2>
                    <div class="w-12 h-1 bg-primary mx-auto rounded-full"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8" id="software-grid"></div>
            </section>

            <!-- ── 技术支持 ──────────────────────────────── -->
            <section class="px-8 py-20 bg-surface-container-low/50 border-y border-outline-variant/10">
                <div class="max-w-7xl mx-auto">
                    <div class="text-center mb-12">
                        <h2 class="font-headline text-2xl font-bold mb-4">技术驱动 · 强力支持</h2>
                        <div class="w-12 h-1 bg-primary mx-auto rounded-full"></div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6" id="tech-grid"></div>
                </div>
            </section>

            <!-- ── 关于本站 ──────────────────────────────── -->
            <section class="px-8 py-20 max-w-7xl mx-auto" id="about-site">
                <div class="bg-surface-container-low/60 rounded-[2.5rem] border border-outline-variant/10 p-10 md:p-16">
                    <div class="text-center mb-10">
                        <span class="font-label text-xs tracking-[0.2em] text-primary uppercase block mb-3">About This Site</span>
                        <h2 class="font-headline text-3xl font-extrabold mb-4 text-on-surface">关于本站</h2>
                        <div class="w-12 h-1 bg-primary mx-auto rounded-full"></div>
                    </div>
                    <div class="max-w-3xl mx-auto space-y-5 text-secondary leading-loose text-[15px]">
                        <p>欢迎来到 AzureKilnSite，这里是站长"天青窑"的个人数字门户。本站以"数字雅典娜（Digital Atheneum）"为建站理念——希望在这片互联网的一隅，建造一座属于个人、也向所有人开放的数字图书馆与思想工坊。它不是一块冷冰冰的路牌，而是我多年学习、折腾与创作的沉淀之所：每一篇文章、每一次讨论、每一份资源，都是这座"窑火"中烧制出的器物。</p>
                        <p>整座站点由几个主要板块构成。博客（blog.azurekiln.cn）沉淀技术教程、安全排查手册、课程学习笔记与生活随笔，内容涵盖 Linux 运维、网络安全、程序开发以及各类日常折腾的记录；论坛（bbs.azurekiln.cn）是开放的交流社区，你可以在这里注册账号、发起话题、分享经验，与技术同好一起讨论成长；资源共享云提供便捷的在线存储与文件分享服务，帮助你在多设备之间同步与分发资源；此外还有我自主研发的软件作品——「栖居记」与「QFLIStudio+」，它们都从这里出发与你见面，未来也会在这里持续更新。</p>
                        <p>在技术层面，本站采用多子域协作的架构，首页作为门户枢纽，通过 RSS 动态聚合博客与论坛的最新内容，让每一次到访都能看到站点正在发生的变化。我始终相信，个人网站的价值不在于流量的多少，而在于内容的真诚与持续的耕耘：文章力求原创与实践所得，资源经过筛选，服务力求长期稳定运行，遇到问题也欢迎随时反馈，我会尽快修复。</p>
                        <p>如果你在浏览中发现了感兴趣的内容，欢迎收藏本站、订阅 RSS，或加入论坛与我交流。愿这座"数字之窑"常烧常新，也欢迎你常来坐坐。</p>
                    </div>
                    <div class="mt-10 flex flex-wrap justify-center gap-4">
                        <a href="/blog" class="px-6 py-3 rounded-full bg-primary/5 text-primary font-bold text-sm hover:bg-primary/10 transition-colors flex items-center gap-2">
                            <span class="material-symbols-outlined text-base" data-icon="article">article</span> 阅读博客
                        </a>
                        <a href="/forum" class="px-6 py-3 rounded-full bg-primary/5 text-primary font-bold text-sm hover:bg-primary/10 transition-colors flex items-center gap-2">
                            <span class="material-symbols-outlined text-base" data-icon="forum">forum</span> 加入论坛
                        </a>
                        <a href="/alist" class="px-6 py-3 rounded-full bg-primary/5 text-primary font-bold text-sm hover:bg-primary/10 transition-colors flex items-center gap-2">
                            <span class="material-symbols-outlined text-base" data-icon="cloud_download">cloud_download</span> 资源云
                        </a>
                    </div>
                    <p class="mt-8 text-center">
                        <a href="/about.php" class="text-primary text-sm font-bold inline-flex items-center gap-1 hover:gap-2 transition-all">
                            查看完整「关于我们」 <span class="material-symbols-outlined text-base" data-icon="arrow_forward">arrow_forward</span>
                        </a>
                    </p>
                </div>
            </section>

        </div><!-- /#page-home -->

        <!-- ══ 导航页 ═════════════════════════════════════════ -->
        <div id="page-nav" style="display:none;">

            <!-- ── 搜索 & 欢迎 ───────────────────────────── -->
            <section class="mb-20 pt-12 px-6 md:px-12 max-w-7xl mx-auto text-center md:text-left">
                <div class="max-w-3xl">
                    <h1 class="font-headline text-5xl md:text-6xl font-extrabold tracking-tighter text-on-surface mb-6 leading-[1.1]">
                        Welcome to your <br/><span class="text-primary italic">digital library.</span>
                    </h1>
                    <div class="relative group max-w-2xl mt-8">
                        <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-secondary group-focus-within:text-primary transition-colors">search</span>
                        </div>
                        <input class="w-full bg-surface-container-lowest border-none rounded-full py-5 pl-14 pr-6 text-lg shadow-sm focus:ring-2 focus:ring-primary/20 transition-all placeholder:text-outline/60"
                            placeholder="Search your bookmarks, tools, and inspiration..." type="text"/>
                    </div>
                </div>
            </section>

            <!-- ── Daily Favorites Bento ─────────────────── -->
            <section class="mb-16 px-6 md:px-12 max-w-7xl mx-auto">
                <div class="flex items-center justify-between mb-8">
                    <span class="font-label text-xs uppercase tracking-[0.2em] font-bold text-secondary">DAILY ESSENTIALS</span>
                    <div class="h-[1px] flex-grow mx-6 bg-outline-variant/20"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 h-auto md:h-[400px]">
                    <!-- GitHub 大卡片 -->
                    <a class="md:col-span-7 bg-surface-container-low rounded-xl p-8 group relative overflow-hidden flex flex-col justify-end hover:bg-surface-container-highest transition-all duration-500" href="#">
                        <div class="absolute top-8 right-8 text-primary opacity-20 group-hover:opacity-100 transition-opacity">
                            <span class="material-symbols-outlined text-6xl">terminal</span>
                        </div>
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-on-surface rounded-lg flex items-center justify-center">
                                    <span class="material-symbols-outlined text-white">code</span>
                                </div>
                                <h3 class="font-headline text-2xl font-bold">GitHub</h3>
                            </div>
                            <p class="text-secondary max-w-md">The core of development. Review pull requests, check notifications, and manage repositories.</p>
                        </div>
                    </a>
                    <!-- 右侧小卡片 -->
                    <div class="md:col-span-5 grid grid-rows-2 gap-6">
                        <a class="bg-surface-container-lowest rounded-xl p-6 group flex items-center gap-5 hover:bg-surface-container-high transition-all duration-300" href="#">
                            <div class="w-16 h-16 bg-[#fb7299]/10 rounded-full flex items-center justify-center text-[#fb7299]">
                                <span class="material-symbols-outlined text-3xl">movie</span>
                            </div>
                            <div>
                                <h3 class="font-headline text-xl font-bold">Bilibili</h3>
                                <p class="text-sm text-secondary">Creative content and learning videos.</p>
                            </div>
                        </a>
                        <a class="bg-primary/5 rounded-xl p-6 group flex items-center gap-5 hover:bg-primary/10 transition-all duration-300" href="#">
                            <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center text-white">
                                <span class="material-symbols-outlined text-3xl">edit_note</span>
                            </div>
                            <div>
                                <h3 class="font-headline text-xl font-bold">Personal Blog</h3>
                                <p class="text-sm text-secondary">Drafting ideas and publishing insights.</p>
                            </div>
                        </a>
                    </div>
                </div>
            </section>

            <!-- ── 分类导航（JS 渲染）────────────────────── -->
            <div id="nav-categories" class="px-6 md:px-12 max-w-7xl mx-auto pb-24 space-y-16"></div>

        </div><!-- /#page-nav -->

    </main>

    <!-- ── Footer ─────────────────────────────────────────── -->
    <footer class="w-full py-16 border-t border-opacity-10 border-[#515f74] bg-[#f7f9fb] dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-8 md:px-12 flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="flex flex-col items-center md:items-start gap-2">
                <span
                    class="text-[#515f74] dark:text-slate-400 font-['Inter'] text-[0.75rem] uppercase tracking-widest leading-relaxed">AzureKilnSite
                    - 探索数字未来的无限可能</span>
                <p class="text-[#515f74] dark:text-slate-500 font-['Inter'] text-[0.75rem] uppercase tracking-widest">©
                    2024 AzureKilnSite. Built on The Digital Atheneum philosophy.</p>
            </div>
            <div class="flex gap-8 flex-wrap justify-center">
                <a class="text-[#515f74] dark:text-slate-500 hover:text-[#005ab7] transition-colors duration-200 hover:underline font-['Inter'] text-[0.75rem] uppercase tracking-widest"
                    href="/about.php">关于我们</a>
                <a class="text-[#515f74] dark:text-slate-500 hover:text-[#005ab7] transition-colors duration-200 hover:underline font-['Inter'] text-[0.75rem] uppercase tracking-widest"
                    href="/contact.php">联系我们</a>
                <a class="text-[#515f74] dark:text-slate-500 hover:text-[#005ab7] transition-colors duration-200 hover:underline font-['Inter'] text-[0.75rem] uppercase tracking-widest"
                    href="/privacy.php">隐私政策</a>
                <a class="text-[#515f74] dark:text-slate-500 hover:text-[#005ab7] transition-colors duration-200 hover:underline font-['Inter'] text-[0.75rem] uppercase tracking-widest"
                    href="https://blog.azurekiln.cn/rss.php">RSS 订阅</a>
            </div>
        </div>
    </footer>

    <script>
        /* ── OAuth2 单点登录配置（需与 azurekiln-oauth2 服务中登记的客户端一致）── */
        window.__AK_SSO__ = {
            base: 'https://sso.azurekiln.cn',       // OAuth2 服务地址，按实际部署域名调整
            clientId: 'azurekiln-main-site',        // 在 SSO 管理页 (/apps.html) 登记的客户端 ID
            redirectUri: 'https://azurekiln.cn/',   // 客户端登记的回调地址（登录后跳回主站）
            scope: 'openid profile email',
            logoutReturn: 'https://azurekiln.cn/'   // 退出登录后返回地址（须在 SSO 的 LOGOUT_REDIRECT_HOSTS 白名单内）
        };
        /* ── RSS 动态数据（由 feed_data.php 服务端注入）───────── */
        window.__FEEDS__ = {
            blog: <?php echo json_encode($AK_BLOG_FEED, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
            forum: <?php echo json_encode($AK_FORUM_FEED, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
        };
    </script>
    <script src="<?php echo ak_asset('app/js/main/render.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/main/auth.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/main/nav.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/main/router.js'); ?>"></script>
    <script>
        /* ── 页面切换逻辑 ─────────────────────────────────────── */
        const PAGES = ['home', 'nav'];

        function switchPage(target) {
            PAGES.forEach(id => {
                const page = document.getElementById('page-' + id);
                const tab  = document.getElementById('tab-' + id);
                if (!page || !tab) return;

                const isActive = id === target;
                // 页面显示/隐藏（带淡入效果）
                if (isActive) {
                    page.style.display = '';
                    requestAnimationFrame(() => { page.style.opacity = '1'; });
                } else {
                    page.style.opacity = '0';
                    page.style.display = 'none';
                }
                // tab 高亮
                if (isActive) {
                    tab.classList.add('text-[#005ab7]', 'dark:text-[#0072e5]', 'border-b-2', 'border-[#005ab7]', 'pb-1');
                    tab.classList.remove('text-slate-500', 'dark:text-slate-400');
                } else {
                    tab.classList.remove('text-[#005ab7]', 'dark:text-[#0072e5]', 'border-b-2', 'border-[#005ab7]', 'pb-1');
                    tab.classList.add('text-slate-500', 'dark:text-slate-400');
                }
            });
            // 切换到导航页时懒渲染
            if (target === 'nav') renderNavPage();
            // 同步 URL hash，方便刷新保持状态
            history.replaceState(null, '', target === 'home' ? '#' : '#nav');
        }

        // 启动时根据 hash 决定初始页
        document.addEventListener('DOMContentLoaded', () => {
            const init = location.hash === '#nav' ? 'nav' : 'home';
            switchPage(init);
        });
    </script>
</body>

</html>