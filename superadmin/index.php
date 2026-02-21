<?php
include("../config/db.php"); include("../core/helpers.php"); include("../core/layout.php");
require_superadmin();
render_header("Superadmin"); render_nav();
$cnt_comp=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM companies"))['c'] ?? 0;
$cnt_users=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM users"))['c'] ?? 0;
$cnt_sub=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM subscriptions"))['c'] ?? 0;
echo "<div class='container'><h2>Superadmin</h2><div class='grid'>
<div class='card'><h3>Companies</h3><div class='badge ok'>".e($cnt_comp)."</div></div>
<div class='card'><h3>Users</h3><div class='badge ok'>".e($cnt_users)."</div></div>
<div class='card'><h3>Subscriptions</h3><div class='badge ok'>".e($cnt_sub)."</div></div>
</div></div>";
render_footer();
?>