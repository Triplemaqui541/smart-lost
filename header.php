<?php $flash = get_flash(); $role = $_SESSION['role'] ?? null; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Karibu') ?> - <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="nav">
  <a class="brand" href="<?= BASE_URL ?>/dashboard.php">🔒 <?= e(APP_NAME) ?></a>
  <?php if ($role): ?>
  <nav>
    <a href="<?= BASE_URL ?>/dashboard.php">Dashboard</a>
    <?php if (in_array($role, ['admin', 'teacher'], true)): ?>
      <a href="<?= BASE_URL ?>/students.php">Wanafunzi</a>
    <?php endif; ?>
    <?php if ($role === 'admin'): ?>
      <a href="<?= BASE_URL ?>/admin/users.php">Watumiaji</a>
      <a href="<?= BASE_URL ?>/admin/audit.php">Audit Log</a>
    <?php endif; ?>
    <form method="post" action="<?= BASE_URL ?>/logout.php" class="inline">
      <?= csrf_field() ?>
      <button class="link" type="submit">Toka (<?= e($_SESSION['name']) ?>)</button>
    </form>
  </nav>
  <?php endif; ?>
</header>
<main class="container">
<?php if ($flash): ?>
  <div class="alert <?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>
