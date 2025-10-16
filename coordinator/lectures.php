<?php
require __DIR__ . '/../includes/db.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') { header('Location: ../login.php'); exit; }

// fetch lectures with course info
$stmt = $pdo->query('SELECT l.*, c.course_code, c.course_name, u.name as lecturer_name FROM lectures l JOIN courses c ON l.course_id = c.course_id LEFT JOIN users u ON c.lecturer_id = u.user_id ORDER BY l.date_time DESC');
$items = $stmt->fetchAll();

// compute statuses relative to now
foreach ($items as &$it) {
    $dt = new DateTime($it['date_time']);
    $now = new DateTime();
    $end = clone $dt; $end->modify('+2 hours'); // assume 2-hour lectures
    if ($now < $dt) $it['status'] = 'upcoming';
    elseif ($now >= $dt && $now <= $end) $it['status'] = 'ongoing';
    else $it['status'] = 'completed';
}
unset($it);
require __DIR__ . '/../includes/header.php';
?>
<main>
<h1>Lectures</h1>
<p><a href="../dashboard.php">Back to Dashboard</a></p>
<p><a href="create_lecture.php">Schedule Lecture</a></p>
<table border="1" cellpadding="6">
<tr><th>Course</th><th>Lecturer</th><th>Room</th><th>Date & Time</th><th>Status</th><th>Actions</th></tr>
<?php foreach ($items as $it): ?>
    <tr>
        <td><?php echo htmlspecialchars($it['course_code'].' - '.$it['course_name']); ?></td>
        <td><?php echo htmlspecialchars($it['lecturer_name'] ?? 'Unassigned'); ?></td>
        <td><?php echo htmlspecialchars($it['room']); ?></td>
        <td><?php echo htmlspecialchars($it['date_time']); ?></td>
        <td><?php echo htmlspecialchars($it['status']); ?></td>
        <td><a href="edit_lecture.php?id=<?php echo $it['lecture_id']; ?>">Edit</a> | <a href="delete_lecture.php?id=<?php echo $it['lecture_id']; ?>" onclick="return confirm('Delete?')">Delete</a></td>
    </tr>
<?php endforeach; ?>
</table>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
