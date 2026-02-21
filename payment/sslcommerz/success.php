<?php
include("../../config/db.php");
include("../../core/helpers.php");
include("../../config/payment.php");

$tran_id = $_POST['tran_id'] ?? ($_GET['tran_id'] ?? '');
if(!$tran_id) die("No tran_id");

$tx = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM payment_transactions WHERE tran_id='".mysqli_real_escape_string($conn,$tran_id)."' LIMIT 1"));
if(!$tx) die("Transaction not found");

if($tx['status']!=='success'){
  mysqli_query($conn,"UPDATE payment_transactions SET status='success', val_id='".mysqli_real_escape_string($conn,($_POST['val_id'] ?? ''))."',
    card_type='".mysqli_real_escape_string($conn,($_POST['card_type'] ?? ''))."',
    bank_tran_id='".mysqli_real_escape_string($conn,($_POST['bank_tran_id'] ?? ''))."'
    WHERE id=".(int)$tx['id']);

  // Activate subscription (30 days)
  $cid=(int)$tx['company_id'];
  $plan_id=(int)$tx['plan_id'];
  $ends = date('Y-m-d', strtotime('+30 days'));

  // update latest subscription row
  $sub = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM subscriptions WHERE company_id=$cid ORDER BY id DESC LIMIT 1"));
  if($sub){
    mysqli_query($conn,"UPDATE subscriptions SET plan_id=$plan_id, status='active', current_period_ends_at='$ends' WHERE id=".(int)$sub['id']);
  } else {
    mysqli_query($conn,"INSERT INTO subscriptions(company_id,plan_id,status,current_period_ends_at) VALUES($cid,$plan_id,'active','$ends')");
  }
}

header("Location: ".APP_BASE_URL."/modules/billing/index.php");
exit;
?>
