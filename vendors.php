<?php
$page_title = "Gestión de Vendedores";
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
                $vendor_id = trim($_POST["vendor_id"]); // Ahora vendor_id es la cédula
                $name = trim($_POST["name"]);
                $phone = trim($_POST["phone"]);
                $email = trim($_POST["email"]);

                if (empty($vendor_id)) {
                    $error = 'El número de cédula es obligatorio.';
                } else {
                    // Verificar si la cédula (vendor_id) ya existe
                    $stmt = $conn->prepare("SELECT vendor_id FROM vendors WHERE vendor_id = ?");
                    $stmt->bind_param("s", $vendor_id);
                    $stmt->execute();
                    $stmt->store_result();

                    if ($stmt->num_rows > 0) {
                        $error = 'Ya existe un vendedor con este número de cédula.';
                    } else {
                        // Si la cédula no existe, proceder a agregar el vendedor
                        if (empty($name)) {
                            $error = 'El nombre del vendedor es obligatorio.';
                        } else {
                            $stmt->close(); // Cerrar el statement anterior antes de crear uno nuevo
                            $stmt = $conn->prepare("INSERT INTO vendors (vendor_id, name, phone, email) VALUES (?, ?, ?, ?)");
                            $stmt->bind_param("ssss", $vendor_id, $name, $phone, $email);
                            
                            if ($stmt->execute()) {
                                $message = 'Vendedor agregado exitosamente.';
                            } else {
                                $error = 'Error al agregar el vendedor: ' . $stmt->error;
                            }
                        }
                    }
                    $stmt->close();
                }
                break;
                
            case 'edit':
                $original_vendor_id = trim($_POST["original_vendor_id"]); // El vendor_id original antes de la edición
                $new_vendor_id = trim($_POST["vendor_id"]); // El nuevo vendor_id (cédula)
                $name = trim($_POST["name"]);
                $phone = trim($_POST["phone"]);
                $email = trim($_POST["email"]);
                
                if (empty($new_vendor_id) || empty($name)) {
                    $error = 'El número de cédula y el nombre del vendedor son obligatorios.';
                } else {
                    // Verificar si la nueva cédula (new_vendor_id) ya existe para otro vendedor
                    $stmt = $conn->prepare("SELECT vendor_id FROM vendors WHERE vendor_id = ? AND vendor_id != ?");
                    $stmt->bind_param("ss", $new_vendor_id, $original_vendor_id);
                    $stmt->execute();
                    $stmt->store_result();

                    if ($stmt->num_rows > 0) {
                        $error = 'Ya existe otro vendedor con este número de cédula.';
                    } else {
                        $stmt->close(); // Cerrar el statement anterior
                        $stmt = $conn->prepare("UPDATE vendors SET vendor_id = ?, name = ?, phone = ?, email = ? WHERE vendor_id = ?");
                        $stmt->bind_param("sssss", $new_vendor_id, $name, $phone, $email, $original_vendor_id);
                        
                        if ($stmt->execute()) {
                            $message = 'Vendedor actualizado exitosamente.';
                        } else {
                            $error = 'Error al actualizar el vendedor: ' . $stmt->error;
                        }
                    }
                    $stmt->close();
                }
                break;
                
            case 'delete':
                $vendor_id = trim($_POST['vendor_id']); // Ahora vendor_id es la cédula
                
                $stmt = $conn->prepare("DELETE FROM vendors WHERE vendor_id = ?");
                $stmt->bind_param("s", $vendor_id);
                
                if ($stmt->execute()) {
                    $message = 'Vendedor eliminado exitosamente.';
                } else {
                    $error = 'Error al eliminar el vendedor: ' . $stmt->error;
                }
                $stmt->close();
                break;
        }
    }
}

// Get all vendors
$vendors = [];
$result = $conn->query("SELECT * FROM vendors ORDER BY name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $vendors[] = $row;
    }
}

// Get vendor for editing if requested
$edit_vendor = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM vendors WHERE vendor_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_vendor = $result->fetch_assoc();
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
                        <a href="suppliers.php" class="nav-link">
                            <i class="nav-icon fas fa-truck"></i>
                            <span>Proveedores</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="vendors.php" class="nav-link active">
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
                <h1 class="page-title">Gestión de Vendedores</h1>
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
                    <h2 class="welcome-title"><i class="fas fa-handshake"></i> Gestión de Vendedores</h2>
                    <p class="welcome-subtitle">Administra la información de tus vendedores de manera eficiente</p>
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

                <!-- Add Vendor Form -->
                <div class="form-container">
                    <h3 class="form-title">
                        <i class="fas fa-<?php echo $edit_vendor ? 'edit' : 'plus'; ?>"></i>
                        <?php echo $edit_vendor ? 'Editar Vendedor' : 'Agregar Nuevo Vendedor'; ?>
                    </h3>
                    <?php if ($edit_vendor): ?>
                        <a href="vendors.php" class="btn btn-secondary" style="float: right; margin-top: -3rem;">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="<?php echo $edit_vendor ? 'edit' : 'add'; ?>">
                        <?php if ($edit_vendor): ?>
                            <input type="hidden" name="original_vendor_id" value="<?php echo htmlspecialchars($edit_vendor["vendor_id"]); ?>">
                        <?php endif; ?>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Número de Cédula *</label>
                                <input type="text" name="vendor_id" class="form-input" 
                                       value="<?php echo $edit_vendor ? htmlspecialchars($edit_vendor["vendor_id"]) : ""; ?>" 
                                       placeholder="Ingrese el número de cédula" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nombre del Vendedor *</label>
                                <input type="text" name="name" class="form-input" 
                                       value="<?php echo $edit_vendor ? htmlspecialchars($edit_vendor['name']) : ''; ?>" 
                                       placeholder="Ingrese el nombre completo" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="phone" class="form-input" 
                                       value="<?php echo $edit_vendor ? htmlspecialchars($edit_vendor['phone']) : ''; ?>" 
                                       placeholder="Ej: 0212-1234567">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-input" 
                                       value="<?php echo $edit_vendor ? htmlspecialchars($edit_vendor['email']) : ''; ?>" 
                                       placeholder="vendedor@ejemplo.com">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i>
                            <?php echo $edit_vendor ? 'Actualizar Vendedor' : 'Guardar Vendedor'; ?>
                        </button>
                    </form>
                </div>

                <!-- Vendors Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">
                            <i class="fas fa-list"></i>
                            Lista de Vendedores
                            <span class="table-count">Total: <?php echo count($vendors); ?> vendedores</span>
                        </h3>
                    </div>

                    <?php if (empty($vendors)): ?>
                        <div style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                            <i class="fas fa-handshake" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                            <p>No hay vendedores registrados aún.</p>
                            <p>Agrega tu primer vendedor usando el formulario de arriba.</p>
                        </div>
                    <?php else: ?>
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th>Cédula</th>
                                    <th><i class="fas fa-user"></i> Nombre</th>
                                    <th><i class="fas fa-phone"></i> Teléfono</th>
                                    <th><i class="fas fa-envelope"></i> Email</th>
                                    <th><i class="fas fa-cogs"></i> Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($vendors as $vendor): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($vendor["vendor_id"]); ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($vendor['name']); ?></strong>
                                    </td>
                                    <td>
                                        <?php if ($vendor['phone']): ?>
                                            <a href="tel:<?php echo $vendor['phone']; ?>" class="badge badge-info">
                                                <?php echo htmlspecialchars($vendor['phone']); ?>
                                            </a>
                                        <?php else: ?>
                                            <span style="color: var(--text-secondary);">No especificado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($vendor['email']): ?>
                                            <a href="mailto:<?php echo $vendor['email']; ?>" class="badge badge-success">
                                                <?php echo htmlspecialchars($vendor['email']); ?>
                                            </a>
                                        <?php else: ?>
                                            <span style="color: var(--text-secondary);">No especificado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 0.5rem;">
                                            <a href="vendors.php?edit=<?php echo $vendor['vendor_id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('¿Estás seguro de que quieres eliminar este vendedor?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="vendor_id" value="<?php echo $vendor['vendor_id']; ?>">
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

