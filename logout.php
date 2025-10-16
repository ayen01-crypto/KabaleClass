<?php
require __DIR__ . '/includes/db.php';
ensure_session();
session_unset();
session_destroy();
header('Location: index.php');
exit;
