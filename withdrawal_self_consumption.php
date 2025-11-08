<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    $type = $_POST['type'] ?? ''; // 'retiro' or 'autoconsumo'
    $reason = $_POST['reason'] ?? '';

    if (empty($product_id) || empty($quantity) || empty($type) || empty($reason)) {
        $error = 'Por favor, complete todos los campos obligatorios.';
    } else if ($quantity <= 0) {
        $error = 'La cantidad debe ser mayor que cero.';
    } else {
        $conn = getConnection();
        $conn->begin_transaction();

        try {
            // Check if product exists and has enough stock
            $stmt_product = $conn->prepare("SELECT stock FROM products WHERE product_id = ?");
            $stmt_product->bind_param("i", $product_id);
            $stmt_product->execute();
            $result_product = $stmt_product->get_result();
            $current_stock = $result_product->fetch_assoc()['stock'] ?? 0;

            if ($current_stock < $quantity) {
                throw new Exception('Stock insuficiente para el producto seleccionado.');
            }

            // Update product stock
            $stmt_update_stock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?");
            $stmt_update_stock->bind_param("ii", $quantity, $product_id);
            $stmt_update_stock->execute();

            // Record the movement
            $stmt_movement = $conn->prepare("INSERT INTO product_movements (product_id, quantity, movement_type, reason, user_id) VALUES (?, ?, ?, ?, ?)");
            $movement_type = ($type == 'retiro') ? 'Retiro' : 'Auto-Consumo';
            $stmt_movement->bind_param("iisss", $product_id, $quantity, $movement_type, $reason, $_SESSION['user_id']);
            $stmt_movement->execute();

            $conn->commit();
            $message = 'Operación de ' . $movement_type . ' registrada exitosamente.';

        } catch (Exception $e) {
            $conn->rollback();
            $error = 'Error al registrar la operación: ' . $e->getMessage();
        }

        $conn->close();
    }
}

// Obtener lista de productos
$conn = getConnection();
$products = $conn->query("SELECT product_id, name, stock FROM products ORDER BY name");
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retiro y Auto-Consumo - Sistema de Facturación</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        
        .header {
            background-color: #2E7D32;
            color: white;
            padding: 15px 20px;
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
        
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        
        button:hover {
            background-color: #45a049;
        }
        
        .back-btn {
            background-color: #2196F3;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-bottom: 20px;
        }
        
        .back-btn:hover {
            background-color: #1976D2;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .alert-success {
            background-color: #e8f5e8;
            color: #2e7d32;
            border: 1px solid #4caf50;
        }
        
        .alert-error {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ef5350;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo"><img src="WhatsAppImage2025-08-10at9.23.22AM(1).jpeg" alt="Agua Pura Logo"></div>
        <h1>Retiro y Auto-Consumo</h1>
    </div>
    
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Volver al Panel</a>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <h2>Registrar Retiro o Auto-Consumo</h2>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="product_id">Producto:</label>
                <select name="product_id" id="product_id" required>
                    <option value="">Seleccionar producto...</option>
                    <?php while ($product = $products->fetch_assoc()): ?>
                        <option value="<?php echo $product['product_id']; ?>">
                            <?php echo htmlspecialchars($product['name']); ?> (Stock: <?php echo $product['stock']; ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="quantity">Cantidad:</label>
                <input type="number" name="quantity" id="quantity" min="1" required>
            </div>
            
            <div class="form-group">
                <label for="type">Tipo de Operación:</label>
                <select name="type" id="type" required>
                    <option value="">Seleccionar tipo...</option>
                    <option value="retiro">Retiro</option>
                    <option value="autoconsumo">Auto-Consumo</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="reason">Motivo:</label>
                <textarea name="reason" id="reason" rows="4" placeholder="Ingrese el motivo del retiro o auto-consumo..." required></textarea>
            </div>
            
            <button type="submit">Registrar Operación</button>
        </form>
    </div>
</body>
</html>

