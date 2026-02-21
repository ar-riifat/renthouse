<?php
include("../../config/db.php");
header("Content-Type: application/json");
$token=$_SERVER['HTTP_AUTHORIZATION'] ?? '';
$token=str_replace('Bearer ','',$token);
$q=mysqli_query($conn,"SELECT t.user_id,u.company_id FROM api_tokens t LEFT JOIN users u ON u.id=t.user_id WHERE t.token='$token' AND t.expires_at>NOW() LIMIT 1");
$auth=mysqli_fetch_assoc($q);
if(!$auth){ http_response_code(401); echo json_encode(['error'=>'unauthorized']); exit(); }
$cid=(int)$auth['company_id'];
$res=mysqli_query($conn,"SELECT id,name,phone,email FROM tenants WHERE company_id=$cid ORDER BY id DESC");
$data=[];
while($r=mysqli_fetch_assoc($res)){ $data[]=$r; }
echo json_encode($data);
?>