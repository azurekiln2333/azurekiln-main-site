<?php
/**
 * 页面模板小工具（main.php / about.php / contact.php / privacy.php 共用）
 */

/* 建站日期（用于页脚“已稳定运行 N 天”），按实际情况修改 */
if (!defined('AK_SITE_START_DATE')) {
    define('AK_SITE_START_DATE', '2024-01-01');
}

/** 建站至今的天数 */
if (!function_exists('ak_running_days')) {
    function ak_running_days()
    {
        $start = strtotime(AK_SITE_START_DATE);
        return $start ? max(0, (int)floor((time() - $start) / 86400)) : 0;
    }
}

/**
 * 本地静态资源 URL：自动附加文件修改时间作为版本号（?v=...）
 * 文件更新后 URL 随之变化，浏览器与 CDN 会重新拉取，避免 JS 缓存旧版本。
 */
if (!function_exists('ak_asset')) {
    function ak_asset($path)
    {
        $file = __DIR__ . '/' . ltrim($path, '/');
        if (is_file($file)) {
            return $path . '?v=' . filemtime($file);
        }
        return $path;
    }
}
