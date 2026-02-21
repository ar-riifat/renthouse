<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); require_role(['admin','manager']); $cid=company_id();
if(isset($_POST['save'])){
  $tenant_id=(int)$_POST['tenant_id'];
  $unit_id=(int)$_POST['unit_id'];
  $start=mysqli_real_escape_string($conn,$_POST['start_date']);
  mysqli_query($conn,"INSERT INTO leases(company_id,tenant_id,unit_id,start_date,status) VALUES($cid,$tenant_id,$unit_id,'$start','active')");
  mysqli_query($conn,"UPDATE units SET status='occupied' WHERE id=$unit_id AND company_id=$cid");
  redirect("list.php");
}
$ten=mysqli_query($conn,"SELECT id,name FROM tenants WHERE company_id=$cid ORDER BY id DESC");
$units=mysqli_query($conn,"SELECT id,unit_no FROM units WHERE company_id=$cid AND status='vacant' ORDER BY id DESC");
render_header("Create Lease"); render_nav();
echo "<div class='container'><h2>Create Lease</h2><form method='post'>
<label>Tenant</label><select name='tenant_id'>";
while($t=mysqli_fetch_assoc($ten)){ echo "<option value='".(int)$t['id']."'>".e($t['name'])."</option>"; }
echo "</select>
<label>Vacant Unit</label><select name='unit_id'>";
while($u=mysqli_fetch_assoc($units)){ echo "<option value='".(int)$u['id']."'>".e($u['unit_no'])."</option>"; }
echo "</select>
<label>Start Date</label><input type='date' name='start_date' required>
<button name='save'>Create</button></form><p class='small'>Only vacant units are shown.</p></div>";
render_footer();
?>