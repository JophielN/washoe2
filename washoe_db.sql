-- Washoe Database Schema
-- Shoe Cleaning Service Web App

CREATE DATABASE IF NOT EXISTS washoe_db;
USE washoe_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    area ENUM('Malang', 'Batu') DEFAULT 'Malang',
    role ENUM('user', 'admin', 'courier') DEFAULT 'user',
    loyalty_stamp INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Services Table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    duration VARCHAR(50),
    features TEXT,
    image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_id INT NOT NULL,
    qty INT NOT NULL DEFAULT 1,
    total_price DECIMAL(10,2) NOT NULL,
    shoe_brand VARCHAR(100),
    notes TEXT,
    pickup_address TEXT NOT NULL,
    pickup_date DATE NOT NULL,
    pickup_hour VARCHAR(20),
    status ENUM('Pending Pickup','Picked Up','Cleaning','Finished','Delivering','Completed') DEFAULT 'Pending Pickup',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    photo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Promos Table
CREATE TABLE IF NOT EXISTS promos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    discount DECIMAL(10,2) NOT NULL,
    discount_type ENUM('percentage','fixed') DEFAULT 'percentage',
    start_date DATE,
    end_date DATE,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Deliveries Table
CREATE TABLE IF NOT EXISTS deliveries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    courier VARCHAR(100),
    status ENUM('Pickup Scheduled','Picked Up','Out For Delivery','Delivered') DEFAULT 'Pickup Scheduled',
    pickup_time DATETIME,
    delivery_time DATETIME,
    proof_image VARCHAR(255),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Home Content Table
CREATE TABLE IF NOT EXISTS home_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section VARCHAR(50) NOT NULL,
    title VARCHAR(200),
    content TEXT,
    image VARCHAR(255),
    sort_order INT DEFAULT 0
) ENGINE=InnoDB;

-- ============================================
-- SEED DATA
-- ============================================

-- Admin Account (password: admin123)
INSERT INTO users (name, email, password, phone, address, area, role) VALUES
('Admin Washoe', 'admin@washoe.com', '$2y$10$Re8/a7ep3rhIOgG6FpjkpeZNHdG6eoqLgPwbXzaPff87bpwIBWjO0m', '081234567890', 'Jl. Merdeka No. 1, Malang', 'Malang', 'admin');

-- Default Services
INSERT INTO services (name, price, description, duration, features, image) VALUES
('Standard Clean', 30000, 'Pembersihan standar untuk sepatu dengan tingkat kotor ringan hingga sedang. Cocok untuk perawatan rutin sepatu kesayangan kamu.', '2-3 hari kerja', 'Upper cleaning|Midsole cleaning|Shoelaces deep clean|Premium shoe perfume finishing|1 Loyalty Stamp', 'standard_clean.jpg'),
('Deep Clean', 35000, 'Pembersihan mendalam untuk sepatu yang memiliki tingkat kotor tinggi. Proses lebih detail dan menyeluruh untuk hasil maksimal.', '2-3 hari kerja', 'Upper cleaning|Midsole cleaning|Outsole cleaning|Inside cleaning|Shoelaces deep clean|Premium shoe perfume + anti-bacterial spray|Free stain consultation|1 Loyalty Stamp', 'deep_clean.jpg'),
('Express Clean', 50000, 'Layanan pembersihan sepatu dengan proses prioritas dan waktu pengerjaan lebih cepat. Untuk kamu yang butuh sepatu bersih dalam waktu singkat.', '24 jam', 'Upper cleaning|Midsole cleaning|Outsole cleaning|Inside cleaning|Shoelaces deep clean|Premium shoe perfume + anti-bacterial spray|Priority queue|1 Loyalty Stamp', 'express_clean.jpg');

-- Sample Promos
INSERT INTO promos (title, description, discount, discount_type, start_date, end_date) VALUES
('Spesial Akhir Tahun', 'Dapatkan diskon 10% untuk semua layanan cuci sepatu!', 10, 'percentage', '2026-03-01', '2026-04-30'),
('Free Pickup', 'Gratis ongkir pickup untuk area Malang Kota. Minimal order 2 pasang sepatu.', 0, 'fixed', '2026-03-01', '2026-03-31'),
('Buy 3 Get 1 Free', 'Cuci 3 pasang sepatu, gratis 1 pasang untuk layanan Standard Clean!', 25, 'percentage', '2026-03-15', '2026-04-15');

-- Home Content
INSERT INTO home_content (section, title, content, image, sort_order) VALUES
('hero', 'Washoe', 'Cuci Sepatu Malang & Batu — Pickup & Delivery', 'hero_bg.jpg', 1),
('about', 'About Washoe', 'Washoe adalah layanan jasa cuci sepatu profesional dengan sistem pickup dan delivery yang beroperasi di area Malang dan Batu. Kami menggunakan produk pembersih premium dan teknik pencucian terbaik untuk hasil yang maksimal.', 'about.jpg', 2);

-- Sample User (password: user123)
INSERT INTO users (name, email, password, phone, address, area, role, loyalty_stamp) VALUES
('Budi Santoso', 'budi@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081298765432', 'Jl. Ijen No. 15, Malang', 'Malang', 'user', 5);
