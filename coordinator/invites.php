<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/mailer.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') { header('Location: ../login.php'); exit; }

// friendly message mapping
$friendly_msgs = [
    'expired' => 'Invite expired.',
    'resent' => 'Invite re-sent.',
    'invited' => 'Invite sent.',
    'notfound' => 'Invite not found.',
    'invalid' => 'Invalid request.',
    'err' => 'Operation failed.',
    'bulk_expired' => 'Selected invites expired.',
    'bulk_resent' => 'Selected invites re-sent.'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // support bulk actions via invite_ids[]
    $bulk = isset($_POST['invite_ids']) && is_array($_POST['invite_ids']);
    if ($bulk) {
        $ids = array_map('intval', $_POST['invite_ids']);
        $ids = array_filter($ids, function($v){return $v>0;});
        if (empty($ids)) { header('Location: invites.php?msg=invalid'); exit; }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        if ($action === 'bulk_expire') {
            $sql = "UPDATE invites SET expires_at = CURRENT_TIMESTAMP WHERE invite_id IN ($placeholders)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($ids)) { header('Location: invites.php?msg=bulk_expired'); exit; }
            header('Location: invites.php?msg=err'); exit;
        }
        if ($action === 'bulk_resend') {
            // fetch invites
            $sql = "SELECT * FROM invites WHERE invite_id IN ($placeholders)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($ids);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $newExpires = date('Y-m-d H:i:s', strtotime('+7 days'));
            $u = $pdo->prepare('UPDATE invites SET expires_at = ?, sent_at = CURRENT_TIMESTAMP, used = 0 WHERE invite_id = ?');
            foreach ($rows as $inv) {
                $u->execute([$newExpires, $inv['invite_id']]);
                $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                $host = $_SERVER['HTTP_HOST'];
                $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
                $link = $scheme . '://' . $host . $base . '/register.php?invite=' . urlencode($inv['token']);
                $subject = '[KabaleClass] Invitation to enroll in course (Resent)';
                $body = "Dear Student,<br><br>Your invitation has been re-sent. Click to register and auto-enroll:<br><a href=\"{$link}\">{$link}</a><br><br>This invitation expires on {$newExpires}.";
                send_mail($inv['email'], $subject, $body);
            }
            header('Location: invites.php?msg=bulk_resent'); exit;
        }
        header('Location: invites.php?msg=invalid'); exit;
    }

    // single invite actions
    $invite_id = intval($_POST['invite_id'] ?? 0);
    if ($invite_id <= 0) { header('Location: invites.php?msg=invalid'); exit; }

    if ($action === 'expire') {
        $upd = $pdo->prepare('UPDATE invites SET expires_at = CURRENT_TIMESTAMP WHERE invite_id = ?');
        if ($upd->execute([$invite_id])) { header('Location: invites.php?msg=expired'); exit; }
        header('Location: invites.php?msg=err'); exit;
    }

    if ($action === 'resend') {
        $stmt = $pdo->prepare('SELECT * FROM invites WHERE invite_id = ? LIMIT 1');
        $stmt->execute([$invite_id]);
        $inv = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$inv) { header('Location: invites.php?msg=notfound'); exit; }
        $newExpires = date('Y-m-d H:i:s', strtotime('+7 days'));
        $u = $pdo->prepare('UPDATE invites SET expires_at = ?, sent_at = CURRENT_TIMESTAMP, used = 0 WHERE invite_id = ?');
        $u->execute([$newExpires, $invite_id]);
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $link = $scheme . '://' . $host . $base . '/register.php?invite=' . urlencode($inv['token']);
        $subject = '[KabaleClass] Invitation to enroll in course (Resent)';
        $body = "Dear Student,<br><br>Your invitation has been re-sent. Click to register and auto-enroll:<br><a href=\"{$link}\">{$link}</a><br><br>This invitation expires on {$newExpires}.";
        send_mail($inv['email'], $subject, $body);
        header('Location: invites.php?msg=resent'); exit;
    }
    header('Location: invites.php?msg=invalid'); exit;
}

// fetch invites with course name
// fetch invites with course name
$q = $pdo->query('SELECT i.*, c.name AS course_name FROM invites i JOIN courses c ON c.course_id = i.course_id ORDER BY i.sent_at DESC, i.invite_id DESC');
$invites = $q->fetchAll(PDO::FETCH_ASSOC);
// count invites per course (optional)
?>
<!doctype html>
<html>
<head>
        <meta charset="utf-8">
        <title>Invites - Coordinator</title>
        <link rel="stylesheet" href="../assets/style.css">
        <style>
        .small {font-size:0.9rem;color:#666}
        .token {font-family:monospace;background:#f7f7f7;padding:2px 4px;border-radius:4px}
        .mask {letter-spacing:2px;}
        </style>
</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>
<main class="container">
        <h2>Enrollment Invites</h2>
        <?php if (!empty($_GET['msg'])): ?>
                <div class="alert"><?php echo htmlspecialchars($friendly_msgs[$_GET['msg']] ?? $_GET['msg']); ?></div>
        <?php endif; ?>

        <p><a href="manage_enrollments.php">Back to Enrollments</a></p>

        <div style="margin:10px 0;display:flex;gap:12px;align-items:center">
            <input id="filter" placeholder="Filter by email, course or token" style="flex:1;padding:6px">
            <label class="small"><input id="showTokens" type="checkbox"> Show tokens</label>
        </div>

        <form id="bulkForm" method="post">
            <input type="hidden" name="action" id="bulkAction" value="">
            <div style="margin-bottom:8px">
                <button type="button" id="bulkResend">Re-send Selected</button>
                <button type="button" id="bulkExpire" style="margin-left:8px">Expire Selected</button>
            </div>
        <table class="table" id="invitesTable">
                <thead>
                        <tr>
                                <th><input type="checkbox" id="selectAll"></th>
                                <th>ID</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Token</th>
                                <th>Expires At</th>
                                <th>Used</th>
                                <th>Sent At</th>
                                <th>Actions</th>
                        </tr>
                </thead>
                <tbody>
                <?php foreach ($invites as $i): ?>
                        <tr data-email="<?php echo htmlspecialchars($i['email']); ?>" data-course="<?php echo htmlspecialchars($i['course_name']); ?>" data-token="<?php echo htmlspecialchars($i['token']); ?>">
                                <td><input class="sel" type="checkbox" name="invite_ids[]" value="<?php echo (int)$i['invite_id']; ?>"></td>
                                <td><?php echo (int)$i['invite_id']; ?></td>
                                <td><?php echo htmlspecialchars($i['email']); ?></td>
                                <td><?php echo htmlspecialchars($i['course_name']); ?></td>
                                <td><span class="token mask"><?php echo str_repeat('*', max(8, strlen($i['token']))); ?></span> <span class="token full" style="display:none"><?php echo htmlspecialchars($i['token']); ?></span></td>
                                <td><?php echo htmlspecialchars($i['expires_at']); ?></td>
                                <td><?php echo $i['used'] ? 'Yes' : 'No'; ?></td>
                                <td><?php echo htmlspecialchars($i['sent_at']); ?></td>
                                <td>
                                        <form method="post" style="display:inline" onsubmit="return confirm('Re-send this invite?');">
                                                <input type="hidden" name="invite_id" value="<?php echo (int)$i['invite_id']; ?>">
                                                <input type="hidden" name="action" value="resend">
                                                <button type="submit">Re-send</button>
                                        </form>
                                        <form method="post" style="display:inline;margin-left:6px" onsubmit="return confirm('Expire this invite now?');">
                                                <input type="hidden" name="invite_id" value="<?php echo (int)$i['invite_id']; ?>">
                                                <input type="hidden" name="action" value="expire">
                                                <button type="submit">Expire</button>
                                        </form>
                                </td>
                        </tr>
                <?php endforeach; ?>
                </tbody>
        </table>
        </form>

        <script>
        (function(){
            const filter = document.getElementById('filter');
            const table = document.getElementById('invitesTable');
            const rows = Array.from(table.querySelectorAll('tbody tr'));
            filter.addEventListener('input', function(){
                const q = this.value.toLowerCase().trim();
                rows.forEach(r=>{
                    const email = r.dataset.email.toLowerCase();
                    const course = r.dataset.course.toLowerCase();
                    const token = r.dataset.token.toLowerCase();
                    r.style.display = (q==='' || email.includes(q) || course.includes(q) || token.includes(q)) ? '' : 'none';
                });
            });

            const showTokens = document.getElementById('showTokens');
            showTokens.addEventListener('change', function(){
                rows.forEach(r=>{
                    const mask = r.querySelector('.mask');
                    const full = r.querySelector('.full');
                    if (this.checked) { mask.style.display='none'; full.style.display='inline'; } else { mask.style.display='inline'; full.style.display='none'; }
                });
            });

            const selectAll = document.getElementById('selectAll');
            selectAll.addEventListener('change', function(){ document.querySelectorAll('.sel').forEach(cb=>cb.checked=this.checked); });

            function submitBulk(action) {
                const form = document.getElementById('bulkForm');
                const checked = Array.from(document.querySelectorAll('.sel:checked')).map(i=>i.value);
                if (checked.length===0) { alert('Select at least one invite'); return; }
                if (!confirm(action.indexOf('expire')>=0 ? 'Expire selected invites?' : 'Re-send selected invites?')) return;
                // build a form dynamically
                const f = document.createElement('form'); f.method='post'; f.style.display='none';
                const act = document.createElement('input'); act.name='action'; act.value=action; f.appendChild(act);
                checked.forEach(id=>{ const inp=document.createElement('input'); inp.type='hidden'; inp.name='invite_ids[]'; inp.value=id; f.appendChild(inp); });
                document.body.appendChild(f); f.submit();
            }
            document.getElementById('bulkResend').addEventListener('click', ()=>submitBulk('bulk_resend'));
            document.getElementById('bulkExpire').addEventListener('click', ()=>submitBulk('bulk_expire'));
        })();
        </script>

</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
?><!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invites - Coordinator</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>
<main class="container">
    <h2>Enrollment Invites</h2>
    <?php if (!empty($_GET['msg'])): ?>
        <div class="alert"><?php echo htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <p><a href="manage_enrollments.php">Back to Enrollments</a></p>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Course</th>
                <th>Token</th>
                <th>Expires At</th>
                <th>Used</th>
                <th>Sent At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($invites as $i): ?>
            <tr>
                <td><?php echo (int)$i['invite_id']; ?></td>
                <td><?php echo htmlspecialchars($i['email']); ?></td>
                <td><?php echo htmlspecialchars($i['course_name']); ?></td>
                <td><code><?php echo htmlspecialchars($i['token']); ?></code></td>
                <td><?php echo htmlspecialchars($i['expires_at']); ?></td>
                <td><?php echo $i['used'] ? 'Yes' : 'No'; ?></td>
                <td><?php echo htmlspecialchars($i['sent_at']); ?></td>
                <td>
                    <form method="post" style="display:inline">
                        <input type="hidden" name="invite_id" value="<?php echo (int)$i['invite_id']; ?>">
                        <input type="hidden" name="action" value="resend">
                        <button type="submit">Re-send</button>
                    </form>
                    <form method="post" style="display:inline;margin-left:6px">
                        <input type="hidden" name="invite_id" value="<?php echo (int)$i['invite_id']; ?>">
                        <input type="hidden" name="action" value="expire">
                        <button type="submit">Expire</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
