<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin();

$conn = getConnection();

$data = [];
$query = "SELECT p.purchase_id, s.name as supplier_name, u.username as user_name, p.purchase_date, p.total_amount, p.notes FROM purchases p JOIN suppliers s ON p.supplier_id = s.supplier_id JOIN users u ON p.user_id = u.user_id ORDER BY p.purchase_date DESC";

$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Compras - Sistema de Facturación</title>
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
            <h1><i class="fas fa-shopping-cart"></i> Listado de Compras</h1>
            <p>Historial de todas las compras realizadas.</p>
        </div>

        <div class="card">
            <h2>Detalle de Compras</h2>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID Compra</th>
                            <th>Proveedor</th>
                            <th>Usuario</th>
                            <th>Fecha</th>
                            <th>Monto Total</th>
                            <th>Notas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">No hay compras registradas.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($data as $row): ?>
                                <tr>
                                    <td><?php echo $row['purchase_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['supplier_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['purchase_date']); ?></td>
                                    <td><?php echo htmlspecialchars(number_format($row['total_amount'], 2)); ?></td>
                                    <td><?php echo htmlspecialchars($row['notes'] ?? 'N/A'); ?></td>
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

