<?php
require_once __DIR__ . '/includes/functions.php';

session_unset();
session_destroy();
session_start();
set_message('success', 'Вы вышли из аккаунта.');
redirect_to('index.php');
