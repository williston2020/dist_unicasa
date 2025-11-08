<?php
$page_title = "Gestión de Clientes";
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
                $address = trim($_POST['address']);
                $phone = trim($_POST['phone']);
                $email = trim($_POST['email']);
                
                if (empty($name)) {
                    $error = 'El nombre del cliente es obligatorio.';
                } else {
                    $stmt = $conn->prepare("INSERT INTO clients (name, address, phone, email) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("ssss", $name, $address, $phone, $email);
                    
                    if ($stmt->execute()) {
                        $message = 'Cliente agregado exitosamente.';
                    } else {
                        $error = 'Error al agregar el cliente.';
                    }
                    $stmt->close();
                }
                break;
                
            case 'edit':
                $client_id = (int)$_POST['client_id'];
                $name = trim($_POST['name']);
                $address = trim($_POST['address']);
                $phone = trim($_POST['phone']);
                $email = trim($_POST['email']);
                
                if (empty($name)) {
                    $error = 'El nombre del cliente es obligatorio.';
                } else {
                    $stmt = $conn->prepare("UPDATE clients SET name = ?, address = ?, phone = ?, email = ? WHERE client_id = ?");
                    $stmt->bind_param("ssssi", $name, $address, $phone, $email, $client_id);
                    
                    if ($stmt->execute()) {
                        $message = 'Cliente actualizado exitosamente.';
                    } else {
                        $error = 'Error al actualizar el cliente.';
                    }
                    $stmt->close();
                }
                break;
                
            case 'delete':
                $client_id = (int)$_POST['client_id'];
                $stmt = $conn->prepare("DELETE FROM clients WHERE client_id = ?");
                $stmt->bind_param("i", $client_id);
                
                if ($stmt->execute()) {
                    $message = 'Cliente eliminado exitosamente.';
                } else {
                    $error = 'Error al eliminar el cliente.';
                }
                $stmt->close();
                break;
        }
    }
}

// Get clients
$clients = [];
$result = $conn->query("SELECT * FROM clients ORDER BY name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $clients[] = $row;
    }
}

// Get client for editing
$edit_client = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM clients WHERE client_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_client = $result->fetch_assoc();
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
                        <a href="clients.php" class="nav-link active">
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
                        <a href="purchases.php" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <span>Compras</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="delivery_notes.php" class="nav-link">
                            <i class="nav-icon fas fa-shipping-fast"></i>
                            <span>Entregas</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="movements.php" class="nav-link">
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
                <h1 class="page-title">Gestión de Clientes</h1>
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
                    <h2 class="welcome-title"><i class="fas fa-users"></i> Gestión de Clientes</h2>
                    <p class="welcome-subtitle">Administra la información de tus clientes de manera eficiente</p>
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

                <!-- Add Client Form -->
                <div class="form-container">
                    <h3 class="form-title">
                        <i class="fas fa-<?php echo $edit_client ? 'edit' : 'plus'; ?>"></i>
                        <?php echo $edit_client ? 'Editar Cliente' : 'Agregar Nuevo Cliente'; ?>
                    </h3>
                    <?php if ($edit_client): ?>
                        <a href="clients.php" class="btn btn-secondary" style="float: right; margin-top: -3rem;">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="<?php echo $edit_client ? 'edit' : 'add'; ?>">
                        <?php if ($edit_client): ?>
                            <input type="hidden" name="client_id" value="<?php echo $edit_client['client_id']; ?>">
                        <?php endif; ?>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Nombre del Cliente *</label>
                                <input type="text" name="name" class="form-input" 
                                       value="<?php echo $edit_client ? htmlspecialchars($edit_client['name']) : ''; ?>" 
                                       placeholder="Ingrese el nombre completo" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Dirección</label>
                                <input type="text" name="address" class="form-input" 
                                       value="<?php echo $edit_client ? htmlspecialchars($edit_client['address']) : ''; ?>" 
                                       placeholder="Ingrese la dirección completa">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="phone" class="form-input" 
                                       value="<?php echo $edit_client ? htmlspecialchars($edit_client['phone']) : ''; ?>" 
                                       placeholder="Ej: 0212-1234567">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-input" 
                                       value="<?php echo $edit_client ? htmlspecialchars($edit_client['email']) : ''; ?>" 
                                       placeholder="cliente@ejemplo.com">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i>
                            <?php echo $edit_client ? 'Actualizar Cliente' : 'Guardar Cliente'; ?>
                        </button>
                    </form>
                </div>

                <!-- Clients Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">
                            <i class="fas fa-list"></i>
                            Lista de Clientes
                            <span class="table-count">Total: <?php echo count($clients); ?> clientes</span>
                        </h3>
                    </div>

                    <?php if (empty($clients)): ?>
                        <div style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                            <i class="fas fa-users" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                            <p>No hay clientes registrados aún.</p>
                            <p>Agrega tu primer cliente usando el formulario de arriba.</p>
                        </div>
                    <?php else: ?>
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th># ID</th>
                                    <th><i class="fas fa-user"></i> Nombre</th>
                                    <th><i class="fas fa-map-marker-alt"></i> Dirección</th>
                                    <th><i class="fas fa-phone"></i> Teléfono</th>
                                    <th><i class="fas fa-envelope"></i> Email</th>
                                    <th><i class="fas fa-cogs"></i> Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($clients as $client): ?>
                                <tr>
                                    <td><?php echo $client['client_id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($client['name']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($client['address'] ?: 'No especificada'); ?></td>
                                    <td>
                                        <?php if ($client['phone']): ?>
                                            <a href="tel:<?php echo $client['phone']; ?>" class="badge badge-info">
                                                <?php echo htmlspecialchars($client['phone']); ?>
                                            </a>
                                        <?php else: ?>
                                            <span style="color: var(--text-secondary);">No especificado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($client['email']): ?>
                                            <a href="mailto:<?php echo $client['email']; ?>" class="badge badge-success">
                                                <?php echo htmlspecialchars($client['email']); ?>
                                            </a>
                                        <?php else: ?>
                                            <span style="color: var(--text-secondary);">No especificado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 0.5rem;">
                                            <a href="clients.php?edit=<?php echo $client['client_id']; ?>" 
                                               class="btn btn-primary" style="padding: 0.5rem;">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('¿Estás seguro de que quieres eliminar este cliente?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="client_id" value="<?php echo $client['client_id']; ?>">
                                                <button type="submit" class="btn btn-danger" style="padding: 0.5rem;">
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

<style>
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

            </div>
        </main>
    </div>

    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu-btn').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('open');
        });
    </script>
</body>
</html>

