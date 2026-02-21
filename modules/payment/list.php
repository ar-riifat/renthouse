<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); $cid=company_id();
render_header("Payments"); render_nav();

$res=mysqli_query($conn,"SELECT p.*, t.name tenant_name FROM payments p LEFT JOIN tenants t ON t.id=p.tenant_id WHERE p.company_id=$cid ORDER BY p.id DESC");
echo "<div class='container'><h2>Payments</h2><p><a href='add.php'>+ Add Payment</a></p>";
echo "<table><tr><th>ID</th><th>Tenant</th><th>Amount</th><th>Status</th><th>Date</th><th>Invoice</th><th>PDF</th></tr>";
while($r=mysqli_fetch_assoc($res)){
  $badge=($r['status']==='success')?'ok':'warn';
  echo "<tr><td>".e($r['id'])."</td><td>".e($r['tenant_name'])."</td><td>BDT ".e($r['amount'])."</td><td><span class='badge $badge'>".e($r['status'])."</span></td><td>".e($r['created_at'])."</td>";
  echo "<td><a href='../../invoice/html.php?payment_id=".$r['id']."'>View</a></td>";
  echo "<td><a href='../../invoice/pdf.php?payment_id=".$r['id']."'>Download</a></td></tr>";
}
echo "</table></div>";
render_footer();
?>
