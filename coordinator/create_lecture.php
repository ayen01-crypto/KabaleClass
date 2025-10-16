<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/mailer.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') { header('Location: ../login.php'); exit; }

$errors = [];
$courses = $pdo->query('SELECT course_id,course_code,course_name FROM courses ORDER BY course_code')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = intval($_POST['course_id']);
    $room = trim($_POST['room']);
    $date_time = trim($_POST['date_time']);
    if (!$course_id || !$room || !$date_time) $errors[] = 'All fields required.';
    if (!$errors) {
        $ins = $pdo->prepare('INSERT INTO lectures (course_id,room,date_time,status) VALUES (?,?,?,?)');
        $ins->execute([$course_id,$room,$date_time,'upcoming']);
        $lectureId = $pdo->lastInsertId();

        // send notifications: get lecturer and students for this course
        $course = $pdo->prepare('SELECT c.course_code,c.course_name,u.email as lecturer_email FROM courses c LEFT JOIN users u ON c.lecturer_id = u.user_id WHERE c.course_id = ?');
        $course->execute([$course_id]);
        $cinfo = $course->fetch();
        $subject = '[KabaleClass] Lecture scheduled: '.$cinfo['course_code'];
        $body = "Dear Student/Staff,<br><br>A lecture for {$cinfo['course_code']} ({$cinfo['course_name']}) has been scheduled at {$date_time} in Room {$room}.<br><br>Regards,<br>Coordinator";

    // notify lecturer
    if (!empty($cinfo['lecturer_email'])) send_mail($cinfo['lecturer_email'],$subject,$body);

    // notify enrolled students only
    $q = $pdo->prepare('SELECT u.email FROM course_enrollments e JOIN users u ON e.student_id = u.user_id WHERE e.course_id = ?');
    $q->execute([$course_id]);
    $users = $q->fetchAll();
    foreach ($users as $u) { send_mail($u['email'],$subject,$body); }

        header('Location: lectures.php'); exit;
    }
}
require __DIR__ . '/../includes/header.php';
?>
<main>
<h1>Schedule Lecture</h1>
<?php if ($errors) foreach ($errors as $e) echo "<div style='color:red'>".htmlspecialchars($e)."</div>";?>
<form method="post">
    <label>Course:
        <select name="course_id" required>
            <option value="">-- select --</option>
            <?php foreach ($courses as $c): ?>
                <option value="<?php echo $c['course_id']; ?>"><?php echo htmlspecialchars($c['course_code'].' - '.$c['course_name']); ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Room: <input name="room" required></label>
    <label>Date & Time: <input name="date_time" type="datetime-local" required></label>
    <button type="submit">Schedule</button>
    <a href="lectures.php">Cancel</a>
</form>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
