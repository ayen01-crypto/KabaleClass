<?php
require __DIR__ . '/../includes/db.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') { header('Location: ../login.php'); exit; }

// fetch courses
$courses = $pdo->query('SELECT course_id,course_code,course_name FROM courses ORDER BY course_code')->fetchAll();

$selected = intval($_GET['course_id'] ?? ($courses[0]['course_id'] ?? 0));

// fetch enrollments for selected course
$stmt = $pdo->prepare('SELECT e.enrollment_id,u.user_id,u.name,u.email,e.enrolled_at FROM course_enrollments e JOIN users u ON e.student_id = u.user_id WHERE e.course_id = ?');
$stmt->execute([$selected]);
$enrolls = $stmt->fetchAll();

// handle enroll by email
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);
    $user = $pdo->prepare('SELECT user_id FROM users WHERE email = ?'); $user->execute([$email]); $u = $user->fetch();
    if (!$u) { $msg = 'User not found'; }
    else {
        try {
            $ins = $pdo->prepare('INSERT INTO course_enrollments (course_id,student_id) VALUES (?,?)');
            $ins->execute([$selected,$u['user_id']]);
            header('Location: manage_enrollments.php?course_id='.$selected); exit;
        } catch (Exception $e) { $msg = 'Could not enroll (maybe already)'; }
    }
}

require __DIR__ . '/../includes/header.php';
?>
<main>
  <h1>Manage Enrollments</h1>
  <form method="get">
    <label>Course: <select name="course_id" onchange="this.form.submit()">
      <?php foreach ($courses as $c): ?>
        <option value="<?php echo $c['course_id']; ?>" <?php if ($c['course_id']==$selected) echo 'selected'; ?>><?php echo htmlspecialchars($c['course_code'].' - '.$c['course_name']); ?></option>
      <?php endforeach; ?>
    </select></label>
  </form>
  <h3>Enrolled Students</h3>
  <p><a href="invites.php">View all Invites (admin)</a></p>
  <?php if (!empty($msg)) echo '<div style="color:red">'.htmlspecialchars($msg).'</div>'; ?>
  <?php if (!empty($_GET['msg']) && $_GET['msg'] === 'invited') echo '<div style="color:green">Invite sent.</div>'; ?>
  <ul>
    <?php foreach ($enrolls as $e): ?>
      <li><?php echo htmlspecialchars($e['name'].' ('.$e['email'].')'); ?> — Enrolled at <?php echo $e['enrolled_at']; ?> <a href="delete_enrollment.php?id=<?php echo $e['enrollment_id']; ?>&course_id=<?php echo $selected; ?>">Remove</a></li>
    <?php endforeach; ?>
  </ul>
  <h3>Enroll Student by Email</h3>
  <form method="post">
    <label>Email: <input name="email" type="email" required></label>
    <button type="submit">Enroll</button>
  </form>
  <h3>Invite Student (by email)</h3>
  <form method="post" action="invite_student.php">
    <input type="hidden" name="course_id" value="<?php echo $selected; ?>">
    <label>Email: <input name="email" type="email" required></label>
    <button type="submit">Send Invite</button>
  </form>
  <p><a href="../dashboard.php">Back</a></p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
