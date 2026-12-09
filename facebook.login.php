<?php
/* =========================================================
   Вход / регистрация с Facebook
   1) пренасочва към Facebook
   2) Facebook връща код → взимаме access token и данните на човека
   3) записваме или обновяваме клиента в базата (таблица users)
   4) вписваме го в сесията и го връщаме в магазина със съобщение
   ========================================================= */

require __DIR__ . '/includes/bootstrap.php';

const FB_FAIL_MSG = 'Невалидни данни. Входът с Facebook не беше успешен, опитай отново.';

/** Връща към магазина със съобщение за грешка */
function fb_fail(string $logReason, string $message = FB_FAIL_MSG): void
{
    error_log('MODAR Facebook login: ' . $logReason);
    flash('error', $message);
    redirect(return_page());
}

function facebookRequest(string $url, array $headers = []): ?array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_HTTPHEADER     => $headers,
    ]);
    $response = curl_exec($ch);
    $status   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    $data = json_decode($response ?: '', true);
    if ($status !== 200 || !is_array($data) || isset($data['error'])) {
        error_log('MODAR Facebook API: HTTP ' . $status . ' ' . $curlErr . ' ' . substr((string)$response, 0, 300));
        return null;
    }
    return $data;
}

// Вече влязъл → направо в магазина
if (current_user()) {
    redirect('index.php');
}

// ---------- 1. Пренасочване към Facebook ----------
if (!isset($_GET['code']) && !isset($_GET['error'])) {
    remember_return_page();
    $_SESSION['fb_state'] = bin2hex(random_bytes(32));

    $params = [
        'client_id'     => FB_APP_ID,
        'redirect_uri'  => FB_REDIRECT_URI,
        'scope'         => 'email,public_profile',
        'response_type' => 'code',
        'state'         => $_SESSION['fb_state'],
    ];
    redirect('https://www.facebook.com/' . FB_API_VERSION . '/dialog/oauth?' . http_build_query($params));
}

// ---------- 2. Проверка за сигурност (state) ----------
$state = $_SESSION['fb_state'] ?? '';
unset($_SESSION['fb_state']);

if ($state === '' || !isset($_GET['state']) || !is_string($_GET['state']) || !hash_equals($state, $_GET['state'])) {
    fb_fail('invalid state');
}

// ---------- 3. Отказан вход ----------
if (isset($_GET['error'])) {
    fb_fail('user cancelled: ' . (string)($_GET['error_reason'] ?? $_GET['error']), 'Входът с Facebook беше прекратен.');
}
if (empty($_GET['code']) || !is_string($_GET['code'])) {
    fb_fail('missing code');
}

// ---------- 4. Access token ----------
$graph = 'https://graph.facebook.com/' . FB_API_VERSION;
$token = facebookRequest($graph . '/oauth/access_token?' . http_build_query([
    'client_id'     => FB_APP_ID,
    'client_secret' => FB_APP_SECRET,
    'redirect_uri'  => FB_REDIRECT_URI,
    'code'          => $_GET['code'],
]));
if (empty($token['access_token'])) {
    fb_fail('no access token');
}
$accessToken = $token['access_token'];

// ---------- 5. Данни за човека ----------
$fb = facebookRequest(
    $graph . '/me?' . http_build_query([
        'fields'          => 'id,name,first_name,last_name,email,picture.type(large)',
        'appsecret_proof' => hash_hmac('sha256', $accessToken, FB_APP_SECRET),
    ]),
    ['Authorization: Bearer ' . $accessToken]
);

$fbId = isset($fb['id']) ? (string)$fb['id'] : '';
$name = trim((string)($fb['name'] ?? ''));
if ($fbId === '' || !ctype_digit($fbId) || $name === '') {
    fb_fail('bad profile data');
}

$email = isset($fb['email']) ? strtolower(trim((string)$fb['email'])) : null;
if ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $email = null; // Facebook понякога не дава имейл — регистрацията пак е валидна
}
$first  = mb_substr(trim((string)($fb['first_name'] ?? '')), 0, 80) ?: null;
$last   = mb_substr(trim((string)($fb['last_name'] ?? '')), 0, 80) ?: null;
$name   = mb_substr($name, 0, 160);
$avatar = $fb['picture']['data']['url'] ?? null;
$avatar = (is_string($avatar) && str_starts_with($avatar, 'https://')) ? mb_substr($avatar, 0, 500) : null;

// ---------- 6. Запис в базата ----------
$pdo = db();
try {
    $pdo->beginTransaction();

    $st = $pdo->prepare("SELECT id, status FROM users WHERE provider = 'facebook' AND provider_id = ?");
    $st->execute([$fbId]);
    $existing = $st->fetch();

    if ($existing) {
        // Познат клиент → обновяваме данните
        if ($existing['status'] === 'blocked') {
            $pdo->rollBack();
            fb_fail('blocked user ' . $existing['id'], 'Този профил е блокиран. Свържи се с нас за повече информация.');
        }
        $pdo->prepare('UPDATE users SET name = ?, first_name = ?, last_name = ?, avatar_url = ?, email = COALESCE(email, ?) WHERE id = ?')
            ->execute([$name, $first, $last, $avatar, $email, $existing['id']]);
        $userId = (int)$existing['id'];
        $isNew  = false;
    } else {
        // Имейлът вече е регистриран по друг начин?
        if ($email !== null) {
            $st = $pdo->prepare('SELECT provider FROM users WHERE email = ?');
            $st->execute([$email]);
            $other = $st->fetchColumn();
            if ($other) {
                $pdo->rollBack();
                $how = ['email' => 'имейл и парола', 'google' => 'Google', 'apple' => 'Apple'][$other] ?? $other;
                fb_fail('email exists via ' . $other, "Този имейл вече е регистриран чрез {$how}. Влез по същия начин.");
            }
        }
        $pdo->prepare("INSERT INTO users (first_name, last_name, name, email, provider, provider_id, avatar_url)
                       VALUES (?, ?, ?, ?, 'facebook', ?, ?)")
            ->execute([$first, $last, $name, $email, $fbId, $avatar]);
        $userId = (int)$pdo->lastInsertId();
        $isNew  = true;
    }

    $pdo->commit();
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fb_fail('db error: ' . $e->getMessage());
}

// ---------- 7. Сесия + връщане в магазина ----------
$returnTo = return_page();
login_user($userId);

$hello = $first ?: $name;
flash('success', $isNew
    ? "Успешна регистрация! Добре дошъл/дошла в MODAR, {$hello}."
    : "Успешен вход! Радваме се да те видим отново, {$hello}.");

redirect($returnTo);
