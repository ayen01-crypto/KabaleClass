<?php
require __DIR__ . '/includes/db.php';
ensure_session();
$errors = [];
$invite = null;
$faculties = [];

// Fetch all faculties for student registration
$faculties = [];
try {
    $stmt = $pdo->query('SELECT faculty_id, name FROM faculties ORDER BY name');
    $faculties = $stmt->fetchAll();
} catch (Exception $e) {
    $errors[] = 'Unable to load faculties. Please try again later.';
}

if (!empty($_GET['invite'])) {
    $t = $_GET['invite'];
    $stmt = $pdo->prepare('SELECT * FROM invites WHERE token = ? AND used = 0 AND (expires_at IS NULL OR expires_at > CURRENT_TIMESTAMP)');
    $stmt->execute([$t]);
    $invite = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student';
    $faculty_id = !empty($_POST['faculty_id']) ? (int)$_POST['faculty_id'] : null;
    $course_id = !empty($_POST['programme_id']) ? (int)$_POST['programme_id'] : null;
    $coordinator_course_id = !empty($_POST['coordinator_course_id']) ? (int)$_POST['coordinator_course_id'] : null;
    $coordinator_year = !empty($_POST['coordinator_year']) ? (int)$_POST['coordinator_year'] : null;
    $faculty = trim($_POST['faculty'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $course_unit = trim($_POST['course_unit'] ?? '');
    $handling_year = !empty($_POST['handling_year']) ? (int)$_POST['handling_year'] : null;

    if (!str_ends_with($email, '@kab.ac.ug')) {
        $errors[] = 'Access denied. Only Kabale University emails (@kab.ac.ug) are allowed.';
    }
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    
    // Validate based on role
    if ($role === 'student') {
        if (!$faculty_id) $errors[] = 'Please select your faculty.';
        if (!$course_id) $errors[] = 'Please select your programme of study.';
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
        $stmt = $pdo->prepare('SELECT user_id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (name,email,password,role,faculty_id,course_id,programme_id,coordinator_course_id,coordinator_year,faculty,department,course_unit,handling_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
            $insert->execute([$name,$email,$hash,$role,$faculty_id,$course_id,$course_id,$coordinator_course_id,$coordinator_year,$faculty,$department,$course_unit,$handling_year]);
            $newUserId = $pdo->lastInsertId();
            
            // Send registration confirmation email
            try {
                require_once __DIR__ . '/includes/EmailService.php';
                $config = require __DIR__ . '/config.php';
                $emailService = new EmailService($pdo, $config);
                $emailService->sendRegistrationEmail($email, $name, $role);
            } catch (Exception $e) {
                error_log('Registration email error: ' . $e->getMessage());
            }
            
            // Handle invite enrollment if provided
            if (!empty($_POST['invite_token'])) {
                $t = $_POST['invite_token'];
                $stmt2 = $pdo->prepare('SELECT * FROM invites WHERE token = ? AND used = 0 AND (expires_at IS NULL OR expires_at > CURRENT_TIMESTAMP)');
                $stmt2->execute([$t]);
                $inv = $stmt2->fetch();
                if ($inv) {
                    try {
                        $en = $pdo->prepare('INSERT OR IGNORE INTO course_enrollments (course_id,student_id) VALUES (?,?)');
                        $en->execute([$inv['course_id'],$newUserId]);
                        $upd = $pdo->prepare('UPDATE invites SET used = 1 WHERE invite_id = ?');
                        $upd->execute([$inv['invite_id']]);
                    } catch (Exception $e) {
                        error_log('Invite enrollment error: ' . $e->getMessage());
                    }
                }
            }
            $_SESSION['user'] = [ 'id'=>$newUserId, 'email'=>$email, 'name'=>$name, 'role'=>$role ];
            header('Location: dashboard.php');
            exit;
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
                    <?php foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?>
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
                           value="<?php echo htmlspecialchars($invite['email'] ?? ($_POST['email'] ?? '')); ?>" 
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
                        <label for="faculty_id">Faculty</label>
                        <select id="faculty_id" name="faculty_id" onchange="loadProgrammesByFaculty()" required>
                            <option value="">Select your faculty...</option>
                            <?php foreach ($faculties as $f): ?>
                                <option value="<?php echo $f['faculty_id']; ?>" 
                                        <?php echo (($_POST['faculty_id'] ?? '') == $f['faculty_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($f['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="programme_id">Programme of Study</label>
                        <select id="programme_id" name="programme_id" required>
                            <option value="">Select your programme...</option>
                        </select>
                    </div>
                </div>
                
                <!-- Coordinator Fields -->
                <div id="coordinator-fields" class="role-specific-fields" style="display: none;">
                    <div class="form-group">
                        <label for="coordinator_course_id">Course to Coordinate</label>
                        <select id="coordinator_course_id" name="coordinator_course_id">
                            <option value="">Select course to coordinate...</option>
                            <?php 
                            try {
                                $courses = $pdo->query('SELECT course_id, course_code, course_name FROM courses ORDER BY course_code')->fetchAll();
                                foreach ($courses as $course): 
                            ?>
                                <option value="<?php echo $course['course_id']; ?>" 
                                        <?php echo (($_POST['coordinator_course_id'] ?? '') == $course['course_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?>
                                </option>
                            <?php 
                                endforeach;
                            } catch (Exception $e) {}
                            ?>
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
                        <input type="text" id="department" name="department" 
                               value="<?php echo htmlspecialchars($_POST['department'] ?? ''); ?>" 
                               placeholder="Enter your department">
                    </div>
                    
                    <div class="form-group">
                        <label for="course_unit">Course Unit Handling</label>
                        <input type="text" id="course_unit" name="course_unit" 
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
                
                <?php if ($invite): ?>
                    <input type="hidden" name="invite_token" value="<?php echo htmlspecialchars($invite['token']); ?>">
                    <div class="alert alert-success">
                        <p>You've been invited to join a course! Your enrollment will be automatic after registration.</p>
                    </div>
                <?php endif; ?>
                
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
    
    studentFields.style.display = 'none';
    coordinatorFields.style.display = 'none';
    lecturerFields.style.display = 'none';
    
    if (role === 'student') {
        studentFields.style.display = 'block';
    } else if (role === 'coordinator') {
        coordinatorFields.style.display = 'block';
    } else if (role === 'lecturer') {
        lecturerFields.style.display = 'block';
    }
}

function loadProgrammesByFaculty() {
    const facultyId = document.getElementById('faculty_id').value;
    const programmeSelect = document.getElementById('programme_id');
    
    if (!facultyId) {
        programmeSelect.innerHTML = '<option value="">Select your programme...</option>';
        return;
    }
    
    fetch(`api/get_programmes_by_faculty.php?faculty_id=${facultyId}`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                programmeSelect.innerHTML = '<option value="">Error loading programmes</option>';
                return;
            }
            programmeSelect.innerHTML = '<option value="">Select your programme...</option>';
            if (data.length === 0) {
                programmeSelect.innerHTML += '<option disabled>No programmes available for this faculty</option>';
            } else {
                data.forEach(prog => {
                    const option = document.createElement('option');
                    option.value = prog.course_id;
                    option.textContent = prog.course_code + ' - ' + prog.course_name;
                    programmeSelect.appendChild(option);
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            programmeSelect.innerHTML = '<option value="">Error loading programmes</option>';
        });
}

document.addEventListener('DOMContentLoaded', function() {
    toggleRoleFields();
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
