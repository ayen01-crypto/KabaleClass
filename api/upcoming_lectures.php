<?php
require __DIR__ . '/../includes/db.php';
// return next 5 lectures
header('Content-Type: application/json');
$stmt = $pdo->prepare('SELECT l.*, c.course_code, c.course_name, c.semester, c.lecturer_id, u.name as lecturer_name FROM lectures l JOIN courses c ON l.course_id = c.course_id LEFT JOIN users u ON c.lecturer_id = u.user_id WHERE l.date_time >= CURRENT_TIMESTAMP ORDER BY l.date_time ASC LIMIT 5');
$stmt->execute();
$items = $stmt->fetchAll();
// compute status like in UI
foreach ($items as &$it) {
    $dt = new DateTime($it['date_time']);
    $now = new DateTime();
    $end = clone $dt; $end->modify('+2 hours');
    if ($now < $dt) $it['status'] = 'upcoming';
    elseif ($now >= $dt && $now <= $end) $it['status'] = 'ongoing';
    else $it['status'] = 'completed';
}
unset($it);
echo json_encode($items);
