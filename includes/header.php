<?php /* Горна част на всяка страница: меню, профил, съобщения. Нужни са $user, $flash, $pageTitle, $active. */ ?>
<!DOCTYPE html>
<html lang="bg">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'MODAR — Онлайн магазин за дрехи') ?></title>
<meta name="description" content="MODAR — онлайн магазин за дамски, мъжки и детски дрехи.">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="topbar">
  <div class="container">
    <span class="topbar__msg">Безплатна доставка над <strong>60 €</strong> · Завърти колелото и спечели до <strong>30% отстъпка</strong></span>
    <div class="topbar__links"><a href="#">Помощ</a><a href="#">Проследи поръчка</a><a href="#">BG / EUR</a></div>
  </div>
</div>

<header class="header">
  <div class="container">
    <input type="checkbox" id="nav-toggle" class="nav-toggle">
    <label for="nav-toggle" class="burger" aria-label="Меню"><span></span></label>
    <a href="index.php" class="logo">MODAR</a>
    <nav class="nav">
      <ul>
        <li><a href="index.php#new"<?= ($active ?? '') === 'new' ? ' class="active"' : '' ?>>Нови</a></li>
        <li><a href="women.php"<?= ($active ?? '') === 'women' ? ' class="active"' : '' ?>>Дамско</a></li>
        <li><a href="men.php"<?= ($active ?? '') === 'men' ? ' class="active"' : '' ?>>Мъжко</a></li>
        <li><a href="kids.php"<?= ($active ?? '') === 'kids' ? ' class="active"' : '' ?>>Детско</a></li>
        <li><a href="index.php#lookbook"<?= ($active ?? '') === 'col' ? ' class="active"' : '' ?>>Колекции</a></li>
        <li><a href="index.php#wheel" class="sale">Промоции</a></li>
      </ul>
    </nav>
    <div class="icons">
      <a href="#" class="icon-btn hide-sm" aria-label="Търсене"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg></a>
      <?php if ($user): ?>
      <div class="account">
        <?php if ($user['avatar_url']): ?><img class="account__avatar" src="<?= e($user['avatar_url']) ?>" alt="" referrerpolicy="no-referrer"><?php else: ?><span class="account__avatar"><?= e(mb_substr($user['name'], 0, 1)) ?></span><?php endif; ?>
        <span class="account__name">Здравей, <?= e($user['first_name'] ?: $user['name']) ?></span>
        <a href="logout.php" class="account__out">Изход</a>
      </div>
      <?php else: ?>
      <a href="index.php#login" class="icon-btn" aria-label="Вход"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg></a>
      <?php endif; ?>
      <a href="#" class="icon-btn" aria-label="Любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></a>
      <a href="#" class="icon-btn" aria-label="Количка"><svg viewBox="0 0 24 24"><path d="M5 8h14l-1 13H6L5 8z"/><path d="M9 8V6a3 3 0 016 0v2"/></svg></a>
    </div>
  </div>
</header>

<?php if ($flash): ?>
<div class="toast toast--<?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="status">
  <input type="checkbox" id="toast-close" class="toast__toggle">
  <span class="toast__icon"><?= $flash['type'] === 'success' ? '✓' : '!' ?></span>
  <p><?= e($flash['msg']) ?></p>
  <label for="toast-close" class="toast__x" aria-label="Затвори">×</label>
</div>
<?php endif; ?>
