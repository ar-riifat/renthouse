<?php
include("../config/db.php");
$month = (int)date('n');
$year  = (int)date('Y');
$due_day = 5;

$qCompanies = mysqli_query($conn,"SELECT id FROM companies WHERE status='active'");
while($c=mysqli_fetch_assoc($qCompanies)){
  $cid = (int)$c['id'];
  $q = mysqli_query($conn,"SELECT DISTINCT tenant_id FROM leases WHERE company_id=$cid AND status='active'");
  while($l=mysqli_fetch_assoc($q)){
    $tenant_id = (int)$l['tenant_id'];

    $rent = 0;
    $q2 = mysqli_query($conn,"SELECT u.rent FROM leases le LEFT JOIN units u ON u.id=le.unit_id
      WHERE le.company_id=$cid AND le.tenant_id=$tenant_id AND le.status='active'
      ORDER BY le.id DESC LIMIT 1");
    if($r2=mysqli_fetch_assoc($q2)){ $rent = (float)$r2['rent']; }

    $due_date = date('Y-m-d', strtotime($year.'-'.$month.'-'.$due_day));
    mysqli_query($conn,"INSERT IGNORE INTO rent_invoices(company_id,tenant_id,month,year,rent_amount,due_date,status)
      VALUES($cid,$tenant_id,$month,$year,$rent,'$due_date','unpaid')");
  }
}
echo "OK";
?>