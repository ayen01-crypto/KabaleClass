<?php
require __DIR__ . '/../includes/db.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') { header('Location: ../login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
$del = $pdo->prepare('DELETE FROM lectures WHERE lecture_id = ?');
$del->execute([$id]);
header('Location: lectures.php'); exit;
