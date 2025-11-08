<?php
$page_title = "Gestión de Compras";
require_once 'auth.php';
require_once 'config.php';
requireLogin();

$conn = getConnection();
$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $supplier_id = $_POST['supplier_id'] ?? '';
                $purchase_date = $_POST['purchase_date'] ?? '';
                $total_amount = $_POST['total_amount'] ?? '';
                $notes = $_POST['notes'] ?? '';
                
                if (empty($supplier_id) || empty($purchase_date) || empty($total_amount)) {
                    $error = 'Por favor, complete todos los campos obligatorios.';
                } else {
                    $stmt = $conn->prepare("INSERT INTO purchases (supplier_id, user_id, purchase_date, total_amount, notes) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("iisds", $supplier_id, $_SESSION['user_id'], $purchase_date, $total_amount, $notes);
                    
                    if ($stmt->execute()) {
                        $message = 'Compra registrada exitosamente.';
                    } else {
                        $error = 'Error al registrar la compra.';
                    }
                    $stmt->close();
                }
                break;
                
            case 'edit':
                $purchase_id = (int)$_POST['purchase_id'];
                $supplier_id = $_POST['supplier_id'] ?? '';
                $purchase_date = $_POST['purchase_date'] ?? '';
                $total_amount = $_POST['total_amount'] ?? '';
                $notes = $_POST['notes'] ?? '';
                
                if (empty($supplier_id) || empty($purchase_date) || empty($total_amount)) {
                    $error = 'Por favor, complete todos los campos obligatorios.';
                } else {
                    $stmt = $conn->prepare("UPDATE purchases SET supplier_id = ?, purchase_date = ?, total_amount = ?, notes = ? WHERE purchase_id = ?");
                    $stmt->bind_param("isdsi", $supplier_id, $purchase_date, $total_amount, $notes, $purchase_id);
                    
                    if ($stmt->execute()) {
                        $message = 'Compra actualizada exitosamente.';
                    } else {
                        $error = 'Error al actualizar la compra.';
                    }
                    $stmt->close();
                }
                break;
                
            case 'delete':
                $purchase_id = (int)$_POST['purchase_id'];
                $stmt = $conn->prepare("DELETE FROM purchases WHERE purchase_id = ?");
                $stmt->bind_param("i", $purchase_id);
                
                if ($stmt->execute()) {
                    $message = 'Compra eliminada exitosamente.';
                } else {
                    $error = 'Error al eliminar la compra.';
                }
                $stmt->close();
                break;
        }
    }
}

// Get suppliers for dropdown
$suppliers = [];
$result = $conn->query("SELECT supplier_id, name FROM suppliers ORDER BY name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $suppliers[] = $row;
    }
}

// Get purchases
$purchases = [];
$result = $conn->query("
    SELECT p.purchase_id, p.total_amount, p.purchase_date, p.notes, s.name as supplier_name 
    FROM purchases p 
    JOIN suppliers s ON p.supplier_id = s.supplier_id 
    ORDER BY p.purchase_date DESC
");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $purchases[] = $row;
    }
}

// Get purchase for editing
$edit_purchase = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM purchases WHERE purchase_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_purchase = $result->fetch_assoc();
    $stmt->close();
}

$conn->close();

ob_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Sistema de Facturación</title>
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
                        <a href="invoices.php" class="nav-link">
                            <i class="nav-icon fas fa-file-invoice"></i>
                            <span>Facturación</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="register_purchases.php" class="nav-link active">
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
                <h1 class="page-title">Gestión de Compras</h1>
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
                    <h2 class="welcome-title"><i class="fas fa-shopping-cart"></i> Gestión de Compras</h2>
                    <p class="welcome-subtitle">Administra las compras a tus proveedores de manera eficiente</p>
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

                <!-- Add Purchase Form -->
                <div class="form-container">
                    <h3 class="form-title">
                        <i class="fas fa-<?php echo $edit_purchase ? 'edit' : 'plus'; ?>"></i>
                        <?php echo $edit_purchase ? 'Editar Compra' : 'Agregar Nueva Compra'; ?>
                    </h3>
                    <?php if ($edit_purchase): ?>
                        <a href="register_purchases.php" class="btn btn-secondary" style="float: right; margin-top: -3rem;">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="<?php echo $edit_purchase ? 'edit' : 'add'; ?>">
                        <?php if ($edit_purchase): ?>
                            <input type="hidden" name="purchase_id" value="<?php echo $edit_purchase['purchase_id']; ?>">
                        <?php endif; ?>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Proveedor *</label>
                                <select name="supplier_id" class="form-input" required>
                                    <option value="">Seleccionar proveedor...</option>
                                    <?php foreach ($suppliers as $supplier): ?>
                                        <option value="<?php echo $supplier['supplier_id']; ?>" 
                                                <?php echo ($edit_purchase && $edit_purchase['supplier_id'] == $supplier['supplier_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($supplier['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fecha de Compra *</label>
                                <input type="date" name="purchase_date" class="form-input" 
                                       value="<?php echo $edit_purchase ? $edit_purchase['purchase_date'] : date('Y-m-d'); ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Monto Total *</label>
                                <input type="number" name="total_amount" class="form-input" step="0.01" min="0" 
                                       value="<?php echo $edit_purchase ? $edit_purchase['total_amount'] : ''; ?>" 
                                       placeholder="0.00" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Notas</label>
                                <input type="text" name="notes" class="form-input" 
                                       value="<?php echo $edit_purchase ? htmlspecialchars($edit_purchase['notes']) : ''; ?>" 
                                       placeholder="Observaciones adicionales">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i>
                            <?php echo $edit_purchase ? 'Actualizar Compra' : 'Guardar Compra'; ?>
                        </button>
                    </form>
                </div>

                <!-- Purchases Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">
                            <i class="fas fa-list"></i>
                            Lista de Compras
                            <span class="table-count">Total: <?php echo count($purchases); ?> compras</span>
                        </h3>
                    </div>

                    <?php if (empty($purchases)): ?>
                        <div style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                            <i class="fas fa-shopping-cart" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                            <p>No hay compras registradas aún.</p>
                            <p>Agrega tu primera compra usando el formulario de arriba.</p>
                        </div>
                    <?php else: ?>
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th># ID</th>
                                    <th><i class="fas fa-truck"></i> Proveedor</th>
                                    <th><i class="fas fa-calendar"></i> Fecha</th>
                                    <th><i class="fas fa-dollar-sign"></i> Monto Total</th>
                                    <th><i class="fas fa-sticky-note"></i> Notas</th>
                                    <th><i class="fas fa-cogs"></i> Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($purchases as $purchase): ?>
                                <tr>
                                    <td><?php echo $purchase['purchase_id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($purchase['supplier_name']); ?></strong>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($purchase['purchase_date'])); ?></td>
                                    <td>
                                        <span class="badge badge-success">
                                            $<?php echo number_format($purchase['total_amount'], 2); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($purchase['notes'] ?: 'Sin notas'); ?></td>
                                    <td>
                                        <div style="display: flex; gap: 0.5rem;">
                                            <a href="register_purchases.php?edit=<?php echo $purchase['purchase_id']; ?>" 
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta compra?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="purchase_id" value="<?php echo $purchase['purchase_id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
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
</body>
</html>

