<?php
require_once __DIR__ . '/../php/auth.php';
require_once __DIR__ . '/../php/db_connect.php';
require_login();

// Check admin role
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
    $book = trim($_POST['book'] ?? '');
    $hadith_text = trim($_POST['hadith_text'] ?? '');
    $explanation = trim($_POST['explanation'] ?? '');

    if ($book === '' || $hadith_text === '') {
        $error = 'Book and Hadith text are required.';
    } else {
        $stmt = db_prepare("INSERT INTO hadith (book, hadith_text, explanation) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $book, $hadith_text, $explanation);
        if ($stmt->execute()) {
            $success = 'Hadith added successfully.';
        } else {
            $error = 'Failed to add Hadith.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Hadith - Admin</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<section class="upload-container">
    <div class="upload-card">
        <h2>📘 Upload Hadith</h2>
        <a href="index.php" class="btn-back">⬅ Back to Dashboard</a>

        <?php if ($error): ?>
            <p class="error-msg"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <?php if ($success): ?>
            <p class="success-msg"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <form method="POST" class="upload-form">
            <div class="form-group">
                <label>Book Name</label>
                <input type="text" name="book" required>
            </div>

            <div class="form-group">
                <label>Hadith Text</label>
                <textarea name="hadith_text" rows="5" required></textarea>
            </div>

            <div class="form-group">
                <label>Explanation (optional)</label>
                <textarea name="explanation" rows="3"></textarea>
            </div>

            <button type="submit" class="btn-submit">Add Hadith</button>
        </form>
    </div>
</section>

<style>
    body { margin:0; background:#f4f7f8; font-family:Arial,sans-serif; }
    .upload-container { display:flex; justify-content:center; padding:40px 20px; }
    .upload-card { background:#fff; padding:30px; border-radius:12px; max-width:600px; width:100%; box-shadow:0 4px 20px rgba(0,0,0,0.1); }
    h2 { margin-bottom:15px; color:#0a6847; }
    .btn-back { display:inline-block; margin-bottom:20px; text-decoration:none; background:#0a6847; color:#fff; padding:8px 16px; border-radius:6px; }
    .error-msg { background:#ffdddd; padding:10px; border-left:4px solid #e60000; color:#a10000; margin-bottom:15px; border-radius:4px; }
    .success-msg { background:#ddffdd; padding:10px; border-left:4px solid #009900; color:#006600; margin-bottom:15px; border-radius:4px; }
    .form-group { margin-bottom:15px; }
    label { display:block; margin-bottom:5px; font-size:14px; color:#444; }
    input, textarea { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px; }
    .btn-submit { width:100%; padding:12px; background:#0a6847; color:#fff; border:none; border-radius:6px; font-size:16px; cursor:pointer; }
    .btn-submit:hover { background:#064d35; }
</style>

</body>
</html>
