<?php
function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function redirect($p){ header("Location: ".$p); exit(); }
function require_login(){ if(!isset($_SESSION['user_id'])) redirect("../auth/login.php"); }
function require_superadmin(){ if(!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '')!=='superadmin'){ die("Access denied"); } }
function require_role($roles=[]){ $r=$_SESSION['role'] ?? ''; if(!in_array($r,$roles)){ die("Access denied"); } }
function company_id(){ return (int)($_SESSION['company_id'] ?? 0); }

function csrf_token(){
    if(empty($_SESSION['csrf'])){ $_SESSION['csrf']=bin2hex(random_bytes(16)); }
    return $_SESSION['csrf'];
}
function csrf_check(){
    $t = $_POST['csrf'] ?? '';
    if(empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'],$t)){
        die("CSRF validation failed");
    }
}


function send_email($to, $subject, $html){
    // Basic mail() sender. For SMTP/PHPMailer, integrate later.
    if(!defined('MAIL_FROM')){ @include(__DIR__."/../config/mail.php"); }
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: ".(defined('MAIL_FROM_NAME')?MAIL_FROM_NAME:'App')." <".(defined('MAIL_FROM')?MAIL_FROM:'no-reply@localhost').">\r\n";
    return @mail($to, $subject, $html, $headers);
}
?>
