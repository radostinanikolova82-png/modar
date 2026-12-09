<?php require __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="bg">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Промо кодове и томбола — MODAR Админ</title>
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
<a href="users.php"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-5.5 7-5.5s7 2 7 5.5"/><path d="M16 4.5a3.5 3.5 0 010 7M22 20c0-3-2-5-5-5.4"/></svg> Клиенти</a>
<a href="promo.php" class="active"><svg viewBox="0 0 24 24"><path d="M3 12V3h9l9 9-9 9-9-9z"/><circle cx="7.5" cy="7.5" r="1.5"/></svg> Промо кодове и томбола</a>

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
        <div><h1>Промо кодове и томбола</h1><p>Отстъпки, кампании и колелото на късмета</p></div>
        <div class="actions"><a href="#create" class="btn"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg> Нов промо код</a></div>
      </div>

      <div class="row">
        <div class="card">
          <div class="card__head"><h3>Промо кодове</h3><a href="#create">+ Нов код</a></div>
          <div class="table-wrap"><table>
            <thead><tr><th>Код</th><th>Тип</th><th>Стойност</th><th>Мин. поръчка</th><th>Използвания</th><th>Валиден до</th><th>Статус</th><th></th></tr></thead>
            <tbody><tr><td colspan="8" class="empty">Все още няма промо кодове. Създай първия от формата вдясно.</td></tr></tbody>
          </table></div>
        </div>
        <div class="card" id="create">
          <div class="card__head"><h3>Създай промо код</h3></div>
          <form class="card__body" action="#" method="post">
            <div class="form-grid">
              <div class="field full"><label>Код</label><input type="text" placeholder="напр. XMAS20" style="text-transform:uppercase"><small>Клиентите въвеждат кода в количката</small></div>
              <div class="field"><label>Тип отстъпка</label><select><option>Процент (%)</option><option>Фиксирана сума (€)</option><option>Безплатна доставка</option></select></div>
              <div class="field"><label>Стойност</label><input type="number" placeholder="20"></div>
              <div class="field"><label>Мин. сума на поръчка</label><div class="input-group"><input type="number" placeholder="0"><span>€</span></div></div>
              <div class="field"><label>Макс. използвания</label><input type="number" placeholder="без лимит"></div>
              <div class="field"><label>Валиден от</label><input type="date" value="2026-12-01"></div>
              <div class="field"><label>Валиден до</label><input type="date" value="2026-12-31"></div>
              <div class="field full"><label>Важи за</label><select><option>Всички продукти</option><option>Само Дамско</option><option>Само Мъжко</option><option>Само Детско</option><option>Само артикули без намаление</option></select></div>
              <div class="field full"><label class="switch"><input type="checkbox" checked><i></i> По едно използване на клиент</label></div>
            </div>
          </form>
          <div class="form-foot"><a href="#" class="btn">Създай кода</a></div>
        </div>
      </div>

      <div class="row">
        <div class="card">
          <div class="card__head"><h3>Томбола — награди и шансове</h3><span class="muted" style="font-size:13px">Общо: 100%</span></div>
          <div class="card__body">
            <div class="prize-row muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.1em;font-weight:600"><span></span><span>Награда</span><span>Шанс</span><span>Активна</span><span></span></div>
            <div class="prize-row"><span class="dot" style="background:#f1ede6;border:1px solid #ddd"></span><input value="5% отстъпка"><div class="input-group"><input value="25" style="border-radius:6px 0 0 6px"><span style="padding:7px 9px">%</span></div><label class="switch"><input type="checkbox" checked><i></i></label><a class="icon-action danger" href="#"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div><div class="prize-row"><span class="dot" style="background:#b89f86;border:1px solid #ddd"></span><input value="10% отстъпка"><div class="input-group"><input value="20" style="border-radius:6px 0 0 6px"><span style="padding:7px 9px">%</span></div><label class="switch"><input type="checkbox" checked><i></i></label><a class="icon-action danger" href="#"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div><div class="prize-row"><span class="dot" style="background:#f1ede6;border:1px solid #ddd"></span><input value="Безплатна доставка"><div class="input-group"><input value="18" style="border-radius:6px 0 0 6px"><span style="padding:7px 9px">%</span></div><label class="switch"><input type="checkbox" checked><i></i></label><a class="icon-action danger" href="#"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div><div class="prize-row"><span class="dot" style="background:#6d5c4d;border:1px solid #ddd"></span><input value="15% отстъпка"><div class="input-group"><input value="15" style="border-radius:6px 0 0 6px"><span style="padding:7px 9px">%</span></div><label class="switch"><input type="checkbox" checked><i></i></label><a class="icon-action danger" href="#"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div><div class="prize-row"><span class="dot" style="background:#ece7df;border:1px solid #ddd"></span><input value="Опитай пак утре"><div class="input-group"><input value="12" style="border-radius:6px 0 0 6px"><span style="padding:7px 9px">%</span></div><label class="switch"><input type="checkbox" checked><i></i></label><a class="icon-action danger" href="#"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div><div class="prize-row"><span class="dot" style="background:#9a4a2e;border:1px solid #ddd"></span><input value="20% отстъпка"><div class="input-group"><input value="7" style="border-radius:6px 0 0 6px"><span style="padding:7px 9px">%</span></div><label class="switch"><input type="checkbox" checked><i></i></label><a class="icon-action danger" href="#"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div><div class="prize-row"><span class="dot" style="background:#1b1a18;border:1px solid #ddd"></span><input value="30% отстъпка"><div class="input-group"><input value="3" style="border-radius:6px 0 0 6px"><span style="padding:7px 9px">%</span></div><label class="switch"><input type="checkbox" checked><i></i></label><a class="icon-action danger" href="#"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></a></div>
            <div style="margin-top:16px;display:flex;gap:10px;flex-wrap:wrap"><a href="#" class="btn btn--ghost"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg> Добави награда</a><a href="#" class="btn">Запази наградите</a></div>
          </div>
        </div>
        <div class="card">
          <div class="card__head"><h3>Колело на късмета</h3><label class="switch"><input type="checkbox" checked><i></i> Включено</label></div>
          <div class="card__body">
            <div class="wheel-admin"></div>
            <div class="form-grid" style="margin-top:22px">
              <div class="field"><label>Завъртания на ден</label><input type="number" value="1"></div>
              <div class="field"><label>Валидност на наградата</label><div class="input-group"><input type="number" value="7"><span>дни</span></div></div>
              <div class="field full"><label class="switch"><input type="checkbox" checked><i></i> Само за регистрирани клиенти</label></div>
            </div>
            <div class="note" style="margin-top:16px"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/></svg><span>Всяко завъртане се записва в базата данни с потребител, дата, IP адрес и генериран код, за да няма злоупотреби.</span></div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card__head"><h3>Последни завъртания</h3><a href="#">Виж всички →</a></div>
        <div class="table-wrap"><table>
          <thead><tr><th>Клиент</th><th>Дата</th><th>Награда</th><th>Генериран код</th><th>Статус</th></tr></thead>
          <tbody><tr><td colspan="5" class="empty">Все още няма завъртания на колелото.</td></tr></tbody>
        </table></div>
      </div>

    </main>
  </div>
</div>
</body>
</html>
