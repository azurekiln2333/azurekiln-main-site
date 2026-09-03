toolsUnlockMusicPageLoaded = false;
function loadScript(src) {
    return new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = src;
        script.onload = () => resolve(script);
        script.onerror = () => reject(new Error(`Error loading ${src}`));
        document.head.appendChild(script);
    });
}

function loadStylesheet(href) {
    return new Promise((resolve, reject) => {
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = href;
        link.onload = () => resolve(link);
        link.onerror = () => reject(new Error(`Error loading ${href}`));
        document.head.appendChild(link);
    });
}

function loadSurface(id) {
    if (id == 'tools-unlock-music-page' && toolsUnlockMusicPageLoaded == false) {
        console.log("load tools-unlock-music-page")
        loadScript('./tools/unlock-music/loader.js')
            .then(() => loadScript('tools/unlock-music/js/chunk-vendors.5db7ca01.js'))
            .then(() => loadScript('tools/unlock-music/js/app.c22deb58.js'))
            .catch(error => console.error(error));

        loadStylesheet('tools/unlock-music/css/chunk-vendors.094863c6.css')
            .then(() => loadStylesheet('tools/unlock-music/css/app.3f25f0c2.css'))
            .catch(error => console.error(error));
        toolsUnlockMusicPageLoaded = true;
    }
}
const topAppBar = document.querySelector(".appbar");
const navigationDrawer = document.querySelector(".drawer");
const menuButton = topAppBar.querySelector(".menu-button");
// 确保页面加载完成后自动打开侧边栏
window.onload = function () {
    if (window.innerWidth > 768) {
        navigationDrawer.open = true;
    }
};

menuButton.addEventListener("click", () => navigationDrawer.open = !navigationDrawer.open);

// 页面路由管理
class Router {
    constructor() {
        this.baseUrl = ''; // 添加基础路径
        this.routes = new Map();
        this.init();
    }

    addRoute(path, pageId) {
        this.routes.set(path, pageId);
    }

    init() {
        this.addRoute('/main', 'main-page');
        this.addRoute('/flyme', 'flyme-page');
        this.addRoute('/miui', 'miui-page');
        this.addRoute('/settings', 'settings-page');
        this.addRoute('/music-unlock', 'tools-unlock-music-page');
        this.addRoute('/shortlink', 'shortlink-page');
        // 处理浏览器前进后退
        window.addEventListener('popstate', (event) => {
            const path = window.location.pathname;
            this.navigate(path, false);
        });

        // 初始化时导航到当前URL
        const currentPath = window.location.pathname.replace(this.baseUrl, '');
        console.error('currentPath:', currentPath);
        this.navigate(currentPath, false);
    }


    navigate(path, addToHistory = true) {
        // 默认路由
        if (path === '/') {
            path = '/main';
        }
        console.log('Current Path:', path);

        const pageId = this.routes.get(path);
        console.log(pageId)
        if (pageId) {
            this.showPage(pageId);
            if (addToHistory) {
                history.pushState({}, '', path);
            }
        } else {
            // 404处理
            console.error('Page not found:', path);
            this.redirect(path)
            // this.navigate('/', addToHistory);
        }
    }

    showPage(pageId) {
        // 隐藏所有页面
        document.querySelectorAll('.page').forEach(page => {
            page.classList.remove('active');
        });

        // 显示目标页面
        const targetPage = document.getElementById(pageId);
        if (targetPage) {
            targetPage.classList.add('active');
            // 更新页面标题
            document.title = targetPage.dataset.title || 'MySite';
        }

        loadSurface(pageId);
    }

    redirect(path) {
        // 移除路径开头的斜杠
        path = path.replace(/^\/+/, '');
        if (path.includes('/')) {
            toggleDisplay(document.getElementById('redirect-card'));
            document.getElementById('redirect-url').textContent = 'Page not found:' . path;
            var targetUrl = "/error/404.php?link=" + encodeURIComponent(path);
            window.location.href = targetUrl;
        } else {
            // 构建目标URL
            var targetUrl = "/sl/link.php?id=" + encodeURIComponent(path);
            toggleDisplay(document.getElementById('redirect-card'));
            document.getElementById('redirect-url').textContent = targetUrl;
            // 执行重定向
            window.location.href = targetUrl;
        }
    }

}

// 初始化路由
const router = new Router();
// 页面切换功能
document.querySelectorAll('[data-page]').forEach(item => {
    item.addEventListener('click', () => {
        // 绑定导航事件
        const path = item.dataset.path;
        router.navigate(path);

        // 首先移除所有已有的 active 状态
        document.querySelectorAll('.drawer-item').forEach(listItem => {
            listItem.setAttribute('active', 'false');
        });

        // 设置当前点击的 list item 为 active
        item.setAttribute('active', 'true');

        // 在移动设备上自动关闭侧边栏
        if (window.innerWidth <= 768) {
            navigationDrawer.open = false;
        }
    });
});

// 页面切换功能
document.querySelectorAll('[data-path]').forEach(item => {
    item.addEventListener('click', () => {
        // 绑定导航事件
        const path = item.dataset.path;
        router.navigate(path);

        // 在移动设备上自动关闭侧边栏
        if (window.innerWidth <= 768) {
            navigationDrawer.open = false;
        }
    });
});