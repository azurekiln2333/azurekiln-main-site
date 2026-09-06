<!DOCTYPE html>
<html class="light" lang="zh-CN">
<?php require_once __DIR__ . "/app_helpers.php"; ?>
<?php require_once __DIR__ . '/content_data.php'; ?>

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>关于我们 - AzureKilnSite</title>
    <meta name="description" content="AzureKilnSite 关于我们：了解天青窑的个人数字门户——集技术博客、社区论坛、资源共享云与自研软件于一体的门户枢纽。" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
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
    </style>
</head>

<body
    class="bg-[#f7f9fb] dark:bg-slate-950 text-on-surface font-body selection:bg-primary-fixed selection:text-on-primary-fixed">

    <!-- ── TopNavBar ──────────────────────────────────────── -->
    <header class="w-full sticky top-0 z-50 bg-[#f7f9fb] dark:bg-slate-950 backdrop-blur-xl bg-opacity-80">
        <nav class="flex justify-between items-center px-8 md:px-12 py-6 max-w-7xl mx-auto">
            <a href="/" class="text-2xl font-black tracking-tighter text-[#005ab7] dark:text-[#0072e5] font-['Manrope']">
                AzureKilnSite
            </a>
            <div class="hidden md:flex items-center gap-8">
<?php foreach ($AK_CONTENT['header_nav'] as $akNavItem):
    $akHref = $akNavItem['type'] === 'home' ? '/' : ($akNavItem['type'] === 'nav' ? '/#nav' : (string)$akNavItem['href']);
    if ($akHref === '') { continue; } ?>
                <a class="text-slate-500 dark:text-slate-400 hover:text-[#005ab7] font-['Manrope'] tracking-tight font-bold hover:opacity-80 transition-opacity duration-300"
                    href="<?php echo htmlspecialchars($akHref, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($akNavItem['label'], ENT_QUOTES, 'UTF-8'); ?></a>
<?php endforeach; ?>                <a class="text-slate-500 dark:text-slate-400 hover:text-[#005ab7] font-['Manrope'] tracking-tight font-bold hover:opacity-80 transition-opacity duration-300"
                    href="/contact.php">联系我们</a>
            </div>
            <div class="flex items-center gap-4">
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
                        <span id="auth-user-name"
                            class="hidden md:inline text-sm font-bold max-w-[8rem] truncate"></span>
                    </a>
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

    <main class="max-w-4xl mx-auto px-6 md:px-12 py-16">
        <!-- ── 页头 ──────────────────────────────────────── -->
        <header class="text-center mb-14">
            <span class="font-label text-xs tracking-[0.2em] text-primary uppercase block mb-3">About Us</span>
            <h1 class="font-headline text-4xl md:text-5xl font-extrabold tracking-tighter text-on-surface mb-6">关于我们</h1>
            <div class="w-12 h-1 bg-primary mx-auto rounded-full"></div>
        </header>

        <!-- ── 我们是谁 ──────────────────────────────────── -->
        <section class="mb-14">
            <h2 class="font-headline text-2xl font-bold text-on-surface mb-4">我们是谁</h2>
            <div class="space-y-4 text-secondary leading-loose">
                <p>AzureKilnSite（天青窑）是站长"天青窑"的个人数字门户。本站以"数字雅典娜（Digital Atheneum）"为建站理念——希望在这片互联网的一隅，建造一座属于个人、也向所有人开放的数字图书馆与思想工坊。它不是一块冷冰冰的路牌，而是站长多年学习、折腾与创作的沉淀之所：每一篇文章、每一次讨论、每一份资源，都是这座"窑火"中烧制出的器物。</p>
                <p>站长是一名对 Linux 运维、网络安全与软件开发充满热情的学生开发者，白天上课、晚上写码，把课堂上、实验室里和深夜折腾中得到的经验，都整理成文字发布在博客中；同时把一些小工具、小软件做出来分享给需要的人。本站的所有服务均由站长个人维护，力求长期稳定运行。</p>
            </div>
        </section>

        <!-- ── 我们提供什么 ──────────────────────────────── -->
        <section class="mb-14">
            <h2 class="font-headline text-2xl font-bold text-on-surface mb-6">我们提供什么</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <a href="/blog" class="group p-6 rounded-3xl bg-surface-container-low border border-outline-variant/20 hover:bg-surface-container-high transition-all flex gap-4">
                    <div class="w-11 h-11 shrink-0 rounded-2xl bg-white dark:bg-slate-800 flex items-center justify-center text-primary shadow-sm">
                        <span class="material-symbols-outlined text-2xl" data-icon="article">article</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-on-surface mb-1">技术博客</h3>
                        <p class="text-sm text-secondary">技术教程、安全排查手册、课程学习笔记与生活随笔，涵盖 Linux 运维、网络安全、程序开发等方向。</p>
                    </div>
                </a>
                <a href="/forum" class="group p-6 rounded-3xl bg-surface-container-low border border-outline-variant/20 hover:bg-surface-container-high transition-all flex gap-4">
                    <div class="w-11 h-11 shrink-0 rounded-2xl bg-white dark:bg-slate-800 flex items-center justify-center text-primary shadow-sm">
                        <span class="material-symbols-outlined text-2xl" data-icon="forum">forum</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-on-surface mb-1">社区论坛</h3>
                        <p class="text-sm text-secondary">开放的交流社区，注册账号后可以发起话题、分享经验、与技术同好一起讨论成长。</p>
                    </div>
                </a>
                <a href="/alist" class="group p-6 rounded-3xl bg-surface-container-low border border-outline-variant/20 hover:bg-surface-container-high transition-all flex gap-4">
                    <div class="w-11 h-11 shrink-0 rounded-2xl bg-white dark:bg-slate-800 flex items-center justify-center text-primary shadow-sm">
                        <span class="material-symbols-outlined text-2xl" data-icon="cloud_download">cloud_download</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-on-surface mb-1">资源共享云</h3>
                        <p class="text-sm text-secondary">便捷的在线存储与文件分享服务，帮助你在多设备之间同步与分发资源。</p>
                    </div>
                </a>
                <div class="group p-6 rounded-3xl bg-surface-container-low border border-outline-variant/20 hover:bg-surface-container-high transition-all flex gap-4">
                    <div class="w-11 h-11 shrink-0 rounded-2xl bg-white dark:bg-slate-800 flex items-center justify-center text-primary shadow-sm">
                        <span class="material-symbols-outlined text-2xl" data-icon="home_app_fill">home_app_fill</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-on-surface mb-1">自研软件</h3>
                        <p class="text-sm text-secondary">自主研发的软件作品，如「栖居记」与「QFLIStudio+」，从这里出发与你见面并持续更新。</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── 我们的原则 ────────────────────────────────── -->
        <section class="mb-14">
            <h2 class="font-headline text-2xl font-bold text-on-surface mb-6">我们的原则</h2>
            <div class="space-y-4 text-secondary leading-loose">
                <p><strong class="text-on-surface">内容真诚。</strong>博客文章力求原创或实践所得，不堆砌口水内容；资源经过筛选，下载页面与说明力求清楚。</p>
                <p><strong class="text-on-surface">长期稳定。</strong>本站各子服务均以长期运营为目标，遇到故障会尽快修复；也欢迎通过<a href="/contact.php" class="text-primary font-bold hover:underline">联系我们</a>页面反馈问题。</p>
                <p><strong class="text-on-surface">开放交流。</strong>注册即可以在论坛参与讨论，站长会尽量回复每一条有价值的留言与提问。</p>
            </div>
        </section>

        <!-- ── 隐私与联系 ────────────────────────────────── -->
        <section class="bg-surface-container-low/60 rounded-[2rem] border border-outline-variant/10 p-8 md:p-10 mb-4">
            <h2 class="font-headline text-xl font-bold text-on-surface mb-3">隐私与联系</h2>
            <p class="text-secondary leading-relaxed mb-2">我们重视你的隐私：关于本站如何收集与使用数据、如何使用 Cookie（包括登录会话与第三方广告 Cookie），请阅读<a href="/privacy.php" class="text-primary font-bold hover:underline">《隐私政策》</a>。</p>
            <p class="text-secondary leading-relaxed">如果你有任何问题、建议或合作意向，欢迎通过<a href="/contact.php" class="text-primary font-bold hover:underline">「联系我们」</a>页面与站长取得联系。</p>
        </section>
    </main>

    <!-- ── Footer ─────────────────────────────────────────── -->
    <footer class="w-full py-16 border-t border-opacity-10 border-[#515f74] bg-[#f7f9fb] dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-8 md:px-12 flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="flex flex-col items-center md:items-start gap-2">
                <span class="text-[#515f74] dark:text-slate-400 font-['Inter'] text-[0.75rem] uppercase tracking-widest leading-relaxed">AzureKilnSite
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
            base: 'https://sso.azurekiln.cn',
            clientId: 'azurekiln-main-site',
            redirectUri: 'https://azurekiln.cn/',
            scope: 'openid profile email',
            logoutReturn: 'https://azurekiln.cn/'
        };
    </script>
    <script src="<?php echo ak_asset('app/js/main/auth.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/main/theme.js'); ?>"></script>
</body>

</html>
