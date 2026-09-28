<?php
// 收集所有 GET 参数
$query = $_SERVER['QUERY_STRING'];

// 目标地址
$target_url = 'https://bbs.azurekiln.cn/forum.php';

// 拼接最终跳转地址
$redirect_url = $target_url . '?' . $query;

// 重定向
header("Location: $redirect_url");
exit();
?>
