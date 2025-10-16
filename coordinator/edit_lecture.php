<?php
require __DIR__ . '/../includes/db.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') { header('Location: ../login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM lectures WHERE lecture_id = ?');
$stmt->execute([$id]);
$lec = $stmt->fetch();
if (!$lec) { echo 'Not found'; exit; }
$courses = $pdo->query('SELECT course_id,course_code,course_name FROM courses ORDER BY course_code')->fetchAll();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = intval($_POST['course_id']);
    $room = trim($_POST['room']);
    $date_time = trim($_POST['date_time']);
    if (!$course_id || !$room || !$date_time) $errors[] = 'All fields required.';
    if (!$errors) {
        $upd = $pdo->prepare('UPDATE lectures SET course_id=?,room=?,date_time=? WHERE lecture_id=?');
        $upd->execute([$course_id,$room,$date_time,$id]);
        header('Location: lectures.php'); exit;
    }
}
require __DIR__ . '/../includes/header.php';
?>
<main>
<h1>Edit Lecture</h1>
<?php if ($errors) foreach ($errors as $e) echo "<div style='color:red'>".htmlspecialchars($e)."</div>";?>
<form method="post">
    <label>Course:
        <select name="course_id" required>
            <?php foreach ($courses as $c): ?>
                <option value="<?php echo $c['course_id']; ?>" <?php if ($c['course_id']==$lec['course_id']) echo 'selected'; ?>><?php echo htmlspecialchars($c['course_code'].' - '.$c['course_name']); ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Room: <input name="room" required value="<?php echo htmlspecialchars($lec['room']); ?>"></label>
    <label>Date & Time: <input name="date_time" type="datetime-local" required value="<?php echo str_replace(' ', 'T', $lec['date_time']); ?>"></label>
    <button type="submit">Save</button>
    <a href="lectures.php">Cancel</a>
</form>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
