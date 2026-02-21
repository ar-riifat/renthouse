<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); require_role(['admin','manager']); $cid=company_id();

if(isset($_POST['save'])){
  csrf_check();
  $property_id=(int)($_POST['property_id'] ?? 0);
  $unit_no=trim($_POST['unit_no'] ?? '');
  $rent=(float)($_POST['rent'] ?? 0);
  $stmt=mysqli_prepare($conn,"INSERT INTO units(company_id,property_id,unit_no,rent,status) VALUES(?,?,?,?, 'vacant')");
  mysqli_stmt_bind_param($stmt,"iisd",$cid,$property_id,$unit_no,$rent);
  mysqli_stmt_execute($stmt);
  redirect("list.php");
}
$props=mysqli_query($conn,"SELECT id,name FROM properties WHERE company_id=$cid ORDER BY id DESC");
render_header("Add Unit"); render_nav();
echo "<div class='container'><h2>Add Unit</h2><form method='post'>
<input type='hidden' name='csrf' value='".e(csrf_token())."'>
<label>Property</label><select name='property_id'>";
while($p=mysqli_fetch_assoc($props)){ echo "<option value='".(int)$p['id']."'>".e($p['name'])."</option>"; }
echo "</select>
<label>Unit No</label><input name='unit_no' required>
<label>Rent</label><input name='rent' type='number' step='0.01' required>
<button name='save'>Save</button></form></div>";
render_footer();
?>
