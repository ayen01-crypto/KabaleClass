<?php
require __DIR__ . '/../includes/db.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') { header('Location: ../login.php'); exit; }

// fetch courses
$stmt = $pdo->query('SELECT c.*, u.name as lecturer_name FROM courses c LEFT JOIN users u ON c.lecturer_id = u.user_id ORDER BY c.course_code');
$courses = $stmt->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<main>
<h1>Manage Courses</h1>
<p><a href="../dashboard.php">Back to Dashboard</a></p>
<p><a href="create_course.php">Create new course</a></p>
<table border="1" cellpadding="6">
<tr><th>Code</th><th>Title</th><th>Lecturer</th><th>Semester</th><th>Actions</th></tr>
<?php foreach ($courses as $c): ?>
    <tr>
        <td><?php echo htmlspecialchars($c['course_code']); ?></td>
        <td><?php echo htmlspecialchars($c['course_name']); ?></td>
        <td><?php echo htmlspecialchars($c['lecturer_name'] ?? 'Unassigned'); ?></td>
        <td><?php echo htmlspecialchars($c['semester']); ?></td>
        <td><a href="edit_course.php?id=<?php echo $c['course_id']; ?>">Edit</a> | <a href="delete_course.php?id=<?php echo $c['course_id']; ?>" onclick="return confirm('Delete?')">Delete</a></td>
    </tr>
<?php endforeach; ?>
</table>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
