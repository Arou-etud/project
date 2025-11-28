<?php
// dashboard.php
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard - Attendance System</title>
    <style>
        body{font-family:Arial;margin:0;background:linear-gradient(135deg,#6a82fb,#fc5c7d);min-height:100vh;display:flex;align-items:center;justify-content:center}
        .card{background:rgba(255,255,255,0.95);padding:30px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.15);width:760px;}
        h1{text-align:center;margin:0 0 20px;color:#333}
        .grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
        .btn{display:block;padding:12px;border-radius:10px;text-align:center;text-decoration:none;color:#fff;font-weight:700}
        .btn.primary{background:#6a82fb}
        .btn.green{background:#11998e}
        .btn.orange{background:#ff7a59}
        .btn.gray{background:#777}
        p.small{color:#555;margin-top:12px;text-align:center}
    </style>
</head>
<body>
    <div class="card">
        <h1>Attendance System — Dashboard</h1>
        <div class="grid">
            <a class="btn primary" href="add_student.php">Add Student</a>
            <a class="btn green" href="list_students.php">List Students</a>
            <a class="btn orange" href="create_session.php">Create Session</a>
            <a class="btn primary" href="take_attendance.php">Take Attendance</a>
            <a class="btn gray" href="close_session.php">Close Session</a>
            <a class="btn green" href="list_sessions.php">List Sessions</a>
            <a class="btn primary" href="dashboard.php">Refresh</a>
            <a class="btn gray" href="index.php">Home</a>
        </div>
        <p class="small">Algiers University — Advanced Web Programming — 2025/2026</p>
    </div>
</body>
</html>
