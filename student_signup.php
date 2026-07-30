<?php
session_start();
require_once "config/db.php";

$errors = [];
$success = "";

// Fetch list of registered teachers for the dropdown
$teachers = $pdo->query("SELECT teacher_id, full_name, department FROM teachers ORDER BY full_name")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = trim($_POST["student_id"]);
    $full_name  = trim($_POST["full_name"]);
    $email      = trim($_POST["email"]);
    $phone      = trim($_POST["phone"]);
    $department = trim($_POST["department"]);
    $semester   = trim($_POST["semester"]);
    $teacher_id = trim($_POST["teacher_id"]);
    $password   = $_POST["password"];
    $confirm    = $_POST["confirm_password"];

    // ---------- Validation ----------
    if ($student_id === "" || $full_name === "" || $email === "" || $phone === "" ||
        $department === "" || $semester === "" || $teacher_id === "" || $password === "") {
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

    // ---------- Make sure selected Teacher ID actually exists ----------
    if (empty($errors)) {
        $t = $pdo->prepare("SELECT id FROM teachers WHERE teacher_id = ?");
        $t->execute([$teacher_id]);
        if ($t->rowCount() === 0) {
            $errors[] = "Selected Teacher ID does not exist.";
        }
    }

    // ---------- Check duplicates ----------
    if (empty($errors)) {
        $check = $pdo->prepare("SELECT id FROM students WHERE student_id = ? OR email = ?");
        $check->execute([$student_id, $email]);
        if ($check->rowCount() > 0) {
            $errors[] = "A student with this Student ID or Email already exists.";
        }
    }

    // ---------- Insert into database ----------
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO students (student_id, full_name, email, phone, department, semester, teacher_id, password)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$student_id, $full_name, $email, $phone, $department, $semester, $teacher_id, $hashedPassword]);

        $success = "Registration successful! You can now login.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Sign Up</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>🎓 Student Sign Up</h1>
    <p class="subtitle">Register as a student</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if (count($teachers) === 0): ?>
        <div class="alert alert-error">No teachers have registered yet. Please ask a teacher to sign up first.</div>
    <?php endif; ?>

    <form method="POST" action="student_signup.php">
        <div>
            <label>Student ID</label>
            <input type="text" name="student_id" value="<?php echo isset($student_id) ? htmlspecialchars($student_id) : ''; ?>" required>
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
            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>" required>
        </div>
        <div>
            <label>Department</label>
            <input type="text" name="department" value="<?php echo isset($department) ? htmlspecialchars($department) : ''; ?>" required>
        </div>
        <div>
            <label>Semester</label>
            <input type="text" name="semester" placeholder="e.g. 4th" value="<?php echo isset($semester) ? htmlspecialchars($semester) : ''; ?>" required>
        </div>
        <div>
            <label>Select Teacher</label>
            <select name="teacher_id" required>
                <option value="">-- Select your teacher --</option>
                <?php foreach ($teachers as $t): ?>
                    <option value="<?php echo htmlspecialchars($t['teacher_id']); ?>"
                        <?php echo (isset($teacher_id) && $teacher_id === $t['teacher_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($t['teacher_id'] . " - " . $t['full_name'] . " (" . $t['department'] . ")"); ?>
                    </option>
                <?php endforeach; ?>
            </select>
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
