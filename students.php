<?php
require __DIR__ . '/includes/bootstrap.php';
require_role(['admin', 'teacher']);
$title = 'Wanafunzi';
$q = trim($_GET['q'] ?? '');
$students = Student::all($q);
require __DIR__ . '/views/header.php';
?>
<div class="card">
  <h2>Orodha ya Wanafunzi</h2>
  <form class="row" method="get">
    <input name="q" placeholder="Tafuta reg no, jina au kozi" value="<?= e($q) ?>">
    <button class="btn small">Tafuta</button>
    <a class="btn small" href="<?= BASE_URL ?>/student_form.php">+ Mpya</a>
  </form>
  <div class="table-wrap">
  <table>
    <tr><th>Reg No</th><th>Jina</th><th>Email</th><th>Kozi</th><th>Vitendo</th></tr>
    <?php foreach ($students as $s): ?>
    <tr>
      <td><?= e($s['reg_no']) ?></td><td><?= e($s['name']) ?></td>
      <td><?= e($s['email']) ?></td><td><?= e($s['course']) ?></td>
      <td>
        <a class="btn small gray" href="<?= BASE_URL ?>/student_form.php?id=<?= (int)$s['id'] ?>">Hariri</a>
        <form method="post" action="<?= BASE_URL ?>/student_delete.php" class="inline" data-confirm="Una uhakika unataka kufuta?">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
          <button class="btn small red">Futa</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$students): ?><tr><td colspan="5" class="muted">Hakuna rekodi.</td></tr><?php endif; ?>
  </table>
  </div>
</div>
<?php require __DIR__ . '/views/footer.php'; ?>
