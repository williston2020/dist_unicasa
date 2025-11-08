<?php
$page_title = "Reportes del Sistema";
require_once 'auth.php';
requireLogin();

$conn = getConnection();
$report_type = isset($_GET['type']) ? $_GET['type'] : 'sales';

// Validate report type
$valid_types = ['sales', 'inventory', 'clients'];
if (!in_array($report_type, $valid_types)) {
    $report_type = 'sales';
}

$report_data = [];
$report_title = '';
$report_description = '';

switch ($report_type) {
    case 'sales':
        $report_title = 'Reporte de Ventas';
        $report_description = 'Historial completo de facturas emitidas';
        $result = $conn->query("
            SELECT 
                i.invoice_id as 'Invoice ID',
                c.name as 'Client name',
                i.total_amount as 'Total amount',
                DATE_FORMAT(i.invoice_date, '%Y-%m-%d %H:%i:%s') as 'Invoice date'
            FROM invoices i 
            LEFT JOIN clients c ON i.client_id = c.client_id 
            ORDER BY i.invoice_date DESC
        ");
        break;
        
    case 'inventory':
        $report_title = 'Reporte de Inventario';
        $report_description = 'Estado actual del inventario de productos';
        $result = $conn->query("
            SELECT 
                product_id as 'Product ID',
                name as 'Name',
                stock as 'Stock',
                CONCAT('$', FORMAT(price, 2)) as 'Price'
            FROM products 
            ORDER BY name
        ");
        break;
        
    case 'clients':
        $report_title = 'Reporte de Clientes';
        $report_description = 'Lista completa de clientes registrados';
        $result = $conn->query("
            SELECT 
                client_id as 'Client ID',
                name as 'Name',
                phone as 'Phone',
                email as 'Email'
            FROM clients 
            ORDER BY name
        ");
        break;
}

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $report_data[] = $row;
    }
}

$conn->close();

ob_start();
?>

<div class="page-header fade-in">
    <h1><i class="fas fa-chart-line"></i> <?php echo $report_title; ?></h1>
    <p><?php echo $report_description; ?></p>
</div>

<div class="card fade-in">
    <div class="card-header">
        <h2 class="card-title">
            <i class="fas fa-filter"></i> Tipo de Reporte
        </h2>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
        <a href="reports_modern.php?type=sales" 
           class="btn <?php echo $report_type == 'sales' ? 'btn-primary' : 'btn-secondary'; ?>">
            <i class="fas fa-chart-line"></i>
            Ventas
        </a>
        <a href="reports_modern.php?type=inventory" 
           class="btn <?php echo $report_type == 'inventory' ? 'btn-primary' : 'btn-secondary'; ?>">
            <i class="fas fa-warehouse"></i>
            Inventario
        </a>
        <a href="reports_modern.php?type=clients" 
           class="btn <?php echo $report_type == 'clients' ? 'btn-primary' : 'btn-secondary'; ?>">
            <i class="fas fa-address-book"></i>
            Clientes
        </a>
    </div>
</div>

<div class="card fade-in">
    <div class="card-header">
        <h2 class="card-title">
            <i class="fas fa-table"></i> <?php echo $report_title; ?>
        </h2>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <span style="color: var(--text-secondary);">
                Total: <?php echo count($report_data); ?> registros
            </span>
            <div style="display: flex; gap: 0.5rem;">
                <a href="generate_pdf.php?type=<?php echo $report_type; ?>" 
                   class="btn btn-error" target="_blank">
                    <i class="fas fa-file-pdf"></i> Imprimir PDF
                </a>
                <button onclick="window.print()" class="btn btn-secondary">
                    <i class="fas fa-print"></i> Imprimir
                </button>
            </div>
        </div>
    </div>
    
    <?php if (empty($report_data)): ?>
        <div style="text-align: center; padding: 3rem; color: var(--text-secondary);">
            <i class="fas fa-chart-bar" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
            <p>No hay datos disponibles para este reporte.</p>
            <p>Los datos aparecerán aquí una vez que haya información registrada en el sistema.</p>
        </div>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <?php foreach (array_keys($report_data[0]) as $header): ?>
                            <th><?php echo htmlspecialchars($header); ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($report_data as $row): ?>
                        <tr>
                            <?php foreach ($row as $cell): ?>
                                <td><?php echo htmlspecialchars($cell ?: 'N/A'); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php if ($report_type == 'sales' && !empty($report_data)): ?>
<div class="card fade-in">
    <div class="card-header">
        <h2 class="card-title">
            <i class="fas fa-chart-pie"></i> Resumen de Ventas
        </h2>
    </div>
    
    <?php
    $total_sales = 0;
    $total_invoices = count($report_data);
    foreach ($report_data as $row) {
        $total_sales += (float)$row['Total amount'];
    }
    $average_sale = $total_invoices > 0 ? $total_sales / $total_invoices : 0;
    ?>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
        <div style="text-align: center; padding: 1.5rem; background: linear-gradient(135deg, var(--success-color), #38a169); border-radius: 12px; color: white;">
            <i class="fas fa-dollar-sign" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
            <div style="font-size: 1.5rem; font-weight: 700;">$<?php echo number_format($total_sales, 2); ?></div>
            <div style="opacity: 0.9;">Total en Ventas</div>
        </div>
        
        <div style="text-align: center; padding: 1.5rem; background: linear-gradient(135deg, var(--info-color), #3182ce); border-radius: 12px; color: white;">
            <i class="fas fa-file-invoice" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
            <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $total_invoices; ?></div>
            <div style="opacity: 0.9;">Facturas Emitidas</div>
        </div>
        
        <div style="text-align: center; padding: 1.5rem; background: linear-gradient(135deg, var(--warning-color), #dd6b20); border-radius: 12px; color: white;">
            <i class="fas fa-chart-line" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
            <div style="font-size: 1.5rem; font-weight: 700;">$<?php echo number_format($average_sale, 2); ?></div>
            <div style="opacity: 0.9;">Promedio por Venta</div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($report_type == 'inventory' && !empty($report_data)): ?>
<div class="card fade-in">
    <div class="card-header">
        <h2 class="card-title">
            <i class="fas fa-chart-pie"></i> Resumen de Inventario
        </h2>
    </div>
    
    <?php
    $total_products = count($report_data);
    $low_stock_count = 0;
    $out_of_stock_count = 0;
    $total_value = 0;
    
    foreach ($report_data as $row) {
        $stock = (int)$row['Stock'];
        $price = (float)str_replace(['$', ','], '', $row['Price']);
        
        if ($stock == 0) {
            $out_of_stock_count++;
        } elseif ($stock <= 10) {
            $low_stock_count++;
        }
        
        $total_value += $stock * $price;
    }
    ?>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
        <div style="text-align: center; padding: 1.5rem; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); border-radius: 12px; color: white;">
            <i class="fas fa-box" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
            <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $total_products; ?></div>
            <div style="opacity: 0.9;">Total Productos</div>
        </div>
        
        <div style="text-align: center; padding: 1.5rem; background: linear-gradient(135deg, var(--warning-color), #dd6b20); border-radius: 12px; color: white;">
            <i class="fas fa-exclamation-triangle" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
            <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $low_stock_count; ?></div>
            <div style="opacity: 0.9;">Stock Bajo</div>
        </div>
        
        <div style="text-align: center; padding: 1.5rem; background: linear-gradient(135deg, var(--error-color), #e53e3e); border-radius: 12px; color: white;">
            <i class="fas fa-times-circle" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
            <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $out_of_stock_count; ?></div>
            <div style="opacity: 0.9;">Sin Stock</div>
        </div>
        
        <div style="text-align: center; padding: 1.5rem; background: linear-gradient(135deg, var(--success-color), #38a169); border-radius: 12px; color: white;">
            <i class="fas fa-dollar-sign" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
            <div style="font-size: 1.5rem; font-weight: 700;">$<?php echo number_format($total_value, 2); ?></div>
            <div style="opacity: 0.9;">Valor Total</div>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
    @media print {
        .btn, .card-header, .page-header p {
            display: none !important;
        }
        
        .card {
            box-shadow: none !important;
            border: 1px solid #000 !important;
        }
        
        .table th {
            background: #f0f0f0 !important;
            color: #000 !important;
        }
        
        body {
            background: white !important;
        }
        
        .dashboard-container {
            grid-template-columns: 1fr !important;
        }
        
        .sidebar {
            display: none !important;
        }
    }
    
    @media (max-width: 768px) {
        .table {
            font-size: 0.875rem;
        }
        
        .table th,
        .table td {
            padding: 0.75rem 0.5rem;
        }
        
        .btn {
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
        }
    }
</style>

<?php
$content = ob_get_clean();
include 'modern_template.php';
?>

