<?php
require_once 'config.php';

$report_type = $_GET['type'] ?? 'sales';
$report_data = [];
$report_title = 'Reportes';

$conn = getConnection();

switch ($report_type) {
    case 'sales':
        $report_title = 'Reporte de Ventas';
        $query = "SELECT i.invoice_id, c.name as client_name, i.total_amount, i.invoice_date FROM invoices i JOIN clients c ON i.client_id = c.client_id ORDER BY i.invoice_date DESC";
        $result = $conn->query($query);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $report_data[] = $row;
            }
        }
        break;
    case 'inventory':
        $report_title = 'Reporte de Inventario';
        $query = "SELECT product_id, name, stock, price FROM products ORDER BY name ASC";
        $result = $conn->query($query);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $report_data[] = $row;
            }
        }
        break;
    case 'clients':
        $report_title = 'Reporte de Clientes';
        $query = "SELECT client_id, name, phone, email FROM clients ORDER BY name ASC";
        $result = $conn->query($query);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $report_data[] = $row;
            }
        }
        break;
    default:
        $report_title = 'Seleccione un tipo de reporte';
        break;
}

$conn->close();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $report_title; ?> - Sistema de Facturación</title>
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
        
        .logo img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            margin-right: 15px;
        }
        
        .container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        th {
            background-color: #4CAF50;
            color: white;
        }
        
        tr:nth-child(even) {
            background-color: #f2f2f2;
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
        
        @media print {
            .back-btn, .header {
                display: none;
            }
            
            body {
                background-color: white;
            }
            
            .container {
                box-shadow: none;
                margin: 0;
                padding: 0;
            }
            
            table {
                border-collapse: collapse;
                width: 100%;
            }
            
            th, td {
                border: 1px solid #000;
                padding: 8px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo"><img src="WhatsAppImage2025-08-10at9.23.22AM(1).jpeg" alt="Agua Pura Logo"></div>
        <h1><?php echo $report_title; ?></h1>
    </div>
    
    <div class="container">
        <a href="test_reports.php?type=sales" class="back-btn">Ventas</a>
        <a href="test_reports.php?type=inventory" class="back-btn">Inventario</a>
        <a href="test_reports.php?type=clients" class="back-btn">Clientes</a>
        
        <?php if (!empty($report_data)): ?>
            <br><br>
            <a href="test_generate_pdf.php?type=<?php echo htmlspecialchars($report_type); ?>" class="back-btn" style="background-color: #FF5722;">📄 Imprimir PDF</a>
            <button onclick="window.print()" class="back-btn" style="background-color: #9C27B0; border: none; cursor: pointer;">🖨️ Imprimir</button>
            
            <table>
                <thead>
                    <tr>
                        <?php foreach (array_keys($report_data[0]) as $key): ?>
                            <th><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $key))); ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($report_data as $row): ?>
                        <tr>
                            <?php foreach ($row as $value): ?>
                                <td><?php echo htmlspecialchars($value); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php elseif ($report_type): ?>
            <p>No hay datos disponibles para este reporte.</p>
        <?php else: ?>
            <p>Seleccione un tipo de reporte desde el menú.</p>
        <?php endif; ?>
    </div>
</body>
</html>

