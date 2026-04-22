-- ============================================================
-- SOLE VAULT — Shoe Collection Management System
-- Run this SQL in phpMyAdmin or MySQL command line
-- ============================================================

-- 1. Create the database
CREATE DATABASE IF NOT EXISTS shoe_collection
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE shoe_collection;

-- 2. Create the shoes table
CREATE TABLE IF NOT EXISTS shoes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)    NOT NULL,
    brand       VARCHAR(100)    NOT NULL,
    category    VARCHAR(50)     NOT NULL,
    price       DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    description TEXT,
    image       VARCHAR(255)    DEFAULT '',
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Insert sample data (optional — for testing)
INSERT INTO shoes (name, brand, category, price, description, image) VALUES
('Air Max 90',       'Nike',    'Sneakers', 6500.00,  'Iconic Nike Air Max 90 with visible Air cushioning. Timeless street style silhouette.', ''),
('Classic Leather',  'Reebok',  'Casual',   4200.00,  'Clean and versatile classic leather upper with a cushioned midsole for all-day comfort.', ''),
('Chuck Taylor 70',  'Converse','Sneakers', 3800.00,  'Elevated version of the legendary high-top with premium materials and extra cushion.', ''),
('Ultraboost 22',    'Adidas',  'Sports',   9500.00,  'Performance running shoe with Boost midsole technology for responsive energy return.', ''),
('Oxford Brogue',    'Clarks',  'Formal',   7800.00,  'Elegant full-brogue Oxford crafted in premium leather. Perfect for business attire.', ''),
('Timberland 6-Inch','Timberland','Boots',  10500.00, 'Waterproof nubuck leather boot with a lug sole. Built for durability in all conditions.', ''),
('Birkenstock Arizona','Birkenstock','Sandals',5200.00,'Classic two-strap sandal with contoured cork footbed that molds to the shape of your foot.', ''),
('New Balance 574',  'New Balance','Casual', 5800.00, 'A true New Balance icon, the 574 is timeless lifestyle sneaker with ENCAP midsole technology.', '');
