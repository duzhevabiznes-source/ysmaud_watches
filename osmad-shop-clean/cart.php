<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$cart = get_cart();
$products = [];
$total = 0;

if ($cart) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $statement = get_database()->prepare('SELECT * FROM products WHERE id IN (' . $placeholders . ')');
    $statement->execute($ids);
    $products = $statement->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="cart">
    <h1 class="cart__title">Корзина</h1>
    <?php if (!$products): ?>
        <p class="empty">Корзина пока пустая.</p>
    <?php else: ?>
        <div class="cart__list">
            <?php foreach ($products as $product): ?>
                <?php
                $quantity = (int) ($cart[$product['id']] ?? 0);
                $sum = $quantity * (float) $product['price'];
                $total += $sum;
                ?>
                <article class="cart__item" data-cart-row="<?= (int) $product['id'] ?>">
                    <?php render_photo_box('ФОТО ЧАСОВ', 'cart__photo', get_product_image_file($product), $product['name']); ?>
                    <div class="cart__info">
                        <h2 class="cart__name"><?= escape_html($product['name']) ?></h2>
                        <p class="cart__price"><?= number_format((float) $product['price'], 0, ',', ' ') ?> ₽</p>
                        <p class="cart__stock">В наличии: <?= (int) $product['stock'] ?> шт.</p>
                    </div>
                    <div class="cart__controls">
                        <button class="button button--light js-cart-action" data-action="minus" data-product="<?= (int) $product['id'] ?>" type="button">−</button>
                        <span class="cart__quantity"><?= $quantity ?></span>
                        <button class="button button--light js-cart-action" data-action="plus" data-product="<?= (int) $product['id'] ?>" type="button">+</button>
                        <button class="button button--danger js-cart-action" data-action="remove" data-product="<?= (int) $product['id'] ?>" type="button">Удалить</button>
                    </div>
                    <p class="cart__sum"><?= number_format($sum, 0, ',', ' ') ?> ₽</p>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="cart__bottom">
            <p class="cart__total">Итого: <?= number_format($total, 0, ',', ' ') ?> ₽</p>
            <a class="button cart__order" href="order_confirm.php">Оформить заказ</a>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
