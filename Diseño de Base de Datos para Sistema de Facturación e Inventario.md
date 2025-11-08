# Diseño de Base de Datos para Sistema de Facturación e Inventario

## Entidades y Relaciones

### 1. Usuarios (Users)
- `user_id` (PK, INT, Auto-incremento)
- `username` (VARCHAR, Único)
- `password` (VARCHAR)
- `role_id` (FK, INT)
- `created_at` (DATETIME)
- `updated_at` (DATETIME)

### 2. Roles (Roles)
- `role_id` (PK, INT, Auto-incremento)
- `role_name` (VARCHAR, Único) - Ej: 'administrador', 'operador', 'invitado'

### 3. Clientes (Clients)
- `client_id` (PK, INT, Auto-incremento)
- `name` (VARCHAR)
- `address` (VARCHAR)
- `phone` (VARCHAR)
- `email` (VARCHAR)

### 4. Productos (Products)
- `product_id` (PK, INT, Auto-incremento)
- `name` (VARCHAR)
- `description` (TEXT)
- `price` (DECIMAL)
- `stock` (INT)

### 5. Facturas (Invoices)
- `invoice_id` (PK, INT, Auto-incremento)
- `client_id` (FK, INT)
- `user_id` (FK, INT) - Usuario que creó la factura
- `invoice_date` (DATETIME)
- `total_amount` (DECIMAL)

### 6. Detalles de Factura (Invoice_Details)
- `detail_id` (PK, INT, Auto-incremento)
- `invoice_id` (FK, INT)
- `product_id` (FK, INT)
- `quantity` (INT)
- `unit_price` (DECIMAL)
- `subtotal` (DECIMAL)

## Relaciones:
- `Users` N:1 `Roles` (Un usuario tiene un rol, un rol puede tener muchos usuarios)
- `Invoices` N:1 `Clients` (Una factura pertenece a un cliente, un cliente puede tener muchas facturas)
- `Invoices` N:1 `Users` (Una factura es creada por un usuario, un usuario puede crear muchas facturas)
- `Invoice_Details` N:1 `Invoices` (Un detalle de factura pertenece a una factura, una factura puede tener muchos detalles)
- `Invoice_Details` N:1 `Products` (Un detalle de factura se refiere a un producto, un producto puede estar en muchos detalles de factura)





### 7. Proveedores (Suppliers)
- `supplier_id` (PK, INT, Auto-incremento)
- `name` (VARCHAR)
- `contact_person` (VARCHAR)
- `phone` (VARCHAR)
- `email` (VARCHAR)
- `address` (VARCHAR)

### 8. Vendedores (Vendors)
- `vendor_id` (PK, INT, Auto-incremento)
- `name` (VARCHAR)
- `phone` (VARCHAR)
- `email` (VARCHAR)

### 9. Pedidos (Orders) - Para la sección de Tienda
- `order_id` (PK, INT, Auto-incremento)
- `client_id` (FK, INT)
- `order_date` (DATETIME)
- `total_amount` (DECIMAL)
- `status` (VARCHAR) - Ej: 'pendiente', 'completado', 'cancelado'

### 10. Detalles de Pedido (Order_Details)
- `order_detail_id` (PK, INT, Auto-incremento)
- `order_id` (FK, INT)
- `product_id` (FK, INT)
- `quantity` (INT)
- `unit_price` (DECIMAL)
- `subtotal` (DECIMAL)

## Nuevas Relaciones:
- `Products` N:1 `Suppliers` (Un producto puede ser suministrado por un proveedor, un proveedor puede suministrar muchos productos - si se decide añadir un FK en productos)
- `Orders` N:1 `Clients` (Un pedido pertenece a un cliente, un cliente puede tener muchos pedidos)
- `Order_Details` N:1 `Orders` (Un detalle de pedido pertenece a un pedido, un pedido puede tener muchos detalles)
- `Order_Details` N:1 `Products` (Un detalle de pedido se refiere a un producto, un producto puede estar en muchos detalles de pedido)


