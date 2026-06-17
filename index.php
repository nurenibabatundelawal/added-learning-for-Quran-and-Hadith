<?php
require_once __DIR__ . '/php/auth.php';

// If user already logged in → redirect to correct dashboard
if (is_logged_in()) {
    require_once __DIR__ . '/php/db_connect.php';
    $stmt = db_prepare("SELECT role FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $role = $stmt->get_result()->fetch_assoc()['role'] ?? 'student';

    if ($role === 'admin') {
        header('Location: /admin/index.php');
        exit;
    } else {
        header('Location: /student/index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAL - Quran & Hadith Learning</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<section class="landing-container">
    <div class="card">
        <h1>Computer-Aided Learning<br>for Qur'an & Hadith</h1>
        <p>Select how you want to log in.</p>

        <div class="actions">
            <a href="admin/admin_login.php" class="btn btn-admin">Admin Login</a>
            <a href="http://localhost/aqh/student/login.php
" class="btn btn-student">Student Login</a>
        </div>
    </div>
</section>

<style>
    body {
        margin: 0;
        padding: 0;
        background: #f2f4f3;
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .landing-container {
        text-align: center;
    }

    .card {
        background: #ffffff;
        padding: 45px;
        border-radius: 14px;
        box-shadow: 0 6px 25px rgba(0,0,0,0.15);
        max-width: 500px;
    }

    h1 {
        font-size: 28px;
        margin-bottom: 10px;
        color: #222;
    }

    p {
        color: #555;
        font-size: 16px;
        margin-bottom: 25px;
    }

    .actions {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 15px;
    }

    .btn {
        text-decoration: none;
        padding: 14px 28px;
        border-radius: 8px;
        font-size: 17px;
        font-weight: bold;
        display: inline-block;
        transition: 0.25s ease;
    }

    /* Student (Green) */
    .btn-student {
        background: #0a6847;
        color: #fff;
    }
    .btn-student:hover {
        background: #085c3d;
    }

    /* Admin (Blue) */
    .btn-admin {
        background: #1e4fa3;
        color: #fff;
    }
    .btn-admin:hover {
        background: #153a7c;
    }
</style>

</body>
</html>
