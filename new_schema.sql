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

-- Tabla para notas de entrega
CREATE TABLE IF NOT EXISTS delivery_notes (
    delivery_note_id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    user_id INT NOT NULL,
    delivery_date DATE NOT NULL,
    status VARCHAR(50) DEFAULT 'activa',
    cancellation_reason TEXT,
    cancelled_by INT,
    cancelled_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(client_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (cancelled_by) REFERENCES users(user_id)
);

-- Tabla de detalles para notas de entrega
CREATE TABLE IF NOT EXISTS delivery_note_details (
    delivery_note_detail_id INT AUTO_INCREMENT PRIMARY KEY,
    delivery_note_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (delivery_note_id) REFERENCES delivery_notes(delivery_note_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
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

-- Actualizar roles existentes si es necesario
UPDATE users SET role = 'admin' WHERE username = 'admin';
UPDATE users SET role = 'usuario' WHERE username = 'invitado';


