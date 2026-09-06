<!DOCTYPE html>
<html class="light" lang="zh-CN">
<?php require_once __DIR__ . "/app_helpers.php"; ?>
<?php require_once __DIR__ . '/content_data.php'; ?>

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>隐私政策 - AzureKilnSite</title>
    <meta name="description" content="AzureKilnSite 隐私政策：说明本站如何收集、使用与保护您的数据，以及登录会话 Cookie 与第三方广告 Cookie（如 Google AdSense）的使用方式与您的选择。" />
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
            <span class="font-label text-xs tracking-[0.2em] text-primary uppercase block mb-3">Privacy Policy</span>
            <h1 class="font-headline text-4xl md:text-5xl font-extrabold tracking-tighter text-on-surface mb-6">隐私政策</h1>
            <div class="w-12 h-1 bg-primary mx-auto rounded-full"></div>
            <p class="text-secondary text-sm mt-6">最后更新：2026 年 9 月 4 日</p>
        </header>

        <div class="space-y-12">
            <!-- 1 引言 -->
            <section>
                <h2 class="font-headline text-2xl font-bold text-on-surface mb-4">一、引言与适用范围</h2>
                <div class="space-y-3 text-secondary leading-relaxed">
                    <p>AzureKilnSite（"本站"，包括 azurekiln.cn 主站及其博客、论坛、资源共享云等子站点）非常重视用户的隐私。本隐私政策说明我们在您访问本站、注册账号、登录、发帖或使用各项服务时，如何收集、使用、存储与保护您的信息，以及您所拥有的选择与权利。</p>
                    <p>请在使用本站前仔细阅读本政策。使用本站即表示您理解并同意本政策的条款；若您不同意，请停止使用相关服务。</p>
                </div>
            </section>

            <!-- 2 收集的信息 -->
            <section>
                <h2 class="font-headline text-2xl font-bold text-on-surface mb-4">二、我们收集的信息</h2>
                <div class="space-y-3 text-secondary leading-relaxed">
                    <p><strong class="text-on-surface">账号信息：</strong>当您通过统一登录（OAuth2 单点登录）注册或登录时，我们会收集并存储您的用户名、电子邮箱、头像与个人资料（如昵称、个人简介）。这些信息用于在论坛等场景中标识您的身份。</p>
                    <p><strong class="text-on-surface">您主动发布的内容：</strong>您在论坛、博客评论区发布的内容（包括文字与附件）会被公开存储与展示。</p>
                    <p><strong class="text-on-surface">日志数据：</strong>为保障服务安全与排查故障，服务器会记录访问日志，包括 IP 地址、浏览器标识（User-Agent）、访问时间与所请求的页面。</p>
                    <p><strong class="text-on-surface">我们不会：</strong>出售您的个人信息；在未经您同意或法律要求的情况下向无关第三方披露您的个人信息。</p>
                </div>
            </section>

            <!-- 3 Cookie -->
            <section>
                <h2 class="font-headline text-2xl font-bold text-on-surface mb-4">三、Cookie 的使用</h2>
                <div class="space-y-3 text-secondary leading-relaxed">
                    <p>Cookie 是网站存储在您浏览器中的小型文本文件，用于让网站记住您的访问状态。本站使用以下几类 Cookie：</p>
                    <p><strong class="text-on-surface">登录会话 Cookie（必需）：</strong>当您登录后，我们的统一登录服务会通过会话 Cookie 记录您的登录状态，使您无需在每次访问时重复登录，并在主站、论坛等子站点之间保持一致的身份体验。此类 Cookie 是提供账号功能所必需的，清除后将退出登录。</p>
                    <p><strong class="text-on-surface">偏好设置 Cookie（可选）：</strong>例如浅色/深色主题等界面偏好，仅保存在您的浏览器本地。</p>
                    <p><strong class="text-on-surface">第三方 Cookie：</strong>详见下文"第三方广告与分析"。您可以通过浏览器设置随时删除或阻止 Cookie，但阻止必需 Cookie 可能导致部分功能（如登录）无法使用。</p>
                </div>
            </section>

            <!-- 4 第三方广告 -->
            <section>
                <h2 class="font-headline text-2xl font-bold text-on-surface mb-4">四、第三方广告（Google AdSense）</h2>
                <div class="space-y-3 text-secondary leading-relaxed">
                    <p>本站使用 Google AdSense 展示广告以支持服务运营。Google 作为第三方供应商，会使用 Cookie 向本站投放广告。具体而言：</p>
                    <p>· Google 及其合作伙伴可能使用广告 Cookie（包括 DoubleClick DART Cookie），根据您对本站及其他网站的访问情况，向您展示个性化广告；</p>
                    <p>· 您可以访问 <a class="text-primary font-bold hover:underline" href="https://adssettings.google.com" rel="noopener nofollow" target="_blank">Google 广告设置（adssettings.google.com）</a> 关闭广告个性化，或访问 <a class="text-primary font-bold hover:underline" href="https://www.aboutads.info/choices/" rel="noopener nofollow" target="_blank">aboutads.info/choices</a> 管理第三方广告 Cookie；</p>
                    <p>· 欧盟/英国用户还可通过本站的 Cookie 同意提示管理广告 Cookie 授权；加州用户有权选择拒绝"出售或共享"个人信息（本站不出售个人信息），可通过<a href="/contact.php" class="text-primary font-bold hover:underline">联系我们</a>行使相关权利。</p>
                    <p>有关 Google 如何使用数据的更多信息，请参阅 <a class="text-primary font-bold hover:underline" href="https://policies.google.com/technologies/partner-sites" rel="noopener nofollow" target="_blank">Google 合作伙伴网站如何使用信息</a>。</p>
                </div>
            </section>

            <!-- 5 第三方服务 -->
            <section>
                <h2 class="font-headline text-2xl font-bold text-on-surface mb-4">五、第三方服务与外部链接</h2>
                <div class="space-y-3 text-secondary leading-relaxed">
                    <p>本站由多个子服务组成，登录由统一身份认证服务提供；资源云等功能的正常运转依赖云服务商的基础设施。这些服务在向您提供功能时会按照各自的隐私政策处理数据。</p>
                    <p>本站包含指向外部网站（如博客文章中引用的参考资料）的链接。我们无法控制外部网站的隐私实践，请阅读目标网站自身的隐私政策。</p>
                </div>
            </section>

            <!-- 6 数据安全 -->
            <section>
                <h2 class="font-headline text-2xl font-bold text-on-surface mb-4">六、数据的存储与安全</h2>
                <div class="space-y-3 text-secondary leading-relaxed">
                    <p>本站采取合理的技术与管理措施保护您的数据，包括全站 HTTPS 加密传输、登录凭据加密存储、最小化收集原则与访问权限控制。数据保存期限以实现本政策所述目的所必需为限，超出期限或您注销账号后，相关数据将被删除或匿名化处理。</p>
                    <p>尽管如此，没有任何互联网传输或存储方式是绝对安全的，我们无法保证百分之百的安全；如发生影响您权益的数据安全事件，我们将依法及时通知您。</p>
                </div>
            </section>

            <!-- 7 用户权利 -->
            <section>
                <h2 class="font-headline text-2xl font-bold text-on-surface mb-4">七、您的权利</h2>
                <div class="space-y-3 text-secondary leading-relaxed">
                    <p>您可以：访问与更正您的个人资料（在登录后进入个人中心自助修改头像、昵称、简介与密码）；解除第三方账号绑定；注销账号或删除您发布的内容；请求我们导出或删除您的个人数据。</p>
                    <p>对于来自欧盟/欧洲经济区的用户，您还享有《通用数据保护条例》（GDPR）项下的访问、更正、删除、限制处理、数据可携带与反对处理等权利；对于加州用户，您享有《加州消费者隐私法案》（CCPA）项下的知情、删除与不受歧视等权利。行使上述权利请通过<a href="/contact.php" class="text-primary font-bold hover:underline">联系我们</a>页面所列渠道提出，我们将在合理期限内处理。</p>
                </div>
            </section>

            <!-- 8 未成年人 -->
            <section>
                <h2 class="font-headline text-2xl font-bold text-on-surface mb-4">八、未成年人保护</h2>
                <div class="space-y-3 text-secondary leading-relaxed">
                    <p>本站面向一般用户，不面向 14 周岁以下的儿童，也不会有意收集儿童的个人信息。如果您是儿童监护人并认为您的孩子向我们提供了个人信息，请与我们联系，我们将尽快删除相关数据。</p>
                </div>
            </section>

            <!-- 9 政策变更 -->
            <section>
                <h2 class="font-headline text-2xl font-bold text-on-surface mb-4">九、隐私政策的变更</h2>
                <div class="space-y-3 text-secondary leading-relaxed">
                    <p>本站可能不定期更新本政策。重大变更将在本页面公布并更新"最后更新"日期；建议您定期查阅本页面以了解最新内容。继续使用本站即视为接受更新后的政策。</p>
                </div>
            </section>

            <!-- 10 联系 -->
            <section class="bg-surface-container-low/60 rounded-[2rem] border border-outline-variant/10 p-8 md:p-10">
                <h2 class="font-headline text-xl font-bold text-on-surface mb-3">十、如何联系我们</h2>
                <p class="text-secondary leading-relaxed mb-2">如您对本政策或个人数据处理有任何疑问、投诉或请求，请通过<a href="/contact.php" class="text-primary font-bold hover:underline">「联系我们」</a>页面所列的渠道与站长取得联系，我们将尽快回复。</p>
                <p class="text-secondary leading-relaxed">相关页面：<a href="/about.php" class="text-primary font-bold hover:underline">关于我们</a> · <a href="/contact.php" class="text-primary font-bold hover:underline">联系我们</a></p>
            </section>
        </div>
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
