<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); require_role(['admin','manager']); $cid=company_id();

$month = (int)date('n');
$year  = (int)date('Y');
$due_day = 5;

$q = mysqli_query($conn,"SELECT DISTINCT tenant_id FROM leases WHERE company_id=$cid AND status='active'");
$created = 0;
while($l=mysqli_fetch_assoc($q)){
  $tenant_id = (int)$l['tenant_id'];

  $rent = 0;
  $q2 = mysqli_query($conn,"SELECT u.rent FROM leases le LEFT JOIN units u ON u.id=le.unit_id
    WHERE le.company_id=$cid AND le.tenant_id=$tenant_id AND le.status='active'
    ORDER BY le.id DESC LIMIT 1");
  if($r2=mysqli_fetch_assoc($q2)){ $rent = (float)$r2['rent']; }

  $due_date = date('Y-m-d', strtotime($year.'-'.$month.'-'.$due_day));

  $stmt = mysqli_prepare($conn,"INSERT IGNORE INTO rent_invoices(company_id,tenant_id,month,year,rent_amount,due_date,status) VALUES(?,?,?,?,?,?, 'unpaid')");
  mysqli_stmt_bind_param($stmt,"iiiids",$cid,$tenant_id,$month,$year,$rent,$due_date);
  mysqli_stmt_execute($stmt);
  if(mysqli_affected_rows($conn)>0) $created++;
}

render_header("Generate Rent"); render_nav();
echo "<div class='container'><h2>Generated</h2><div class='card'>Created invoices: <b>".e($created)."</b></div><p><a href='invoices.php'>Back</a></p></div>";
render_footer();
?>