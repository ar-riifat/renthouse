<?php
include("../config/db.php"); include("../core/helpers.php"); include("../core/layout.php");
require_login(); $cid=company_id();
$payment_id=(int)($_GET['payment_id'] ?? 0);
$pay=mysqli_fetch_assoc(mysqli_query($conn,"SELECT p.*, t.name tenant_name, t.phone, t.email FROM payments p LEFT JOIN tenants t ON t.id=p.tenant_id WHERE p.id=$payment_id AND p.company_id=$cid LIMIT 1"));
$inv=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM invoices WHERE payment_id=$payment_id AND company_id=$cid LIMIT 1"));
render_header("Invoice"); render_nav();
if(!$pay){ echo "<div class='container'><div class='card'>Invoice not found.</div></div>"; render_footer(); exit(); }
echo "<div class='container'><div class='card'><h2>Invoice</h2>
<p><b>Invoice No:</b> ".e($inv['invoice_no'] ?? '')."</p>
<p><b>Tenant:</b> ".e($pay['tenant_name'])."</p>
<p><b>Amount:</b> BDT ".e($pay['amount'])."</p>
<p><b>Method:</b> ".e($pay['method'])."</p>
<p><b>Status:</b> ".e($pay['status'])."</p>
<p><b>Date:</b> ".e($pay['created_at'])."</p>
<p class='small'>PDF can be added with FPDF/TCPDF.</p>
</div></div>";
render_footer();
?>