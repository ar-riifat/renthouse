<?php
// Run every hour/daily: sends pending reminders via email (SMS can be integrated).
include("../config/db.php");
include("../core/helpers.php");
@include("../config/mail.php");

$q = mysqli_query($conn,"SELECT r.*, t.email, t.name FROM reminders r 
LEFT JOIN tenants t ON t.id=r.tenant_id 
WHERE r.status='pending' ORDER BY r.id ASC LIMIT 50");

while($r=mysqli_fetch_assoc($q)){
  $email = $r['email'];
  if(!$email){ continue; }

  $subject = "Rent Reminder";
  $msg = "<p>Hi ".htmlspecialchars($r['name']).",</p><p>This is a reminder: <b>".htmlspecialchars($r['type'])."</b> on ".htmlspecialchars($r['reminder_date']).".</p><p>Thanks.</p>";
  $ok = send_email($email,$subject,$msg);
  if($ok){
    mysqli_query($conn,"UPDATE reminders SET status='sent' WHERE id=".(int)$r['id']);
  }
}
echo "OK";
?>
