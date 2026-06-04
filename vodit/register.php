<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$errors = [];
$old = ['login'=>'','full_name'=>'','birth_date'=>'','phone'=>'','email'=>''];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = trim($_POST[$k] ?? '');
    }
    $login    = $old['login'];
    $password = $_POST['password'] ?? '';

    if (!validateLogin($login)) {
        $errors['login'] = 'Логин: латиница и цифры, минимум 6 символов.';
    }
    if (!validatePassword($password)) {
        $errors['password'] = 'Пароль: минимум 8 символов.';
    }
    if (mb_strlen($old['full_name']) < 3) {
        $errors['full_name'] = 'Укажите ФИО.';
    }
    if ($old['birth_date'] === '') {
        $errors['birth_date'] = 'Укажите дату рождения.';
    }
    if (!validatePhone($old['phone'])) {
        $errors['phone'] = 'Некорректный номер телефона.';
    }
    if (!validateEmail($old['email'])) {
        $errors['email'] = 'Некорректный e-mail.';
    }

    // Проверка уникальности логина
    if (!isset($errors['login'])) {
        $st = $pdo->prepare('SELECT id FROM users WHERE login = ?');
        $st->execute([$login]);
        if ($st->fetch()) {
            $errors['login'] = 'Такой логин уже занят.';
        }
    }

    if (!$errors) {
        $st = $pdo->prepare(
            'INSERT INTO users (login, password, full_name, birth_date, phone, email)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $st->execute([
            $login,
            password_hash($password, PASSWORD_DEFAULT),
            $old['full_name'],
            $old['birth_date'],
            $old['phone'],
            $old['email'],
        ]);
        $success = true;
    }
}

$pageTitle = 'Регистрация';
require __DIR__ . '/includes/header.php';
?>
<div style="max-width:640px;margin:30px auto">
<div class="card">
  <h2>Регистрация</h2>
  <p class="sub">Создайте аккаунт, чтобы подавать заявки на обучение.</p>

  <?php if ($success): ?>
    <div class="alert alert-success">Регистрация успешна! Теперь вы можете войти.</div>
    <a class="btn" href="login.php">Перейти ко входу</a>
  <?php else: ?>
    <?php if ($errors): ?>
      <div class="alert alert-error">Исправьте ошибки в форме.</div>
    <?php endif; ?>
    <form id="registerForm" method="post" novalidate>
      <div class="grid-2">
      <div class="field">
        <label>Логин</label>
        <input type="text" name="login" value="<?= e($old['login']) ?>" autocomplete="off">
        <span class="hint">Латинские буквы и цифры, не короче 6 символов.</span>
        <span class="err" data-err="login"><?= e($errors['login'] ?? '') ?></span>
      </div>
      <div class="field">
        <label>Пароль</label>
        <input type="password" name="password">
        <span class="hint">Не менее 8 символов.</span>
        <span class="err" data-err="password"><?= e($errors['password'] ?? '') ?></span>
      </div>
      <div class="field">
        <label>ФИО</label>
        <input type="text" name="full_name" value="<?= e($old['full_name']) ?>">
        <span class="err" data-err="full_name"><?= e($errors['full_name'] ?? '') ?></span>
      </div>
      <div class="field">
        <label>Дата рождения</label>
        <input type="date" name="birth_date" value="<?= e($old['birth_date']) ?>">
        <span class="err" data-err="birth_date"><?= e($errors['birth_date'] ?? '') ?></span>
      </div>
      <div class="field">
        <label>Контактный телефон</label>
        <input type="tel" name="phone" value="<?= e($old['phone']) ?>" placeholder="+7 900 123-45-67">
        <span class="err" data-err="phone"><?= e($errors['phone'] ?? '') ?></span>
      </div>
      <div class="field">
        <label>E-mail</label>
        <input type="email" name="email" value="<?= e($old['email']) ?>">
        <span class="err" data-err="email"><?= e($errors['email'] ?? '') ?></span>
      </div>
      </div>
      <button type="submit" class="btn btn-block">Зарегистрироваться</button>
    </form>
    <div class="link-row">
      <a href="login.php">Уже есть аккаунт? Войти</a>
    </div>
  <?php endif; ?>
</div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
