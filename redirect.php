<?php
$request = array_merge($_GET, $_POST);

// Emlog重定向处理
foreach (['post', 'page', 'sort', 'tag', 'rest-api', 'uc'] as $param) {
    if (!empty($request[$param])) {
        $redirect_url = "https://blog.azurekiln.cn/index.php?" . $param . "=" . urlencode($request[$param]);
        header("Location: " . $redirect_url);
        exit();
    }
}

//Discuz 处理
$discuz_tid = isset($request['tid']) ? $request['tid'] : '';
if (!empty($discuz_tid)) {
    // 使用urlencode确保post参数值的安全性
    $redirect_url = "forum.php?mod=viewthread&tid=" . urlencode($discuz_tid);
    header("Location: " . $redirect_url);
    exit();
}

$xiaomirompath = $request['xiaomirompath'] ?? '';
$xiaomiromcdn = $request['cdn'] ?? '';

if ($xiaomirompath) {
    switch ($xiaomiromcdn) {
        case "1":
            $base_url = "https://hugeota.d.miui.com/";
            break;
        case "2":
            $base_url = "https://bigota.d.miui.com/";
            break;
        case "3":
            $base_url = "https://orig.bigota.d.miui.com/";
            break;
        case "4":
            $base_url = "https://airtel.bigota.d.miui.com/";
            break;
        case "5":
            $base_url = "https://ks3orig.bigota.d.miui.com/";
            break;
        case "6":
            $base_url = "https://bn.d.miui.com/";
            break;
        case "7":
            $base_url = "https://cdn-ota.azureedge.net/";
            break;
        case "8":
            $base_url = "https://cdnorg.d.miui.com/";
            break;
        default:
            $base_url = "https://bkt-sgp-miui-ota-update-alisgp.oss-ap-southeast-1.aliyuncs.com/";
    }

    header("Location: " . $base_url . urlencode($xiaomirompath));
    exit();
}
?>