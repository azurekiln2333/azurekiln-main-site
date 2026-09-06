<!DOCTYPE html>
<html class="light" lang="zh-CN">
<?php require_once __DIR__ . "/app_helpers.php"; ?>
<?php require_once __DIR__ . '/content_data.php'; ?>

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>联系我们 - AzureKilnSite</title>
    <meta name="description" content="AzureKilnSite 联系我们：通过邮件、论坛或社交媒体与站长天青窑取得联系，反馈问题、提出建议或洽谈合作。" />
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
<?php endforeach; ?>                <a class="text-[#005ab7] dark:text-[#0072e5] border-b-2 border-[#005ab7] pb-1 font-['Manrope'] tracking-tight font-bold transition-all duration-300"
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
            <span class="font-label text-xs tracking-[0.2em] text-primary uppercase block mb-3">Contact Us</span>
            <h1 class="font-headline text-4xl md:text-5xl font-extrabold tracking-tighter text-on-surface mb-6">联系我们</h1>
            <div class="w-12 h-1 bg-primary mx-auto rounded-full"></div>
        </header>

        <p class="text-secondary leading-loose mb-12 text-center max-w-2xl mx-auto">
            欢迎通过以下任意渠道与站长"天青窑"取得联系。无论是文章勘误、网站故障反馈、功能建议，还是交流技术与洽谈合作，我们都非常乐意听到你的声音。
        </p>

        <!-- ── 联系渠道 ──────────────────────────────────── -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-14">
            <div class="p-8 rounded-3xl bg-surface-container-low border border-outline-variant/20">
                <div class="w-12 h-12 rounded-2xl bg-primary/5 flex items-center justify-center text-primary mb-5">
                    <span class="material-symbols-outlined text-2xl" data-icon="mail">mail</span>
                </div>
                <h2 class="font-headline text-xl font-bold mb-2">电子邮件（推荐）</h2>
                <p class="text-secondary text-sm mb-4">适合故障反馈、商务合作与内容授权等正式事宜，请将问题尽量描述清楚并附上相关截图。</p>
                <a href="mailto:azurekiln@foxmail.com"
                    class="inline-flex items-center gap-2 text-primary font-bold hover:underline">
                    azurekiln@foxmail.com
                    <span class="material-symbols-outlined text-base" data-icon="open_in_new">open_in_new</span>
                </a>
            </div>
            <a href="/forum" class="group p-8 rounded-3xl bg-surface-container-low border border-outline-variant/20 hover:bg-surface-container-high transition-all block">
                <div class="w-12 h-12 rounded-2xl bg-primary/5 flex items-center justify-center text-primary mb-5">
                    <span class="material-symbols-outlined text-2xl" data-icon="forum">forum</span>
                </div>
                <h2 class="font-headline text-xl font-bold mb-2">论坛发帖</h2>
                <p class="text-secondary text-sm">技术问题、使用疑问建议直接在论坛发帖：让更多同好看到并参与讨论，你的问题也可能帮助到别人。注册账号后即可发帖。</p>
            </a>
            <a href="/blog" class="group p-8 rounded-3xl bg-surface-container-low border border-outline-variant/20 hover:bg-surface-container-high transition-all block">
                <div class="w-12 h-12 rounded-2xl bg-primary/5 flex items-center justify-center text-primary mb-5">
                    <span class="material-symbols-outlined text-2xl" data-icon="chat_bubble">chat_bubble</span>
                </div>
                <h2 class="font-headline text-xl font-bold mb-2">博客评论</h2>
                <p class="text-secondary text-sm">针对某篇文章的问题或补充，直接在对应文章下方留言是最快得到回复的方式，站长会逐条查看评论。</p>
            </a>
            <div class="p-8 rounded-3xl bg-surface-container-low border border-outline-variant/20">
                <div class="w-12 h-12 rounded-2xl bg-primary/5 flex items-center justify-center text-primary mb-5">
                    <span class="material-symbols-outlined text-2xl" data-icon="share">share</span>
                </div>
                <h2 class="font-headline text-xl font-bold mb-2">社交媒体</h2>
                <p class="text-secondary text-sm mb-4">也可以在社交平台找到站长的账号，私信或评论即可。</p>
                <div class="flex flex-wrap gap-3">
                    <a href="/my_bili" class="px-4 py-2 rounded-full bg-primary/5 text-primary text-sm font-bold hover:bg-primary/10 transition-colors">B站</a>
                    <a href="/my_wb" class="px-4 py-2 rounded-full bg-primary/5 text-primary text-sm font-bold hover:bg-primary/10 transition-colors">微博</a>
                    <a href="/my_rb" class="px-4 py-2 rounded-full bg-primary/5 text-primary text-sm font-bold hover:bg-primary/10 transition-colors">小红书</a>
                    <a href="/my_dy" class="px-4 py-2 rounded-full bg-primary/5 text-primary text-sm font-bold hover:bg-primary/10 transition-colors">抖音</a>
                </div>
            </div>
        </div>

        <!-- ── 温馨提示 ──────────────────────────────────── -->
        <section class="bg-surface-container-low/60 rounded-[2rem] border border-outline-variant/10 p-8 md:p-10">
            <h2 class="font-headline text-xl font-bold text-on-surface mb-3">温馨提示</h2>
            <div class="space-y-3 text-secondary leading-relaxed">
                <p><strong class="text-on-surface">故障反馈：</strong>如某个页面或服务无法访问，请说明发生时间、访问的地址与现象，附截图更佳。</p>
                <p><strong class="text-on-surface">商务合作：</strong>请将邮件主题注明"商务合作"，并在正文中说明合作形式与预期。</p>
                <p><strong class="text-on-surface">隐私事项：</strong>涉及个人数据访问、更正或删除的请求，同样可以通过邮件提出，详见<a href="/privacy.php" class="text-primary font-bold hover:underline">《隐私政策》</a>。</p>
            </div>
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
