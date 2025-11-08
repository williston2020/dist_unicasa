-- Sample data for testing the inventory system
USE `inventory_system`;

-- Insert additional users for testing
INSERT IGNORE INTO `users` (`username`, `password`, `role_id`) VALUES 
('admin', MD5('admin123'), 1),
('operador1', MD5('operador123'), 2);

-- Insert sample clients
INSERT IGNORE INTO `clients` (`name`, `address`, `phone`, `email`) VALUES 
('Juan Pérez', 'Av. Principal 123, Caracas', '0212-1234567', 'juan.perez@email.com'),
('María González', 'Calle 45 #67-89, Valencia', '0241-9876543', 'maria.gonzalez@email.com'),
('Carlos Rodríguez', 'Urb. Los Pinos, Casa 15, Maracay', '0243-5555555', 'carlos.rodriguez@email.com'),
('Ana Martínez', 'Centro Comercial Plaza, Local 23', '0212-7777777', 'ana.martinez@email.com');

-- Insert sample products
INSERT IGNORE INTO `products` (`name`, `description`, `price`, `stock`) VALUES 
('Laptop HP Pavilion', 'Laptop HP Pavilion 15.6" Intel Core i5, 8GB RAM, 256GB SSD', 850.00, 15),
('Mouse Inalámbrico Logitech', 'Mouse inalámbrico Logitech M705 con receptor USB', 35.50, 50),
('Teclado Mecánico', 'Teclado mecánico RGB con switches Cherry MX Blue', 120.00, 25),
('Monitor Samsung 24"', 'Monitor Samsung 24" Full HD 1920x1080 IPS', 180.00, 20),
('Impresora Canon', 'Impresora multifuncional Canon PIXMA con WiFi', 95.00, 12),
('Disco Duro Externo 1TB', 'Disco duro externo Western Digital 1TB USB 3.0', 65.00, 30),
('Webcam Logitech C920', 'Webcam Logitech C920 HD 1080p con micrófono', 75.00, 18),
('Auriculares Sony', 'Auriculares Sony WH-CH720N con cancelación de ruido', 150.00, 22);

-- Insert sample invoices
INSERT IGNORE INTO `invoices` (`client_id`, `user_id`, `total_amount`) VALUES 
(1, 1, 885.50),
(2, 1, 300.00),
(3, 1, 245.00),
(4, 1, 160.00);

-- Insert sample invoice details
INSERT IGNORE INTO `invoice_details` (`invoice_id`, `product_id`, `quantity`, `unit_price`, `subtotal`) VALUES 
-- Invoice 1 (Juan Pérez)
(1, 1, 1, 850.00, 850.00),
(1, 2, 1, 35.50, 35.50),

-- Invoice 2 (María González)
(2, 4, 1, 180.00, 180.00),
(2, 3, 1, 120.00, 120.00),

-- Invoice 3 (Carlos Rodríguez)
(3, 5, 1, 95.00, 95.00),
(3, 6, 1, 65.00, 65.00),
(3, 7, 1, 75.00, 75.00),
(3, 8, 1, 150.00, 150.00),

-- Invoice 4 (Ana Martínez)
(4, 6, 2, 65.00, 130.00),
(4, 2, 1, 35.50, 35.50);

-- Update product stock after sales
UPDATE `products` SET `stock` = `stock` - 1 WHERE `product_id` = 1; -- Laptop
UPDATE `products` SET `stock` = `stock` - 2 WHERE `product_id` = 2; -- Mouse (sold 2)
UPDATE `products` SET `stock` = `stock` - 1 WHERE `product_id` = 3; -- Teclado
UPDATE `products` SET `stock` = `stock` - 1 WHERE `product_id` = 4; -- Monitor
UPDATE `products` SET `stock` = `stock` - 1 WHERE `product_id` = 5; -- Impresora
UPDATE `products` SET `stock` = `stock` - 3 WHERE `product_id` = 6; -- Disco Duro (sold 3)
UPDATE `products` SET `stock` = `stock` - 1 WHERE `product_id` = 7; -- Webcam
UPDATE `products` SET `stock` = `stock` - 1 WHERE `product_id` = 8; -- Auriculares



-- Insert sample suppliers
INSERT IGNORE INTO `suppliers` (`name`, `contact_person`, `phone`, `email`, `address`) VALUES 
("Tech Solutions Inc.", "Roberto Gómez", "555-1111", "roberto.gomez@techsol.com", "123 Tech Ave, City A"),
("Office Supplies Co.", "Laura Fernández", "555-2222", "laura.f@officesupplies.com", "456 Office Rd, City B"),
("Global Electronics", "Pedro Martínez", "555-3333", "pedro.m@globalelectronics.com", "789 Global St, City C");

-- Insert sample vendors
INSERT IGNORE INTO `vendors` (`name`, `phone`, `email`) VALUES 
("Vendedor A", "555-4444", "vendedorA@email.com"),
("Vendedor B", "555-5555", "vendedorB@email.com");

-- Insert sample orders (for the Shop section)
INSERT IGNORE INTO `orders` (`client_id`, `total_amount`, `status`) VALUES 
(1, 155.50, 'completado'),
(2, 200.00, 'pendiente'),
(3, 75.00, 'completado');

-- Insert sample order details
INSERT IGNORE INTO `order_details` (`order_id`, `product_id`, `quantity`, `unit_price`, `subtotal`) VALUES 
-- Order 1
(1, 2, 1, 35.50, 35.50),
(1, 6, 2, 60.00, 120.00),

-- Order 2
(2, 1, 1, 850.00, 850.00),
(2, 4, 1, 180.00, 180.00),

-- Order 3
(3, 7, 1, 75.00, 75.00);

-- Update product stock after orders (assuming these are separate from invoices)
UPDATE `products` SET `stock` = `stock` - 1 WHERE `product_id` = 2; -- Mouse
UPDATE `products` SET `stock` = `stock` - 2 WHERE `product_id` = 6; -- Disco Duro
UPDATE `products` SET `stock` = `stock` - 1 WHERE `product_id` = 1; -- Laptop
UPDATE `products` SET `stock` = `stock` - 1 WHERE `product_id` = 4; -- Monitor
UPDATE `products` SET `stock` = `stock` - 1 WHERE `product_id` = 7; -- Webcam


