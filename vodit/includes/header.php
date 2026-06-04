<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Водить.РФ';
$active = $active ?? '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> — Водить.РФ</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/slider.css">
</head>
<body>
  <header class="app-header">
    <span class="brand">Водить.РФ</span>
    <?php if (isUser()): ?>
      <nav>
        <a href="dashboard.php" class="<?= $active==='home'?'active':'' ?>">Личный кабинет</a>
        <a href="apply.php" class="<?= $active==='apply'?'active':'' ?>">Оформить заявку</a>
      </nav>
      <span class="spacer"></span>
      <span class="user-box"><?= e($_SESSION['user_name']) ?></span>
      <a class="logout" href="logout.php">Выход</a>
    <?php else: ?>
      <span class="spacer"></span>
    <?php endif; ?>
  </header>
  <main class="content">
