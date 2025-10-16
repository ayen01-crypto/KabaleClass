<?php
require __DIR__ . '/includes/db.php';
ensure_session();
$errors = [];
$success = [];

// Simple course list for fallback
$fallback_courses = [
    ['id' => 1, 'code' => 'MBChB', 'name' => 'Bachelor of Medicine and Bachelor of Surgery'],
    ['id' => 2, 'code' => 'BCS', 'name' => 'Bachelor of Computer Science'],
    ['id' => 3, 'code' => 'BBA', 'name' => 'Bachelor of Business Administration'],
    ['id' => 4, 'code' => 'BED-PRI', 'name' => 'Bachelor of Education - Primary'],
    ['id' => 5, 'code' => 'BCE', 'name' => 'Bachelor of Civil Engineering'],
    ['id' => 6, 'code' => 'LLB', 'name' => 'Bachelor of Laws'],
    ['id' => 7, 'code' => 'BSC', 'name' => 'Bachelor of Science'],
    ['id' => 8, 'code' => 'BES', 'name' => 'Bachelor of Environmental Science'],
    ['id' => 9, 'code' => 'BSA', 'name' => 'Bachelor of Science in Agriculture'],
    ['id' => 10, 'code' => 'BIT', 'name' => 'Bachelor of Information Technology']
];

$courses = $fallback_courses;

// Try to load courses from database
try {
    $stmt = $pdo->query('SELECT course_id, course_code, course_name FROM courses ORDER BY course_code');
    $db_courses = $stmt->fetchAll();
    if (!empty($db_courses)) {
        $courses = $db_courses;
    }
} catch (Exception $e) {
    // Use fallback courses if database fails
    $errors[] = 'Using fallback course list. Database courses not available.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student';
    $course_id = !empty($_POST['course_id']) ? (int)$_POST['course_id'] : null;
    $year_of_study = !empty($_POST['year_of_study']) ? (int)$_POST['year_of_study'] : null;
    $coordinator_course_id = !empty($_POST['coordinator_course_id']) ? (int)$_POST['coordinator_course_id'] : null;
    $coordinator_year = !empty($_POST['coordinator_year']) ? (int)$_POST['coordinator_year'] : null;
    $faculty = trim($_POST['faculty'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $course_unit = trim($_POST['course_unit'] ?? '');
    $handling_year = !empty($_POST['handling_year']) ? (int)$_POST['handling_year'] : null;

    // Basic validation
    if (empty($name)) $errors[] = 'Name is required.';
    if (empty($email)) $errors[] = 'Email is required.';
    if (empty($password)) $errors[] = 'Password is required.';
    
    if (!str_ends_with($email, '@kab.ac.ug')) {
        $errors[] = 'Access denied. Only Kabale University emails (@kab.ac.ug) are allowed.';
    }
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    
    // Validate course and year based on role
    if ($role === 'student') {
        if (!$course_id) $errors[] = 'Please select your course.';
        if (!$year_of_study || $year_of_study < 1 || $year_of_study > 5) {
            $errors[] = 'Please select a valid year of study (1-5).';
        }
    } elseif ($role === 'coordinator') {
        if (!$coordinator_course_id) $errors[] = 'Please select the course you will coordinate.';
        if (!$coordinator_year || $coordinator_year < 1 || $coordinator_year > 5) {
            $errors[] = 'Please select a valid year to coordinate (1-5).';
        }
    } elseif ($role === 'lecturer') {
        if (!$faculty) $errors[] = 'Please specify your faculty.';
        if (!$department) $errors[] = 'Please specify your department.';
        if (!$course_unit) $errors[] = 'Please specify the course unit you are handling.';
        if (!$handling_year || $handling_year < 1 || $handling_year > 5) {
            $errors[] = 'Please select a valid year you are handling (1-5).';
        }
    }

    if (empty($errors)) {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare('SELECT user_id FROM users WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors[] = 'Email already registered.';
            } else {
                // Create user with basic fields first
                $hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Try to insert with all fields
                try {
                    $insert = $pdo->prepare('INSERT INTO users (name,email,password,role,course_id,year_of_study,coordinator_course_id,coordinator_year,faculty,department,course_unit,handling_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
                    $insert->execute([$name,$email,$hash,$role,$course_id,$year_of_study,$coordinator_course_id,$coordinator_year,$faculty,$department,$course_unit,$handling_year]);
                } catch (Exception $e) {
                    // Fallback to basic insert if new columns don't exist
                    $insert = $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
                    $insert->execute([$name,$email,$hash,$role]);
                }
                
                $newUserId = $pdo->lastInsertId();
                
                // Auto-enroll student in their course (if course_enrollments table exists)
                if ($role === 'student' && $course_id) {
                    try {
                        $en = $pdo->prepare('INSERT IGNORE INTO course_enrollments (course_id,student_id) VALUES (?,?)');
                        $en->execute([$course_id,$newUserId]);
                    } catch (Exception $e) {
                        // Ignore if table doesn't exist
                    }
                }
                
                $_SESSION['user'] = [ 'id'=>$newUserId, 'email'=>$email, 'name'=>$name, 'role'=>$role ];
                $success[] = 'Registration successful! Redirecting to dashboard...';
                
                // Redirect after 2 seconds
                echo '<script>setTimeout(function(){ window.location.href = "dashboard.php"; }, 2000);</script>';
            }
        } catch (Exception $e) {
            $errors[] = 'Registration failed: ' . $e->getMessage();
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<main>
    <div class="container">
        <div class="form-container">
            <h1 class="form-title">Join KabaleClass</h1>
            <p class="form-subtitle">Create your account to get started</p>
            
            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <ul>
                    <?php foreach ($errors as $error) echo "<li>".htmlspecialchars($error)."</li>"; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <ul>
                    <?php foreach ($success as $msg) echo "<li>".htmlspecialchars($msg)."</li>"; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input id="name" name="name" type="text" required 
                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" 
                           placeholder="Enter your full name">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input id="email" name="email" type="email" required 
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                           placeholder="your.email@kab.ac.ug">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required 
                           placeholder="Minimum 8 characters">
                </div>
                
                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" onchange="toggleRoleFields()">
                        <option value="student">Student</option>
                        <option value="lecturer">Lecturer</option>
                        <option value="coordinator">Coordinator</option>
                    </select>
                </div>
                
                <!-- Student Fields -->
                <div id="student-fields" class="role-specific-fields">
                    <div class="form-group">
                        <label for="course_id">Course of Study</label>
                        <select id="course_id" name="course_id">
                            <option value="">Select your course...</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?php echo $course['course_id'] ?? $course['id']; ?>" 
                                        <?php echo (($_POST['course_id'] ?? '') == ($course['course_id'] ?? $course['id'])) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars(($course['course_code'] ?? $course['code']) . ' - ' . ($course['course_name'] ?? $course['name'])); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="year_of_study">Year of Study</label>
                        <select id="year_of_study" name="year_of_study">
                            <option value="">Select year...</option>
                            <option value="1" <?php echo (($_POST['year_of_study'] ?? '') == '1') ? 'selected' : ''; ?>>Year 1</option>
                            <option value="2" <?php echo (($_POST['year_of_study'] ?? '') == '2') ? 'selected' : ''; ?>>Year 2</option>
                            <option value="3" <?php echo (($_POST['year_of_study'] ?? '') == '3') ? 'selected' : ''; ?>>Year 3</option>
                            <option value="4" <?php echo (($_POST['year_of_study'] ?? '') == '4') ? 'selected' : ''; ?>>Year 4</option>
                            <option value="5" <?php echo (($_POST['year_of_study'] ?? '') == '5') ? 'selected' : ''; ?>>Year 5</option>
                        </select>
                    </div>
                </div>
                
                <!-- Coordinator Fields -->
                <div id="coordinator-fields" class="role-specific-fields" style="display: none;">
                    <div class="form-group">
                        <label for="coordinator_course_id">Course to Coordinate</label>
                        <select id="coordinator_course_id" name="coordinator_course_id">
                            <option value="">Select course to coordinate...</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?php echo $course['course_id'] ?? $course['id']; ?>" 
                                        <?php echo (($_POST['coordinator_course_id'] ?? '') == ($course['course_id'] ?? $course['id'])) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars(($course['course_code'] ?? $course['code']) . ' - ' . ($course['course_name'] ?? $course['name'])); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="coordinator_year">Year to Coordinate</label>
                        <select id="coordinator_year" name="coordinator_year">
                            <option value="">Select year...</option>
                            <option value="1" <?php echo (($_POST['coordinator_year'] ?? '') == '1') ? 'selected' : ''; ?>>Year 1</option>
                            <option value="2" <?php echo (($_POST['coordinator_year'] ?? '') == '2') ? 'selected' : ''; ?>>Year 2</option>
                            <option value="3" <?php echo (($_POST['coordinator_year'] ?? '') == '3') ? 'selected' : ''; ?>>Year 3</option>
                            <option value="4" <?php echo (($_POST['coordinator_year'] ?? '') == '4') ? 'selected' : ''; ?>>Year 4</option>
                            <option value="5" <?php echo (($_POST['coordinator_year'] ?? '') == '5') ? 'selected' : ''; ?>>Year 5</option>
                        </select>
                    </div>
                </div>
                
                <!-- Lecturer Fields -->
                <div id="lecturer-fields" class="role-specific-fields" style="display: none;">
                    <div class="form-group">
                        <label for="faculty">Faculty</label>
                        <select id="faculty" name="faculty">
                            <option value="">Select faculty...</option>
                            <option value="Faculty of Medicine and Health Sciences" <?php echo (($_POST['faculty'] ?? '') == 'Faculty of Medicine and Health Sciences') ? 'selected' : ''; ?>>Faculty of Medicine and Health Sciences</option>
                            <option value="Faculty of Agriculture and Environmental Sciences" <?php echo (($_POST['faculty'] ?? '') == 'Faculty of Agriculture and Environmental Sciences') ? 'selected' : ''; ?>>Faculty of Agriculture and Environmental Sciences</option>
                            <option value="Faculty of Engineering" <?php echo (($_POST['faculty'] ?? '') == 'Faculty of Engineering') ? 'selected' : ''; ?>>Faculty of Engineering</option>
                            <option value="Faculty of Computing, Library and Information Science" <?php echo (($_POST['faculty'] ?? '') == 'Faculty of Computing, Library and Information Science') ? 'selected' : ''; ?>>Faculty of Computing, Library and Information Science</option>
                            <option value="Faculty of Education" <?php echo (($_POST['faculty'] ?? '') == 'Faculty of Education') ? 'selected' : ''; ?>>Faculty of Education</option>
                            <option value="Faculty of Economics and Management Sciences" <?php echo (($_POST['faculty'] ?? '') == 'Faculty of Economics and Management Sciences') ? 'selected' : ''; ?>>Faculty of Economics and Management Sciences</option>
                            <option value="Faculty of Social Sciences" <?php echo (($_POST['faculty'] ?? '') == 'Faculty of Social Sciences') ? 'selected' : ''; ?>>Faculty of Social Sciences</option>
                            <option value="Faculty of Law" <?php echo (($_POST['faculty'] ?? '') == 'Faculty of Law') ? 'selected' : ''; ?>>Faculty of Law</option>
                            <option value="Faculty of Science" <?php echo (($_POST['faculty'] ?? '') == 'Faculty of Science') ? 'selected' : ''; ?>>Faculty of Science</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="department">Department</label>
                        <input type="text" id="department" name="department" required 
                               value="<?php echo htmlspecialchars($_POST['department'] ?? ''); ?>" 
                               placeholder="Enter your department">
                    </div>
                    
                    <div class="form-group">
                        <label for="course_unit">Course Unit Handling</label>
                        <input type="text" id="course_unit" name="course_unit" required 
                               value="<?php echo htmlspecialchars($_POST['course_unit'] ?? ''); ?>" 
                               placeholder="Enter the course unit you are handling">
                    </div>
                    
                    <div class="form-group">
                        <label for="handling_year">Year Handling</label>
                        <select id="handling_year" name="handling_year">
                            <option value="">Select year...</option>
                            <option value="1" <?php echo (($_POST['handling_year'] ?? '') == '1') ? 'selected' : ''; ?>>Year 1</option>
                            <option value="2" <?php echo (($_POST['handling_year'] ?? '') == '2') ? 'selected' : ''; ?>>Year 2</option>
                            <option value="3" <?php echo (($_POST['handling_year'] ?? '') == '3') ? 'selected' : ''; ?>>Year 3</option>
                            <option value="4" <?php echo (($_POST['handling_year'] ?? '') == '4') ? 'selected' : ''; ?>>Year 4</option>
                            <option value="5" <?php echo (($_POST['handling_year'] ?? '') == '5') ? 'selected' : ''; ?>>Year 5</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">Create Account</button>
            </form>
            
            <div style="text-align: center; margin-top: 1.5rem;">
                <p style="color: var(--text-secondary);">Already have an account? <a href="login.php">Sign in here</a></p>
            </div>
        </div>
    </div>
</main>

<script>
function toggleRoleFields() {
    const role = document.getElementById('role').value;
    const studentFields = document.getElementById('student-fields');
    const coordinatorFields = document.getElementById('coordinator-fields');
    const lecturerFields = document.getElementById('lecturer-fields');
    
    // Hide all role-specific fields first
    studentFields.style.display = 'none';
    coordinatorFields.style.display = 'none';
    lecturerFields.style.display = 'none';
    
    // Show relevant fields based on role
    if (role === 'student') {
        studentFields.style.display = 'block';
    } else if (role === 'coordinator') {
        coordinatorFields.style.display = 'block';
    } else if (role === 'lecturer') {
        lecturerFields.style.display = 'block';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleRoleFields();
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
