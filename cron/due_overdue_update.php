<?php
include("../config/db.php");
mysqli_query($conn,"UPDATE rent_invoices SET status='overdue' WHERE status='unpaid' AND due_date < CURDATE()");
echo "OK";
?>