<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); $cid=company_id();
render_header("Reports"); render_nav();
$total=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(amount),0) s FROM payments WHERE company_id=$cid AND status='success'"))['s'] ?? 0;
$pending=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(amount),0) s FROM payments WHERE company_id=$cid AND status='pending'"))['s'] ?? 0;
echo "<div class='container'><h2>Reports</h2><div class='grid'>
<div class='card'><h3>Total Collected</h3><div class='badge ok'>BDT ".e($total)."</div></div>
<div class='card'><h3>Pending</h3><div class='badge warn'>BDT ".e($pending)."</div></div>
</div><p class='small'>Extend to charts later.</p></div>";
render_footer();
?>