<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $orderId = (int) ($_POST['order_id'] ?? 0);
    $database = get_database();
    $database->beginTransaction();

    try {
        $statement = $database->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ? AND status = "Новый" LIMIT 1');
        $statement->execute([$orderId, (int) $user['id']]);
        $order = $statement->fetch();

        if ($order) {
            $itemsStatement = $database->prepare('SELECT * FROM order_items WHERE order_id = ?');
            $itemsStatement->execute([$orderId]);
            $items = $itemsStatement->fetchAll();

            foreach ($items as $item) {
                $stockStatement = $database->prepare('UPDATE products SET stock = stock + ? WHERE id = ?');
                $stockStatement->execute([(int) $item['quantity'], (int) $item['product_id']]);
            }

            $database->prepare('DELETE FROM order_items WHERE order_id = ?')->execute([$orderId]);
            $database->prepare('DELETE FROM orders WHERE id = ?')->execute([$orderId]);
            set_message('success', 'Новый заказ удалён.');
        }

        $database->commit();
    } catch (Exception $exception) {
        $database->rollBack();
        set_message('error', 'Не получилось удалить заказ.');
    }

    redirect_to('my_orders.php');
}

$statement = get_database()->prepare(
    'SELECT orders.*, SUM(order_items.quantity) AS total_quantity
     FROM orders
     JOIN order_items ON order_items.order_id = orders.id
     WHERE orders.user_id = ?
     GROUP BY orders.id
     ORDER BY orders.created_at DESC'
);
$statement->execute([(int) $user['id']]);
$orders = $statement->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="orders">
    <h1 class="orders__title">Мои заказы</h1>
    <?php if (!$orders): ?>
        <p class="empty">Заказов пока нет.</p>
    <?php endif; ?>

    <?php foreach ($orders as $order): ?>
        <?php
        $itemsStatement = get_database()->prepare(
            'SELECT order_items.*, COALESCE(products.name, order_items.product_name) AS name
             FROM order_items
             LEFT JOIN products ON products.id = order_items.product_id
             WHERE order_items.order_id = ?'
        );
        $itemsStatement->execute([(int) $order['id']]);
        $items = $itemsStatement->fetchAll();
        ?>
        <article class="orders__card order-card">
            <div class="order-card__head">
                <h2 class="order-card__title">Заказ №<?= (int) $order['id'] ?></h2>
                <p class="order-card__status order-card__status--<?= escape_html($order['status']) ?>"><?= escape_html($order['status']) ?></p>
            </div>
            <p class="order-card__date">Дата: <?= escape_html($order['created_at']) ?></p>
            <ul class="order-card__list">
                <?php foreach ($items as $item): ?>
                    <li class="order-card__item"><?= escape_html($item['name']) ?> — <?= (int) $item['quantity'] ?> шт.</li>
                <?php endforeach; ?>
            </ul>
            <?php if ($order['status'] === 'Новый'): ?>
                <form class="order-card__form" method="post" action="my_orders.php">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                    <button class="button button--danger" type="submit">Удалить новый заказ</button>
                </form>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
