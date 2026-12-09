<?php
/* Зарежда се най-отгоре на всяка страница на магазина:
   настройки + база данни + сесия на клиента + помощни функции. */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',          // Lax е нужно, за да се запази сесията при връщане от Facebook
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_name('modar_shop');
    session_start();
}

/** Безопасно извеждане на текст в HTML */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** Съобщение, което се показва веднъж (след пренасочване) */
function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $message];
}

function take_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Влезлият клиент или null */
function current_user(): ?array
{
    static $user = false;
    if ($user !== false) {
        return $user;
    }
    $user = null;
    if (!empty($_SESSION['user_id'])) {
        $st = db()->prepare('SELECT id, name, first_name, email, avatar_url, provider, status FROM users WHERE id = ?');
        $st->execute([(int)$_SESSION['user_id']]);
        $user = $st->fetch() ?: null;
        if (!$user || $user['status'] === 'blocked') {
            unset($_SESSION['user_id']);
            $user = null;
        }
    }
    return $user;
}

/** Вписва клиента в сесията */
function login_user(int $userId): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
    db()->prepare('UPDATE users SET last_login_at = CURRENT_TIMESTAMP WHERE id = ?')->execute([$userId]);
}

/** Запомня към коя страница на магазина да се върнем след вход */
function remember_return_page(): void
{
    $ref     = $_SERVER['HTTP_REFERER'] ?? '';
    $refHost = parse_url($ref, PHP_URL_HOST) . (parse_url($ref, PHP_URL_PORT) ? ':' . parse_url($ref, PHP_URL_PORT) : '');
    $host    = $_SERVER['HTTP_HOST'] ?? '';
    $path    = (string)parse_url($ref, PHP_URL_PATH);
    if ($ref && $refHost === $host && preg_match('~/(index|women|men|kids)\.php$~', $path)) {
        $_SESSION['return_to'] = $path . (parse_url($ref, PHP_URL_QUERY) ? '?' . parse_url($ref, PHP_URL_QUERY) : '');
    } else {
        $_SESSION['return_to'] = 'index.php';
    }
}

function return_page(): string
{
    $to = $_SESSION['return_to'] ?? 'index.php';
    unset($_SESSION['return_to']);
    return $to;
}
