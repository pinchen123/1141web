<?php
$title = "求才資訊列表";
require_once "header.php";
require_once "enter.php";

// 預設值
$order = $_POST["order"] ?? "";
$searchtxt = $_POST["searchtxt"] ?? "";

// 建立一個允許的排序欄位白名單，防止 SQL 注入
$allowed_orders = ["company", "content", "pdate"];
$orderByClause = "pdate desc"; // 預設排序

// 檢查使用者選擇的排序欄位是否在白名單中
if (in_array($order, $allowed_orders)) {
    $orderByClause = $order;
}

try {
    require_once 'db.php';

    // 基礎 SQL 語句
    $sql = "SELECT * FROM job";
    $params = []; // 用於準備陳述式的參數
    $types = "";   // 用於準備陳述式的參數類型

    // 如果有搜尋文字，則增加 WHERE 條件
    // 使用 LIKE 進行模糊搜尋，使用者體驗更好
    // 同時搜尋公司和內容
    if (!empty($searchtxt)) {
        $sql .= " WHERE (company LIKE ? OR content LIKE ?)";
        $searchTerm = "%" . $searchtxt . "%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $types .= "ss"; // 兩個 string 參數
    }

    // 加上排序條件
    $sql .= " ORDER BY " . $orderByClause;

    // --- 使用準備陳述式 (Prepared Statement) 來防止 SQL 注入 ---
    $stmt = mysqli_prepare($conn, $sql);

    // 如果有參數，綁定參數
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    // 執行查詢
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

?>
<div class="container">

    <form action="" method="post" class="mb-3">
        <div class="row g-2">
            <div class="col-md-3">
                <select name="order" class="form-select" aria-label="選擇排序欄位">
                    <option value="" <?= ($order == '') ? 'selected' : '' ?>>預設排序 (日期最新)</option>
                    <option value="company" <?= ($order == "company") ? "selected" : "" ?>>依求才廠商排序</option>
                    <option value="content" <?= ($order == "content") ? "selected" : "" ?>>依求才內容排序</option>
                    <option value="pdate" <?= ($order == "pdate") ? "selected" : "" ?>>依刊登日期排序</option>
                </select>
            </div>
            <div class="col-md-7">
                <input placeholder="搜尋廠商及內容" type="text" name="searchtxt" class="form-control" value="<?= htmlspecialchars($searchtxt) ?>">
            </div>
            <div class="col-md-2">
                <input class="btn btn-primary w-100" type="submit" value="搜尋">
            </div>
        </div>
    </form>

    <table class="table table-bordered table-striped" id="job_table">
        <thead>
            <tr>
                <th>求才廠商</th>
                <th>求才內容</th>
                <th>日期</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= htmlspecialchars($row["company"]) ?></td>
                <td><?= htmlspecialchars($row["content"]) ?></td>
                <td><?= htmlspecialchars($row["pdate"]) ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php
    mysqli_stmt_close($stmt); // 釋放準備陳述式
    mysqli_close($conn); // 關閉資料庫連線
}
//catch exception
catch (Exception $e) {
    echo 'Message: ' . $e->getMessage();
}

require_once "footer.php";
?>
</body>
</html>