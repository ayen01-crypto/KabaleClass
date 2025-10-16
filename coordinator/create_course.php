<?php
require __DIR__ . '/../includes/db.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') { header('Location: ../login.php'); exit; }
$errors = [];
// fetch lecturers for assignment
$lect = $pdo->prepare('SELECT user_id,name,email FROM users WHERE role = ? ORDER BY name');
$lect->execute(['lecturer']);
$lecturers = $lect->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['course_code']);
    $name = trim($_POST['course_name']);
    $lecturer_id = $_POST['lecturer_id'] ?: null;
    $semester = trim($_POST['semester']);
    if ($code === '' || $name === '' || $semester === '') $errors[] = 'All fields except lecturer are required.';
    if (!$errors) {
        $ins = $pdo->prepare('INSERT INTO courses (course_code,course_name,lecturer_id,semester) VALUES (?,?,?,?)');
        $ins->execute([$code,$name,$lecturer_id,$semester]);
        header('Location: courses.php'); exit;
    }
}
require __DIR__ . '/../includes/header.php';
?>
<main>
<h1>Create Course</h1>
<?php if ($errors) foreach ($errors as $e) echo "<div style='color:red'>".htmlspecialchars($e)."</div>"; ?>
<form method="post">
    <label>Course Code: <input name="course_code" required></label>
    <label>Course Name: <input name="course_name" required></label>
    <label>Lecturer:
        <select name="lecturer_id">
            <option value="">-- Unassigned --</option>
            <?php foreach ($lecturers as $l): ?>
                <option value="<?php echo $l['user_id']; ?>"><?php echo htmlspecialchars($l['name'].' ('.$l['email'].')'); ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Semester: <input name="semester" value="2025-Sem-II" required></label>
    <button type="submit">Create</button>
    <a href="courses.php">Cancel</a>
</form>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
