<?php
/**
 * Общие вспомогательные функции и инициализация сессии.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Безопасный вывод (защита от XSS) */
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** Авторизован ли обычный пользователь */
function isUser(): bool {
    return !empty($_SESSION['user_id']);
}

/** Авторизован ли администратор */
function isAdmin(): bool {
    return !empty($_SESSION['is_admin']);
}

/** Требовать вход пользователя, иначе редирект на login */
function requireUser(): void {
    if (!isUser()) {
        header('Location: login.php');
        exit;
    }
}

/** Требовать вход администратора */
function requireAdmin(): void {
    if (!isAdmin()) {
        header('Location: ../admin/login.php');
        exit;
    }
}

/**
 * Валидация логина: латинские буквы и цифры, минимум 6 символов.
 */
function validateLogin(string $login): bool {
    return (bool)preg_match('/^[A-Za-z0-9]{6,}$/', $login);
}

/** Пароль: 8 символов и более */
function validatePassword(string $password): bool {
    return mb_strlen($password) >= 8;
}

/** Простая проверка e-mail */
function validateEmail(string $email): bool {
    return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

/** Проверка телефона (цифры, +, скобки, дефисы, пробелы; 10-18 знаков) */
function validatePhone(string $phone): bool {
    $digits = preg_replace('/\D/', '', $phone);
    return strlen($digits) >= 10 && strlen($digits) <= 15;
}
