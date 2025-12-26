-- База данных для магазина электроники

CREATE DATABASE IF NOT EXISTS electronics_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE electronics_store;

-- Таблица пользователей
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица продуктов
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    short_description VARCHAR(255),
    image_path VARCHAR(255),
    stock_quantity INT DEFAULT 0,
    characteristics TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица списка покупок
CREATE TABLE IF NOT EXISTS shopping_list (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица обратной связи
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Вставка тестовых данных продуктов
INSERT INTO products (name, category, price, description, short_description, image_path, stock_quantity, characteristics) VALUES
('Ноутбук ASUS ROG Strix G15', 'Ноутбуки', 89990.00, 
'Мощный игровой ноутбук с процессором AMD Ryzen 7 и видеокартой NVIDIA RTX 3060. Идеально подходит для игр и работы.',
'Игровой ноутбук для профессиональных геймеров', 'images/laptop1.jpg', 15,
'Процессор: AMD Ryzen 7 5800H\nОперативная память: 16 ГБ DDR4\nВидеокарта: NVIDIA RTX 3060 6GB\nДиск: SSD 512 ГБ\nЭкран: 15.6" Full HD 144Hz\nВес: 2.3 кг'),

('Смартфон Samsung Galaxy S23', 'Смартфоны', 69990.00,
'Флагманский смартфон с отличной камерой и производительностью. Поддержка 5G и долгая батарея.',
'Современный смартфон с передовыми технологиями', 'images/phone1.jpg', 25,
'Экран: 6.1" Dynamic AMOLED 2X\nПроцессор: Snapdragon 8 Gen 2\nПамять: 256 ГБ\nКамера: 50 МП + 10 МП + 12 МП\nБатарея: 3900 мАч\nОС: Android 13'),

('Наушники Sony WH-1000XM5', 'Аудио', 32990.00,
'Беспроводные наушники с активным шумоподавлением. Лучшее качество звука и комфорт.',
'Премиум наушники с шумоподавлением', 'images/headphones1.jpg', 30,
'Тип: Беспроводные (Bluetooth 5.2)\nШумоподавление: Активное\nВремя работы: 30 часов\nДиапазон частот: 4 Гц - 40 кГц\nВес: 250 г\nРазъем: USB-C'),

('Планшет Apple iPad Air', 'Планшеты', 64990.00,
'Современный планшет с мощным чипом M1. Отлично подходит для работы и творчества.',
'Универсальный планшет для работы и развлечений', 'images/tablet1.jpg', 18,
'Экран: 10.9" Liquid Retina\nПроцессор: Apple M1\nПамять: 256 ГБ\nКамера: 12 МП\nБатарея: До 10 часов работы\nОС: iPadOS'),

('Мышь Logitech MX Master 3', 'Периферия', 8990.00,
'Эргономичная беспроводная мышь для продуктивной работы. Плавное отслеживание и удобство.',
'Профессиональная мышь для работы', 'images/mouse1.jpg', 40,
'Тип подключения: Bluetooth/Unifying\nDPI: До 4000\nКнопки: 7 программируемых\nБатарея: 70 дней работы\nВес: 141 г\nРазмеры: 126 x 84 x 51 мм'),

('Клавиатура Keychron K2', 'Периферия', 12990.00,
'Механическая клавиатура с подсветкой. Поддержка Mac и Windows. Отличная тактильность.',
'Компактная механическая клавиатура', 'images/keyboard1.jpg', 22,
'Тип: Механическая (Gateron Brown)\nПодключение: Bluetooth/Wireless/USB-C\nПодсветка: RGB\nРаскладка: 84 клавиши\nМатериал корпуса: Алюминий\nВес: 714 г'),

('Монитор LG UltraGear 27"', 'Мониторы', 34990.00,
'Игровой монитор с высокой частотой обновления и низким временем отклика.',
'Профессиональный игровой монитор', 'images/monitor1.jpg', 12,
'Размер: 27 дюймов\nРазрешение: 2560x1440 (QHD)\nЧастота: 165 Гц\nВремя отклика: 1 мс\nПанель: IPS\nПодключения: HDMI, DisplayPort, USB'),

('SSD Samsung 980 PRO 1TB', 'Комплектующие', 12990.00,
'Высокопроизводительный NVMe SSD для игр и профессиональных задач.',
'Сверхбыстрый SSD для вашего ПК', 'images/ssd1.jpg', 35,
'Объем: 1 ТБ\nИнтерфейс: PCIe 4.0 NVMe\nСкорость чтения: 7000 МБ/с\nСкорость записи: 5000 МБ/с\nФорм-фактор: M.2 2280\nГарантия: 5 лет');
