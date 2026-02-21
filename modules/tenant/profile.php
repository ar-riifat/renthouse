<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); $cid=company_id();

$tenant_id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn,"SELECT * FROM tenants WHERE id=? AND company_id=? LIMIT 1");
mysqli_stmt_bind_param($stmt,"ii",$tenant_id,$cid);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$t = mysqli_fetch_assoc($res);
if(!$t) die("Tenant not found");

$inv = mysqli_query($conn,"SELECT * FROM rent_invoices WHERE company_id=$cid AND tenant_id=$tenant_id ORDER BY year DESC, month DESC LIMIT 12");
$pay = mysqli_query($conn,"SELECT * FROM payments WHERE company_id=$cid AND tenant_id=$tenant_id ORDER BY id DESC LIMIT 12");

render_header("Tenant Profile"); render_nav();
?>
<div class="container">
  <h2>Tenant Profile</h2>
  <div class="card">
    <p><b>Name:</b> <?php echo e($t['name']); ?></p>
    <p><b>Phone:</b> <?php echo e($t['phone']); ?></p>
    <p><b>Email:</b> <?php echo e($t['email']); ?></p>
    <p class="small">Auto invoices: cron/monthly_invoice_generate.php</p>
  </div>
  <p><a class='secondary' href='form.php?tenant_id=<?php echo e($tenant_id); ?>'>ভাড়াটিয়া তথ্য ফরম (KYC)</a></p>

  <div class="grid">
    <div class="card">
      <h3>Rent Invoices (Last 12)</h3>
      <table>
        <tr><th>Month</th><th>Rent</th><th>Due</th><th>Status</th></tr>
        <?php while($r=mysqli_fetch_assoc($inv)){ 
          $m = sprintf('%02d',$r['month']).'/'.$r['year'];
          $badge = ($r['status']==='paid')?'ok':'warn';
        ?>
          <tr>
            <td><?php echo e($m); ?></td>
            <td>BDT <?php echo e($r['rent_amount']); ?></td>
            <td><?php echo e($r['due_date']); ?></td>
            <td><span class="badge <?php echo e($badge); ?>"><?php echo e($r['status']); ?></span></td>
          </tr>
        <?php } ?>
      </table>
    </div>

    <div class="card">
      <h3>Payments (Last 12)</h3>
      <table>
        <tr><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr>
        <?php while($p=mysqli_fetch_assoc($pay)){ 
          $badge = ($p['status']==='success')?'ok':'warn';
        ?>
          <tr>
            <td>BDT <?php echo e($p['amount']); ?></td>
            <td><?php echo e($p['method']); ?></td>
            <td><span class="badge <?php echo e($badge); ?>"><?php echo e($p['status']); ?></span></td>
            <td><?php echo e($p['created_at']); ?></td>
          </tr>
        <?php } ?>
      </table>
    </div>
  </div>
</div>
<?php render_footer(); ?>
