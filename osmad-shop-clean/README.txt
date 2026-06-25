OSMAD SHOP CLEAN

Это версия проекта с более спокойным современным дизайном интернет-магазина часов: светлый фон, крупный баннер, аккуратные карточки, блоки популярных моделей, категорий, преимуществ, отзывов и футер.

КАК ЗАПУСТИТЬ В MAMP

1. Положи папку osmad-shop-clean в:
   /Applications/MAMP/htdocs/

2. В phpMyAdmin создай базу данных:
   osmad_shop

3. Кодировка базы:
   utf8mb4_unicode_ci

4. Импортируй файл:
   sql/osmad.sql

5. Открой сайт:
   http://localhost:8888/osmad-shop-clean/

6. Админка:
   http://localhost:8888/osmad-shop-clean/admin/

7. Данные администратора:
   логин: smarttime
   пароль: 246135

НАСТРОЙКИ БАЗЫ

Файл настроек:
includes/config.php

По умолчанию стоит MAMP-вариант:
DB_HOST = localhost
DB_NAME = osmad_shop
DB_USER = root
DB_PASSWORD = root

Если будет Connection refused, открой MAMP -> Settings/Preferences -> Ports и посмотри MySQL Port.
Если MySQL Port 8889, в includes/config.php замени строку DB_HOST на:
const DB_HOST = '127.0.0.1;port=8889';

Если MySQL Port 3306, замени на:
const DB_HOST = '127.0.0.1;port=3306';

ЧТО СОБЛЮДЕНО

- Все страницы сделаны на PHP, внутри них HTML.
- Общий CSS один: assets/css/style.css.
- В CSS нет оформления body.
- В CSS нет position absolute/relative/fixed/sticky.
- В CSS нет inline-block.
- Классы оформлены по БЭМ.
- Вся видимая HTML-часть сайта находится внутри div.container.
- Вход находится на отдельной странице login.php, форма небольшая и по центру.
- JS минимальный, только для нужных проверок и действий без перезагрузки.
- Данные сохраняются в MySQL.
- Админка доступна по /admin.

КАРТИНКИ

Все картинки можно вставить самой в папку assets/images. Названия указаны в FILES_GUIDE.txt и assets/images/README_IMAGES.txt.
