<?php
include("../config/db.php"); include("../core/helpers.php"); include("../core/layout.php");
require_login();
if(($_SESSION['role'] ?? '')==='superadmin') redirect("../superadmin/index.php");
$cid=company_id();

render_header("Dashboard"); render_nav();

$tenants = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM tenants WHERE company_id=$cid"))['c'] ?? 0;

$today = date('Y-m-d');
$today_col = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(amount),0) s FROM payments WHERE company_id=$cid AND status='success' AND DATE(created_at)='$today'"))['s'] ?? 0;

$pending_due = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM rent_invoices WHERE company_id=$cid AND status='unpaid' AND due_date>=CURDATE()"))['c'] ?? 0;
$overdue = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM rent_invoices WHERE company_id=$cid AND status IN('unpaid','overdue') AND due_date<CURDATE()"))['c'] ?? 0;

$sub = mysqli_fetch_assoc(mysqli_query($conn,"SELECT s.*, p.name plan_name FROM subscriptions s LEFT JOIN plans p ON p.id=s.plan_id WHERE s.company_id=$cid ORDER BY s.id DESC LIMIT 1"));

$labels = [];
$values = [];
for($i=5; $i>=0; $i--){
  $d = date('Y-m-01', strtotime("-$i months"));
  $ym = date('Y-m', strtotime($d));
  $labels[] = date('M', strtotime($d));
  $sum = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(amount),0) s FROM payments WHERE company_id=$cid AND status='success' AND DATE_FORMAT(created_at,'%Y-%m')='$ym'"))['s'] ?? 0;
  $values[] = (float)$sum;
}
?>
<div class="container">
  <h2>Dashboard</h2>
  <div class="grid">
    <div class="card"><h3>Today Collection</h3><div class="badge ok">BDT <?php echo e($today_col); ?></div></div>
    <div class="card"><h3>Pending Due</h3><div class="badge warn"><?php echo e($pending_due); ?></div></div>
    <div class="card"><h3>Overdue</h3><div class="badge warn"><?php echo e($overdue); ?></div></div>
    <div class="card"><h3>Tenants</h3><div class="badge ok"><?php echo e($tenants); ?></div></div>
  </div>

  <div class="card">
    <h3>Monthly Collection (Last 6 months)</h3>
    <canvas id="chart" height="90"></canvas>
  </div>

  <?php if($sub){ 
    $badge = ($sub['status']==='active' || $sub['status']==='trial')?'ok':'warn';
  ?>
    <div class="card">
      <h3>Subscription</h3>
      <p>Plan: <b><?php echo e($sub['plan_name'] ?? 'N/A'); ?></b></p>
      <p>Status: <span class="badge <?php echo e($badge); ?>"><?php echo e($sub['status']); ?></span></p>
      <?php if(($sub['status'] ?? '')==='trial'){ ?><p>Trial ends: <b><?php echo e($sub['trial_ends_at']); ?></b></p><?php } ?>
      <p class="small">Next: integrate gateway for auto-renew.</p>
    </div>
  <?php } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = <?php echo json_encode($labels); ?>;
const data = <?php echo json_encode($values); ?>;
new Chart(document.getElementById('chart'), {
  type: 'line',
  data: { labels, datasets: [{ label: 'BDT', data }] },
  options: { responsive: true, plugins: { legend: { display: true } } }
});
</script>
<?php render_footer(); ?>
