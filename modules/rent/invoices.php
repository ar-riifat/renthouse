<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); $cid=company_id();

if(isset($_GET['mark_paid'])){
  require_role(['admin','manager']);
  $inv_id = (int)$_GET['mark_paid'];
  $stmt = mysqli_prepare($conn,"UPDATE rent_invoices SET status='paid' WHERE id=? AND company_id=?");
  mysqli_stmt_bind_param($stmt,"ii",$inv_id,$cid);
  mysqli_stmt_execute($stmt);
  redirect("invoices.php");
}

$res = mysqli_query($conn,"SELECT ri.*, t.name tenant_name
FROM rent_invoices ri 
LEFT JOIN tenants t ON t.id=ri.tenant_id
WHERE ri.company_id=$cid
ORDER BY ri.year DESC, ri.month DESC, ri.id DESC
LIMIT 200");

render_header("Rent Invoices"); render_nav();
?>
<div class="container">
  <h2>Rent Invoices</h2>
  <div class="card">
    <p><b>Auto Generate:</b> cron/monthly_invoice_generate.php (monthly) + cron/due_overdue_update.php (daily)</p>
    <p><a href="generate_now.php">Generate this month (manual)</a></p>
  </div>

  <table>
    <tr><th>Tenant</th><th>Month</th><th>Rent</th><th>Due</th><th>Status</th><th>Action</th></tr>
    <?php while($r=mysqli_fetch_assoc($res)){
      $m = sprintf('%02d',$r['month']).'/'.$r['year'];
      $badge = ($r['status']==='paid')?'ok':'warn';
      $whats = "https://wa.me/?text=".urlencode("Rent Invoice ".$m." | Tenant: ".$r['tenant_name']." | Amount: ".$r['rent_amount']." | Due: ".$r['due_date']);
    ?>
      <tr>
        <td><?php echo e($r['tenant_name']); ?></td>
        <td><?php echo e($m); ?></td>
        <td>BDT <?php echo e($r['rent_amount']); ?></td>
        <td><?php echo e($r['due_date']); ?></td>
        <td><span class="badge <?php echo e($badge); ?>"><?php echo e($r['status']); ?></span></td>
        <td>
          <?php if($r['status']!=='paid'){ ?><a href="invoices.php?mark_paid=<?php echo e($r['id']); ?>">Mark Paid</a> | <?php } ?>
          <a href="<?php echo e($whats); ?>" target="_blank">WhatsApp</a>
        </td>
      </tr>
    <?php } ?>
  </table>
</div>
<?php render_footer(); ?>
