/* ============================================================
   app.vue.js — AzureKilnSite（天青窑）Vue 3 渲染层
   依赖：app/js/main/vue.global.prod.js（Vue 3 全局构建，本地 vendored）
   数据契约与 render.js / nav.js 保持一致：
   - window.__CONTENT__（header_nav / socials / softwares / tech_supports / friends）
   - window.__FEEDS__（blog / forum，由 feed_data.php 服务端注入）
   - window.__AK_SSO__（由 auth.js 消费，本文件不处理）
   自研软件卡片的器物插画依赖 studio.vessel.js（window.AKVessel），须先于本文件加载
   ============================================================ */
(function () {
    'use strict';

    if (!window.Vue) {
        console.error('[AK] Vue 未能加载，动态区块降级为空。请检查 app/js/main/vue.global.prod.js');
        return;
    }
    const { createApp, reactive, computed, onMounted } = Vue;

    /* ── 全局响应式状态 ─────────────────────────────────────── */
    const store = reactive({
        page: location.hash === '#nav' ? 'nav' : 'home',
        query: ''
    });
    window.AKStore = store;

    /* ── 工具 ───────────────────────────────────────────────── */
    const escapeHtml = (str) => String(str ?? '').replace(/[&<>"']/g, c => (
        { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
    ));
    // 链接交给 Vue 绑定（Vue 已转义属性值），这里只拦截 javascript: / data: 等危险协议
    const safeUrl = (url) => {
        const u = String(url ?? '').trim();
        return /^(javascript|data|vbscript):/i.test(u.replace(/[\s\u0000-\u001f]+/g, '')) ? '#' : (u || '#');
    };
    const formatFeedDate = (ts) => {
        if (!ts) return '';
        const d = new Date(ts * 1000);
        const pad = n => String(n).padStart(2, '0');
        return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    };

    /* ── 页面切换（保持 switchPage 全局契约）────────────────── */
    window.switchPage = function (target) {
        store.page = target === 'nav' ? 'nav' : 'home';
        const home = document.getElementById('page-home');
        const nav = document.getElementById('page-nav');
        if (home) home.style.display = store.page === 'home' ? '' : 'none';
        if (nav) nav.style.display = store.page === 'nav' ? '' : 'none';
        if (store.page === 'nav') window.scrollTo({ top: 0 });
        history.replaceState(null, '', store.page === 'home' ? '#' : '#nav');
    };

    /* ── 公共数据 ───────────────────────────────────────────── */
    const AKC = window.__CONTENT__ || {};
    const SOCIALS = AKC.socials || [
        { icon: 'video_library', label: 'B站', href: '/my_bili' },
        { icon: 'share', label: '微博', href: '/my_wb' },
        { icon: 'auto_awesome', label: '小红书', href: '/my_rb' },
        { icon: 'movie', label: '抖音', href: '/my_dy' },
    ];
    const SOFTWARES = AKC.softwares || [
        { icon: 'home_app_fill', title: '栖居记', theme: 'primary', href: '/qjj' },
        { icon: 'studio_builder', title: 'QFLIStudio+', theme: 'inverse-surface', href: '/qli' },
    ];
    const TECH_SUPPORTS = AKC.tech_supports || [];
    const FRIENDS = AKC.friends || [];
    const HEADER_NAV = AKC.header_nav || [
        { label: '首页', type: 'home', href: '' },
        { label: '导航', type: 'nav', href: '' },
        { label: '博客', type: 'link', href: '/blog' },
        { label: '论坛', type: 'link', href: '/forum' },
        { label: '资源共享云', type: 'link', href: '/alist' },
    ];

    /* ── 顶部导航岛 ─────────────────────────────────────────── */
    createApp({
        setup() {
            return { HEADER_NAV, store, switchPage: window.switchPage };
        },
        template: `
        <template v-for="item in HEADER_NAV" :key="item.label">
            <a v-if="item.type === 'link'" class="nl-link" :href="item.href">{{ item.label }}</a>
            <button v-else-if="item.type === 'home'" id="tab-home"
                    class="nl-link" :class="{ on: store.page === 'home' }"
                    @click="switchPage('home')">{{ item.label }}</button>
            <button v-else-if="item.type === 'nav'" id="tab-nav"
                    class="nl-link" :class="{ on: store.page === 'nav' }"
                    @click="switchPage('nav')">{{ item.label }}</button>
        </template>`
    }).mount('#header-nav');

    /* ── Hero 问候与一言 ────────────────────────────────────── */
    createApp({
        setup() {
            const greeting = Vue.ref('');
            onMounted(() => {
                const now = new Date();
                const hour = now.getHours();
                const well = hour < 6 ? '夜深了' : hour < 9 ? '早上好' : hour < 12 ? '上午好'
                    : hour < 14 ? '中午好' : hour < 18 ? '下午好' : hour < 23 ? '晚上好' : '夜深了';
                const week = '日一二三四五六'.charAt(now.getDay());
                greeting.value = `${well}，今天是 ${now.getFullYear()} 年 ${now.getMonth() + 1} 月 ${now.getDate()} 日 星期${week}`;
            });
            return { greeting };
        },
        template: `<p class="greeting" id="hero-greeting">{{ greeting }}<span v-if="!greeting">&nbsp;</span></p>`
    }).mount('#hero-greeting');

    /* ── Hero 一言（hitokoto，失败回退本地语录）──────────────── */
    createApp({
        setup() {
            const quote = Vue.ref('');
            onMounted(() => {
                const fallback = [
                    { t: '千里之行，始于足下。', f: '老子' },
                    { t: '不积跬步，无以至千里。', f: '荀子' },
                    { t: '纸上得来终觉浅，绝知此事要躬行。', f: '陆游' },
                    { t: '学而不思则罔，思而不学则殆。', f: '孔子' },
                    { t: '路漫漫其修远兮，吾将上下而求索。', f: '屈原' },
                ];
                const show = item => { quote.value = `「${item.t}」 —— ${item.f}`; };
                const controller = new AbortController();
                const timer = setTimeout(() => controller.abort(), 4000);
                fetch('https://v1.hitokoto.cn/?c=i&c=k&c=d', { signal: controller.signal })
                    .then(resp => resp.ok ? resp.json() : Promise.reject(new Error('hitokoto ' + resp.status)))
                    .then(data => { clearTimeout(timer); show({ t: data.hitokoto, f: data.from || '佚名' }); })
                    .catch(() => { clearTimeout(timer); show(fallback[Math.floor(Math.random() * fallback.length)]); });
            });
            return { quote };
        },
        template: `<p class="hero-quote" id="hero-quote">{{ quote }}<span v-if="!quote">&nbsp;</span></p>`
    }).mount('#hero-quote');

    /* ── RSS 动态列表岛（blog / forum 共用）────────────────── */
    const FeedList = {
        props: ['items', 'cfg'],
        setup(props) { return { items: props.items, cfg: props.cfg, formatFeedDate, safeUrl }; },
        template: `
        <div class="feed-list" v-if="items && items.length">
            <a v-for="(item, i) in items" :key="item.link + item.title" class="feed-item"
               :href="safeUrl(item.link)" target="_blank" rel="noopener">
                <span class="fi-no">{{ String(i + 1).padStart(2, '0') }}</span>
                <div class="fi-body">
                    <h4>{{ item.title }}</h4>
                    <p v-if="item.desc" class="fi-desc">{{ item.desc }}</p>
                    <span v-if="item.extra" class="fi-extra">{{ item.extra }}</span>
                </div>
                <span class="fi-date">{{ formatFeedDate(item.time) }}</span>
            </a>
        </div>
        <div class="feed-empty" v-else>
            <span class="material-symbols-outlined">{{ cfg.emptyIcon }}</span>
            <p>{{ cfg.emptyText }}</p>
            <a class="btn" :href="cfg.href">{{ cfg.hrefLabel }} <span class="arr">→</span></a>
        </div>`
    };

    const FEEDS = window.__FEEDS__ || {};
    createApp({
        components: { FeedList },
        setup() {
            return { blog: FEEDS.blog || [] };
        },
        template: `
        <feed-list :items="blog" :cfg="{
            icon: 'article', emptyIcon: 'rss_feed',
            emptyText: '暂时没有获取到最新文章，去博客看看吧。',
            href: '/blog', hrefLabel: '前往博客'
        }"></feed-list>`
    }).mount('#blog-feed');

    createApp({
        components: { FeedList },
        setup() {
            return { forum: FEEDS.forum || [] };
        },
        template: `
        <feed-list :items="forum" :cfg="{
            icon: 'chat_bubble', emptyIcon: 'forum',
            emptyText: '论坛动态正在准备中，先去论坛逛逛、发个帖子吧。',
            href: '/forum', hrefLabel: '前往论坛'
        }"></feed-list>`
    }).mount('#forum-feed');

    /* ── 社交矩阵岛 ─────────────────────────────────────────── */
    createApp({
        setup() { return { SOCIALS, safeUrl }; },
        template: `
        <a v-for="s in SOCIALS" :key="s.label" class="social-card" :href="safeUrl(s.href)">
            <span class="sc-seal">{{ (s.label || '').slice(0, 3) }}</span>
            <span class="min-w-0">
                <span class="sc-label">{{ s.label }}</span>
                <span class="sc-sub mono"><span class="material-symbols-outlined">{{ s.icon }}</span>关注 ↗</span>
            </span>
        </a>`
    }).mount('#social-grid');

    /* ── 应用软件岛 ─────────────────────────────────────────── */
    createApp({
        setup() {
            // 每个软件按名字稳定地烧成一件器物（器型 / 釉色由 studio.vessel.js 决定）
            const V = window.AKVessel;
            const items = SOFTWARES.map((s, i) => {
                if (!V) return { ...s, art: '', glaze: null, form: null };
                const k = V.pick(s.title, s.theme);
                return { ...s, art: V.svg({ ...k, id: 'sw' + i, crop: true }), glaze: V.GLAZES[k.glaze], form: V.FORMS[k.form] };
            });
            return { items, safeUrl };
        },
        template: `
        <a v-for="(s, i) in items" :key="s.title" class="sw-card" :href="safeUrl(s.href)"
           :style="s.glaze ? { '--tone': s.glaze.tone, '--tone-ink': s.glaze.ink } : null">
            <div class="sw-top mono"><span>No.{{ String(i + 1).padStart(2, '0') }}<template v-if="s.form"> · {{ s.form.cn }}</template></span><span>MY SOFTWARE</span></div>
            <div class="sw-stage" v-html="s.art"></div>
            <div class="sw-glaze" v-if="s.glaze">{{ s.glaze.en }} · {{ s.glaze.cn }}</div>
            <h3>{{ s.title }}</h3>
            <span class="sw-go">打开 <span class="material-symbols-outlined">north_east</span></span>
        </a>`
    }).mount('#software-grid');

    /* ── 技术支持岛 ─────────────────────────────────────────── */
    createApp({
        setup() { return { TECH_SUPPORTS, safeUrl }; },
        template: `
        <a v-for="t in TECH_SUPPORTS" :key="t.title + t.href" class="tech-chip" :href="safeUrl(t.href)">
            <span class="material-symbols-outlined">{{ t.icon }}</span>
            <div>
                <div class="tc-title">{{ t.title }}</div>
                <div class="tc-sub">{{ t.subtitle }}</div>
            </div>
        </a>`
    }).mount('#tech-grid');

    /* ── 友情链接岛（空时隐藏整个区块）──────────────────────── */
    createApp({
        setup() { return { FRIENDS, safeUrl }; },
        template: `
        <a v-for="f in FRIENDS" :key="f.name" class="friend-card"
           :href="safeUrl(f.href)" target="_blank" rel="noopener">
            <img v-if="f.avatar" :src="safeUrl(f.avatar)" alt="" referrerpolicy="no-referrer"/>
            <div v-else class="fk-avatar">{{ (f.name || '?').charAt(0).toUpperCase() }}</div>
            <div class="min-w-0">
                <div class="fk-name">{{ f.name }}</div>
                <div v-if="f.desc" class="fk-desc">{{ f.desc }}</div>
            </div>
            <span class="fk-go">↗</span>
        </a>`
    }).mount('#friends-grid');
    if (!FRIENDS.length) {
        const section = document.getElementById('friends');
        if (section) section.style.display = 'none';
    }

    /* ── 导航页（书签台）：分类 + 实时搜索 ──────────────────── */
    const NAV_DATA = [
        {
            label: 'DEV TOOLS',
            layout: 'tool-grid',
            items: [
                { icon: 'cloud', name: 'Vercel', desc: 'Frontend cloud and deployment platform.', href: '#' },
                { icon: 'security', name: 'Cloudflare', desc: 'DNS management and serverless workers.', href: '#' },
                { icon: 'dns', name: 'Aliyun', desc: 'Cloud infrastructure and storage services.', href: '#' },
                { icon: 'menu_book', name: 'MDN', desc: 'The ultimate source for web documentation.', href: '#' },
            ]
        },
        {
            label: 'DESIGN & INSPIRATION',
            layout: 'design-grid',
            items: [
                { icon: 'draw', name: 'Figma', desc: 'Collaborative design tool for the modern web.', href: '#' },
                { icon: 'collections', name: 'Pinterest', desc: 'Visual discovery and moodboarding.', href: '#' },
                { icon: 'brush', name: 'Dribbble', desc: 'Showcasing the world\'s top design talent.', href: '#' },
            ]
        },
        {
            label: 'LEARNING & NEWS',
            layout: 'list-grid',
            items: [
                { icon: 'feed', name: 'Juejin', desc: 'Tech community for developers to share and grow.', href: '#' },
                { icon: 'forum', name: 'V2EX', desc: 'A community for geeks and creative people.', href: '#' },
                { icon: 'newspaper', name: 'InfoQ', desc: 'Facilitating the spread of knowledge in soft dev.', href: '#' },
                { icon: 'school', name: 'Coursera', desc: 'Online courses from world-class universities.', href: '#' },
            ]
        },
        {
            label: 'ENTERTAINMENT',
            layout: 'icon-grid',
            items: [
                { icon: 'smart_display', name: 'YouTube', href: '#' },
                { icon: 'audiotrack', name: 'Spotify', href: '#' },
                { icon: 'stadium', name: 'Steam', href: '#' },
                { icon: 'headset', name: 'Podcasts', href: '#' },
                { icon: 'public', name: 'Reddit', href: '#' },
                { icon: 'sports_esports', name: 'Discord', href: '#' },
            ]
        }
    ];

    createApp({
        setup() {
            const categories = computed(() => {
                const q = store.query.trim().toLowerCase();
                return NAV_DATA
                    .map(cat => ({
                        ...cat,
                        items: cat.items.filter(it =>
                            !q || `${it.name} ${it.desc || ''}`.toLowerCase().includes(q))
                    }))
                    .filter(cat => cat.items.length > 0);
            });
            return { categories, store };
        },
        template: `
        <div v-if="!categories.length" class="nav-empty">
            <span class="material-symbols-outlined">search_off</span>
            <p>没有找到与「{{ store.query }}」相关的书签</p>
        </div>
        <section v-for="cat in categories" :key="cat.label" class="nav-section">
            <div class="ns-head"><span>{{ cat.label }}</span></div>

            <div v-if="cat.layout === 'tool-grid'" class="tool-grid">
                <a v-for="it in cat.items" :key="it.name" class="card tool-card" :href="it.href">
                    <div class="tc-top">
                        <span class="material-symbols-outlined">{{ it.icon }}</span>
                        <span class="material-symbols-outlined tc-go">north_east</span>
                    </div>
                    <h4>{{ it.name }}</h4>
                    <p>{{ it.desc }}</p>
                </a>
            </div>

            <div v-else-if="cat.layout === 'design-grid'" class="design-grid">
                <a class="card design-main" :href="cat.items[0].href">
                    <div class="dm-cover"><span class="material-symbols-outlined">{{ cat.items[0].icon }}</span></div>
                    <div class="dm-body">
                        <h4>{{ cat.items[0].name }}</h4>
                        <p>{{ cat.items[0].desc }}</p>
                    </div>
                </a>
                <a v-for="it in cat.items.slice(1)" :key="it.name" class="card design-mini" :href="it.href">
                    <div class="dm-chip"><span class="material-symbols-outlined">{{ it.icon }}</span></div>
                    <div>
                        <h4>{{ it.name }}</h4>
                        <p>{{ it.desc }}</p>
                    </div>
                </a>
            </div>

            <div v-else-if="cat.layout === 'list-grid'" class="list-grid">
                <a v-for="it in cat.items" :key="it.name" class="card list-card" :href="it.href">
                    <div class="lc-chip"><span class="material-symbols-outlined">{{ it.icon }}</span></div>
                    <div>
                        <h4>{{ it.name }}</h4>
                        <p>{{ it.desc }}</p>
                    </div>
                </a>
            </div>

            <div v-else class="icon-grid">
                <a v-for="it in cat.items" :key="it.name" class="icon-card" :href="it.href">
                    <span class="material-symbols-outlined">{{ it.icon }}</span>
                    <span class="ic-name">{{ it.name }}</span>
                </a>
            </div>
        </section>`
    }).mount('#nav-categories');

    /* ── 导航页搜索框（防抖写入 store）──────────────────────── */
    const searchInput = document.getElementById('nav-search');
    if (searchInput) {
        let timer;
        searchInput.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => { store.query = searchInput.value; }, 120);
        });
    }

    /* ── 启动：按 hash 初始化页面 ───────────────────────────── */
    const boot = () => { window.switchPage(store.page); };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
