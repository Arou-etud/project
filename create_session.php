<?php
require_once 'db_connect.php';
$pdo = connectDB();

$errors = [];
$success = "";
$created_id = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = trim($_POST['course_id'] ?? '');
    $group_id = trim($_POST['group_id'] ?? '');
    $opened_by = trim($_POST['opened_by'] ?? '');
    $date = trim($_POST['date'] ?? date('Y-m-d'));

    if ($course_id === '' || !is_numeric($course_id)) $errors[] = "Course ID is required.";
    if ($group_id === '' || !is_numeric($group_id)) $errors[] = "Group ID is required.";
    if ($opened_by === '' || !is_numeric($opened_by)) $errors[] = "Opened by (prof ID) is required.";

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO attendance_sessions (course_id, group_id, date, opened_by, status) VALUES (?, ?, ?, ?, 'open')");
            $stmt->execute([(int)$course_id, (int)$group_id, $date, (int)$opened_by]);
            $created_id = $pdo->lastInsertId();
            $success = "Session created with ID: " . $created_id;
        } catch (PDOException $e) {
            $errors[] = "DB error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Create Session</title>
    <style>
        body{font-family:Arial;background:linear-gradient(135deg,#11998e,#38ef7d);min-height:100vh;display:flex;align-items:center;justify-content:center;margin:0}
        .card{background:#fff;padding:22px;border-radius:12px;width:420px;box-shadow:0 10px 30px rgba(0,0,0,0.12)}
        input{width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #ddd;background:#f7f7f7}
        button{width:100%;padding:10px;background:#11998e;border:none;color:#fff;border-radius:8px;font-weight:700;cursor:pointer}
        .msg{padding:10px;border-radius:8px;margin-bottom:12px;text-align:center;font-weight:700}
        .err{background:#ffe6e6;color:#900}
        .ok{background:#e6ffe6;color:#060}
    </style>
</head>
<body>
<div class="card">
    <h2>Create Attendance Session</h2>

    <?php if(!empty($errors)): ?><div class="msg err"><?php echo implode("<br>", array_map('htmlspecialchars',$errors)); ?></div><?php endif; ?>
    <?php if($success): ?><div class="msg ok"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <form method="post" action="">
        <input name="course_id" placeholder="Course ID" value="<?php echo htmlspecialchars($_POST['course_id'] ?? ''); ?>">
        <input name="group_id" placeholder="Group ID" value="<?php echo htmlspecialchars($_POST['group_id'] ?? ''); ?>">
        <input name="opened_by" placeholder="Opened by (Professor ID)" value="<?php echo htmlspecialchars($_POST['opened_by'] ?? ''); ?>">
        <input name="date" type="date" value="<?php echo htmlspecialchars($_POST['date'] ?? date('Y-m-d')); ?>">
        <button type="submit">Create Session</button>
    </form>
    <?php if($created_id): ?>
        <p style="margin-top:10px">You can now <a href="take_attendance.php?session_id=<?php echo $created_id; ?>">take attendance for session <?php echo $created_id; ?></a></p>
    <?php endif; ?>
</div>
</body>
</html>
