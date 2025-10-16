<?php
// Simple mailer wrapper. Tries PHPMailer if available, otherwise uses mail().
function send_mail($to, $subject, $body, $from=null) {
    $from = $from ?: 'no-reply@kab.ac.ug';
    // Try PHPMailer
    if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
        require_once __DIR__ . '/../vendor/autoload.php';
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        try {
            $cfg = require __DIR__ . '/../config.php';
            $smtp = $cfg['smtp'] ?? null;
            if ($smtp) {
                $mail->isSMTP();
                $mail->Host = $smtp['host'];
                $mail->SMTPAuth = true;
                $mail->Username = $smtp['username'];
                $mail->Password = $smtp['password'];
                $mail->SMTPSecure = $smtp['secure'] ?? 'tls';
                $mail->Port = $smtp['port'] ?? 587;
            }
            $mail->setFrom($smtp['username'] ?? $from, 'KabaleClass');
            $mail->addAddress($to);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->isHTML(true);
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log('PHPMailer error: ' . $e->getMessage());
            // fallback
        }
    }
    // fallback to PHP mail
    $headers = "From: ". $from ."\r\n" . "MIME-Version: 1.0\r\n" . "Content-type: text/html; charset=UTF-8\r\n";
    return mail($to, $subject, $body, $headers);
}
