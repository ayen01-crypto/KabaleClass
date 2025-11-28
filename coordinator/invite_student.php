<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/mailer.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') { header('Location: ../login.php'); exit; }

$email = trim($_POST['email'] ?? '');
$course_id = intval($_POST['course_id'] ?? 0);
if (!$email || !$course_id) { header('Location: manage_enrollments.php?course_id='.$course_id.'&msg=err'); exit; }

// create token
try {
    $token = bin2hex(random_bytes(16));
} catch (Exception $e) {
    $token = bin2hex(openssl_random_pseudo_bytes(16));
}
$expires = date('Y-m-d H:i:s', strtotime('+7 days'));
$ins = $pdo->prepare('INSERT INTO invites (email,course_id,token,expires_at,sent_at) VALUES (?,?,?,?,CURRENT_TIMESTAMP)');
$ins->execute([$email,$course_id,$token,$expires]);

// build a register URL with the token
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$link = $scheme.'://'.$host.$base.'/register.php?invite='.urlencode($token);

$subject = '[KabaleClass] Invitation to enroll in course';
$body = "Dear Student,<br><br>You have been invited to enroll in a course. Click the link to register and auto-enroll:<br><a href=\"{$link}\">{$link}</a><br><br>This invitation expires on {$expires}.";
send_mail($email,$subject,$body);
header('Location: manage_enrollments.php?course_id='.$course_id.'&msg=invited'); exit;
