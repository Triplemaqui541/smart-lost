<?php
require __DIR__ . '/includes/bootstrap.php';
require_role(['admin', 'teacher']);
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$student = $id ? Student::find($id) : null;
if ($id && !$student) { http_response_code(404); exit('Mwanafunzi hapatikani.'); }
$title = $student ? 'Hariri Mwanafunzi' : 'Mwanafunzi Mpya';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d = [
        'reg_no' => trim($_POST['reg_no'] ?? ''),
        'name'   => trim($_POST['name'] ?? ''),
        'email'  => strtolower(trim($_POST['email'] ?? '')),
        'course' => trim($_POST['course'] ?? ''),
    ];
    if (!preg_match('/^[A-Za-z0-9\/\-]{3,30}$/', $d['reg_no'])) {
        flash('error', 'Reg No: herufi/namba/-// tu (3 hadi 30).');
    } elseif (mb_strlen($d['name']) < 2 || mb_strlen($d['name']) > 100) {
        flash('error', 'Jina lazima liwe herufi 2 hadi 100.');
    } elseif (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Email si sahihi.');
    } elseif (mb_strlen($d['course']) < 2 || mb_strlen($d['course']) > 100) {
        flash('error', 'Kozi lazima iwe herufi 2 hadi 100.');
    } else {
        try {
            if ($student) {
                Student::update($id, $d);
                AuditLog::log((int)$_SESSION['user_id'], 'STUDENT_UPDATE', 'ID ' . $id . ' (' . $d['reg_no'] . ')');
            } else {
                $newId = Student::create($d, (int)$_SESSION['user_id']);
                AuditLog::log((int)$_SESSION['user_id'], 'STUDENT_CREATE', 'ID ' . $newId . ' (' . $d['reg_no'] . ')');
            }
            flash('success', 'Imehifadhiwa.');
            redirect('students.php');
        } catch (PDOException $ex) {
            flash('error', $ex->getCode() === '23000' ? 'Reg No tayari ipo.' : 'Imeshindikana kuhifadhi.');
        }
    }
    $student = array_merge($student ?? [], $d);
}
require __DIR__ . '/views/header.php';
?>
<div class="card auth">
  <h2><?= e($title) ?></h2>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
    <label>Reg No</label><input name="reg_no" value="<?= e($student['reg_no'] ?? '') ?>" required>
    <label>Jina</label><input name="name" value="<?= e($student['name'] ?? '') ?>" required>
    <label>Email</label><input type="email" name="email" value="<?= e($student['email'] ?? '') ?>" required>
    <label>Kozi</label><input name="course" value="<?= e($student['course'] ?? '') ?>" required>
    <button class="btn">Hifadhi</button>
    <a class="btn gray" href="<?= BASE_URL ?>/students.php">Ghairi</a>
  </form>
</div>
<?php require __DIR__ . '/views/footer.php'; ?>
