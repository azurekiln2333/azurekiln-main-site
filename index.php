<?php
/**
 * 站点入口：完整页面由 main.php 输出
 * （.htaccess 将所有非静态请求重写到 main.php；DirectoryIndex 命中本文件）
 */
require __DIR__ . '/main.php';
