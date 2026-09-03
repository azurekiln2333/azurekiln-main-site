<?php
/**
 * 首页动态内容聚合
 * 服务端拉取博客与论坛的 RSS，解析后注入前端（render.js 读取 window.__FEEDS__）。
 * 结果缓存 10 分钟，外部站点不可达时降级为空列表，不影响页面其余部分。
 */

if (!defined('FEED_CACHE_TTL')) {
    define('FEED_CACHE_TTL', 600);
}

/** 抓取远程 URL，cURL 优先，失败时回退 file_get_contents，均限时 */
function azure_fetch_url($url)
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 3,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT        => 6,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_USERAGENT      => 'AzureKilnSite/1.0 (+https://azurekiln.cn)',
        ));
        $body = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($body !== false && $code >= 200 && $code < 300) {
            return $body;
        }
    }
    $ctx = stream_context_create(array('http' => array(
        'timeout'         => 6,
        'follow_location' => 1,
        'user_agent'      => 'AzureKilnSite/1.0 (+https://azurekiln.cn)',
    )));
    $body = @file_get_contents($url, false, $ctx);
    return $body === false ? '' : $body;
}

/** 读取 feed 内容：优先命中本地缓存，仅在成功取到 XML 时刷新缓存 */
function azure_load_feed($url, $cache_key)
{
    $cache_file = sys_get_temp_dir() . '/aks_feed_' . md5($cache_key) . '.xml';
    if (is_file($cache_file) && (time() - filemtime($cache_file)) < FEED_CACHE_TTL) {
        $cached = file_get_contents($cache_file);
        if ($cached !== false && $cached !== '') {
            return $cached;
        }
    }
    $body = azure_fetch_url($url);
    if ($body !== '' && strpos($body, '<?xml') !== false) {
        @file_put_contents($cache_file, $body);
        return $body;
    }
    return '';
}

/** 按显示宽度截断文本（UTF-8），超长以省略号结尾 */
function azure_cut_text($str, $len)
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($str, 'UTF-8') > $len ? mb_substr($str, 0, $len, 'UTF-8') . '…' : $str;
    }
    return strlen($str) > $len * 3 ? substr($str, 0, $len * 3) . '…' : $str;
}

/** 解析 RSS 2.0，返回文章数组：title / link / desc / time(秒级时间戳) / extra(版块或作者) */
function azure_parse_feed($xml, $limit)
{
    $items = array();
    if ($xml === '') {
        return $items;
    }
    $prev = libxml_use_internal_errors(true);
    $root = @simplexml_load_string($xml);
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    if ($root === false || !isset($root->channel->item)) {
        return $items;
    }
    foreach ($root->channel->item as $item) {
        if (count($items) >= $limit) {
            break;
        }
        $title = trim((string)$item->title);
        $link  = trim((string)$item->link);
        if ($title === '' || $link === '') {
            continue;
        }
        $desc = trim((string)$item->description);
        $date = strtotime((string)$item->pubDate);

        $extra = '';
        if (!empty($item->category)) {
            $extra = trim((string)$item->category);
        } else {
            $dc = $item->children('http://purl.org/dc/elements/1.1/');
            if (!empty($dc->creator)) {
                $extra = trim((string)$dc->creator);
            }
        }

        // 摘要：反转义实体、去标签、压缩空白
        $plain = html_entity_decode($desc, ENT_QUOTES, 'UTF-8');
        $plain = trim(preg_replace('/\s+/u', ' ', strip_tags($plain)));
        if (preg_match('/该文章已(设置)?加密/', $plain)) {
            $plain = '（本文已加密，请到原站查看）';
        } else {
            $plain = azure_cut_text($plain, 96);
        }

        $items[] = array(
            'title' => $title,
            'link'  => $link,
            'desc'  => $plain,
            'time'  => $date ? $date : 0,
            'extra' => $extra,
        );
    }
    return $items;
}

$AK_BLOG_FEED  = azure_parse_feed(azure_load_feed('https://blog.azurekiln.cn/rss.php', 'blog'), 6);
$AK_FORUM_FEED = azure_parse_feed(azure_load_feed('https://bbs.azurekiln.cn/forum.php?mod=rss', 'forum'), 6);
