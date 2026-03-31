CREATE DATABASE IF NOT EXISTS `quan_ly_kho`
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `quan_ly_kho`;

CREATE TABLE IF NOT EXISTS `products` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL DEFAULT 0,
    `quantity` INT NOT NULL DEFAULT 0,
    `category` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`name`, `price`, `quantity`, `category`) VALUES
('Bàn phím cơ', 890000, 12, 'Điện tử'),
('Chuột không dây', 350000, 4, 'Điện tử'),
('Máy in mini', 2150000, 0, 'Văn phòng phẩm');
