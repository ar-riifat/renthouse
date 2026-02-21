<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); require_role(['admin','manager']); $cid=company_id();
$id=(int)($_GET['id'] ?? 0);

$stmt=mysqli_prepare($conn,"SELECT * FROM tenants WHERE id=? AND company_id=? LIMIT 1");
mysqli_stmt_bind_param($stmt,"ii",$id,$cid);
mysqli_stmt_execute($stmt);
$res=mysqli_stmt_get_result($stmt);
$row=mysqli_fetch_assoc($res);
if(!$row) die("Not found");

if(isset($_POST['save'])){
  csrf_check();
  $name=trim($_POST['name'] ?? ''); $phone=trim($_POST['phone'] ?? ''); $email=trim($_POST['email'] ?? '');
  $stmt2=mysqli_prepare($conn,"UPDATE tenants SET name=?, phone=?, email=? WHERE id=? AND company_id=?");
  mysqli_stmt_bind_param($stmt2,"sssii",$name, $phone, $email, $id, $cid);
  mysqli_stmt_execute($stmt2);
  redirect("list.php");
}

render_header("Edit Tenant"); render_nav();
echo "<div class='container'><h2>Edit Tenant</h2><form method='post'>
<input type='hidden' name='csrf' value='".e(csrf_token())."'>
<label>Name</label><input name='name' value='".e($row['name'])."'><label>Phone</label><input name='phone' value='".e($row['phone'])."'><label>Email</label><input name='email' type='email' value='".e($row['email'])."'>
<button name='save'>Save Changes</button></form></div>";
render_footer();
?>
