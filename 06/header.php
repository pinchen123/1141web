
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// week03/header.php
$current = basename($_SERVER['PHP_SELF']);
function nav_active($file) {
    global $current;
    return $current === $file ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title><?=$title?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-5">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">活動報名系統</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?=nav_active('index3.php')?>" aria-current="page" href="index3.php">首頁</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?=nav_active('status.php')?>" href="status.php">迎新茶會</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?=nav_active('conference.php')?>" href="conference.php">資管一日營</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?=nav_active('job.php')?>" href="job.php">求才資訊</a>
                    </li>
                    <?php if (isset($_SESSION['account'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="#"> <?= htmlspecialchars($_SESSION['name']) ?></a>
                    </li> 
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">登出</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">登入</a>
                    </li>
                <?php endif; ?>
                            
                </ul>
            </div>
        </div>
    </nav>
