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
            case 'add':
                $name = trim($_POST['name']);
                $description = trim($_POST['description']);
                $price = (float)$_POST['price'];
                $stock = (int)$_POST['stock'];
                
                if (empty($name) || $price <= 0) {
                    $error = 'El nombre del producto y un precio válido son obligatorios.';
                } else {
                    $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("ssdi", $name, $description, $price, $stock);
                    
                    if ($stmt->execute()) {
                        $message = 'Producto agregado exitosamente.';
                    } else {
                        $error = 'Error al agregar el producto.';
                    }
                    $stmt->close();
                }
                break;
                
            case 'edit':
                $product_id = (int)$_POST['product_id'];
                $name = trim($_POST['name']);
                $description = trim($_POST['description']);
                $price = (float)$_POST['price'];
                $stock = (int)$_POST['stock'];
                
                if (empty($name) || $price <= 0) {
                    $error = 'El nombre del producto y un precio válido son obligatorios.';
                } else {
                    $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ? WHERE product_id = ?");
                    $stmt->bind_param("ssdii", $name, $description, $price, $stock, $product_id);
                    
                    if ($stmt->execute()) {
                        $message = 'Producto actualizado exitosamente.';
                    } else {
                        $error = 'Error al actualizar el producto.';
                    }
                    $stmt->close();
                }
                break;
                
            case 'delete':
                $product_id = (int)$_POST['product_id'];
                
                // Check if product has invoice details
                $stmt = $conn->prepare("SELECT COUNT(*) as count FROM invoice_details WHERE product_id = ?");
                $stmt->bind_param("i", $product_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $count = $result->fetch_assoc()['count'];
                $stmt->close();
                
                if ($count > 0) {
                    $error = 'No se puede eliminar el producto porque tiene facturas asociadas.';
                } else {
                    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
                    $stmt->bind_param("i", $product_id);
                    
                    if ($stmt->execute()) {
                        $message = 'Producto eliminado exitosamente.';
                    } else {
                        $error = 'Error al eliminar el producto.';
                    }
                    $stmt->close();
                }
                break;
                
            case 'adjust_stock':
                $product_id = (int)$_POST['product_id'];
                $adjustment = (int)$_POST['adjustment'];
                $reason = trim($_POST['reason']);
                
                if (empty($reason)) {
                    $error = 'La razón del ajuste es obligatoria.';
                } else {
                    // Get current stock
                    $stmt = $conn->prepare("SELECT stock FROM products WHERE product_id = ?");
                    $stmt->bind_param("i", $product_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $current_stock = $result->fetch_assoc()['stock'];
                    $stmt->close();
                    
                    $new_stock = $current_stock + $adjustment;
                    
                    if ($new_stock < 0) {
                        $error = 'El ajuste resultaría en stock negativo.';
                    } else {
                        // Update stock
                        $stmt = $conn->prepare("UPDATE products SET stock = ? WHERE product_id = ?");
                        $stmt->bind_param("ii", $new_stock, $product_id);
                        
                        if ($stmt->execute()) {
                            $message = "Stock ajustado exitosamente. Nuevo stock: $new_stock";
                        } else {
                            $error = 'Error al ajustar el stock.';
                        }
                        $stmt->close();
                    }
                }
                break;
        }
    }
}

// Get all products with search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where_clause = '';
$params = [];
$types = '';

if (!empty($search)) {
    $where_clause = "WHERE name LIKE ? OR description LIKE ?";
    $search_param = "%$search%";
    $params = [$search_param, $search_param];
    $types = 'ss';
}

$products_query = "SELECT * FROM products $where_clause ORDER BY name";
$stmt = $conn->prepare($products_query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$products_result = $stmt->get_result();

// Get product for editing if requested
$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_product = $result->fetch_assoc();
    $stmt->close();
}

// Get product for stock adjustment if requested
$adjust_product = null;
if (isset($_GET['adjust'])) {
    $adjust_id = (int)$_GET['adjust'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $adjust_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $adjust_product = $result->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos - Sistema de Facturación</title>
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
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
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
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .search-box {
            margin-bottom: 20px;
        }
        
        .search-box input {
            width: 300px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .stock-low {
            color: #f44336;
            font-weight: bold;
        }
        
        .stock-medium {
            color: #FF9800;
            font-weight: bold;
        }
        
        .stock-good {
            color: #4CAF50;
            font-weight: bold;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .search-box input {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="logo"><img src="WhatsAppImage2025-08-10at9.23.22AM(1).jpeg" alt="Agua Pura Logo"></div>
            <div class="header-text">
                <h1>Gestión de Productos</h1>
            </div>
        </div>
        <div class="header-right">
            <a href="dashboard.php" class="back-btn">← Volver al Panel</a>
        </div>
    </div>
    
    <div class="container">
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <!-- Add/Edit Product Form -->
        <?php if (!$adjust_product): ?>
        <div class="card">
            <h2><?php echo $edit_product ? 'Editar Producto' : 'Agregar Nuevo Producto'; ?></h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="<?php echo $edit_product ? 'edit' : 'add'; ?>">
                <?php if ($edit_product): ?>
                    <input type="hidden" name="product_id" value="<?php echo $edit_product['product_id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="name">Nombre del Producto:</label>
                    <input type="text" id="name" name="name" 
                           value="<?php echo $edit_product ? htmlspecialchars($edit_product['name']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Descripción:</label>
                    <textarea id="description" name="description" rows="3"><?php echo $edit_product ? htmlspecialchars($edit_product['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Precio:</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" 
                               value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="stock">Stock:</label>
                        <input type="number" id="stock" name="stock" min="0" 
                               value="<?php echo $edit_product ? $edit_product['stock'] : '0'; ?>" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <?php echo $edit_product ? 'Actualizar Producto' : 'Agregar Producto'; ?>
                </button>
                
                <?php if ($edit_product): ?>
                    <a href="products.php" class="btn btn-secondary">Cancelar</a>
                <?php endif; ?>
            </form>
        </div>
        <?php endif; ?>
        
        <!-- Stock Adjustment Form -->
        <?php if ($adjust_product): ?>
        <div class="card">
            <h2>Ajustar Stock - <?php echo htmlspecialchars($adjust_product['name']); ?></h2>
            <p><strong>Stock Actual:</strong> <?php echo $adjust_product['stock']; ?></p>
            <form method="POST" action="">
                <input type="hidden" name="action" value="adjust_stock">
                <input type="hidden" name="product_id" value="<?php echo $adjust_product['product_id']; ?>">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="adjustment">Ajuste (+ para aumentar, - para disminuir):</label>
                        <input type="number" id="adjustment" name="adjustment" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="reason">Razón del Ajuste:</label>
                        <input type="text" id="reason" name="reason" placeholder="Ej: Inventario físico, Producto dañado, etc." required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-warning">Ajustar Stock</button>
                <a href="products.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
        <?php endif; ?>
        
        <!-- Products List -->
        <div class="card">
            <h2>Lista de Productos</h2>
            
            <!-- Search Box -->
            <div class="search-box">
                <form method="GET" action="">
                    <input type="text" name="search" placeholder="Buscar productos..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-secondary">Buscar</button>
                    <?php if (!empty($search)): ?>
                        <a href="products.php" class="btn btn-secondary">Limpiar</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($product = $products_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $product['product_id']; ?></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars(substr($product['description'], 0, 50)) . (strlen($product['description']) > 50 ? '...' : ''); ?></td>
                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                            <td>
                                <span class="<?php 
                                    if ($product['stock'] <= 5) echo 'stock-low';
                                    elseif ($product['stock'] <= 15) echo 'stock-medium';
                                    else echo 'stock-good';
                                ?>">
                                    <?php echo $product['stock']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="products.php?edit=<?php echo $product['product_id']; ?>" class="btn btn-secondary">Editar</a>
                                <a href="products.php?adjust=<?php echo $product['product_id']; ?>" class="btn btn-warning">Ajustar Stock</a>
                                
                                <form method="POST" style="display: inline;" 
                                      onsubmit="return confirm('¿Estás seguro de que quieres eliminar este producto?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>

