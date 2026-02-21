<?php
include_once(__DIR__."/helpers.php");
include_once(__DIR__."/../config/app.php");
function app_base_path(){
  static $base = null;
  if($base !== null) return $base;

  $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
  $appRoot = realpath(__DIR__."/..");
  $docRoot = $docRoot ? str_replace("\\","/",$docRoot) : '';
  $appRoot = $appRoot ? str_replace("\\","/",$appRoot) : '';

  if($docRoot !== '' && $appRoot !== '' && strpos($appRoot, $docRoot) === 0){
    $base = substr($appRoot, strlen($docRoot));
  } else {
    $base = '';
  }

  $base = rtrim($base, "/");
  return $base;
}
function app_url($path=''){
  return app_base_path()."/".ltrim($path, "/");
}
function render_header($title=""){
  $t=$title?($title." - ".APP_NAME):APP_NAME;
  echo "<!doctype html><html><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'>";
  echo "<title>".e($t)."</title><link rel='stylesheet' href='".e(app_url("assets/css/style.css"))."'></head><body>";
}
function render_nav(){
  $role=$_SESSION['role'] ?? '';
  echo "<div class='nav'>";
  if($role==='superadmin'){
    echo "<a href='".e(app_url("superadmin/index.php"))."'>Superadmin</a>";
    echo "<a href='".e(app_url("superadmin/companies.php"))."'>Companies</a>";
    echo "<a href='".e(app_url("superadmin/plans.php"))."'>Plans</a>";
    echo "<a href='".e(app_url("auth/logout.php"))."'>Logout</a></div>";
    return;
  }
  echo "<a href='".e(app_url("dashboard/index.php"))."'>Dashboard</a>";
  echo "<a href='".e(app_url("modules/property/list.php"))."'>Properties</a>";
  echo "<a href='".e(app_url("modules/unit/list.php"))."'>Units</a>";
  echo "<a href='".e(app_url("modules/tenant/list.php"))."'>Tenants</a>";
  echo "<a href='".e(app_url("modules/lease/list.php"))."'>Leases</a>";
  echo "<a href='".e(app_url("modules/payment/list.php"))."'>Payments</a><a href='".e(app_url("modules/billing/index.php"))."'>Billing</a><a href='".e(app_url("modules/rent/invoices.php"))."'>Rent</a>";
  echo "<a href='".e(app_url("modules/report/report.php"))."'>Reports</a>";
  echo "<a href='".e(app_url("modules/subscription/status.php"))."'>Subscription</a>";
  echo "<a href='".e(app_url("auth/logout.php"))."'>Logout</a></div>";
}
function render_footer(){ echo "</body></html>"; }
?>
