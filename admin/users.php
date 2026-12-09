<?php
require __DIR__ . '/auth.php';
require __DIR__ . '/helpers.php';

$counts  = login_counts();
$total   = array_sum($counts);
$newThisMonth = (int)db()->query("SELECT COUNT(*) FROM users WHERE created_at >= '" . date('Y-m-01') . "'")->fetchColumn();
$vip     = (int)db()->query("SELECT COUNT(*) FROM users WHERE status = 'vip'")->fetchColumn();
$blocked = (int)db()->query("SELECT COUNT(*) FROM users WHERE status = 'blocked'")->fetchColumn();
$subs    = (int)db()->query('SELECT COUNT(*) FROM users WHERE newsletter = 1')->fetchColumn();

$users = db()->query("
    SELECT u.id, u.name, u.email, u.city, u.provider, u.avatar_url, u.status, u.created_at,
           COUNT(o.id) AS orders, COALESCE(SUM(o.total), 0) AS spent
    FROM users u
    LEFT JOIN orders o ON o.user_id = u.id AND o.status <> 'cancelled'
    GROUP BY u.id, u.name, u.email, u.city, u.provider, u.avatar_url, u.status, u.created_at
    ORDER BY u.created_at DESC, u.id DESC
    LIMIT 100
")->fetchAll();
$STATUS = ['active' => ['Активен', 's-green'], 'vip' => ['VIP', 's-amber'], 'blocked' => ['Блокиран', 's-red']];
?>
<!DOCTYPE html>
<html lang="bg">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Клиенти — MODAR Админ</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="layout">
  <input type="checkbox" id="menu" class="menu-toggle">
  <aside class="side">
    <div class="side__logo">MODAR</div>
    <div class="side__tag">Административен панел</div>
    <h6>Магазин</h6>
    <a href="index.php"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg> Табло</a>
<a href="products.php"><svg viewBox="0 0 24 24"><path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/><path d="M12 11v10"/></svg> Продукти</a>
<a href="orders.php"><svg viewBox="0 0 24 24"><path d="M5 8h14l-1 13H6L5 8z"/><path d="M9 8V6a3 3 0 016 0v2"/></svg> Поръчки</a>
<a href="users.php" class="active"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-5.5 7-5.5s7 2 7 5.5"/><path d="M16 4.5a3.5 3.5 0 010 7M22 20c0-3-2-5-5-5.4"/></svg> Клиенти</a>
<a href="promo.php"><svg viewBox="0 0 24 24"><path d="M3 12V3h9l9 9-9 9-9-9z"/><circle cx="7.5" cy="7.5" r="1.5"/></svg> Промо кодове и томбола</a>

    <h6>Още</h6>
    <a href="#"><svg viewBox="0 0 24 24"><path d="M12 3l2.8 5.8 6.2.9-4.5 4.4 1 6.2L12 17.4l-5.5 2.9 1-6.2L3 9.7l6.2-.9z"/></svg> Отзиви</a>
    <a href="#"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 7l9 6 9-6"/></svg> Имейл известия</a>
    <a href="#"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 00.3 1.8l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-1.8-.3 1.7 1.7 0 00-1 1.5V21a2 2 0 11-4 0v-.1a1.7 1.7 0 00-1.1-1.5 1.7 1.7 0 00-1.8.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1a1.7 1.7 0 00.3-1.8 1.7 1.7 0 00-1.5-1H3a2 2 0 110-4h.1a1.7 1.7 0 001.5-1.1 1.7 1.7 0 00-.3-1.8l-.1-.1a2 2 0 112.8-2.8l.1.1a1.7 1.7 0 001.8.3H9a1.7 1.7 0 001-1.5V3a2 2 0 114 0v.1a1.7 1.7 0 001 1.5 1.7 1.7 0 001.8-.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 00-.3 1.8V9a1.7 1.7 0 001.5 1H21a2 2 0 110 4h-.1a1.7 1.7 0 00-1.5 1z"/></svg> Настройки</a>
    <div class="side__foot">
      <a href="../index.php"><svg viewBox="0 0 24 24"><path d="M3 9l2-5h14l2 5M3 9h18v11H3zM9 20v-6h6v6"/></svg> Към магазина</a>
      <a href="logout.php"><svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg> Изход</a>
    </div>
  </aside>

  <div class="main">
    <header class="top">
      <label for="menu" class="menu-btn" aria-label="Меню"><svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg></label>
      <div class="search"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg><input type="search" placeholder="Търси продукти, поръчки, клиенти..."></div>
      <div class="top__right">
        <a href="#" class="bell" aria-label="Известия"><svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 00-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 01-3.4 0"/></svg></a>
        <div class="me"><span class="avatar">A</span><div><b><?= e($_SESSION["admin_name"]) ?></b><small>Администратор</small></div></div>
      </div>
    </header>

    <main class="content">
      <div class="page-title">
        <div><h1>Клиенти</h1><p>Регистрирани потребители и начин на вход</p></div>
        <div class="actions"><a href="#" class="btn btn--ghost"><svg viewBox="0 0 24 24"><path d="M12 4v12M6 10l6 6 6-6M4 20h16"/></svg> Експорт</a><a href="#" class="btn"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 7l9 6 9-6"/></svg> Изпрати имейл</a></div>
      </div>

      <div class="stats">
        <div class="card stat"><div class="stat__top"><span class="stat__label">Всички клиенти</span><span class="stat__icon"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-5.5 7-5.5s7 2 7 5.5"/><path d="M16 4.5a3.5 3.5 0 010 7M22 20c0-3-2-5-5-5.4"/></svg></span></div><div class="stat__value"><?= $total ?></div><div class="trend"><?php if ($newThisMonth): ?><span style="color:var(--green);font-weight:600">▲ <?= $newThisMonth ?></span> <?php endif; ?><span>нови този месец</span></div></div>
        <div class="card stat"><div class="stat__top"><span class="stat__label">Чрез Google</span><span class="stat__icon"><svg viewBox="0 0 24 24"><path fill="#4285F4" d="M23 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.2a5.3 5.3 0 01-2.3 3.5v2.9h3.7c2.2-2 3.4-5 3.4-8.5z"/><path fill="#34A853" d="M12 23.5c3.1 0 5.7-1 7.6-2.8l-3.7-2.9c-1 .7-2.3 1.1-3.9 1.1-3 0-5.5-2-6.4-4.7H1.8v3A11.5 11.5 0 0012 23.5z"/><path fill="#FBBC05" d="M5.6 14.2a6.9 6.9 0 010-4.4v-3H1.8a11.5 11.5 0 000 10.4l3.8-3z"/><path fill="#EA4335" d="M12 5c1.7 0 3.2.6 4.4 1.7l3.3-3.3A11.5 11.5 0 001.8 6.8l3.8 3C6.5 7 9 5 12 5z"/></svg></span></div><div class="stat__value"><?= $counts['google'] ?></div><div class="trend"><span><?= pct($counts['google'], $total) ?> от всички</span></div></div>
        <div class="card stat"><div class="stat__top"><span class="stat__label">Чрез Facebook</span><span class="stat__icon"><svg viewBox="0 0 24 24"><path fill="#1877F2" d="M24 12a12 12 0 10-13.9 11.9v-8.4H7.1V12h3V9.4c0-3 1.8-4.7 4.5-4.7 1.3 0 2.7.2 2.7.2v3h-1.5c-1.5 0-2 .9-2 1.9V12h3.4l-.5 3.5h-2.9v8.4A12 12 0 0024 12z"/></svg></span></div><div class="stat__value"><?= $counts['facebook'] ?></div><div class="trend"><span><?= pct($counts['facebook'], $total) ?> от всички</span></div></div>
        <div class="card stat"><div class="stat__top"><span class="stat__label">VIP клиенти</span><span class="stat__icon"><svg viewBox="0 0 24 24"><path d="M12 3l2.8 5.8 6.2.9-4.5 4.4 1 6.2L12 17.4l-5.5 2.9 1-6.2L3 9.7l6.2-.9z"/></svg></span></div><div class="stat__value"><?= $vip ?></div><div class="trend"><span>над 1 000 € покупки</span></div></div>
      </div>
      <div class="card">
        <div class="tabs"><a href="#" class="active">Всички<span><?= $total ?></span></a><a href="#">VIP<span><?= $vip ?></span></a><a href="#">Абонирани за бюлетин<span><?= $subs ?></span></a><a href="#">Блокирани<span><?= $blocked ?></span></a></div>
        <div class="filters-bar">
          <div class="search"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg><input type="search" placeholder="Име, имейл или телефон"></div>
          <select class="btn btn--ghost"><option>Вход: всички</option><option>Google</option><option>Facebook</option><option>Apple</option><option>Имейл</option></select>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th><input type="checkbox"></th><th>Клиент</th><th>Вход чрез</th><th>Град</th><th class="num">Поръчки</th><th class="num">Похарчено</th><th>Регистрация</th><th>Статус</th><th></th></tr></thead>
          <tbody>
<?php if (!$users): ?>
<tr><td colspan="9" class="empty">Все още няма регистрирани клиенти.</td></tr>
<?php endif; ?>
<?php foreach ($users as $u): [$stLabel, $stClass] = $STATUS[$u['status']] ?? ['—', 's-grey']; ?>
<tr><td><input type="checkbox"></td>
<td><div class="user"><?= avatar($u['avatar_url'], $u['name']) ?><div><b><?= e($u['name']) ?></b><small><?= e($u['email'] ?: 'без имейл') ?></small></div></div></td>
<td><?= login_tag($u['provider']) ?></td>
<td class="muted"><?= e($u['city'] ?: '—') ?></td>
<td class="num"><?= (int)$u['orders'] ?></td>
<td class="num"><b><?= money($u['spent']) ?></b></td>
<td class="muted"><?= e(date('d.m.Y H:i', strtotime($u['created_at']))) ?></td>
<td><span class="status <?= $stClass ?>"><?= $stLabel ?></span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Профил"><svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></a></div></td></tr>
<?php endforeach; ?>
          </tbody>
        </table></div>
        <div class="pager"><span><?= $total ?> клиента<?= $total > 100 ? ' (показани последните 100)' : '' ?></span><div></div></div>
      </div>

    </main>
  </div>
</div>
</body>
</html>
