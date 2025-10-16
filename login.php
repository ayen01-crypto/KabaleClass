<?php
require __DIR__ . '/includes/db.php';
ensure_session();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!str_ends_with($email, '@kab.ac.ug')) {
        $errors[] = 'Only @kab.ac.ug users allowed.';
    } else {
        $stmt = $pdo->prepare('SELECT user_id,name,password,role FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $u = $stmt->fetch();
        if (!$u || !password_verify($password, $u['password'])) {
            $errors[] = 'Invalid credentials.';
        } else {
            $_SESSION['user'] = [ 'id'=>$u['user_id'], 'email'=>$email, 'name'=>$u['name'], 'role'=>$u['role'] ];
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
            <h1 class="form-title">Welcome Back</h1>
            <p class="form-subtitle">Sign in to your KabaleClass account</p>
            
            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <ul>
                    <?php foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input id="email" name="email" type="email" required placeholder="your.email@kab.ac.ug">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required placeholder="Enter your password">
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">Sign In</button>
            </form>
            
            <div style="text-align: center; margin-top: 1.5rem;">
                <p style="color: var(--text-secondary);">Don't have an account? <a href="register.php">Create one here</a></p>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
