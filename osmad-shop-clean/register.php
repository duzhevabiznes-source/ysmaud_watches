<?php
require_once __DIR__ . '/includes/functions.php';

function validate_register(array $data): array
{
    $errors = [];
    $namePattern = '/^[А-Яа-яЁё\s-]+$/u';
    $loginPattern = '/^[A-Za-z0-9?%]+$/';

    if (empty($data['name']) || !preg_match($namePattern, $data['name'])) {
        $errors['name'] = 'Имя: только кириллица, пробел и тире.';
    }

    if (empty($data['surname']) || !preg_match($namePattern, $data['surname'])) {
        $errors['surname'] = 'Фамилия: только кириллица, пробел и тире.';
    }

    if (!empty($data['patronymic']) && !preg_match($namePattern, $data['patronymic'])) {
        $errors['patronymic'] = 'Отчество: только кириллица, пробел и тире.';
    }

    if (empty($data['login']) || !preg_match($loginPattern, $data['login'])) {
        $errors['login'] = 'Логин: латиница, цифры, ? и %.';
    }

    if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный email.';
    }

    if (empty($data['password']) || mb_strlen($data['password']) < 6) {
        $errors['password'] = 'Пароль должен быть не меньше 6 символов.';
    }

    if (($data['password'] ?? '') !== ($data['password_repeat'] ?? '')) {
        $errors['password_repeat'] = 'Пароли должны совпадать.';
    }

    if (empty($data['rules'])) {
        $errors['rules'] = 'Нужно согласиться с правилами регистрации.';
    }

    $database = get_database();

    if (!empty($data['login'])) {
        $statement = $database->prepare('SELECT id FROM users WHERE login = ? LIMIT 1');
        $statement->execute([$data['login']]);

        if ($statement->fetch()) {
            $errors['login'] = 'Такой логин уже занят.';
        }
    }

    if (!empty($data['email'])) {
        $statement = $database->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $statement->execute([$data['email']]);

        if ($statement->fetch()) {
            $errors['email'] = 'Такой email уже используется.';
        }
    }

    return $errors;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'surname' => trim($_POST['surname'] ?? ''),
        'patronymic' => trim($_POST['patronymic'] ?? ''),
        'login' => trim($_POST['login'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'password_repeat' => $_POST['password_repeat'] ?? '',
        'rules' => $_POST['rules'] ?? '',
    ];

    $errors = validate_register($data);

    if ($errors) {
        if (is_ajax_request()) {
            send_json([
                'ok' => false,
                'errors' => $errors,
                'message' => 'Исправьте ошибки в форме.'
            ]);
        }

        set_message('error', 'Исправьте ошибки в форме.');
    } else {
        $statement = get_database()->prepare(
            'INSERT INTO users (name, surname, patronymic, login, email, password, role)
             VALUES (?, ?, ?, ?, ?, ?, "client")'
        );

        $statement->execute([
            $data['name'],
            $data['surname'],
            $data['patronymic'],
            $data['login'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
        ]);

        $_SESSION['user_id'] = (int) get_database()->lastInsertId();

        if (is_ajax_request()) {
            send_json([
                'ok' => true,
                'redirect' => 'index.php',
                'message' => 'Регистрация прошла успешно.'
            ]);
        }

        set_message('success', 'Регистрация прошла успешно.');
        redirect_to('index.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-page">
    <div class="auth auth--register">
        <h1 class="auth__title">Регистрация</h1>

        <form class="form auth__form" method="post" action="register.php" id="registerForm" novalidate>
            <label class="form__label">
                Имя
                <input class="form__field" type="text" name="name" required>
                <span class="form__error" data-error="name"></span>
            </label>

            <label class="form__label">
                Фамилия
                <input class="form__field" type="text" name="surname" required>
                <span class="form__error" data-error="surname"></span>
            </label>

            <label class="form__label">
                Отчество
                <input class="form__field" type="text" name="patronymic">
                <span class="form__error" data-error="patronymic"></span>
            </label>

            <label class="form__label">
                Логин
                <input class="form__field" type="text" name="login" id="loginField" required>
                <span class="form__hint">Разрешены латиница, цифры, ? и %.</span>
                <span class="form__error" data-error="login"></span>
            </label>

            <label class="form__label">
                Email
                <input class="form__field" type="email" name="email" required>
                <span class="form__error" data-error="email"></span>
            </label>

            <label class="form__label">
                Пароль
                <input class="form__field" type="password" name="password" required>
                <span class="form__error" data-error="password"></span>
            </label>

            <label class="form__label">
                Повтор пароля
                <input class="form__field" type="password" name="password_repeat" required>
                <span class="form__error" data-error="password_repeat"></span>
            </label>

            <label class="form__check">
                <input class="form__checkbox" type="checkbox" name="rules" value="1">
                <span class="form__check-text">Согласен с правилами регистрации</span>
            </label>

            <span class="form__error" data-error="rules"></span>

            <button class="button form__button" type="submit">Зарегистрироваться</button>
        </form>

        <a class="auth__link" href="login.php">Уже есть аккаунт? Войти</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>