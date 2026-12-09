<?php require __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="bg">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Поръчки — MODAR Админ</title>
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
<a href="orders.php" class="active"><svg viewBox="0 0 24 24"><path d="M5 8h14l-1 13H6L5 8z"/><path d="M9 8V6a3 3 0 016 0v2"/></svg> Поръчки</a>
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
        <div><h1>Поръчки</h1><p>Управлявай и проследявай поръчките на клиентите</p></div>
        <div class="actions"><a href="#" class="btn btn--ghost"><svg viewBox="0 0 24 24"><path d="M12 4v12M6 10l6 6 6-6M4 20h16"/></svg> Експорт</a><a href="#" class="btn"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg> Ръчна поръчка</a></div>
      </div>

      <div class="stats">
        <div class="card stat"><div class="stat__top"><span class="stat__label">Нови</span><span class="stat__icon"><svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 00-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 01-3.4 0"/></svg></span></div><div class="stat__value">0</div><div class="trend"><span>чакат обработка</span></div></div>
        <div class="card stat"><div class="stat__top"><span class="stat__label">Обработват се</span><span class="stat__icon"><svg viewBox="0 0 24 24"><path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/><path d="M12 11v10"/></svg></span></div><div class="stat__value">0</div><div class="trend"><span>в склада</span></div></div>
        <div class="card stat"><div class="stat__top"><span class="stat__label">Изпратени</span><span class="stat__icon"><svg viewBox="0 0 24 24"><path d="M5 8h14l-1 13H6L5 8z"/><path d="M9 8V6a3 3 0 016 0v2"/></svg></span></div><div class="stat__value">0</div><div class="trend"><span>при куриер</span></div></div>
        <div class="card stat"><div class="stat__top"><span class="stat__label">Наложен платеж / Карта</span><span class="stat__icon"><svg viewBox="0 0 24 24"><path d="M17 6.5A6 6 0 1017 17.5M4 10h9M4 14h9"/></svg></span></div><div class="stat__value">0% / 0%</div><div class="trend"><span>този месец</span></div></div>
      </div>
      <div class="card">
        <div class="tabs"><a href="#" class="active">Всички<span>0</span></a><a href="#">Нови<span>0</span></a><a href="#">Обработва се<span>0</span></a><a href="#">Изпратени<span>0</span></a><a href="#">Доставени<span>0</span></a><a href="#">Отказани<span>0</span></a></div>
        <div class="filters-bar">
          <div class="search"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg><input type="search" placeholder="Номер на поръчка или клиент"></div>
          <select class="btn btn--ghost"><option>Плащане: всички</option><option>Наложен платеж</option><option>Карта</option></select>
          <input type="date" class="btn btn--ghost" value="2026-11-01">
          <input type="date" class="btn btn--ghost" value="2026-11-27">
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th><input type="checkbox"></th><th>Поръчка</th><th>Клиент</th><th>Дата</th><th>Артикули</th><th>Плащане</th><th class="num">Сума</th><th>Статус</th><th></th></tr></thead>
          <tbody>
<tr><td colspan="9" class="empty">Все още няма поръчки. Когато клиент поръча, поръчката ще се появи тук.</td></tr>
          </tbody>
        </table></div>
        <div class="pager"><span>0 поръчки</span><div></div></div>
      </div>

    </main>
  </div>
</div>
</body>
</html>
