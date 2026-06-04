<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация – Водить.РФ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Регистрация</h2>
    <?php
    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $login    = trim($_POST['login'] ?? '');
        $pass     = $_POST['password'] ?? '';
        $fio      = trim($_POST['full_name'] ?? '');
        $birth    = $_POST['birth_date'] ?? '';
        $phone    = trim($_POST['phone'] ?? '');
        $email    = trim($_POST['email'] ?? '');

        if (!preg_match('/^[a-zA-Z0-9]{6,}$/', $login)) {
            $errors[] = 'Логин: только латинские буквы и цифры, минимум 6 символов.';
        }
        if (strlen($pass) < 8) {
            $errors[] = 'Пароль: минимум 8 символов.';
        }
        if (empty($fio)) $errors[] = 'Введите ФИО.';
        if (empty($birth)) $errors[] = 'Введите дату рождения.';
        if (!preg_match('/^\+?[0-9]{10,15}$/', $phone)) {
            $errors[] = 'Некорректный номер телефона.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Некорректный e-mail.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE login = ?');
            $stmt->execute([$login]);
            if ($stmt->fetch()) {
                $errors[] = 'Логин уже занят.';
            }
        }

        if (empty($errors)) {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (login, password, full_name, birth_date, phone, email) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$login, $hash, $fio, $birth, $phone, $email]);
            echo '<p class="success">Регистрация прошла успешно! <a href="login.php">Войти</a></p>';
        } else {
            foreach ($errors as $e) echo "<p class='error'>$e</p>";
        }
    }
    ?>
    <form method="post">
        <label>Логин</label>
        <input type="text" name="login" required>
        <label>Пароль</label>
        <input type="password" name="password" required>
        <label>ФИО</label>
        <input type="text" name="full_name" required>
        <label>Дата рождения</label>
        <input type="date" name="birth_date" required>
        <label>Телефон</label>
        <input type="text" name="phone" required placeholder="+79991234567">
        <label>E-mail</label>
        <input type="email" name="email" required>
        <button type="submit">Зарегистрироваться</button>
    </form>
    <a class="nav-link" href="login.php">Уже есть аккаунт? Войти</a>
</div>
</body>
</html>