<?php
// IPN endpoint: SSLCommerz server-to-server notification
include("../../config/db.php");

$tran_id = $_POST['tran_id'] ?? '';
$status  = $_POST['status'] ?? '';
if(!$tran_id) die("No tran_id");

$tx = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM payment_transactions WHERE tran_id='".mysqli_real_escape_string($conn,$tran_id)."' LIMIT 1"));
if(!$tx) die("Transaction not found");

// We mark pending/success based on IPN status value
if($status==='VALID' || $status==='VALIDATED'){
  mysqli_query($conn,"UPDATE payment_transactions SET status='success' WHERE id=".(int)$tx['id']);
} elseif($status==='FAILED'){
  mysqli_query($conn,"UPDATE payment_transactions SET status='failed' WHERE id=".(int)$tx['id']);
} else {
  mysqli_query($conn,"UPDATE payment_transactions SET status='pending' WHERE id=".(int)$tx['id']);
}
echo "OK";
?>
