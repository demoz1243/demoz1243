<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
requireUser();

$uid = $_SESSION['user_id'];
$msg = '';

// Сохранение отзыва (только если статус заявки изменён администратором)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'review') {
    $appId   = (int)($_POST['application_id'] ?? 0);
    $rating  = max(1, min(5, (int)($_POST['rating'] ?? 0)));
    $comment = trim($_POST['comment'] ?? '');

    // Проверяем, что заявка принадлежит пользователю и её статус не "Новая"
    $st = $pdo->prepare('SELECT status FROM applications WHERE id = ? AND user_id = ?');
    $st->execute([$appId, $uid]);
    $app = $st->fetch();

    if ($app && $app['status'] !== 'Новая') {
        $ins = $pdo->prepare(
            'INSERT INTO reviews (application_id, user_id, rating, comment)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment)'
        );
        $ins->execute([$appId, $uid, $rating, $comment]);
        $msg = 'Спасибо! Отзыв сохранён.';
    } else {
        $msg = 'Оставить отзыв можно только после начала обучения.';
    }
}

// История заявок пользователя
$st = $pdo->prepare(
    'SELECT a.*, t.name AS transport, r.rating, r.comment
     FROM applications a
     JOIN transport_types t ON t.id = a.transport_id
     LEFT JOIN reviews r ON r.application_id = a.id
     WHERE a.user_id = ?
     ORDER BY a.created_at DESC'
);
$st->execute([$uid]);
$apps = $st->fetchAll();

function badgeClass($s){
    return ['Новая'=>'badge-new','Идет обучение'=>'badge-progress','Обучение завершено'=>'badge-done'][$s] ?? 'badge-new';
}

$pageTitle = 'Личный кабинет';
$active = 'home';
require __DIR__ . '/includes/header.php';
?>

<h1 class="page-title">Личный кабинет</h1>
<p class="page-sub">Здравствуйте, <?= e($_SESSION['user_name']) ?>! Здесь ваши заявки и отзывы об обучении.</p>

<!-- Слайдер (Модуль 2): 4 изображения, автопрокрутка 3 сек -->
<div class="slider">
  <div class="slider-track">
    <div class="slide"><img src="assets/img/slide1.svg" alt="Катер"><span class="caption">Обучение вождению катеров</span></div>
    <div class="slide"><img src="assets/img/slide2.svg" alt="Лайнер"><span class="caption">Курсы по круизным лайнерам</span></div>
    <div class="slide"><img src="assets/img/slide3.svg" alt="Яхта"><span class="caption">Управление яхтой</span></div>
    <div class="slide"><img src="assets/img/slide4.svg" alt="Водить.РФ"><span class="caption">Записывайтесь на курсы онлайн</span></div>
  </div>
  <button class="slider-btn prev" type="button">Назад</button>
  <button class="slider-btn next" type="button">Вперёд</button>
  <div class="slider-dots">
    <span class="dot active"></span><span class="dot"></span><span class="dot"></span><span class="dot"></span>
  </div>
</div>

<?php if ($msg): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?>

<div class="card">
  <h2>Мои заявки</h2>
  <p class="sub">История поданных заявок на обучение. Отзыв можно оставить после того, как администратор изменит статус.</p>
  <a class="btn" href="apply.php">Подать новую заявку</a>
</div>

<div class="card">
  <h2>История заявок</h2>
  <?php if (!$apps): ?>
    <div class="empty">Заявок пока нет. Подайте первую заявку на обучение.</div>
  <?php else: foreach ($apps as $a): ?>
    <div class="app-item">
      <div class="row">
        <span class="ttl"><?= e($a['transport']) ?></span>
        <span class="badge <?= badgeClass($a['status']) ?>"><?= e($a['status']) ?></span>
      </div>
      <div class="meta">
        Дата старта: <?= e(date('d.m.Y', strtotime($a['start_date']))) ?><br>
        Способ оплаты: <?= e($a['payment_type']) ?><br>
        Подана: <?= e(date('d.m.Y H:i', strtotime($a['created_at']))) ?>
      </div>

      <?php if ($a['status'] !== 'Новая'): ?>
        <?php if ($a['rating']): ?>
          <div class="alert alert-success" style="margin-top:12px">
            Ваша оценка: <?= (int)$a['rating'] ?> из 5<br>
            <?= e($a['comment']) ?>
          </div>
        <?php else: ?>
          <form method="post" style="margin-top:14px">
            <input type="hidden" name="action" value="review">
            <input type="hidden" name="application_id" value="<?= (int)$a['id'] ?>">
            <div class="field">
              <label>Оценка услуги</label>
              <select name="rating">
                <option value="5">5 — отлично</option>
                <option value="4">4 — хорошо</option>
                <option value="3">3 — удовлетворительно</option>
                <option value="2">2 — плохо</option>
                <option value="1">1 — очень плохо</option>
              </select>
            </div>
            <div class="field">
              <label>Комментарий</label>
              <input type="text" name="comment" placeholder="Поделитесь впечатлением">
            </div>
            <button class="btn btn-accent btn-sm" type="submit">Оставить отзыв</button>
          </form>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  <?php endforeach; endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
