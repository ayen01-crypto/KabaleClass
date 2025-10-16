<?php
require __DIR__ . '/../includes/db.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') { header('Location: ../login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
$course_id = intval($_GET['course_id'] ?? 0);
$del = $pdo->prepare('DELETE FROM course_enrollments WHERE enrollment_id = ?');
$del->execute([$id]);
header('Location: manage_enrollments.php?course_id='.$course_id); exit;
