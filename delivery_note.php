<?php
$page_title = "Gestión de Entregas";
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
                $client_id = $_POST['client_id'] ?? '';
                $delivery_date = $_POST['delivery_date'] ?? '';
                
                if (empty($client_id) || empty($delivery_date)) {
                    $error = 'Por favor, complete todos los campos obligatorios.';
                } else {
                    $stmt = $conn->prepare("INSERT INTO delivery_notes (client_id, user_id, delivery_date) VALUES (?, ?, ?)");
                    $stmt->bind_param("iis", $client_id, $_SESSION['user_id'], $delivery_date);
                    
                    if ($stmt->execute()) {
                        $message = 'Entrega registrada exitosamente.';
                    } else {
                        $error = 'Error al registrar la entrega.';
                    }
                    $stmt->close();
                }
                break;
                
            case 'edit':
                $delivery_id = (int)$_POST['delivery_id'];
                $client_id = $_POST['client_id'] ?? '';
                $delivery_date = $_POST['delivery_date'] ?? '';
                $product_name = trim($_POST['product_name']);
                $quantity = $_POST['quantity'] ?? '';
                
                if (empty($client_id) || empty($delivery_date) || empty($product_name) || empty($quantity)) {
                    $error = 'Por favor, complete todos los campos obligatorios.';
                } else {
                    $stmt = $conn->prepare("UPDATE delivery_notes SET client_id = ?, delivery_date = ?, product_name = ?, quantity = ? WHERE delivery_note_id = ?");
                    $stmt->bind_param("issii", $client_id, $delivery_date, $product_name, $quantity, $delivery_id);
                    
                    if ($stmt->execute()) {
                        $message = 'Entrega actualizada exitosamente.';
                    } else {
                        $error = 'Error al actualizar la entrega.';
                    }
                    $stmt->close();
                }
                break;
                
            case 'delete':
                $delivery_id = (int)$_POST['delivery_id'];
                $stmt = $conn->prepare("DELETE FROM delivery_notes WHERE delivery_note_id = ?");
                $stmt->bind_param("i", $delivery_id);
                
                if ($stmt->execute()) {
                    $message = 'Entrega eliminada exitosamente.';
                } else {
                    $error = 'Error al eliminar la entrega.';
                }
                $stmt->close();
                break;
        }
    }
}

// Get clients for dropdown
$clients = [];
$result = $conn->query("SELECT client_id, name FROM clients ORDER BY name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $clients[] = $row;
    }
}

// Get deliveries
$deliveries = [];
$result = $conn->query("
    SELECT dn.delivery_note_id, dn.delivery_date, c.name as client_name 
    FROM delivery_notes dn 
    JOIN clients c ON dn.client_id = c.client_id 
    ORDER BY dn.delivery_date DESC
");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $deliveries[] = $row;
    }
}

// Get delivery for editing
$edit_delivery = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM delivery_notes WHERE delivery_note_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_delivery = $result->fetch_assoc();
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
                        <a href="register_purchases.php" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <span>Compras</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="delivery_note.php" class="nav-link active">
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
                <h1 class="page-title">Gestión de Entregas</h1>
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
                    <h2 class="welcome-title"><i class="fas fa-shipping-fast"></i> Gestión de Entregas</h2>
                    <p class="welcome-subtitle">Administra las entregas de productos a tus clientes de manera eficiente</p>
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

                <!-- Add Delivery Form -->
                <div class="form-container">
                    <h3 class="form-title">
                        <i class="fas fa-<?php echo $edit_delivery ? 'edit' : 'plus'; ?>"></i>
                        <?php echo $edit_delivery ? 'Editar Entrega' : 'Agregar Nueva Entrega'; ?>
                    </h3>
                    <?php if ($edit_delivery): ?>
                        <a href="delivery_note.php" class="btn btn-secondary" style="float: right; margin-top: -3rem;">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="<?php echo $edit_delivery ? 'edit' : 'add'; ?>">
                        <?php if ($edit_delivery): ?>
                            <input type="hidden" name="delivery_id" value="<?php echo $edit_delivery['delivery_note_id']; ?>">
                        <?php endif; ?>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Cliente *</label>
                                <select name="client_id" class="form-input" required>
                                    <option value="">Seleccionar cliente...</option>
                                    <?php foreach ($clients as $client): ?>
                                        <option value="<?php echo $client['client_id']; ?>" 
                                                <?php echo ($edit_delivery && $edit_delivery['client_id'] == $client['client_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($client['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fecha de Entrega *</label>
                                <input type="date" name="delivery_date" class="form-input" 
                                       value="<?php echo $edit_delivery ? $edit_delivery['delivery_date'] : date('Y-m-d'); ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Producto *</label>
                                <input type="text" name="product_name" class="form-input" 
                                       value="<?php echo $edit_delivery ? htmlspecialchars($edit_delivery['product_name']) : ''; ?>" 
                                       placeholder="Nombre del producto" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Cantidad *</label>
                                <input type="number" name="quantity" class="form-input" min="1" 
                                       value="<?php echo $edit_delivery ? $edit_delivery['quantity'] : ''; ?>" 
                                       placeholder="Cantidad a entregar" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i>
                            <?php echo $edit_delivery ? 'Actualizar Entrega' : 'Guardar Entrega'; ?>
                        </button>
                    </form>
                </div>

                <!-- Deliveries Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">
                            <i class="fas fa-list"></i>
                            Lista de Entregas
                            <span class="table-count">Total: <?php echo count($deliveries); ?> entregas</span>
                        </h3>
                    </div>

                    <?php if (empty($deliveries)): ?>
                        <div style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                            <i class="fas fa-shipping-fast" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                            <p>No hay entregas registradas aún.</p>
                            <p>Agrega tu primera entrega usando el formulario de arriba.</p>
                        </div>
                    <?php else: ?>
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th># ID</th>
                                    <th><i class="fas fa-user"></i> Cliente</th>
                                    <th><i class="fas fa-calendar"></i> Fecha</th>
                                    <th><i class="fas fa-box"></i> Producto</th>
                                    <th><i class="fas fa-sort-numeric-up"></i> Cantidad</th>
                                    <th><i class="fas fa-cogs"></i> Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($deliveries as $delivery): ?>
                                <tr>
                                    <td><?php echo $delivery['delivery_note_id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($delivery['client_name']); ?></strong>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($delivery['delivery_date'])); ?></td>
                                    <td><?php echo isset($delivery["product_name"]) ? htmlspecialchars($delivery["product_name"]) : "N/A"; ?></td>
                                    <td>
                                        <span class="badge badge-info">
                                            <?php echo isset($delivery["quantity"]) ? $delivery["quantity"] : "N/A"; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 0.5rem;">
                                            <a href="delivery_note.php?edit=<?php echo $delivery['delivery_note_id']; ?>" 
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta entrega?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="delivery_id" value="<?php echo $delivery['delivery_note_id']; ?>">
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

