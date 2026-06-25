<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$database = get_database();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        if ($name !== '') {
            $statement = $database->prepare('INSERT INTO categories (name) VALUES (?)');
            $statement->execute([$name]);
            set_message('success', 'Категория добавлена.');
        }
    }

    if ($action === 'delete') {
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $statement = $database->prepare('DELETE FROM categories WHERE id = ?');
        $statement->execute([$categoryId]);
        set_message('success', 'Категория удалена вместе с товарами этой категории.');
    }

    redirect_to('categories.php');
}

$categories = get_categories();
require_once __DIR__ . '/../includes/header.php';
?>
<section class="admin-list">
    <h1 class="admin-list__title">Категории</h1>
    <form class="form admin-list__form" method="post" action="categories.php">
        <input type="hidden" name="action" value="add">
        <label class="form__label"> 
            <input class="form__field" type="text" name="name" required>
        </label>
        <button class="button form__button" type="submit">Добавить категорию</button>
    </form>
    <div class="category-list">
        <?php foreach ($categories as $category): ?>
            <article class="category-list__item">
                <p class="category-list__name"><?= escape_html($category['name']) ?></p>
                <form class="small-form" method="post" action="categories.php">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="category_id" value="<?= (int) $category['id'] ?>">
                    <button class="button button--danger" type="submit">Удалить</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
