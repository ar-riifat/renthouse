<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
include("../../config/payment.php");
include("../../payment/sslcommerz/sslc_lib.php");
require_login(); require_role(['admin']);

$cid = company_id();
$user_id = (int)($_SESSION['user_id'] ?? 0);
$plan_id = (int)($_GET['plan_id'] ?? 0);

$plan = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM plans WHERE id=$plan_id LIMIT 1"));
if(!$plan) die("Plan not found");

$tran_id = "SSLC-".$cid."-".$user_id."-".time();
$amount = (float)$plan['price_bdt'];

$stmt = mysqli_prepare($conn,"INSERT INTO payment_transactions(company_id,user_id,plan_id,tran_id,amount,currency,gateway,status) VALUES(?,?,?,?,?,'BDT','sslcommerz','initiated')");
mysqli_stmt_bind_param($stmt,"iiisd",$cid,$user_id,$plan_id,$tran_id,$amount);
mysqli_stmt_execute($stmt);

$base = APP_BASE_URL;
$success = $base."/payment/sslcommerz/success.php";
$fail    = $base."/payment/sslcommerz/fail.php";
$cancel  = $base."/payment/sslcommerz/cancel.php";
$ipn     = $base."/payment/sslcommerz/ipn.php";

$post_data = [];
$post_data['total_amount'] = $amount;
$post_data['currency'] = SSLC_CURRENCY;
$post_data['tran_id'] = $tran_id;
$post_data['success_url'] = $success;
$post_data['fail_url'] = $fail;
$post_data['cancel_url'] = $cancel;
$post_data['ipn_url'] = $ipn;

$post_data['product_category'] = "Subscription";
$post_data['product_name'] = "SaaS Plan: ".$plan['name'];
$post_data['shipping_method'] = "NO";
$post_data['product_profile'] = "non-physical-goods";

$post_data['cus_name'] = $_SESSION['email'] ?? "Customer";
$post_data['cus_email'] = $_SESSION['email'] ?? "customer@example.com";
$post_data['cus_add1'] = "Dhaka";
$post_data['cus_city'] = "Dhaka";
$post_data['cus_country'] = "Bangladesh";
$post_data['cus_phone'] = "01700000000";

$resp = sslc_init($post_data);

render_header("Redirecting"); render_nav();
echo "<div class='container'><div class='card'><h3>Redirecting to SSLCommerz...</h3>";
if(!$resp || empty($resp['GatewayPageURL'])){
  echo "<p>Gateway init failed. Please check config/payment.php (APP_BASE_URL + credentials).</p>";
  echo "<p><a href='index.php'>Back</a></p>";
} else {
  $url = $resp['GatewayPageURL'];
  echo "<p>If not redirected automatically, <a href='".e($url)."'>click here</a></p>";
  echo "<script>location.href=".json_encode($url).";</script>";
}
echo "</div></div>";
render_footer();
?>
