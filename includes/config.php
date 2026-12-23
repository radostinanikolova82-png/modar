<?php
/* =========================================================
   MODAR — основни настройки
   Паролите и тайните ключове са във файла .env в главната папка
   (виж .env.example). .env НЕ се качва в git и НЕ се отваря от браузъра.
   ========================================================= */

require_once __DIR__ . '/env.php';
load_env(__DIR__ . '/../.env');

date_default_timezone_set('Europe/Sofia');   // българско време за датите в сайта

// ---------- База данни ----------
define('DB_HOST', env('DB_HOST', '127.0.0.1'));
define('DB_PORT', (int) env('DB_PORT', '3306'));
define('DB_NAME', env('DB_NAME', 'modar'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));

// ---------- Данни за магазина (показват се в Политиката и Общите условия) ----------
// ПОПЪЛНИ ГИ в .env с истинските данни, преди сайтът да излезе в интернет.
define('SHOP_NAME',    env('SHOP_NAME', 'MODAR'));
define('SHOP_COMPANY', env('SHOP_COMPANY', 'MODAR'));   // напр. „Модар“ ЕООД
define('SHOP_EIK',     env('SHOP_EIK', ''));            // ЕИК на фирмата
define('SHOP_ADDRESS', env('SHOP_ADDRESS', ''));        // адрес на управление
define('SHOP_EMAIL',   env('SHOP_EMAIL', ''));          // имейл за връзка с клиенти
define('SHOP_PHONE',   env('SHOP_PHONE', ''));          // телефон

// ---------- Адрес на сайта ----------
// Ако BASE_URL в .env е празен, се разпознава автоматично (localhost или истинския домейн).
if (!defined('BASE_URL') && env('BASE_URL')) {
    define('BASE_URL', rtrim(env('BASE_URL'), '/'));
}
if (!defined('BASE_URL')) {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
          || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    $dir   = preg_replace('~/admin$~', '', $dir);          // админ страниците са в подпапка
    define('BASE_URL', ($https ? 'https' : 'http') . '://' . $host . $dir);
}

// ---------- Вход с Facebook ----------
define('FB_APP_ID',      env('FB_APP_ID', ''));
define('FB_APP_SECRET',  env('FB_APP_SECRET', ''));
define('FB_API_VERSION', env('FB_API_VERSION', 'v24.0'));
define('FB_REDIRECT_URI', BASE_URL . '/facebook.login.php');

// ---------- Вход с Google ----------
define('GOOGLE_CLIENT_ID',     env('GOOGLE_CLIENT_ID', ''));
define('GOOGLE_CLIENT_SECRET', env('GOOGLE_CLIENT_SECRET', ''));
define('GOOGLE_REDIRECT_URI',  BASE_URL . '/google.login.php');
