<?php
$page_title = "Gestión de Proveedores";
require_once 'auth.php';
requireLogin();

$conn = getConnection();
$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = trim($_POST['name']);
                $contact_person = trim($_POST['contact_person']);
                $phone = trim($_POST['phone']);
                $email = trim($_POST['email']);
                $address = trim($_POST['address']);
                
                if (empty($name)) {
                    $error = 'El nombre del proveedor es obligatorio.';
                } else {
                    $stmt = $conn->prepare("INSERT INTO suppliers (name, contact_person, phone, email, address) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssss", $name, $contact_person, $phone, $email, $address);
                    
                    if ($stmt->execute()) {
                        $message = 'Proveedor agregado exitosamente.';
                    } else {
                        $error = 'Error al agregar el proveedor.';
                    }
                    $stmt->close();
                }
                break;
                
            case 'edit':
                $supplier_id = (int)$_POST['supplier_id'];
                $name = trim($_POST['name']);
                $contact_person = trim($_POST['contact_person']);
                $phone = trim($_POST['phone']);
                $email = trim($_POST['email']);
                $address = trim($_POST['address']);
                
                if (empty($name)) {
                    $error = 'El nombre del proveedor es obligatorio.';
                } else {
                    $stmt = $conn->prepare("UPDATE suppliers SET name = ?, contact_person = ?, phone = ?, email = ?, address = ? WHERE supplier_id = ?");
                    $stmt->bind_param("sssssi", $name, $contact_person, $phone, $email, $address, $supplier_id);
                    
                    if ($stmt->execute()) {
                        $message = 'Proveedor actualizado exitosamente.';
                    } else {
                        $error = 'Error al actualizar el proveedor.';
                    }
                    $stmt->close();
                }
                break;
                
            case 'delete':
                $supplier_id = (int)$_POST['supplier_id'];
                
                $stmt = $conn->prepare("DELETE FROM suppliers WHERE supplier_id = ?");
                $stmt->bind_param("i", $supplier_id);
                
                if ($stmt->execute()) {
                    $message = 'Proveedor eliminado exitosamente.';
                } else {
                    $error = 'Error al eliminar el proveedor.';
                }
                $stmt->close();
                break;
        }
    }
}

// Get all suppliers
$suppliers = [];
$result = $conn->query("SELECT * FROM suppliers ORDER BY name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $suppliers[] = $row;
    }
}

// Get supplier for editing if requested
$edit_supplier = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM suppliers WHERE supplier_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_supplier = $result->fetch_assoc();
    $stmt->close();
}

$conn->close();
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
                        <a href="suppliers.php" class="nav-link active">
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
                <h1 class="page-title">Gestión de Proveedores</h1>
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
                    <h2 class="welcome-title"><i class="fas fa-truck"></i> Gestión de Proveedores</h2>
                    <p class="welcome-subtitle">Administra la información de tus proveedores de manera eficiente</p>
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

                <!-- Add Supplier Form -->
                <div class="form-container">
                    <h3 class="form-title">
                        <i class="fas fa-<?php echo $edit_supplier ? 'edit' : 'plus'; ?>"></i>
                        <?php echo $edit_supplier ? 'Editar Proveedor' : 'Agregar Nuevo Proveedor'; ?>
                    </h3>
                    <?php if ($edit_supplier): ?>
                        <a href="suppliers.php" class="btn btn-secondary" style="float: right; margin-top: -3rem;">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="<?php echo $edit_supplier ? 'edit' : 'add'; ?>">
                        <?php if ($edit_supplier): ?>
                            <input type="hidden" name="supplier_id" value="<?php echo $edit_supplier['supplier_id']; ?>">
                        <?php endif; ?>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Nombre del Proveedor *</label>
                                <input type="text" name="name" class="form-input" 
                                       value="<?php echo $edit_supplier ? htmlspecialchars($edit_supplier['name']) : ''; ?>" 
                                       placeholder="Ingrese el nombre completo" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Persona de Contacto</label>
                                <input type="text" name="contact_person" class="form-input" 
                                       value="<?php echo $edit_supplier ? htmlspecialchars($edit_supplier['contact_person']) : ''; ?>" 
                                       placeholder="Ingrese la persona de contacto">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="phone" class="form-input" 
                                       value="<?php echo $edit_supplier ? htmlspecialchars($edit_supplier['phone']) : ''; ?>" 
                                       placeholder="Ej: 0212-1234567">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-input" 
                                       value="<?php echo $edit_supplier ? htmlspecialchars($edit_supplier['email']) : ''; ?>" 
                                       placeholder="proveedor@ejemplo.com">
                            </div>
                            <div class="form-group full-width">
                                <label class="form-label">Dirección</label>
                                <textarea name="address" class="form-input" rows="3" 
                                          placeholder="Ingrese la dirección completa"><?php echo $edit_supplier ? htmlspecialchars($edit_supplier['address']) : ''; ?></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i>
                            <?php echo $edit_supplier ? 'Actualizar Proveedor' : 'Guardar Proveedor'; ?>
                        </button>
                    </form>
                </div>

                <!-- Suppliers Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">
                            <i class="fas fa-list"></i>
                            Lista de Proveedores
                            <span class="table-count">Total: <?php echo count($suppliers); ?> proveedores</span>
                        </h3>
                    </div>

                    <?php if (empty($suppliers)): ?>
                        <div style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                            <i class="fas fa-truck" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                            <p>No hay proveedores registrados aún.</p>
                            <p>Agrega tu primer proveedor usando el formulario de arriba.</p>
                        </div>
                    <?php else: ?>
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th># ID</th>
                                    <th><i class="fas fa-truck"></i> Nombre</th>
                                    <th><i class="fas fa-user"></i> Contacto</th>
                                    <th><i class="fas fa-phone"></i> Teléfono</th>
                                    <th><i class="fas fa-envelope"></i> Email</th>
                                    <th><i class="fas fa-map-marker-alt"></i> Dirección</th>
                                    <th><i class="fas fa-cogs"></i> Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($suppliers as $supplier): ?>
                                <tr>
                                    <td><?php echo $supplier['supplier_id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($supplier['name']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($supplier['contact_person'] ?: 'N/A'); ?></td>
                                    <td>
                                        <?php if ($supplier['phone']): ?>
                                            <a href="tel:<?php echo $supplier['phone']; ?>" class="badge badge-info">
                                                <?php echo htmlspecialchars($supplier['phone']); ?>
                                            </a>
                                        <?php else: ?>
                                            <span style="color: var(--text-secondary);">No especificado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($supplier['email']): ?>
                                            <a href="mailto:<?php echo $supplier['email']; ?>" class="badge badge-success">
                                                <?php echo htmlspecialchars($supplier['email']); ?>
                                            </a>
                                        <?php else: ?>
                                            <span style="color: var(--text-secondary);">No especificado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($supplier['address'] ?: 'No especificada'); ?></td>
                                    <td>
                                        <div style="display: flex; gap: 0.5rem;">
                                            <a href="suppliers.php?edit=<?php echo $supplier['supplier_id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('¿Estás seguro de que quieres eliminar este proveedor?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="supplier_id" value="<?php echo $supplier['supplier_id']; ?>">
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

