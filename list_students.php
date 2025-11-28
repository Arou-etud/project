<?php
require_once 'db_connect.php';
$pdo = connectDB();

// fetch students
$stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>List Students</title>
    <style>
        body{font-family:Arial;background:linear-gradient(135deg,#11998e,#38ef7d);min-height:100vh;margin:0;padding:30px}
        .wrap{max-width:1000px;margin:0 auto;background:#fff;padding:18px;border-radius:10px;box-shadow:0 12px 30px rgba(0,0,0,0.12)}
        h2{margin:0 0 12px}
        table{width:100%;border-collapse:collapse}
        th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}
        th{background:#6a82fb;color:#fff}
        a.button{padding:8px 12px;border-radius:8px;text-decoration:none;color:#fff;background:#6a82fb;font-weight:700}
        .actions a{margin-right:8px;color:#6a82fb;text-decoration:none}
    </style>
</head>
<body>
<div class="wrap">
    <h2>Students <a style="float:right" class="button" href="add_student.php">+ Add</a></h2>
    <?php if(empty($students)): ?>
        <p>No students found. <a href="add_student.php">Add one</a>.</p>
    <?php else: ?>
    <table>
        <tr><th>ID</th><th>Full Name</th><th>Matricule</th><th>Group</th><th>Actions</th></tr>
        <?php foreach($students as $s): ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><?php echo htmlspecialchars($s['fullname']); ?></td>
                <td><?php echo htmlspecialchars($s['matricule']); ?></td>
                <td><?php echo $s['group_id']; ?></td>
                <td class="actions">
                    <a href="update_student.php?id=<?php echo $s['id']; ?>">Edit</a>
                    |
                    <a href="delete_student.php?id=<?php echo $s['id']; ?>" onclick="return confirm('Delete this student?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</div>
</body>
</html>
