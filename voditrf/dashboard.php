<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT * FROM requests WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$userId]);
$requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет – Водить.РФ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Добро пожаловать, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h2>

    <!-- Слайдер -->
    <div class="slider">
        <div class="slides" id="slides">
            <div class="slide" style="background-image: url('https://picsum.photos/id/1011/800/320');">Катер</div>
            <div class="slide" style="background-image: url('https://picsum.photos/id/1015/800/320');">Яхта</div>
            <div class="slide" style="background-image: url('https://picsum.photos/id/1035/800/320');">Круизный лайнер</div>
            <div class="slide" style="background-image: url('https://picsum.photos/id/1043/800/320');">Обучение</div>
        </div>
        <button class="slider-btn prev" onclick="changeSlide(-1)">&#9664;</button>
        <button class="slider-btn next" onclick="changeSlide(1)">&#9654;</button>
    </div>

    <h3>Мои заявки</h3>
    <?php if (empty($requests)): ?>
        <p>У вас пока нет заявок.</p>
    <?php else: ?>
    <table>
        <tr><th>Вид транспорта</th><th>Дата начала</th><th>Оплата</th><th>Статус</th><th>Отзыв</th></tr>
        <?php foreach ($requests as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['transport_type']) ?></td>
            <td><?= date('d.m.Y', strtotime($r['start_date'])) ?></td>
            <td><?= htmlspecialchars($r['payment_method']) ?></td>
            <td><?= htmlspecialchars($r['status']) ?></td>
            <td>
                <?php if ($r['status'] === 'Обучение завершено'): ?>
                    <?php
                    $revStmt = $pdo->prepare('SELECT id FROM reviews WHERE request_id = ?');
                    $revStmt->execute([$r['id']]);
                    $hasReview = $revStmt->fetch();
                    ?>
                    <?php if (!$hasReview): ?>
                        <a href="leave_review.php?request_id=<?= $r['id'] ?>">Оставить отзыв</a>
                    <?php else: ?>
                        Отзыв оставлен
                    <?php endif; ?>
                <?php else: ?>
                    —
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
    <a href="new_request.php" class="nav-link"><button>Оформить новую заявку</button></a>
    <a href="logout.php" class="back-link">Выйти</a>
</div>

<script>
let currentSlide = 0;
const slides = document.getElementById('slides');
const totalSlides = 4;

function showSlide(index) {
    currentSlide = (index + totalSlides) % totalSlides;
    slides.style.transform = `translateX(-${currentSlide * 100}%)`;
}
function changeSlide(dir) {
    showSlide(currentSlide + dir);
}
setInterval(() => changeSlide(1), 3000);
</script>
</body>
</html>