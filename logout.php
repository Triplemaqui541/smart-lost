<?php
require __DIR__ . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_logged_in()) {
    csrf_check();
    AuditLog::log((int)$_SESSION['user_id'], 'LOGOUT');
    $_SESSION = [];
    session_destroy();
    session_start();
    flash('success', 'Umetoka salama.');
}
redirect('login.php');
