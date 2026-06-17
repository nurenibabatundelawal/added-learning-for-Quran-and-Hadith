<?php
require_once __DIR__ . '/../php/auth.php';
require_once __DIR__ . '/../php/db_connect.php';
require_login();

// Fetch quiz questions from DB
$stmt = db_prepare("SELECT id, question, option_a, option_b, option_c, option_d FROM quiz ORDER BY id ASC");
$stmt->execute();
$questions = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz - CAL Quran & Hadith</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<section class="quiz-container">
    <div class="quiz-card">
        <h2>📝 Quran & Hadith Quiz</h2>
        <a href="index.php" class="btn-back">⬅ Back to Dashboard</a>

        <?php if ($questions->num_rows === 0): ?>
            <p>No quiz available at the moment.</p>
        <?php else: ?>

        <form action="submit_quiz.php" method="post">
            <?php while ($q = $questions->fetch_assoc()): ?>
                <div class="quiz-item">
                    <h3>Q<?= $q['id'] ?>. <?= htmlspecialchars($q['question']) ?></h3>

                    <label><input type="radio" name="answer[<?= $q['id'] ?>]" value="A" required> <?= htmlspecialchars($q['option_a']) ?></label><br>
                    <label><input type="radio" name="answer[<?= $q['id'] ?>]" value="B"> <?= htmlspecialchars($q['option_b']) ?></label><br>
                    <label><input type="radio" name="answer[<?= $q['id'] ?>]" value="C"> <?= htmlspecialchars($q['option_c']) ?></label><br>
                    <label><input type="radio" name="answer[<?= $q['id'] ?>]" value="D"> <?= htmlspecialchars($q['option_d']) ?></label>
                </div>
            <?php endwhile; ?>

            <button type="submit" class="btn-submit">Submit Quiz</button>
        </form>

        <?php endif; ?>
    </div>
</section>

<style>
    body {
        margin: 0;
        background: #eef2f3;
        font-family: Arial, sans-serif;
    }
    .quiz-container {
        display: flex;
        justify-content: center;
        padding: 30px 20px;
    }
    .quiz-card {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        width: 100%;
        max-width: 900px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    h2 {
        margin: 0 0 15px;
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
    .quiz-item {
        background: #f9f9f9;
        border-left: 5px solid #0a6847;
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
    }
    h3 {
        color: #333;
        font-size: 18px;
    }
    label {
        font-size: 15px;
        color: #555;
    }
    .btn-submit {
        background: #0a6847;
        color: #fff;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        margin-top: 20px;
    }
    .btn-submit:hover {
        background: #064d35;
    }
</style>

</body>
</html>