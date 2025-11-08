CREATE DATABASE IF NOT EXISTS `inventory_system`;
USE `inventory_system`;

-- Table: Roles
CREATE TABLE IF NOT EXISTS `roles` (
    `role_id` INT AUTO_INCREMENT PRIMARY KEY,
    `role_name` VARCHAR(50) UNIQUE NOT NULL
);

-- Table: Users
CREATE TABLE IF NOT EXISTS `users` (
    `user_id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role_id` INT NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`role_id`)
);

-- Table: Clients
CREATE TABLE IF NOT EXISTS `clients` (
    `client_id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `address` VARCHAR(255),
    `phone` VARCHAR(20),
    `email` VARCHAR(100)
);

-- Table: Products
CREATE TABLE IF NOT EXISTS `products` (
    `product_id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `price` DECIMAL(10, 2) NOT NULL,
    `stock` INT NOT NULL DEFAULT 0
);

-- Table: Invoices
CREATE TABLE IF NOT EXISTS `invoices` (
    `invoice_id` INT AUTO_INCREMENT PRIMARY KEY,
    `client_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `invoice_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `total_amount` DECIMAL(10, 2) NOT NULL,
    `status` VARCHAR(50) DEFAULT 'activa',
    `cancellation_reason` TEXT,
    `cancelled_by` INT,
    `cancelled_at` TIMESTAMP NULL,
    FOREIGN KEY (`client_id`) REFERENCES `clients`(`client_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`),
    FOREIGN KEY (`cancelled_by`) REFERENCES `users`(`user_id`)
);

-- Table: Invoice_Details
CREATE TABLE IF NOT EXISTS `invoice_details` (
    `detail_id` INT AUTO_INCREMENT PRIMARY KEY,
    `invoice_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `quantity` INT NOT NULL,
    `unit_price` DECIMAL(10, 2) NOT NULL,
    `subtotal` DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (`invoice_id`) REFERENCES `invoices`(`invoice_id`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`product_id`)
);

-- Table: delivery_notes
CREATE TABLE IF NOT EXISTS `delivery_notes` (
    `delivery_note_id` INT AUTO_INCREMENT PRIMARY KEY,
    `client_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `delivery_date` DATE NOT NULL,
    `status` VARCHAR(50) DEFAULT 'activa',
    `cancellation_reason` TEXT,
    `cancelled_by` INT,
    `cancelled_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`client_id`) REFERENCES `clients`(`client_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`),
    FOREIGN KEY (`cancelled_by`) REFERENCES `users`(`user_id`)
);

-- Tabla de detalles para notas de entrega
CREATE TABLE IF NOT EXISTS `delivery_note_details` (
    `delivery_note_detail_id` INT AUTO_INCREMENT PRIMARY KEY,
    `delivery_note_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `quantity` INT NOT NULL,
    FOREIGN KEY (`delivery_note_id`) REFERENCES `delivery_notes`(`delivery_note_id`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`product_id`)
);

-- Insert initial roles
INSERT IGNORE INTO `roles` (`role_id`, `role_name`) VALUES (1, 'administrador');
INSERT IGNORE INTO `roles` (`role_id`, `role_name`) VALUES (2, 'operador');

-- Insert initial user 'invitado' with password 'invitado' (hashed for security, using a simple hash for example purposes)
-- In a real application, use a stronger hashing algorithm like bcrypt
INSERT IGNORE INTO `users` (`username`, `password`, `role_id`) VALUES ('invitado', MD5('invitado'), (SELECT role_id FROM roles WHERE role_name = 'administrador'));




-- Table: Suppliers
CREATE TABLE IF NOT EXISTS `suppliers` (
    `supplier_id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `contact_person` VARCHAR(100),
    `phone` VARCHAR(20),
    `email` VARCHAR(100),
    `address` VARCHAR(255)
);

-- Table: Vendors
CREATE TABLE IF NOT EXISTS `vendors` (
    `vendor_id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20),
    `email` VARCHAR(100)
);

-- Table: Orders (for the Shop section)
CREATE TABLE IF NOT EXISTS `orders` (
    `order_id` INT AUTO_INCREMENT PRIMARY KEY,
    `client_id` INT NOT NULL,
    `order_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `total_amount` DECIMAL(10, 2) NOT NULL,
    `status` VARCHAR(50) DEFAULT 'pendiente',
    FOREIGN KEY (`client_id`) REFERENCES `clients`(`client_id`)
);

-- Table: Order_Details
CREATE TABLE IF NOT EXISTS `order_details` (
    `order_detail_id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `quantity` INT NOT NULL,
    `unit_price` DECIMAL(10, 2) NOT NULL,
    `subtotal` DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`order_id`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`product_id`)
);

-- Tabla para registrar compras
CREATE TABLE IF NOT EXISTS purchases (
    purchase_id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_id INT NOT NULL,
    user_id INT NOT NULL,
    purchase_date DATE NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- Tabla para movimientos de productos (retiro, auto-consumo, entrada, salida)
CREATE TABLE IF NOT EXISTS product_movements (
    movement_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    movement_type VARCHAR(50) NOT NULL, -- 'Entrada', 'Salida', 'Retiro', 'Auto-Consumo'
    reason TEXT NOT NULL,
    user_id INT NOT NULL,
    movement_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- Tabla para depósitos en efectivo
CREATE TABLE IF NOT EXISTS cash_deposits (
    deposit_id INT AUTO_INCREMENT PRIMARY KEY,
    amount DECIMAL(10, 2) NOT NULL,
    deposit_date DATE NOT NULL,
    notes TEXT,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- Crear tabla de sesiones si no existe (para auth.php)
CREATE TABLE IF NOT EXISTS sessions (
    session_id VARCHAR(255) PRIMARY KEY,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);


