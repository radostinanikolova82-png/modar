<?php
/* Пази всяка админ страница: ако няма вход — пренасочва към login.php */
define('MODAR_ADMIN', true);
require __DIR__ . '/config.php';

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Strict',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_name('modar_admin');
session_start();

$loggedIn = !empty($_SESSION['admin_logged_in']);

// Автоматичен изход при неактивност
if ($loggedIn && time() - ($_SESSION['last_activity'] ?? 0) > SESSION_MINUTES * 60) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php?expired=1');
    exit;
}

if (!$loggedIn) {
    header('Location: login.php');
    exit;
}

$_SESSION['last_activity'] = time();
header('X-Frame-Options: DENY');
header('Cache-Control: no-store');
