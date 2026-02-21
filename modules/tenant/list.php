<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); $cid=company_id();
render_header("Tenant"); render_nav();

$stmt = mysqli_prepare($conn,"SELECT * FROM tenants WHERE company_id=? ORDER BY id DESC");
mysqli_stmt_bind_param($stmt,"i",$cid);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

echo "<div class='container'><h2>Tenant</h2><p><a href='add.php'>+ Add</a></p>";
echo "<table><tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Action</th></tr>";
while($r=mysqli_fetch_assoc($res)){
  echo "<tr><td>".e($r['id'])."</td><td>".e($r['name'])."</td><td>".e($r['phone'])."</td><td>".e($r['email'])."</td>";
  echo "<td><a href='edit.php?id=".$r['id']."'>Edit</a> | <a href='profile.php?id=".$r['id']."'>Profile</a> | <a href='delete.php?id=".$r['id']."'>Delete</a></td></tr>";
}
echo "</table></div>";
render_footer();
?>
