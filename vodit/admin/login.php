<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (isAdmin()) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if ($login === ADMIN_LOGIN && $pass === ADMIN_PASS) {
        $_SESSION['is_admin'] = true;
        header('Location: index.php');
        exit;
    }
    $error = 'Неверный логин или пароль администратора.';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Панель администратора — вход</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <header class="app-header">
    <span class="brand">Водить.РФ — администрирование</span>
    <span class="spacer"></span>
  </header>
  <main class="content">
    <div class="narrow">
      <div class="card">
        <h2>Вход для администратора</h2>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
          <div class="field"><label>Логин</label><input type="text" name="login"></div>
          <div class="field"><label>Пароль</label><input type="password" name="password"></div>
          <button class="btn btn-block" type="submit">Войти</button>
        </form>
        <div class="link-row"><a href="../login.php">К пользовательскому входу</a></div>
      </div>
    </div>
  </main>
</body>
</html>
