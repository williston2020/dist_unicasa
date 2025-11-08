<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $invoice_id = $_POST['invoice_id'] ?? '';
    $reason = $_POST['reason'] ?? '';

    if (empty($invoice_id) || empty($reason)) {
        $error = 'Por favor, complete todos los campos obligatorios.';
    } else {
        $conn = getConnection();
        $conn->begin_transaction();

        try {
            // Update invoice status
            $stmt = $conn->prepare("UPDATE invoices SET status = 'anulada', cancellation_reason = ?, cancelled_by = ?, cancelled_at = NOW() WHERE invoice_id = ? AND status = 'activa'");
            $stmt->bind_param("sii", $reason, $_SESSION['user_id'], $invoice_id);
            $stmt->execute();

            if ($stmt->affected_rows === 0) {
                // Log the invoice ID and current status for debugging
                $check_stmt = $conn->prepare("SELECT status FROM invoices WHERE invoice_id = ?");
                $check_stmt->bind_param("i", $invoice_id);
                $check_stmt->execute();
                $check_result = $check_stmt->get_result();
                $current_status = $check_result->fetch_assoc()["status"] ?? "no encontrada";
                $check_stmt->close();
                throw new Exception("Factura no encontrada o ya anulada. Estado actual: " . $current_status);
            }

            // Restore product stock (assuming products were deducted upon invoicing)
            $stmt_details = $conn->prepare("SELECT product_id, quantity FROM invoice_details WHERE invoice_id = ?");
            $stmt_details->bind_param("i", $invoice_id);
            $stmt_details->execute();
            $result_details = $stmt_details->get_result();

            while ($row = $result_details->fetch_assoc()) {
                $stmt_update_stock = $conn->prepare("UPDATE products SET stock = stock + ? WHERE product_id = ?");
                $stmt_update_stock->bind_param("ii", $row['quantity'], $row['product_id']);
                $stmt_update_stock->execute();
            }

            $conn->commit();
            $message = 'Factura anulada exitosamente y stock restaurado.';

        } catch (Exception $e) {
            $conn->rollback();
            $error = 'Error al anular la factura: ' . $e->getMessage();
        }

        $stmt->close();
        $conn->close();
    }
}

// Obtener lista de facturas para anular (ejemplo: solo facturas no anuladas)
$conn = getConnection();
$invoices = $conn->query("SELECT invoice_id, client_id, total_amount, invoice_date FROM invoices WHERE status != 'anulada' ORDER BY invoice_date DESC");
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anular Factura - Sistema de Facturación</title>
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
            background-color: #f44336;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        
        button:hover {
            background-color: #d32f2f;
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
        <h1>Anular Factura</h1>
    </div>
    
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Volver al Panel</a>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <h2>Anular Factura Existente</h2>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="invoice_id">Seleccionar Factura:</label>
                <select name="invoice_id" id="invoice_id" required>
                    <option value="">Seleccionar factura...</option>
                    <?php while ($invoice = $invoices->fetch_assoc()): ?>
                        <option value="<?php echo $invoice['invoice_id']; ?>">
                            Factura #<?php echo htmlspecialchars($invoice['invoice_id']); ?> - Monto: <?php echo htmlspecialchars($invoice['total_amount']); ?> - Fecha: <?php echo htmlspecialchars($invoice['invoice_date']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="reason">Motivo de Anulación:</label>
                <textarea name="reason" id="reason" rows="4" placeholder="Ingrese el motivo de la anulación..." required></textarea>
            </div>
            
            <button type="submit">Anular Factura</button>
        </form>
    </div>
</body>
</html>

