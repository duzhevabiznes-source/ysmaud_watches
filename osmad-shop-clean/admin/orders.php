<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$database = get_database();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int) ($_POST['order_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'confirm') {
        $statement = $database->prepare('UPDATE orders SET status = "Подтверждён", status_comment = NULL WHERE id = ?');
        $statement->execute([$orderId]);
        set_message('success', 'Заказ подтверждён.');
    }

    if ($action === 'cancel') {
        $reason = trim($_POST['reason'] ?? 'Причина не указана');
        $statement = $database->prepare('UPDATE orders SET status = "Отменён", status_comment = ? WHERE id = ?');
        $statement->execute([$reason, $orderId]);
        set_message('success', 'Заказ отменён.');
    }

    redirect_to('orders.php');
}

$status = $_GET['status'] ?? '';
$params = [];
$sql = 'SELECT orders.*, users.name, users.surname, users.patronymic, SUM(order_items.quantity) AS total_quantity
        FROM orders
        JOIN users ON users.id = orders.user_id
        JOIN order_items ON order_items.order_id = orders.id';

if ($status !== '') {
    $sql .= ' WHERE orders.status = ?';
    $params[] = $status;
}

$sql .= ' GROUP BY orders.id ORDER BY orders.created_at DESC';
$statement = $database->prepare($sql);
$statement->execute($params);
$orders = $statement->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<section class="admin-list">
    <div class="admin-list__head">
        <h1 class="admin-list__title">Все заказы</h1>
        <form class="filter" method="get" action="orders.php">
            <label class="filter__label">Статус
                <select class="filter__select" name="status">
                    <option value="" <?= $status === '' ? 'selected' : '' ?>>Все</option>
                    <option value="Новый" <?= $status === 'Новый' ? 'selected' : '' ?>>Новые</option>
                    <option value="Подтверждён" <?= $status === 'Подтверждён' ? 'selected' : '' ?>>Подтверждённые</option>
                    <option value="Отменён" <?= $status === 'Отменён' ? 'selected' : '' ?>>Отменённые</option>
                </select>
            </label>
            <button class="button filter__button" type="submit">Фильтровать</button>
        </form>
    </div>

    <div class="admin-table">
        <div class="admin-table__row admin-table__row--head">
            <p class="admin-table__cell">Дата</p>
            <p class="admin-table__cell">ФИО заказчика</p>
            <p class="admin-table__cell">Количество</p>
            <p class="admin-table__cell">Статус</p>
            <p class="admin-table__cell">Управление</p>
        </div>
        <?php foreach ($orders as $order): ?>
            <div class="admin-table__row">
                <p class="admin-table__cell"><?= escape_html($order['created_at']) ?></p>
                <p class="admin-table__cell"><?= escape_html($order['surname'] . ' ' . $order['name'] . ' ' . $order['patronymic']) ?></p>
                <p class="admin-table__cell"><?= (int) $order['total_quantity'] ?></p>
                <p class="admin-table__cell"><?= escape_html($order['status']) ?></p>
                <div class="admin-table__cell admin-table__actions">
                    <?php if ($order['status'] === 'Новый'): ?>
                        <form class="small-form" method="post" action="orders.php">
                            <input type="hidden" name="action" value="confirm">
                            <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                            <button class="button button--light" type="submit">Подтвердить</button>
                        </form>
                        <form class="small-form small-form--wide" method="post" action="orders.php">
                            <input type="hidden" name="action" value="cancel">
                            <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                            <input class="small-form__field" type="text" name="reason" placeholder="Причина отказа" required>
                            <button class="button button--danger" type="submit">Отменить</button>
                        </form>
                    <?php else: ?>
                        <p class="admin-table__note"><?= escape_html($order['status_comment'] ?? 'Статус уже изменён') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
