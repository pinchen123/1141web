<?php include('header.php'); ?>

<link rel="stylesheet" href="all.css" />

<div class="container my-5">
    <div class="row mb-4">

        <?php
        // 1. 引入資料庫連線檔案
        require_once 'db.php';

        // 2. 準備 SQL 查詢指令，選取 event 資料表的所有資料
        //    建議明確指定欄位，而不是用 *
        $sql = "SELECT `name`, `description` FROM `event` ORDER BY `id` ASC";

        // 3. 執行 SQL 查詢
        $result = mysqli_query($conn, $sql);

        // 4. 檢查是否有查詢到資料
        if (mysqli_num_rows($result) > 0) {
            // 5. 使用 while 迴圈，一筆一筆讀取資料
            while ($row = mysqli_fetch_assoc($result)) {
                // 6. 在迴圈中，動態產生 HTML 卡片結構
        ?>
                <div class="col-md-6 mb-4">  <div class="card h-100 bg-white text-dark">
                        <div class="card-body d-flex flex-column">
                            <h3 class="card-title"><?= htmlspecialchars($row['name']) ?></h3>
                            <p class="card-text">
                                <?= htmlspecialchars($row['description']) ?>
                            </p>
                        </div>
                    </div>
                </div>
        <?php
            } // while 迴圈結束
        } else {
            // 如果資料庫沒有任何活動，可以顯示提示訊息
            echo "<div class='col'><p>目前沒有任何活動。</p></div>";
        }

        // 7. 關閉資料庫連線
        mysqli_close($conn);
        ?>

    </div> </div> <?php include('footer.php'); ?>