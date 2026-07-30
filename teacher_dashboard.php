<?php
session_start();
require_once "config/db.php";

// ---------- Protect this page ----------
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "teacher") {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM teachers WHERE id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$teacher = $stmt->fetch();

// Students who selected this teacher
$stmt2 = $pdo->prepare("SELECT * FROM students WHERE teacher_id = ? ORDER BY full_name");
$stmt2->execute([$teacher["teacher_id"]]);
$myStudents = $stmt2->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teacher Dashboard</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container wide">
    <div class="navbar">
        <h2>👨‍🏫 Welcome, <?php echo htmlspecialchars($teacher["full_name"]); ?></h2>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <h2 style="text-align:left; margin-bottom:15px;">Profile</h2>
    <div class="info-grid">
        <div class="info-item"><div class="label">Teacher ID</div><div class="value"><?php echo htmlspecialchars($teacher["teacher_id"]); ?></div></div>
        <div class="info-item"><div class="label">Email</div><div class="value"><?php echo htmlspecialchars($teacher["email"]); ?></div></div>
        <div class="info-item"><div class="label">Department</div><div class="value"><?php echo htmlspecialchars($teacher["department"]); ?></div></div>
        <div class="info-item"><div class="label">Designation</div><div class="value"><?php echo htmlspecialchars($teacher["designation"]); ?></div></div>
    </div>

    <h2 style="text-align:left; margin:30px 0 15px;">My Students (<?php echo count($myStudents); ?>)</h2>

    <?php if (count($myStudents) === 0): ?>
        <p style="color:#6b7280;">No students have registered under you yet.</p>
    <?php else: ?>
        <table style="width:100%; border-collapse: collapse;">
            <thead>
                <tr style="background:#f0f4fa; text-align:left;">
                    <th style="padding:10px; border-bottom:2px solid #e5e7eb;">Student ID</th>
                    <th style="padding:10px; border-bottom:2px solid #e5e7eb;">Name</th>
                    <th style="padding:10px; border-bottom:2px solid #e5e7eb;">Email</th>
                    <th style="padding:10px; border-bottom:2px solid #e5e7eb;">Department</th>
                    <th style="padding:10px; border-bottom:2px solid #e5e7eb;">Semester</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($myStudents as $s): ?>
                <tr>
                    <td style="padding:10px; border-bottom:1px solid #f0f0f0;"><?php echo htmlspecialchars($s["student_id"]); ?></td>
                    <td style="padding:10px; border-bottom:1px solid #f0f0f0;"><?php echo htmlspecialchars($s["full_name"]); ?></td>
                    <td style="padding:10px; border-bottom:1px solid #f0f0f0;"><?php echo htmlspecialchars($s["email"]); ?></td>
                    <td style="padding:10px; border-bottom:1px solid #f0f0f0;"><?php echo htmlspecialchars($s["department"]); ?></td>
                    <td style="padding:10px; border-bottom:1px solid #f0f0f0;"><?php echo htmlspecialchars($s["semester"]); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
