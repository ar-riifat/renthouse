  <?php
  include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
  require_login(); require_role(['admin','manager']); $cid=company_id();

  if(isset($_POST['save'])){
    csrf_check();
    $name=trim($_POST['name'] ?? '');
$phone=trim($_POST['phone'] ?? '');
$email=trim($_POST['email'] ?? '');
    $stmt=mysqli_prepare($conn,"INSERT INTO tenants(company_id,name,phone,email) VALUES(? ,?,?,?)");
    mysqli_stmt_bind_param($stmt,"isss",$cid,$name,$phone,$email);
    mysqli_stmt_execute($stmt);
    redirect("list.php");
  }

  render_header("Add Tenant"); render_nav();
  echo "<div class='container'><h2>Add Tenant</h2><form method='post'>
  <input type='hidden' name='csrf' value='".e(csrf_token())."'>
  <label>Name</label><input name='name' required><label>Phone</label><input name='phone'><label>Email</label><input name='email' type='email'>
  <button name='save'>Save</button></form></div>";
  render_footer();
  ?>
