<?php
require_once 'auth.php';
require_once 'config.php';
require('fpdf/fpdf.php'); // Include FPDF library
requireLogin();

$message = '';
$error = '';

// Handle form submission for new invoice
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $client_id = (int)$_POST['client_id'];
    $product_ids = $_POST['product_id'];
    $quantities = $_POST['quantity'];
    $user_id = $_SESSION['user_id']; // Assuming user_id is stored in session

    $conn = getConnection();
    $conn->begin_transaction();

    try {
        $total_amount = 0;
        $invoice_details = [];

        // Calculate total amount and prepare invoice details
        for ($i = 0; $i < count($product_ids); $i++) {
            $product_id = (int)$product_ids[$i];
            $quantity = (int)$quantities[$i];

            // Get product price and stock
            $stmt = $conn->prepare("SELECT name, price, stock FROM products WHERE product_id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();
            $stmt->close();

            if (!$product || $product['stock'] < $quantity) {
                throw new Exception('Stock insuficiente para ' . htmlspecialchars($product['name']));
            }

            $unit_price = $product['price'];
            $subtotal = $unit_price * $quantity;
            $total_amount += $subtotal;

            $invoice_details[] = [
                'product_id' => $product_id,
                'product_name' => $product['name'],
                'quantity' => $quantity,
                'unit_price' => $unit_price,
                'subtotal' => $subtotal
            ];

            // Update product stock
            $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?");
            $stmt->bind_param("ii", $quantity, $product_id);
            $stmt->execute();
            $stmt->close();
        }

        // Insert into invoices table
        $stmt = $conn->prepare("INSERT INTO invoices (client_id, user_id, total_amount) VALUES (?, ?, ?)");
        $stmt->bind_param("iid", $client_id, $user_id, $total_amount);
        $stmt->execute();
        $invoice_id = $conn->insert_id;
        $stmt->close();

        // Insert into invoice_details table
        foreach ($invoice_details as $detail) {
            $stmt = $conn->prepare("INSERT INTO invoice_details (invoice_id, product_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iiidd", $invoice_id, $detail['product_id'], $detail['quantity'], $detail['unit_price'], $detail['subtotal']);
            $stmt->execute();
            $stmt->close();
        }

        $conn->commit();
        
        // Generate PDF
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'Factura No. ' . $invoice_id, 0, 1, 'C');
        $pdf->SetFont('Arial', '', 12);
        
        // Get client info
        $stmt = $conn->prepare("SELECT name, address, phone, email FROM clients WHERE client_id = ?");
        $stmt->bind_param("i", $client_id);
        $stmt->execute();
        $client_info = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $pdf->Cell(0, 10, 'Cliente: ' . $client_info['name'], 0, 1);
        $pdf->Cell(0, 10, 'Direccion: ' . $client_info['address'], 0, 1);
        $pdf->Cell(0, 10, 'Telefono: ' . $client_info['phone'], 0, 1);
        $pdf->Cell(0, 10, 'Email: ' . $client_info['email'], 0, 1);
        $pdf->Cell(0, 10, 'Fecha: ' . date('Y-m-d H:i:s'), 0, 1);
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
        $pdf->Cell(40, 10, number_format($total_amount, 2), 1, 1, 'R');

        $pdf_file_path = 'invoices/invoice_' . $invoice_id . '.pdf';
        $pdf->Output('F', $pdf_file_path);
        
        $message = 'Factura generada exitosamente. <a href="' . $pdf_file_path . '" target="_blank">Ver PDF</a>';

    } catch (Exception $e) {
        $conn->rollback();
        $error = 'Error al generar factura: ' . $e->getMessage();
    }
    $conn->close();
}

// Obtener lista de clientes y productos para el formulario
$conn = getConnection();
$clients = $conn->query("SELECT client_id, name FROM clients ORDER BY name");
$products = $conn->query("SELECT product_id, name, price, stock FROM products ORDER BY name");

// Get recent invoices
$recent_invoices = [];
$invoices_result = $conn->query("
    SELECT i.invoice_id, i.total_amount, i.invoice_date, c.name as client_name 
    FROM invoices i 
    JOIN clients c ON i.client_id = c.client_id 
    ORDER BY i.invoice_date DESC 
    LIMIT 10
");
if ($invoices_result) {
    while ($row = $invoices_result->fetch_assoc()) {
        $recent_invoices[] = $row;
    }
}

$conn->close();
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Facturación - Sistema de Facturación</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="modern_style.css" rel="stylesheet">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar slide-in">
            <div class="sidebar-header">
                <div class="logo-container">
                    <div class="logo">
                        <img src="WhatsAppImage2025-08-10at9.23.22AM(1).jpeg" alt="Logo">
                    </div>
                    <div class="company-info">
                        <h1>SOFTWARE ADMINISTRATIVO</h1>
                        <h2>DISTRIBUCIONES UNICASA</h2>
                        <span class="version-badge">Versión 1.0</span>
                    </div>
                </div>
            </div>

            <nav class="nav-menu">
                <div class="nav-section">
                    <div class="nav-section-title">Principal</div>
                    <div class="nav-item">
                        <a href="dashboard.php" class="nav-link">
                            <i class="nav-icon fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </div>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Gestión</div>
                    <div class="nav-item">
                        <a href="clients.php" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <span>Clientes</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="suppliers.php" class="nav-link">
                            <i class="nav-icon fas fa-truck"></i>
                            <span>Proveedores</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="vendors.php" class="nav-link">
                            <i class="nav-icon fas fa-handshake"></i>
                            <span>Vendedores</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="products.php" class="nav-link">
                            <i class="nav-icon fas fa-box"></i>
                            <span>Productos</span>
                        </a>
                    </div>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Operaciones</div>
                    <div class="nav-item">
                        <a href="invoices.php" class="nav-link active">
                            <i class="nav-icon fas fa-file-invoice"></i>
                            <span>Facturación</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="register_purchases.php" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <span>Compras</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="delivery_note.php" class="nav-link">
                            <i class="nav-icon fas fa-shipping-fast"></i>
                            <span>Entregas</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="product_movement.php" class="nav-link">
                            <i class="nav-icon fas fa-exchange-alt"></i>
                            <span>Movimientos</span>
                        </a>
                    </div>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Reportes</div>
                    <div class="nav-item">
                        <a href="reports.php" class="nav-link">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <span>Ventas</span>
                        </a>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="top-bar">
                <button class="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">Gestión de Facturación</h1>
                <div class="user-menu">
                    <div class="user-info">
                        <div class="username"><?php echo $_SESSION['username']; ?></div>
                        <div class="user-role">Administrador</div>
                    </div>
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                    </div>
                    <a href="auth.php?action=logout" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Salir
                    </a>
                </div>
            </div>

            <div class="content-area fade-in">
                <!-- Welcome Section -->
                <div class="welcome-section">
                    <h2 class="welcome-title"><i class="fas fa-file-invoice"></i> Gestión de Facturación</h2>
                    <p class="welcome-subtitle">Administra la facturación y ventas de manera eficiente</p>
                </div>

                <!-- Alerts -->
                <?php if ($message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <!-- Add Invoice Form -->
                <div class="form-container">
                    <h3 class="form-title">
                        <i class="fas fa-plus"></i>
                        Agregar Nueva Factura
                    </h3>
                    <form method="POST" action="" id="invoice-form">
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Cliente *</label>
                                <select name="client_id" class="form-input" required>
                                    <option value="">Seleccionar cliente...</option>
                                    <?php while ($client = $clients->fetch_assoc()): ?>
                                        <option value="<?php echo $client['client_id']; ?>">
                                            <?php echo htmlspecialchars($client['name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Products Section -->
                        <div class="products-section">
                            <h4><i class="fas fa-box"></i> Productos</h4>
                            <div id="products-container">
                                <div class="product-entry">
                                    <div class="form-grid product-grid">
                                        <div class="form-group">
                                            <label class="form-label">Producto</label>
                                            <select name="product_id[]" class="form-input product-select" required>
                                                <option value="">Seleccionar producto...</option>
                                                <?php 
                                                $products->data_seek(0);
                                                while ($product = $products->fetch_assoc()): 
                                                ?>
                                                    <option value="<?php echo $product['product_id']; ?>" 
                                                            data-price="<?php echo $product['price']; ?>" 
                                                            data-stock="<?php echo $product['stock']; ?>">
                                                        <?php echo htmlspecialchars($product['name']); ?> 
                                                        (Precio: $<?php echo number_format($product['price'], 2); ?> - Stock: <?php echo $product['stock']; ?>)
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Cantidad</label>
                                            <input type="number" name="quantity[]" class="form-input quantity-input" 
                                                   placeholder="Cantidad" min="1" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Precio Unit.</label>
                                            <input type="text" class="form-input unit-price" placeholder="Ej: 0212-1234567" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Subtotal</label>
                                            <input type="text" class="form-input subtotal" placeholder="cliente@ejemplo.com" readonly>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-danger remove-product" style="margin-top: 1rem;">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </button>
                                </div>
                            </div>
                            
                            <button type="button" id="add-product" class="btn btn-secondary" style="margin-top: 1rem;">
                                <i class="fas fa-plus"></i> Agregar Otro Producto
                            </button>
                        </div>
                        
                        <!-- Total Section -->
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Monto Total</label>
                                <input type="text" name="total_amount" id="total_amount" class="form-input total-input" readonly>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i>
                            Generar Factura
                        </button>
                    </form>
                </div>

                <!-- Recent Invoices Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">
                            <i class="fas fa-list"></i>
                            Facturas Recientes
                            <span class="table-count">Total: <?php echo count($recent_invoices); ?> facturas</span>
                        </h3>
                    </div>

                    <?php if (empty($recent_invoices)): ?>
                        <div style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                            <i class="fas fa-file-invoice" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                            <p>No hay facturas registradas aún.</p>
                            <p>Genera tu primera factura usando el formulario de arriba.</p>
                        </div>
                    <?php else: ?>
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th># Factura</th>
                                    <th><i class="fas fa-user"></i> Cliente</th>
                                    <th><i class="fas fa-dollar-sign"></i> Total</th>
                                    <th><i class="fas fa-calendar"></i> Fecha</th>
                                    <th><i class="fas fa-cogs"></i> Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_invoices as $invoice): ?>
                                <tr>
                                    <td><strong>#<?php echo $invoice['invoice_id']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($invoice['client_name']); ?></td>
                                    <td>
                                        <span class="badge badge-success">
                                            $<?php echo number_format($invoice['total_amount'], 2); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($invoice['invoice_date'])); ?></td>
                                    <td>
                                        <div style="display: flex; gap: 0.5rem;">
                                            <a href="invoices/invoice_<?php echo $invoice['invoice_id']; ?>.pdf" 
                                               target="_blank" class="btn btn-sm btn-primary">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.getElementById('add-product').addEventListener('click', function() {
            var productsContainer = document.getElementById('products-container');
            var newProductEntry = document.createElement('div');
            newProductEntry.classList.add('product-entry');
            newProductEntry.innerHTML = `
                <div class="form-grid product-grid">
                    <div class="form-group">
                        <label class="form-label">Producto</label>
                        <select name="product_id[]" class="form-input product-select" required>
                            <option value="">Seleccionar producto...</option>
                            <?php 
                            $products->data_seek(0);
                            while ($product = $products->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $product['product_id']; ?>" 
                                        data-price="<?php echo $product['price']; ?>" 
                                        data-stock="<?php echo $product['stock']; ?>">
                                    <?php echo htmlspecialchars($product['name']); ?> 
                                    (Precio: $<?php echo number_format($product['price'], 2); ?> - Stock: <?php echo $product['stock']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Cantidad</label>
                        <input type="number" name="quantity[]" class="form-input quantity-input" 
                               placeholder="Cantidad" min="1" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Precio Unit.</label>
                        <input type="text" class="form-input unit-price" readonly>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subtotal</label>
                        <input type="text" class="form-input subtotal" readonly>
                    </div>
                </div>
                <button type="button" class="btn btn-danger remove-product" style="margin-top: 1rem;">
                    <i class="fas fa-trash"></i> Eliminar
                </button>
            `;
            productsContainer.appendChild(newProductEntry);
            attachRemoveListeners();
            attachProductListeners();
            calculateTotal();
        });

        function attachRemoveListeners() {
            document.querySelectorAll('.remove-product').forEach(function(button) {
                button.onclick = function() {
                    this.closest('.product-entry').remove();
                    calculateTotal();
                };
            });
        }

        function attachProductListeners() {
            document.querySelectorAll('.product-select').forEach(function(select) {
                select.addEventListener('change', function() {
                    var selectedOption = this.options[this.selectedIndex];
                    var price = parseFloat(selectedOption.dataset.price || 0);
                    var unitPriceInput = this.closest('.product-entry').querySelector('.unit-price');
                    unitPriceInput.value = price > 0 ? '$' + price.toFixed(2) : '';
                    calculateRowSubtotal(this.closest('.product-entry'));
                });
            });

            document.querySelectorAll('.quantity-input').forEach(function(input) {
                input.addEventListener('input', function() {
                    calculateRowSubtotal(this.closest('.product-entry'));
                });
            });
        }

        function calculateRowSubtotal(entry) {
            var productSelect = entry.querySelector('.product-select');
            var quantityInput = entry.querySelector('.quantity-input');
            var subtotalInput = entry.querySelector('.subtotal');
            
            var selectedOption = productSelect.options[productSelect.selectedIndex];
            var price = parseFloat(selectedOption.dataset.price || 0);
            var quantity = parseInt(quantityInput.value || 0);
            var subtotal = price * quantity;
            
            subtotalInput.value = subtotal > 0 ? '$' + subtotal.toFixed(2) : '';
            calculateTotal();
        }

        function calculateTotal() {
            var total = 0;
            document.querySelectorAll('.product-entry').forEach(function(entry) {
                var productSelect = entry.querySelector('.product-select');
                var quantityInput = entry.querySelector('.quantity-input');
                var selectedOption = productSelect.options[productSelect.selectedIndex];
                var price = parseFloat(selectedOption.dataset.price || 0);
                var quantity = parseInt(quantityInput.value || 0);
                total += price * quantity;
            });
            document.getElementById('total_amount').value = total > 0 ? '$' + total.toFixed(2) : '';
        }

        // Mobile menu toggle
        document.querySelector('.mobile-menu-btn').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('open');
        });

        // Initialize
        attachRemoveListeners();
        attachProductListeners();
        calculateTotal();
    </script>
</body>
</html>

