<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
requireUser();

$uid = $_SESSION['user_id'];
$error = '';
$success = false;

$transports = $pdo->query('SELECT * FROM transport_types ORDER BY id')->fetchAll();
$payments = ['Наличные', 'Картой', 'Безналичный расчёт'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $transportId = (int)($_POST['transport_id'] ?? 0);
    $startDate   = trim($_POST['start_date'] ?? '');
    $payment     = trim($_POST['payment_type'] ?? '');

    $validTransport = array_filter($transports, fn($t) => $t['id'] == $transportId);

    if (!$validTransport) {
        $error = 'Выберите вид транспорта.';
    } elseif ($startDate === '') {
        $error = 'Укажите дату начала обучения.';
    } elseif (!in_array($payment, $payments, true)) {
        $error = 'Выберите способ оплаты.';
    } else {
        $st = $pdo->prepare(
            'INSERT INTO applications (user_id, transport_id, start_date, payment_type, status)
             VALUES (?, ?, ?, ?, "Новая")'
        );
        $st->execute([$uid, $transportId, $startDate, $payment]);
        $success = true;
    }
}

$pageTitle = 'Оформление заявки';
$active = 'apply';
require __DIR__ . '/includes/header.php';
?>
<div class="narrow">
<div class="card">
  <h2>Заявка на обучение</h2>
  <p class="sub">Выберите параметры курса. Заявка уйдёт на согласование администратору.</p>

  <?php if ($success): ?>
    <div class="alert alert-success">Заявка отправлена! Статус: «Новая».</div>
    <a class="btn" href="dashboard.php">К моим заявкам</a>
  <?php else: ?>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <div class="field">
        <label>Вид транспорта</label>
        <select name="transport_id">
          <option value="">— выберите —</option>
          <?php foreach ($transports as $t): ?>
            <option value="<?= (int)$t['id'] ?>"><?= e($t['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label>Дата начала обучения</label>
        <input type="date" name="start_date" min="<?= date('Y-m-d') ?>">
        <span class="hint">Формат: ДД.ММ.ГГГГ</span>
      </div>
      <div class="field">
        <label>Способ оплаты</label>
        <select name="payment_type">
          <option value="">— выберите —</option>
          <?php foreach ($payments as $p): ?>
            <option value="<?= e($p) ?>"><?= e($p) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-block">Отправить заявку</button>
    </form>
  <?php endif; ?>
</div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
