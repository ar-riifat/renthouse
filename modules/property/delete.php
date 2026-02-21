<?php
include("../../config/db.php"); include("../../core/helpers.php");
require_login(); require_role(['admin','manager']); $cid=company_id();
$id=(int)($_GET['id'] ?? 0);

if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $stmt=mysqli_prepare($conn,"DELETE FROM properties WHERE id=? AND company_id=?");
  mysqli_stmt_bind_param($stmt,"ii",$id,$cid);
  mysqli_stmt_execute($stmt);
  redirect("list.php");
}
?>
<link rel="stylesheet" href="../../assets/css/style.css">
<div class="container">
  <h2>Confirm Delete</h2>
  <form method="post">
    <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
    <p>Are you sure you want to delete?</p>
    <button class="secondary" type="submit">Yes, Delete</button>
    <a href="list.php" style="margin-left:10px">Cancel</a>
  </form>
</div>
