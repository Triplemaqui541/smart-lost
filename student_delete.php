<?php
require __DIR__ . '/includes/bootstrap.php';
require_role(['admin', 'teacher']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('students.php');
csrf_check();
$id = (int)($_POST['id'] ?? 0);
$s = Student::find($id);
if ($s) {
    Student::delete($id);
    AuditLog::log((int)$_SESSION['user_id'], 'STUDENT_DELETE', 'ID ' . $id . ' (' . $s['reg_no'] . ')');
    flash('success', 'Rekodi imefutwa.');
}
redirect('students.php');
