<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

if (isUser()) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $error = 'Введите логин и пароль.';
    } else {
        $st = $pdo->prepare('SELECT * FROM users WHERE login = ?');
        $st->execute([$login]);
        $user = $st->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Неверный логин или пароль.';
        }
    }
}

$pageTitle = 'Вход';
require __DIR__ . '/includes/header.php';
?>
<div class="narrow">
<div class="card">
  <h2>Вход в систему</h2>
  <p class="sub">Войдите, чтобы управлять заявками на обучение.</p>

  <?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="field">
      <label>Логин</label>
      <input type="text" name="login" autocomplete="username">
    </div>
    <div class="field">
      <label>Пароль</label>
      <input type="password" name="password" autocomplete="current-password">
    </div>
    <button type="submit" class="btn btn-block">Войти</button>
  </form>

  <div class="link-row">
    <a href="register.php">Еще не зарегистрированы? Регистрация</a>
  </div>
  <div class="link-row">
    <a href="admin/login.php">Вход для администратора</a>
  </div>
</div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
