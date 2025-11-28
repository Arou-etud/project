<?php
require_once 'db_connect.php';
$pdo = connectDB();

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $session_id = trim($_POST['session_id'] ?? '');
    if ($session_id === '' || !is_numeric($session_id)) $errors[] = "Session ID required.";
    else {
        $stmt = $pdo->prepare("UPDATE attendance_sessions SET status='closed' WHERE id=?");
        $stmt->execute([(int)$session_id]);
        $success = "Session closed.";
    }
}

// fetch open sessions for convenience
$sessions = $pdo->query("SELECT * FROM attendance_sessions ORDER BY date DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Close Session</title>
    <style>
        body{font-family:Arial;background:linear-gradient(135deg,#6a82fb,#fc5c7d);min-height:100vh;margin:0;display:flex;align-items:center;justify-content:center}
        .card{background:#fff;padding:20px;border-radius:12px;width:540px;box-shadow:0 10px 30px rgba(0,0,0,0.12)}
        select,input{width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #ddd;background:#f7f7f7}
        button{width:100%;padding:10px;background:#6a82fb;border:none;color:#fff;border-radius:8px;font-weight:700;cursor:pointer}
        .msg{padding:10px;margin-bottom:10px;border-radius:8px}
        .err{background:#ffe6e6;color:#900}
        .ok{background:#e6ffe6;color:#060}
        table{width:100%;border-collapse:collapse;margin-top:10px}
        th,td{padding:8px;border-bottom:1px solid #eee}
    </style>
</head>
<body>
<div class="card">
    <h2>Close Session</h2>

    <?php if(!empty($errors)): ?><div class="msg err"><?php echo implode("<br>", array_map('htmlspecialchars',$errors)); ?></div><?php endif; ?>
    <?php if($success): ?><div class="msg ok"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <form method="post" action="">
        <select name="session_id">
            <option value="">-- Select session to close --</option>
            <?php foreach($sessions as $s): ?>
                <option value="<?php echo $s['id']; ?>">ID <?php echo $s['id']; ?> — <?php echo htmlspecialchars($s['date']); ?> — group <?php echo $s['group_id']; ?> — <?php echo $s['status']; ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Close Selected Session</button>
    </form>

    <h3 style="margin-top:12px">All Sessions</h3>
    <table>
        <tr><th>ID</th><th>Date</th><th>Course</th><th>Group</th><th>Status</th></tr>
        <?php foreach($sessions as $s): ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><?php echo htmlspecialchars($s['date']); ?></td>
                <td><?php echo $s['course_id']; ?></td>
                <td><?php echo $s['group_id']; ?></td>
                <td><?php echo $s['status']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
