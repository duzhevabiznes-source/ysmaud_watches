<?php
require_once __DIR__ . '/../includes/functions.php';

if (!is_logged_in() || current_user()['role'] !== 'client') {
    send_json(['ok' => false, 'message' => 'Добавлять товары может только авторизованный клиент.']);
}

$action = $_POST['action'] ?? 'add';
$productId = (int) ($_POST['product_id'] ?? 0);
$product = get_product_by_id($productId);

if (!$product || !product_in_stock($product)) {
    send_json(['ok' => false, 'message' => 'Товар не найден или закончился.']);
}

$cart = get_cart();
$currentQuantity = (int) ($cart[$productId] ?? 0);
$stock = (int) $product['stock'];

if ($action === 'add' || $action === 'plus') {
    if ($currentQuantity + 1 > $stock) {
        send_json(['ok' => false, 'message' => 'Нельзя добавить больше, чем есть в наличии.']);
    }
    $cart[$productId] = $currentQuantity + 1;
    save_cart($cart);
    send_json(['ok' => true, 'message' => 'Товар добавлен в корзину.', 'count' => get_cart_count()]);
}

if ($action === 'minus') {
    if ($currentQuantity <= 1) {
        unset($cart[$productId]);
    } else {
        $cart[$productId] = $currentQuantity - 1;
    }
    save_cart($cart);
    send_json(['ok' => true, 'message' => 'Корзина обновлена.', 'count' => get_cart_count()]);
}

if ($action === 'remove') {
    unset($cart[$productId]);
    save_cart($cart);
    send_json(['ok' => true, 'message' => 'Товар удалён из корзины.', 'count' => get_cart_count()]);
}

send_json(['ok' => false, 'message' => 'Неизвестное действие.']);
