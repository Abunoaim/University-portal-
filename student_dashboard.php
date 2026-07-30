<?php
session_start();
require_once "config/db.php";

// ---------- Protect this page ----------
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$student = $stmt->fetch();

// Fetch the teacher this student selected
$stmt2 = $pdo->prepare("SELECT * FROM teachers WHERE teacher_id = ?");
$stmt2->execute([$student["teacher_id"]]);
$teacher = $stmt2->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container wide">
    <div class="navbar">
        <h2>🎓 Welcome, <?php echo htmlspecialchars($student["full_name"]); ?></h2>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <h2 style="text-align:left; margin-bottom:15px;">My Profile</h2>
    <div class="info-grid">
        <div class="info-item"><div class="label">Student ID</div><div class="value"><?php echo htmlspecialchars($student["student_id"]); ?></div></div>
        <div class="info-item"><div class="label">Email</div><div class="value"><?php echo htmlspecialchars($student["email"]); ?></div></div>
        <div class="info-item"><div class="label">Phone</div><div class="value"><?php echo htmlspecialchars($student["phone"]); ?></div></div>
        <div class="info-item"><div class="label">Department</div><div class="value"><?php echo htmlspecialchars($student["department"]); ?></div></div>
        <div class="info-item"><div class="label">Semester</div><div class="value"><?php echo htmlspecialchars($student["semester"]); ?></div></div>
    </div>

    <h2 style="text-align:left; margin:30px 0 15px;">My Teacher</h2>
    <?php if ($teacher): ?>
        <div class="info-grid">
            <div class="info-item"><div class="label">Teacher ID</div><div class="value"><?php echo htmlspecialchars($teacher["teacher_id"]); ?></div></div>
            <div class="info-item"><div class="label">Name</div><div class="value"><?php echo htmlspecialchars($teacher["full_name"]); ?></div></div>
            <div class="info-item"><div class="label">Email</div><div class="value"><?php echo htmlspecialchars($teacher["email"]); ?></div></div>
            <div class="info-item"><div class="label">Department</div><div class="value"><?php echo htmlspecialchars($teacher["department"]); ?></div></div>
            <div class="info-item"><div class="label">Designation</div><div class="value"><?php echo htmlspecialchars($teacher["designation"]); ?></div></div>
        </div>
    <?php else: ?>
        <p style="color:#6b7280;">Teacher information not found.</p>
    <?php endif; ?>
</div>
</body>
</html>
