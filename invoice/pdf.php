<?php
include("../config/db.php");
include("../core/helpers.php");
include("../core/layout.php");
include("../core/SimplePDF.php");
require_login();
$cid = company_id();

$payment_id = (int)($_GET['payment_id'] ?? 0);
$pay = mysqli_fetch_assoc(mysqli_query($conn,"SELECT p.*, t.name tenant_name, t.phone, t.email 
FROM payments p 
LEFT JOIN tenants t ON t.id=p.tenant_id 
WHERE p.id=$payment_id AND p.company_id=$cid LIMIT 1"));
$inv = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM invoices WHERE payment_id=$payment_id AND company_id=$cid LIMIT 1"));
if(!$pay){ die("Invoice not found"); }

$lines = [
    "INVOICE",
    "Invoice No: ".($inv['invoice_no'] ?? ''),
    "Date: ".$pay['created_at'],
    "Tenant: ".$pay['tenant_name'],
    "Phone: ".$pay['phone'],
    "Amount (BDT): ".$pay['amount'],
    "Method: ".$pay['method'],
    "Status: ".$pay['status'],
    "Thank you."
];

$pdf = new SimplePDF();
$pdf->addPageWithText($lines);
$out = $pdf->output();

header("Content-Type: application/pdf");
header('Content-Disposition: attachment; filename="invoice-'.($inv['invoice_no'] ?? $payment_id).'.pdf"');
header("Content-Length: ".strlen($out));
echo $out;
?>
