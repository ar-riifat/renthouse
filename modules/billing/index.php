<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
include("../../config/payment.php");
require_login(); require_role(['admin']);

$cid = company_id();
$sub = mysqli_fetch_assoc(mysqli_query($conn,"SELECT s.*, p.name plan_name, p.price_bdt FROM subscriptions s LEFT JOIN plans p ON p.id=s.plan_id WHERE s.company_id=$cid ORDER BY s.id DESC LIMIT 1"));

$plans = mysqli_query($conn,"SELECT * FROM plans ORDER BY price_bdt ASC");

render_header("Billing"); render_nav();
?>
<div class="container">
  <h2>Billing</h2>

  <div class="card">
    <h3>Current Subscription</h3>
    <?php if($sub){ ?>
      <p>Plan: <b><?php echo e($sub['plan_name']); ?></b> (BDT <?php echo e($sub['price_bdt']); ?>/month)</p>
      <p>Status: <span class="badge <?php echo e(($sub['status']==='active' || $sub['status']==='trial')?'ok':'warn'); ?>"><?php echo e($sub['status']); ?></span></p>
      <?php if($sub['current_period_ends_at']){ ?><p>Valid until: <b><?php echo e($sub['current_period_ends_at']); ?></b></p><?php } ?>
      <?php if($sub['trial_ends_at']){ ?><p>Trial ends: <b><?php echo e($sub['trial_ends_at']); ?></b></p><?php } ?>
    <?php } else { ?>
      <p>No subscription found.</p>
    <?php } ?>
  </div>

  <div class="card">
    <h3>Upgrade / Renew Plan</h3>
    <p class="small">Gateway: SSLCommerz (<?php echo e(PAYMENT_MODE); ?>)</p>
    <table>
      <tr><th>Plan</th><th>Price (BDT)</th><th>Limits</th><th>Action</th></tr>
      <?php while($p=mysqli_fetch_assoc($plans)){ ?>
        <tr>
          <td><?php echo e($p['name']); ?></td>
          <td><?php echo e($p['price_bdt']); ?>/month</td>
          <td>Properties: <?php echo e($p['limit_properties']); ?>, Units: <?php echo e($p['limit_units']); ?>, Users: <?php echo e($p['limit_users']); ?></td>
          <td><a href="pay_sslcommerz.php?plan_id=<?php echo (int)$p['id']; ?>">Pay Now</a></td>
        </tr>
      <?php } ?>
    </table>

    <p class="small">
      Dev/Test: you can use <a href="mock_success.php">Mock Success Payment</a> to activate without gateway.
    </p>
  </div>
</div>
<?php render_footer(); ?>
