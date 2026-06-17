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

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['question'] ?? '');
    $option_a = trim($_POST['option_a'] ?? '');
    $option_b = trim($_POST['option_b'] ?? '');
    $option_c = trim($_POST['option_c'] ?? '');
    $option_d = trim($_POST['option_d'] ?? '');
    $correct_option = strtoupper(trim($_POST['correct_option'] ?? ''));

    $valid_options = ['A','B','C','D'];

    if ($question === '' || $option_a === '' || $option_b === '' || $option_c === '' || $option_d === '' || !in_array($correct_option, $valid_options)) {
        $error = 'All fields are required and correct option must be A, B, C, or D.';
    } else {
        $stmt = db_prepare("INSERT INTO quiz (question, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssssss', $question, $option_a, $option_b, $option_c, $option_d, $correct_option);
        if ($stmt->execute()) {
            $success = 'Quiz question added successfully.';
        } else {
            $error = 'Failed to add question.';
        }
    }
}

// Fetch existing questions
$questions = db_query("SELECT id, question, option_a, option_b, option_c, option_d, correct_option FROM quiz ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Quiz - Admin</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<section class="quiz-manage-container">
    <div class="quiz-manage-card">
        <h2>📝 Manage Quiz Questions</h2>
        <a href="index.php" class="btn-back">⬅ Back to Dashboard</a>

        <?php if ($error): ?><p class="error-msg"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <?php if ($success): ?><p class="success-msg"><?= htmlspecialchars($success) ?></p><?php endif; ?>

        <form method="POST" class="quiz-form">
            <div class="form-group">
                <label>Question</label>
                <textarea name="question" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>Option A</label>
                <input type="text" name="option_a" required>
            </div>
            <div class="form-group">
                <label>Option B</label>
                <input type="text" name="option_b" required>
            </div>
            <div class="form-group">
                <label>Option C</label>
                <input type="text" name="option_c" required>
            </div>
            <div class="form-group">
                <label>Option D</label>
                <input type="text" name="option_d" required>
            </div>
            <div class="form-group">
                <label>Correct Option (A, B, C, D)</label>
                <input type="text" name="correct_option" maxlength="1" required>
            </div>
            <button type="submit" class="btn-submit">Add Question</button>
        </form>

        <h3>Existing Questions</h3>
        <table class="quiz-table">
            <thead>
                <tr><th>ID</th><th>Question</th><th>A</th><th>B</th><th>C</th><th>D</th><th>Answer</th></tr>
            </thead>
            <tbody>
                <?php while($q = $questions->fetch_assoc()): ?>
                <tr>
                    <td><?= $q['id'] ?></td>
                    <td><?= htmlspecialchars($q['question']) ?></td>
                    <td><?= htmlspecialchars($q['option_a']) ?></td>
                    <td><?= htmlspecialchars($q['option_b']) ?></td>
                    <td><?= htmlspecialchars($q['option_c']) ?></td>
                    <td><?= htmlspecialchars($q['option_d']) ?></td>
                    <td><?= $q['correct_option'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</section>

<style>
body { margin:0; font-family:Arial,sans-serif; background:#f4f7f8; }
.quiz-manage-container { display:flex; justify-content:center; padding:40px 20px; }
.quiz-manage-card { background:#fff; padding:30px; border-radius:12px; max-width:900px; width:100%; box-shadow:0 4px 20px rgba(0,0,0,0.1); }
h2 { margin-bottom:15px; color:#0a6847; }
.btn-back { display:inline-block; margin-bottom:20px; text-decoration:none; background:#0a6847; color:#fff; padding:8px 16px; border-radius:6px; }
.error-msg { background:#ffdddd; padding:10px; border-left:4px solid #e60000; color:#a10000; margin-bottom:15px; border-radius:4px; }
.success-msg { background:#ddffdd; padding:10px; border-left:4px solid #009900; color:#006600; margin-bottom:15px; border-radius:4px; }
.form-group { margin-bottom:15px; }
label { display:block; margin-bottom:5px; font-size:14px; color:#444; }
input, textarea { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px; }
.btn-submit { width:100%; padding:12px; background:#0a6847; color:#fff; border:none; border-radius:6px; font-size:16px; cursor:pointer; margin-bottom:20px; }
.btn-submit:hover { background:#064d35; }
.quiz-table { width:100%; border-collapse:collapse; margin-top:20px; }
.quiz-table th, .quiz-table td { padding:10px; border:1px solid #ddd; text-align:left; font-size:14px; }
.quiz-table th { background:#0a6847; color:#fff; }
.quiz-table tr:hover { background:#f1f1f1; }
</style>

</body>
</html>