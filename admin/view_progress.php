<?php
require_once __DIR__ . '/../php/auth.php';
require_once __DIR__ . '/../php/db_connect.php';
require_login();

// Admin check
$stmt = db_prepare("SELECT role FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user || $user['role'] !== 'admin') {
    die('Access denied. Admins only.');
}

// Fetch all quiz results with student names
$results = db_query("SELECT qr.id, u.username, qr.score, qr.total_questions, qr.created_at 
                     FROM quiz_results qr 
                     JOIN users u ON qr.user_id = u.id 
                     ORDER BY qr.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Progress - Admin</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<section class="progress-container">
    <div class="progress-card">
        <h2>📊 Student Progress</h2>
        <a href="index.php" class="btn-back">⬅ Back to Dashboard</a>

        <?php if ($results->num_rows === 0): ?>
            <p>No quiz results found.</p>
        <?php else: ?>
            <table class="progress-table">
                <thead>
                    <tr><th>ID</th><th>Student</th><th>Score</th><th>Percentage</th><th>Date</th></tr>
                </thead>
                <tbody>
                <?php while($row = $results->fetch_assoc()): ?>
                    <?php $percent = round(($row['score'] / $row['total_questions'])*100); ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= $row['score'] ?> / <?= $row['total_questions'] ?></td>
                        <td><?= $percent ?>%</td>
                        <td><?= $row['created_at'] ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>

<style>
body { margin:0; background:#f4f7f8; font-family:Arial,sans-serif; }
.progress-container { display:flex; justify-content:center; padding:40px 20px; }
.progress-card { background:#fff; padding:30px; border-radius:12px; max-width:900px; width:100%; box-shadow:0 4px 20px rgba(0,0,0,0.1); }
h2 { margin-bottom:20px; color:#0a6847; }
.btn-back { display:inline-block; margin-bottom:20px; text-decoration:none; background:#0a6847; color:#fff; padding:8px 16px; border-radius:6px; }
.progress-table { width:100%; border-collapse:collapse; }
.progress-table th, .progress-table td { padding:12px; border:1px solid #ddd; text-align:left; font-size:14px; }
.progress-table th { background:#0a6847; color:#fff; }
.progress-table tr:hover { background:#f1f1f1; }
</style>

</body>
</html>
