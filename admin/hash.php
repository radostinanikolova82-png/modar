<?php
/* Помощник за смяна на паролата.
   Използвай го веднъж и след това ИЗТРИЙ този файл! */
$hash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && strlen($_POST['p'] ?? '') >= 8) {
    $hash = password_hash($_POST['p'], PASSWORD_DEFAULT);
}
?>
<!DOCTYPE html>
<html lang="bg"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Нова парола</title>
<link rel="stylesheet" href="../css/admin.css"></head>
<body class="login-page"><form class="login__form" method="post" style="margin:60px auto;max-width:520px;background:#fff;border-radius:12px">
<h1>Нова парола</h1>
<p class="muted">Поне 8 символа. Копирай кода и го постави в phpMyAdmin → таблица <b>admins</b> → колона <b>password_hash</b>. После изтрий hash.php.</p>
<div class="field"><label>Нова парола</label><input type="password" name="p" minlength="8" required></div>
<button class="btn btn--block">Генерирай</button>
<?php if ($hash): ?><div class="field"><label>Копирай този код:</label><input type="text" readonly value="<?= htmlspecialchars($hash) ?>" onclick="this.select()"></div><?php endif; ?>
</form></body></html>
