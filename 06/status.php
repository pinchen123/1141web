<?php include('header.php'); 
include('enter.php'); 
?>
<div class="container">
<form action="status.php" method="post">
    <!--
    <div class="row">
      <div class="col-6">
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="_name" name="name" placeholder="您的姓名" required>
          <label for="_name">Name</label>
        </div>
      </div>
    </div>
    <label class="form-label">身份:</label><br/>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="status" id="faculty" value="faculty" checked />
        <label class="form-check-label" for="faculty">教職員</label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="status" id="student" value="student" />
        <label class="form-check-label" for="student">學生</label>
    </div>

    <input type="checkbox" name="dinner" value="dinner" checked="checked" /> 需要晚餐<br/>

if ($_POST) {

    $name = $_POST['name'] ?? '';
    $status = $_POST['status'] ?? '';
    $dinner = isset($_POST['dinner']) ? $_POST['dinner'] : '';
  
    echo $name ."，";

    if ($dinner =='dinner'){
    echo "需要晚餐，";
    if ($status == 'faculty'){
        echo "免費";
    }else if ($status === "student") {
        echo "60元";
    }
    }
    else{
        echo "不需要晚餐，免費";
    }
}

-->
    <label class="form-label">晚餐需求</label><br/>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="status" id="dinner" value="dinner" checked />
            <label class="form-check-label" for="faculty">需要晚餐</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="status" id="Ndinner" value="Ndinner" />
            <label class="form-check-label" for="student">不需要晚餐</label>
        </div></br>  
    <input class="btn btn-primary" type="submit" value="Submit"/>
</form>
</div>
<div class="container fw-bold mt-3">
<?php
if ($_POST) {
    $userName = htmlspecialchars($_SESSION['name']);
    $status = $_POST['status'] ?? '';
    // 3. 核心判斷邏輯：檢查 Session 中的 'role' 是否為 'student'
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'student') {
        
        echo $userName . "，";
        if ($status =='dinner'){
            echo "需要晚餐，60元";
        }elseif ($status =='Ndinner'){
            echo "不需要晚餐，免費";
        }
    } else {
        
        echo  $userName . "，";
        if ($status =='dinner'){
            echo "需要晚餐，免費";
        }elseif ($status =='Ndinner'){
            echo "不需要晚餐，免費";
        }

    }
}
?>
</div>
<?php include('footer.php'); ?>

