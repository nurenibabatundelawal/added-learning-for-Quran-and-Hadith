<?php
// Start session
session_start();

// Include database connection (procedural)
require_once __DIR__ . '/../php/db_connect.php'; // adjust path if needed

$error = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form inputs
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    // Validate inputs
    if ($username === '' || $password === '') {
        $error = 'All fields are required.';
    } else {
        // Prepare SQL statement
        $sql = "SELECT id, password, role FROM users WHERE username = ? AND role = 'student' LIMIT 1";
        $stmt = mysqli_prepare($mysqli, $sql);

        if (!$stmt) {
            die("SQL Prepare failed: " . mysqli_error($mysqli));
        }

        // Bind parameters
        mysqli_stmt_bind_param($stmt, "s", $username);

        // Execute statement
        mysqli_stmt_execute($stmt);

        // Get result
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        // Check if user exists
        if (!$user) {
            $error = "No student found with that username.";
        } else {
            // Verify password (hashed)
            if (password_verify($password, $user['password'])) {
                $_SESSION['student_id'] = $user['id'];
                $_SESSION['role'] = 'student';

                // Redirect to index.php in the same folder
                header("Location: index.php");
                exit;
            } else {
                $error = "Invalid password.";
            }
        }

        // Close statement
        mysqli_stmt_close($stmt);
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>

<style>
/* =============================== */
/* STUDENT LOGIN – GREEN THEME     */
/* =============================== */

body {
    margin: 0;
    background: #eef7f1;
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
    background: #fff;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.10);
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    color: #0a6847;
}

label {
    font-size: 14px;
    color: #333;
}

input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    transition: 0.2s ease;
}

input:focus {
    border-color: #0a6847;
    box-shadow: 0 0 5px rgba(10, 104, 71, 0.4);
}

.btn {
    width: 100%;
    padding: 13px;
    background: #0a6847;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 17px;
    cursor: pointer;
}

.btn:hover {
    background: #085c3d;
}

.error-msg {
    background: #ffdddd;
    padding: 12px;
    border-left: 4px solid #e00000;
    color: #b10000;
    border-radius: 5px;
    margin-bottom: 18px;
}
</style>

</head>
<body>
<section class="form-container">
<form method="POST" class="form-card">

<h2>Student Login</h2>

<?php if ($error): ?>
<p class="error-msg"><?= $error ?></p>
<?php endif; ?>

<div class="form-group">
<label>Username</label>
<input type="text" name="username">
</div>

<div class="form-group" style="margin-top: 10px;">
<label>Password</label>
<input type="password" name="password">
</div>

<button class="btn" style="margin-top: 20px;">Login</button>
<a href="register.php"></a>
 <p class="small-text">Already have an account? <a href="../register.php">Login</a></p>

</form>
</section>
</body>
</html>
