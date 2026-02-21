<?php
include_once(__DIR__."/../../config/payment.php");

function sslc_creds(){
  if(PAYMENT_MODE==='live'){
    return [SSLC_STORE_ID_LIVE, SSLC_STORE_PASS_LIVE, "https://securepay.sslcommerz.com"];
  }
  return [SSLC_STORE_ID, SSLC_STORE_PASS, "https://sandbox.sslcommerz.com"];
}

function sslc_init($post_data){
  list($store_id,$store_pass,$host)=sslc_creds();
  $url = $host."/gwprocess/v4/api.php";

  $post_data['store_id'] = $store_id;
  $post_data['store_passwd'] = $store_pass;

  $handle = curl_init();
  curl_setopt($handle, CURLOPT_URL, $url );
  curl_setopt($handle, CURLOPT_TIMEOUT, 30);
  curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 30);
  curl_setopt($handle, CURLOPT_POST, 1 );
  curl_setopt($handle, CURLOPT_POSTFIELDS, $post_data );
  curl_setopt($handle, CURLOPT_RETURNTRANSFER, true );
  curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, false);
  curl_setopt($handle, CURLOPT_SSL_VERIFYHOST, false);

  $content = curl_exec($handle);
  $code = curl_getinfo($handle, CURLINFO_HTTP_CODE);
  curl_close($handle);

  if($code!=200 || !$content){ return null; }
  $json = json_decode($content, true);
  return $json;
}
?>
