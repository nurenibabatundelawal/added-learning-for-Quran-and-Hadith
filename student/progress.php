<?php
require_once __DIR__ . '/../php/auth.php';
require_once __DIR__ . '/../php/db_connect.php';
require_login();

$user_id = $_SESSION['user_id'];

// Fetch quiz history
$stmt = db_prepare("SELECT score, total_questions, created_at FROM quiz_results WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$results = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Progress</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<section class="progress-container">
    <div class="progress-card">
        <h2>📊 My Progress</h2>
        <a href="index.php" class="btn-back">⬅ Back to Dashboard</a>

        <?php if ($results->num_rows === 0): ?>
            <p>You haven't taken any quizzes yet.</p>
        <?php else: ?>

        <table class="progress-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Score</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $results->fetch_assoc()): ?>
                <?php 
                    $percent = round(($row['score'] / $row['total_questions']) * 100);
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['created_at']) ?></td>
                    <td><?= $row['score'] ?> / <?= $row['total_questions'] ?></td>
                    <td><?= $percent ?>%</td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

        <?php endif; ?>
    </div>
</section>

<style>
    body {
        margin: 0;
        background: #f4f7f8;
        font-family: Arial, sans-serif;
    }
    .progress-container {
        display: flex;
        justify-content: center;
        padding: 40px 20px;
    }
    .progress-card {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        width: 100%;
        max-width: 900px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    h2 {
        margin-bottom: 20px;
        color: #0a6847;
    }
    .btn-back {
        display: inline-block;
        margin-bottom: 20px;
        text-decoration: none;
        background: #0a6847;
        color: #fff;
        padding: 8px 16px;
        border-radius: 6px;
    }
    .progress-table {
        width: 100%;
        border-collapse: collapse;
    }
    .progress-table th, .progress-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    .progress-table th {
        background: #0a6847;
        color: #fff;
    }
    .progress-table tr:hover {
        background: #f1f1f1;
    }
</style>

</body>
</html>