-- PhoneShop Database Setup
-- Import this file in phpMyAdmin

CREATE DATABASE IF NOT EXISTS phoneshop;
USE phoneshop;

-- Admin Users
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT INTO admins (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@phoneshop.com');

-- Categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (name, slug) VALUES 
('New Phones', 'new-phones'),
('Used Phones', 'used-phones'),
('Refurbished', 'refurbished');

-- Products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(150) NOT NULL,
    brand VARCHAR(100),
    model VARCHAR(100),
    price DECIMAL(10,2) NOT NULL,
    original_price DECIMAL(10,2),
    description TEXT,
    specs TEXT,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    condition_type ENUM('new','used','refurbished') DEFAULT 'new',
    featured TINYINT(1) DEFAULT 0,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Sample products
INSERT INTO products (category_id, name, brand, model, price, original_price, description, specs, stock, condition_type, featured) VALUES
(1, 'iPhone 15 Pro Max', 'Apple', 'iPhone 15 Pro Max', 1199.99, 1299.99, 'The latest iPhone with titanium design and A17 Pro chip.', '6.7" Super Retina XDR | A17 Pro | 256GB | 48MP Camera', 10, 'new', 1),
(1, 'Samsung Galaxy S24 Ultra', 'Samsung', 'Galaxy S24 Ultra', 1099.99, 1199.99, 'Samsung flagship with built-in S Pen and 200MP camera.', '6.8" Dynamic AMOLED | Snapdragon 8 Gen 3 | 256GB | 200MP', 8, 'new', 1),
(1, 'Google Pixel 8 Pro', 'Google', 'Pixel 8 Pro', 799.99, 899.99, 'Pure Android experience with the best camera AI features.', '6.7" LTPO OLED | Tensor G3 | 128GB | 50MP Camera', 12, 'new', 1),
(2, 'iPhone 13', 'Apple', 'iPhone 13', 499.99, 699.99, 'Used iPhone 13 in great condition, fully tested.', '6.1" OLED | A15 Bionic | 128GB | 12MP Dual Camera', 5, 'used', 0),
(2, 'Samsung Galaxy S22', 'Samsung', 'Galaxy S22', 349.99, 599.99, 'Used Samsung S22, minor scratches, works perfectly.', '6.1" Dynamic AMOLED | Snapdragon 8 Gen 1 | 128GB', 7, 'used', 0),
(3, 'iPhone 12 Pro', 'Apple', 'iPhone 12 Pro', 449.99, 749.99, 'Refurbished iPhone 12 Pro, comes with 6-month warranty.', '6.1" OLED | A14 Bionic | 128GB | LiDAR Scanner', 6, 'refurbished', 1);

-- Contact / Booking Messages
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    booking_date DATE,
    booking_time TIME,
    status ENUM('new','read','replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders (basic)
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20),
    product_id INT,
    quantity INT DEFAULT 1,
    total_price DECIMAL(10,2),
    status ENUM('pending','confirmed','completed','cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id)
);
