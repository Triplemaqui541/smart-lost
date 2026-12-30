<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['admin']);
$title = 'Watumiaji';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $uid = (int)($_POST['user_id'] ?? 0);
    $target = User::find($uid);
    if ($target) {
        if (($_POST['action'] ?? '') === 'role') {
            $role = $_POST['role'] ?? '';
            if (!in_array($role, ['admin', 'teacher', 'student'], true)) {
                flash('error', 'Role si sahihi.');
            } elseif ($uid === (int)$_SESSION['user_id']) {
                flash('error', 'Huwezi kubadili role yako mwenyewe.');
            } else {
                User::setRole($uid, $role);
                AuditLog::log((int)$_SESSION['user_id'], 'ROLE_CHANGE', $target['email'] . ' -> ' . $role);
                flash('success', 'Role imebadilishwa.');
            }
        } elseif (($_POST['action'] ?? '') === 'unlock') {
            User::unlock($uid);
            AuditLog::log((int)$_SESSION['user_id'], 'ACCOUNT_UNLOCKED', $target['email']);
            flash('success', 'Akaunti imefunguliwa.');
        }
    }
    redirect('admin/users.php');
}
$users = User::all();
require __DIR__ . '/../views/header.php';
?>
<div class="card">
  <h2>Usimamizi wa Watumiaji</h2>
  <div class="table-wrap">
  <table>
    <tr><th>Jina</th><th>Email</th><th>Role</th><th>Hali</th><th>Vitendo</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
      <td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td>
      <td>
        <form method="post" class="inline">
          <?= csrf_field() ?><input type="hidden" name="action" value="role">
          <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
          <select name="role" style="width:auto">
            <?php foreach (['admin', 'teacher', 'student'] as $r): ?>
              <option value="<?= $r ?>" <?= $u['role'] === $r ? 'selected' : '' ?>><?= $r ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn small">Badili</button>
        </form>
      </td>
      <td><?= $u['is_locked'] ? '<span class="badge red">Imefungwa</span>' : '<span class="badge">Sawa</span>' ?></td>
      <td>
        <?php if ($u['is_locked'] || $u['failed_attempts'] > 0): ?>
        <form method="post" class="inline">
          <?= csrf_field() ?><input type="hidden" name="action" value="unlock">
          <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
          <button class="btn small gray">Fungua</button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
  </div>
</div>
<?php require __DIR__ . '/../views/footer.php'; ?>
