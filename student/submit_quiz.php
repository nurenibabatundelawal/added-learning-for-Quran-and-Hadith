<?php
require_once __DIR__ . '/../php/auth.php';
require_once __DIR__ . '/../php/db_connect.php';
require_login();

if (!isset($_POST['answer'])) {
    die('No answers submitted.');
}

$user_id = $_SESSION['user_id'];
$answers = $_POST['answer']; // Array: question_id => choice

$score = 0;
$total = count($answers);

// Prepare statement to fetch correct answer
$stmt = db_prepare("SELECT correct_option FROM quiz WHERE id = ? LIMIT 1");

foreach ($answers as $qid => $selected) {
    $stmt->bind_param('i', $qid);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result && strtoupper($selected) === strtoupper($result['correct_option'])) {
        $score++;
    }
}

// Save result to database
$save = db_prepare("INSERT INTO quiz_results (user_id, score, total_questions, created_at) VALUES (?, ?, ?, NOW())");
$save->bind_param('iii', $user_id, $score, $total);
$save->execute();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<section class="quiz-result-container">
    <div class="quiz-result-card">
        <h2>Quiz Completed!</h2>

        <p class="score-display">Your Score: <strong><?= $score ?></strong> / <?= $total ?></p>

        <p class="msg">
            <?php if ($score == $total): ?>
                🎉 Excellent! You got all questions correct.
            <?php elseif ($score >= $total / 2): ?>
                👍 Good job! Keep practicing.
            <?php else: ?>
                📘 Keep learning! You can improve next time.
            <?php endif; ?>
        </p>

        <a href="quiz.php" class="btn-back">Take Another Quiz</a>
        <a href="progress.php" class="btn-progress">View Progress</a>
        <a href="index.php" class="btn-home">Home</a>
    </div>
</section>

<style>
    body {
        margin: 0;
        background: #eef2f3;
        font-family: Arial, sans-serif;
    }
    .quiz-result-container {
        display: flex;
        justify-content: center;
        padding: 40px 20px;
    }
    .quiz-result-card {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        max-width: 500px;
        width: 100%;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    h2 {
        margin: 0 0 20px;
        color: #0a6847;
    }
    .score-display {
        font-size: 22px;
        color: #222;
    }
    .msg {
        font-size: 16px;
        margin: 20px 0;
        color: #555;
    }
    .btn-back, .btn-progress, .btn-home {
        display: inline-block;
        margin: 10px 5px;
        padding: 10px 20px;
        background: #0a6847;
        color: #fff;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }
    .btn-back:hover, .btn-progress:hover, .btn-home:hover {
        background: #064d35;
    }
</style>

</body>
</html>
