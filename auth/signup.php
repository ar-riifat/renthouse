<?php
include("../config/db.php"); include("../core/helpers.php"); include("../core/layout.php");

$msg="";
if(isset($_POST['signup'])){
  $company=mysqli_real_escape_string($conn,$_POST['company'] ?? '');
  $email=mysqli_real_escape_string($conn,$_POST['email'] ?? '');
  $pass=$_POST['password'] ?? '';
  $plan_id=(int)($_POST['plan_id'] ?? 1);

  if($company && $email && $pass){
    $hash=password_hash($pass,PASSWORD_DEFAULT);
    mysqli_query($conn,"INSERT INTO companies(name,status) VALUES('$company','active')");
    $cid=mysqli_insert_id($conn);
    $trial_end=date('Y-m-d', time()+14*86400);
    mysqli_query($conn,"INSERT INTO subscriptions(company_id,plan_id,status,trial_ends_at) VALUES($cid,$plan_id,'trial','$trial_end')");
    mysqli_query($conn,"INSERT INTO users(company_id,email,password,role,status) VALUES($cid,'$email','$hash','admin','active')");
    $msg="Company created. Now login.";
  } else $msg="Please fill all fields.";
}

$plans=mysqli_query($conn,"SELECT id,name,price_bdt FROM plans ORDER BY id ASC");
render_header("Company Signup");
echo "<div class='container'><h2>Company Signup</h2><p class='small'>14-day trial.</p>";
if($msg) echo "<div class='card'>".e($msg)."</div>";
echo "<form method='post'>
<label>Company Name</label><input name='company' required>
<label>Admin Email</label><input type='email' name='email' required>
<label>Password</label><input type='password' name='password' required>
<label>Plan</label><select name='plan_id'>";
while($p=mysqli_fetch_assoc($plans)){
  echo "<option value='".(int)$p['id']."'>".e($p['name'])." (BDT ".e($p['price_bdt']).")</option>";
}
echo "</select><button name='signup'>Create Company</button></form>
<p style='margin-top:12px'><a href='login.php'>Login</a></p></div>";
render_footer();
?>