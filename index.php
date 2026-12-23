<?php
    require_once 'inc/header.php';
?>

<main>
    <section class="hero" aria-label="Главный экран">
        <div class="hero_container">
            <div class="hero_content">
                <span class="hero_eyebrow"> Комфорт &amp; быстрота · 9:00–23:00</span>
                <h1 class="hero_title">Прожарка имеет значение</h1>
                <p class="hero_subtitle">
                    Готовим к вашему приходу или отправке, сохраняя вкус и текстуру каждого блюда </p>
                <div class="hero_actions">
                    <a href="#menu" class="btn btn_hero">В меню</a>
                </div>
            </div>
        </div>
    </section>
    <section class="categories" id="menu">
        <nav class="categor_list" aria-label="Категории меню">
            <ul class="ul_cat">
                <li><button type="button" class="active" data-category="pizza">Пицца</button></li>
                <li><button type="button" data-category="burger">Бургеры</button></li>
                <li><button type="button" data-category="salad">Салаты</button></li>
                <li><button type="button" data-category="hot">Горячие блюда</button></li>
                <li><button type="button" data-category="snack">Закуски</button></li>
                <li><button type="button" data-category="dessert">Десерты</button></li>
                <li><button type="button" data-category="drink">Напитки</button></li>
            </ul>
        </nav>

        <div class="product">
            <!-- Пицца -->
            <article class="p_card" data-category="pizza">
                <div class=" p_card_media">
                    <img class="p_card_img" src="img/pizza/ch_p.webp" alt="Сырная пицца" />
                    <span class="p_card_badge">Пицца</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Сырная пицца</h3>
                    <p class="p_card_desc">Пицаа с большим количеством сыра</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">25 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>
            <article class="p_card" data-category="pizza">
                <div class=" p_card_media">
                    <img class="p_card_img" src="img/pizza/met_p.webp" alt="Мясная пицца" />
                    <span class="p_card_badge">Пицца</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Мясная пицца</h3>
                    <p class="p_card_desc">Пицаа с мясной начинкой</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">30 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>
            <article class="p_card" data-category="pizza">
                <div class=" p_card_media">
                    <img class="p_card_img" src="img/pizza/veg_p.webp" alt="Пицца с овощами" />
                    <span class="p_card_badge">Пицца</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Овощняя пицца</h3>
                    <p class="p_card_desc">Пицаа с добовлением овощей</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">20 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>

            <!-- бургеры -->
            <article class="p_card" data-category="burger">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/burger/b_becon.webp" alt="Бургер с беконом" />
                    <span class="p_card_badge">Бургер</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Бургер с беконом</h3>
                    <p class="p_card_desc">Сочный вкусный бургер</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">15 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>
            <article class="p_card" data-category="burger">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/burger/b_chi.webp" alt="Бургер с куриной котлеттой" />
                    <span class="p_card_badge">Бургер</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Бургер с куриной котлеттой</h3>
                    <p class="p_card_desc">Вкусный бурегр всегда под рукой</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">25 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>
            <article class="p_card" data-category="burger">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/burger/b_mash.webp" alt="Бургер с грибами" />
                    <span class="p_card_badge">Бургер</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Бургер с грибами</h3>
                    <p class="p_card_desc">Бургер с акциентом на грибы</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">28 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>

            <!-- Салаты -->
            <article class="p_card" data-category="salad">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/salad/fish_sal.webp" alt="Салат из криветок" />
                    <span class="p_card_badge">Салат</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Салат из криветок</h3>
                    <p class="p_card_desc">Неповторимый вкус креветок, запомниться на долго</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">50 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>
            <article class="p_card" data-category="salad">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/salad/sezar.webp" alt="Салат Цезарь" />
                    <span class="p_card_badge">Салат</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Салат Цезарь</h3>
                    <p class="p_card_desc">Неповторимый вкус</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">48 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>
            <article class="p_card" data-category="salad">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/salad/veg_sal.webp" alt="Овощной салат" />
                    <span class="p_card_badge">Салат</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Овощной салат</h3>
                    <p class="p_card_desc">Сделано из свежайщих ингредиентов</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">50 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>

            <!-- Горячие блюда -->
            <article class="p_card" data-category="hot">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/dishes/fish.webp" alt="Горячее блюдо их рыбы" />
                    <span class="p_card_badge">Горячее блюдо</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Свеже приготловленная рыба</h3>
                    <p class="p_card_desc">Неповторимый вкус запомниться на долго</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">78 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>
            <article class="p_card" data-category="hot">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/dishes/mashrum.webp" alt="Макароны с грибами" />
                    <span class="p_card_badge">Горячее блюдо</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Макароны с грибами</h3>
                    <p class="p_card_desc">Неповторимый вкус с нотками грибов</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">55 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>
            <article class="p_card" data-category="hot">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/dishes/steyk.webp" alt="Стейк с овощами" />
                    <span class="p_card_badge">Горячее блюдо</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Стейк с овощами</h3>
                    <p class="p_card_desc">Говяжий стейк с овощами необычный вкус</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">90 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>

            <!-- Закуски -->
            <article class="p_card" data-category="snack">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/appetizers/cheez_snek.webp"
                        alt="Сырные палочки и луковые кольца" />
                    <span class="p_card_badge">Закуски
                    </span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Сырные палочки и луковые кольца</h3>
                    <p class="p_card_desc">Хорошо обжаренные палочки и кольца</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">15 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>
            <article class="p_card" data-category="snack">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/appetizers/hot_chiken.webp" alt="Жаренные крылишки и ножки" />
                    <span class="p_card_badge">Закуски</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Жаренные крылышки и ножки</h3>
                    <p class="p_card_desc">Отлично пожаренные ножки и крылишки</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">35 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>
            <article class="p_card" data-category="snack">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/appetizers/italic.webp" alt="Нарезки багета с вкусной начинкой" />
                    <span class="p_card_badge">Закуски</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Багет с добавками</h3>
                    <p class="p_card_desc">Неповторимый вкус багета с добавками</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">15 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>

            <!-- Десерты -->
            <article class="p_card" data-category="dessert">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/dessert/fruit_p.webp" alt="Фруктовый десерт" />
                    <span class="p_card_badge">Десерты</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Фруктовый десерт</h3>
                    <p class="p_card_desc">Запомнится на долго</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">40 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>
            <article class="p_card" data-category="dessert">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/dessert/shoco_des.webp" alt="Шоколадный десерт" />
                    <span class="p_card_badge">Десерты</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Шоколадный десерт</h3>
                    <p class="p_card_desc">Шоколад с вкусной добавкой</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">43 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>
            <article class="p_card" data-category="dessert">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/dessert/tiram.webp" alt="Тирамису" />
                    <span class="p_card_badge">Десерты</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Тирамису</h3>
                    <p class="p_card_desc">Нежный и неповторимый вкус тирамису</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">25 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>

            <!--  Напитки-->
            <article class="p_card" data-category="drink">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/drinks/limon.webp" alt="Нектар со вкусмо апельсина" />
                    <span class="p_card_badge">Напитки</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Нектар апельсина</h3>
                    <p class="p_card_desc">Нежный и неповторимый вкус</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">25 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>
            <article class="p_card" data-category="drink">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/drinks/lim.webp" alt="Напитки со вкусом лайма" />
                    <span class="p_card_badge">Напитки</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Ароматный лайм</h3>
                    <p class="p_card_desc">Нежный и приятный аромат лайма даст бодрости</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">25 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>
            <article class="p_card" data-category="drink">
                <div class="p_card_media">
                    <img class="p_card_img" src="img/drinks/ananas.webp"
                        alt="Напитки со вкусом ананаса и дольками апельсина" />
                    <span class="p_card_badge">Напитки</span>
                </div>
                <div class="p_card_body">
                    <h3 class="p_card_title">Ананас с апельсином</h3>
                    <p class="p_card_desc">Свежий вкус ананаса и апельсина</p>
                    <div class="p_card_footer">
                        <span class="p_card_count">13 сом</span>
                        <a class="p_card_btn" href="#">Заказать</a>
                    </div>
                </div>
            </article>

        </div>
    </section>
</main>
<?php require_once 'inc/footer.php'
?>
