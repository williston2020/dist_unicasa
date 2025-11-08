<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = $_POST['amount'] ?? '';
    $deposit_date = $_POST['deposit_date'] ?? '';
    $notes = $_POST['notes'] ?? '';

    if (empty($amount) || empty($deposit_date)) {
        $error = 'Por favor, complete todos los campos obligatorios.';
    } else if ($amount <= 0) {
        $error = 'El monto debe ser mayor que cero.';
    } else {
        $conn = getConnection();
        
        $stmt = $conn->prepare("INSERT INTO cash_deposits (amount, deposit_date, notes, user_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("dssi", $amount, $deposit_date, $notes, $_SESSION['user_id']);
        
        if ($stmt->execute()) {
            $message = 'Depósito en efectivo registrado exitosamente.';
        } else {
            $error = 'Error al registrar el depósito: ' . $conn->error;
        }
        
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Depósito en Efectivo - Sistema de Facturación</title>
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
        <h1>Registrar Depósito en Efectivo</h1>
    </div>
    
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Volver al Panel</a>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <h2>Registrar Nuevo Depósito</h2>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="amount">Monto:</label>
                <input type="number" name="amount" id="amount" step="0.01" min="0" required>
            </div>
            
            <div class="form-group">
                <label for="deposit_date">Fecha del Depósito:</label>
                <input type="date" name="deposit_date" id="deposit_date" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="notes">Notas (Opcional):</label>
                <textarea name="notes" id="notes" rows="4" placeholder="Observaciones adicionales..."></textarea>
            </div>
            
            <button type="submit">Registrar Depósito</button>
        </form>
    </div>
</body>
</html>

