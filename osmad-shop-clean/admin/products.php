<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$database = get_database();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = (int) ($_POST['product_id'] ?? 0);

    if ($action === 'delete') {
        $statement = $database->prepare('DELETE FROM products WHERE id = ?');
        $statement->execute([$productId]);
        set_message('success', 'Товар удалён.');
    }

    if ($action === 'publish') {
        $statement = $database->prepare('UPDATE products SET is_published = 1 - is_published WHERE id = ?');
        $statement->execute([$productId]);
        set_message('success', 'Публикация товара изменена.');
    }

    redirect_to('products.php');
}

$statement = $database->query(
    'SELECT products.*, categories.name AS category_name
     FROM products
     JOIN categories ON categories.id = products.category_id
     ORDER BY products.created_at DESC'
);
$products = $statement->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<section class="admin-list">
    <div class="admin-list__head">
        <h1 class="admin-list__title">Товары</h1>
        <a class="button" href="product_form.php">Добавить товар</a>
    </div>
    <div class="admin-table">
        <div class="admin-table__row admin-table__row--head">
            <p class="admin-table__cell">Название</p>
            <p class="admin-table__cell">Категория</p>
            <p class="admin-table__cell">Цена</p>
            <p class="admin-table__cell">Остаток</p>
            <p class="admin-table__cell">Статус</p>
            <p class="admin-table__cell">Действия</p>
        </div>
        <?php foreach ($products as $product): ?>
            <div class="admin-table__row">
                <p class="admin-table__cell"><?= escape_html($product['name']) ?></p>
                <p class="admin-table__cell"><?= escape_html($product['category_name']) ?></p>
                <p class="admin-table__cell"><?= number_format((float) $product['price'], 0, ',', ' ') ?> ₽</p>
                <p class="admin-table__cell"><?= (int) $product['stock'] ?></p>
                <p class="admin-table__cell"><?= $product['is_published'] ? 'Опубликован' : 'Скрыт' ?></p>
                <div class="admin-table__cell admin-table__actions">
                    <a class="button button--light" href="product_form.php?id=<?= (int) $product['id'] ?>">Редактировать</a>
                    <form class="small-form" method="post" action="products.php">
                        <input type="hidden" name="action" value="publish">
                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                        <button class="button button--light" type="submit">Публикация</button>
                    </form>
                    <form class="small-form" method="post" action="products.php">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                        <button class="button button--danger" type="submit">Удалить</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
