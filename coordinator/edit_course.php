<?php
require __DIR__ . '/../includes/db.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') { header('Location: ../login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM courses WHERE course_id = ?');
$stmt->execute([$id]);
$course = $stmt->fetch();
if (!$course) { echo 'Not found'; exit; }

$lect = $pdo->prepare('SELECT user_id,name,email FROM users WHERE role = ? ORDER BY name');
$lect->execute(['lecturer']);
$lecturers = $lect->fetchAll();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['course_code']);
    $name = trim($_POST['course_name']);
    $lecturer_id = $_POST['lecturer_id'] ?: null;
    $semester = trim($_POST['semester']);
    if ($code === '' || $name === '' || $semester === '') $errors[] = 'All fields except lecturer are required.';
    if (!$errors) {
        $upd = $pdo->prepare('UPDATE courses SET course_code=?,course_name=?,lecturer_id=?,semester=? WHERE course_id=?');
        $upd->execute([$code,$name,$lecturer_id,$semester,$id]);
        header('Location: courses.php'); exit;
    }
}
require __DIR__ . '/../includes/header.php';
?>
<main>
<h1>Edit Course</h1>
<?php if ($errors) foreach ($errors as $e) echo "<div style='color:red'>".htmlspecialchars($e)."</div>"; ?>
<form method="post">
    <label>Course Code: <input name="course_code" required value="<?php echo htmlspecialchars($course['course_code']); ?>"></label>
    <label>Course Name: <input name="course_name" required value="<?php echo htmlspecialchars($course['course_name']); ?>"></label>
    <label>Lecturer:
        <select name="lecturer_id">
            <option value="">-- Unassigned --</option>
            <?php foreach ($lecturers as $l): ?>
                <option value="<?php echo $l['user_id']; ?>" <?php if ($l['user_id']==$course['lecturer_id']) echo 'selected'; ?>><?php echo htmlspecialchars($l['name'].' ('.$l['email'].')'); ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Semester: <input name="semester" required value="<?php echo htmlspecialchars($course['semester']); ?>"></label>
    <button type="submit">Save</button>
    <a href="courses.php">Cancel</a>
</form>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
