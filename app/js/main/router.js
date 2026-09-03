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
        // 处理浏览器前进后退
        window.addEventListener('popstate', (event) => {
            const path = window.location.pathname;
            this.navigate(path, false);
        });

        // 初始化时导航到当前URL
        const currentPath = window.location.pathname.replace(this.baseUrl, '');
        this.navigate(currentPath, false);
    }


    navigate(path, addToHistory = true) {
        console.log('Current Path:', path);
        if (path == '/') {
            return;
        }
        this.redirect(path)
    }

    redirect(path) {
        // 移除路径开头的斜杠
        path = path.replace(/^\/+/, '');
        if (path.includes('/')) {
            toggleDisplay(document.getElementById('notification-bar'));
            document.getElementById('redirect-url').textContent = 'Page not found:'.path;
            var targetUrl = "/error/404.php?link=" + encodeURIComponent(path);
            window.location.href = targetUrl;
        } else {
            // 构建目标URL
            var targetUrl = "/link.php?id=" + encodeURIComponent(path);
            toggleDisplay(document.getElementById('notification-bar'));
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