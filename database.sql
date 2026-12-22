CREATE DATABASE IF NOT EXISTS muhurta_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE muhurta_db;

-- 1. Watches Catalog
CREATE TABLE IF NOT EXISTS watches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    ref_code VARCHAR(100) NOT NULL,
    category ENUM('dress', 'complication', 'limited') NOT NULL,
    price_inr INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    badge VARCHAR(50) NOT NULL,
    stock INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Customer Orders / Acquisitions
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(120) NOT NULL,
    customer_email VARCHAR(150) NOT NULL,
    customer_phone VARCHAR(30) NOT NULL,
    shipping_address TEXT NOT NULL,
    currency VARCHAR(5) DEFAULT 'INR',
    total_inr INT NOT NULL,
    status VARCHAR(30) DEFAULT 'Pending Concierge',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Individual Items per Order (including Bespoke commissions)
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    item_name VARCHAR(150) NOT NULL,
    price_inr INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- 4. Private Salon Appointments
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    salon_location VARCHAR(100) NOT NULL,
    preferred_date DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed Initial Collection
INSERT INTO watches (name, ref_code, category, price_inr, image_path, badge, stock) VALUES
('Maharaja Obsidian', 'Calibre I • 40mm', 'limited', 485000, 'assets/obsidian-calibre.png', 'Limited 50', 5),
('Jaipur Emerald', 'Automatic • 39mm', 'dress', 395000, 'assets/emerald-jaipur.png', 'Signature', 12),
('Hawa Mahal Ivory', 'Chronomètre • 38mm', 'dress', 360000, 'assets/ivory-hawa.png', 'Rose Gold', 10),
('Surya Moonphase', 'Calibre II • 41mm', 'complication', 620000, 'assets/surya-moonphase.png', 'Complication', 4);