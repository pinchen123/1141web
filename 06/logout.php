<?php
session_start();    // 啟動 session
session_unset();    // 清除所有 session 變數
session_destroy();  // 銷毀 session

// 將使用者導回登入頁或首頁
header("Location: login.php");
exit();
?>