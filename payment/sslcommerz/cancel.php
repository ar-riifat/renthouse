<?php
include("../../config/db.php");
include("../../config/payment.php");
$tran_id = $_POST['tran_id'] ?? ($_GET['tran_id'] ?? '');
if($tran_id){
  mysqli_query($conn,"UPDATE payment_transactions SET status='canceled' WHERE tran_id='".mysqli_real_escape_string($conn,$tran_id)."'");
}
header("Location: ".APP_BASE_URL."/modules/billing/index.php");
exit;
?>
