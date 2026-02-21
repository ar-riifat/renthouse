<?php
include("../../config/db.php"); include("../../config/app.php"); include("../../core/token.php");
header("Content-Type: application/json");
$input=json_decode(file_get_contents("php://input"), true);
$email=mysqli_real_escape_string($conn,$input['email'] ?? '');
$password=$input['password'] ?? '';
$res=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND status='active' LIMIT 1");
$u=mysqli_fetch_assoc($res);
if($u && password_verify($password,$u['password'])){
  $token=make_token();
  $exp=time()+TOKEN_TTL_SECONDS;
  $uid=(int)$u['id'];
  mysqli_query($conn,"INSERT INTO api_tokens(user_id,token,expires_at) VALUES($uid,'$token',FROM_UNIXTIME($exp))");
  echo json_encode(['status'=>'success','token'=>$token,'company_id'=>(int)($u['company_id']??0),'role'=>$u['role']]);
} else { http_response_code(401); echo json_encode(['status'=>'failed']); }
?>