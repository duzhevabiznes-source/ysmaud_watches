<?php
require_once __DIR__ . '/../includes/functions.php';

if (!is_admin()) {
    require_once __DIR__ . '/../includes/header.php';
    ?>
    <section class="admin-login">
        <h1 class="admin-login__title">Вход в админ-панель</h1>
        <p class="admin-login__text">Админ-панель доступна по адресу <b>/admin</b>. Для входа используйте данные администратора.</p>
        <form class="form admin-login__form" method="post" action="../login.php" novalidate>
            <label class="form__label">Логин
                <input class="form__field" type="text" name="login" required>
                <span class="form__error" data-error="login"></span>
            </label>
            <label class="form__label">Пароль
                <input class="form__field" type="password" name="password" required>
                <span class="form__error" data-error="password"></span>
            </label>
            <span class="form__error" data-error="common"></span>
            <button class="button form__button" type="submit">Войти</button>
        </form>
    </section>
    <?php
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$ordersCount = get_database()->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$productsCount = get_database()->query('SELECT COUNT(*) FROM products')->fetchColumn();
$categoriesCount = get_database()->query('SELECT COUNT(*) FROM categories')->fetchColumn();

require_once __DIR__ . '/../includes/header.php';
?>
<section class="admin">
    <h1 class="admin__title">Админ-панель osmad</h1>
    <div class="admin__grid">
        <article class="admin__card">
            <h2 class="admin__card-title">Товары</h2>
            <p class="admin__number"><?= (int) $productsCount ?></p>
            <a class="button" href="products.php">Управлять товарами</a>
        </article>
        <article class="admin__card">
            <h2 class="admin__card-title">Категории</h2>
            <p class="admin__number"><?= (int) $categoriesCount ?></p>
            <a class="button" href="categories.php">Управлять категориями</a>
        </article>
        <article class="admin__card">
            <h2 class="admin__card-title">Заказы</h2>
            <p class="admin__number"><?= (int) $ordersCount ?></p>
            <a class="button" href="orders.php">Просмотреть заказы</a>
        </article>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
