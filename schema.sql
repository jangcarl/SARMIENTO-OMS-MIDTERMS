-- =============================================
-- ORDER MANAGEMENT SYSTEM DATABASE SCHEMA
-- Elderflower Café POS System
-- =============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS elderflower_oms;
USE elderflower_oms;

-- =============================================
-- TABLE: users
-- Stores user accounts (Admin/Cashier and Super Administrator)
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Will store hashed passwords
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'superadmin') NOT NULL DEFAULT 'admin',
    status ENUM('active', 'suspended') NOT NULL DEFAULT 'active',
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLE: products
-- Stores menu items/products
-- =============================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category ENUM('drinks', 'foods', 'desserts') NOT NULL,
    image VARCHAR(255) DEFAULT 'default-product.jpg',
    added_by INT NOT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_category (category),
    INDEX idx_status (status),
    INDEX idx_added_by (added_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLE: orders
-- Stores order transactions
-- =============================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    cashier_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_amount DECIMAL(10, 2) NOT NULL,
    change_amount DECIMAL(10, 2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cashier_id) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_order_number (order_number),
    INDEX idx_cashier_id (cashier_id),
    INDEX idx_order_date (order_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLE: order_items
-- Stores individual items in each order
-- =============================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL, -- Store name in case product is deleted
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
    INDEX idx_order_id (order_id),
    INDEX idx_product_id (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- INSERT DEFAULT SUPER ADMIN ACCOUNT
-- Username: superadmin
-- Password: admin123 (hashed)
-- =============================================
INSERT INTO users (username, password, full_name, role, status) VALUES
('superadmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Administrator', 'superadmin', 'active');
-- Note: Password is 'admin123' - CHANGE THIS IN PRODUCTION!

-- =============================================
-- INSERT SAMPLE PRODUCTS (From your menu.html)
-- =============================================
-- Get the superadmin user ID for added_by field
SET @superadmin_id = (SELECT id FROM users WHERE username = 'superadmin' LIMIT 1);

-- Drinks
INSERT INTO products (name, description, price, category, image, added_by) VALUES
('Homemade Cola', 'Our very own elderflower-infused cola', 185.00, 'drinks', 'homemade-cola.jpg', @superadmin_id),
('Matcha', 'Pure distinct green tea flavor', 200.00, 'drinks', 'matcha.jpg', @superadmin_id),
('Americano', 'Double espresso + water', 120.00, 'drinks', 'americano.jpg', @superadmin_id),
('Genmaicha', 'Ippodo brand, Japanese roasted, popped brown rice green tea', 200.00, 'drinks', 'genmaicha.jpg', @superadmin_id),
('Brown Sugar Latte', 'With milk+ condensed milk + brown sugar syrup', 175.00, 'drinks', 'brown-sugar-latte.jpg', @superadmin_id),
('Cold Brew Latte', 'Small batch, steeped for 18 hours + milk', 175.00, 'drinks', 'cold-brew-latte.jpg', @superadmin_id);

-- Foods
INSERT INTO products (name, description, price, category, image, added_by) VALUES
('Fried Chicken', 'Two pieces of crispy and a little spicy, pan fried chicken', 320.00, 'foods', 'fried-chicken.jpg', @superadmin_id),
('Sandwich', 'Ham, eggs, and cheese on a homemade pretzel bun (comes with potato chips and green salad)', 190.00, 'foods', 'sandwich.jpg', @superadmin_id),
('Tortellini', 'Delicately ring-shaped pasta stuffed with a flavorful blend of cheese and herbs', 350.00, 'foods', 'tortellini.jpg', @superadmin_id),
('Mac & Cheese', 'Three-cheeses combined with bell peppers', 300.00, 'foods', 'mac-and-cheese.jpg', @superadmin_id),
('Chicken Pesto Pasta', 'Linguine with homemade walnut pesto, feta, cherry tomatoes, and grilled chicken', 350.00, 'foods', 'chicken-pesto-pasta.jpg', @superadmin_id);

-- Desserts
INSERT INTO products (name, description, price, category, image, added_by) VALUES
('Elderflower Pie', 'Composed like an American-style lemon meringue pie, except with elderflower + calamansi + a pinch of salt + cayenne pepper', 275.00, 'desserts', 'elderflower-pie.jpg', @superadmin_id),
('Yogurt Parfait', 'Strawberries, greek yogurt, and granola', 250.00, 'desserts', 'parfait.jpg', @superadmin_id),
('Apple Pie', 'Warm, cinnamon-spiced apples in a flaky golden crust', 250.00, 'desserts', 'apple-pie.jpg', @superadmin_id),
('Donuts', 'Soft, fluffy, and perfectly sweet', 80.00, 'desserts', 'donuts.jpg', @superadmin_id),
('Waffles', 'Crispy on the outside, fluffy on the inside', 225.00, 'desserts', 'waffles.jpg', @superadmin_id);

-- =============================================
-- VIEWS FOR REPORTING
-- =============================================

-- View: Daily Sales Summary
CREATE OR REPLACE VIEW view_daily_sales AS
SELECT 
    DATE(order_date) as sale_date,
    COUNT(id) as total_orders,
    SUM(total_amount) as total_sales
FROM orders
GROUP BY DATE(order_date)
ORDER BY sale_date DESC;

-- View: Product Sales Report
CREATE OR REPLACE VIEW view_product_sales AS
SELECT 
    p.id,
    p.name,
    p.category,
    COUNT(oi.id) as times_ordered,
    SUM(oi.quantity) as total_quantity_sold,
    SUM(oi.subtotal) as total_revenue
FROM products p
LEFT JOIN order_items oi ON p.id = oi.product_id
GROUP BY p.id, p.name, p.category
ORDER BY total_revenue DESC;

-- View: Cashier Performance
CREATE OR REPLACE VIEW view_cashier_performance AS
SELECT 
    u.id,
    u.full_name,
    u.username,
    COUNT(o.id) as total_orders,
    SUM(o.total_amount) as total_sales,
    AVG(o.total_amount) as average_order_value
FROM users u
LEFT JOIN orders o ON u.id = o.cashier_id
WHERE u.role = 'admin'
GROUP BY u.id, u.full_name, u.username
ORDER BY total_sales DESC;

-- =============================================
-- STORED PROCEDURES (Optional but helpful)
-- =============================================

-- Procedure: Get Sales Report by Date Range
DELIMITER //
CREATE PROCEDURE sp_sales_report(
    IN start_date DATE,
    IN end_date DATE
)
BEGIN
    SELECT 
        o.order_number,
        o.order_date,
        u.full_name as cashier_name,
        o.total_amount,
        o.payment_amount,
        o.change_amount
    FROM orders o
    INNER JOIN users u ON o.cashier_id = u.id
    WHERE DATE(o.order_date) BETWEEN start_date AND end_date
    ORDER BY o.order_date DESC;
END //
DELIMITER ;

-- =============================================
-- VERIFICATION QUERIES
-- Run these to check if everything was created
-- =============================================

-- Check all tables
SHOW TABLES;

-- Check users table
SELECT * FROM users;

-- Check products table
SELECT * FROM products;

-- Check table structures
DESCRIBE users;
DESCRIBE products;
DESCRIBE orders;
DESCRIBE order_items;