<?php
require __DIR__ . '/../includes/db.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'student') { header('Location: ../login.php'); exit; }
$user = $_SESSION['user'];

// Fetch ongoing lectures (within 2 hours window)
$stmt = $pdo->prepare("SELECT l.*, c.course_code, c.course_name FROM lectures l JOIN courses c ON l.course_id = c.course_id WHERE l.date_time <= DATE_ADD(NOW(), INTERVAL 10 MINUTE) AND l.date_time >= DATE_SUB(NOW(), INTERVAL 2 HOUR) ORDER BY l.date_time DESC");
$stmt->execute();
$ongoing = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<main>
  <h1>Mark Attendance</h1>
  <p>Student: <?php echo htmlspecialchars($user['name']); ?></p>
  <?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] === 'ok') echo '<div style="color:green">Attendance marked.</div>'; elseif ($_GET['msg']==='already') echo '<div style="color:orange">You already marked attendance for this lecture.</div>'; else echo '<div style="color:red">An error occurred.</div>'; ?>
  <?php endif; ?>
  <?php if (!$ongoing): ?>
    <div class="dynamic-card">There are no ongoing lectures right now.</div>
  <?php else: ?>
    <div class="live-list">
      <?php foreach ($ongoing as $lec): ?>
        <div class="dynamic-card">
          <strong><?php echo htmlspecialchars($lec['course_code'].' - '.$lec['course_name']); ?></strong>
          <div><?php echo htmlspecialchars($lec['date_time']); ?> — Room: <?php echo htmlspecialchars($lec['room']); ?></div>
          <form method="post" action="../api/mark_attendance.php">
            <input type="hidden" name="lecture_id" value="<?php echo $lec['lecture_id']; ?>">
            <button type="submit">Mark Attendance</button>
          </form>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <p><a href="../dashboard.php">Back</a></p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
