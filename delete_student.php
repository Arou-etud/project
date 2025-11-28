<?php
require_once 'db_connect.php';
$pdo = connectDB();

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    // delete related attendance_records first (or rely on FK with CASCADE if set)
    $pdo->prepare("DELETE FROM attendance_records WHERE student_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM students WHERE id = ?")->execute([$id]);
}
header("Location: list_students.php");
exit;
