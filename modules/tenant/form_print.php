<?php
include("../../config/db.php"); include("../../core/helpers.php");
require_login(); $cid=company_id();
$tenant_id=(int)($_GET['tenant_id'] ?? 0);

$form = mysqli_fetch_assoc(mysqli_query($conn,"SELECT tf.*, t.name tenant_name, t.phone tenant_phone, t.email tenant_email
FROM tenant_forms tf
LEFT JOIN tenants t ON t.id=tf.tenant_id
WHERE tf.company_id=$cid AND tf.tenant_id=$tenant_id LIMIT 1"));
if(!$form) die("Form not found");

$members = mysqli_query($conn,"SELECT * FROM tenant_family_members WHERE company_id=$cid AND tenant_form_id=".(int)$form['id']." ORDER BY id ASC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Tenant Form Print</title>
<style>
body{font-family: Arial, sans-serif; padding:20px;}
h2{margin:0 0 10px;}
table{width:100%; border-collapse:collapse; margin-top:10px;}
td,th{border:1px solid #333; padding:6px; font-size:12px;}
.small{font-size:12px;color:#333}
.grid{display:grid; grid-template-columns:1fr 1fr; gap:10px;}
.box{border:1px solid #333; padding:10px;}
</style>
</head>
<body onload="window.print()">
<h2>ভাড়াটিয়া তথ্য ফরম</h2>
<p class="small">বাসার ধরা: <b><?php echo htmlspecialchars($form['house_rent_amount']); ?></b> | গেটের চাবি: <b><?php echo htmlspecialchars($form['gate_key_count']); ?></b></p>
<p class="small">নাম: <b><?php echo htmlspecialchars($form['tenant_name']); ?></b> | মোবাইল: <?php echo htmlspecialchars($form['mobile'] ?: $form['tenant_phone']); ?></p>

<div class="grid">
  <div class="box">
    <p><b>পিতা:</b> <?php echo htmlspecialchars($form['father_name']); ?></p>
    <p><b>মাতা:</b> <?php echo htmlspecialchars($form['mother_name']); ?></p>
    <p><b>জন্ম তারিখ:</b> <?php echo htmlspecialchars($form['dob']); ?></p>
    <p><b>বৈবাহিক অবস্থা:</b> <?php echo htmlspecialchars($form['marital_status']); ?></p>
    <p><b>স্বামী/স্ত্রী:</b> <?php echo htmlspecialchars($form['spouse_name']); ?></p>
    <p><b>ধর্ম:</b> <?php echo htmlspecialchars($form['religion']); ?></p>
    <p><b>পেশা:</b> <?php echo htmlspecialchars($form['occupation']); ?></p>
    <p><b>শিক্ষা:</b> <?php echo htmlspecialchars($form['education']); ?></p>
  </div>
  <div class="box">
    <p><b>NID:</b> <?php echo htmlspecialchars($form['nid_no']); ?></p>
    <p><b>Passport:</b> <?php echo htmlspecialchars($form['passport_no']); ?></p>
    <p><b>Driving License:</b> <?php echo htmlspecialchars($form['driving_license_no']); ?></p>
    <p><b>বর্তমান ফ্ল্যাট:</b> <?php echo htmlspecialchars($form['current_flat_no']); ?></p>
    <p><b>উঠার তারিখ:</b> <?php echo htmlspecialchars($form['move_in_date']); ?></p>
    <p><b>জেলা/থানা:</b> <?php echo htmlspecialchars($form['district']); ?> / <?php echo htmlspecialchars($form['police_station']); ?></p>
    <?php if(!empty($form['photo_path'])){ ?>
      <p><img src="../../<?php echo htmlspecialchars($form['photo_path']); ?>" style="max-width:140px;border:1px solid #333"></p>
    <?php } ?>
  </div>
</div>
<?php if(!empty($form['agreement_pdf_path'])){ ?><p class="small">Agreement PDF: <?php echo htmlspecialchars($form['agreement_pdf_path']); ?></p><?php } ?>

<table
  <tr><th>বর্তমান ঠিকানা</th><th>স্থায়ী ঠিকানা</th></tr>
  <tr>
    <td><?php echo nl2br(htmlspecialchars($form['present_address'])); ?></td>
    <td><?php echo nl2br(htmlspecialchars($form['permanent_address'])); ?></td>
  </tr>
</table>

<table>
  <tr><th colspan="6">পরিবার/মেস সদস্যদের বিবরণ</th></tr>
  <tr><th>ক্রম</th><th>নাম</th><th>জন্ম</th><th>সম্পর্ক</th><th>পেশা</th><th>মোবাইল</th></tr>
  <?php $i=1; while($m=mysqli_fetch_assoc($members)){ ?>
    <tr>
      <td><?php echo $i++; ?></td>
      <td><?php echo htmlspecialchars($m['member_name']); ?></td>
      <td><?php echo htmlspecialchars($m['dob']); ?></td>
      <td><?php echo htmlspecialchars($m['relation']); ?></td>
      <td><?php echo htmlspecialchars($m['occupation']); ?></td>
      <td><?php echo htmlspecialchars($m['mobile']); ?></td>
    </tr>
  <?php } ?>
</table>

<table>
  <tr><th>জরুরি যোগাযোগ</th></tr>
  <tr>
    <td>
      <b>নাম:</b> <?php echo htmlspecialchars($form['emergency_name']); ?>,
      <b>সম্পর্ক:</b> <?php echo htmlspecialchars($form['emergency_relation']); ?>,
      <b>মোবাইল:</b> <?php echo htmlspecialchars($form['emergency_mobile']); ?><br>
      <b>ঠিকানা:</b> <?php echo nl2br(htmlspecialchars($form['emergency_address'])); ?>
    </td>
  </tr>
</table>

</body>
</html>
