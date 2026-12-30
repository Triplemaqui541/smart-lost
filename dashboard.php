<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$title = 'Dashboard';
$role = $_SESSION['role'];
$me = User::find((int)$_SESSION['user_id']);
require __DIR__ . '/views/header.php';
?>
<h1>Karibu, <?= e($_SESSION['name']) ?></h1>
<p class="muted">Role: <span class="badge"><?= e($role) ?></span></p>

<?php if ($role === 'admin'): ?>
<div class="stats">
  <div class="stat"><b><?= User::count() ?></b>Watumiaji</div>
  <div class="stat"><b><?= Student::count() ?></b>Wanafunzi</div>
  <div class="stat"><b><?= AuditLog::failedCount24h() ?></b>Login zilizoshindwa (saa 24)</div>
</div>
<?php elseif ($role === 'teacher'): ?>
<div class="stats"><div class="stat"><b><?= Student::count() ?></b>Wanafunzi</div></div>
<?php else: ?>
<div class="card">
  <h2>Taarifa zangu</h2>
  <?php $mine = Student::findByEmail($me['email']); ?>
  <?php if (!$mine): ?>
    <p class="muted">Bado hujasajiliwa kama mwanafunzi. Wasiliana na mwalimu/admin.</p>
  <?php else: foreach ($mine as $s): ?>
    <p><b>Reg No:</b> <?= e($s['reg_no']) ?><br><b>Jina:</b> <?= e($s['name']) ?><br><b>Kozi:</b> <?= e($s['course']) ?></p>
  <?php endforeach; endif; ?>
</div>
<?php endif; ?>
<?php require __DIR__ . '/views/footer.php'; ?>
