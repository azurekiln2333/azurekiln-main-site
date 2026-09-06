<?php
/**
 * 首页可编辑内容：从 azurekiln-admin 服务拉取（5 分钟缓存）。
 * 服务不可达或超时一律回退内置默认值，保证页面永不报错。
 * 默认值需与 azurekiln-admin/config/default-content.js 保持一致。
 */

if (!defined('CONTENT_API_BASE')) {
    define('CONTENT_API_BASE', 'http://127.0.0.1:3147');
}
if (!defined('CONTENT_CACHE_TTL')) {
    define('CONTENT_CACHE_TTL', 300);
}

/** 内置默认内容（与后台 default-content.js 同步维护） */
function azure_default_content()
{
    return array(
        'header_nav' => array(
            array('label' => '首页', 'type' => 'home', 'href' => ''),
            array('label' => '导航', 'type' => 'nav', 'href' => ''),
            array('label' => '博客', 'type' => 'link', 'href' => '/blog'),
            array('label' => '论坛', 'type' => 'link', 'href' => '/forum'),
            array('label' => '资源共享云', 'type' => 'link', 'href' => '/alist'),
        ),
        'services' => array(
            array('icon' => 'article', 'title' => '博客', 'desc' => '沉淀技术思考，记录开发点滴与生活见闻。', 'href' => '/blog'),
            array('icon' => 'forum', 'title' => '论坛', 'desc' => '技术交流，共话未来，连接每一位极客。', 'href' => '/forum'),
            array('icon' => 'cloud_download', 'title' => '资源共享云', 'desc' => '高效便捷的资源云存储，一键同步你的数字世界。', 'href' => '/cloud'),
        ),
        'socials' => array(
            array('icon' => 'video_library', 'label' => 'B站', 'href' => '/my_bili'),
            array('icon' => 'share', 'label' => '微博', 'href' => '/my_wb'),
            array('icon' => 'auto_awesome', 'label' => '小红书', 'href' => '/my_rb'),
            array('icon' => 'movie', 'label' => '抖音', 'href' => '/my_dy'),
        ),
        'softwares' => array(
            array('icon' => 'home_app_fill', 'title' => '栖居记', 'theme' => 'primary', 'href' => '/qjj'),
            array('icon' => 'studio_builder', 'title' => 'QFLIStudio+', 'theme' => 'inverse-surface', 'href' => '/qfli'),
        ),
        'tech_supports' => array(
            array('icon' => 'cloud', 'title' => '123云盘', 'subtitle' => '123yunpan Computing', 'href' => '/123pan_reg'),
            array('icon' => 'storage', 'title' => '新区云', 'subtitle' => 'Xinqu Computing', 'href' => '/xinquyun'),
            array('icon' => 'storage', 'title' => '阿里云', 'subtitle' => 'Aliyun Computing', 'href' => '/aliyun'),
            array('icon' => 'storage', 'title' => '腾讯云EdgeOne', 'subtitle' => 'Tencent Cloud', 'href' => '/edgeone'),
            array('icon' => 'storage', 'title' => 'Hi168', 'subtitle' => 'Tencent Cloud', 'href' => '/edgeone'),
        ),
        'site_notice' => array(
            array('text' => '欢迎来到 AzureKilnSite！首页已支持后台可视化编辑，博客与论坛持续更新中。', 'href' => ''),
        ),
        'friends' => array(
            array('name' => 'AzureKilnBlog', 'desc' => '站长的技术博客', 'href' => 'https://blog.azurekiln.cn', 'avatar' => ''),
            array('name' => 'AzureKiln Forum', 'desc' => '官方社区论坛', 'href' => 'https://bbs.azurekiln.cn', 'avatar' => ''),
        ),
        'about_paragraphs' => array(
            '欢迎来到 AzureKilnSite，这里是站长"天青窑"的个人数字门户。本站以"数字雅典娜（Digital Atheneum）"为建站理念——希望在这片互联网的一隅，建造一座属于个人、也向所有人开放的数字图书馆与思想工坊。它不是一块冷冰冰的路牌，而是我多年学习、折腾与创作的沉淀之所：每一篇文章、每一次讨论、每一份资源，都是这座"窑火"中烧制出的器物。',
            '整座站点由几个主要板块构成。博客（blog.azurekiln.cn）沉淀技术教程、安全排查手册、课程学习笔记与生活随笔，内容涵盖 Linux 运维、网络安全、程序开发以及各类日常折腾的记录；论坛（bbs.azurekiln.cn）是开放的交流社区，你可以在这里注册账号、发起话题、分享经验，与技术同好一起讨论成长；资源共享云提供便捷的在线存储与文件分享服务，帮助你在多设备之间同步与分发资源；此外还有我自主研发的软件作品——「栖居记」与「QFLIStudio+」，它们都从这里出发与你见面，未来也会在这里持续更新。',
            '在技术层面，本站采用多子域协作的架构，首页作为门户枢纽，通过 RSS 动态聚合博客与论坛的最新内容，让每一次到访都能看到站点正在发生的变化。我始终相信，个人网站的价值不在于流量的多少，而在于内容的真诚与持续的耕耘：文章力求原创与实践所得，资源经过筛选，服务力求长期稳定运行，遇到问题也欢迎随时反馈，我会尽快修复。',
            '如果你在浏览中发现了感兴趣的内容，欢迎收藏本站、订阅 RSS，或加入论坛与我交流。愿这座"数字之窑"常烧常新，也欢迎你常来坐坐。',
        ),
    );
}

/** 拉取内容（带本地缓存），任何失败都回退默认值 */
function azure_load_content()
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $cache = azure_default_content();
    $cache_file = sys_get_temp_dir() . '/aks_content_' . md5(CONTENT_API_BASE) . '.json';

    if (is_file($cache_file) && (time() - filemtime($cache_file)) < CONTENT_CACHE_TTL) {
        $cached = file_get_contents($cache_file);
        if ($cached !== false) {
            $data = json_decode($cached, true);
            if (is_array($data)) {
                foreach ($data as $key => $value) {
                    if (array_key_exists($key, $cache)) {
                        $cache[$key] = $value;
                    }
                }
            }
        }
        return $cache;
    }

    // 拉取远程内容（限时，失败静默回退）
    $body = '';
    if (function_exists('curl_init')) {
        $ch = curl_init(CONTENT_API_BASE . '/api/content');
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT => 4,
            CURLOPT_USERAGENT => 'AzureKilnSite/1.0',
        ));
        $body = curl_exec($ch);
        curl_close($ch);
    }
    if ($body === '' && function_exists('file_get_contents')) {
        $ctx = stream_context_create(array('http' => array('timeout' => 4)));
        $body = @file_get_contents(CONTENT_API_BASE . '/api/content', false, $ctx);
    }

    $data = is_string($body) ? json_decode($body, true) : null;
    if (is_array($data) && isset($data['sections']) && is_array($data['sections'])) {
        $fresh = array();
        foreach ($data['sections'] as $key => $value) {
            if (array_key_exists($key, $cache)) {
                $fresh[$key] = $value;
            }
        }
        if (count($fresh) > 0) {
            $cache = array_merge($cache, $fresh);
            @file_put_contents($cache_file, json_encode($fresh, JSON_UNESCAPED_UNICODE));
        }
    }
    return $cache;
}

$AK_CONTENT = azure_load_content();
