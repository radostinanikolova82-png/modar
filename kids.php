<?php
require __DIR__ . '/includes/bootstrap.php';
$user      = current_user();
$flash     = take_flash();
$pageTitle = 'Детско — MODAR';
$active    = 'kids';
require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <div class="container">
    <p class="breadcrumb"><a href="index.php">Начало</a> / Детско</p>
    <h1>Детско</h1>
    <p>Удобни и издръжливи дрехи за бебета, момичета и момчета — от 0 до 16 години.</p>
    <div class="subcats"><span class="chip active">Всички</span><span class="chip">Бебета</span><span class="chip">Комплекти</span><span class="chip">Костюми</span><span class="chip">Пуловери</span><span class="chip">Рокли</span><span class="chip">Тениски</span><span class="chip">Якета</span></div>
  </div>
</section>

<div class="container">
  <div class="catalog">
    <aside class="filters">
      <div class="filter"><h6>Категория</h6><label class="check"><input type="checkbox"> Бебета <small>2</small></label><label class="check"><input type="checkbox"> Комплекти <small>2</small></label><label class="check"><input type="checkbox"> Костюми <small>1</small></label><label class="check"><input type="checkbox"> Пуловери <small>1</small></label><label class="check"><input type="checkbox"> Рокли <small>2</small></label><label class="check"><input type="checkbox"> Тениски <small>3</small></label><label class="check"><input type="checkbox"> Якета <small>3</small></label></div>
      <div class="filter"><h6>Размер</h6><div class="sizes"><label><input type="checkbox"><span>2г</span></label><label><input type="checkbox"><span>4г</span></label><label><input type="checkbox"><span>6г</span></label><label><input type="checkbox"><span>8г</span></label><label><input type="checkbox"><span>10г</span></label><label><input type="checkbox"><span>12г</span></label><label><input type="checkbox"><span>14г</span></label><label><input type="checkbox"><span>16г</span></label></div></div>
      <div class="filter"><h6>Цвят</h6><div class="colors"><label><input type="checkbox"><i style="background:#1b1a18"></i></label><label><input type="checkbox"><i style="background:#ffffff"></i></label><label><input type="checkbox"><i style="background:#d9cbb6"></i></label><label><input type="checkbox"><i style="background:#8a7b6a"></i></label><label><input type="checkbox"><i style="background:#4a5a6a"></i></label><label><input type="checkbox"><i style="background:#9a4a2e"></i></label><label><input type="checkbox"><i style="background:#c9a227"></i></label><label><input type="checkbox"><i style="background:#6b7d5c"></i></label></div></div>
      <div class="filter"><h6>Цена</h6><input type="range" class="range" min="0" max="300" value="300"><div class="range-vals"><span>0 €</span><span>300 €</span></div></div>
      <div class="filter">
        <h6>Други</h6>
        <label class="check"><input type="checkbox"> Само в промоция</label>
        <label class="check"><input type="checkbox"> Нови артикули</label>
        <label class="check"><input type="checkbox"> В наличност</label>
      </div>
    </aside>

    <section>
      <div class="toolbar">
        <p>Показани <b>14</b> артикула</p>
        <select class="select" aria-label="Подреди">
          <option>Подреди: Препоръчани</option>
          <option>Най-нови</option>
          <option>Цена: ниска към висока</option>
          <option>Цена: висока към ниска</option>
          <option>Най-продавани</option>
        </select>
      </div>
      <div class="grid grid--3">
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav41"><label for="fav41" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1497881807663-38b9a95b7192?auto=format&fit=crop&w=600&h=800&q=75" alt="Дънково яке за момиче" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Дънково яке за момиче</a></h3>
        <p class="card__meta">Детско · Якета</p>
        <div class="card__row">
          <span class="price">45 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav42"><label for="fav42" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1599624427857-461fd60c23e5?auto=format&fit=crop&w=600&h=800&q=75" alt="Лятна рокля Мента" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Лятна рокля Мента</a></h3>
        <p class="card__meta">Детско · Рокли</p>
        <div class="card__row">
          <span class="price">35 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge badge--sale">-15%</span>
          <div class="fav"><input type="checkbox" id="fav43"><label for="fav43" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1554889160-1f693e60f196?auto=format&fit=crop&w=600&h=800&q=75" alt="Дънково яке за момче" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Дънково яке за момче</a></h3>
        <p class="card__meta">Детско · Якета</p>
        <div class="card__row">
          <span class="price price--sale">49 €<s>59 €</s></span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav44"><label for="fav44" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1628345703968-6767aeea2728?auto=format&fit=crop&w=600&h=800&q=75" alt="Тениска на райе" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Тениска на райе</a></h3>
        <p class="card__meta">Детско · Тениски</p>
        <div class="card__row">
          <span class="price">19 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav45"><label for="fav45" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1715285091754-c7241fe113fc?auto=format&fit=crop&w=600&h=800&q=75" alt="Плетена шапка и пуловер" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Плетена шапка и пуловер</a></h3>
        <p class="card__meta">Детско · Пуловери</p>
        <div class="card__row">
          <span class="price">39 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav46"><label for="fav46" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1715285091802-a651e9a55252?auto=format&fit=crop&w=600&h=800&q=75" alt="Зимно яке с шапка" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Зимно яке с шапка</a></h3>
        <p class="card__meta">Детско · Якета</p>
        <div class="card__row">
          <span class="price">69 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav47"><label for="fav47" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1615874687225-e9562ecae7f6?auto=format&fit=crop&w=600&h=800&q=75" alt="Син потник Summer" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Син потник Summer</a></h3>
        <p class="card__meta">Детско · Тениски</p>
        <div class="card__row">
          <span class="price">15 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge badge--sale">-20%</span>
          <div class="fav"><input type="checkbox" id="fav48"><label for="fav48" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1663892041803-ae1309ecb363?auto=format&fit=crop&w=600&h=800&q=75" alt="Комплект за училище" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Комплект за училище</a></h3>
        <p class="card__meta">Детско · Комплекти</p>
        <div class="card__row">
          <span class="price price--sale">55 €<s>69 €</s></span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav49"><label for="fav49" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1622290291720-ac961c43ee30?auto=format&fit=crop&w=600&h=800&q=75" alt="Бебешко боди Мече" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Бебешко боди Мече</a></h3>
        <p class="card__meta">Детско · Бебета</p>
        <div class="card__row">
          <span class="price">22 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav50"><label for="fav50" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1622290319146-7b63df48a635?auto=format&fit=crop&w=600&h=800&q=75" alt="Бебешко боди Синьо" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Бебешко боди Синьо</a></h3>
        <p class="card__meta">Детско · Бебета</p>
        <div class="card__row">
          <span class="price">22 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav51"><label for="fav51" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1622290291468-a28f7a7dc6a8?auto=format&fit=crop&w=600&h=800&q=75" alt="Бяла тениска Basic" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Бяла тениска Basic</a></h3>
        <p class="card__meta">Детско · Тениски</p>
        <div class="card__row">
          <span class="price">15 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav52"><label for="fav52" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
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
          
          <div class="fav"><input type="checkbox" id="fav53"><label for="fav53" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1554342321-0776d282ceac?auto=format&fit=crop&w=600&h=800&q=75" alt="Сламена шапка и рокля" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Сламена шапка и рокля</a></h3>
        <p class="card__meta">Детско · Рокли</p>
        <div class="card__row">
          <span class="price">42 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge badge--sale">-20%</span>
          <div class="fav"><input type="checkbox" id="fav54"><label for="fav54" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1642233471154-d9d423b6a8d5?auto=format&fit=crop&w=600&h=800&q=75" alt="Ежедневен комплект" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Ежедневен комплект</a></h3>
        <p class="card__meta">Детско · Комплекти</p>
        <div class="card__row">
          <span class="price price--sale">39 €<s>49 €</s></span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      </div>
      <nav class="pagination"><a href="#" class="active">1</a><a href="#">2</a><a href="#">3</a><a href="#">›</a></nav>
    </section>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
