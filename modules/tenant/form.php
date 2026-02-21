<?php
include("../../config/db.php"); include("../../core/helpers.php"); include("../../core/layout.php");
require_login(); require_role(['admin','manager']); $cid=company_id();

$tenant_id = (int)($_GET['tenant_id'] ?? 0);
if(!$tenant_id) die("tenant_id required");

$stmt = mysqli_prepare($conn,"SELECT * FROM tenants WHERE id=? AND company_id=? LIMIT 1");
mysqli_stmt_bind_param($stmt,"ii",$tenant_id,$cid);
mysqli_stmt_execute($stmt);
$ten = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$ten) die("Tenant not found");

$form = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM tenant_forms WHERE company_id=$cid AND tenant_id=$tenant_id LIMIT 1"));

function v($key, $default=''){
  global $form;
  return $form[$key] ?? $default;
}

if(isset($_POST['save'])){
  csrf_check();

  $photo_path = $form['photo_path'] ?? null;
  $agreement_pdf_path = $form['agreement_pdf_path'] ?? null;
  if(isset($_FILES['photo']) && !empty($_FILES['photo']['name'])){
    $tmp = $_FILES['photo']['tmp_name'];
    if(is_uploaded_file($tmp)){
      $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
      if(!in_array($ext, ['jpg','jpeg','png','webp'])){ die("Photo must be jpg/png/webp"); }
      $name = "tenant_".$cid."_".$tenant_id."_".time().".".$ext;
      $dest_rel = "uploads/".$name;
      $dest_abs = __DIR__."/../../".$dest_rel;
      if(!@move_uploaded_file($tmp, $dest_abs)){ die("Upload failed"); }
      $photo_path = $dest_rel;
    }
  }

// agreement PDF upload
if(isset($_FILES['agreement_pdf']) && !empty($_FILES['agreement_pdf']['name'])){
  $tmp2 = $_FILES['agreement_pdf']['tmp_name'];
  if(is_uploaded_file($tmp2)){
    $ext2 = strtolower(pathinfo($_FILES['agreement_pdf']['name'], PATHINFO_EXTENSION));
    if($ext2!=='pdf'){ die("Agreement must be PDF"); }
    $name2 = "agreement_".$cid."_".$tenant_id."_".time().".pdf";
    $dest_rel2 = "uploads/agreements/".$name2;
    $dest_abs2 = __DIR__."/../../".$dest_rel2;
    if(!@move_uploaded_file($tmp2, $dest_abs2)){ die("Agreement upload failed"); }
    $agreement_pdf_path = $dest_rel2;
  }
}


  $fields = [
    'father_name','mother_name','dob','marital_status','spouse_name',
    'religion','occupation','education','nid_no','passport_no','driving_license_no',
    'mobile','house_rent_amount','gate_key_count','present_address','permanent_address','village','post_office','police_station','district',
    'current_flat_no','move_in_date','previous_address','employer_name','employer_address',
    'emergency_name','emergency_relation','emergency_mobile','emergency_address'
  ];
  $data = [];
  foreach($fields as $f){
    $data[$f] = trim($_POST[$f] ?? '');
    if($data[$f]==='') $data[$f] = null;
  }
  if(!empty($data['dob'])) $data['dob'] = date('Y-m-d', strtotime($data['dob']));
  if(!empty($data['move_in_date'])) $data['move_in_date'] = date('Y-m-d', strtotime($data['move_in_date']));

  if($form){
    $stmt = mysqli_prepare($conn,"UPDATE tenant_forms SET photo_path=?, agreement_pdf_path=?, house_rent_amount=?, gate_key_count=?, father_name=?, mother_name=?, dob=?, marital_status=?, spouse_name=?, religion=?, occupation=?, education=?, nid_no=?, passport_no=?, driving_license_no=?, mobile=?, present_address=?, permanent_address=?, village=?, post_office=?, police_station=?, district=?, current_flat_no=?, move_in_date=?, previous_address=?, employer_name=?, employer_address=?, emergency_name=?, emergency_relation=?, emergency_mobile=?, emergency_address=? WHERE company_id=? AND tenant_id=?");
    mysqli_stmt_bind_param($stmt,"ssddssssssssssssssssssssssssssii",
      $photo_path,
      $agreement_pdf_path,
      $data['house_rent_amount'],
      $data['gate_key_count'],
      $data['father_name'],$data['mother_name'],$data['dob'],$data['marital_status'],$data['spouse_name'],
      $data['religion'],$data['occupation'],$data['education'],$data['nid_no'],$data['passport_no'],$data['driving_license_no'],
      $data['mobile'],$data['present_address'],$data['permanent_address'],$data['village'],$data['post_office'],$data['police_station'],$data['district'],
      $data['current_flat_no'],$data['move_in_date'],$data['previous_address'],$data['employer_name'],$data['employer_address'],
      $data['emergency_name'],$data['emergency_relation'],$data['emergency_mobile'],$data['emergency_address'],
      $cid,$tenant_id
    );
    mysqli_stmt_execute($stmt);
  } else {
    $stmt = mysqli_prepare($conn,"INSERT INTO tenant_forms(company_id,tenant_id,photo_path,agreement_pdf_path,house_rent_amount,gate_key_count,father_name,mother_name,dob,marital_status,spouse_name,religion,occupation,education,nid_no,passport_no,driving_license_no,mobile,present_address,permanent_address,village,post_office,police_station,district,current_flat_no,move_in_date,previous_address,employer_name,employer_address,emergency_name,emergency_relation,emergency_mobile,emergency_address) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt,"iissddssssssssssssssssssssssssssss",
      $cid,$tenant_id,$photo_path,
      $agreement_pdf_path,
      $data['house_rent_amount'],
      $data['gate_key_count'],
      $data['father_name'],$data['mother_name'],$data['dob'],$data['marital_status'],$data['spouse_name'],
      $data['religion'],$data['occupation'],$data['education'],$data['nid_no'],$data['passport_no'],$data['driving_license_no'],
      $data['mobile'],$data['present_address'],$data['permanent_address'],$data['village'],$data['post_office'],$data['police_station'],$data['district'],
      $data['current_flat_no'],$data['move_in_date'],$data['previous_address'],$data['employer_name'],$data['employer_address'],
      $data['emergency_name'],$data['emergency_relation'],$data['emergency_mobile'],$data['emergency_address']
    );
    mysqli_stmt_execute($stmt);
  }

  header("Location: form.php?tenant_id=".$tenant_id);
  exit;
}

$form = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM tenant_forms WHERE company_id=$cid AND tenant_id=$tenant_id LIMIT 1"));
$form_id = $form['id'] ?? 0;

if(isset($_POST['add_member'])){
  csrf_check();
  if(!$form_id) die("Save form first");
  $member_name = trim($_POST['member_name'] ?? '');
  if($member_name==='') die("Member name required");
  $dob = trim($_POST['member_dob'] ?? '');
  $dob = $dob ? date('Y-m-d', strtotime($dob)) : null;
  $relation = trim($_POST['member_relation'] ?? '');
  $occupation = trim($_POST['member_occupation'] ?? '');
  $mobile = trim($_POST['member_mobile'] ?? '');
  $nid = trim($_POST['member_nid'] ?? '');
  $stmt = mysqli_prepare($conn,"INSERT INTO tenant_family_members(company_id,tenant_form_id,member_name,dob,relation,occupation,mobile,nid_birth_no) VALUES(?,?,?,?,?,?,?,?)");
  mysqli_stmt_bind_param($stmt,"iissssss",$cid,$form_id,$member_name,$dob,$relation,$occupation,$mobile,$nid);
  mysqli_stmt_execute($stmt);
  header("Location: form.php?tenant_id=".$tenant_id); exit;
}

if(isset($_GET['del_member'])){
  $mid = (int)$_GET['del_member'];
  mysqli_query($conn,"DELETE FROM tenant_family_members WHERE id=$mid AND company_id=$cid");
  header("Location: form.php?tenant_id=".$tenant_id); exit;
}

$members = ($form_id) ? mysqli_query($conn,"SELECT * FROM tenant_family_members WHERE company_id=$cid AND tenant_form_id=$form_id ORDER BY id ASC") : null;

render_header("ভাড়াটিয়া তথ্য ফরম"); render_nav();
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  .tenant-form-wrap .card {
    border: 0;
    box-shadow: 0 0.35rem 1.25rem rgba(15, 23, 42, .08);
  }
  .tenant-form-wrap .section-title {
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: .75rem;
    color: #1f2937;
  }
  .tenant-form-wrap label {
    font-weight: 600;
    color: #374151;
    margin-bottom: .35rem;
  }
</style>
<div class="container tenant-form-wrap">
  <div class="card p-3 p-md-4 mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div>
        <h2 style="margin:0">ভাড়াটিয়া তথ্য ফরম</h2>
        <p class="small" style="margin:0">Tenant: <b><?php echo e($ten['name']); ?></b> (ID: <?php echo e($tenant_id); ?>)</p>
      </div>
      <div>
        <?php if($form_id){ ?>
          <a class="btn btn-outline-secondary btn-sm" href="form_print.php?tenant_id=<?php echo e($tenant_id); ?>" target="_blank">Print</a>
        <?php } ?>
      </div>
    </div>
  </div>

  <form class="card p-3 p-md-4 mb-4" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">

    <div class="grid" style="grid-template-columns: 1fr 1fr;">
      <div>
        <label>ভাড়াটিয়ার ছবি</label>
        <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp">
        <label style="margin-top:10px;">Agreement PDF Upload</label>
        <input type="file" name="agreement_pdf" accept="application/pdf">
        <?php if(!empty($form['agreement_pdf_path'])){ ?>
          <div class="small">Agreement: <a target="_blank" href="../../<?php echo e($form['agreement_pdf_path']); ?>">View PDF</a></div>
        <?php } ?>
        <?php if(!empty($form['photo_path'])){ ?>
          <div class="small">Saved: <?php echo e($form['photo_path']); ?></div>
          <img src="../../<?php echo e($form['photo_path']); ?>" alt="photo" style="max-width:120px;border-radius:10px;margin-top:8px">
        <?php } ?>
      </div>
      <div>
        <label>মোবাইল নম্বর</label>
        <input name="mobile" value="<?php echo e(v('mobile',$ten['phone'] ?? '')); ?>">
        <div class="small" style="margin-top:8px;">বাসার ধরা (মাসিক ভাড়া)</div>
        <input name="house_rent_amount" placeholder="e.g. 12000" value="<?php echo e(v('house_rent_amount')); ?>">
        <div class="small" style="margin-top:8px;">গেটের চাবি কয়টা দেওয়া হয়েছে</div>
        <input name="gate_key_count" placeholder="e.g. 2" value="<?php echo e(v('gate_key_count')); ?>">
      </div>
    </div>

    <div class="grid" style="grid-template-columns: 1fr 1fr;">
      <div><label>পিতার নাম</label><input name="father_name" value="<?php echo e(v('father_name')); ?>"></div>
      <div><label>মাতার নাম</label><input name="mother_name" value="<?php echo e(v('mother_name')); ?>"></div>
      <div><label>জন্ম তারিখ</label><input type="date" name="dob" value="<?php echo e(v('dob')); ?>"></div>
      <div>
        <label>বৈবাহিক অবস্থা</label>
        <?php $ms = v('marital_status'); ?>
        <select name="marital_status">
          <option value="" <?php echo $ms==''?'selected':''; ?>>--</option>
          <option value="unmarried" <?php echo $ms==='unmarried'?'selected':''; ?>>অবিবাহিত</option>
          <option value="married" <?php echo $ms==='married'?'selected':''; ?>>বিবাহিত</option>
          <option value="divorced" <?php echo $ms==='divorced'?'selected':''; ?>>তালাকপ্রাপ্ত</option>
          <option value="widow" <?php echo $ms==='widow'?'selected':''; ?>>বিধবা/বিপত্নীক</option>
        </select>
      </div>
      <div><label>স্বামী/স্ত্রীর নাম</label><input name="spouse_name" value="<?php echo e(v('spouse_name')); ?>"></div>
      <div><label>ধর্ম</label><input name="religion" value="<?php echo e(v('religion')); ?>"></div>
      <div><label>পেশা</label><input name="occupation" value="<?php echo e(v('occupation')); ?>"></div>
      <div><label>শিক্ষাগত যোগ্যতা</label><input name="education" value="<?php echo e(v('education')); ?>"></div>
      <div><label>জাতীয় পরিচয়পত্র নম্বর (NID)</label><input name="nid_no" value="<?php echo e(v('nid_no')); ?>"></div>
      <div><label>পাসপোর্ট নম্বর</label><input name="passport_no" value="<?php echo e(v('passport_no')); ?>"></div>
      <div><label>ড্রাইভিং লাইসেন্স নম্বর</label><input name="driving_license_no" value="<?php echo e(v('driving_license_no')); ?>"></div>
    </div>

    <label>বর্তমান ঠিকানা</label>
    <textarea name="present_address" rows="2"><?php echo e(v('present_address')); ?></textarea>

    <label>স্থায়ী ঠিকানা</label>
    <textarea name="permanent_address" rows="2"><?php echo e(v('permanent_address')); ?></textarea>

    <div class="grid" style="grid-template-columns: 1fr 1fr 1fr 1fr;">
      <div><label>গ্রাম</label><input name="village" value="<?php echo e(v('village')); ?>"></div>
      <div><label>ডাকঘর</label><input name="post_office" value="<?php echo e(v('post_office')); ?>"></div>
      <div><label>থানা</label><input name="police_station" value="<?php echo e(v('police_station')); ?>"></div>
      <div><label>জেলা</label><input name="district" value="<?php echo e(v('district')); ?>"></div>
    </div>

    <div class="grid" style="grid-template-columns: 1fr 1fr;">
      <div><label>বর্তমান বাসা/ফ্ল্যাট নম্বর</label><input name="current_flat_no" value="<?php echo e(v('current_flat_no')); ?>"></div>
      <div><label>ফ্ল্যাটে ওঠার তারিখ</label><input type="date" name="move_in_date" value="<?php echo e(v('move_in_date')); ?>"></div>
    </div>

    <label>পূর্ববর্তী ঠিকানা</label>
    <textarea name="previous_address" rows="2"><?php echo e(v('previous_address')); ?></textarea>

    <div class="grid" style="grid-template-columns: 1fr 1fr;">
      <div><label>কর্মস্থলের নাম</label><input name="employer_name" value="<?php echo e(v('employer_name')); ?>"></div>
      <div><label>কর্মস্থলের ঠিকানা</label><textarea name="employer_address" rows="2"><?php echo e(v('employer_address')); ?></textarea></div>
    </div>

    <h3 class="section-title mt-4">জরুরি যোগাযোগ</h3>
    <div class="grid" style="grid-template-columns: 1fr 1fr 1fr;">
      <div><label>নাম</label><input name="emergency_name" value="<?php echo e(v('emergency_name')); ?>"></div>
      <div><label>সম্পর্ক</label><input name="emergency_relation" value="<?php echo e(v('emergency_relation')); ?>"></div>
      <div><label>মোবাইল</label><input name="emergency_mobile" value="<?php echo e(v('emergency_mobile')); ?>"></div>
    </div>
    <label>ঠিকানা</label>
    <textarea name="emergency_address" rows="2"><?php echo e(v('emergency_address')); ?></textarea>

    <div class="mt-3">
      <button class="btn btn-primary px-4" name="save" type="submit">Save Form</button>
    </div>
  </form>

  <div class="card p-3 p-md-4">
    <h3 class="section-title">পরিবার/মেস সদস্যদের বিবরণ</h3>
    <?php if(!$form_id){ ?><p class="small">সদস্য যোগ করতে আগে Form Save করুন।</p><?php } ?>

    <form method="post" class="grid" style="grid-template-columns: 1.2fr .8fr .8fr 1fr .8fr 1fr; gap:10px; align-items:end;">
      <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
      <div><label>নাম</label><input name="member_name" <?php echo $form_id?'':'disabled'; ?>></div>
      <div><label>জন্ম তারিখ</label><input type="date" name="member_dob" <?php echo $form_id?'':'disabled'; ?>></div>
      <div><label>সম্পর্ক</label><input name="member_relation" <?php echo $form_id?'':'disabled'; ?>></div>
      <div><label>পেশা</label><input name="member_occupation" <?php echo $form_id?'':'disabled'; ?>></div>
      <div><label>মোবাইল</label><input name="member_mobile" <?php echo $form_id?'':'disabled'; ?>></div>
      <div><label>NID/জন্মনিবন্ধন</label><input name="member_nid" <?php echo $form_id?'':'disabled'; ?>></div>
      <div style="grid-column: 1 / -1;">
        <button class="btn btn-outline-primary" name="add_member" type="submit" <?php echo $form_id?'':'disabled'; ?>>Add Member</button>
      </div>
    </form>

    <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle mt-3">
      <tr><th>ক্রম</th><th>নাম</th><th>জন্ম</th><th>সম্পর্ক</th><th>পেশা</th><th>মোবাইল</th><th>NID/জন্ম</th><th>Action</th></tr>
      <?php $i=1; if($members){ while($m=mysqli_fetch_assoc($members)){ ?>
        <tr>
          <td><?php echo $i++; ?></td>
          <td><?php echo e($m['member_name']); ?></td>
          <td><?php echo e($m['dob']); ?></td>
          <td><?php echo e($m['relation']); ?></td>
          <td><?php echo e($m['occupation']); ?></td>
          <td><?php echo e($m['mobile']); ?></td>
          <td><?php echo e($m['nid_birth_no']); ?></td>
          <td><a class="btn btn-sm btn-outline-danger" href="form.php?tenant_id=<?php echo e($tenant_id); ?>&del_member=<?php echo e($m['id']); ?>" onclick="return confirm('Delete?')">Delete</a></td>
        </tr>
      <?php } } ?>
    </table>
    </div>
  </div>
</div>
<script>
  document.querySelectorAll('input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]), select, textarea').forEach(function(el){
    el.classList.add('form-control');
  });
  document.querySelectorAll('input[type="file"]').forEach(function(el){
    el.classList.add('form-control');
  });
</script>
<?php render_footer(); ?>
