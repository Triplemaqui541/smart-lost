<?php
// Tengeneza admin wa kwanza. FUTA FILE HILI BAADA YA KUTUMIA!
require __DIR__ . '/includes/bootstrap.php';
$title = 'Setup';
if (User::count() > 0) {
    http_response_code(403);
    exit('Setup imeshafanyika. Futa setup.php kwa usalama.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !valid_password($pass)) {
        flash('error', 'Jaza vizuri. Password: herufi 8+, kubwa, ndogo na namba.');
    } else {
        $id = User::create($name, $email, $pass, 'admin');
        AuditLog::log($id, 'ADMIN_CREATED', $email);
        flash('success', 'Admin ameundwa. Futa setup.php kisha ingia.');
        redirect('login.php');
    }
}
require __DIR__ . '/views/header.php';
?>
<div class="card auth">
  <h2>Setup - Admin wa kwanza</h2>
  <form method="post">
    <?= csrf_field() ?>
    <label>Jina</label><input name="name" required>
    <label>Email</label><input type="email" name="email" required>
    <label>Password</label><input type="password" name="password" required>
    <button class="btn">Tengeneza Admin</button>
  </form>
</div>
<?php require __DIR__ . '/views/footer.php'; ?>
