<?php
require __DIR__ . '/includes/bootstrap.php';
$title = 'Jisajili';
if (is_logged_in()) redirect('dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        flash('error', 'Jina lazima liwe herufi 2 hadi 100.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Email si sahihi.');
    } elseif (!valid_password($pass)) {
        flash('error', 'Password: herufi 8+, ina herufi kubwa, ndogo na namba.');
    } elseif ($pass !== $pass2) {
        flash('error', 'Password hazilingani.');
    } elseif (User::findByEmail($email)) {
        flash('error', 'Email hii tayari imetumika.');
    } else {
        $id = User::create($name, $email, $pass, 'student'); // kila anayejisajili ni student
        AuditLog::log($id, 'REGISTER', $email);
        flash('success', 'Umesajiliwa. Tafadhali ingia.');
        redirect('login.php');
    }
}
require __DIR__ . '/views/header.php';
?>
<div class="card auth">
  <h2>Jisajili</h2>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <label>Jina kamili</label><input name="name" value="<?= e($_POST['name'] ?? '') ?>" required>
    <label>Email</label><input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
    <label>Password</label><input type="password" name="password" id="password" required>
    <div class="strength" id="strength"></div>
    <label>Rudia Password</label><input type="password" name="password2" required>
    <button class="btn">Jisajili</button>
  </form>
  <p class="muted">Tayari una akaunti? <a href="<?= BASE_URL ?>/login.php">Ingia</a></p>
</div>
<?php require __DIR__ . '/views/footer.php'; ?>
