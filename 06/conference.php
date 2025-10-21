<?php include('header.php'); 
include('enter.php'); 
?>
<div class="container">
  <form action="conference.php" method="post">

    <div class="row">
      <div class="col">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="am" name="program[]" id="program_1" checked="checked">
          <label class="form-check-label" for="program_1">
            上午場 ($150)
          </label>
        </div>
      </div>
      <div class="col">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="pm" name="program[]" id="program_2">
          <label class="form-check-label" for="program_2">
            下午場 ($100)
          </label>
        </div>
      </div>
      <div class="col">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="lunch" name="program[]" id="program_3" checked="checked">
          <label class="form-check-label" for="program_3">
            午餐 ($60)
          </label>
        </div>
      </div>
    </div>
    <input class="btn btn-primary" type="submit" value="Submit" />
</form>
</div>
<div class="container fw-bold mt-3">

<?php
if ($_POST) {
  $program_price = array( "am"=>150, "pm"=>100, "lunch"=>60, "N/A"=>0);
  $programlist = $_POST["program"] ?? ["N/A"];
  $price = 0;
  $userName = htmlspecialchars($_SESSION['name']);

  if (isset($_SESSION['role']) && $_SESSION['role'] === 'teacher'){
    echo $userName ."，免費";
  } else {
    foreach ($programlist as $program) {
      $price += $program_price[$program];
    }
    echo $userName . "，您要繳交 " . $price ."元";
  }
}
?>
</div>
<?php include('footer.php'); ?>

