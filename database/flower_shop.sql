CREATE DATABASE IF NOT EXISTS flower_shop;
USE flower_shop;

-- Users table
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  reset_token VARCHAR(255) DEFAULT NULL,
  token_expires DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  status ENUM('Pending','Processing','Completed','Cancelled') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);
ALTER TABLE orders
ADD COLUMN address VARCHAR(255) NOT NULL AFTER status,
ADD COLUMN city VARCHAR(100) NOT NULL AFTER address,
ADD COLUMN state VARCHAR(100) NOT NULL AFTER city,
ADD COLUMN zip VARCHAR(20) NOT NULL AFTER state,
ADD COLUMN country VARCHAR(100) NOT NULL AFTER zip;

ALTER TABLE orders 
MODIFY status ENUM('pending','processing','cancelled','shipped','delivered') DEFAULT 'pending';



-- Order Items table
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Cart table
CREATE TABLE IF NOT EXISTS cart (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Sample Products
INSERT INTO products (name, description, price, image) VALUES
('Red Roses Bouquet', 'A romantic bouquet of 12 fresh red roses.', 25.00, 'red_roses.jpeg'),
('Sunflower Bunch', 'Bright and cheerful sunflowers to brighten your day.', 18.50, 'sunflowers.jpeg'),
('Mixed Flowers Basket', 'A vibrant mix of seasonal flowers in a basket.', 30.00, 'mixed_basket.jpeg'),
('Orchid Arrangement', 'Elegant orchids in a decorative vase.', 45.00, 'orchids.jpeg');
ALTER TABLE products ADD COLUMN stock INT(11) NOT NULL DEFAULT 0;
ALTER TABLE products 
  ADD COLUMN season VARCHAR(50) AFTER image,
  ADD COLUMN flower_type VARCHAR(50) AFTER season;

ALTER TABLE `products`
ADD COLUMN `category` VARCHAR(255) NULL AFTER `description`;
ALTER TABLE `products`
ADD COLUMN `image_path` VARCHAR(255) NULL AFTER `name`;


CREATE TABLE payment_methods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    method_name VARCHAR(100) NOT NULL
);
INSERT INTO payment_methods (method_name) VALUES
('Cash on Delivery'),
('UPI'),
('Credit/Debit Card');

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL, -- store hashed password
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Add a default admin (password = admin123)
INSERT INTO admins (username, password)
VALUES ('admin', MD5('admin123'));

