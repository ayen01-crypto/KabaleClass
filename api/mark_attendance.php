<?php
require __DIR__ . '/../includes/db.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'student') {
    http_response_code(403); echo "Forbidden"; exit;
}
$student_id = $_SESSION['user']['id'];
$lecture_id = intval($_POST['lecture_id'] ?? 0);
if (!$lecture_id) { http_response_code(400); echo "Missing lecture_id"; exit; }

try {
    // check duplicate
    $chk = $pdo->prepare('SELECT attendance_id FROM attendance WHERE student_id = ? AND lecture_id = ?');
    $chk->execute([$student_id,$lecture_id]);
    if ($chk->fetch()) {
        // already marked
        header('Location: ../student/attendance.php?msg=already'); exit;
    }
    $ins = $pdo->prepare('INSERT INTO attendance (student_id,lecture_id) VALUES (?,?)');
    $ins->execute([$student_id,$lecture_id]);
    header('Location: ../student/attendance.php?msg=ok'); exit;
} catch (Exception $e) {
    header('Location: ../student/attendance.php?msg=err'); exit;
}
