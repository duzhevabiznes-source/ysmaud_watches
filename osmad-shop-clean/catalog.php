<?php
require_once __DIR__ . '/includes/functions.php';

$categoryId = isset($_GET['category']) ? (int) $_GET['category'] : 0;
$sort = $_GET['sort'] ?? 'new';
$allowedSorts = [
    'new' => 'products.created_at DESC',
    'display' => 'products.display_shape ASC',
    'active_time' => 'products.active_time DESC',
    'price' => 'products.price ASC',
];
$orderSql = $allowedSorts[$sort] ?? $allowedSorts['new'];

$sql = 'SELECT products.*, categories.name AS category_name
        FROM products
        JOIN categories ON categories.id = products.category_id
        WHERE products.is_published = 1 AND products.stock > 0';
$params = [];

if ($categoryId > 0) {
    $sql .= ' AND products.category_id = ?';
    $params[] = $categoryId;
}

$sql .= ' ORDER BY ' . $orderSql;
$statement = get_database()->prepare($sql);
$statement->execute($params);
$products = $statement->fetchAll();
$categories = get_categories();
$user = current_user();

require_once __DIR__ . '/includes/header.php';
?>
<section class="catalog">
    <div class="catalog__head">
        <div class="catalog__title-wrap">
            <h1 class="catalog__title">Каталог</h1>
        </div>
        <form class="catalog__filters filter" method="get" action="catalog.php">
            <label class="filter__label">
                Категория
                <select class="filter__select" name="category">
                    <option value="0">Все категории</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>>
                            <?= escape_html($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="filter__label">
                Упорядочить
                <select class="filter__select" name="sort" id="catalogSort">
                    <option value="new" <?= $sort === 'new' ? 'selected' : '' ?>>по новизне</option>
                    <option value="display" <?= $sort === 'display' ? 'selected' : '' ?>>по форм-фактору</option>
                    <option value="active_time" <?= $sort === 'active_time' ? 'selected' : '' ?>>по времени работы</option>
                    <option value="price" <?= $sort === 'price' ? 'selected' : '' ?>>по цене</option>
                </select>
            </label>
            <button class="button filter__button" type="submit">Показать</button>
        </form>
    </div>

    <div class="catalog__grid" id="catalogGrid">
        <?php foreach ($products as $product): ?>
            <article class="product-card" data-price="<?= (float) $product['price'] ?>" data-active="<?= (int) $product['active_time'] ?>" data-display="<?= escape_html($product['display_shape']) ?>" data-new="<?= strtotime($product['created_at']) ?>">
                <a class="product-card__link" href="product.php?id=<?= (int) $product['id'] ?>">
                    <?php render_photo_box('ФОТО ЧАСОВ', 'product-card__photo', get_product_image_file($product), $product['name']); ?>
                    <h2 class="product-card__name"><?= escape_html($product['name']) ?></h2>
                    <p class="product-card__category"><?= escape_html($product['category_name']) ?></p>
                    <p class="product-card__price"><?= number_format((float) $product['price'], 0, ',', ' ') ?> ₽</p>
                </a>
                <?php if ($user && $user['role'] === 'client'): ?>
                    <button class="button product-card__button js-add-cart" data-product="<?= (int) $product['id'] ?>" type="button">В корзину</button>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if (count($products) === 0): ?>
        <p class="empty">Товаров по выбранным параметрам пока нет.</p>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
