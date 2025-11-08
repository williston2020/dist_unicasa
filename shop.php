<?php
require_once 'auth.php';
requireLogin();

$conn = getConnection();
$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create_order':
                $client_id = (int)$_POST['client_id'];
                $products = $_POST['products'] ?? [];
                $quantities = $_POST['quantities'] ?? [];
                
                if (empty($client_id) || empty($products)) {
                    $error = 'Debe seleccionar un cliente y al menos un producto.';
                } else {
                    // Calculate total and validate stock
                    $total_amount = 0;
                    $order_items = [];
                    $stock_errors = [];
                    
                    foreach ($products as $index => $product_id) {
                        $quantity = (int)$quantities[$index];
                        if ($quantity <= 0) continue;
                        
                        // Get product info
                        $stmt = $conn->prepare("SELECT name, price, stock FROM products WHERE product_id = ?");
                        $stmt->bind_param("i", $product_id);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $product = $result->fetch_assoc();
                        $stmt->close();
                        
                        if ($product) {
                            if ($product['stock'] < $quantity) {
                                $stock_errors[] = "Stock insuficiente para {$product['name']}. Disponible: {$product['stock']}, Solicitado: $quantity";
                            } else {
                                $subtotal = $product['price'] * $quantity;
                                $total_amount += $subtotal;
                                $order_items[] = [
                                    'product_id' => $product_id,
                                    'quantity' => $quantity,
                                    'unit_price' => $product['price'],
                                    'subtotal' => $subtotal
                                ];
                            }
                        }
                    }
                    
                    if (!empty($stock_errors)) {
                        $error = implode('<br>', $stock_errors);
                    } elseif (empty($order_items)) {
                        $error = 'No hay productos válidos en el pedido.';
                    } else {
                        // Create order
                        $conn->begin_transaction();
                        
                        try {
                            // Insert order
                            $stmt = $conn->prepare("INSERT INTO orders (client_id, total_amount, status) VALUES (?, ?, 'pendiente')");
                            $stmt->bind_param("id", $client_id, $total_amount);
                            $stmt->execute();
                            $order_id = $conn->insert_id;
                            $stmt->close();
                            
                            // Insert order details and update stock
                            foreach ($order_items as $item) {
                                // Insert order detail
                                $stmt = $conn->prepare("INSERT INTO order_details (order_id, product_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)");
                                $stmt->bind_param("iiidd", $order_id, $item['product_id'], $item['quantity'], $item['unit_price'], $item['subtotal']);
                                $stmt->execute();
                                $stmt->close();
                                
                                // Update product stock
                                $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?");
                                $stmt->bind_param("ii", $item['quantity'], $item['product_id']);
                                $stmt->execute();
                                $stmt->close();
                            }
                            
                            $conn->commit();
                            $message = "Pedido #$order_id creado exitosamente.";
                            
                        } catch (Exception $e) {
                            $conn->rollback();
                            $error = 'Error al crear el pedido: ' . $e->getMessage();
                        }
                    }
                }
                break;
                
            case 'update_status':
                $order_id = (int)$_POST['order_id'];
                $status = $_POST['status'];
                
                $valid_statuses = ['pendiente', 'completado', 'cancelado'];
                if (!in_array($status, $valid_statuses)) {
                    $error = 'Estado no válido.';
                } else {
                    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
                    $stmt->bind_param("si", $status, $order_id);
                    
                    if ($stmt->execute()) {
                        $message = 'Estado del pedido actualizado exitosamente.';
                    } else {
                        $error = 'Error al actualizar el estado del pedido.';
                    }
                    $stmt->close();
                }
                break;
        }
    }
}

// Get all orders with client information
$orders_query = "SELECT o.order_id, o.order_date, o.total_amount, o.status, c.name as client_name 
                 FROM orders o 
                 JOIN clients c ON o.client_id = c.client_id 
                 ORDER BY o.order_date DESC";
$orders_result = $conn->query($orders_query);

// Get all clients for the dropdown
$clients_query = "SELECT client_id, name FROM clients ORDER BY name";
$clients_result = $conn->query($clients_query);

// Get all products for the order form
$products_query = "SELECT product_id, name, price, stock FROM products WHERE stock > 0 ORDER BY name";
$products_result = $conn->query($products_query);

// Get order details if viewing a specific order
$order_details = [];
if (isset($_GET['view'])) {
    $view_order_id = (int)$_GET['view'];
    $details_query = "SELECT od.*, p.name as product_name 
                      FROM order_details od 
                      JOIN products p ON od.product_id = p.product_id 
                      WHERE od.order_id = ?";
    $stmt = $conn->prepare($details_query);
    $stmt->bind_param("i", $view_order_id);
    $stmt->execute();
    $details_result = $stmt->get_result();
    
    while ($detail = $details_result->fetch_assoc()) {
        $order_details[] = $detail;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda - Sistema de Facturación</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        
        .header {
            background-color: #2E7D32;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header-left {
            display: flex;
            align-items: center;
        }
        
        .logo {
        }
        
        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            width: 50px;
            height: 50px;
            
            
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            
            
            
        }
        
        .back-btn {
            background-color: #4CAF50;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .back-btn:hover {
            background-color: #45a049;
        }
        
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }
        
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .card h2 {
            margin-bottom: 20px;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #4CAF50;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            margin-right: 10px;
        }
        
        .btn-primary {
            background-color: #4CAF50;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #45a049;
        }
        
        .btn-danger {
            background-color: #f44336;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #d32f2f;
        }
        
        .btn-secondary {
            background-color: #2196F3;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #1976D2;
        }
        
        .btn-warning {
            background-color: #FF9800;
            color: white;
        }
        
        .btn-warning:hover {
            background-color: #F57C00;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .table tr:hover {
            background-color: #f5f5f5;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .alert-error {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ef5350;
        }
        
        .alert-success {
            background-color: #e8f5e8;
            color: #2e7d32;
            border: 1px solid #4caf50;
        }
        
        .product-row {
            display: grid;
            grid-template-columns: 2fr 1fr 100px;
            gap: 10px;
            align-items: center;
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            text-align: center;
        }
        
        .status-pendiente {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-completado {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-cancelado {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .order-total {
            font-weight: bold;
            font-size: 18px;
            color: #4CAF50;
        }
        
        @media (max-width: 768px) {
            .product-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="logo"><img src="WhatsAppImage2025-08-10at9.23.22AM(1).jpeg" alt="Agua Pura Logo"></div>
            <div class="header-text">
                <h1>Tienda - Gestión de Pedidos</h1>
            </div>
        </div>
        <div class="header-right">
            <a href="dashboard.php" class="back-btn">← Volver al Panel</a>
        </div>
    </div>
    
    <div class="container">
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <!-- Create New Order Form -->
        <?php if (!isset($_GET['view'])): ?>
        <div class="card">
            <h2>Crear Nuevo Pedido</h2>
            <form method="POST" action="" id="orderForm">
                <input type="hidden" name="action" value="create_order">
                
                <div class="form-group">
                    <label for="client_id">Cliente:</label>
                    <select id="client_id" name="client_id" required>
                        <option value="">Seleccionar cliente...</option>
                        <?php 
                        $clients_result->data_seek(0);
                        while ($client = $clients_result->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $client['client_id']; ?>">
                                <?php echo htmlspecialchars($client['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <h3>Productos</h3>
                <div id="products-container">
                    <div class="product-row">
                        <select name="products[]" required>
                            <option value="">Seleccionar producto...</option>
                            <?php 
                            $products_result->data_seek(0);
                            while ($product = $products_result->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $product['product_id']; ?>" data-price="<?php echo $product['price']; ?>" data-stock="<?php echo $product['stock']; ?>">
                                    <?php echo htmlspecialchars($product['name']); ?> - $<?php echo number_format($product['price'], 2); ?> (Stock: <?php echo $product['stock']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <input type="number" name="quantities[]" placeholder="Cantidad" min="1" required>
                        <button type="button" onclick="removeProductRow(this)" class="btn btn-danger">Eliminar</button>
                    </div>
                </div>
                
                <button type="button" onclick="addProductRow()" class="btn btn-secondary">Agregar Producto</button>
                <button type="submit" class="btn btn-primary">Crear Pedido</button>
            </form>
        </div>
        <?php endif; ?>
        
        <!-- Order Details View -->
        <?php if (isset($_GET['view']) && !empty($order_details)): ?>
        <div class="card">
            <h2>Detalles del Pedido #<?php echo $_GET['view']; ?></h2>
            <a href="shop.php" class="btn btn-secondary">← Volver a la lista</a>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    foreach ($order_details as $detail): 
                        $total += $detail['subtotal'];
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($detail['product_name']); ?></td>
                            <td><?php echo $detail['quantity']; ?></td>
                            <td>$<?php echo number_format($detail['unit_price'], 2); ?></td>
                            <td>$<?php echo number_format($detail['subtotal'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">Total:</th>
                        <th class="order-total">$<?php echo number_format($total, 2); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php endif; ?>
        
        <!-- Orders List -->
        <div class="card">
            <h2>Lista de Pedidos</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $orders_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $order['order_id']; ?></td>
                            <td><?php echo htmlspecialchars($order['client_name']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></td>
                            <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="shop.php?view=<?php echo $order['order_id']; ?>" class="btn btn-secondary">Ver Detalles</a>
                                
                                <?php if ($order['status'] == 'pendiente'): ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                        <select name="status" onchange="this.form.submit()">
                                            <option value="pendiente" selected>Pendiente</option>
                                            <option value="completado">Completado</option>
                                            <option value="cancelado">Cancelado</option>
                                        </select>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        function addProductRow() {
            const container = document.getElementById('products-container');
            const firstRow = container.querySelector('.product-row');
            const newRow = firstRow.cloneNode(true);
            
            // Clear the values
            newRow.querySelector('select').selectedIndex = 0;
            newRow.querySelector('input').value = '';
            
            container.appendChild(newRow);
        }
        
        function removeProductRow(button) {
            const container = document.getElementById('products-container');
            if (container.children.length > 1) {
                button.parentElement.remove();
            }
        }
    </script>
</body>
</html>

<?php
$conn->close();
?>

