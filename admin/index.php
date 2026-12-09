<?php
require __DIR__ . '/auth.php';
require __DIR__ . '/helpers.php';

$pdo        = db();
$monthStart = date('Y-m-01 00:00:00');
$prevStart  = date('Y-m-01 00:00:00', strtotime('first day of last month'));
$yearStart  = date('Y-01-01 00:00:00');
$MONTHS     = ['Яну','Фев','Мар','Апр','Май','Юни','Юли','Авг','Сеп','Окт','Ное','Дек'];
$MONTHS_FULL= ['януари','февруари','март','април','май','юни','юли','август','септември','октомври','ноември','декември'];
$curMonth   = (int)date('n');

function one(string $sql, array $p = []) { $st = db()->prepare($sql); $st->execute($p); return $st->fetchColumn(); }

$revenue   = (float)one("SELECT COALESCE(SUM(total),0) FROM orders WHERE status <> 'cancelled' AND created_at >= ?", [$monthStart]);
$revPrev   = (float)one("SELECT COALESCE(SUM(total),0) FROM orders WHERE status <> 'cancelled' AND created_at >= ? AND created_at < ?", [$prevStart, $monthStart]);
$orders    = (int)one("SELECT COUNT(*) FROM orders WHERE created_at >= ?", [$monthStart]);
$ordPrev   = (int)one("SELECT COUNT(*) FROM orders WHERE created_at >= ? AND created_at < ?", [$prevStart, $monthStart]);
$newUsers  = (int)one("SELECT COUNT(*) FROM users WHERE created_at >= ?", [$monthStart]);
$usersPrev = (int)one("SELECT COUNT(*) FROM users WHERE created_at >= ? AND created_at < ?", [$prevStart, $monthStart]);
$okOrders  = (int)one("SELECT COUNT(*) FROM orders WHERE status <> 'cancelled' AND created_at >= ?", [$monthStart]);
$avg       = $okOrders ? $revenue / $okOrders : 0;

/** Ред с промяна спрямо предходния месец */
function trend(float $now, float $prev, string $empty): string
{
    if ($now == 0 && $prev == 0) { return '<div class="trend"><span>' . e($empty) . '</span></div>'; }
    if ($prev == 0) { return '<div class="trend up">▲ ново <span>спрямо миналия месец</span></div>'; }
    $p = ($now - $prev) / $prev * 100;
    $cls = $p >= 0 ? 'up' : 'down';
    return '<div class="trend ' . $cls . '">' . ($p >= 0 ? '▲ ' : '▼ ') . number_format(abs($p), 1, ',', '') . '% <span>спрямо миналия месец</span></div>';
}

// Продажби по месеци за годината
$byMonth = array_fill(1, 12, 0.0);
$st = $pdo->prepare("SELECT created_at, total FROM orders WHERE status <> 'cancelled' AND created_at >= ?");
$st->execute([$yearStart]);
foreach ($st as $r) { $byMonth[(int)date('n', strtotime($r['created_at']))] += (float)$r['total']; }
$maxMonth = max($byMonth) ?: 1;

// Продажби по категория (бройки продадени артикули)
$cat = ['women' => 0, 'men' => 0, 'kids' => 0];
foreach ($pdo->query("SELECT c.slug, SUM(oi.qty) n FROM order_items oi
        JOIN orders o ON o.id = oi.order_id AND o.status <> 'cancelled'
        JOIN products p ON p.id = oi.product_id
        JOIN categories c ON c.id = p.category_id GROUP BY c.slug") as $r) { $cat[$r['slug']] = (int)$r['n']; }
$catTotal = array_sum($cat);
$ordersAll = (int)one("SELECT COUNT(*) FROM orders WHERE status <> 'cancelled'");
$w = $catTotal ? $cat['women'] / $catTotal * 100 : 0;
$m = $catTotal ? $cat['men'] / $catTotal * 100 : 0;
$donutStyle = $catTotal
    ? sprintf('background:conic-gradient(var(--ink) 0 %.1f%%, #b89f86 %.1f%% %.1f%%, var(--sand) %.1f%% 100%%)', $w, $w, $w + $m, $w + $m)
    : 'background:var(--grey-bg)';

// Последни поръчки
$recent = $pdo->query("SELECT order_no, customer_name, email, created_at, payment_method, total, status FROM orders ORDER BY created_at DESC, id DESC LIMIT 6")->fetchAll();

// Топ продукти
$top = $pdo->query("SELECT p.name, p.image_url, p.price, c.name AS cat, SUM(oi.qty) AS sold
        FROM order_items oi JOIN orders o ON o.id = oi.order_id AND o.status <> 'cancelled'
        JOIN products p ON p.id = oi.product_id JOIN categories c ON c.id = p.category_id
        GROUP BY p.id, p.name, p.image_url, p.price, c.name ORDER BY sold DESC LIMIT 5")->fetchAll();
$topMax = $top ? max(array_column($top, 'sold')) : 1;

// Вход на клиентите
$logins     = login_counts();
$loginTotal = array_sum($logins);

// Томбола и промо кодове
$spins     = (int)one("SELECT COUNT(*) FROM wheel_spins WHERE created_at >= ?", [$monthStart]);
$won       = (int)one("SELECT COUNT(*) FROM wheel_spins s JOIN wheel_prizes p ON p.id = s.prize_id WHERE p.type <> 'none' AND s.created_at >= ?", [$monthStart]);
$promoUsed = (int)one("SELECT COUNT(*) FROM promo_redemptions WHERE created_at >= ?", [$monthStart]);
$discounts = (float)one("SELECT COALESCE(SUM(discount),0) FROM orders WHERE status <> 'cancelled' AND created_at >= ?", [$monthStart]);
$monthName = $MONTHS_FULL[$curMonth - 1];
?>
<!DOCTYPE html>
<html lang="bg">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Табло — MODAR Админ</title>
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
    <a href="index.php" class="active"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg> Табло</a>
<a href="products.php"><svg viewBox="0 0 24 24"><path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/><path d="M12 11v10"/></svg> Продукти</a>
<a href="orders.php"><svg viewBox="0 0 24 24"><path d="M5 8h14l-1 13H6L5 8z"/><path d="M9 8V6a3 3 0 016 0v2"/></svg> Поръчки</a>
<a href="users.php"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-5.5 7-5.5s7 2 7 5.5"/><path d="M16 4.5a3.5 3.5 0 010 7M22 20c0-3-2-5-5-5.4"/></svg> Клиенти</a>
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
        <div><h1>Табло</h1><p>Добре дошъл! Тук ще виждаш продажбите, поръчките и клиентите на магазина.</p></div>
        <div class="actions"><a href="#" class="btn btn--ghost"><svg viewBox="0 0 24 24"><path d="M12 4v12M6 10l6 6 6-6M4 20h16"/></svg> Експорт</a><a href="products.php#new" class="btn"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg> Нов продукт</a></div>
      </div>

      <div class="stats">
        <div class="card stat"><div class="stat__top"><span class="stat__label">Приходи (<?= $monthName ?>)</span><span class="stat__icon"><svg viewBox="0 0 24 24"><path d="M17 6.5A6 6 0 1017 17.5M4 10h9M4 14h9"/></svg></span></div><div class="stat__value"><?= money($revenue) ?></div><?= trend($revenue, $revPrev, 'все още няма продажби') ?></div>
        <div class="card stat"><div class="stat__top"><span class="stat__label">Поръчки</span><span class="stat__icon"><svg viewBox="0 0 24 24"><path d="M5 8h14l-1 13H6L5 8z"/><path d="M9 8V6a3 3 0 016 0v2"/></svg></span></div><div class="stat__value"><?= $orders ?></div><?= trend($orders, $ordPrev, 'все още няма поръчки') ?></div>
        <div class="card stat"><div class="stat__top"><span class="stat__label">Нови клиенти</span><span class="stat__icon"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-5.5 7-5.5s7 2 7 5.5"/><path d="M16 4.5a3.5 3.5 0 010 7M22 20c0-3-2-5-5-5.4"/></svg></span></div><div class="stat__value"><?= $newUsers ?></div><?= trend($newUsers, $usersPrev, 'все още няма регистрации') ?></div>
        <div class="card stat"><div class="stat__top"><span class="stat__label">Средна поръчка</span><span class="stat__icon"><svg viewBox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></span></div><div class="stat__value"><?= money($avg) ?></div><div class="trend"><span>този месец</span></div></div>
      </div>

      <div class="row">
        <div class="card">
          <div class="card__head"><h3>Продажби през <?= date('Y') ?></h3><div class="legend"><span><i style="background:#1b1a18"></i>Текущ месец</span><span><i style="background:#ece7df"></i>Предходни</span></div></div>
          <div class="card__body"><div class="chart"><?php if (array_sum($byMonth) == 0): ?><p class="chart-empty">Графиката ще се попълни с първите продажби</p><?php endif; ?>
            <?php foreach ($byMonth as $mi => $val): ?><div class="bar<?= $mi === $curMonth ? ' hi' : '' ?>" style="height:<?= round($val / $maxMonth * 100) ?>%" data-v="<?= $MONTHS[$mi - 1] ?>: <?= e(money($val)) ?>"></div><?php endforeach; ?></div><div class="chart-labels"><span>Яну</span><span>Фев</span><span>Мар</span><span>Апр</span><span>Май</span><span>Юни</span><span>Юли</span><span>Авг</span><span>Сеп</span><span>Окт</span><span>Ное</span><span>Дек</span></div></div>
        </div>
        <div class="card">
          <div class="card__head"><h3>Продажби по категория</h3></div>
          <div class="card__body">
            <div class="donut" data-label="<?= $ordersAll ?>&#10;поръчки" style="<?= $donutStyle ?>"></div>
            <ul class="split-list">
              <li><span class="dot" style="background:#1b1a18"></span>Дамско<b><?= pct($cat['women'], $catTotal) ?></b></li>
              <li><span class="dot" style="background:#b89f86"></span>Мъжко<b><?= pct($cat['men'], $catTotal) ?></b></li>
              <li><span class="dot" style="background:#ece7df"></span>Детско<b><?= pct($cat['kids'], $catTotal) ?></b></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="card">
          <div class="card__head"><h3>Последни поръчки</h3><a href="orders.php">Виж всички →</a></div>
          <div class="table-wrap"><table>
            <thead><tr><th>Поръчка</th><th>Клиент</th><th>Дата</th><th>Плащане</th><th class="num">Сума</th><th>Статус</th></tr></thead>
            <tbody>
            <?php if (!$recent): ?><tr><td colspan="6" class="empty">Все още няма поръчки</td></tr><?php endif; ?>
            <?php foreach ($recent as $o): [$sl, $sc] = ORDER_STATUS[$o['status']]; ?>
            <tr><td class="mono">#<?= e($o['order_no']) ?></td>
              <td><div class="user"><span class="avatar"><?= e(initials($o['customer_name'])) ?></span><div><b><?= e($o['customer_name']) ?></b><small><?= e($o['email']) ?></small></div></div></td>
              <td class="muted"><?= e(date('d.m.Y H:i', strtotime($o['created_at']))) ?></td>
              <td><?= $o['payment_method'] === 'cod' ? 'Наложен платеж' : 'Карта' ?></td>
              <td class="num"><b><?= money($o['total']) ?></b></td>
              <td><span class="status <?= $sc ?>"><?= $sl ?></span></td></tr>
            <?php endforeach; ?>
            </tbody>
          </table></div>
        </div>
        <div class="card">
          <div class="card__head"><h3>Топ продукти</h3><a href="products.php">Всички →</a></div>
          <div class="card__body" style="padding-top:8px"><?php if (!$top): ?><p class="empty">Тук ще се показват най-продаваните артикули</p><?php else: ?>
            <ul class="toplist"><?php foreach ($top as $t): ?>
              <li><img src="<?= e($t['image_url']) ?>" alt=""><div><b><?= e($t['name']) ?></b><small><?= e($t['cat']) ?> · <?= (int)$t['sold'] ?> продажби</small><div class="progress"><i style="width:<?= round($t['sold'] / $topMax * 100) ?>%"></i></div></div><b><?= money($t['price']) ?></b></li>
            <?php endforeach; ?></ul><?php endif; ?></div>
        </div>
      </div>

      <div class="row row--even">
        <div class="card">
          <div class="card__head"><h3>Вход на клиентите</h3></div>
          <div class="card__body">
            <ul class="split-list">
              <li><span class="login-tag"><svg viewBox="0 0 24 24"><path fill="#4285F4" d="M23 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.2a5.3 5.3 0 01-2.3 3.5v2.9h3.7c2.2-2 3.4-5 3.4-8.5z"/><path fill="#34A853" d="M12 23.5c3.1 0 5.7-1 7.6-2.8l-3.7-2.9c-1 .7-2.3 1.1-3.9 1.1-3 0-5.5-2-6.4-4.7H1.8v3A11.5 11.5 0 0012 23.5z"/><path fill="#FBBC05" d="M5.6 14.2a6.9 6.9 0 010-4.4v-3H1.8a11.5 11.5 0 000 10.4l3.8-3z"/><path fill="#EA4335" d="M12 5c1.7 0 3.2.6 4.4 1.7l3.3-3.3A11.5 11.5 0 001.8 6.8l3.8 3C6.5 7 9 5 12 5z"/></svg> Google</span><b><?= pct($logins['google'], $loginTotal) ?></b></li>
              <li><span class="login-tag"><svg viewBox="0 0 24 24"><path fill="#1877F2" d="M24 12a12 12 0 10-13.9 11.9v-8.4H7.1V12h3V9.4c0-3 1.8-4.7 4.5-4.7 1.3 0 2.7.2 2.7.2v3h-1.5c-1.5 0-2 .9-2 1.9V12h3.4l-.5 3.5h-2.9v8.4A12 12 0 0024 12z"/></svg> Facebook</span><b><?= pct($logins['facebook'], $loginTotal) ?></b></li>
              <li><span class="login-tag"><svg viewBox="0 0 24 24" style="stroke:#827c73;fill:none;stroke-width:1.8"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 7l9 6 9-6"/></svg> Email</span><b><?= pct($logins['email'], $loginTotal) ?></b></li>
              <li><span class="login-tag"><svg viewBox="0 0 24 24"><path fill="#000" d="M16.4 12.6c0-2.6 2.1-3.8 2.2-3.9-1.2-1.8-3.1-2-3.7-2-1.6-.2-3.1.9-3.9.9-.8 0-2-.9-3.4-.9-1.7 0-3.3 1-4.2 2.6-1.8 3.1-.5 7.7 1.3 10.2.9 1.2 1.9 2.6 3.2 2.6 1.3-.1 1.8-.8 3.3-.8 1.6 0 2 .8 3.4.8 1.4 0 2.3-1.3 3.1-2.5 1-1.4 1.4-2.8 1.4-2.9 0 0-2.7-1-2.7-4.1zM13.9 4.9c.7-.9 1.2-2 1.1-3.2-1 0-2.3.7-3 1.6-.7.8-1.2 2-1.1 3.1 1.1.1 2.3-.6 3-1.5z"/></svg> Apple</span><b><?= pct($logins['apple'], $loginTotal) ?></b></li>
            </ul>
          </div>
        </div>
        <div class="card">
          <div class="card__head"><h3>Томбола и промо кодове — <?= $monthName ?></h3><a href="promo.php">Управление →</a></div>
          <div class="card__body">
            <ul class="split-list">
              <li>Завъртания на колелото<b><?= $spins ?></b></li>
              <li>Спечелени отстъпки<b><?= $won ?></b></li>
              <li>Използвани промо кодове<b><?= $promoUsed ?></b></li>
              <li>Дадени отстъпки общо<b><?= money($discounts) ?></b></li>
            </ul>
          </div>
        </div>
      </div>

    </main>
  </div>
</div>
</body>
</html>
