CREATE DATABASE IF NOT EXISTS osmad_shop
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE osmad_shop;

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    surname VARCHAR(80) NOT NULL,
    patronymic VARCHAR(80) NULL,
    login VARCHAR(80) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'client') NOT NULL DEFAULT 'client',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(160) NOT NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0,
    description TEXT NOT NULL,
    active_time INT UNSIGNED NOT NULL DEFAULT 0,
    case_material VARCHAR(120) NOT NULL,
    strap_material VARCHAR(120) NOT NULL,
    display_shape VARCHAR(120) NOT NULL,
    has_cellular TINYINT(1) NOT NULL DEFAULT 0,
    has_sim TINYINT(1) NOT NULL DEFAULT 0,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT products_category_fk
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    status ENUM('Новый', 'Подтверждён', 'Отменён') NOT NULL DEFAULT 'Новый',
    status_comment VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT orders_user_fk
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NULL,
    product_name VARCHAR(160) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    CONSTRAINT items_order_fk
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE,
    CONSTRAINT items_product_fk
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO users (name, surname, patronymic, login, email, password, role) VALUES
('Админ', 'Сайта', NULL, 'smarttime', 'admin@osmad-shop.ru', '$2y$12$.InGtsko/hRBWHCTVmk/.OQpT840e597a4TUzmrkpE2hgU/TC/0xi', 'admin'),
('Иван', 'Иванов', 'Иванович', 'client1', 'client1@osmad-shop.ru', '$2y$12$.InGtsko/hRBWHCTVmk/.OQpT840e597a4TUzmrkpE2hgU/TC/0xi', 'client');

INSERT INTO categories (name) VALUES
('Смарт-часы'),
('Спортивные часы'),
('Фитнес-браслеты');

INSERT INTO products (category_id, name, price, description, active_time, case_material, strap_material, display_shape, has_cellular, has_sim, stock, is_published, created_at) VALUES
(1, 'Osmad Watch One', 6900, 'Простые смарт-часы для уведомлений, звонков и контроля активности.', 24, 'алюминий', 'силикон', 'прямоугольный', 1, 1, 8, 1, '2024-05-01 10:00:00'),
(1, 'Osmad Watch Mini', 5400, 'Компактная модель для повседневного использования.', 18, 'пластик', 'силикон', 'прямоугольный', 0, 0, 12, 1, '2024-05-02 10:00:00'),
(2, 'Osmad Sport GPS', 8900, 'Спортивные часы с GPS для тренировок и длительных прогулок.', 36, 'сталь', 'каучук', 'круглый', 0, 0, 6, 1, '2024-05-03 10:00:00'),
(2, 'Osmad Runner Pro', 9900, 'Часы для бега с усиленным корпусом и ярким экраном.', 40, 'алюминий', 'каучук', 'круглый', 1, 1, 4, 1, '2024-05-04 10:00:00'),
(3, 'Osmad Fit Band', 3200, 'Фитнес-браслет для подсчёта шагов, сна и пульса.', 72, 'пластик', 'силикон', 'капсула', 0, 0, 20, 1, '2024-05-05 10:00:00'),
(3, 'Osmad Fit Lite', 2500, 'Недорогой браслет с базовыми функциями.', 60, 'пластик', 'силикон', 'капсула', 0, 0, 15, 1, '2024-05-06 10:00:00'),
(1, 'Osmad Watch Old', 4100, 'Старая модель, которая не должна показываться в каталоге без наличия.', 12, 'пластик', 'силикон', 'прямоугольный', 0, 0, 0, 1, '2024-04-01 10:00:00');
