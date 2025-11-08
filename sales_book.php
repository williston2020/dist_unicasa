<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin();

$conn = getConnection();

$data = [];
$query = "SELECT i.invoice_id, c.name as client_name, u.username as user_name, i.invoice_date, i.total_amount, i.status FROM invoices i JOIN clients c ON i.client_id = c.client_id JOIN users u ON i.user_id = u.user_id ORDER BY i.invoice_date DESC";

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
    <title>Libro de Ventas - Sistema de Facturación</title>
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
            <h1><i class="fas fa-book"></i> Libro de Ventas</h1>
            <p>Historial de todas las ventas realizadas.</p>
        </div>

        <div class="card">
            <h2>Detalle de Ventas</h2>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID Factura</th>
                            <th>Cliente</th>
                            <th>Usuario</th>
                            <th>Fecha</th>
                            <th>Monto Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">No hay ventas registradas.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($data as $row): ?>
                                <tr>
                                    <td><?php echo $row['invoice_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['client_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['invoice_date']); ?></td>
                                    <td><?php echo htmlspecialchars(number_format($row['total_amount'], 2)); ?></td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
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

