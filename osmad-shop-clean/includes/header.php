<?php
$user = current_user();
$message = get_message();
$currentPage = basename($_SERVER['SCRIPT_NAME']);
$cartCount = get_cart_count();
$basePath = get_base_path();
$logoFile = __DIR__ . '/../assets/images/logo.png';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape_html(SITE_NAME) ?></title>
    <link rel="stylesheet" href="<?= $basePath ?>assets/css/style.css">
</head>
<body>
<div class="container">
    <header class="header">
        <a class="site-logo" href="<?= get_base_path() ?>index.php">
    <?php
    $logoPath = __DIR__ . '/../assets/images/logo.png';
    $logoUrl = get_base_path() . 'assets/images/logo.png';
    ?>

    <?php if (file_exists($logoPath)): ?>
        <img class="site-logo__image" src="<?= escape_html($logoUrl) ?>" alt="osmad">
    <?php else: ?>
        <span class="site-logo__text">osmad</span>
    <?php endif; ?>
</a>
        <nav class="header__nav nav">
            <a class="nav__link <?= $currentPage === 'index.php' ? 'nav__link--active' : '' ?>" href="<?= $basePath ?>index.php">О нас</a>
            <a class="nav__link <?= $currentPage === 'catalog.php' ? 'nav__link--active' : '' ?>" href="<?= $basePath ?>catalog.php">Каталог</a>
            <a class="nav__link <?= $currentPage === 'contacts.php' ? 'nav__link--active' : '' ?>" href="<?= $basePath ?>contacts.php">Где нас найти?</a>
            <?php if ($user): ?>
                <a class="nav__link" href="<?= $basePath ?>cart.php">Корзина <?= (int) $cartCount ?></a>
                <a class="nav__link" href="<?= $basePath ?>my_orders.php">Мои заказы</a>
                <?php if ($user['role'] === 'admin'): ?>
                    <a class="nav__link" href="<?= $basePath ?>admin/index.php">Админ</a>
                <?php endif; ?>
                <a class="nav__link nav__link--exit" href="<?= $basePath ?>logout.php">Выход</a>
            <?php else: ?>
                <a class="nav__link nav__link--login" href="<?= $basePath ?>login.php">Вход</a>
                <a class="nav__link nav__link--button" href="<?= $basePath ?>register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </header>
    <?php if ($message): ?>
        <div class="message message--<?= escape_html($message['type']) ?>">
            <?= escape_html($message['text']) ?>
        </div>
    <?php endif; ?>
    <div class="message message--hidden" id="pageMessage"></div>
    <main class="main">
