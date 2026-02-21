<?php
$db_host="localhost";
$db_user="root";
$db_pass="";
$db_name="enterprise_v4_saas";

$conn=mysqli_connect($db_host,$db_user,$db_pass,$db_name);
if(!$conn){ die("DB Connection Failed: ".mysqli_connect_error()); }
mysqli_set_charset($conn,'utf8mb4');
if (session_status() === PHP_SESSION_NONE) {
  // Session hardening + longer lifetime (24 hours)
  ini_set('session.gc_maxlifetime', 86400);
  ini_set('session.cookie_lifetime', 86400);
  ini_set('session.use_only_cookies', 1);
  ini_set('session.cookie_httponly', 1);

  $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['SERVER_PORT'] ?? '') == 443);
  if (PHP_VERSION_ID >= 70300) {
    session_set_cookie_params([
      'lifetime' => 86400,
      'path' => '/',
      'secure' => $isHttps,
      'httponly' => true,
      'samesite' => 'Lax'
    ]);
  } else {
    // For older PHP versions (no array support)
    session_set_cookie_params(86400, '/; samesite=Lax', '', $isHttps, true);
  }

  session_start();
}
?>