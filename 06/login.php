<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';
include('header.php');

// 初始化訊息變數
$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $account = mysqli_real_escape_string($conn, $_POST['account'] ?? '');
    $password = mysqli_real_escape_string($conn, $_POST['password'] ?? '');

    $sql = "SELECT * FROM user WHERE account = '$account' AND password = '$password'";  
    $result = mysqli_query($conn, $sql);
    
    // 檢查查詢是否成功執行 結果是否剛好有一筆
    if ($result && mysqli_num_rows($result) === 1) {
        
        // 從結果中取出使用者資料陣列
        $user = mysqli_fetch_assoc($result);

        $_SESSION['account'] = $user['account'];
        $_SESSION['name'] = $user['name'];
        
        // 角色代碼轉換
        if ($user['role'] === 'T') {
            $_SESSION['role'] = 'teacher';
        } else if ($user['role'] === 'S') {
            $_SESSION['role'] = 'student';
        }
        
        // 處理頁面跳轉邏輯
        if (!empty($_SESSION['redirect_url'])) {
            $redirectURL = $_SESSION['redirect_url'];
            unset($_SESSION['redirect_url']);
            header("Location: " . $redirectURL);
        } else {
            header("Location: index3.php"); 
        }
        exit();

    } else {
        $msg = "帳號或密碼輸入錯誤！";
    }
}

// 關閉資料庫連線
mysqli_close($conn);
?>

<div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow">
        <div class="card-body">
          <h4 class="card-title mb-4">登入</h4>
          <form method="post" action="login.php">
            <div class="mb-3">
              <label for="account" class="form-label">帳號</label>
              <input type="text" class="form-control" id="account" name="account" required>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">密碼</label>
              <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">登入</button>
          </form>
          <?php if ($msg): ?>
            <div class="alert alert-danger mt-3" role="alert">
              <?=htmlspecialchars($msg)?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
</div>
<?php include('footer.php'); ?>