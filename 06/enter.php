<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 判斷是否已登入
if (!isset($_SESSION['account'])) {
    
    // 如果未登入，就將使用者「原本想訪問的網址」存到 session 裡
    // $_SERVER['REQUEST_URI'] 會取得完整的路徑和參數，例如：/web/03/form.php?id=123
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];

    // 將使用者重導向到登入頁面
    header("Location: login.php");
    
    // 重導向後，務必加上 exit() 來終止程式執行，這是非常重要的好習慣
    exit();
}
?>