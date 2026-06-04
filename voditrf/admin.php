<?php
require 'db.php';
if (empty($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
if (isset($_POST['change_status']) && isset($_POST['request_id']) && isset($_POST['new_status'])) {
    $stmt = $pdo->prepare('UPDATE requests SET status = ? WHERE id = ?');
    $stmt->execute([$_POST['new_status'], $_POST['request_id']]);
    header('Location: admin.php');
    exit;
}
$filter = $_GET['filter'] ?? '';
$sql = 'SELECT r.*, u.full_name, u.email FROM requests r JOIN users u ON r.user_id = u.id';
$params = [];
if ($filter && in_array($filter, ['Новая','Идет обучение','Обучение завершено'])) {
    $sql .= ' WHERE r.status = ?';
    $params[] = $filter;
}
$sql .= ' ORDER BY r.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель администратора – Водить.РФ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Панель администратора</h2>
    <a href="logout.php" class="back-link">Выйти</a>

    <form class="filter-form" method="get">
        <label><strong>Фильтр по статусу:</strong></label>
        <select name="filter" onchange="this.form.submit()">
            <option value="">Все заявки</option>
            <option value="Новая" <?= $filter==='Новая'?'selected':'' ?>>Новая</option>
            <option value="Идет обучение" <?= $filter==='Идет обучение'?'selected':'' ?>>Идет обучение</option>
            <option value="Обучение завершено" <?= $filter==='Обучение завершено'?'selected':'' ?>>Обучение завершено</option>
        </select>
        <noscript><button type="submit" class="btn-sm">Применить</button></noscript>
    </form>

    <?php if (empty($requests)): ?>
        <p>Нет заявок, соответствующих фильтру.</p>
    <?php else: ?>
    <table>
        <tr>
            <th>ID</th><th>ФИО</th><th>Транспорт</th><th>Дата</th><th>Оплата</th><th>Статус</th><th>Действие</th>
        </tr>
        <?php foreach ($requests as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td><?= htmlspecialchars($r['transport_type']) ?></td>
            <td><?= date('d.m.Y', strtotime($r['start_date'])) ?></td>
            <td><?= htmlspecialchars($r['payment_method']) ?></td>
            <td><strong><?= $r['status'] ?></strong></td>
            <td>
                <form method="post" class="status-form">
                    <input type="hidden" name="request_id" value="<?= $r['id'] ?>">
                    <select name="new_status" onchange="if(confirm('Сменить статус на выбранный?')) this.form.submit()">
                        <option value="">Выбрать</option>
                        <option value="Новая" <?= $r['status']=='Новая'?'selected':'' ?>>Новая</option>
                        <option value="Идет обучение" <?= $r['status']=='Идет обучение'?'selected':'' ?>>Идет обучение</option>
                        <option value="Обучение завершено" <?= $r['status']=='Обучение завершено'?'selected':'' ?>>Обучение завершено</option>
                    </select>
                    <input type="hidden" name="change_status" value="1">
                    <noscript><button type="submit" class="btn-sm">OK</button></noscript>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</div>
</body>
</html>