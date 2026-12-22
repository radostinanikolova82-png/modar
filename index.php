<?php
require __DIR__ . '/includes/bootstrap.php';
$user      = current_user();
$flash     = take_flash();
$pageTitle = 'MODAR — Онлайн магазин за дрехи';
$active    = 'new';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="container">
    <div class="hero__text">
      <span class="eyebrow">Колекция Есен / Зима 2026</span>
      <h1>Изискана<br>елегантност.</h1>
      <p>Вълнени палта, мек кашмир и изчистени силуети — гардероб, създаден да издържи повече от един сезон.</p>
      <div class="hero__actions">
        <a href="women.php" class="btn">Пазарувай сега</a>
        <a href="men.php" class="btn btn--outline">Мъжка колекция</a>
      </div>
      <div class="hero__dots"><span></span><span></span><span></span><span></span></div>
    </div>
    <div class="hero__media">
      <img src="https://images.unsplash.com/photo-1603189343302-e603f7add05a?auto=format&fit=crop&w=1100&h=1300&q=75" alt="Модел в черно сако">
      <span class="hero__caption">Сако Wide Sleeve<br>Панталон Wool Tailored</span>
    </div>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="cats"><a class="cat" href="women.php"><div class="cat__img"><img src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=400&h=533&q=75" alt="Дамско" loading="lazy"></div><span>Дамско</span></a><a class="cat" href="men.php"><div class="cat__img"><img src="https://images.unsplash.com/photo-1488161628813-04466f872be2?auto=format&fit=crop&w=400&h=533&q=75" alt="Мъжко" loading="lazy"></div><span>Мъжко</span></a><a class="cat" href="kids.php"><div class="cat__img"><img src="https://images.unsplash.com/photo-1607453998825-f3f36da5ab18?auto=format&fit=crop&w=400&h=533&q=75" alt="Детско" loading="lazy"></div><span>Детско</span></a><a class="cat" href="women.php"><div class="cat__img"><img src="https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?auto=format&fit=crop&w=400&h=533&q=75" alt="Нови" loading="lazy"></div><span>Нови</span></a><a class="cat" href="men.php"><div class="cat__img"><img src="https://images.unsplash.com/photo-1525507119028-ed4c629a60a3?auto=format&fit=crop&w=400&h=533&q=75" alt="Колекции" loading="lazy"></div><span>Колекции</span></a><a class="cat" href="kids.php"><div class="cat__img"><img src="https://images.unsplash.com/photo-1540221652346-e5dd6b50f3e7?auto=format&fit=crop&w=400&h=533&q=75" alt="Промоции" loading="lazy"></div><span>Промоции</span></a></div>
  </div>
</section>

<section class="section" id="new" style="padding-top:24px">
  <div class="container">
    <div class="section__head">
      <h2 class="section__title">Нови попадения</h2>
      <a href="women.php" class="link-arrow">Виж всички</a>
    </div>
    <div class="grid">
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav1"><label for="fav1" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1612731486606-2614b4d74921?auto=format&fit=crop&w=600&h=800&q=75" alt="Класическо черно сако" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Класическо черно сако</a></h3>
        <p class="card__meta">Дамско · Сака</p>
        <div class="card__row">
          <span class="price">129 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav2"><label for="fav2" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1776843370483-4f793bc14739?auto=format&fit=crop&w=600&h=800&q=75" alt="Велурено яке Camel" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Велурено яке Camel</a></h3>
        <p class="card__meta">Мъжко · Якета</p>
        <div class="card__row">
          <span class="price">189 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav3"><label for="fav3" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1512068549487-5e79d74c7fc3?auto=format&fit=crop&w=600&h=800&q=75" alt="Кожено яке байкър" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Кожено яке байкър</a></h3>
        <p class="card__meta">Дамско · Якета</p>
        <div class="card__row">
          <span class="price">219 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav4"><label for="fav4" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1497881807663-38b9a95b7192?auto=format&fit=crop&w=600&h=800&q=75" alt="Дънково яке за момиче" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Дънково яке за момиче</a></h3>
        <p class="card__meta">Детско · Якета</p>
        <div class="card__row">
          <span class="price">45 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav5"><label for="fav5" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1620228922597-cca58f177310?auto=format&fit=crop&w=600&h=800&q=75" alt="Кафяво яке с цип" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Кафяво яке с цип</a></h3>
        <p class="card__meta">Мъжко · Якета</p>
        <div class="card__row">
          <span class="price">135 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav6"><label for="fav6" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1650091903713-158ac1a43948?auto=format&fit=crop&w=600&h=800&q=75" alt="Синя рокля с дантела" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Синя рокля с дантела</a></h3>
        <p class="card__meta">Дамско · Рокли</p>
        <div class="card__row">
          <span class="price">119 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav7"><label for="fav7" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1758782213532-bbb5fd89885e?auto=format&fit=crop&w=600&h=800&q=75" alt="Елегантен костюм за момче" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Елегантен костюм за момче</a></h3>
        <p class="card__meta">Детско · Костюми</p>
        <div class="card__row">
          <span class="price">79 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav8"><label for="fav8" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1622519407650-3df9883f76a5?auto=format&fit=crop&w=600&h=800&q=75" alt="Черна тениска Essential" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Черна тениска Essential</a></h3>
        <p class="card__meta">Мъжко · Тениски</p>
        <div class="card__row">
          <span class="price">35 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
    </div>
  </div>
</section>

<section id="wheel">
  <div class="wheel-banner">
    <div class="wheel-banner__text">
      <span class="eyebrow">Томбола MODAR</span>
      <h2>Завърти колелото на късмета</h2>
      <p>Регистрирай се и получи едно безплатно завъртане всеки ден. Печели отстъпки до 30%, безплатна доставка или подарък към поръчката.</p>
      <a href="#" class="btn btn--light">Завърти сега</a>
      <div><span class="promo-code">Или използвай код <b>MODAR10</b> за −10% на първа поръчка</span></div>
    </div>
    <div class="wheel-wrap">
      <span class="wheel-pointer"></span>
      <div class="wheel"><span>5%</span><span>10%</span><span>🎁</span><span>15%</span><span>20%</span><span>🚚</span><span>5%</span><span>30%</span></div>
    </div>
  </div>
</section>

<section class="section" id="lookbook">
  <div class="container">
    <div class="section__head">
      <h2 class="section__title">Пазарувай по категория</h2>
    </div>
    <div class="split">
      <a href="women.php" class="split__item"><img src="https://images.unsplash.com/photo-1574015974293-817f0ebebb74?auto=format&fit=crop&w=800&h=1000&q=75" alt="Дамска мода" loading="lazy"><div class="split__label"><h3>Дамско</h3><span>Разгледай</span></div></a>
      <a href="men.php" class="split__item"><img src="https://images.unsplash.com/photo-1617114919297-3c8ddb01f599?auto=format&fit=crop&w=800&h=1000&q=75" alt="Мъжка мода" loading="lazy"><div class="split__label"><h3>Мъжко</h3><span>Разгледай</span></div></a>
      <a href="kids.php" class="split__item"><img src="https://images.unsplash.com/photo-1497881807663-38b9a95b7192?auto=format&fit=crop&w=800&h=1000&q=75" alt="Детска мода" loading="lazy"><div class="split__label"><h3>Детско</h3><span>Разгледай</span></div></a>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section__head">
      <h2 class="section__title">Най-продавани</h2>
      <a href="men.php" class="link-arrow">Виж всички</a>
    </div>
    <div class="grid">
      <article class="card">
        <div class="card__media">
          <span class="badge badge--sale">-25%</span>
          <div class="fav"><input type="checkbox" id="fav9"><label for="fav9" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1562151270-c7d22ceb586a?auto=format&fit=crop&w=600&h=800&q=75" alt="Жълта рокля с дълъг ръкав" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Жълта рокля с дълъг ръкав</a></h3>
        <p class="card__meta">Дамско · Рокли</p>
        <div class="card__row">
          <span class="price price--sale">89 €<s>119 €</s></span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge badge--sale">-15%</span>
          <div class="fav"><input type="checkbox" id="fav10"><label for="fav10" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1617114919297-3c8ddb01f599?auto=format&fit=crop&w=600&h=800&q=75" alt="Яке Tan Worker" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Яке Tan Worker</a></h3>
        <p class="card__meta">Мъжко · Якета</p>
        <div class="card__row">
          <span class="price price--sale">149 €<s>179 €</s></span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge badge--sale">-15%</span>
          <div class="fav"><input type="checkbox" id="fav11"><label for="fav11" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1554889160-1f693e60f196?auto=format&fit=crop&w=600&h=800&q=75" alt="Дънково яке за момче" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Дънково яке за момче</a></h3>
        <p class="card__meta">Детско · Якета</p>
        <div class="card__row">
          <span class="price price--sale">49 €<s>59 €</s></span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge badge--sale">-20%</span>
          <div class="fav"><input type="checkbox" id="fav12"><label for="fav12" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&h=800&q=75" alt="Спортен комплект Sunny" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Спортен комплект Sunny</a></h3>
        <p class="card__meta">Дамско · Спортни</p>
        <div class="card__row">
          <span class="price price--sale">79 €<s>99 €</s></span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="section section--tight" style="padding-top:0">
  <div class="container">
    <div class="perks">
      <div class="perk"><svg viewBox="0 0 24 24"><path d="M2 6h12v10H2zM14 10h4l4 4v2h-8z"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/></svg><div><h4>Безплатна доставка</h4><p>За поръчки над 60 € до офис или адрес</p></div></div>
      <div class="perk"><svg viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="1"/><circle cx="12" cy="12" r="3"/></svg><div><h4>Наложен платеж</h4><p>Плащаш при получаване или с карта онлайн</p></div></div>
      <div class="perk"><svg viewBox="0 0 24 24"><path d="M4 9h11a5 5 0 010 10H8"/><path d="M8 5L4 9l4 4"/></svg><div><h4>30 дни за връщане</h4><p>Лесна замяна на размер без въпроси</p></div></div>
      <div class="perk"><svg viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="1"/><path d="M8 10V7a4 4 0 018 0v3"/></svg><div><h4>Сигурно плащане</h4><p>Защитени плащания с 3D Secure</p></div></div>
    </div>
  </div>
</section>

<section class="section" id="login">
  <div class="container">
    <div class="social-join">
      <div>
        <span class="eyebrow">MODAR Клуб</span>
        <h2>Влез с един клик и пазарувай по-бързо</h2>
        <p>Запазвай любими артикули, следи поръчките си, получавай ежедневно завъртане в томболата и персонални промо кодове.</p>
      </div>
      <?php if ($user): ?>
      <div class="social-btns">
        <p class="logged-in">Влязъл/влязла си като <b><?= e($user['name']) ?></b><?php if ($user['email']): ?><br><small><?= e($user['email']) ?></small><?php endif; ?></p>
        <a href="women.php" class="btn">Започни пазаруването</a>
        <a href="logout.php" class="btn btn--outline">Изход</a>
      </div>
      <?php else: ?>
      <div class="social-btns">
        <a href="google.login.php" class="social-btn"><svg viewBox="0 0 24 24"><path fill="#4285F4" d="M23 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.2a5.3 5.3 0 01-2.3 3.5v2.9h3.7c2.2-2 3.4-5 3.4-8.5z"/><path fill="#34A853" d="M12 23.5c3.1 0 5.7-1 7.6-2.8l-3.7-2.9c-1 .7-2.3 1.1-3.9 1.1-3 0-5.5-2-6.4-4.7H1.8v3A11.5 11.5 0 0012 23.5z"/><path fill="#FBBC05" d="M5.6 14.2a6.9 6.9 0 010-4.4v-3H1.8a11.5 11.5 0 000 10.4l3.8-3z"/><path fill="#EA4335" d="M12 5c1.7 0 3.2.6 4.4 1.7l3.3-3.3A11.5 11.5 0 001.8 6.8l3.8 3C6.5 7 9 5 12 5z"/></svg> Продължи с Google</a>
        <a href="facebook.login.php" class="social-btn"><svg viewBox="0 0 24 24"><path fill="#1877F2" d="M24 12a12 12 0 10-13.9 11.9v-8.4H7.1V12h3V9.4c0-3 1.8-4.7 4.5-4.7 1.3 0 2.7.2 2.7.2v3h-1.5c-1.5 0-2 .9-2 1.9V12h3.4l-.5 3.5h-2.9v8.4A12 12 0 0024 12z"/></svg> Продължи с Facebook</a>
        <a href="#" class="social-btn"><svg viewBox="0 0 24 24"><path fill="#000" d="M16.4 12.6c0-2.6 2.1-3.8 2.2-3.9-1.2-1.8-3.1-2-3.7-2-1.6-.2-3.1.9-3.9.9-.8 0-2-.9-3.4-.9-1.7 0-3.3 1-4.2 2.6-1.8 3.1-.5 7.7 1.3 10.2.9 1.2 1.9 2.6 3.2 2.6 1.3-.1 1.8-.8 3.3-.8 1.6 0 2 .8 3.4.8 1.4 0 2.3-1.3 3.1-2.5 1-1.4 1.4-2.8 1.4-2.9 0 0-2.7-1-2.7-4.1zM13.9 4.9c.7-.9 1.2-2 1.1-3.2-1 0-2.3.7-3 1.6-.7.8-1.2 2-1.1 3.1 1.1.1 2.3-.6 3-1.5z"/></svg> Продължи с Apple</a>
        <a href="#" class="social-btn"><svg style="stroke:#1b1a18;fill:none;stroke-width:1.6" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg> Регистрация с имейл</a>
        <p class="social-note">С влизането приемаш <a href="terms.php">Общите условия</a> и <a href="privacy.php">Политиката за поверителност</a>.</p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="newsletter">
      <span class="eyebrow">Бюлетин</span>
      <h2>Първа научавай за новите колекции</h2>
      <p>Абонирай се и получи 10% отстъпка за първата си поръчка.</p>
      <form action="#" method="post">
        <input type="email" placeholder="Твоят имейл адрес" required>
        <button class="btn" type="submit">Абонирай се</button>
      </form>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
