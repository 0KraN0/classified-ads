SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS ads (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    city VARCHAR(80) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ads_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO ads (title, description, price, city) VALUES
('Велосипед в хорошем состоянии', 'Городской велосипед, регулярно обслуживался. Подходит для ежедневных поездок.', 12500.00, 'Москва'),
('Рабочий стол', 'Компактный письменный стол. Самовывоз, состояние хорошее.', 4500.00, 'Санкт-Петербург');
