<?php
require_once 'fpdf/fpdf.php';
require_once 'config.php';
require_once 'auth.php';
requireLogin();

$report_type = $_GET['type'] ?? '';
$report_data = [];
$report_title = 'Reporte';

$conn = getConnection();

switch ($report_type) {
    case 'sales':
        $report_title = 'Reporte de Ventas';
        $query = "SELECT i.invoice_id as 'ID Factura', c.name as 'Cliente', i.total_amount as 'Total', DATE_FORMAT(i.invoice_date, '%d/%m/%Y') as 'Fecha' FROM invoices i JOIN clients c ON i.client_id = c.client_id ORDER BY i.invoice_date DESC";
        $result = $conn->query($query);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $report_data[] = $row;
            }
        }
        break;
    case 'inventory':
        $report_title = 'Reporte de Inventario';
        $query = "SELECT product_id as 'ID', name as 'Producto', stock as 'Stock', CONCAT('$', FORMAT(price, 2)) as 'Precio' FROM products ORDER BY name ASC";
        $result = $conn->query($query);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $report_data[] = $row;
            }
        }
        break;
    case 'clients':
        $report_title = 'Reporte de Clientes';
        $query = "SELECT client_id as 'ID', name as 'Nombre', phone as 'Teléfono', email as 'Email' FROM clients ORDER BY name ASC";
        $result = $conn->query($query);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $report_data[] = $row;
            }
        }
        break;
    default:
        die('Tipo de reporte no válido.');
        break;
}

$conn->close();

if (empty($report_data)) {
    die('No hay datos para generar el PDF.');
}

class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial','B',15);
        $this->Cell(0,10,iconv('UTF-8', 'ISO-8859-1//IGNORE', 'Sistema de Facturación - Agua Pura'),0,1,'C');
        $this->Ln(5);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,iconv('UTF-8', 'ISO-8859-1//IGNORE', 'Página ').$this->PageNo().'/{nb}',0,0,'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, iconv('UTF-8', 'ISO-8859-1//IGNORE', $report_title), 0, 1, 'C');
$pdf->Cell(0, 10, iconv('UTF-8', 'ISO-8859-1//IGNORE', 'Generado el: ' . date('d/m/Y H:i:s')), 0, 1, 'C');
$pdf->Ln(10);

// Calcular ancho de columnas
$header = array_keys($report_data[0]);
$num_cols = count($header);
$col_width = 190 / $num_cols; // 190 es el ancho útil de la página

$pdf->SetFont('Arial', 'B', 10);
foreach ($header as $col) {
    $pdf->Cell($col_width, 7, iconv('UTF-8', 'ISO-8859-1//IGNORE', $col), 1, 0, 'C');
}
$pdf->Ln();

$pdf->SetFont('Arial', '', 9);
foreach ($report_data as $row) {
    foreach ($row as $col) {
        $pdf->Cell($col_width, 6, iconv('UTF-8', 'ISO-8859-1//IGNORE', $col), 1, 0, 'C');
    }
    $pdf->Ln();
}

$filename = str_replace(' ', '_', $report_title) . '_' . date('Y-m-d') . '.pdf';
$pdf->Output('D', $filename);

?>

