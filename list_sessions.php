<?php
require_once 'db_connect.php';
$pdo = connectDB();

$sessions = $pdo->query("SELECT * FROM attendance_sessions ORDER BY date DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>List Sessions</title>
    <style>
        body{font-family:Arial;background:linear-gradient(135deg,#11998e,#38ef7d);min-height:100vh;margin:0;padding:20px}
        .wrap{max-width:900px;margin:0 auto;background:#fff;padding:18px;border-radius:10px}
        table{width:100%;border-collapse:collapse}
        th,td{padding:10px;border-bottom:1px solid #eee}
        th{background:#6a82fb;color:#fff}
        a{color:#6a82fb;text-decoration:none}
    </style>
</head>
<body>
<div class="wrap">
    <h2>Sessions <a style="float:right" href="create_session.php">+ Create</a></h2>
    <?php if(empty($sessions)): ?><p>No sessions yet.</p><?php else: ?>
    <table>
        <tr><th>ID</th><th>Date</th><th>Course</th><th>Group</th><th>Opened by</th><th>Status</th><th>Actions</th></tr>
        <?php foreach($sessions as $s): ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><?php echo htmlspecialchars($s['date']); ?></td>
                <td><?php echo $s['course_id']; ?></td>
                <td><?php echo $s['group_id']; ?></td>
                <td><?php echo $s['opened_by']; ?></td>
                <td><?php echo $s['status']; ?></td>
                <td>
                    <a href="take_attendance.php?session_id=<?php echo $s['id']; ?>">Take</a> |
                    <?php if($s['status'] === 'open'): ?>
                        <a href="close_session.php?session_id=<?php echo $s['id']; ?>" onclick="return confirm('Close session <?php echo $s['id']; ?>?');">Close</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</div>
</body>
</html>
