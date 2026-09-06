/* ============================================================
   theme.js — 深浅色主题切换
   初始 class 由各页面 <head> 内联脚本设置（避免闪白），
   本文件只负责按钮交互与图标状态。
   ============================================================ */
(function () {
    'use strict';

    function syncIcon() {
        const icon = document.getElementById('theme-toggle-icon');
        if (icon) {
            icon.textContent = document.documentElement.classList.contains('dark')
                ? 'light_mode' : 'dark_mode';
        }
    }

    function toggle() {
        const root = document.documentElement;
        const dark = !root.classList.contains('dark');
        root.classList.toggle('dark', dark);
        root.classList.toggle('light', !dark);
        try {
            localStorage.setItem('ak-theme', dark ? 'dark' : 'light');
        } catch (error) { /* 隐私模式等场景忽略 */ }
        syncIcon();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            syncIcon();
            const btn = document.getElementById('theme-toggle');
            if (btn) btn.addEventListener('click', toggle);
        });
    } else {
        syncIcon();
        const btn = document.getElementById('theme-toggle');
        if (btn) btn.addEventListener('click', toggle);
    }
})();
