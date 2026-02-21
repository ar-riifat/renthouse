  <?php
  include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
  require_login(); require_role(['admin','manager']); $cid=company_id();

  if(isset($_POST['save'])){
    csrf_check();
    $name=trim($_POST['name'] ?? '');
$address=trim($_POST['address'] ?? '');
    $stmt=mysqli_prepare($conn,"INSERT INTO properties(company_id,name,address) VALUES(? ,?,?)");
    mysqli_stmt_bind_param($stmt,"iss",$cid,$name,$address);
    mysqli_stmt_execute($stmt);
    redirect("list.php");
  }

  render_header("Add Property"); render_nav();
  echo "<div class='container'><h2>Add Property</h2><form method='post'>
  <input type='hidden' name='csrf' value='".e(csrf_token())."'>
  <label>Name</label><input name='name' required><label>Address</label><input name='address'>
  <button name='save'>Save</button></form></div>";
  render_footer();
  ?>
