<?php
require __DIR__ . '/../includes/db.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'lecturer') { header('Location: ../login.php'); exit; }
$user = $_SESSION['user'];

// List courses assigned to this lecturer
$courses = $pdo->prepare('SELECT course_id,course_code,course_name FROM courses WHERE lecturer_id = ?');
$courses->execute([$user['id']]);
$courses = $courses->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<main>
  <h1>Attendance - Lecturer View</h1>
  <p><?php echo htmlspecialchars($user['name']); ?></p>
  <?php if (!$courses) { ?>
    <div class="dynamic-card">You have no assigned courses.</div>
  <?php } else { ?>
    <?php foreach ($courses as $c): ?>
      <section class="dynamic-card" style="margin-bottom:1rem">
        <h3><?php echo htmlspecialchars($c['course_code'].' - '.$c['course_name']); ?></h3>
        <?php
          $st = $pdo->prepare('SELECT l.* FROM lectures l WHERE l.course_id = ? ORDER BY l.date_time DESC');
          $st->execute([$c['course_id']]);
          $lects = $st->fetchAll();
        ?>
        <?php if (!$lects) { echo '<div>No lectures scheduled.</div>'; } else { ?>
          <ul>
          <?php foreach ($lects as $l): ?>
            <li>
              <?php echo htmlspecialchars($l['date_time']).' in '.$l['room']; ?> — <a href="view_lecture.php?id=<?php echo $l['lecture_id']; ?>">View attendance</a>
            </li>
          <?php endforeach; ?>
          </ul>
        <?php } ?>
      </section>
    <?php endforeach; ?>
  <?php } ?>
  <p><a href="../dashboard.php">Back</a></p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
