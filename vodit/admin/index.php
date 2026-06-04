<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$toast = '';

// Смена статуса заявки
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'], $_POST['new_status'])) {
    $appId  = (int)$_POST['app_id'];
    $status = $_POST['new_status'];
    $allowed = ['Новая', 'Идет обучение', 'Обучение завершено'];
    if (in_array($status, $allowed, true)) {
        $st = $pdo->prepare('UPDATE applications SET status = ? WHERE id = ?');
        $st->execute([$status, $appId]);
        $toast = "Статус заявки №{$appId} изменён на «{$status}».";
    }
}

// ---- Фильтрация / сортировка / пагинация ----
$filterStatus = $_GET['status'] ?? '';
$sort = $_GET['sort'] ?? 'created_desc';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 8;

$allowedStatus = ['Новая', 'Идет обучение', 'Обучение завершено'];
$where = '';
$params = [];
if (in_array($filterStatus, $allowedStatus, true)) {
    $where = 'WHERE a.status = ?';
    $params[] = $filterStatus;
}

$sortMap = [
    'created_desc' => 'a.created_at DESC',
    'created_asc'  => 'a.created_at ASC',
    'date_asc'     => 'a.start_date ASC',
    'date_desc'    => 'a.start_date DESC',
];
$orderBy = $sortMap[$sort] ?? $sortMap['created_desc'];

$countSt = $pdo->prepare("SELECT COUNT(*) FROM applications a $where");
$countSt->execute($params);
$total = (int)$countSt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;

$sql = "SELECT a.*, t.name AS transport, u.full_name, u.login, u.phone, u.email
        FROM applications a
        JOIN transport_types t ON t.id = a.transport_id
        JOIN users u ON u.id = a.user_id
        $where
        ORDER BY $orderBy
        LIMIT $perPage OFFSET $offset";
$st = $pdo->prepare($sql);
$st->execute($params);
$apps = $st->fetchAll();

function badgeClass($s){
    return ['Новая'=>'badge-new','Идет обучение'=>'badge-progress','Обучение завершено'=>'badge-done'][$s] ?? 'badge-new';
}
function qs(array $over){
    return http_build_query(array_merge($_GET, $over));
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Панель администратора — Водить.РФ</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .toolbar{ display:flex; gap:14px; align-items:flex-end; flex-wrap:wrap; }
    .toolbar .field{ margin:0; min-width:220px; }
    .pager{ display:flex; gap:8px; justify-content:center; margin-top:18px; flex-wrap:wrap; }
    .pager a{ padding:9px 15px; border:1px solid var(--border); border-radius:8px;
              text-decoration:none; color:var(--blue); font-size:14px; }
    .pager a.active{ background:var(--blue); color:#fff; border-color:var(--blue); }
    .toast{ position:fixed; right:24px; bottom:24px;
            background:var(--blue-dark); color:#fff; padding:14px 20px; border-radius:10px;
            font-size:14px; box-shadow:0 6px 20px rgba(0,0,0,.3); z-index:50; animation:fade 4s forwards; }
    @keyframes fade{ 0%,80%{opacity:1} 100%{opacity:0; visibility:hidden} }
    .status-form{ display:flex; gap:8px; }
    .status-form select{ padding:8px 10px; border:1.5px solid var(--border); border-radius:8px; font-size:13.5px; }
    .client small{ color:var(--muted); }
  </style>
</head>
<body>
  <header class="app-header">
    <span class="brand">Водить.РФ — администрирование</span>
    <span class="spacer"></span>
    <a class="logout" href="logout.php">Выход</a>
  </header>
  <main class="content">

    <h1 class="page-title">Управление заявками</h1>
    <p class="page-sub">Всего заявок в системе: <?= $total ?>. Измените статус каждой заявки в соответствующей строке.</p>

    <div class="card">
      <form method="get" class="toolbar">
        <div class="field">
          <label>Фильтр по статусу</label>
          <select name="status" onchange="this.form.submit()">
            <option value="">Все статусы</option>
            <?php foreach ($allowedStatus as $s): ?>
              <option value="<?= e($s) ?>" <?= $filterStatus===$s?'selected':'' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>Сортировка</label>
          <select name="sort" onchange="this.form.submit()">
            <option value="created_desc" <?= $sort==='created_desc'?'selected':'' ?>>Сначала новые</option>
            <option value="created_asc"  <?= $sort==='created_asc'?'selected':'' ?>>Сначала старые</option>
            <option value="date_asc"     <?= $sort==='date_asc'?'selected':'' ?>>Дата старта (по возрастанию)</option>
            <option value="date_desc"    <?= $sort==='date_desc'?'selected':'' ?>>Дата старта (по убыванию)</option>
          </select>
        </div>
      </form>
    </div>

    <div class="card">
      <?php if (!$apps): ?>
        <div class="empty">Заявок по заданным условиям не найдено.</div>
      <?php else: ?>
        <table class="table">
          <thead>
            <tr>
              <th>№</th>
              <th>Клиент</th>
              <th>Транспорт</th>
              <th>Дата старта</th>
              <th>Оплата</th>
              <th>Подана</th>
              <th>Статус</th>
              <th>Изменить статус</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($apps as $a): ?>
              <tr>
                <td><?= (int)$a['id'] ?></td>
                <td class="client">
                  <?= e($a['full_name']) ?><br>
                  <small><?= e($a['login']) ?> · <?= e($a['phone']) ?></small>
                </td>
                <td><?= e($a['transport']) ?></td>
                <td><?= e(date('d.m.Y', strtotime($a['start_date']))) ?></td>
                <td><?= e($a['payment_type']) ?></td>
                <td><?= e(date('d.m.Y H:i', strtotime($a['created_at']))) ?></td>
                <td><span class="badge <?= badgeClass($a['status']) ?>"><?= e($a['status']) ?></span></td>
                <td>
                  <form method="post" class="status-form">
                    <input type="hidden" name="app_id" value="<?= (int)$a['id'] ?>">
                    <select name="new_status">
                      <?php foreach ($allowedStatus as $s): ?>
                        <option value="<?= e($s) ?>" <?= $a['status']===$s?'selected':'' ?>><?= e($s) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button class="btn btn-sm" type="submit">Сохранить</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>

      <?php if ($pages > 1): ?>
        <div class="pager">
          <?php for ($p = 1; $p <= $pages; $p++): ?>
            <a class="<?= $p===$page?'active':'' ?>" href="?<?= e(qs(['page'=>$p])) ?>"><?= $p ?></a>
          <?php endfor; ?>
        </div>
      <?php endif; ?>
    </div>

  </main>

<?php if ($toast): ?><div class="toast"><?= e($toast) ?></div><?php endif; ?>
</body>
</html>
