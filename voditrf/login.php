<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход – Водить.РФ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Вход в личный кабинет</h2>
    <?php
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $login = trim($_POST['login'] ?? '');
        $pass  = $_POST['password'] ?? '';

        if ($login === 'Admin26' && $pass === 'Demo20') {
            $_SESSION['admin'] = true;
            header('Location: admin.php');
            exit;
        }

        $stmt = $pdo->prepare('SELECT * FROM users WHERE login = ?');
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Неверный логин или пароль.';
        }
    }
    if ($error) echo "<p class='error'>$error</p>";
    ?>
    <form method="post">
        <label>Логин</label>
        <input type="text" name="login" required>
        <label>Пароль</label>
        <input type="password" name="password" required>
        <button type="submit">Войти</button>
    </form>
    <a class="nav-link" href="register.php">Еще не зарегистрированы? Регистрация</a>
</div>
</body>
</html>