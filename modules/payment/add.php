<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); require_role(['admin','manager']); $cid=company_id();

if(isset($_POST['save'])){
  csrf_check();
  $tenant_id=(int)($_POST['tenant_id'] ?? 0);
  $amount=(float)($_POST['amount'] ?? 0);
  $method=trim($_POST['method'] ?? 'cash');
  $status=trim($_POST['status'] ?? 'success');

  $stmt=mysqli_prepare($conn,"INSERT INTO payments(company_id,tenant_id,amount,method,status) VALUES(?,?,?,?,?)");
  mysqli_stmt_bind_param($stmt,"iidss",$cid,$tenant_id,$amount,$method,$status);
  mysqli_stmt_execute($stmt);
  $pid=mysqli_insert_id($conn);

  $inv_no='INV-'.date('Ymd').'-'.$pid;
  $stmt2=mysqli_prepare($conn,"INSERT INTO invoices(company_id,payment_id,invoice_no) VALUES(?,?,?)");
  mysqli_stmt_bind_param($stmt2,"iis",$cid,$pid,$inv_no);
  mysqli_stmt_execute($stmt2);

  redirect("list.php");
}

$ten=mysqli_query($conn,"SELECT id,name FROM tenants WHERE company_id=$cid ORDER BY id DESC");
render_header("Add Payment"); render_nav();
echo "<div class='container'><h2>Add Payment</h2><form method='post'>
<input type='hidden' name='csrf' value='".e(csrf_token())."'>
<label>Tenant</label><select name='tenant_id'>";
while($t=mysqli_fetch_assoc($ten)){ echo "<option value='".(int)$t['id']."'>".e($t['name'])."</option>"; }
echo "</select>
<label>Amount (BDT)</label><input name='amount' type='number' step='0.01' required>
<label>Method</label><select name='method'><option>cash</option><option>bkash</option><option>nagad</option><option>bank</option></select>
<label>Status</label><select name='status'><option value='success'>success</option><option value='pending'>pending</option></select>
<button name='save'>Save</button></form></div>";
render_footer();
?>
