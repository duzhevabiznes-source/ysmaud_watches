<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/Database.php';

function get_database(): PDO
{
    static $database = null;

    if ($database === null) {
        $database = new Database();
    }

    return $database->getConnection();
}

function escape_html(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function get_base_path(): string
{
    return strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false ? '../' : '';
}

function redirect_to(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function is_ajax_request(): bool
{
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';
}

function send_json(array $data): void
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function set_message(string $type, string $text): void
{
    $_SESSION['message'] = [
        'type' => $type,
        'text' => $text,
    ];
}

function get_message(): ?array
{
    if (!empty($_SESSION['message'])) {
        $message = $_SESSION['message'];
        unset($_SESSION['message']);
        return $message;
    }

    return null;
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $statement = get_database()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $statement->execute([$_SESSION['user_id']]);
    $user = $statement->fetch();

    return $user ?: null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    $user = current_user();
    return $user !== null && $user['role'] === 'admin';
}

function require_login(): void
{
    if (!is_logged_in()) {
        set_message('error', 'Сначала войдите в аккаунт.');
        redirect_to('login.php');
    }
}

function require_admin(): void
{
    if (!is_admin()) {
        set_message('error', 'Админ-панель доступна только администратору.');
        redirect_to('../admin/index.php');
    }
}

function get_categories(): array
{
    $statement = get_database()->query('SELECT * FROM categories ORDER BY name ASC');
    return $statement->fetchAll();
}

function get_cart(): array
{
    if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    return $_SESSION['cart'];
}

function save_cart(array $cart): void
{
    $_SESSION['cart'] = $cart;
}

function get_cart_count(): int
{
    return array_sum(get_cart());
}

function get_product_by_id(int $id): ?array
{
    $statement = get_database()->prepare(
        'SELECT products.*, categories.name AS category_name
         FROM products
         JOIN categories ON categories.id = products.category_id
         WHERE products.id = ? LIMIT 1'
    );

    $statement->execute([$id]);
    $product = $statement->fetch();

    return $product ?: null;
}

function clean_image_path(?string $imagePath): string
{
    $imagePath = trim((string) $imagePath);
    $imagePath = str_replace('\\', '/', $imagePath);
    $imagePath = ltrim($imagePath, '/');

    if ($imagePath === '' || strpos($imagePath, '..') !== false) {
        return '';
    }

    return $imagePath;
}

function get_product_image_file($product): string
{
    if (is_array($product)) {
        $image = clean_image_path($product['image'] ?? '');

        if ($image !== '') {
            return $image;
        }

        if (!empty($product['id'])) {
            return 'watch-' . (int) $product['id'] . '.jpg';
        }

        return '';
    }

    return 'watch-' . (int) $product . '.jpg';
}

function save_product_image(?array $file, string $oldImage = ''): array
{
    $result = [
        'path' => clean_image_path($oldImage),
        'error' => '',
    ];

    if (!$file || empty($file['name']) || (int) $file['error'] === UPLOAD_ERR_NO_FILE) {
        return $result;
    }

    if ((int) $file['error'] !== UPLOAD_ERR_OK) {
        $result['error'] = 'Фото не загрузилось. Попробуйте выбрать другой файл.';
        return $result;
    }

    if ((int) $file['size'] > 5 * 1024 * 1024) {
        $result['error'] = 'Фото слишком большое. Максимальный размер — 5 МБ.';
        return $result;
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($fileInfo, $file['tmp_name']);
    finfo_close($fileInfo);

    if (!isset($allowedTypes[$mimeType])) {
        $result['error'] = 'Можно загружать только JPG, PNG или WEBP.';
        return $result;
    }

    $uploadDir = __DIR__ . '/../assets/uploads/products/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileName = 'product_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowedTypes[$mimeType];
    $serverPath = $uploadDir . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $serverPath)) {
        $result['error'] = 'Не удалось сохранить фото товара.';
        return $result;
    }

    $oldImage = clean_image_path($oldImage);

    if ($oldImage !== '' && strpos($oldImage, 'uploads/products/') === 0) {
        $oldPath = __DIR__ . '/../assets/' . $oldImage;

        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    $result['path'] = 'uploads/products/' . $fileName;

    return $result;
}

function render_photo_box(string $text, string $class = '', string $imageFile = '', string $alt = ''): void
{
    $fullClass = trim('photo-box ' . $class);
    $basePath = get_base_path();
    $safeText = escape_html($text);
    $imagePath = clean_image_path($imageFile);

    if ($imagePath !== '') {
        if (strpos($imagePath, 'uploads/') === 0) {
            $serverPath = __DIR__ . '/../assets/' . $imagePath;
            $parts = explode('/', $imagePath);
            $encodedPath = implode('/', array_map('rawurlencode', $parts));
            $browserPath = $basePath . 'assets/' . $encodedPath;
        } else {
            $serverPath = __DIR__ . '/../assets/images/' . basename($imagePath);
            $browserPath = $basePath . 'assets/images/' . rawurlencode(basename($imagePath));
        }

        if (file_exists($serverPath)) {
            echo '<div class="' . escape_html($fullClass) . '">';
            echo '<img class="photo-box__image" src="' . escape_html($browserPath) . '" alt="' . escape_html($alt ?: $text) . '">';
            echo '</div>';
            return;
        }
    }

    echo '<div class="' . escape_html($fullClass) . '"><p class="photo-box__text">' . $safeText . '</p></div>';
}

function product_in_stock(array $product): bool
{
    return (int) $product['stock'] > 0 && (int) $product['is_published'] === 1;
}