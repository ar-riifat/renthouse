<?php
include("../config/db.php"); include("../core/helpers.php"); include("../core/layout.php");

$msg="";
if(isset($_POST['login'])){
  $email=mysqli_real_escape_string($conn,$_POST['email'] ?? '');
  $pass=$_POST['password'] ?? '';
  $res=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND status='active' LIMIT 1");
  $u=mysqli_fetch_assoc($res);
  if($u && password_verify($pass,$u['password'])){
    $_SESSION['user_id']=(int)$u['id'];
    $_SESSION['email']=$u['email'];
    $_SESSION['role']=$u['role'];
    $_SESSION['company_id']=(int)($u['company_id'] ?? 0);

    if($u['role']==='superadmin') redirect("../superadmin/index.php");

    $cid=(int)$u['company_id'];
    $sub=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM subscriptions WHERE company_id=$cid ORDER BY id DESC LIMIT 1"));
    $allowed=false;
    if($sub){
      if($sub['status']==='active') $allowed=true;
      if($sub['status']==='trial' && $sub['trial_ends_at']>=date('Y-m-d')) $allowed=true;
    }
    if(!$allowed){
      $msg="Subscription expired. Please renew.";
      session_destroy();
    } else redirect("../dashboard/index.php");
  } else $msg="Invalid login.";
}

render_header("Login");
echo "<div class='container'><h2>Login</h2>";
if($msg) echo "<div class='card'>".e($msg)."</div>";
echo "<form method='post'>
<label>Email</label><input type='email' name='email' required>
<label>Password</label><input type='password' name='password' required>
<button name='login'>Login</button>
</form>
<p style='margin-top:12px'><a href='signup.php'>Create a company account</a></p></div>";
render_footer();
?>