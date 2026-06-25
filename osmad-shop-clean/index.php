<?php
require_once __DIR__ . '/includes/functions.php';

$statement = get_database()->query(
    'SELECT products.*, categories.name AS category_name
     FROM products
     JOIN categories ON categories.id = products.category_id
     WHERE products.is_published = 1 AND products.stock > 0
     ORDER BY products.created_at DESC
     LIMIT 5'
);
$newProducts = $statement->fetchAll();

$popularStatement = get_database()->query(
    'SELECT products.*, categories.name AS category_name
     FROM products
     JOIN categories ON categories.id = products.category_id
     WHERE products.is_published = 1 AND products.stock > 0
     ORDER BY products.price ASC
     LIMIT 4'
);
$popularProducts = $popularStatement->fetchAll();
$categories = get_categories();

require_once __DIR__ . '/includes/header.php';
?>
<section class="home-hero">
    <div class="home-hero__text">
        <p class="home-hero__eyebrow">Интернет-магазин смарт-часов</p>
        <h1 class="home-hero__title">Часы, которые выглядят спокойно и работают точно.</h1>
        <p class="home-hero__slogan">Лучшие часы для вашего лучшего времени.</p>
        <p class="home-hero__description">osmad подбирает смарт-часы, спортивные модели и фитнес-браслеты для ежедневного использования, тренировок и аккуратного современного образа.</p>
        <div class="home-hero__actions">
            <a class="button home-hero__button" href="catalog.php">Перейти в каталог</a>
            <a class="button button--light" href="contacts.php">Где нас найти?</a>
        </div>
    </div>
    <div class="home-hero__visual">
    <?php render_photo_box('ФОТО ГЛАВНОЙ СТРАНИЦЫ', 'home-hero__photo', 'main-bg.jpg', 'Фото часов на главной странице'); ?>
</div>
</section>

<section class="intro">
    <div class="intro__logo">
        <?php render_photo_box('ФОТО ЧАСОВ', 'intro__logo-photo', 'about-watch.jpg', 'Фото часов osmad'); ?>
    </div>

    <div class="intro__content">
        <p class="intro__caption">О компании</p>
        <h2 class="intro__title">osmad подбирает качественные смарт-часы для детей и взрослых.</h2>

        <p class="intro__text">
            Для вас мы стараемся подбирать только качественную продукцию. Товары, представленные на нашем сайте,
            будут интересны и полезны для всех членов вашей семьи.
        </p>

        <p class="intro__text">
            В современном мире каждый день создаются новые и интересные гаджеты. Мы — коллектив единомышленников,
            работающих над тем, чтобы предложить вам полезные и современные устройства.
        </p>

        <p class="intro__text">
            На рынке смарт-часов мы работаем с 2019 года. За счёт профильного направления стремимся предоставлять
            хороший сервис и выбор смарт-часов для детей и взрослых.
        </p>

        <p class="intro__text">
            Приобретая смарт-часы в osmad, вы можете быть уверены, что получите новый оригинальный продукт,
            на который распространяется гарантия и постобслуживание.
        </p>
    </div>
</section>
<section class="advantages">
    <div class="section-head">
        <p class="section-head__caption">Преимущества</p>
        <h2 class="section-head__title">Почему выбирают osmad</h2>
    </div>

    <div class="advantages__grid">
        <article class="advantages__item">
            <img class="advantages__icon" src="assets/images/advantage-slider1.svg" alt="Оригинальные товары">
            <h3 class="advantages__title">Оригинальные товары</h3>
            <p class="advantages__text">
                Подтвердим качество сертификатами производителей и декларацией о соответствии ЕАЭС.
            </p>
        </article>

        <article class="advantages__item">
            <img class="advantages__icon" src="assets/images/advantage-slider2.svg" alt="Техподдержка">
            <h3 class="advantages__title">Техподдержка 7 дней в неделю</h3>
            <p class="advantages__text">
                Всегда поможем с настройкой и ответим на вопросы по использованию часов.
            </p>
        </article>

        <article class="advantages__item">
            <img class="advantages__icon" src="assets/images/advantage-slider3.svg" alt="Гарантия">
            <h3 class="advantages__title">Гарантия 1 год</h3>
            <p class="advantages__text">
                На все товары распространяется гарантия официальных производителей.
            </p>
        </article>

        <article class="advantages__item">
            <img class="advantages__icon" src="assets/images/advantage-slider4.svg" alt="Возврат">
            <h3 class="advantages__title">Возврат в течение 14 дней</h3>
            <p class="advantages__text">
                Если товар не подошёл, его можно вернуть без объяснения причин.
            </p>
        </article>

        <article class="advantages__item">
            <img class="advantages__icon" src="assets/images/advantage-slider5.svg" alt="Сервисное обслуживание">
            <h3 class="advantages__title">Сервисное обслуживание</h3>
            <p class="advantages__text">
                Поможем с настройкой, консультацией и техническими вопросами после покупки.
            </p>
        </article>

        <article class="advantages__item">
            <img class="advantages__icon" src="assets/images/advantage-slider6.svg" alt="Оплата после проверки">
            <h3 class="advantages__title">Оплата после проверки</h3>
            <p class="advantages__text">
                Вы можете оплатить товар после получения и осмотра.
            </p>
        </article>
    </div>
</section>
<section class="popular">
    <div class="section-head">
        <h2 class="section-head__title">Подборка для быстрого выбора</h2>
        <a class="section-head__link" href="catalog.php">Смотреть все товары</a>
    </div>
    <div class="popular__grid">
        <?php foreach ($popularProducts as $product): ?>
            <article class="popular-card">
                <a class="popular-card__link" href="product.php?id=<?= (int) $product['id'] ?>">
                    <?php render_photo_box('ФОТО ЧАСОВ', 'popular-card__photo', get_product_image_file($product), $product['name']); ?>
                    <p class="popular-card__category"><?= escape_html($product['category_name']) ?></p>
                    <h3 class="popular-card__name"><?= escape_html($product['name']) ?></h3>
                    <p class="popular-card__price"><?= number_format((float) $product['price'], 0, ',', ' ') ?> ₽</p>
                </a>
            </article>
        <?php endforeach; ?>
        <?php if (!$popularProducts): ?>
            <p class="empty">Популярные модели появятся после добавления товаров.</p>
        <?php endif; ?>
    </div>
</section>

<section class="category-showcase">
    <div class="section-head">
        <p class="section-head__caption">Категории</p>
        <h2 class="section-head__title">Выберите формат часов</h2>
    </div>
    <div class="category-showcase__grid">
        <?php foreach ($categories as $category): ?>
            <a class="category-tile" href="catalog.php?category=<?= (int) $category['id'] ?>">
                <span class="category-tile__name"><?= escape_html($category['name']) ?></span>
                <span class="category-tile__text">Перейти к товарам</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>




<section class="slider">
    <div class="slider__head">
        <div>
            <p class="section-head__caption">Новинки компании</p>
            <h2 class="slider__title">Последние поступления</h2>
        </div>
    </div>

    <div class="slider__window">
        <div class="slider__track">
            <?php foreach ($newProducts as $product): ?>
                <article class="slider__item">
                    <?php render_photo_box('ФОТО ЧАСОВ', 'slider__photo', get_product_image_file($product), $product['name']); ?>
                    <h3 class="slider__name"><?= escape_html($product['name']) ?></h3>
                </article>
            <?php endforeach; ?>

            <?php if (!$newProducts): ?>
                <article class="slider__item">
                    <?php render_photo_box('ФОТО ЧАСОВ', 'slider__photo'); ?>
                    <h3 class="slider__name">Товар будет добавлен позже</h3>
                </article>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
