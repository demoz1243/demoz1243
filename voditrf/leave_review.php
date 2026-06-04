<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$userId = $_SESSION['user_id'];
$requestId = $_GET['request_id'] ?? 0;

$stmt = $pdo->prepare('SELECT * FROM requests WHERE id = ? AND user_id = ? AND status = "Обучение завершено"');
$stmt->execute([$requestId, $userId]);
$request = $stmt->fetch();

if (!$request) {
    die('Невозможно оставить отзыв для этой заявки.');
}

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = trim($_POST['review_text'] ?? '');
    if ($text !== '') {
        $stmt = $pdo->prepare('INSERT INTO reviews (user_id, request_id, text) VALUES (?, ?, ?)');
        $stmt->execute([$userId, $requestId, $text]);
        $success = 'Отзыв сохранён!';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оставить отзыв</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Отзыв о курсе</h2>
    <?php if ($success) echo "<p class='success'>$success</p>"; ?>
    <form method="post">
        <label>Ваш отзыв</label>
        <textarea name="review_text" rows="4" required></textarea>
        <button type="submit">Отправить</button>
    </form>
    <a href="dashboard.php" class="back-link">← Назад</a>
</div>
</body>
</html>