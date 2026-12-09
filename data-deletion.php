<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/legal.php';

$user  = current_user();
$flash = take_flash();

if (empty($_SESSION['csrf_shop'])) {
    $_SESSION['csrf_shop'] = bin2hex(random_bytes(32));
}

// ---------- Клиентът сам изтрива профила си ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    $okToken = hash_equals($_SESSION['csrf_shop'], (string)($_POST['csrf'] ?? ''));
    if (!$okToken || empty($_POST['confirm'])) {
        flash('error', 'Сложи отметка, че потвърждаваш изтриването, и опитай отново.');
        redirect('data-deletion.php');
    }
    try {
        $providerId = null;
        if ($user['provider'] !== 'email') {
            $st = db()->prepare('SELECT provider_id FROM users WHERE id = ?');
            $st->execute([$user['id']]);
            $providerId = $st->fetchColumn() ?: null;
        }
        delete_customer((int)$user['id']);
        $code = record_deletion('customer', $providerId, true);
    } catch (Throwable $e) {
        error_log('MODAR self deletion: ' . $e->getMessage());
        flash('error', 'Не успяхме да изтрием профила. Пиши ни на ' . SHOP_EMAIL . '.');
        redirect('data-deletion.php');
    }
    unset($_SESSION['user_id']);
    session_regenerate_id(true);
    flash('success', 'Профилът ти и личните ти данни бяха изтрити. Код за потвърждение: ' . $code);
    redirect('data-deletion.php?code=' . rawurlencode($code));
}

// ---------- Проверка на статус по код ----------
$status = null;
$code   = isset($_GET['code']) ? strtoupper(trim((string)$_GET['code'])) : '';
if ($code !== '') {
    if (preg_match('/^DEL-[A-Z0-9]{8}$/', $code)) {
        $st = db()->prepare('SELECT status, created_at FROM data_deletion_requests WHERE confirmation_code = ?');
        $st->execute([$code]);
        $status = $st->fetch() ?: false;
    } else {
        $status = false;
    }
}

$pageTitle = 'Изтриване на данни — MODAR';
$active    = '';
require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <div class="container">
    <p class="breadcrumb"><a href="index.php">Начало</a> / Изтриване на данни</p>
    <h1>Изтриване на данни</h1>
    <p>Как да изтриеш профила си и личните си данни от MODAR.</p>
  </div>
</section>

<div class="container">
  <article class="legal">

    <?php if ($code !== ''): ?>
    <div class="legal__status <?= $status ? 'is-ok' : 'is-missing' ?>">
      <?php if ($status && $status['status'] === 'completed'): ?>
        <h2>Искане <?= e($code) ?></h2>
        <p><b>Статус: изпълнено.</b> Личните данни бяха изтрити на <?= e(date('d.m.Y в H:i', strtotime($status['created_at']))) ?>.</p>
      <?php elseif ($status && $status['status'] === 'not_found'): ?>
        <h2>Искане <?= e($code) ?></h2>
        <p><b>Статус: изпълнено.</b> На <?= e(date('d.m.Y', strtotime($status['created_at']))) ?> проверихме и при нас нямаше запазени данни за този профил.</p>
      <?php else: ?>
        <h2>Кодът не е намерен</h2>
        <p>Провери дали кодът е въведен точно (например <b>DEL-7K2Q9XPA</b>) или ни пиши на <a href="mailto:<?= e(SHOP_EMAIL) ?>"><?= e(SHOP_EMAIL) ?></a>.</p>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <h2>Какво се изтрива</h2>
    <p>При изтриване премахваме профила ти и свързаните с него данни: име, имейл, снимка и ID от Facebook или Google, любими артикули, количка, отзиви и завъртания в томболата.</p>
    <p>Издадените документи за вече направени поръчки (фактури и данни за плащане) сме длъжни да пазим по закон. Те остават при нас, но вече не са свързани с профил.</p>

    <h2>Начин 1: от сайта</h2>
    <?php if ($user): ?>
      <p>Влязъл/влязла си като <b><?= e($user['name']) ?></b>. Изтриването е окончателно и не може да бъде върнато.</p>
      <form method="post" class="legal__form">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf_shop']) ?>">
        <label class="check"><input type="checkbox" name="confirm" value="1" required> Разбирам, че профилът ми ще бъде изтрит окончателно.</label>
        <button class="btn" type="submit">Изтрий профила ми</button>
      </form>
    <?php else: ?>
      <p><a href="index.php#login">Влез в профила си</a>, върни се на тази страница и натисни бутона „Изтрий профила ми“.</p>
    <?php endif; ?>

    <h2>Начин 2: от Facebook</h2>
    <ol>
      <li>Във Facebook отвори <b>Настройки и поверителност → Настройки → Приложения и уебсайтове</b>.</li>
      <li>Намери <b>MODAR</b> и натисни <b>Премахни</b>.</li>
      <li>В раздела <b>Премахнати</b> избери MODAR и натисни <b>Изпрати заявка</b> за изтриване на данните.</li>
    </ol>
    <p>Ще получиш код за потвърждение, с който можеш да провериш статуса по-долу.</p>

    <h2>Начин 3: по имейл</h2>
    <p>Пиши ни на <a href="mailto:<?= e(SHOP_EMAIL) ?>"><?= e(SHOP_EMAIL) ?></a> от имейла, с който си регистриран/а. Ще изтрием данните до 30 дни и ще ти отговорим.</p>

    <h2>Провери статус</h2>
    <form method="get" class="legal__lookup">
      <input type="text" name="code" placeholder="DEL-XXXXXXXX" value="<?= e($code) ?>" aria-label="Код за потвърждение" maxlength="12">
      <button class="btn" type="submit">Провери</button>
    </form>

    <p class="legal__more">Повече за това какви данни събираме виж в <a href="privacy.php">Политиката за поверителност</a>.</p>
  </article>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
