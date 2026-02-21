<?php
include("../config/db.php"); include("../core/helpers.php"); include("../core/layout.php");
require_superadmin();
if(isset($_GET['toggle'])){
  $id=(int)$_GET['toggle'];
  mysqli_query($conn,"UPDATE companies SET status=IF(status='active','suspended','active') WHERE id=$id");
  redirect("companies.php");
}
render_header("Companies"); render_nav();
$res=mysqli_query($conn,"SELECT c.*, (SELECT COUNT(*) FROM users u WHERE u.company_id=c.id) users_count FROM companies c ORDER BY c.id DESC");
echo "<div class='container'><h2>Companies</h2><table><tr><th>ID</th><th>Name</th><th>Status</th><th>Users</th><th>Action</th></tr>";
while($r=mysqli_fetch_assoc($res)){
  $badge = ($r['status']==='active')?'ok':'warn';
  echo "<tr><td>".e($r['id'])."</td><td>".e($r['name'])."</td><td><span class='badge $badge'>".e($r['status'])."</span></td><td>".e($r['users_count'])."</td>
  <td><a href='companies.php?toggle=".$r['id']."'>Toggle</a></td></tr>";
}
echo "</table></div>";
render_footer();
?>