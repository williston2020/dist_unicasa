USE inventory_system;

-- Crear tabla de roles
CREATE TABLE IF NOT EXISTS roles (
    role_id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE
);

-- Crear tabla de usuarios
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(role_id)
);

-- Crear tabla de clientes
CREATE TABLE IF NOT EXISTS clients (
    client_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Crear tabla de productos
CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Crear tabla de facturas
CREATE TABLE IF NOT EXISTS invoices (
    invoice_id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    invoice_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) DEFAULT 'active',
    FOREIGN KEY (client_id) REFERENCES clients(client_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- Crear tabla de detalles de facturas
CREATE TABLE IF NOT EXISTS invoice_details (
    detail_id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (invoice_id) REFERENCES invoices(invoice_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);

-- Insertar roles básicos
INSERT IGNORE INTO roles (role_name) VALUES ('Administrador'), ('Operador');

-- Insertar usuario administrador
INSERT IGNORE INTO users (username, password, role_id) VALUES ('admin', MD5('admin123'), 1);

-- Insertar clientes de prueba
INSERT IGNORE INTO clients (name, address, phone, email) VALUES 
('Juan Pérez', 'Av. Principal 123, Caracas', '0212-1234567', 'juan.perez@email.com'),
('María González', 'Calle 45 #67-89, Valencia', '0241-9876543', 'maria.gonzalez@email.com'),
('Carlos Rodríguez', 'Urb. Los Pinos, Casa 15, Maracay', '0243-5555555', 'carlos.rodriguez@email.com'),
('Ana Martínez', 'Centro Comercial Plaza, Local 23', '0212-7777777', 'ana.martinez@email.com');

-- Insertar productos de prueba
INSERT IGNORE INTO products (name, description, price, stock) VALUES 
('Botellón de Agua 20L', 'Botellón de agua purificada de 20 litros', 3.50, 100),
('Botella de Agua 1L', 'Botella de agua purificada de 1 litro', 1.25, 200),
('Botella de Agua 500ml', 'Botella de agua purificada de 500ml', 0.75, 300),
('Dispensador de Agua', 'Dispensador de agua fría y caliente', 85.00, 15),
('Filtro de Agua', 'Filtro de agua para dispensador', 12.50, 50);

-- Insertar facturas de prueba
INSERT IGNORE INTO invoices (client_id, user_id, total_amount, invoice_date) VALUES 
(1, 1, 17.50, '2025-08-01 10:30:00'),
(2, 1, 25.00, '2025-08-02 14:15:00'),
(3, 1, 97.50, '2025-08-03 09:45:00'),
(4, 1, 15.00, '2025-08-04 16:20:00'),
(1, 1, 21.00, '2025-08-05 11:10:00');

-- Insertar detalles de facturas
INSERT IGNORE INTO invoice_details (invoice_id, product_id, quantity, unit_price, subtotal) VALUES 
-- Factura 1
(1, 1, 5, 3.50, 17.50),
-- Factura 2
(2, 2, 20, 1.25, 25.00),
-- Factura 3
(3, 4, 1, 85.00, 85.00),
(3, 5, 1, 12.50, 12.50),
-- Factura 4
(4, 3, 20, 0.75, 15.00),
-- Factura 5
(5, 1, 6, 3.50, 21.00);

