<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); require_role(['admin']);
$cid=company_id();
$user_id=(int)($_SESSION['user_id'] ?? 0);

// Activate current subscription for 30 days
$sub = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM subscriptions WHERE company_id=$cid ORDER BY id DESC LIMIT 1"));
if($sub){
  $ends = date('Y-m-d', strtotime('+30 days'));
  mysqli_query($conn,"UPDATE subscriptions SET status='active', current_period_ends_at='$ends' WHERE id=".(int)$sub['id']);
}

render_header("Mock Payment"); render_nav();
echo "<div class='container'><div class='card'><h3>Mock Payment Success</h3><p>Subscription activated for 30 days.</p><p><a href='index.php'>Back to Billing</a></p></div></div>";
render_footer();
?>
