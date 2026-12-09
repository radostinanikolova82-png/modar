<?php
require __DIR__ . '/includes/bootstrap.php';
$user      = current_user();
$flash     = take_flash();
$pageTitle = 'Мъжко — MODAR';
$active    = 'men';
require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <div class="container">
    <p class="breadcrumb"><a href="index.php">Начало</a> / Мъжко</p>
    <h1>Мъжко</h1>
    <p>Ризи, якета, костюми и базови тениски за всеки ден и специални поводи.</p>
    <div class="subcats"><span class="chip active">Всички</span><span class="chip">Дънки</span><span class="chip">Костюми</span><span class="chip">Пуловери</span><span class="chip">Ризи</span><span class="chip">Сака</span><span class="chip">Тениски</span><span class="chip">Якета</span></div>
  </div>
</section>

<div class="container">
  <div class="catalog">
    <aside class="filters">
      <div class="filter"><h6>Категория</h6><label class="check"><input type="checkbox"> Дънки <small>1</small></label><label class="check"><input type="checkbox"> Костюми <small>2</small></label><label class="check"><input type="checkbox"> Пуловери <small>1</small></label><label class="check"><input type="checkbox"> Ризи <small>3</small></label><label class="check"><input type="checkbox"> Сака <small>1</small></label><label class="check"><input type="checkbox"> Тениски <small>2</small></label><label class="check"><input type="checkbox"> Якета <small>4</small></label></div>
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
          <div class="fav"><input type="checkbox" id="fav27"><label for="fav27" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1622519407650-3df9883f76a5?auto=format&fit=crop&w=600&h=800&q=75" alt="Черна тениска Essential" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Черна тениска Essential</a></h3>
        <p class="card__meta">Мъжко · Тениски</p>
        <div class="card__row">
          <span class="price">35 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav28"><label for="fav28" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1776843370483-4f793bc14739?auto=format&fit=crop&w=600&h=800&q=75" alt="Велурено яке Camel" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Велурено яке Camel</a></h3>
        <p class="card__meta">Мъжко · Якета</p>
        <div class="card__row">
          <span class="price">189 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav29"><label for="fav29" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1618886614638-80e3c103d31a?auto=format&fit=crop&w=600&h=800&q=75" alt="Черен костюм Slim Fit" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Черен костюм Slim Fit</a></h3>
        <p class="card__meta">Мъжко · Костюми</p>
        <div class="card__row">
          <span class="price">289 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge badge--sale">-15%</span>
          <div class="fav"><input type="checkbox" id="fav30"><label for="fav30" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1617114919297-3c8ddb01f599?auto=format&fit=crop&w=600&h=800&q=75" alt="Яке Tan Worker" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Яке Tan Worker</a></h3>
        <p class="card__meta">Мъжко · Якета</p>
        <div class="card__row">
          <span class="price price--sale">149 €<s>179 €</s></span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav31"><label for="fav31" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1618001789159-ffffe6f96ef2?auto=format&fit=crop&w=600&h=800&q=75" alt="Бяла риза с тиранти" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Бяла риза с тиранти</a></h3>
        <p class="card__meta">Мъжко · Ризи</p>
        <div class="card__row">
          <span class="price">69 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav32"><label for="fav32" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1617113930975-f9c7243ae527?auto=format&fit=crop&w=600&h=800&q=75" alt="Черно сако Evening" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Черно сако Evening</a></h3>
        <p class="card__meta">Мъжко · Сака</p>
        <div class="card__row">
          <span class="price">179 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav33"><label for="fav33" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1626557981101-aae6f84aa6ff?auto=format&fit=crop&w=600&h=800&q=75" alt="Карирана риза Lino" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Карирана риза Lino</a></h3>
        <p class="card__meta">Мъжко · Ризи</p>
        <div class="card__row">
          <span class="price">59 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge badge--sale">-18%</span>
          <div class="fav"><input type="checkbox" id="fav34"><label for="fav34" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1622450180332-3da1126f10a4?auto=format&fit=crop&w=600&h=800&q=75" alt="Синя риза Oxford" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Синя риза Oxford</a></h3>
        <p class="card__meta">Мъжко · Ризи</p>
        <div class="card__row">
          <span class="price price--sale">65 €<s>79 €</s></span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav35"><label for="fav35" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1552168212-9ceb61083ba0?auto=format&fit=crop&w=600&h=800&q=75" alt="Пухено яке Urban" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i><i style="background:#4a5a6a"></i></div>
        <h3 class="card__name"><a href="#">Пухено яке Urban</a></h3>
        <p class="card__meta">Мъжко · Якета</p>
        <div class="card__row">
          <span class="price">159 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav36"><label for="fav36" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1552252059-9d77e4059ad1?auto=format&fit=crop&w=600&h=800&q=75" alt="Бяла риза и дънки" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Бяла риза и дънки</a></h3>
        <p class="card__meta">Мъжко · Дънки</p>
        <div class="card__row">
          <span class="price">89 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav37"><label for="fav37" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1537261131936-3cdff36a1ac9?auto=format&fit=crop&w=600&h=800&q=75" alt="Бяла поло тениска" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Бяла поло тениска</a></h3>
        <p class="card__meta">Мъжко · Тениски</p>
        <div class="card__row">
          <span class="price">45 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          <span class="badge">НОВО</span>
          <div class="fav"><input type="checkbox" id="fav38"><label for="fav38" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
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
          <span class="badge badge--sale">-20%</span>
          <div class="fav"><input type="checkbox" id="fav39"><label for="fav39" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1642886512785-b5fee9faad7f?auto=format&fit=crop&w=600&h=800&q=75" alt="Червен пуловер Merino" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#1b1a18"></i><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i></div>
        <h3 class="card__name"><a href="#">Червен пуловер Merino</a></h3>
        <p class="card__meta">Мъжко · Пуловери</p>
        <div class="card__row">
          <span class="price price--sale">89 €<s>109 €</s></span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      <article class="card">
        <div class="card__media">
          
          <div class="fav"><input type="checkbox" id="fav40"><label for="fav40" aria-label="Добави в любими"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.2-9C1.4 7.8 3.3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6l1 1.4 1-1.4c1-1.5 2.4-2.6 4.4-2.6 3.3 0 5.2 3.3 3.8 6.5C19 15.6 12 20 12 20z"/></svg></label></div>
          <a href="#"><img src="https://images.unsplash.com/photo-1604822106141-d9dccd171fad?auto=format&fit=crop&w=600&h=800&q=75" alt="Сив костюм Classic" loading="lazy"></a>
          <span class="quick">Бърз преглед</span>
        </div>
        <div class="swatches"><i style="background:#d9cbb6"></i><i style="background:#8a7b6a"></i><i style="background:#f2efe9"></i></div>
        <h3 class="card__name"><a href="#">Сив костюм Classic</a></h3>
        <p class="card__meta">Мъжко · Костюми</p>
        <div class="card__row">
          <span class="price">269 €</span>
          <button class="btn btn--sm">Добави в количката</button>
        </div>
      </article>
      </div>
      <nav class="pagination"><a href="#" class="active">1</a><a href="#">2</a><a href="#">3</a><a href="#">›</a></nav>
    </section>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
