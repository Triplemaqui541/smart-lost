<?php
require __DIR__ . '/includes/bootstrap.php';
$title = 'Ingia';
if (is_logged_in()) redirect('dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $user = User::findByEmail($email);
    $generic = 'Email au password si sahihi.'; // ujumbe mmoja kuzuia user enumeration

    if ($user && $user['is_locked']) {
        AuditLog::log((int)$user['id'], 'LOGIN_BLOCKED', 'Akaunti imefungwa');
        flash('error', 'Akaunti imefungwa kwa muda. Jaribu tena baada ya dakika ' . LOCK_MINUTES . '.');
    } elseif ($user && password_verify($pass, $user['password_hash'])) {
        // Hatua ya 1 imefaulu -> tuma OTP (hatua ya 2)
        db()->prepare('UPDATE users SET failed_attempts = 0 WHERE id = ?')->execute([$user['id']]);
        $code = otp_create((int)$user['id']);
        otp_send($user, $code);
        session_regenerate_id(true);
        $_SESSION['pending_user'] = (int)$user['id'];
        $_SESSION['pending_time'] = time();
        AuditLog::log((int)$user['id'], 'OTP_SENT', $email);
        redirect('otp.php');
    } else {
        if ($user) {
            $locked = User::registerFailure($user);
            AuditLog::log((int)$user['id'], 'LOGIN_FAILED', $email);
            if ($locked) AuditLog::log((int)$user['id'], 'ACCOUNT_LOCKED', 'Majaribio ' . MAX_ATTEMPTS);
        } else {
            password_verify($pass, '$2y$10$usesomesillystringforsaleuYSuhjfNk0bZ0qk5b1M6VhA7p5RXe'); // kupunguza timing attack
            AuditLog::log(null, 'LOGIN_FAILED', $email);
        }
        flash('error', $generic);
    }
}
require __DIR__ . '/views/header.php';
?>
<div class="card auth">
  <h2>Ingia</h2>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <label>Email</label><input type="email" name="email" required>
    <label>Password</label><input type="password" name="password" required>
    <button class="btn">Endelea</button>
  </form>
  <p class="muted">Huna akaunti? <a href="<?= BASE_URL ?>/register.php">Jisajili</a></p>
</div>
<?php require __DIR__ . '/views/footer.php'; ?>
