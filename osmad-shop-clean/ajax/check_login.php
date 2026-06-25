<?php
require_once __DIR__ . '/../includes/functions.php';

$login = trim($_GET['login'] ?? '');
$loginPattern = '/^[A-Za-z0-9?%]+$/';

if ($login === '' || !preg_match($loginPattern, $login)) {
    send_json(['available' => false, 'message' => 'Логин введён неверно.']);
}

$statement = get_database()->prepare('SELECT id FROM users WHERE login = ? LIMIT 1');
$statement->execute([$login]);

if ($statement->fetch()) {
    send_json(['available' => false, 'message' => 'Такой логин уже занят.']);
}

send_json(['available' => true, 'message' => 'Логин свободен.']);
