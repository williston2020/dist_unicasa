<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin();

$conn = getConnection();

$low_stock_threshold = 10; // Define your low stock threshold here

$data = [];
$query = "SELECT product_id, product_code, p.name, p.stock, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.category_id WHERE p.stock < ? ORDER BY p.stock ASC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $low_stock_threshold);
$stmt->execute();
$result = $stmt->get_result();

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mercancía con Existencia Baja - Sistema de Facturación</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="modern_style.css" rel="stylesheet">
    <style>
        /* Basic styles, similar to other pages */
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: var(--text-primary);
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .header { background: var(--light-surface); border-radius: 16px; padding: 2rem; margin-bottom: 2rem; text-align: center; }
        .header h1 { font-size: 2.5rem; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .card { background: var(--light-surface); border-radius: 16px; padding: 2rem; margin-bottom: 2rem; }
        .btn { padding: 0.75rem 1.5rem; border: none; border-radius: 12px; font-weight: 500; cursor: pointer; }
        .btn-primary { background: var(--primary-color); color: white; }
        .table-container { overflow-x: auto; border-radius: 12px; box-shadow: var(--shadow-md); }
        .table { width: 100%; border-collapse: collapse; background: var(--light-surface); }
        .table th, .table td { padding: 1rem; text-align: left; border-bottom: 1px solid var(--border-color); }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="btn btn-primary" style="margin-bottom: 2rem;"><i class="fas fa-arrow-left"></i> Volver</a>
        <div class="header">
            <h1><i class="fas fa-exclamation-triangle"></i> Mercancía con Existencia Baja</h1>
            <p>Productos con stock inferior a <?php echo $low_stock_threshold; ?> unidades.</p>
        </div>

        <div class="card">
            <h2>Lista de Productos con Baja Existencia</h2>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID Producto</th>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Stock Actual</th>
                            <th>Categoría</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data)): ?>
                            <tr>
                                <td colspan="5" style="text-align: center;">No hay productos con existencia baja.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($data as $row): ?>
                                <tr>
                                    <td><?php echo $row['product_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['product_code']); ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo $row['stock']; ?></td>
                                    <td><?php echo htmlspecialchars($row['category_name'] ?? 'N/A'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

