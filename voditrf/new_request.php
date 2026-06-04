<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $transport = $_POST['transport_type'] ?? '';
    $date      = $_POST['start_date'] ?? '';
    $payment   = $_POST['payment_method'] ?? '';
    if ($transport && $date && $payment) {
        $stmt = $pdo->prepare('INSERT INTO requests (user_id, transport_type, start_date, payment_method) VALUES (?, ?, ?, ?)');
        $stmt->execute([$_SESSION['user_id'], $transport, $date, $payment]);
        $success = 'Заявка успешно создана!';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новая заявка – Водить.РФ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Оформление заявки на обучение</h2>
    <?php if ($success) echo "<p class='success'>$success</p>"; ?>
    <form method="post">
        <label>Вид транспорта</label>
        <select name="transport_type" required>
            <option value="">-- Выберите --</option>
            <option value="Катер">Катер</option>
            <option value="Круизный лайнер">Круизный лайнер</option>
            <option value="Яхта">Яхта</option>
        </select>
        <label>Дата начала обучения</label>
        <input type="date" name="start_date" required>
        <label>Способ оплаты</label>
        <select name="payment_method" required>
            <option value="">-- Выберите --</option>
            <option value="Банковская карта">Банковская карта</option>
            <option value="Наличные">Наличные</option>
            <option value="Электронный кошелек">Электронный кошелек</option>
        </select>
        <button type="submit">Отправить заявку</button>
    </form>
    <a href="dashboard.php" class="back-link">← Назад в кабинет</a>
</div>
</body>
</html>