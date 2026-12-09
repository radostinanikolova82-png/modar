<?php
define('MODAR_ADMIN', true);
require __DIR__ . '/config.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict', 'secure' => !empty($_SERVER['HTTPS'])]);
session_name('modar_admin');
session_start();

if (!empty($_SESSION['admin_logged_in'])) { header('Location: index.php'); exit; }

/** Търси администратор в базата и проверява паролата */
function find_admin(string $username, string $password): ?array
{
    $st = db()->prepare('SELECT id, name, password_hash FROM admins WHERE username = ?');
    $st->execute([$username]);
    $admin = $st->fetch();
    // проверката отнема еднакво време, дори потребителят да не съществува
    $hash = $admin['password_hash'] ?? '$2y$10$abcdefghijklmnopqrstuuJ0VWqf3xN2a0kq1qAaYyq7mJ5xgk6Cq';
    $ok   = password_verify($password, $hash);
    return ($admin && $ok) ? $admin : null;
}


/* --- Заключване след много грешни опита (по IP адрес) --- */
$ip       = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$lockFile = sys_get_temp_dir() . '/modar_login_' . hash('sha256', $ip) . '.json';
$state    = is_file($lockFile) ? (json_decode((string)file_get_contents($lockFile), true) ?: []) : [];
$attempts = (int)($state['attempts'] ?? 0);
$lockedUntil = (int)($state['locked_until'] ?? 0);

if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }

$error = '';
$user  = '';

if ($lockedUntil > time()) {
    $mins  = (int)ceil(($lockedUntil - time()) / 60);
    $error = "Твърде много грешни опити. Опитай отново след {$mins} мин.";
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim((string)($_POST['username'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');
    $csrf = (string)($_POST['csrf'] ?? '');

    if (!hash_equals($_SESSION['csrf'], $csrf)) {
        $error = 'Сесията изтече. Опитай отново.';
    } elseif (($admin = find_admin($user, $pass)) !== null) {
        @unlink($lockFile);
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id']        = (int)$admin['id'];
        $_SESSION['admin_name']      = $admin['name'];
        db()->prepare('UPDATE admins SET last_login_at = CURRENT_TIMESTAMP WHERE id = ?')->execute([$admin['id']]);
        $_SESSION['last_activity']   = time();
        unset($_SESSION['csrf']);
        header('Location: index.php');
        exit;
    } else {
        usleep(600000); // забавяне срещу налучкване
        $attempts++;
        $left = MAX_ATTEMPTS - $attempts;
        if ($left <= 0) {
            $state = ['attempts' => 0, 'locked_until' => time() + LOCK_MINUTES * 60];
            $error = 'Твърде много грешни опити. Входът е заключен за ' . LOCK_MINUTES . ' минути.';
        } else {
            $state = ['attempts' => $attempts, 'locked_until' => 0];
            $error = "Грешно потребителско име или парола. Остават {$left} опита.";
        }
        file_put_contents($lockFile, json_encode($state), LOCK_EX);
    }
}

$info = isset($_GET['out']) ? 'Излезе успешно от админ панела.' : (isset($_GET['expired']) ? 'Сесията изтече поради неактивност. Влез отново.' : '');
header('X-Frame-Options: DENY');
?>
<!DOCTYPE html>
<html lang="bg">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>Вход — MODAR Админ</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/admin.css">
</head>
<body class="login-page">
  <div class="login">
    <div class="login__art">
      <a href="../index.php" class="login__logo">MODAR</a>
      <div>
        <h2>Административен панел</h2>
        <p>Управлявай продукти, поръчки, клиенти, промо кодове и томболата на едно място.</p>
      </div>
      <small>© 2026 MODAR</small>
    </div>

    <form class="login__form" method="post" action="login.php" autocomplete="off">
      <h1>Вход</h1>
      <p class="muted">Само за администратори на магазина.</p>

      <?php if ($error): ?><div class="alert alert--error"><?= e($error) ?></div><?php endif; ?>
      <?php if ($info && !$error): ?><div class="alert alert--info"><?= e($info) ?></div><?php endif; ?>

      <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
      <div class="field">
        <label for="username">Потребителско име</label>
        <input id="username" name="username" type="text" required autofocus value="<?= e($user) ?>">
      </div>
      <div class="field">
        <label for="password">Парола</label>
        <input id="password" name="password" type="password" required>
      </div>
      <button class="btn btn--block" type="submit" <?= $lockedUntil > time() ? 'disabled' : '' ?>>Влез</button>
      <a href="../index.php" class="login__back">← Обратно към магазина</a>
    </form>
  </div>
</body>
</html>
