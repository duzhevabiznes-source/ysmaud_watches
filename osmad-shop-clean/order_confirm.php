<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$user = current_user();
$cart = get_cart();

if (!$cart && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_message('error', 'Корзина пустая.');
    redirect_to('cart.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $freshUser = current_user();

    if (!$freshUser || !password_verify($password, $freshUser['password'])) {
        send_json(['ok' => false, 'errors' => ['password' => 'Пароль введён неверно.'], 'message' => 'Пароль введён неверно.']);
    }

    $cart = get_cart();
    if (!$cart) {
        send_json(['ok' => false, 'message' => 'Корзина пустая.']);
    }

    $database = get_database();
    $database->beginTransaction();

    try {
        foreach ($cart as $productId => $quantity) {
            $product = get_product_by_id((int) $productId);
            if (!$product || (int) $product['stock'] < (int) $quantity) {
                throw new Exception('Недостаточно товара в наличии.');
            }
        }

        $statement = $database->prepare('INSERT INTO orders (user_id, status, created_at) VALUES (?, "Новый", NOW())');
        $statement->execute([(int) $freshUser['id']]);
        $orderId = (int) $database->lastInsertId();

        foreach ($cart as $productId => $quantity) {
            $product = get_product_by_id((int) $productId);
            $itemStatement = $database->prepare(
                'INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $itemStatement->execute([$orderId, (int) $productId, $product['name'], (int) $quantity, (float) $product['price']]);

            $stockStatement = $database->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
            $stockStatement->execute([(int) $quantity, (int) $productId]);
        }

        $database->commit();
        save_cart([]);
        send_json(['ok' => true, 'redirect' => 'my_orders.php', 'message' => 'Заказ сформирован.']);
    } catch (Exception $exception) {
        $database->rollBack();
        send_json(['ok' => false, 'message' => $exception->getMessage()]);
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-page">
    <div class="auth auth--confirm">
        <h1 class="auth__title">Подтверждение заказа</h1>

        <form class="form auth__form" method="post" action="order_confirm.php" id="orderForm" novalidate>
            <label class="form__label">
                Пароль
                <input class="form__field" type="password" name="password" required>
                <span class="form__error" data-error="password"></span>
            </label>

            <button class="button form__button" type="submit">Сформировать заказ</button>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
