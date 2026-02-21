<?php
include("../config/db.php");
$today=date('Y-m-d');
$q=mysqli_query($conn,"SELECT * FROM leases WHERE status='active' AND DATE_ADD(start_date, INTERVAL 1 YEAR)='$today'");
while($l=mysqli_fetch_assoc($q)){
  $cid=(int)$l['company_id']; $tenant_id=(int)$l['tenant_id'];
  mysqli_query($conn,"INSERT INTO reminders(company_id,tenant_id,type,reminder_date,status) VALUES($cid,$tenant_id,'lease_1y','$today','pending')");
}
echo "OK";
?>