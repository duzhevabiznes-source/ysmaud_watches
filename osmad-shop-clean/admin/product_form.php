<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$database = get_database();
$categories = get_categories();
$productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$product = $productId ? get_product_by_id($productId) : null;

if ($productId && !$product) {
    set_message('error', 'Товар не найден.');
    redirect_to('products.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imageResult = save_product_image($_FILES['image'] ?? null, (string) ($product['image'] ?? ''));

    if ($imageResult['error'] !== '') {
        set_message('error', $imageResult['error']);
        redirect_to('product_form.php' . ($productId ? '?id=' . $productId : ''));
    }

    $data = [
        'category_id' => (int) ($_POST['category_id'] ?? 0),
        'name' => trim($_POST['name'] ?? ''),
        'price' => (float) ($_POST['price'] ?? 0),
        'description' => trim($_POST['description'] ?? ''),
        'image' => $imageResult['path'],
        'active_time' => (int) ($_POST['active_time'] ?? 0),
        'case_material' => trim($_POST['case_material'] ?? ''),
        'strap_material' => trim($_POST['strap_material'] ?? ''),
        'display_shape' => trim($_POST['display_shape'] ?? ''),
        'has_cellular' => isset($_POST['has_cellular']) ? 1 : 0,
        'has_sim' => isset($_POST['has_sim']) ? 1 : 0,
        'stock' => (int) ($_POST['stock'] ?? 0),
        'is_published' => isset($_POST['is_published']) ? 1 : 0,
    ];

    if ($productId) {
        $statement = $database->prepare(
            'UPDATE products SET category_id = ?, name = ?, price = ?, description = ?, image = ?, active_time = ?,
             case_material = ?, strap_material = ?, display_shape = ?, has_cellular = ?, has_sim = ?, stock = ?, is_published = ?
             WHERE id = ?'
        );

        $statement->execute([
            $data['category_id'],
            $data['name'],
            $data['price'],
            $data['description'],
            $data['image'],
            $data['active_time'],
            $data['case_material'],
            $data['strap_material'],
            $data['display_shape'],
            $data['has_cellular'],
            $data['has_sim'],
            $data['stock'],
            $data['is_published'],
            $productId,
        ]);

        set_message('success', 'Товар обновлён.');
    } else {
        $statement = $database->prepare(
            'INSERT INTO products (category_id, name, price, description, image, active_time, case_material, strap_material, display_shape, has_cellular, has_sim, stock, is_published, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())'
        );

        $statement->execute([
            $data['category_id'],
            $data['name'],
            $data['price'],
            $data['description'],
            $data['image'],
            $data['active_time'],
            $data['case_material'],
            $data['strap_material'],
            $data['display_shape'],
            $data['has_cellular'],
            $data['has_sim'],
            $data['stock'],
            $data['is_published'],
        ]);

        set_message('success', 'Товар добавлен.');
    }

    redirect_to('products.php');
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-form">
    <h1 class="admin-form__title"><?= $product ? 'Редактировать товар' : 'Добавить товар' ?></h1>

    <form class="form admin-form__form" method="post" action="product_form.php<?= $product ? '?id=' . (int) $product['id'] : '' ?>" enctype="multipart/form-data">
        <label class="form__label">
            Категория
            <select class="form__field" name="category_id" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= $product && (int) $product['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
                        <?= escape_html($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label class="form__label">
            Название
            <input class="form__field" type="text" name="name" value="<?= escape_html($product['name'] ?? '') ?>" required>
        </label>

        <label class="form__label">
            Цена
            <input class="form__field" type="number" name="price" value="<?= escape_html($product['price'] ?? '') ?>" min="0" required>
        </label>

        <label class="form__label">
            Описание
            <textarea class="form__field form__field--area" name="description" required><?= escape_html($product['description'] ?? '') ?></textarea>
        </label>

        <label class="form__label">
            Фото товара
            <input class="form__field" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            <span class="form__hint">Можно выбрать фото с компьютера. Подходят JPG, PNG и WEBP до 5 МБ.</span>
        </label>

        <?php if ($product): ?>
            <div class="form__preview">
                <?php render_photo_box('ФОТО ЧАСОВ', 'form__preview-photo', get_product_image_file($product), $product['name']); ?>
            </div>
        <?php endif; ?>

        <label class="form__label">
            Время работы в активном режиме
            <input class="form__field" type="number" name="active_time" value="<?= escape_html($product['active_time'] ?? '') ?>" min="0" required>
        </label>

        <label class="form__label">
            Материал корпуса
            <input class="form__field" type="text" name="case_material" value="<?= escape_html($product['case_material'] ?? '') ?>" required>
        </label>

        <label class="form__label">
            Материал ремешка
            <input class="form__field" type="text" name="strap_material" value="<?= escape_html($product['strap_material'] ?? '') ?>" required>
        </label>

        <label class="form__label">
            Форм-фактор дисплея
            <input class="form__field" type="text" name="display_shape" value="<?= escape_html($product['display_shape'] ?? '') ?>" required>
        </label>

        <label class="form__label">
            Количество в наличии
            <input class="form__field" type="number" name="stock" value="<?= escape_html($product['stock'] ?? '') ?>" min="0" required>
        </label>

        <label class="form__check">
            <input class="form__checkbox" type="checkbox" name="has_cellular" value="1" <?= !empty($product['has_cellular']) ? 'checked' : '' ?>>
            <span class="form__check-text">Есть модуль сотовой связи</span>
        </label>

        <label class="form__check">
            <input class="form__checkbox" type="checkbox" name="has_sim" value="1" <?= !empty($product['has_sim']) ? 'checked' : '' ?>>
            <span class="form__check-text">Есть поддержка SIM-карт</span>
        </label>

        <label class="form__check">
            <input class="form__checkbox" type="checkbox" name="is_published" value="1" <?= !$product || !empty($product['is_published']) ? 'checked' : '' ?>>
            <span class="form__check-text">Опубликован</span>
        </label>

        <button class="button form__button" type="submit">Сохранить</button>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>