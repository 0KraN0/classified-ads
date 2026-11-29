-- Выполнить один раз для базы данных, созданной на этапе 1.
SET NAMES utf8mb4;

CREATE TABLE categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (name) VALUES
('Электроника'),
('Дом и сад'),
('Одежда и обувь'),
('Транспорт'),
('Услуги'),
('Другое');

ALTER TABLE ads ADD COLUMN category_id BIGINT UNSIGNED NULL;
UPDATE ads SET category_id = (SELECT id FROM categories WHERE name = 'Другое');
ALTER TABLE ads MODIFY category_id BIGINT UNSIGNED NOT NULL;
ALTER TABLE ads ADD INDEX idx_ads_category_created (category_id, created_at);
ALTER TABLE ads ADD CONSTRAINT fk_ads_category FOREIGN KEY (category_id) REFERENCES categories(id);

-- При желании можно вручную назначить категории существующим объявлениям.
