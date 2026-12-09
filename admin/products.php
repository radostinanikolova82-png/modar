<?php require __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="bg">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Продукти — MODAR Админ</title>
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
<a href="products.php" class="active"><svg viewBox="0 0 24 24"><path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/><path d="M12 11v10"/></svg> Продукти</a>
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
        <div><h1>Продукти</h1><p>42 артикула в 3 категории</p></div>
        <div class="actions"><a href="#" class="btn btn--ghost"><svg viewBox="0 0 24 24"><path d="M12 4v12M6 10l6 6 6-6M4 20h16"/></svg> Експорт CSV</a><a href="#new" class="btn"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg> Нов продукт</a></div>
      </div>

      <div class="card mb">
        <div class="tabs"><a href="#" class="active">Всички<span>42</span></a><a href="#">Дамско<span>14</span></a><a href="#">Мъжко<span>14</span></a><a href="#">Детско<span>14</span></a><a href="#">Изчерпани<span>3</span></a></div>
        <div class="filters-bar">
          <div class="search"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg><input type="search" placeholder="Търси по име или SKU"></div>
          <select class="btn btn--ghost"><option>Подкатегория: всички</option><option>Рокли</option><option>Якета</option><option>Костюми</option><option>Ризи</option><option>Тениски</option></select>
          <select class="btn btn--ghost"><option>Статус: всички</option><option>Активен</option><option>Малко наличност</option><option>Изчерпан</option></select>
        </div>
        <div class="table-wrap"><table>
          <thead><tr><th><input type="checkbox"></th><th>Продукт</th><th>Категория</th><th>Подкатегория</th><th class="num">Цена</th><th class="num">Наличност</th><th>Статус</th><th></th></tr></thead>
          <tbody>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1612731486606-2614b4d74921?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Класическо черно сако</b><small>MD-W1001</small></div></div></td>
<td>Дамско</td><td class="muted">Сака</td><td class="num"><b>129 €</b></td><td class="num">24</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1613915617430-8ab0fd7c6baf?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Костюм с широк панталон</b><small>MD-W1002</small></div></div></td>
<td>Дамско</td><td class="muted">Костюми</td><td class="num"><b>189 €</b></td><td class="num">8</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1562151270-c7d22ceb586a?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Жълта рокля с дълъг ръкав</b><small>MD-W1003</small></div></div></td>
<td>Дамско</td><td class="muted">Рокли</td><td class="num"><b>89 €</b> <s class="muted">119 €</s></td><td class="num"><span class="stock-low">3</span></td>
<td><span class="status s-amber">Малко наличност</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1601597565151-70c4020dc0e1?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Черно-бяла рокля</b><small>MD-W1004</small></div></div></td>
<td>Дамско</td><td class="muted">Рокли</td><td class="num"><b>99 €</b></td><td class="num">15</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1512068549487-5e79d74c7fc3?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Кожено яке байкър</b><small>MD-W1005</small></div></div></td>
<td>Дамско</td><td class="muted">Якета</td><td class="num"><b>219 €</b></td><td class="num">41</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Спортен комплект Sunny</b><small>MD-W1006</small></div></div></td>
<td>Дамско</td><td class="muted">Спортни</td><td class="num"><b>79 €</b> <s class="muted">99 €</s></td><td class="num"><span class="stock-low">0</span></td>
<td><span class="status s-red">Изчерпан</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Бял топ без ръкави</b><small>MD-W1007</small></div></div></td>
<td>Дамско</td><td class="muted">Топове</td><td class="num"><b>39 €</b></td><td class="num">12</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1650092058245-659227057eb3?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Кадифен костюм Navy</b><small>MD-W1008</small></div></div></td>
<td>Дамско</td><td class="muted">Костюми</td><td class="num"><b>209 €</b></td><td class="num">6</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1650091903713-158ac1a43948?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Синя рокля с дантела</b><small>MD-W1009</small></div></div></td>
<td>Дамско</td><td class="muted">Рокли</td><td class="num"><b>119 €</b></td><td class="num">19</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1650091903034-5f3bb37c35d2?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Риза на райе</b><small>MD-W1010</small></div></div></td>
<td>Дамско</td><td class="muted">Ризи</td><td class="num"><b>59 €</b></td><td class="num">33</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1650092034396-d12b29642cf5?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Широк панталон и топ</b><small>MD-W1011</small></div></div></td>
<td>Дамско</td><td class="muted">Панталони</td><td class="num"><b>95 €</b> <s class="muted">119 €</s></td><td class="num"><span class="stock-low">2</span></td>
<td><span class="status s-amber">Малко наличност</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1662532577856-e8ee8b138a8b?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Червен комплект Rouge</b><small>MD-W1012</small></div></div></td>
<td>Дамско</td><td class="muted">Костюми</td><td class="num"><b>149 €</b></td><td class="num">27</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1764264829693-7418f9bd02a0?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Светъл дамски костюм</b><small>MD-W1013</small></div></div></td>
<td>Дамско</td><td class="muted">Костюми</td><td class="num"><b>199 €</b></td><td class="num">11</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1773853430977-3d2cde21da7a?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Зелен топ и дънки</b><small>MD-W1014</small></div></div></td>
<td>Дамско</td><td class="muted">Дънки</td><td class="num"><b>85 €</b></td><td class="num">9</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1622519407650-3df9883f76a5?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Черна тениска Essential</b><small>MD-M1015</small></div></div></td>
<td>Мъжко</td><td class="muted">Тениски</td><td class="num"><b>35 €</b></td><td class="num">24</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1776843370483-4f793bc14739?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Велурено яке Camel</b><small>MD-M1016</small></div></div></td>
<td>Мъжко</td><td class="muted">Якета</td><td class="num"><b>189 €</b></td><td class="num">8</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1618886614638-80e3c103d31a?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Черен костюм Slim Fit</b><small>MD-M1017</small></div></div></td>
<td>Мъжко</td><td class="muted">Костюми</td><td class="num"><b>289 €</b></td><td class="num"><span class="stock-low">3</span></td>
<td><span class="status s-amber">Малко наличност</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1617114919297-3c8ddb01f599?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Яке Tan Worker</b><small>MD-M1018</small></div></div></td>
<td>Мъжко</td><td class="muted">Якета</td><td class="num"><b>149 €</b> <s class="muted">179 €</s></td><td class="num">15</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1618001789159-ffffe6f96ef2?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Бяла риза с тиранти</b><small>MD-M1019</small></div></div></td>
<td>Мъжко</td><td class="muted">Ризи</td><td class="num"><b>69 €</b></td><td class="num">41</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1617113930975-f9c7243ae527?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Черно сако Evening</b><small>MD-M1020</small></div></div></td>
<td>Мъжко</td><td class="muted">Сака</td><td class="num"><b>179 €</b></td><td class="num"><span class="stock-low">0</span></td>
<td><span class="status s-red">Изчерпан</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1626557981101-aae6f84aa6ff?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Карирана риза Lino</b><small>MD-M1021</small></div></div></td>
<td>Мъжко</td><td class="muted">Ризи</td><td class="num"><b>59 €</b></td><td class="num">12</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1622450180332-3da1126f10a4?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Синя риза Oxford</b><small>MD-M1022</small></div></div></td>
<td>Мъжко</td><td class="muted">Ризи</td><td class="num"><b>65 €</b> <s class="muted">79 €</s></td><td class="num">6</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1552168212-9ceb61083ba0?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Пухено яке Urban</b><small>MD-M1023</small></div></div></td>
<td>Мъжко</td><td class="muted">Якета</td><td class="num"><b>159 €</b></td><td class="num">19</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1552252059-9d77e4059ad1?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Бяла риза и дънки</b><small>MD-M1024</small></div></div></td>
<td>Мъжко</td><td class="muted">Дънки</td><td class="num"><b>89 €</b></td><td class="num">33</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1537261131936-3cdff36a1ac9?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Бяла поло тениска</b><small>MD-M1025</small></div></div></td>
<td>Мъжко</td><td class="muted">Тениски</td><td class="num"><b>45 €</b></td><td class="num"><span class="stock-low">2</span></td>
<td><span class="status s-amber">Малко наличност</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1620228922597-cca58f177310?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Кафяво яке с цип</b><small>MD-M1026</small></div></div></td>
<td>Мъжко</td><td class="muted">Якета</td><td class="num"><b>135 €</b></td><td class="num">27</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1642886512785-b5fee9faad7f?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Червен пуловер Merino</b><small>MD-M1027</small></div></div></td>
<td>Мъжко</td><td class="muted">Пуловери</td><td class="num"><b>89 €</b> <s class="muted">109 €</s></td><td class="num">11</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1604822106141-d9dccd171fad?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Сив костюм Classic</b><small>MD-M1028</small></div></div></td>
<td>Мъжко</td><td class="muted">Костюми</td><td class="num"><b>269 €</b></td><td class="num">9</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1497881807663-38b9a95b7192?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Дънково яке за момиче</b><small>MD-K1029</small></div></div></td>
<td>Детско</td><td class="muted">Якета</td><td class="num"><b>45 €</b></td><td class="num">24</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1599624427857-461fd60c23e5?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Лятна рокля Мента</b><small>MD-K1030</small></div></div></td>
<td>Детско</td><td class="muted">Рокли</td><td class="num"><b>35 €</b></td><td class="num">8</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1554889160-1f693e60f196?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Дънково яке за момче</b><small>MD-K1031</small></div></div></td>
<td>Детско</td><td class="muted">Якета</td><td class="num"><b>49 €</b> <s class="muted">59 €</s></td><td class="num"><span class="stock-low">3</span></td>
<td><span class="status s-amber">Малко наличност</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1628345703968-6767aeea2728?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Тениска на райе</b><small>MD-K1032</small></div></div></td>
<td>Детско</td><td class="muted">Тениски</td><td class="num"><b>19 €</b></td><td class="num">15</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1715285091754-c7241fe113fc?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Плетена шапка и пуловер</b><small>MD-K1033</small></div></div></td>
<td>Детско</td><td class="muted">Пуловери</td><td class="num"><b>39 €</b></td><td class="num">41</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1715285091802-a651e9a55252?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Зимно яке с шапка</b><small>MD-K1034</small></div></div></td>
<td>Детско</td><td class="muted">Якета</td><td class="num"><b>69 €</b></td><td class="num"><span class="stock-low">0</span></td>
<td><span class="status s-red">Изчерпан</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1615874687225-e9562ecae7f6?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Син потник Summer</b><small>MD-K1035</small></div></div></td>
<td>Детско</td><td class="muted">Тениски</td><td class="num"><b>15 €</b></td><td class="num">12</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1663892041803-ae1309ecb363?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Комплект за училище</b><small>MD-K1036</small></div></div></td>
<td>Детско</td><td class="muted">Комплекти</td><td class="num"><b>55 €</b> <s class="muted">69 €</s></td><td class="num">6</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1622290291720-ac961c43ee30?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Бебешко боди Мече</b><small>MD-K1037</small></div></div></td>
<td>Детско</td><td class="muted">Бебета</td><td class="num"><b>22 €</b></td><td class="num">19</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1622290319146-7b63df48a635?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Бебешко боди Синьо</b><small>MD-K1038</small></div></div></td>
<td>Детско</td><td class="muted">Бебета</td><td class="num"><b>22 €</b></td><td class="num">33</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1622290291468-a28f7a7dc6a8?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Бяла тениска Basic</b><small>MD-K1039</small></div></div></td>
<td>Детско</td><td class="muted">Тениски</td><td class="num"><b>15 €</b></td><td class="num"><span class="stock-low">2</span></td>
<td><span class="status s-amber">Малко наличност</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1758782213532-bbb5fd89885e?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Елегантен костюм за момче</b><small>MD-K1040</small></div></div></td>
<td>Детско</td><td class="muted">Костюми</td><td class="num"><b>79 €</b></td><td class="num">27</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1554342321-0776d282ceac?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Сламена шапка и рокля</b><small>MD-K1041</small></div></div></td>
<td>Детско</td><td class="muted">Рокли</td><td class="num"><b>42 €</b></td><td class="num">11</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
<tr><td><input type="checkbox"></td>
<td><div class="prod"><img src="https://images.unsplash.com/photo-1642233471154-d9d423b6a8d5?auto=format&fit=crop&w=100&h=128&q=75" alt="" loading="lazy"><div><b>Ежедневен комплект</b><small>MD-K1042</small></div></div></td>
<td>Детско</td><td class="muted">Комплекти</td><td class="num"><b>39 €</b> <s class="muted">49 €</s></td><td class="num">9</td>
<td><span class="status s-green">Активен</span></td>
<td><div class="td-actions"><a class="icon-action" href="#" title="Редакция"><svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg></a><a class="icon-action danger" href="#" title="Изтриване"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div></td></tr>
          </tbody>
        </table></div>
        <div class="pager"><span>Показани 1–42 от 42 продукта</span><div><a href="#" class="active">1</a><a href="#">2</a><a href="#">›</a></div></div>
      </div>

      <div class="card" id="new">
        <div class="card__head"><h3>Добавяне на нов продукт</h3></div>
        <form class="card__body" action="#" method="post" enctype="multipart/form-data">
          <div class="form-grid">
            <div class="field full"><label>Име на продукта</label><input type="text" placeholder="напр. Вълнено палто Oversize"></div>
            <div class="field"><label>Категория</label><select><option>Дамско</option><option>Мъжко</option><option>Детско</option></select></div>
            <div class="field"><label>Подкатегория</label><select><option>Рокли</option><option>Якета</option><option>Палта</option><option>Костюми</option><option>Ризи</option><option>Тениски</option><option>Пуловери</option><option>Панталони</option><option>Дънки</option></select></div>
            <div class="field"><label>Цена</label><div class="input-group"><input type="number" step="0.01" placeholder="0.00"><span>€</span></div></div>
            <div class="field"><label>Стара цена (за промоция)</label><div class="input-group"><input type="number" step="0.01" placeholder="по желание"><span>€</span></div></div>
            <div class="field"><label>SKU код</label><input type="text" placeholder="MD-W1015"></div>
            <div class="field"><label>Наличност (бр.)</label><input type="number" placeholder="0"></div>
            <div class="field full"><label>Размери</label><div class="size-pick"><label><input type="checkbox" ><span>XS</span></label><label><input type="checkbox" checked><span>S</span></label><label><input type="checkbox" checked><span>M</span></label><label><input type="checkbox" checked><span>L</span></label><label><input type="checkbox" ><span>XL</span></label><label><input type="checkbox" ><span>XXL</span></label></div></div>
            <div class="field full"><label>Описание</label><textarea placeholder="Материя, кройка, съвети за поддръжка..."></textarea></div>
            <div class="field full"><label>Снимки</label><div class="upload"><svg viewBox="0 0 24 24"><path d="M12 16V4M6 10l6-6 6 6M4 20h16"/></svg><b>Плъзни снимките тук</b> или натисни за избор<br><small>JPG, PNG или WEBP до 5 MB · препоръчителен формат 3:4</small></div></div>
            <div class="field"><label class="switch"><input type="checkbox" checked><i></i> Публикуван в магазина</label></div>
            <div class="field"><label class="switch"><input type="checkbox"><i></i> Етикет „НОВО“</label></div>
          </div>
        </form>
        <div class="form-foot"><a href="#" class="btn btn--ghost">Отказ</a><a href="#" class="btn">Запази продукта</a></div>
      </div>

    </main>
  </div>
</div>
</body>
</html>
