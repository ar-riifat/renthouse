<?php
include("../config/db.php"); include("../core/helpers.php"); include("../core/layout.php");
require_superadmin();
if(isset($_POST['add'])){
  $name=mysqli_real_escape_string($conn,$_POST['name']);
  $price=(float)$_POST['price_bdt'];
  $lp=(int)$_POST['limit_properties'];
  $lu=(int)$_POST['limit_units'];
  $lusr=(int)$_POST['limit_users'];
  mysqli_query($conn,"INSERT INTO plans(name,price_bdt,limit_properties,limit_units,limit_users) VALUES('$name',$price,$lp,$lu,$lusr)");
  redirect("plans.php");
}
render_header("Plans"); render_nav();
echo "<div class='container'><h2>Plans</h2>
<div class='card'><h3>Add Plan</h3>
<form method='post'>
<label>Name</label><input name='name' required>
<label>Price (BDT/month)</label><input name='price_bdt' type='number' step='0.01' required>
<div class='grid'>
<div><label>Limit Properties</label><input name='limit_properties' type='number' value='10'></div>
<div><label>Limit Units</label><input name='limit_units' type='number' value='100'></div>
<div><label>Limit Users</label><input name='limit_users' type='number' value='5'></div>
</div>
<button name='add'>Save</button>
</form></div>";
$res=mysqli_query($conn,"SELECT * FROM plans ORDER BY id ASC");
echo "<table><tr><th>ID</th><th>Name</th><th>Price</th><th>Props</th><th>Units</th><th>Users</th></tr>";
while($p=mysqli_fetch_assoc($res)){
  echo "<tr><td>".e($p['id'])."</td><td>".e($p['name'])."</td><td>".e($p['price_bdt'])."</td><td>".e($p['limit_properties'])."</td><td>".e($p['limit_units'])."</td><td>".e($p['limit_users'])."</td></tr>";
}
echo "</table></div>";
render_footer();
?>