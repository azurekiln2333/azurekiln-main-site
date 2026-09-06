<?php
// 数据库连接配置
require_once 'config.php';
include 'redirect.php';
// 静态资源版本号工具（ak_asset）
require_once 'app_helpers.php';
// 站点可编辑内容（azurekiln-admin 后台，$AK_CONTENT）
require_once 'content_data.php';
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
    <meta name="description"
        content="AzureKilnSite（天青窑）个人数字门户：技术博客、社区论坛、资源共享云与自研软件的一站式入口。" />
    <meta property="og:title" content="AzureKilnSite - 天青窑的数字门户" />
    <meta property="og:description"
        content="技术博客、社区论坛、资源共享云与自研软件的一站式入口。" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://azurekiln.cn/" />
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <!-- Google Fonts -->
    <script src="<?php echo ak_asset('app/js/functions.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/tailwind/tailwind.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/tailwind/tailwind.config.js'); ?>"></script>
    <link href="<?php echo ak_asset('app/css/dark-overrides.css'); ?>" rel="stylesheet" />
    <script>
        // 主题初始化：优先本地偏好，其次跟随系统（置于 head 避免闪白）
        (function () {
            var stored = null;
            try { stored = localStorage.getItem('ak-theme'); } catch (e) {}
            var dark = stored ? stored === 'dark'
                : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', dark);
            document.documentElement.classList.toggle('light', !dark);
        })();
    </script>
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
            <div class="hidden md:flex items-center gap-8" id="header-nav"><!-- 由 render.js 按 $AK_CONTENT['header_nav'] 渲染 --></div>
            <div class="flex items-center gap-4">
                <!-- 账户组件：登录态由 app/js/main/auth.js 经 OAuth2 /api/me 检测 -->
                <button id="theme-toggle" aria-label="切换深色模式"
                    class="text-[#515f74] dark:text-slate-400 hover:text-[#005ab7] transition-all duration-200">
                    <span class="material-symbols-outlined text-[22px]" id="theme-toggle-icon"
                        data-icon="dark_mode">dark_mode</span>
                </button>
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

    <?php $akNotice = $AK_CONTENT['site_notice'][0] ?? null; ?>
    <?php if ($akNotice && !empty($akNotice['text'])): ?>
    <!-- ── 公告栏（后台可编辑，关闭状态本地记忆）────────── -->
    <div id="site-notice" class="w-full bg-primary/5 dark:bg-primary/10 border-b border-outline-variant/10">
        <div class="max-w-7xl mx-auto px-8 py-2.5 flex items-center justify-center gap-3">
            <span class="material-symbols-outlined text-primary text-base shrink-0"
                data-icon="campaign">campaign</span>
            <span class="text-on-surface text-sm font-medium"><?php echo htmlspecialchars($akNotice['text'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php if (!empty($akNotice['href'])): ?>
            <a href="<?php echo htmlspecialchars($akNotice['href'], ENT_QUOTES, 'UTF-8'); ?>"
                class="text-primary text-sm font-bold hover:underline shrink-0">查看</a>
            <?php endif; ?>
            <button onclick="dismissSiteNotice(this)" aria-label="关闭公告"
                class="text-secondary hover:text-on-surface transition-colors shrink-0">
                <span class="material-symbols-outlined text-base">close</span>
            </button>
        </div>
    </div>
    <script>
        (function () {
            var bar = document.getElementById('site-notice');
            if (!bar) return;
            var text = document.querySelector('#site-notice .font-medium');
            var key = 'ak-notice-dismissed:' + (text ? text.textContent.trim().slice(0, 64) : '');
            try { if (localStorage.getItem(key) === '1') { bar.style.display = 'none'; } } catch (e) {}
            window.dismissSiteNotice = function (btn) {
                bar.style.display = 'none';
                try { localStorage.setItem(key, '1'); } catch (e) {}
            };
        })();
    </script>
    <?php endif; ?>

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
                <span class="font-label text-xs tracking-[0.2em] text-primary block uppercase">Digital Atheneum</span>
                <span id="hero-greeting" class="font-body text-sm text-secondary mb-6 block"></span>
                <h1
                    class="font-headline text-4xl md:text-6xl font-extrabold tracking-tighter text-on-surface mb-8 max-w-4xl leading-tight">
                    欢迎访问我的网站</h1>
                <p class="font-body text-lg text-secondary max-w-2xl leading-relaxed mb-4">在这里发现深度技术博客、参与社区论坛讨论、获取云端共享资源。
                </p>
                <p id="hero-quote" class="font-body text-sm text-secondary italic mb-10"></p>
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

            <!-- ── 友情链接（后台可编辑）───────────────────── -->
            <section class="px-8 py-12 max-w-7xl mx-auto" id="friends">
                <div class="text-center mb-10">
                    <h2 class="font-headline text-2xl font-bold mb-4 text-on-surface">友情链接</h2>
                    <div class="w-12 h-1 bg-primary mx-auto rounded-full"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" id="friends-grid"></div>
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
                        <?php foreach ($AK_CONTENT['about_paragraphs'] as $akParagraph): ?>
                        <p><?php echo htmlspecialchars($akParagraph, ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endforeach; ?>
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
                        <input id="nav-search" class="w-full bg-surface-container-lowest border-none rounded-full py-5 pl-14 pr-6 text-lg shadow-sm focus:ring-2 focus:ring-primary/20 transition-all placeholder:text-outline/60"
                            placeholder="Search your bookmarks, tools, and inspiration..." type="text" autocomplete="off"/>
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

    <!-- ── 回到顶部 ────────────────────────────────────────── -->
    <button id="back-top" aria-label="回到顶部" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
        class="hidden fixed bottom-8 right-8 z-50 w-12 h-12 rounded-full bg-primary text-on-primary shadow-lg shadow-primary/20 items-center justify-center hover:opacity-90 transition-all">
        <span class="material-symbols-outlined" data-icon="arrow_upward">arrow_upward</span>
    </button>
    <script>
        (function () {
            var btn = document.getElementById('back-top');
            if (!btn) return;
            var onScroll = function () {
                var show = window.scrollY > 400;
                btn.classList.toggle('hidden', !show);
                btn.classList.toggle('flex', show);
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        })();
    </script>

    <!-- ── Footer ─────────────────────────────────────────── -->
    <footer class="w-full py-16 border-t border-opacity-10 border-[#515f74] bg-[#f7f9fb] dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-8 md:px-12 flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="flex flex-col items-center md:items-start gap-2">
                <span
                    class="text-[#515f74] dark:text-slate-400 font-['Inter'] text-[0.75rem] uppercase tracking-widest leading-relaxed">AzureKilnSite
                    - 探索数字未来的无限可能</span>
                <p class="text-[#515f74] dark:text-slate-500 font-['Inter'] text-[0.75rem] uppercase tracking-widest">©
                    <?php echo date('Y'); ?> AzureKilnSite. Built on The Digital Atheneum philosophy.
                    · 已稳定运行 <?php echo ak_running_days(); ?> 天</p>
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
        /* ── 可编辑内容（azurekiln-admin 后台，render.js 读取渲染导航与卡片）── */
        window.__CONTENT__ = <?php echo json_encode(array(
            'header_nav'     => $AK_CONTENT['header_nav'],
            'services'       => $AK_CONTENT['services'],
            'socials'        => $AK_CONTENT['socials'],
            'softwares'      => $AK_CONTENT['softwares'],
            'tech_supports'  => $AK_CONTENT['tech_supports'],
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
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
    <script src="<?php echo ak_asset('app/js/main/theme.js'); ?>"></script>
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