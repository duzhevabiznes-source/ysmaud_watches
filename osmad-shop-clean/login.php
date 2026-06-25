<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $errors = [];

    if ($login === '') {
        $errors['login'] = 'Введите логин.';
    }

    if ($password === '') {
        $errors['password'] = 'Введите пароль.';
    }

    if (!$errors) {
        $statement = get_database()->prepare('SELECT * FROM users WHERE login = ? LIMIT 1');
        $statement->execute([$login]);
        $user = $statement->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $errors['common'] = 'Неправильная пара логин/пароль.';
        } else {
            $_SESSION['user_id'] = (int) $user['id'];
            $redirect = $user['role'] === 'admin' ? 'admin/index.php' : 'index.php';

            if (is_ajax_request()) {
                send_json(['ok' => true, 'redirect' => $redirect, 'message' => 'Вход выполнен.']);
            }
            set_message('success', 'Вход выполнен.');
            redirect_to($redirect);
        }
    }

    if (is_ajax_request()) {
        send_json(['ok' => false, 'errors' => $errors, 'message' => $errors['common'] ?? 'Заполните форму.']);
    }
    set_message('error', $errors['common'] ?? 'Заполните форму.');
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-page">
    <div class="auth">
        <h1 class="auth__title">Вход</h1>
        <form class="form auth__form" method="post" action="login.php" id="loginForm" novalidate>
            <label class="form__label">Логин
                <input class="form__field" type="text" name="login" required>
                <span class="form__error" data-error="login"></span>
            </label>
            <label class="form__label">Пароль
                <input class="form__field" type="password" name="password" required>
                <span class="form__error" data-error="password"></span>
            </label>
            <span class="form__error" data-error="common"></span>
            <button class="button form__button" type="submit">Войти</button>
        </form>
        <a class="auth__link" href="register.php">Создать аккаунт</a>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
