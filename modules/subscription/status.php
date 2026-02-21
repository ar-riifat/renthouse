<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); $cid=company_id();
render_header("Subscription"); render_nav();
$sub=mysqli_fetch_assoc(mysqli_query($conn,"SELECT s.*, p.name plan_name, p.price_bdt FROM subscriptions s LEFT JOIN plans p ON p.id=s.plan_id WHERE s.company_id=$cid ORDER BY s.id DESC LIMIT 1"));
echo "<div class='container'><h2>Subscription</h2>";
if(!$sub){ echo "<div class='card'>No subscription found.</div></div>"; render_footer(); exit(); }
$badge=($sub['status']==='active' || $sub['status']==='trial')?'ok':'warn';
echo "<div class='card'><p>Plan: <b>".e($sub['plan_name'])."</b> (BDT ".e($sub['price_bdt'])."/mo)</p>
<p>Status: <span class='badge $badge'>".e($sub['status'])."</span></p>";
if($sub['status']==='trial') echo "<p>Trial ends: <b>".e($sub['trial_ends_at'])."</b></p>";
echo "<p class='small'>Payment gateway integration can flip status to active automatically.</p></div></div>";
render_footer();
?>