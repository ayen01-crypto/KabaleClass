<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/EmailService.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') { header('Location: ../login.php'); exit; }

$config = require __DIR__ . '/../config.php';
$emailService = new EmailService($pdo, $config);

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $message = trim($_POST['message'] ?? '');
  $target_programme = $_POST['target_programme'] ?: null;
  if ($title === '' || $message === '') $errors[] = 'Title and message are required.';
  if (!$errors) {
    $ins = $pdo->prepare('INSERT INTO announcements (title,message,coordinator_id,target_programme_id) VALUES (?,?,?,?)');
    $ins->execute([$title,$message,$_SESSION['user']['id'],$target_programme]);

    // Get recipients based on programme
    if ($target_programme) {
      // Send to students in this programme
      $q = $pdo->prepare('SELECT u.email, u.name FROM users u WHERE u.role = "student" AND u.programme_id = ?');
      $q->execute([$target_programme]);
    } else {
      // Send to all students
      $q = $pdo->query("SELECT u.email, u.name FROM users u WHERE u.role = 'student'");
    }
    $users = $q->fetchAll();
    
    // Get coordinator name
    $coord = $pdo->prepare('SELECT name FROM users WHERE user_id = ?');
    $coord->execute([$_SESSION['user']['id']]);
    $coord_info = $coord->fetch();
    
    foreach ($users as $u) {
      $emailService->sendAnnouncementEmail($u['email'], $title, $message, $coord_info['name']);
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
    <label>Target Programme/Class: <select name="target_programme">
      <option value="">All Students</option>
      <?php $programmes = $pdo->query('SELECT programme_id, course_code, course_name FROM programmes ORDER BY course_code')->fetchAll(); foreach ($programmes as $p): ?>
        <option value="<?php echo $p['programme_id']; ?>"><?php echo htmlspecialchars($p['course_code'].' - '.$p['course_name']); ?></option>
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
