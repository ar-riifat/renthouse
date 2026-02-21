<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); require_role(['admin','manager']); $cid=company_id();
$id=(int)($_GET['id'] ?? 0);

$stmt=mysqli_prepare($conn,"SELECT * FROM units WHERE id=? AND company_id=? LIMIT 1");
mysqli_stmt_bind_param($stmt,"ii",$id,$cid);
mysqli_stmt_execute($stmt);
$res=mysqli_stmt_get_result($stmt);
$row=mysqli_fetch_assoc($res);
if(!$row) die("Not found");

if(isset($_POST['save'])){
  csrf_check();
  $unit_no=trim($_POST['unit_no'] ?? ''); $rent=trim($_POST['rent'] ?? ''); $status=trim($_POST['status'] ?? '');
  $stmt2=mysqli_prepare($conn,"UPDATE units SET unit_no=?, rent=?, status=? WHERE id=? AND company_id=?");
  mysqli_stmt_bind_param($stmt2,"sdsii",$unit_no, $rent, $status, $id, $cid);
  mysqli_stmt_execute($stmt2);
  redirect("list.php");
}

render_header("Edit Unit"); render_nav();
echo "<div class='container'><h2>Edit Unit</h2><form method='post'>
<input type='hidden' name='csrf' value='".e(csrf_token())."'>
<label>Unit_No</label><input name='unit_no' value='".e($row['unit_no'])."'><label>Rent</label><input name='rent' type='number' step='0.01' value='".e($row['rent'])."' required><label>Status</label><input name='status' value='".e($row['status'])."'>
<button name='save'>Save Changes</button></form></div>";
render_footer();
?>
