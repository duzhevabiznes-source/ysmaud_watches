<?php
require_once __DIR__ . '/includes/functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$product = get_product_by_id($id);

if (!$product || !product_in_stock($product)) {
    set_message('error', 'Товар не найден или закончился.');
    redirect_to('catalog.php');
}

$user = current_user();
require_once __DIR__ . '/includes/header.php';
?>
<section class="product-page">
    <div class="product-page__photo-wrap">
        <?php render_photo_box('ФОТО ЧАСОВ', 'product-page__photo', get_product_image_file($product), $product['name']); ?>
    </div>
    <div class="product-page__content">
        <p class="product-page__category"><?= escape_html($product['category_name']) ?></p>
        <h1 class="product-page__title"><?= escape_html($product['name']) ?></h1>
        <p class="product-page__price"><?= number_format((float) $product['price'], 0, ',', ' ') ?> ₽</p>
        <p class="product-page__description"><?= escape_html($product['description']) ?></p>

        <dl class="product-page__list characteristic">
            <div class="characteristic__row"><dt class="characteristic__name">Время работы</dt><dd class="characteristic__value"><?= (int) $product['active_time'] ?> ч.</dd></div>
            <div class="characteristic__row"><dt class="characteristic__name">Материал корпуса</dt><dd class="characteristic__value"><?= escape_html($product['case_material']) ?></dd></div>
            <div class="characteristic__row"><dt class="characteristic__name">Материал ремешка</dt><dd class="characteristic__value"><?= escape_html($product['strap_material']) ?></dd></div>
            <div class="characteristic__row"><dt class="characteristic__name">Форм-фактор дисплея</dt><dd class="characteristic__value"><?= escape_html($product['display_shape']) ?></dd></div>
            <div class="characteristic__row"><dt class="characteristic__name">Модуль сотовой связи</dt><dd class="characteristic__value"><?= $product['has_cellular'] ? 'есть' : 'нет' ?></dd></div>
            <div class="characteristic__row"><dt class="characteristic__name">Поддержка SIM-карт</dt><dd class="characteristic__value"><?= $product['has_sim'] ? 'есть' : 'нет' ?></dd></div>
            <div class="characteristic__row"><dt class="characteristic__name">В наличии</dt><dd class="characteristic__value"><?= (int) $product['stock'] ?> шт.</dd></div>
        </dl>

        <?php if ($user && $user['role'] === 'client'): ?>
            <button class="button product-page__button js-add-cart" data-product="<?= (int) $product['id'] ?>" type="button">В корзину</button>
        <?php else: ?>
            <p class="product-page__hint">Кнопка «В корзину» появляется после входа клиента.</p>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
