<?php
// Основные настройки учебного проекта osmad.
session_start();

// Настройки для MAMP. Если вдруг снова будет Connection refused, поставьте порт из MAMP.
const DB_HOST = 'localhost';
const DB_NAME = 'osmad_shop';
const DB_USER = 'root';
const DB_PASSWORD = 'root';
const DB_CHARSET = 'utf8mb4';

const SITE_NAME = 'osmad';
const ADMIN_LOGIN = 'smarttime';
