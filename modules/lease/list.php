<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); $cid=company_id();
render_header("Leases"); render_nav();
$res=mysqli_query($conn,"SELECT l.*, t.name tenant_name, u.unit_no, p.name property_name
FROM leases l
LEFT JOIN tenants t ON t.id=l.tenant_id
LEFT JOIN units u ON u.id=l.unit_id
LEFT JOIN properties p ON p.id=u.property_id
WHERE l.company_id=$cid ORDER BY l.id DESC");
echo "<div class='container'><h2>Leases</h2><p><a href='add.php'>+ Create Lease</a></p><table><tr><th>ID</th><th>Property</th><th>Unit</th><th>Tenant</th><th>Start</th><th>Status</th></tr>";
while($r=mysqli_fetch_assoc($res)){
  $badge = ($r['status']==='active')?'ok':'warn';
  echo "<tr><td>".e($r['id'])."</td><td>".e($r['property_name'])."</td><td>".e($r['unit_no'])."</td><td>".e($r['tenant_name'])."</td><td>".e($r['start_date'])."</td><td><span class='badge $badge'>".e($r['status'])."</span></td></tr>";
}
echo "</table></div>"; render_footer();
?>