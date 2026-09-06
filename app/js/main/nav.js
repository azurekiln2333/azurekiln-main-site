// ============================================================
//  home/nav.js — AzureKilnSite 个人导航页渲染
//  数据与渲染函数，供 main.php 的「导航」tab 使用
// ============================================================

/* ── 数据层 ─────────────────────────────────────────────────── */

const NAV_DATA = [
    {
        label: "DEV TOOLS",
        layout: "tool-grid",
        items: [
            { icon: "cloud",     name: "Vercel",     desc: "Frontend cloud and deployment platform.", href: "#" },
            { icon: "security",  name: "Cloudflare", desc: "DNS management and serverless workers.",  href: "#" },
            { icon: "dns",       name: "Aliyun",     desc: "Cloud infrastructure and storage services.", href: "#" },
            { icon: "menu_book", name: "MDN",        desc: "The ultimate source for web documentation.", href: "#" },
        ]
    },
    {
        label: "DESIGN & INSPIRATION",
        layout: "design-grid",
        items: [
            { icon: "draw",        name: "Figma",     desc: "Collaborative design tool for the modern web.", gradient: "from-[#A259FF] to-[#1ABCFE]", href: "#" },
            { icon: "collections", name: "Pinterest", desc: "Visual discovery and moodboarding.",            iconBg: "bg-red-50 group-hover:bg-red-100", iconColor: "text-red-600", href: "#" },
            { icon: "brush",       name: "Dribbble",  desc: "Showcasing the world's top design talent.",    iconBg: "bg-pink-50 group-hover:bg-pink-100", iconColor: "text-pink-500", href: "#" },
        ]
    },
    {
        label: "LEARNING & NEWS",
        layout: "list-grid",
        items: [
            { icon: "feed",      name: "Juejin",   desc: "Tech community for developers to share and grow.", iconBg: "bg-primary/10",            iconColor: "text-primary",            href: "#" },
            { icon: "forum",     name: "V2EX",     desc: "A community for geeks and creative people.",       iconBg: "bg-secondary/10",          iconColor: "text-secondary",          href: "#" },
            { icon: "newspaper", name: "InfoQ",    desc: "Facilitating the spread of knowledge in soft dev.",iconBg: "bg-tertiary/10",           iconColor: "text-tertiary",           href: "#" },
            { icon: "school",    name: "Coursera", desc: "Online courses from world-class universities.",    iconBg: "bg-on-surface-variant/10", iconColor: "text-on-surface-variant", href: "#" },
        ]
    },
    {
        label: "ENTERTAINMENT",
        layout: "icon-grid",
        items: [
            { icon: "smart_display",  name: "YouTube",  iconColor: "text-red-600",    href: "#" },
            { icon: "audiotrack",     name: "Spotify",  iconColor: "text-green-600",  href: "#" },
            { icon: "stadium",        name: "Steam",    iconColor: "text-blue-400",   href: "#" },
            { icon: "headset",        name: "Podcasts", iconColor: "text-on-surface", href: "#" },
            { icon: "retweet",        name: "Reddit",   iconColor: "text-orange-500", href: "#" },
            { icon: "sports_esports", name: "Discord",  iconColor: "text-primary",    href: "#" },
        ]
    }
];

/* ── 模板辅助 ───────────────────────────────────────────────── */

function navSectionHeader(label) {
    return `<div class="flex items-center mb-8">
        <span class="font-label text-xs uppercase tracking-[0.2em] font-bold text-secondary">${label}</span>
        <div class="h-[1px] flex-grow ml-6 bg-outline-variant/15"></div>
    </div>`;
}

/* ── 各布局渲染器 ────────────────────────────────────────────── */

const NAV_RENDERERS = {
    "tool-grid": (items) => {
        const cards = items.map(it => `
            <a class="bg-surface-container-low p-6 rounded-xl hover:bg-surface-container-highest transition-all group" href="${it.href}">
                <div class="flex items-start justify-between mb-4">
                    <span class="material-symbols-outlined text-primary group-hover:scale-110 transition-transform">${it.icon}</span>
                    <span class="material-symbols-outlined text-secondary opacity-0 group-hover:opacity-100 transition-opacity text-sm">north_east</span>
                </div>
                <h4 class="font-bold mb-1">${it.name}</h4>
                <p class="text-xs text-secondary leading-relaxed">${it.desc}</p>
            </a>`).join("");
        return `<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">${cards}</div>`;
    },

    "design-grid": (items) => {
        const [first, ...rest] = items;
        const mainCard = `
            <a class="bg-surface-container-low rounded-xl overflow-hidden group hover:shadow-xl transition-shadow" href="${first.href}">
                <div class="h-32 bg-gradient-to-br ${first.gradient} relative flex items-center justify-center">
                    <div class="absolute inset-0 bg-black/10"></div>
                    <span class="material-symbols-outlined text-5xl text-white relative z-10">${first.icon}</span>
                </div>
                <div class="p-6">
                    <h4 class="font-bold text-lg mb-1">${first.name}</h4>
                    <p class="text-sm text-secondary">${first.desc}</p>
                </div>
            </a>`;
        const otherCards = rest.map(it => `
            <a class="bg-surface-container-low rounded-xl p-6 flex flex-col justify-between group hover:bg-surface-container-highest transition-all" href="${it.href}">
                <div class="w-12 h-12 ${it.iconBg} rounded-lg flex items-center justify-center mb-4 transition-colors">
                    <span class="material-symbols-outlined ${it.iconColor}">${it.icon}</span>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-1">${it.name}</h4>
                    <p class="text-sm text-secondary">${it.desc}</p>
                </div>
            </a>`).join("");
        return `<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">${mainCard}${otherCards}</div>`;
    },

    "list-grid": (items) => {
        const cards = items.map(it => `
            <a class="flex items-center bg-surface-container-low rounded-xl p-5 hover:bg-surface-container-highest transition-all" href="${it.href}">
                <div class="w-14 h-14 ${it.iconBg} ${it.iconColor} flex-shrink-0 flex items-center justify-center rounded-xl mr-5">
                    <span class="material-symbols-outlined text-2xl">${it.icon}</span>
                </div>
                <div>
                    <h4 class="font-bold text-lg">${it.name}</h4>
                    <p class="text-sm text-secondary">${it.desc}</p>
                </div>
            </a>`).join("");
        return `<div class="grid grid-cols-1 md:grid-cols-2 gap-6">${cards}</div>`;
    },

    "icon-grid": (items) => {
        const cards = items.map(it => `
            <a class="bg-surface-container-lowest border border-outline-variant/10 p-4 rounded-xl text-center group hover:border-primary/30 hover:bg-surface-container-low transition-all" href="${it.href}">
                <span class="material-symbols-outlined ${it.iconColor} block mb-2 text-3xl">${it.icon}</span>
                <span class="font-bold text-sm">${it.name}</span>
            </a>`).join("");
        return `<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">${cards}</div>`;
    }
};

/* ── 主渲染入口 ─────────────────────────────────────────────── */

function renderNavPage(query) {
    const container = document.getElementById("nav-categories");
    if (!container) return;
    const q = (query || "").trim().toLowerCase();

    const categories = NAV_DATA
        .map(cat => ({
            ...cat,
            items: cat.items.filter(it =>
                !q || `${it.name} ${it.desc || ""}`.toLowerCase().includes(q))
        }))
        .filter(cat => cat.items.length > 0);

    if (!categories.length) {
        container.innerHTML = `
            <div class="text-center py-20">
                <span class="material-symbols-outlined text-5xl text-secondary block mb-4">search_off</span>
                <p class="text-secondary">没有找到与「${query}」相关的书签</p>
            </div>`;
        return;
    }

    container.innerHTML = categories.map(cat => `
        <section>
            ${navSectionHeader(cat.label)}
            ${NAV_RENDERERS[cat.layout](cat.items)}
        </section>`).join("");
}

/* ── 搜索框实时过滤 ─────────────────────────────────────────── */

function bindNavSearch() {
    const input = document.getElementById("nav-search");
    if (!input || input.dataset.navSearchBound) return;
    input.dataset.navSearchBound = "1";
    let timer;
    input.addEventListener("input", () => {
        clearTimeout(timer);
        timer = setTimeout(() => renderNavPage(input.value), 120);
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", bindNavSearch);
} else {
    bindNavSearch();
}
