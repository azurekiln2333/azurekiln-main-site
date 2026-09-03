/* ============================================================
   auth.js — 右上角账户组件
   通过 AzureKiln OAuth2 服务（window.__AK_SSO__ 配置）检测登录态：
   - 未登录：点击图标跳转 OAuth2 授权登录，登录后自动跳回主站
   - 已登录：显示用户名，默认点击进入个人中心，悬停展示菜单
     （进入个人中心 / 退出登录）
   ============================================================ */
(function () {
    'use strict';

    function el(id) {
        return document.getElementById(id);
    }

    function trimBase(base) {
        return String(base || '').replace(/\/+$/, '');
    }

    function randomState() {
        const bytes = new Uint8Array(12);
        crypto.getRandomValues(bytes);
        return Array.from(bytes, b => b.toString(16).padStart(2, '0')).join('');
    }

    function displayNameOf(user) {
        return user.name || user.username || user.email || '已登录';
    }

    function fillAvatar(container, user, imgClass) {
        if (!container) return;
        container.innerHTML = '';
        if (user.avatar) {
            const img = document.createElement('img');
            img.src = user.avatar;
            img.alt = '';
            img.referrerPolicy = 'no-referrer';
            img.className = imgClass;
            container.appendChild(img);
        } else {
            container.textContent = displayNameOf(user).trim().charAt(0).toUpperCase();
        }
    }

    /** 未登录：点击图标 → OAuth2 授权登录（登录后由 SSO 跳回 redirectUri） */
    function applyGuestState(cfg) {
        const sso = trimBase(cfg.base);
        const params = new URLSearchParams({
            response_type: 'code',
            client_id: cfg.clientId || '',
            redirect_uri: cfg.redirectUri || '',
            scope: cfg.scope || 'openid profile email',
            state: randomState()
        });
        const btn = el('auth-btn');
        if (btn) btn.href = sso + '/oauth2/authorize?' + params.toString();
    }

    /** 已登录：图标默认点击进个人中心，悬停展示菜单，显示用户名与头像 */
    function applyLoginState(user, cfg) {
        const sso = trimBase(cfg.base);
        const profileUrl = sso + '/profile';
        const logoutUrl = sso + '/oauth2/logout?redirect=' +
            encodeURIComponent(cfg.logoutReturn || cfg.redirectUri || location.origin + '/');

        const btn = el('auth-btn');
        if (btn) btn.href = profileUrl;

        const nameEl = el('auth-user-name');
        if (nameEl) {
            nameEl.textContent = displayNameOf(user);
            nameEl.classList.remove('hidden');
        }

        const btnIcon = el('auth-btn-icon');
        if (btnIcon && user.avatar) {
            btnIcon.removeAttribute('data-icon');
            btnIcon.innerHTML = '';
            const img = document.createElement('img');
            img.src = user.avatar;
            img.alt = '';
            img.referrerPolicy = 'no-referrer';
            img.className = 'w-7 h-7 rounded-full object-cover';
            btnIcon.appendChild(img);
        }

        fillAvatar(el('auth-avatar'), user, 'w-10 h-10 object-cover');

        const menuName = el('auth-menu-name');
        if (menuName) menuName.textContent = displayNameOf(user);
        const menuEmail = el('auth-menu-email');
        if (menuEmail) menuEmail.textContent = user.email || '';

        const profileLink = el('auth-profile-link');
        if (profileLink) profileLink.href = profileUrl;

        const logoutLink = el('auth-logout-link');
        if (logoutLink) {
            logoutLink.href = logoutUrl;
            logoutLink.classList.remove('hidden');
            logoutLink.classList.add('flex');
        }

        // 悬停展开菜单
        const widget = el('auth-widget');
        const menu = el('auth-menu');
        if (widget && menu) {
            widget.addEventListener('mouseenter', () => menu.classList.remove('hidden'));
            widget.addEventListener('mouseleave', () => menu.classList.add('hidden'));
        }
    }

    async function initAuthWidget() {
        const cfg = window.__AK_SSO__;
        if (!cfg || !cfg.base || !el('auth-btn')) return;

        // 检测完成前的默认行为：跳转 OAuth2 登录
        applyGuestState(cfg);

        try {
            const controller = new AbortController();
            const timer = setTimeout(() => controller.abort(), 5000);
            const resp = await fetch(trimBase(cfg.base) + '/api/me', {
                credentials: 'include',
                signal: controller.signal
            });
            clearTimeout(timer);
            if (!resp.ok) return; // 401 等 → 保持未登录态
            const data = await resp.json();
            if (data && data.user && !data.user.banned) {
                applyLoginState(data.user, cfg);
            }
        } catch (error) {
            /* SSO 不可达或超时：保持未登录态，不影响页面其余功能 */
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAuthWidget);
    } else {
        initAuthWidget();
    }
})();
