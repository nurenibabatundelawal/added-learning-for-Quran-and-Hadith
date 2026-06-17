<?php
session_start();
require_once __DIR__ . '/../php/db_connect.php';

$error = "";

// DEBUG: check database connection
if (!$mysqli) {
    die("Database connection failed");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // DEBUG: check POST values
    // echo "Username: $username <br> Password: $password <br>"; exit;

    // Use direct mysqli prepare
    $stmt = $mysqli->prepare("SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
    if (!$stmt) {
        die("SQL Prepare failed: " . $mysqli->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $user, $db_password, $role);
        $stmt->fetch();

        // Trim DB values to remove invisible spaces
        $db_password = trim($db_password);
        $role = trim($role);

        // DEBUG: see values from DB
        // echo "DB Password: $db_password | Role: $role"; exit;

        // Check password and role
        if ($password === $db_password && strtolower($role) === 'admin') {
            $_SESSION['admin_id'] = $id;
            $_SESSION['admin_username'] = $user;
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid admin username or password.";
        }
    } else {
        $error = "Invalid admin username or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
<style>
body {
    margin: 0;
    background: #eaf1fb;
    font-family: "Segoe UI", Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.form-container {
    width: 100%;
    max-width: 420px;
    padding: 10px;
}
.form-card {
    background: white;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.12);
    border-top: 6px solid #1e4fa3;
}
h2 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    color: #1e4fa3;
}
label {
    font-size: 14px;
    color: #222;
}
input {
    width: 100%;
    padding: 12px;
    border: 1px solid #b5c7db;
    border-radius: 6px;
    transition: 0.2s ease;
}
input:focus {
    border-color: #1e4fa3;
    box-shadow: 0 0 5px rgba(30, 79, 163, 0.4);
}
.btn {
    width: 100%;
    padding: 13px;
    background: #1e4fa3;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 17px;
    cursor: pointer;
}
.btn:hover {
    background: #143a7d;
}
.error-msg {
    background: #ffdddd;
    padding: 12px;
    border-left: 4px solid #d00000;
    color: #a00000;
    border-radius: 5px;
    margin-bottom: 18px;
}
</style>
</head>
<body>
<section class="form-container">
<form method="POST" class="form-card">
<h2>Admin Login</h2>

<?php if ($error): ?>
<p class="error-msg"><?= $error ?></p>
<?php endif; ?>

<div class="form-group">
<label>Username</label>
<input type="text" name="username" required>
</div>

<div class="form-group" style="margin-top: 10px;">
<label>Password</label>
<input type="password" name="password" required>
</div>

<button class="btn" style="margin-top: 20px;">Login</button>
</form>
</section>
</body>
</html>
