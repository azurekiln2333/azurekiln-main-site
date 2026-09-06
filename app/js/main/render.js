  // ============================================================
//  home/render.js — AzureKilnSite 首页动态渲染
//  所有区块的数据在此维护，函数负责生成 HTML 并注入容器
// ============================================================

/* ── 1. 数据层 ─────────────────────────────────────────────── */
// 以下数组可被后台（azurekiln-admin）内容覆盖：window.__CONTENT__ 由 main.php 注入

const AKC = window.__CONTENT__ || {};

const SERVICES = AKC.services || [
    { icon: 'article',        title: '博客',      desc: '沉淀技术思考，记录开发点滴与生活见闻。',         href: '/blog' },
    { icon: 'forum',          title: '论坛',      desc: '技术交流，共话未来，连接每一位极客。',           href: '/forum' },
    { icon: 'cloud_download', title: '资源共享云', desc: '高效便捷的资源云存储，一键同步你的数字世界。',  href: '/cloud' },
];

const SOCIALS = AKC.socials || [
    { icon: 'video_library', label: 'B站',  href: '/my_bili' },
    { icon: 'share',         label: '微博',  href: '/my_wb' },
    { icon: 'auto_awesome',  label: '小红书', href: '/my_rb' },
    { icon: 'movie',         label: '抖音',  href: '/my_dy' },
];

const SOFTWARES = AKC.softwares || [
    { icon: 'home_app_fill',  title: '栖居记',      theme: 'primary',         href: '/qjj' },
    { icon: 'studio_builder', title: 'QFLIStudio+', theme: 'inverse-surface',  href: '/qfli' },
];

const TECH_SUPPORTS = AKC.tech_supports || [
    { icon: 'cloud',   title: '123云盘', subtitle: '123yunpan Computing', href: '/123pan_reg' },
    { icon: 'storage',   title: '新区云', subtitle: 'Xinqu Computing', href: '/xinquyun' },
    { icon: 'storage',   title: '阿里云', subtitle: 'Aliyun Computing', href: '/aliyun' },
    { icon: 'storage',     title: '腾讯云EdgeOne', subtitle: 'Tencent Cloud', href: '/edgeone' },
    { icon: 'storage',     title: 'Hi168', subtitle: 'Tencent Cloud', href: '/edgeone' },
];

// 友情链接（空数组时隐藏整个区块）
const FRIENDS = AKC.friends || [];

// 顶部导航：type=home/nav 为页内标签（id 固定 tab-home / tab-nav 供 switchPage 使用）
const HEADER_NAV = AKC.header_nav || [
    { label: '首页', type: 'home', href: '' },
    { label: '导航', type: 'nav', href: '' },
    { label: '博客', type: 'link', href: '/blog' },
    { label: '论坛', type: 'link', href: '/forum' },
    { label: '资源共享云', type: 'link', href: '/alist' },
];

/* ── 2. 渲染函数层 ──────────────────────────────────────────── */

/** 核心服务卡片 */
function renderServiceCards() {
    const container = document.getElementById('services-grid');
    if (!container) return;
    container.innerHTML = SERVICES.map(s => `
        <a class="group p-8 rounded-3xl bg-surface-container-low transition-all duration-300
                   hover:bg-surface-container-high border border-outline-variant/20
                   flex flex-col justify-between aspect-square md:aspect-auto"
           href="${s.href}">
            <div class="w-12 h-12 rounded-2xl bg-white dark:bg-slate-800 flex items-center
                        justify-center text-primary shadow-sm group-hover:scale-110 transition-transform mb-4">
                <span class="material-symbols-outlined text-3xl" data-icon="${s.icon}">${s.icon}</span>
            </div>
            <div>
                <h3 class="font-headline text-2xl font-bold mb-2">${s.title}</h3>
                <p class="text-secondary text-sm">${s.desc}</p>
            </div>
        </a>`).join('');
}

/** 社交媒体矩阵 */
function renderSocialCards() {
    const container = document.getElementById('social-grid');
    if (!container) return;
    container.innerHTML = SOCIALS.map(s => `
        <a class="flex flex-col items-center gap-4 p-8 rounded-3xl bg-surface-container-low
                   hover:bg-surface-container-high border border-outline-variant/20 transition-all group"
           href="${s.href}">
            <div class="w-12 h-12 rounded-2xl bg-white dark:bg-slate-800 flex items-center
                        justify-center text-secondary group-hover:text-primary transition-colors shadow-sm">
                <span class="material-symbols-outlined text-3xl" data-icon="${s.icon}">${s.icon}</span>
            </div>
            <span class="font-bold">${s.label}</span>
        </a>`).join('');
}

/** 我的应用软件 */
function renderSoftwareCards() {
    const container = document.getElementById('software-grid');
    if (!container) return;
    container.innerHTML = SOFTWARES.map(s => {
        const isPrimary = s.theme === 'primary';
        const bgClass   = isPrimary ? 'bg-primary text-on-primary shadow-primary/10' : 'bg-inverse-surface text-inverse-on-surface';
        return `
        <a class="group relative overflow-hidden p-10 rounded-[2.5rem] ${bgClass} shadow-lg transition-transform hover:-translate-y-1"
           href="${s.href}">
            <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:scale-125 transition-transform">
                <span class="material-symbols-outlined text-8xl" data-icon="${s.icon}">${s.icon}</span>
            </div>
            <div class="relative z-10">
                <span class="material-symbols-outlined text-4xl mb-6 block" data-icon="${s.icon}">${s.icon}</span>
                <p class="text-xs uppercase tracking-widest opacity-80 mb-2">My Software</p>
                <h3 class="font-headline text-4xl font-black">${s.title}</h3>
            </div>
        </a>`;
    }).join('');
}

/** 技术支持 */
function renderTechCards() {
    const container = document.getElementById('tech-grid');
    if (!container) return;
    container.innerHTML = TECH_SUPPORTS.map(t => `
        <a class="flex items-center gap-4 p-5 bg-white dark:bg-slate-900 rounded-2xl shadow-sm hover:shadow-md transition-all" href="${t.href}">
            <div class="w-10 h-10 flex items-center justify-center bg-primary/5 rounded-xl text-primary">
                <span class="material-symbols-outlined" data-icon="${t.icon}">${t.icon}</span>
            </div>
            <div>
                <p class="font-bold text-on-surface">${t.title}</p>
                <p class="text-[10px] text-secondary">${t.subtitle}</p>
            </div>
        </a>`).join('');
}

/* ── RSS 动态内容（数据由服务端 feed-data.php 注入 window.__FEEDS__）── */

function escapeHtml(str) {
    return String(str ?? '').replace(/[&<>"']/g, c => (
        { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
    ));
}

function formatFeedDate(ts) {
    if (!ts) return '';
    const d = new Date(ts * 1000);
    const pad = n => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
}

/** 渲染 RSS 文章列表；items 为空时显示占位卡片 */
function renderFeedList(containerId, items, cfg) {
    const container = document.getElementById(containerId);
    if (!container) return;

    if (!items || !items.length) {
        container.innerHTML = `
            <div class="p-8 text-center rounded-2xl border border-dashed border-outline-variant/30">
                <span class="material-symbols-outlined text-4xl text-secondary block mb-3" data-icon="${cfg.emptyIcon}">${cfg.emptyIcon}</span>
                <p class="text-secondary text-sm mb-5">${cfg.emptyText}</p>
                <a class="inline-block px-6 py-2.5 bg-primary text-on-primary rounded-full text-sm font-bold hover:opacity-90 transition-opacity"
                   href="${cfg.href}">${cfg.hrefLabel}</a>
            </div>`;
        return;
    }

    container.innerHTML = items.map(item => `
        <a class="group flex gap-4 items-start p-4 rounded-2xl hover:bg-surface-container-high transition-colors"
           href="${escapeHtml(item.link)}" target="_blank" rel="noopener">
            <div class="w-9 h-9 shrink-0 rounded-xl bg-primary/5 text-primary flex items-center justify-center mt-0.5">
                <span class="material-symbols-outlined text-lg" data-icon="${cfg.icon}">${cfg.icon}</span>
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex items-baseline justify-between gap-3">
                    <h4 class="font-bold text-on-surface group-hover:text-primary transition-colors truncate">${escapeHtml(item.title)}</h4>
                    <span class="text-xs text-secondary shrink-0">${formatFeedDate(item.time)}</span>
                </div>
                ${item.desc ? `<p class="text-xs text-secondary mt-1 line-clamp-2">${escapeHtml(item.desc)}</p>` : ''}
                ${item.extra ? `<span class="inline-block mt-1.5 px-2 py-0.5 bg-primary/5 text-primary text-[10px] font-bold rounded-full">${escapeHtml(item.extra)}</span>` : ''}
            </div>
        </a>`).join('');
}

function renderBlogFeed() {
    const feeds = window.__FEEDS__ || {};
    renderFeedList('blog-feed', feeds.blog, {
        icon: 'article',
        emptyIcon: 'rss_feed',
        emptyText: '暂时没有获取到最新文章，去博客看看吧。',
        href: '/blog',
        hrefLabel: '前往博客',
    });
}

function renderForumFeed() {
    const feeds = window.__FEEDS__ || {};
    renderFeedList('forum-feed', feeds.forum, {
        icon: 'chat_bubble',
        emptyIcon: 'forum',
        emptyText: '论坛动态正在准备中，先去论坛逛逛、发个帖子吧。',
        href: '/forum',
        hrefLabel: '前往论坛',
    });
}

/** 顶部导航（后台可编辑：页内标签 + 外链） */
function renderHeaderNav() {
    const container = document.getElementById('header-nav');
    if (!container) return;
    const linkCls = "text-slate-500 dark:text-slate-400 hover:text-[#005ab7] font-['Manrope'] tracking-tight font-bold transition-all duration-300";
    const tabCls = "tab-btn " + linkCls;
    container.innerHTML = HEADER_NAV.map(item => {
        const label = escapeHtml(item.label || '');
        if (item.type === 'home') {
            return `<button id="tab-home" class="${tabCls}" onclick="switchPage('home')">${label}</button>`;
        }
        if (item.type === 'nav') {
            return `<button id="tab-nav" class="${tabCls}" onclick="switchPage('nav')">${label}</button>`;
        }
        return `<a class="${linkCls} hover:opacity-80" href="${escapeHtml(item.href || '#')}">${label}</a>`;
    }).join('');
}

/* ── 3. 启动 ────────────────────────────────────────────────── */

/** Hero 问候语与一言（参考 imsyy/home；一言接口失败时回退本地语录） */
function renderHeroExtras() {
    const greeting = document.getElementById('hero-greeting');
    if (greeting) {
        const now = new Date();
        const hour = now.getHours();
        const well = hour < 6 ? '夜深了' : hour < 9 ? '早上好' : hour < 12 ? '上午好'
            : hour < 14 ? '中午好' : hour < 18 ? '下午好' : hour < 23 ? '晚上好' : '夜深了';
        const week = '日一二三四五六'.charAt(now.getDay());
        greeting.textContent = `${well}，今天是 ${now.getFullYear()} 年 ${now.getMonth() + 1} 月 ${now.getDate()} 日 星期${week}`;
    }

    const quote = document.getElementById('hero-quote');
    if (quote) {
        const fallback = [
            { t: '千里之行，始于足下。', f: '老子' },
            { t: '不积跬步，无以至千里。', f: '荀子' },
            { t: '纸上得来终觉浅，绝知此事要躬行。', f: '陆游' },
            { t: '学而不思则罔，思而不学则殆。', f: '孔子' },
            { t: '路漫漫其修远兮，吾将上下而求索。', f: '屈原' },
        ];
        const show = item => { quote.textContent = `「${item.t}」 —— ${item.f}`; };
        const controller = new AbortController();
        const timer = setTimeout(() => controller.abort(), 4000);
        fetch('https://v1.hitokoto.cn/?c=i&c=k&c=d', { signal: controller.signal })
            .then(resp => resp.ok ? resp.json() : Promise.reject(new Error('hitokoto ' + resp.status)))
            .then(data => { clearTimeout(timer); show({ t: data.hitokoto, f: data.from || '佚名' }); })
            .catch(() => { clearTimeout(timer); show(fallback[Math.floor(Math.random() * fallback.length)]); });
    }
}

/** 友情链接（后台可编辑；无数据时隐藏区块） */
function renderFriendCards() {
    const section = document.getElementById('friends');
    const container = document.getElementById('friends-grid');
    if (!section || !container) return;
    if (!FRIENDS.length) {
        section.style.display = 'none';
        return;
    }
    container.innerHTML = FRIENDS.map(f => `
        <a class="group flex items-center gap-4 p-5 rounded-2xl bg-surface-container-low border border-outline-variant/20 hover:bg-surface-container-high transition-all"
           href="${escapeHtml(f.href)}" target="_blank" rel="noopener">
            ${f.avatar
                ? `<img src="${escapeHtml(f.avatar)}" class="w-11 h-11 rounded-full object-cover shrink-0" referrerpolicy="no-referrer" alt="" />`
                : `<div class="w-11 h-11 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center shrink-0">${escapeHtml((f.name || '?').charAt(0).toUpperCase())}</div>`}
            <div class="min-w-0">
                <p class="font-bold text-on-surface group-hover:text-primary transition-colors truncate">${escapeHtml(f.name)}</p>
                ${f.desc ? `<p class="text-xs text-secondary truncate mt-0.5">${escapeHtml(f.desc)}</p>` : ''}
            </div>
        </a>`).join('');
}

function bootHomeRender() {
    renderHeroExtras();
    renderHeaderNav();
    renderServiceCards();
    renderSocialCards();
    renderSoftwareCards();
    renderTechCards();
    renderBlogFeed();
    renderForumFeed();
    renderFriendCards();
}

// DOMContentLoaded 已触发过时（如脚本被缓存延迟执行）直接渲染
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootHomeRender);
} else {
    bootHomeRender();
}
