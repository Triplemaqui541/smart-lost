<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role(['admin']);
$title = 'Audit Log';
$filter = trim($_GET['action'] ?? '');
$logs = AuditLog::recent(200, $filter);
$failed = AuditLog::failedByIp();
$actions = AuditLog::actions();
require __DIR__ . '/../views/header.php';
?>
<div class="card">
  <h2>Ripoti: Login zilizoshindwa (saa 24, kwa IP)</h2>
  <div class="table-wrap"><table>
    <tr><th>IP</th><th>Idadi</th><th>Mara ya mwisho</th></tr>
    <?php foreach ($failed as $f): ?>
      <tr><td><?= e($f['ip_address']) ?></td><td><?= (int)$f['total'] ?></td><td><?= e($f['last_try']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$failed): ?><tr><td colspan="3" class="muted">Hakuna.</td></tr><?php endif; ?>
  </table></div>
</div>

<div class="card">
  <h2>Audit Log (200 za mwisho)</h2>
  <form class="row" method="get">
    <select name="action">
      <option value="">Zote</option>
      <?php foreach ($actions as $a): ?>
        <option value="<?= e($a) ?>" <?= $filter === $a ? 'selected' : '' ?>><?= e($a) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn small">Chuja</button>
  </form>
  <div class="table-wrap"><table>
    <tr><th>Muda</th><th>Mtumiaji</th><th>Tukio</th><th>Maelezo</th><th>IP</th></tr>
    <?php foreach ($logs as $l): ?>
      <tr>
        <td><?= e($l['created_at']) ?></td><td><?= e($l['user_name'] ?? '-') ?></td>
        <td><span class="badge"><?= e($l['action']) ?></span></td>
        <td><?= e($l['details']) ?></td><td><?= e($l['ip_address']) ?></td>
      </tr>
    <?php endforeach; ?>
  </table></div>
</div>
<?php require __DIR__ . '/../views/footer.php'; ?>
