-- =============================================================
-- Home Pet (HPEMS) - MySQL database script
-- Run this file in phpMyAdmin (Import) or the MySQL console.
-- =============================================================

CREATE DATABASE IF NOT EXISTS home_pet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE home_pet;

-- Entity: User (customers and the administrator)
CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    phone         VARCHAR(20)  NOT NULL,
    address       VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Entity: Product
CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    category    VARCHAR(80)  NOT NULL,
    description TEXT,
    price       DECIMAL(10,2) NOT NULL,
    cost        DECIMAL(10,2) NOT NULL,
    quantity    INT NOT NULL DEFAULT 0,
    image       VARCHAR(255)
) ENGINE=InnoDB;

-- Entity: CartItem
CREATE TABLE IF NOT EXISTS cart_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    product_id  INT NOT NULL,
    quantity    INT NOT NULL,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id)  REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Entity: Order
CREATE TABLE IF NOT EXISTS orders (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    customer_id      INT NOT NULL,
    order_date       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total_amount     DECIMAL(10,2) NOT NULL,
    delivery_address VARCHAR(255) NOT NULL,
    status           VARCHAR(30) NOT NULL DEFAULT 'Pending',
    FOREIGN KEY (customer_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- Entity: OrderItem
CREATE TABLE IF NOT EXISTS order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

-- Entity: Payment
CREATE TABLE IF NOT EXISTS payments (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    order_id      INT NOT NULL UNIQUE,
    method        ENUM('Cash on Delivery', 'Bank Transfer') NOT NULL,
    amount        DECIMAL(10,2) NOT NULL,
    receipt_image VARCHAR(255),
    status        VARCHAR(20) NOT NULL DEFAULT 'Pending',
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Entity: Expense
CREATE TABLE IF NOT EXISTS expenses (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(150) NOT NULL,
    amount       DECIMAL(10,2) NOT NULL,
    expense_date DATE NOT NULL
) ENGINE=InnoDB;

-- Default administrator account
-- Email: admin@homepet.com   Password: Admin@123   (change it after the first login)
INSERT INTO users (full_name, email, phone, address, password_hash, role)
VALUES ('Store Owner', 'admin@homepet.com', '0599000000', 'Gaza',
        '$2y$10$ElUWLKJWCy5oCg66rR5kK.wFLBcj7B3666q4Tv8CK2jrNifAr/GoS', 'admin');
