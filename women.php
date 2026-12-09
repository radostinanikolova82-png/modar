<?php
require __DIR__ . '/includes/bootstrap.php';
$user      = current_user();
$flash     = take_flash();
$pageTitle = 'Дамско — MODAR';
$active    = 'women';
require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <div class="container">
    <p class="breadcrumb"><a href="index.php">Начало</a> / Дамско</p>
    <h1>Дамско</h1>
    <p>Рокли, сака, костюми и ежедневни комплекти — изчистени силуети в неутрални тонове.</p>
    <div class="subcats"><span class="chip active">Всички</span><span class="chip">Дънки</span><span class="chip">Костюми</span><span class="chip">Панталони</span><span class="chip">Ризи</span><span class="chip">Рокли</span><span class="chip">Сака</span><span class="chip">Спортни</span><span class="chip">Топове</span><span class="chip">Якета</span></div>
  </div>
</section>

<div class="container">
  <div class="catalog">
    <aside class="filters">
      <div class="filter"><h6>Категория</h6><label class="check"><input type="checkbox"> Дънки <small>1</small></label><label class="check"><input type="checkbox"> Костюми <small>4</small></label><label class="check"><input type="checkbox"> Панталони <small>1</small></label><label class="check"><input type="checkbox"> Ризи <small>1</small></label><label class="check"><input type="checkbox"> Рокли <small>3</small></label><label class="check"><input type="checkbox"> Сака <small>1</small></label><label class="check"><input type="checkbox"> Спортни <small>1</small></label><label class="check"><input type="checkbox"> Топове <small>1</small></label><label class="check"><input type="checkbox"> Якета <small>1</small></label></div>
      <div class="filter"><h6>Размер</h6><div class="sizes"><label><input type="checkbox"><span>XS</span></label><label><input type="checkbox"><span>S</span></label><label><input type="checkbox"><span>M</span></label><label><input type="checkbox"><span>L</span></label><label><input type="checkbox"><span>XL</span></label><label><input type="checkbox"><span>XXL</span></label><label><input type="checkbox"><span>3XL</span></label><label><input type="checkbox"><span>4XL</span></label></div></div>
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
          <div class="fav"><input type="checkbox" id="fav13"><label for="fav13" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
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
          
          <div class="fav"><input type="checkbox" id="fav14"><label for="fav14" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1613915617430-8ab0fd7c6baf?auto=format&fit=crop&w=600&h=800&q=75" alt="Костюм с широк панталон" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Костюм с широк панталон</a></h3>
        <p class="card__meta">Дамско · Костюми</p>
        <div class="card__row">
          <span class="price">189 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge badge--sale">-25%</span>
          <div class="fav"><input type="checkbox" id="fav15"><label for="fav15" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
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
          
          <div class="fav"><input type="checkbox" id="fav16"><label for="fav16" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1601597565151-70c4020dc0e1?auto=format&fit=crop&w=600&h=800&q=75" alt="Черно-бяла рокля" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Черно-бяла рокля</a></h3>
        <p class="card__meta">Дамско · Рокли</p>
        <div class="card__row">
          <span class="price">99 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav17"><label for="fav17" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1512068549487-5e79d74c7fc3?auto=format&fit=crop&w=600&h=800&q=75" alt="Кожено яке байкър" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Кожено яке байкър</a></h3>
        <p class="card__meta">Дамско · Якета</p>
        <div class="card__row">
          <span class="price">219 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge badge--sale">-20%</span>
          <div class="fav"><input type="checkbox" id="fav18"><label for="fav18" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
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
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav19"><label for="fav19" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=600&h=800&q=75" alt="Бял топ без ръкави" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Бял топ без ръкави</a></h3>
        <p class="card__meta">Дамско · Топове</p>
        <div class="card__row">
          <span class="price">39 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav20"><label for="fav20" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1650092058245-659227057eb3?auto=format&fit=crop&w=600&h=800&q=75" alt="Кадифен костюм Navy" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Кадифен костюм Navy</a></h3>
        <p class="card__meta">Дамско · Костюми</p>
        <div class="card__row">
          <span class="price">209 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav21"><label for="fav21" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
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
          
          <div class="fav"><input type="checkbox" id="fav22"><label for="fav22" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1650091903034-5f3bb37c35d2?auto=format&fit=crop&w=600&h=800&q=75" alt="Риза на райе" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Риза на райе</a></h3>
        <p class="card__meta">Дамско · Ризи</p>
        <div class="card__row">
          <span class="price">59 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge badge--sale">-20%</span>
          <div class="fav"><input type="checkbox" id="fav23"><label for="fav23" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1650092034396-d12b29642cf5?auto=format&fit=crop&w=600&h=800&q=75" alt="Широк панталон и топ" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Широк панталон и топ</a></h3>
        <p class="card__meta">Дамско · Панталони</p>
        <div class="card__row">
          <span class="price price--sale">95 €<s>119 €</s></span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav24"><label for="fav24" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1662532577856-e8ee8b138a8b?auto=format&fit=crop&w=600&h=800&q=75" alt="Червен комплект Rouge" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Червен комплект Rouge</a></h3>
        <p class="card__meta">Дамско · Костюми</p>
        <div class="card__row">
          <span class="price">149 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav25"><label for="fav25" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1764264829693-7418f9bd02a0?auto=format&fit=crop&w=600&h=800&q=75" alt="Светъл дамски костюм" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Светъл дамски костюм</a></h3>
        <p class="card__meta">Дамско · Костюми</p>
        <div class="card__row">
          <span class="price">199 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav26"><label for="fav26" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1773853430977-3d2cde21da7a?auto=format&fit=crop&w=600&h=800&q=75" alt="Зелен топ и дънки" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Зелен топ и дънки</a></h3>
        <p class="card__meta">Дамско · Дънки</p>
        <div class="card__row">
          <span class="price">85 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      </div>
      <nav class="pagination"><a href="#" class="active">1</a><a href="#">2</a><a href="#">3</a><a href="#">›</a></nav>
    </section>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
