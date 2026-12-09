<?php
/* =========================================================
   Facebook → „Data Deletion Request Callback“
   Когато човек премахне MODAR от своя Facebook (Настройки → Приложения и
   уебсайтове) и поиска изтриване, Facebook праща POST тук.
   Изтриваме профила му и връщаме адрес, където може да провери статуса.

   Във Facebook Developers → App settings → Basic → User data deletion
   избери „Data deletion callback URL“ и въведи:
       https://ТВОЯ-ДОМЕЙН/facebook.deletion.php
   ========================================================= */

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/legal.php';

if (!function_exists('e')) {
    function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}

header('Content-Type: application/json; charset=utf-8');

function deletion_fail(int $status, string $msg): void
{
    http_response_code($status);
    echo json_encode(['error' => $msg]);
    exit;
}

function b64url_decode(string $s): string|false
{
    return base64_decode(strtr($s, '-_', '+/') . str_repeat('=', (4 - strlen($s) % 4) % 4), true);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    deletion_fail(405, 'POST only');
}

// signed_request = подпис.данни  (проверяваме, че наистина идва от Facebook)
$signed = (string)($_POST['signed_request'] ?? '');
$parts  = explode('.', $signed, 2);
if (count($parts) !== 2) {
    deletion_fail(400, 'invalid signed_request');
}
[$encodedSig, $payload] = $parts;
$sig  = b64url_decode($encodedSig);
$data = json_decode((string)b64url_decode($payload), true);

if ($sig === false || !is_array($data) || strtoupper((string)($data['algorithm'] ?? '')) !== 'HMAC-SHA256') {
    deletion_fail(400, 'invalid signed_request');
}
if (!hash_equals(hash_hmac('sha256', $payload, FB_APP_SECRET, true), $sig)) {
    deletion_fail(403, 'bad signature');
}

$fbId = (string)($data['user_id'] ?? '');
if ($fbId === '' || !ctype_digit($fbId)) {
    deletion_fail(400, 'missing user_id');
}

try {
    $st = db()->prepare("SELECT id FROM users WHERE provider = 'facebook' AND provider_id = ?");
    $st->execute([$fbId]);
    $userId = $st->fetchColumn();
    $found  = $userId !== false && delete_customer((int)$userId);
    $code   = record_deletion('facebook', $fbId, $found);
} catch (Throwable $e) {
    error_log('MODAR data deletion: ' . $e->getMessage());
    deletion_fail(500, 'server error');
}

echo json_encode([
    'url'               => BASE_URL . '/data-deletion.php?code=' . rawurlencode($code),
    'confirmation_code' => $code,
]);
