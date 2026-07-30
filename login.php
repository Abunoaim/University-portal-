<?php
session_start();
require_once "config/db.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($email === "" || $password === "") {
        $errors[] = "Both email and password are required.";
    }

    if (empty($errors)) {
        // ---------- First check the teachers table ----------
        $stmt = $pdo->prepare("SELECT * FROM teachers WHERE email = ?");
        $stmt->execute([$email]);
        $teacher = $stmt->fetch();

        if ($teacher && password_verify($password, $teacher["password"])) {
            $_SESSION["role"]       = "teacher";
            $_SESSION["user_id"]    = $teacher["id"];
            $_SESSION["teacher_id"] = $teacher["teacher_id"];
            $_SESSION["full_name"]  = $teacher["full_name"];
            header("Location: teacher_dashboard.php");
            exit;
        }

        // ---------- Then check the students table ----------
        $stmt = $pdo->prepare("SELECT * FROM students WHERE email = ?");
        $stmt->execute([$email]);
        $student = $stmt->fetch();

        if ($student && password_verify($password, $student["password"])) {
            $_SESSION["role"]       = "student";
            $_SESSION["user_id"]    = $student["id"];
            $_SESSION["student_id"] = $student["student_id"];
            $_SESSION["full_name"]  = $student["full_name"];
            header("Location: student_dashboard.php");
            exit;
        }

        // ---------- Neither matched ----------
        $errors[] = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>🔐 Login</h1>
    <p class="subtitle">Login as Teacher or Student</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div>
            <label>Email</label>
            <input type="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
        </div>
        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Login</button>
    </form>

    <div class="link-row">
        New teacher? <a href="teacher_signup.php">Sign up here</a><br>
        New student? <a href="student_signup.php">Sign up here</a><br>
        <a href="index.php">← Back to Home</a>
    </div>
</div>
</body>
</html>
