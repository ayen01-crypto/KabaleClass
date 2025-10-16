<?php
require __DIR__ . '/../includes/db.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'lecturer') { header('Location: ../login.php'); exit; }
$user = $_SESSION['user'];
$id = intval($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT l.*, c.course_code, c.course_name, c.lecturer_id FROM lectures l JOIN courses c ON l.course_id = c.course_id WHERE l.lecture_id = ?');
$stmt->execute([$id]);
$lec = $stmt->fetch();
if (!$lec) { echo 'Not found'; exit; }
if ($lec['lecturer_id'] != $user['id']) { echo 'Unauthorized'; exit; }

$att = $pdo->prepare('SELECT a.date_marked, u.name, u.email FROM attendance a JOIN users u ON a.student_id = u.user_id WHERE a.lecture_id = ? ORDER BY a.date_marked ASC');
$att->execute([$id]);
$rows = $att->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<main>
  <h1>Attendance for <?php echo htmlspecialchars($lec['course_code'].' - '.$lec['course_name']); ?></h1>
  <p>Lecture at: <?php echo htmlspecialchars($lec['date_time']); ?> — Room: <?php echo htmlspecialchars($lec['room']); ?></p>
  <?php if (!$rows) { echo '<div class="dynamic-card">No attendance records yet.</div>'; } else { ?>
    <table border="1" cellpadding="6">
      <tr><th>Student</th><th>Email</th><th>Marked at</th></tr>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?php echo htmlspecialchars($r['name']); ?></td>
          <td><?php echo htmlspecialchars($r['email']); ?></td>
          <td><?php echo htmlspecialchars($r['date_marked']); ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php } ?>
  <p><a href="attendance.php">Back</a></p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
