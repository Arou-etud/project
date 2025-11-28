<?php
require_once 'db_connect.php';
$pdo = connectDB();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) die("Invalid ID.");

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();
if (!$student) die("Student not found.");

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $matricule = trim($_POST['matricule'] ?? '');
    $group_id = trim($_POST['group_id'] ?? '');

    if ($fullname === '') $errors[] = "Full name is required.";
    if ($matricule === '') $errors[] = "Matricule is required.";
    if ($group_id === '' || !is_numeric($group_id)) $errors[] = "Group ID is required.";

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE students SET fullname=?, matricule=?, group_id=? WHERE id=?");
            $stmt->execute([$fullname, $matricule, (int)$group_id, $id]);
            $success = "Student updated.";
            // refresh
            $student['fullname'] = $fullname;
            $student['matricule'] = $matricule;
            $student['group_id'] = $group_id;
        } catch (PDOException $e) {
            $errors[] = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Update Student</title>
    <style>
        body{font-family:Arial;background:linear-gradient(135deg,#6a82fb,#fc5c7d);min-height:100vh;display:flex;align-items:center;justify-content:center;margin:0}
        .card{background:#fff;padding:20px;border-radius:12px;width:420px;box-shadow:0 10px 30px rgba(0,0,0,0.15)}
        input{width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #ddd;background:#f7f7f7}
        button{width:100%;padding:10px;border-radius:8px;background:#6a82fb;border:none;color:#fff;font-weight:700;cursor:pointer}
        .msg{padding:10px;border-radius:8px;margin-bottom:12px;text-align:center;font-weight:700}
        .err{background:#ffe6e6;color:#900}
        .ok{background:#e6ffe6;color:#060}
    </style>
</head>
<body>
<div class="card">
    <h2>Update Student</h2>

    <?php if(!empty($errors)): ?><div class="msg err"><?php echo implode("<br>", array_map('htmlspecialchars',$errors)); ?></div><?php endif; ?>
    <?php if($success): ?><div class="msg ok"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <form method="post" action="">
        <input name="fullname" placeholder="Full Name" value="<?php echo htmlspecialchars($student['fullname']); ?>">
        <input name="matricule" placeholder="Matricule" value="<?php echo htmlspecialchars($student['matricule']); ?>">
        <input name="group_id" placeholder="Group ID" value="<?php echo htmlspecialchars($student['group_id']); ?>">
        <button type="submit">Update</button>
    </form>
</div>
</body>
</html>
