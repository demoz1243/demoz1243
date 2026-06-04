<?php
/**
 * Конфигурация подключения к базе данных MySQL через PDO.
 * При развёртывании на экзаменационном ПК измените параметры ниже.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'vodit_rf');
define('DB_USER', 'root');     // логин MySQL
define('DB_PASS', '');         // пароль MySQL

// Учётные данные администратора (по заданию)
define('ADMIN_LOGIN', 'Admin26');
define('ADMIN_PASS',  'Demo20');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('Ошибка подключения к базе данных: ' . htmlspecialchars($e->getMessage()));
}
