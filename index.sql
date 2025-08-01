CREATE DATABASE lab_database;

USE lab_database;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user VARCHAR(100),
    product_name VARCHAR(100),
    product_price FLOAT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (user, product_name, product_price) VALUES 
('Nafiul', 'Laptop', 750.50),
('Rahim', 'Smartphone', 450.00),
('Karim', 'Headphones', 120.25);
