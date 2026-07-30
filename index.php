<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>University Portal</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>🎓 University Portal</h1>
    <p class="subtitle">Teacher & Student Registration System</p>

    <div class="role-select">
        <a href="teacher_signup.php" class="role-card">
            <span>👨‍🏫</span>
            Teacher<br>Sign Up
        </a>
        <a href="student_signup.php" class="role-card">
            <span>🎓</span>
            Student<br>Sign Up
        </a>
    </div>

    <div class="link-row">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>
</body>
</html>
