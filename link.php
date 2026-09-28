<?php
require_once 'config.php';
include "app/functions/database.php";

$data = $db->query("SELECT * FROM settings");
$info = $db->fetch_array($data);
$ads = $db->query("SELECT * FROM ads");
$ads_info = $db->fetch_array($ads);

$shr = $db->escape_value($_GET['id']);

$getLink = $db->query("SELECT URL, date, hits, id, pass FROM links WHERE BINARY link = '$shr'");
$getLink = $db->fetch_array($getLink);
$url = $getLink["URL"];
$date = $getLink["date"];
$hits = $getLink["hits"];
$id = $getLink["id"];
$pass = $getLink["pass"];

if ($url == !'') {
    $upd = "UPDATE links SET hits = hits+1 WHERE id = '$id'";
    $retval = $db->query($upd);
    $upd01 = "UPDATE links SET last_visit = NOW() WHERE id = '$id'";
    $retval01 = $db->query($upd01);


    if ($pass != '') { //link has password
        if ($_POST['txtpass'] != $pass) {
            include "app/functions/shortny/password.php";
        } else {
            include "app/functions/shortny/redirect.php";
        }
    } else {
        include "app/functions/shortny/redirect.php";
    }
} else { // link not found
    // $error_msg = "找不到您跳转的链接";
    // include "functions/error.php"; //error page
    $id = urlencode($id);
    header("Location: http://azurekiln.cn/error/404.php?link=$shr");
    exit();
}
$db->close_connection();
?>