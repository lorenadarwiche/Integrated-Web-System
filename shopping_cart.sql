-- Create the shopping_cart database
CREATE DATABASE IF NOT EXISTS shopping_cart;

-- Use the database
USE shopping_cart;

-- Create the products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    availability INT NOT NULL
);

-- Insert sample products
INSERT INTO products (name, price, availability) VALUES
('Apple iPhone 15', 999.99, 10),
('Samsung Galaxy S24', 899.99, 15),
('Apple MacBook Pro', 2499.99, 5),
('Dell XPS 15', 1799.99, 8),
('Sony WH-1000XM5 Headphones', 399.99, 20),
('Apple AirPods Pro', 249.99, 25),
('Apple Watch Series 9', 429.99, 12),
('iPad Air', 599.99, 18),
('Apple Charger', 19.99, 8),
('Logitech MX Master 3', 99.99, 30);
