<?php
session_start();
require_once "config/db.php";

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $teacher_id  = trim($_POST["teacher_id"]);
    $full_name   = trim($_POST["full_name"]);
    $email       = trim($_POST["email"]);
    $department  = trim($_POST["department"]);
    $designation = trim($_POST["designation"]);
    $password    = $_POST["password"];
    $confirm     = $_POST["confirm_password"];

    // ---------- Validation ----------
    if ($teacher_id === "" || $full_name === "" || $email === "" || $department === "" || $designation === "" || $password === "") {
        $errors[] = "All fields are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }
    if ($password !== $confirm) {
        $errors[] = "Password and Confirm Password do not match.";
    }

    // ---------- Check duplicates ----------
    if (empty($errors)) {
        $check = $pdo->prepare("SELECT id FROM teachers WHERE teacher_id = ? OR email = ?");
        $check->execute([$teacher_id, $email]);
        if ($check->rowCount() > 0) {
            $errors[] = "A teacher with this Teacher ID or Email already exists.";
        }
    }

    // ---------- Insert into database ----------
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO teachers (teacher_id, full_name, email, department, designation, password)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$teacher_id, $full_name, $email, $department, $designation, $hashedPassword]);

        $success = "Registration successful! You can now login.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teacher Sign Up</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>👨‍🏫 Teacher Sign Up</h1>
    <p class="subtitle">Register as a teacher</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="POST" action="teacher_signup.php">
        <div>
            <label>Teacher ID</label>
            <input type="text" name="teacher_id" value="<?php echo isset($teacher_id) ? htmlspecialchars($teacher_id) : ''; ?>" required>
        </div>
        <div>
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?php echo isset($full_name) ? htmlspecialchars($full_name) : ''; ?>" required>
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
        </div>
        <div>
            <label>Department</label>
            <input type="text" name="department" value="<?php echo isset($department) ? htmlspecialchars($department) : ''; ?>" required>
        </div>
        <div>
            <label>Designation</label>
            <input type="text" name="designation" placeholder="e.g. Assistant Professor" value="<?php echo isset($designation) ? htmlspecialchars($designation) : ''; ?>" required>
        </div>
        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <div>
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>
        </div>
        <button type="submit">Register</button>
    </form>

    <div class="link-row">
        Already registered? <a href="login.php">Login here</a><br>
        <a href="index.php">← Back to Home</a>
    </div>
</div>
</body>
</html>
