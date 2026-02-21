<?php
include("../config/db.php");
$today = date('Y-m-d');
$target = date('Y-m-d', strtotime('+5 days'));

$q = mysqli_query($conn,"SELECT company_id, tenant_id FROM rent_invoices WHERE status='unpaid' AND due_date='$target'");
while($r=mysqli_fetch_assoc($q)){
  $cid=(int)$r['company_id']; $tenant_id=(int)$r['tenant_id'];
  mysqli_query($conn,"INSERT INTO reminders(company_id,tenant_id,type,reminder_date,status)
    VALUES($cid,$tenant_id,'rent_due_5d','$today','pending')");
}

$q2 = mysqli_query($conn,"SELECT company_id, tenant_id FROM rent_invoices WHERE status='overdue' AND due_date='$today'");
while($r=mysqli_fetch_assoc($q2)){
  $cid=(int)$r['company_id']; $tenant_id=(int)$r['tenant_id'];
  mysqli_query($conn,"INSERT INTO reminders(company_id,tenant_id,type,reminder_date,status)
    VALUES($cid,$tenant_id,'rent_overdue','$today','pending')");
}
echo "OK";
?>