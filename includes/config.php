<?php
/* =========================================================
   MODAR — основни настройки
   Тук са паролите и тайните ключове. Този файл НЕ се отваря от браузъра
   (пази го includes/.htaccess) и НЕ го споделяй с никого.
   ========================================================= */

date_default_timezone_set('Europe/Sofia');   // българско време за датите в сайта

// ---------- База данни ----------
const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'modar';
const DB_USER = 'root';
const DB_PASS = '1234';           // паролата на root в MySQL

// ---------- Данни за магазина (показват се в Политиката и Общите условия) ----------
// ПОПЪЛНИ ГИ с истинските данни, преди сайтът да излезе в интернет.
const SHOP_NAME    = 'MODAR';
const SHOP_COMPANY = 'MODAR';                 // напр. „Модар“ ЕООД
const SHOP_EIK     = '';                      // ЕИК на фирмата
const SHOP_ADDRESS = '';                      // адрес на управление
const SHOP_EMAIL   = 'info@modar.bg';         // имейл за връзка с клиенти
const SHOP_PHONE   = '';                      // телефон

// ---------- Адрес на сайта ----------
// Разпознава се автоматично (localhost или истинския домейн).
// Ако някога трябва да е фиксиран, напиши го така: define('BASE_URL', 'https://modar.bg');
if (!defined('BASE_URL')) {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
          || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    $dir   = preg_replace('~/admin$~', '', $dir);          // админ страниците са в подпапка
    define('BASE_URL', ($https ? 'https' : 'http') . '://' . $host . $dir);
}

// ---------- Вход с Facebook ----------
const FB_APP_ID       = '1808700496854499';
const FB_APP_SECRET   = '9ebbd2f37d49d3055d2428604a3e3700';
const FB_API_VERSION  = 'v24.0';
define('FB_REDIRECT_URI', BASE_URL . '/facebook.login.php');
