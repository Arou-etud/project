<?php
require_once 'db_connect.php';
$pdo = connectDB();

$session_id = isset($_GET['session_id']) ? intval($_GET['session_id']) : 0;
$message = "";
$error = "";

// Fetch open sessions
$sessions = $pdo->query("SELECT * FROM attendance_sessions ORDER BY date DESC")->fetchAll();

// If session chosen, load it
$current_session = null;
if ($session_id) {
    $stmt = $pdo->prepare("SELECT * FROM attendance_sessions WHERE id = ?");
    $stmt->execute([$session_id]);
    $current_session = $stmt->fetch();
    if (!$current_session) {
        $error = "Session not found.";
        $session_id = 0;
    }
}

// If POST => save attendance for provided session
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s_id = intval($_POST['session_id'] ?? 0);
    if ($s_id <= 0) {
        $error = "No session selected.";
    } else {
        // check if attendance already exists for this session
        $exists = $pdo->prepare("SELECT COUNT(*) FROM attendance_records WHERE session_id = ?");
        $exists->execute([$s_id]);
        if ($exists->fetchColumn() > 0) {
            $error = "Attendance for this session has already been taken.";
        } else {
            $statuses = $_POST['status'] ?? [];
            // insert each record
            $insert = $pdo->prepare("INSERT INTO attendance_records (session_id, student_id, status) VALUES (?, ?, ?)");
            $count = 0;
            foreach ($statuses as $student_id => $st) {
                $st = ($st === 'present') ? 'present' : 'absent';
                $insert->execute([$s_id, (int)$student_id, $st]);
                $count++;
            }
            $message = "Attendance saved for $count students.";
            // reload session state
            $stmt = $pdo->prepare("SELECT * FROM attendance_sessions WHERE id = ?");
            $stmt->execute([$s_id]);
            $current_session = $stmt->fetch();
            $session_id = $s_id;
        }
    }
}

// If session selected, load students for that session's group
$students = [];
if ($session_id && $current_session) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE group_id = ? ORDER BY fullname");
    $stmt->execute([$current_session['group_id']]);
    $students = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Take Attendance</title>
    <style>
        body{font-family:Arial;background:linear-gradient(135deg,#6a82fb,#5ee7df);min-height:100vh;margin:0;padding:30px}
        .card{background:#fff;padding:20px;border-radius:12px;max-width:1100px;margin:0 auto;box-shadow:0 12px 30px rgba(0,0,0,0.12)}
        select,input,button{padding:10px;border-radius:8px;border:1px solid #ddd;background:#f7f7f7}
        button{background:#6a82fb;color:#fff;border:none;font-weight:700;cursor:pointer}
        table{width:100%;border-collapse:collapse;margin-top:12px}
        th,td{padding:10px;border-bottom:1px solid #eee}
        th{background:#6a82fb;color:#fff}
        .msg{padding:10px;border-radius:8px;margin-bottom:10px}
        .err{background:#ffe6e6;color:#900}
        .ok{background:#e6ffe6;color:#060}
    </style>
</head>
<body>
<div class="card">
    <h2>Take Attendance</h2>

    <?php if($error): ?><div class="msg err"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if($message): ?><div class="msg ok"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

    <form method="get" action="">
        <label>Select session:</label>
        <select name="session_id" onchange="this.form.submit()">
            <option value="">-- choose session --</option>
            <?php foreach($sessions as $s): ?>
                <option value="<?php echo $s['id']; ?>" <?php echo ($s['id']==$session_id)?'selected':''; ?>>
                    ID <?php echo $s['id']; ?> — <?php echo htmlspecialchars($s['date']); ?> — group <?php echo $s['group_id']; ?> — <?php echo $s['status']; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <noscript><button type="submit">Load</button></noscript>
    </form>

    <?php if($session_id && $current_session): ?>
        <h3>Session ID <?php echo $current_session['id']; ?> — Date <?php echo htmlspecialchars($current_session['date']); ?> — Group <?php echo $current_session['group_id']; ?> (<?php echo $current_session['status']; ?>)</h3>

        <?php if(empty($students)): ?>
            <p>No students found in group <?php echo $current_session['group_id']; ?>.</p>
        <?php else: ?>
            <form method="post" action="">
                <input type="hidden" name="session_id" value="<?php echo $session_id; ?>">
                <table>
                    <tr><th>ID</th><th>Full Name</th><th>Matricule</th><th>Status</th></tr>
                    <?php foreach($students as $st): ?>
                        <tr>
                            <td><?php echo $st['id']; ?></td>
                            <td><?php echo htmlspecialchars($st['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($st['matricule']); ?></td>
                            <td>
                                <select name="status[<?php echo $st['id']; ?>]">
                                    <option value="present">Present</option>
                                    <option value="absent">Absent</option>
                                </select>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <button type="submit" style="margin-top:12px">Submit Attendance</button>
            </form>
        <?php endif; ?>
    <?php else: ?>
        <p>Please select a session to take attendance.</p>
    <?php endif; ?>
</div>
</body>
</html>
