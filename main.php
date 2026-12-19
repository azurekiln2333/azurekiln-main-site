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
    <title>AzureKilnSite · 天青窑 — 窑主的书房</title>
    <meta name="description"
        content="AzureKilnSite（天青窑）个人数字门户：技术博客、社区论坛、资源共享云与自研软件的一站式入口。" />
    <meta property="og:title" content="AzureKilnSite - 天青窑的数字门户" />
    <meta property="og:description"
        content="技术博客、社区论坛、资源共享云与自研软件的一站式入口。" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://azurekiln.cn/" />
    <!-- Material Symbols（动态内容图标由后台数据驱动） -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <!-- 字体：与公司站（窑厂）同一套 —— Noto Serif SC / Instrument Serif / JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&family=Noto+Serif+SC:wght@400;500;700;900&display=swap" rel="stylesheet">
    <script src="<?php echo ak_asset('app/js/functions.js'); ?>"></script>
    <link href="<?php echo ak_asset('app/css/studio.base.css'); ?>" rel="stylesheet" />
    <link href="<?php echo ak_asset('app/css/studio.chrome.css'); ?>" rel="stylesheet" />
    <link href="<?php echo ak_asset('app/css/studio.hero.css'); ?>" rel="stylesheet" />
    <link href="<?php echo ak_asset('app/css/studio.sections.css'); ?>" rel="stylesheet" />
    <link href="<?php echo ak_asset('app/css/studio.footer.css'); ?>" rel="stylesheet" />
    <script>
        // 主题初始化：URL 参数 > 本地偏好 > 跟随系统（置于 head 避免闪白）
        (function () {
            var root = document.documentElement;
            root.classList.add('js');
            var urlTheme = null;
            try { urlTheme = new URLSearchParams(location.search).get('theme'); } catch (e) {}
            var stored = null;
            try { stored = localStorage.getItem('ak-theme'); } catch (e) {}
            var dark = urlTheme ? urlTheme === 'dark'
                : stored ? stored === 'dark'
                : window.matchMedia('(prefers-color-scheme: dark)').matches;
            root.classList.toggle('dark', dark);
            root.classList.toggle('light', !dark);
        })();
    </script>
</head>

<body>

    <!-- ── TopNavBar ──────────────────────────────────────── -->
    <header class="nav">
        <div class="nav-inner">
            <a class="logo" href="/" aria-label="AzureKilnSite 天青窑">
                <span class="logo-seal" aria-hidden="true">天青</span>
                <span class="logo-text">AzureKilnSite<em>窑主的书房</em></span>
            </a>
            <!-- 由 app.vue.js 按 $AK_CONTENT['header_nav'] 渲染（Vue 3） -->
            <nav class="nav-links" id="header-nav"></nav>
            <div class="nav-right">
                <button id="theme-toggle" aria-label="切换深色模式" class="icon-btn">
                    <span class="material-symbols-outlined" id="theme-toggle-icon"
                        data-icon="dark_mode">dark_mode</span>
                </button>
                <div class="auth-widget" id="auth-widget">
                    <a id="auth-btn" aria-label="账户" class="auth-btn"
                        href="https://sso.azurekiln.cn/oauth2/authorize">
                        <span class="material-symbols-outlined" id="auth-btn-icon"
                            data-icon="account_circle">account_circle</span>
                        <span id="auth-user-name" class="auth-name"></span>
                    </a>
                    <!-- 登录后悬停菜单 -->
                    <div id="auth-menu" class="auth-menu">
                        <div class="am-head">
                            <div id="auth-avatar" class="am-avatar"></div>
                            <div class="min-w-0">
                                <p id="auth-menu-name" class="am-name">未登录</p>
                                <p id="auth-menu-email" class="am-email"></p>
                            </div>
                        </div>
                        <a id="auth-profile-link" href="#" class="am-item">
                            <span class="material-symbols-outlined" data-icon="person">person</span>
                            进入个人中心
                        </a>
                        <a id="auth-logout-link" href="#"
                            class="am-item danger hidden">
                            <span class="material-symbols-outlined" data-icon="logout">logout</span>
                            退出登录
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <?php $akNotice = $AK_CONTENT['site_notice'][0] ?? null; ?>
    <?php if ($akNotice && !empty($akNotice['text'])): ?>
    <!-- ── 公告栏（后台可编辑，关闭状态本地记忆）────────── -->
    <div id="site-notice" class="site-notice">
        <div class="site-notice-inner">
            <span class="material-symbols-outlined" data-icon="campaign">campaign</span>
            <span class="sn-text"><?php echo htmlspecialchars($akNotice['text'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php if (!empty($akNotice['href'])): ?>
            <a href="<?php echo htmlspecialchars($akNotice['href'], ENT_QUOTES, 'UTF-8'); ?>"
                class="sn-go">查看 →</a>
            <?php endif; ?>
            <button onclick="dismissSiteNotice(this)" aria-label="关闭公告" class="sn-close">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
    </div>
    <script>
        (function () {
            var bar = document.getElementById('site-notice');
            if (!bar) return;
            var text = bar.querySelector('.sn-text');
            var key = 'ak-notice-dismissed:' + (text ? text.textContent.trim().slice(0, 64) : '');
            try { if (localStorage.getItem(key) === '1') { bar.style.display = 'none'; } } catch (e) {}
            window.dismissSiteNotice = function () {
                bar.style.display = 'none';
                try { localStorage.setItem(key, '1'); } catch (e) {}
            };
        })();
    </script>
    <?php endif; ?>

    <!-- ── 通知栏（短链跳转时由 router.js 唤起）────────────── -->
    <div class="notification-bar" id="notification-bar" style="display: none;">
        <span class="pulse-dot"></span>
        <p>正在跳转：</p>
        <p id="redirect-url">/xxxxxxxx</p>
    </div>

    <main>

        <!-- ══ 首页 ══════════════════════════════════════════ -->
        <div id="page-home">

            <!-- ── Hero：月洞窗 ───────────────────────────── -->
            <section class="hero">
                <div class="wrap hero-grid">
                    <div class="hero-copy">
                        <div class="hero-kicker mono rv">AZURE KILN · 天青窑 · DIGITAL ATHENEUM</div>
                        <div id="hero-greeting"></div>
                        <h1>
                            <span class="rv rv-d1">欢迎来到</span><br>
                            <span class="rv rv-d2"><span class="em">天青窑</span>。</span>
                        </h1>
                        <div id="hero-quote"></div>
                        <p class="hero-sub rv rv-d3">这里是窑主的书房：写博客、开论坛、搭资源云，也亲手烧几件软件。窑在隔壁，书房常开，欢迎进来坐坐。</p>
                        <p class="hero-en rv rv-d3">Blog, forum, cloud &amp; software — <b>fired in the azure kiln.</b></p>
                        <div class="hero-cta rv rv-d4">
                            <a class="btn primary" href="#home-feeds">看看刚出窑的 <span class="arr">→</span></a>
                            <a class="btn" href="#about-site">关于这座窑</a>
                        </div>
                    </div>

                    <!-- 月洞窗：窗内实时釉面（studio.glaze.js），窗框十二时辰（studio.js） -->
                    <div class="hero-art rv rv-d2">
                        <div class="gate">
                            <svg class="gate__dial" id="gateDial" viewBox="0 0 600 600" aria-hidden="true"></svg>
                            <div class="gate__window" title="移动鼠标为釉面加温，点击投一把火">
                                <canvas id="glaze" aria-hidden="true"></canvas>
                            </div>
                        </div>
                        <div class="gate-cap mono" aria-hidden="true">
                            <span>此刻 <b id="gateHour">—</b> · <b id="gateGlaze">天青 · 雨后</b></span>
                            <span>窑温 <b id="gateTemp">1180</b>°C · <b id="gateState">静置</b></span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ── 跑马灯 ────────────────────────────────── -->
            <div class="marquee" aria-hidden="true">
                <div class="mq-track" id="mqTrack">
                    <span>技术博客<b>✺</b></span><span>社区论坛<b>✺</b></span><span>资源共享云<b>✺</b></span><span>自研软件<b>✺</b></span><span>雨过天青云破处<b>✺</b></span><span><em>Fired in the Azure Kiln</em><b>✺</b></span>
                </div>
            </div>

            <!-- ── 01 刚出窑的（RSS 聚合）─────────────────── -->
            <section class="sec" id="home-feeds">
                <div class="wrap">
                    <div class="sec-head rv">
                        <h2>刚出<em>窑</em>的</h2>
                        <div class="mono">01 · 最新动态 FRESH FROM THE KILN</div>
                    </div>
                    <div class="feeds-grid">
                        <div class="feed-card rv rv-d1">
                            <div class="fc-head">
                                <div>
                                    <h3>博客</h3>
                                    <span class="fc-from mono">BLOG.AZUREKILN.CN</span>
                                </div>
                                <a href="/blog" class="fc-more">查看全部 →</a>
                            </div>
                            <div id="blog-feed"></div>
                        </div>
                        <div class="feed-card rv rv-d2">
                            <div class="fc-head">
                                <div>
                                    <h3>论坛</h3>
                                    <span class="fc-from mono">BBS.AZUREKILN.CN</span>
                                </div>
                                <a href="/forum" class="fc-more">前往论坛 →</a>
                            </div>
                            <div id="forum-feed"></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ── 02 亲手烧的软件（器物由 studio.vessel.js 按名字生成）── -->
            <section class="sec" id="software">
                <div class="wrap">
                    <div class="sec-head rv">
                        <h2>亲手<em>烧</em>的软件</h2>
                        <div class="mono">02 · 自研软件 MY SOFTWARE</div>
                    </div>
                    <div class="sw-grid rv rv-d1" id="software-grid"></div>
                </div>
            </section>

            <!-- ── 03 窑主的印（社交矩阵）─────────────────── -->
            <section class="sec">
                <div class="wrap">
                    <div class="sec-head rv">
                        <h2>窑主的<em>印</em></h2>
                        <div class="mono">03 · 社交矩阵 SOCIAL SEALS</div>
                    </div>
                    <div class="social-grid rv rv-d1" id="social-grid"></div>
                </div>
            </section>

            <!-- ── 04 柴薪（技术支持）──────────────────────── -->
            <section class="sec">
                <div class="wrap">
                    <div class="sec-head rv">
                        <h2>让窑火<em>长明</em>的</h2>
                        <div class="mono">04 · 技术支持 INFRA SUPPORT</div>
                    </div>
                    <div class="tech-grid rv rv-d1" id="tech-grid"></div>
                </div>
            </section>

            <!-- ── 05 隔壁窑口（友情链接，后台可编辑）──────── -->
            <section class="sec" id="friends">
                <div class="wrap">
                    <div class="sec-head rv">
                        <h2>隔壁<em>窑口</em></h2>
                        <div class="mono">05 · 友情链接 FRIENDS OF THE KILN</div>
                    </div>
                    <div class="friends-grid rv rv-d1" id="friends-grid"></div>
                </div>
            </section>

            <!-- ── 06 关于这座窑 ───────────────────────────── -->
            <section class="sec" id="about-site">
                <div class="wrap">
                    <div class="about-site rv">
                        <div class="as-head">
                            <span class="as-kicker mono">06 · ABOUT THIS SITE</span>
                            <h2>关于这座<em>窑</em></h2>
                            <div class="as-seal" aria-hidden="true">天青<br>窑主</div>
                        </div>
                        <div>
                            <div class="as-body">
                                <?php foreach ($AK_CONTENT['about_paragraphs'] as $akParagraph): ?>
                                <p><?php echo htmlspecialchars($akParagraph, ENT_QUOTES, 'UTF-8'); ?></p>
                                <?php endforeach; ?>
                            </div>
                            <div class="as-actions">
                                <a href="/blog" class="btn"><span class="material-symbols-outlined">article</span> 阅读博客</a>
                                <a href="/forum" class="btn"><span class="material-symbols-outlined">forum</span> 加入论坛</a>
                                <a href="/alist" class="btn"><span class="material-symbols-outlined">cloud_download</span> 资源云</a>
                            </div>
                            <p class="as-more"><a href="/about.php">查看完整「关于我们」→</a></p>
                        </div>
                    </div>
                </div>
            </section>

        </div><!-- /#page-home -->

        <!-- ══ 导航页 ═════════════════════════════════════════ -->
        <div id="page-nav" style="display:none;">

            <!-- ── 搜索 & 欢迎 ───────────────────────────── -->
            <section class="pv-hero wrap">
                <div class="kicker mono rv">BOOKMARK SHELF · 书签架</div>
                <h1 class="rv rv-d1">欢迎来到你的<span class="em">数字书房</span>。</h1>
                <div class="pv-en mono rv rv-d2">WELCOME TO YOUR DIGITAL LIBRARY.</div>
                <div class="search-wrap rv rv-d3">
                    <span class="material-symbols-outlined">search</span>
                    <input id="nav-search" placeholder="搜一搜书签、工具和灵感…" type="text" autocomplete="off"/>
                </div>
            </section>

            <!-- ── Daily Favorites Bento ─────────────────── -->
            <section class="wrap rv rv-d2">
                <div class="shelf-label mono">DAILY ESSENTIALS</div>
                <div class="bento">
                    <a class="card bento-main" href="#">
                        <div class="bm-icon"><span class="material-symbols-outlined">terminal</span></div>
                        <div class="bm-tag"><span class="material-symbols-outlined">code</span></div>
                        <h3>GitHub</h3>
                        <p>The core of development. Review pull requests, check notifications, and manage repositories.</p>
                    </a>
                    <div class="bento-side">
                        <a class="card bento-mini" href="#">
                            <div class="bm-chip"><span class="material-symbols-outlined">movie</span></div>
                            <div>
                                <h3>Bilibili</h3>
                                <p>Creative content and learning videos.</p>
                            </div>
                        </a>
                        <a class="card bento-mini" href="/blog">
                            <div class="bm-chip"><span class="material-symbols-outlined">edit_note</span></div>
                            <div>
                                <h3>Personal Blog</h3>
                                <p>Drafting ideas and publishing insights.</p>
                            </div>
                        </a>
                    </div>
                </div>
            </section>

            <!-- ── 分类导航（Vue 渲染）────────────────────── -->
            <div id="nav-categories" class="wrap" style="padding-bottom:40px"></div>

        </div><!-- /#page-nav -->

    </main>

    <!-- ── 页脚：博古架（点一下烧一只小瓶，studio.js）──────── -->
    <footer class="footer">
        <div class="wrap shelf__head">
            <h2>常来坐坐。<em>Come by anytime.</em></h2>
            <div class="mono">点击架子 · 烧一只小瓶 · 本页 0 张图片</div>
        </div>
        <div class="shelf__board" id="shelfBoard" role="button" tabindex="0" aria-label="博古架：点击烧一只小瓶">
            <span class="shelf__count mono" id="shelfCount"></span>
            <div class="shelf__plank"></div>
        </div>
        <div class="wrap footer-credits">
            <div class="mono">
                AZUREKILNSITE · 探索数字未来的无限可能<br>
                © <?php echo date('Y'); ?> AzureKilnSite · DIGITAL ATHENEUM · 已稳定运行 <?php echo ak_running_days(); ?> 天
            </div>
            <div class="fc-links">
                <a href="/about.php">关于我们</a>
                <a href="/contact.php">联系我们</a>
                <a href="/privacy.php">隐私政策</a>
                <a href="https://blog.azurekiln.cn/rss.php">RSS 订阅</a>
            </div>
            <div class="fc-operator">
                <span>运营主体：广州算析万界网络科技有限公司</span>
                <span>窑厂在隔壁，书房在这里。</span>
            </div>
        </div>
    </footer>

    <!-- ── 回到顶部 ────────────────────────────────────────── -->
    <button id="back-top" aria-label="回到顶部">
        <span class="material-symbols-outlined">arrow_upward</span>
    </button>

    <script>
        /* ── 可编辑内容（azurekiln-admin 后台，app.vue.js 读取渲染）── */
        window.__CONTENT__ = <?php echo json_encode(array(
            'header_nav'     => $AK_CONTENT['header_nav'],
            'socials'        => $AK_CONTENT['socials'],
            'softwares'      => $AK_CONTENT['softwares'],
            'tech_supports'  => $AK_CONTENT['tech_supports'],
            'friends'        => $AK_CONTENT['friends'],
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
    <!-- 器物生成器须在 app.vue.js 之前（自研软件卡片用它烧器物） -->
    <script src="<?php echo ak_asset('app/js/main/studio.vessel.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/main/vue.global.prod.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/main/app.vue.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/main/auth.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/main/theme.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/main/router.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/main/studio.glaze.js'); ?>"></script>
    <script src="<?php echo ak_asset('app/js/main/studio.js'); ?>"></script>
</body>

</html>
