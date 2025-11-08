<?php
require_once 'auth.php';
require_once 'config.php';
require('fpdf/fpdf.php'); // Include FPDF library
requireLogin();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $invoice_id = $_POST['invoice_id'] ?? '';

    if (empty($invoice_id)) {
        $error = 'Por favor, ingrese el ID de la factura.';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT i.*, c.name as client_name, c.address, c.phone, c.email FROM invoices i JOIN clients c ON i.client_id = c.client_id WHERE i.invoice_id = ?");
        $stmt->bind_param("i", $invoice_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $invoice = $result->fetch_assoc();

            // Get invoice details
            $stmt_details = $conn->prepare("SELECT id.quantity, id.unit_price, id.subtotal, p.name as product_name FROM invoice_details id JOIN products p ON id.product_id = p.product_id WHERE id.invoice_id = ?");
            $stmt_details->bind_param("i", $invoice_id);
            $stmt_details->execute();
            $invoice_details = $stmt_details->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt_details->close();

            // Generate PDF
            $pdf = new FPDF();
            $pdf->AddPage();
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->Cell(0, 10, 'Factura No. ' . $invoice['invoice_id'], 0, 1, 'C');
            $pdf->SetFont('Arial', '', 12);
            
            $pdf->Cell(0, 10, 'Cliente: ' . $invoice['client_name'], 0, 1);
            $pdf->Cell(0, 10, 'Direccion: ' . $invoice['address'], 0, 1);
            $pdf->Cell(0, 10, 'Telefono: ' . $invoice['phone'], 0, 1);
            $pdf->Cell(0, 10, 'Email: ' . $invoice['email'], 0, 1);
            $pdf->Cell(0, 10, 'Fecha: ' . $invoice['invoice_date'], 0, 1);
            $pdf->Ln(10);

            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(80, 10, 'Producto', 1);
            $pdf->Cell(30, 10, 'Cantidad', 1);
            $pdf->Cell(40, 10, 'Precio Unitario', 1);
            $pdf->Cell(40, 10, 'Subtotal', 1);
            $pdf->Ln();

            $pdf->SetFont('Arial', '', 12);
            foreach ($invoice_details as $detail) {
                $pdf->Cell(80, 10, $detail['product_name'], 1);
                $pdf->Cell(30, 10, $detail['quantity'], 1);
                $pdf->Cell(40, 10, number_format($detail['unit_price'], 2), 1);
                $pdf->Cell(40, 10, number_format($detail['subtotal'], 2), 1);
                $pdf->Ln();
            }

            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(150, 10, 'Total:', 1, 0, 'R');
            $pdf->Cell(40, 10, number_format($invoice['total_amount'], 2), 1, 1, 'R');

            $pdf->Output('I', 'invoice_' . $invoice_id . '.pdf'); // Output to browser
            exit();

        } else {
            $error = 'Factura no encontrada.';
        }
        $stmt->close();
        $conn->close();
    }
}

// Obtener lista de facturas para seleccionar
$conn = getConnection();
$invoices = $conn->query("SELECT invoice_id, invoice_date, total_amount FROM invoices ORDER BY invoice_date DESC");
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Re-imprimir Factura - Sistema de Facturación</title>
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
        <h1>Re-imprimir Factura</h1>
    </div>
    
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Volver al Panel</a>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <h2>Seleccionar Factura para Re-imprimir</h2>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="invoice_id">ID de Factura:</label>
                <select name="invoice_id" id="invoice_id" required>
                    <option value="">Seleccionar factura...</option>
                    <?php while ($invoice = $invoices->fetch_assoc()): ?>
                        <option value="<?php echo $invoice['invoice_id']; ?>">
                            Factura #<?php echo htmlspecialchars($invoice['invoice_id']); ?> - Fecha: <?php echo htmlspecialchars($invoice['invoice_date']); ?> - Monto: <?php echo htmlspecialchars($invoice['total_amount']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <button type="submit">Re-imprimir</button>
        </form>
    </div>
</body>
</html>

