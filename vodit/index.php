<?php
require_once __DIR__ . '/includes/functions.php';
header('Location: ' . (isUser() ? 'dashboard.php' : 'login.php'));
exit;
