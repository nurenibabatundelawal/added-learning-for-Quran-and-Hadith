<?php
require_once __DIR__ . '/../php/auth.php';
require_once __DIR__ . '/../php/db_connect.php';
require_login();

// Fetch user details
$stmt = db_prepare("SELECT username FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$username = $user['username'] ?? 'Student';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - CAL Quran & Hadith</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<section class="dashboard-container">
    <div class="dashboard-card">
        <h2>Welcome, <?= htmlspecialchars($username) ?>!</h2>

        <p class="subtitle">Choose what you want to learn today.</p>

        <div class="grid-menu">
            <a href="lesson.php?type=quran" class="menu-item">
                <h3>📖 Qur'an Lessons</h3>
                <p>Read Arabic text, translation, and listen to recitations.</p>
            </a>

            <a href="lesson.php?type=hadith" class="menu-item">
                <h3>📘 Hadith Lessons</h3>
                <p>Study authentic Hadith with explanations.</p>
            </a>

            <a href="quiz.php" class="menu-item">
                <h3>📝 Quizzes</h3>
                <p>Test your understanding of Qur'an and Hadith.</p>
            </a>

            <a href="progress.php" class="menu-item">
                <h3>📊 My Progress</h3>
                <p>Track your scores and completed lessons.</p>
            </a>
        </div>

        <div class="logout-container">
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>
</section>

<style>
    body {
        margin: 0;
        background: #eef2f3;
        font-family: Arial, sans-serif;
    }
    .dashboard-container {
        display: flex;
        justify-content: center;
        padding: 40px 20px;
    }
    .dashboard-card {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        max-width: 900px;
        width: 100%;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    h2 {
        margin-top: 0;
        font-size: 26px;
        color: #0a6847;
    }
    .subtitle {
        margin-bottom: 20px;
        color: #555;
        font-size: 16px;
    }
    .grid-menu {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
    }
    .menu-item {
        display: block;
        background: #f9f9f9;
        padding: 20px;
        border-radius: 10px;
        text-decoration: none;
        color: #333;
        border: 2px solid transparent;
        transition: 0.3s;
    }
    .menu-item:hover {
        border-color: #0a6847;
        background: #eefaf4;
    }
    .menu-item h3 {
        margin-top: 0;
        color: #0a6847;
        font-size: 20px;
    }
    .menu-item p {
        font-size: 14px;
        color: #555;
    }
    .logout-container {
        margin-top: 30px;
        text-align: right;
    }
    .btn-logout {
        padding: 10px 20px;
        background: #b71c1c;
        color: #fff;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.2s;
    }
    .btn-logout:hover {
        background: #9b0000;
    }
</style>

</body>
</html>
