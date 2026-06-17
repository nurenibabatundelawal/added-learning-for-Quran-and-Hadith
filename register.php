<?php
require_once __DIR__ . '/php/auth.php';
require_once __DIR__ . '/php/db_connect.php';

// If already logged in, redirect
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm'] ?? '');

    // Basic validation
    if ($username === '' || $email === '' || $password === '' || $confirm === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {

        // Check if username already exists
        $check = db_prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        if (!$check) {
            die("Prepare failed (username check): " . $mysqli->error);
        }

        $check->bind_param('s', $username);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;

        if ($exists) {
            $error = 'Username already taken.';
        } else {

            // Hash password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $stmt = db_prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'student')");
            if (!$stmt) {
                die("Prepare failed (insert): " . $mysqli->error);
            }

            $stmt->bind_param('sss', $username, $email, $hashed);

            if (!$stmt->execute()) {
                // SHOW REAL SQL ERROR
                $error = "Registration error: " . $stmt->error;
            } else {
                $success = 'Registration successful! You can now log in.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - CAL Quran & Hadith</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <section class="form-container">
        <form method="POST" class="form-card">
            <h2>Create Account</h2>

            <?php if ($error): ?>
                <p class="error-msg"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <?php if ($success): ?>
                <p class="success-msg"><?= htmlspecialchars($success) ?></p>
            <?php endif; ?>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm" required>
            </div>

            <button type="submit" class="btn">Register</button>

            <p class="small-text">Already have an account? <a href="login.php">Login</a></p>
        </form>
    </section>
</body>
</html>
