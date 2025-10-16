<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/mailer.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') { header('Location: ../login.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $message = trim($_POST['message'] ?? '');
  $target_course = $_POST['target_course'] ?: null;
  if ($title === '' || $message === '') $errors[] = 'Title and message are required.';
  if (!$errors) {
    $ins = $pdo->prepare('INSERT INTO announcements (title,message,coordinator_id,target_course_id) VALUES (?,?,?,?)');
    $ins->execute([$title,$message,$_SESSION['user']['id'],$target_course]);

    $subject = '[KabaleClass] ' . $title;
    $body = nl2br(htmlspecialchars($message)) . '<br><br>Best regards,<br>Coordinator';
    $stmtNotif = $pdo->prepare('INSERT INTO notifications (recipient_email,subject,body,sent_at) VALUES (?,?,?,NOW())');

    if ($target_course) {
      // notify enrolled students only
      $q = $pdo->prepare('SELECT u.email FROM course_enrollments e JOIN users u ON e.student_id = u.user_id WHERE e.course_id = ?');
      $q->execute([$target_course]);
      $users = $q->fetchAll();
    } else {
      // notify all users
      $users = $pdo->query("SELECT email,name FROM users WHERE email LIKE '%@kab.ac.ug'")->fetchAll();
    }
    foreach ($users as $u) {
      $email = $u['email'];
      $ok = send_mail($email, $subject, $body);
      $stmtNotif->execute([$email,$subject,$message]);
    }
    header('Location: announcements.php?ok=1'); exit;
  }
}

$anns = $pdo->query('SELECT a.*, u.name as coordinator_name FROM announcements a JOIN users u ON a.coordinator_id = u.user_id ORDER BY a.date_posted DESC')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<main>
  <h1>Announcements</h1>
  <?php if ($errors) foreach ($errors as $e) echo '<div style="color:red">'.htmlspecialchars($e).'</div>'; ?>
  <?php if (isset($_GET['ok'])) echo '<div style="color:green">Announcement posted and emails queued/sent.</div>'; ?>
  <form method="post">
    <label>Title: <input name="title" required></label>
    <label>Message: <textarea name="message" rows="6" required></textarea></label>
    <label>Target Course: <select name="target_course">
      <option value="">All</option>
      <?php $courses = $pdo->query('SELECT course_id,course_code,course_name FROM courses ORDER BY course_code')->fetchAll(); foreach ($courses as $c): ?>
        <option value="<?php echo $c['course_id']; ?>"><?php echo htmlspecialchars($c['course_code'].' - '.$c['course_name']); ?></option>
      <?php endforeach; ?>
    </select></label>
    <button type="submit">Post Announcement</button>
  </form>
  <hr>
  <h2>Recent Announcements</h2>
  <?php foreach ($anns as $a): ?>
    <section class="dynamic-card" style="margin-bottom:1rem">
      <h3><?php echo htmlspecialchars($a['title']); ?></h3>
      <div style="color:#666;font-size:0.9rem">Posted by <?php echo htmlspecialchars($a['coordinator_name']); ?> on <?php echo htmlspecialchars($a['date_posted']); ?></div>
      <p><?php echo nl2br(htmlspecialchars($a['message'])); ?></p>
    </section>
  <?php endforeach; ?>
  <p><a href="../dashboard.php">Back</a></p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
