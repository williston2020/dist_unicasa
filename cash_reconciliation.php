<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin();

$conn = getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $amount = (float)$_POST['amount'];
                $notes = mysqli_real_escape_string($conn, $_POST['description']); // Usamos 'description' del formulario como 'notes'
                $user_id = $_SESSION['user_id'];
                $deposit_date = date('Y-m-d'); // Fecha actual
                
                // La tabla cash_deposits tiene: amount, deposit_date, notes, user_id
                $query = "INSERT INTO cash_deposits (amount, deposit_date, notes, user_id) VALUES ($amount, '$deposit_date', '$notes', $user_id)";
                if (mysqli_query($conn, $query)) {
                    $success_message = "Movimiento registrado exitosamente.";
                } else {
                    $error_message = "Error al registrar el movimiento: " . mysqli_error($conn);
                }
                break;
        }
    }
}

$query = "SELECT cd.*, u.username FROM cash_deposits cd JOIN users u ON cd.user_id = u.user_id ORDER BY cd.created_at DESC";
$result = mysqli_query($conn, $query);
$movements = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuadre de Caja - Sistema de Facturación</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #667eea;
            --primary-dark: #5a67d8;
            --secondary-color: #764ba2;
            --success-color: #48bb78;
            --error-color: #f56565;
            --light-bg: #f7fafc;
            --light-surface: #ffffff;
            --text-primary: #2d3748;
            --text-secondary: #718096;
            --border-color: #e2e8f0;
        }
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
        .table { width: 100%; border-collapse: collapse; background: var(--light-surface); }
        .table th, .table td { padding: 1rem; text-align: left; border-bottom: 1px solid var(--border-color); }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="btn btn-primary" style="margin-bottom: 2rem;"><i class="fas fa-arrow-left"></i> Volver</a>
        <div class="header">
            <h1><i class="fas fa-cash-register"></i> Cuadre de Caja</h1>
        </div>

        <div class="card">
            <h2>Registrar Movimiento</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <select name="type" required>
                    <option value="deposit">Depósito</option>
                    <option value="withdrawal">Retiro</option>
                </select>
                <input type="number" name="amount" placeholder="Monto" step="0.01" required>
                <input type="text" name="description" placeholder="Descripción">
                <button type="submit" class="btn btn-primary">Registrar</button>
            </form>
        </div>

        <div class="card">
            <h2>Historial de Movimientos</h2>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>

                            <th>Monto</th>
                            <th>Notas</th>
                            <th>Usuario</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movements as $movement): ?>
                            <tr>
                                <td><?php echo $movement['deposit_id']; ?></td>
                                <td><?php echo number_format($movement['amount'], 2); ?></td>
                                <td><?php echo htmlspecialchars($movement['notes']); ?></td>
                                <td><?php echo $movement['username']; ?></td>
                                <td><?php echo $movement['created_at']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

