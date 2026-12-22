<?php
/* =========================================================
   Вход / регистрация с Google (OAuth 2.0 / OpenID Connect)
   1) пренасочва към Google
   2) Google връща код → взимаме access token и данните на човека
   3) записваме или обновяваме клиента в базата (таблица users)
   4) вписваме го в сесията и го връщаме в магазина със съобщение
   ========================================================= */

require __DIR__ . '/includes/bootstrap.php';

const GOOGLE_FAIL_MSG = 'Невалидни данни. Входът с Google не беше успешен, опитай отново.';

/** Връща към магазина със съобщение за грешка */
function google_fail(string $logReason, string $message = GOOGLE_FAIL_MSG): void
{
    error_log('MODAR Google login: ' . $logReason);
    flash('error', $message);
    redirect(return_page());
}

/** GET (или POST, ако е подаден $post) към Google, връща JSON като масив */
function googleRequest(string $url, ?array $post = null, array $headers = []): ?array
{
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_HTTPHEADER     => $headers,
    ];
    if ($post !== null) {
        $opts[CURLOPT_POST]       = true;
        $opts[CURLOPT_POSTFIELDS] = http_build_query($post);
    }
    curl_setopt_array($ch, $opts);
    $response = curl_exec($ch);
    $status   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    $data = json_decode($response ?: '', true);
    if ($status !== 200 || !is_array($data) || isset($data['error'])) {
        error_log('MODAR Google API: HTTP ' . $status . ' ' . $curlErr . ' ' . substr((string)$response, 0, 300));
        return null;
    }
    return $data;
}

/** base64url без "=" (за PKCE) */
function b64url(string $bin): string
{
    return rtrim(strtr(base64_encode($bin), '+/', '-_'), '=');
}

// Вече влязъл → направо в магазина
if (current_user()) {
    redirect('index.php');
}

// ---------- 1. Пренасочване към Google ----------
if (!isset($_GET['code']) && !isset($_GET['error'])) {
    remember_return_page();
    $_SESSION['google_state']    = bin2hex(random_bytes(32));
    $_SESSION['google_verifier'] = b64url(random_bytes(32));   // PKCE

    $params = [
        'client_id'             => GOOGLE_CLIENT_ID,
        'redirect_uri'          => GOOGLE_REDIRECT_URI,
        'response_type'         => 'code',
        'scope'                 => 'openid email profile',
        'state'                 => $_SESSION['google_state'],
        'code_challenge'        => b64url(hash('sha256', $_SESSION['google_verifier'], true)),
        'code_challenge_method' => 'S256',
        'prompt'                => 'select_account',            // позволява избор на профил
    ];
    redirect('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params));
}

// ---------- 2. Проверка за сигурност (state) ----------
$state    = $_SESSION['google_state'] ?? '';
$verifier = $_SESSION['google_verifier'] ?? '';
unset($_SESSION['google_state'], $_SESSION['google_verifier']);

if ($state === '' || !isset($_GET['state']) || !is_string($_GET['state']) || !hash_equals($state, $_GET['state'])) {
    google_fail('invalid state');
}

// ---------- 3. Отказан вход ----------
if (isset($_GET['error'])) {
    google_fail('user cancelled: ' . (string)$_GET['error'], 'Входът с Google беше прекратен.');
}
if (empty($_GET['code']) || !is_string($_GET['code'])) {
    google_fail('missing code');
}

// ---------- 4. Access token ----------
$token = googleRequest('https://oauth2.googleapis.com/token', [
    'client_id'     => GOOGLE_CLIENT_ID,
    'client_secret' => GOOGLE_CLIENT_SECRET,
    'redirect_uri'  => GOOGLE_REDIRECT_URI,
    'grant_type'    => 'authorization_code',
    'code'          => $_GET['code'],
    'code_verifier' => $verifier,
]);
if (empty($token['access_token'])) {
    google_fail('no access token');
}

// ---------- 5. Данни за човека ----------
$g = googleRequest(
    'https://openidconnect.googleapis.com/v1/userinfo',
    null,
    ['Authorization: Bearer ' . $token['access_token']]
);

$googleId = isset($g['sub']) ? (string)$g['sub'] : '';
$email    = isset($g['email']) ? strtolower(trim((string)$g['email'])) : '';
if ($googleId === '' || !ctype_digit($googleId) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    google_fail('bad profile data');
}
if (empty($g['email_verified'])) {
    google_fail('email not verified', 'Имейлът в Google профила ти не е потвърден.');
}

$first  = mb_substr(trim((string)($g['given_name'] ?? '')), 0, 80) ?: null;
$last   = mb_substr(trim((string)($g['family_name'] ?? '')), 0, 80) ?: null;
$name   = trim((string)($g['name'] ?? '')) ?: trim(($first ?? '') . ' ' . ($last ?? '')) ?: strstr($email, '@', true);
$name   = mb_substr($name, 0, 160);
$avatar = $g['picture'] ?? null;
$avatar = (is_string($avatar) && str_starts_with($avatar, 'https://')) ? mb_substr($avatar, 0, 500) : null;

// ---------- 6. Запис в базата ----------
$pdo = db();
try {
    $pdo->beginTransaction();

    $st = $pdo->prepare("SELECT id, status FROM users WHERE provider = 'google' AND provider_id = ?");
    $st->execute([$googleId]);
    $existing = $st->fetch();

    if ($existing) {
        // Познат клиент → обновяваме данните
        if ($existing['status'] === 'blocked') {
            $pdo->rollBack();
            google_fail('blocked user ' . $existing['id'], 'Този профил е блокиран. Свържи се с нас за повече информация.');
        }
        $pdo->prepare('UPDATE users SET name = ?, first_name = ?, last_name = ?, avatar_url = ?, email = COALESCE(email, ?) WHERE id = ?')
            ->execute([$name, $first, $last, $avatar, $email, $existing['id']]);
        $userId = (int)$existing['id'];
        $isNew  = false;
    } else {
        // Имейлът вече е регистриран по друг начин (Facebook, имейл…)?
        // Google дава само потвърдени имейли → човекът притежава адреса,
        // затова го вписваме в същия профил, без да създаваме нов.
        $st = $pdo->prepare('SELECT id, status, avatar_url FROM users WHERE email = ?');
        $st->execute([$email]);
        $sameEmail = $st->fetch();
    }

    if (!$existing && $sameEmail) {
        if ($sameEmail['status'] === 'blocked') {
            $pdo->rollBack();
            google_fail('blocked user ' . $sameEmail['id'], 'Този профил е блокиран. Свържи се с нас за повече информация.');
        }
        if (!$sameEmail['avatar_url'] && $avatar) {
            $pdo->prepare('UPDATE users SET avatar_url = ? WHERE id = ?')->execute([$avatar, $sameEmail['id']]);
        }
        $userId = (int)$sameEmail['id'];
        $isNew  = false;
    } elseif (!$existing) {
        $pdo->prepare("INSERT INTO users (first_name, last_name, name, email, provider, provider_id, avatar_url)
                       VALUES (?, ?, ?, ?, 'google', ?, ?)")
            ->execute([$first, $last, $name, $email, $googleId, $avatar]);
        $userId = (int)$pdo->lastInsertId();
        $isNew  = true;
    }

    $pdo->commit();
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    google_fail('db error: ' . $e->getMessage());
}

// ---------- 7. Сесия + връщане в магазина ----------
$returnTo = return_page();
login_user($userId);

$hello = $first ?: $name;
flash('success', $isNew
    ? "Успешна регистрация! Добре дошъл/дошла в MODAR, {$hello}."
    : "Успешен вход! Радваме се да те видим отново, {$hello}.");

redirect($returnTo);
