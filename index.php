<?php
require_once 'db_connect.php';
$pdo = connectDB();

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricule = trim($_POST['matricule'] ?? '');
    $fullname = trim($_POST['fullname'] ?? '');
    $group_id = trim($_POST['group_id'] ?? '');

    if ($matricule === '') $errors[] = "Matricule is required.";
    if ($fullname === '') $errors[] = "Full name is required.";
    if ($group_id === '' || !is_numeric($group_id)) $errors[] = "Group ID is required and must be a number.";

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO students (fullname, matricule, group_id) VALUES (?, ?, ?)");
            $stmt->execute([$fullname, $matricule, (int)$group_id]);
            $success = "Student added successfully.";
            // clear fields
            $matricule = $fullname = $group_id = "";
        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                $errors[] = "Matricule already exists.";
            } else {
                $errors[] = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Student</title>
    <style>
        body{font-family:Arial;background:linear-gradient(135deg,#6a82fb,#fc5c7d);min-height:100vh;display:flex;align-items:center;justify-content:center;margin:0}
        .card{background:#fff;padding:26px;border-radius:12px;width:420px;box-shadow:0 10px 30px rgba(0,0,0,0.15)}
        h2{margin:0 0 12px;text-align:center}
        input{width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #ddd;background:#f7f7f7}
        button{width:100%;padding:10px;border-radius:8px;background:#6a82fb;border:none;color:#fff;font-weight:700;cursor:pointer}
        .msg{padding:10px;border-radius:8px;margin-bottom:12px;text-align:center;font-weight:700}
        .err{background:#ffe6e6;color:#900}
        .ok{background:#e6ffe6;color:#060}
        a.back{display:block;text-align:center;margin-top:12px;color:#666;text-decoration:none}
    </style>
</head>
<body>
    <div class="card">
        <h2>Add Student</h2>

        <?php if(!empty($errors)): ?>
            <div class="msg err"><?php echo implode("<br>", array_map('htmlspecialchars', $errors)); ?></div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="msg ok"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <input name="matricule" placeholder="Matricule" value="<?php echo htmlspecialchars($matricule ?? ''); ?>">
            <input name="fullname" placeholder="Full Name" value="<?php echo htmlspecialchars($fullname ?? ''); ?>">
            <input name="group_id" placeholder="Group ID" value="<?php echo htmlspecialchars($group_id ?? ''); ?>">
            <button type="submit">Add Student</button>
        </form>
        <a class="back" href="list_students.php">View Students</a>
    </div>
</body>
</html>
