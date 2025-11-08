<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $company_name = $_POST['company_name'] ?? '';
    $company_rif = $_POST['company_rif'] ?? '';
    $company_address = $_POST['company_address'] ?? '';
    $company_phone = $_POST['company_phone'] ?? '';
    $company_email = $_POST['company_email'] ?? '';
    
    if (empty($company_name) || empty($company_rif)) {
        $error = 'Por favor, complete los campos obligatorios.';
    } else {
        $conn = getConnection();
        
        try {
            // Verificar si ya existe configuración
            $check_stmt = $conn->prepare("SELECT id FROM company_settings LIMIT 1");
            $check_stmt->execute();
            $result = $check_stmt->get_result();
            
            if ($result->num_rows > 0) {
                // Actualizar configuración existente
                $stmt = $conn->prepare("UPDATE company_settings SET company_name = ?, company_rif = ?, company_address = ?, company_phone = ?, company_email = ?, updated_at = NOW() WHERE id = (SELECT id FROM (SELECT id FROM company_settings LIMIT 1) as temp)");
                $stmt->bind_param("sssss", $company_name, $company_rif, $company_address, $company_phone, $company_email);
            } else {
                // Insertar nueva configuración
                $stmt = $conn->prepare("INSERT INTO company_settings (company_name, company_rif, company_address, company_phone, company_email, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
                $stmt->bind_param("sssss", $company_name, $company_rif, $company_address, $company_phone, $company_email);
            }
            
            $stmt->execute();
            $message = 'Configuración guardada exitosamente.';
            
        } catch (Exception $e) {
            $error = 'Error al guardar la configuración: ' . $e->getMessage();
        }
        
        $stmt->close();
        $conn->close();
    }
}

// Obtener configuración actual
$conn = getConnection();
$settings = [];
$result = $conn->query("SELECT * FROM company_settings LIMIT 1");
if ($result && $result->num_rows > 0) {
    $settings = $result->fetch_assoc();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración - Sistema de Facturación</title>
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
                <div class="nav-section">
                    <div class="nav-section-title">Configuración</div>
                    <div class="nav-item">
                        <a href="settings.php" class="nav-link active">
                            <i class="nav-icon fas fa-cog"></i>
                            <span>Configuración</span>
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
                <h1 class="page-title">Configuración del Sistema</h1>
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
                    <h2 class="welcome-title"><i class="fas fa-cog"></i> Configuración del Sistema</h2>
                    <p class="welcome-subtitle">Administra la configuración general de tu empresa</p>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3>Configuración de la Empresa</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
                        <?php endif; ?>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="company_name">Nombre de la Empresa <span class="required">*</span>:</label>
                                <input type="text" name="company_name" id="company_name" value="<?php echo htmlspecialchars($settings['company_name'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="company_rif">RIF <span class="required">*</span>:</label>
                                <input type="text" name="company_rif" id="company_rif" value="<?php echo htmlspecialchars($settings['company_rif'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="company_address">Dirección:</label>
                                <textarea name="company_address" id="company_address" rows="3"><?php echo htmlspecialchars($settings['company_address'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="company_phone">Teléfono:</label>
                                <input type="text" name="company_phone" id="company_phone" value="<?php echo htmlspecialchars($settings['company_phone'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="company_email">Email:</label>
                                <input type="email" name="company_email" id="company_email" value="<?php echo htmlspecialchars($settings['company_email'] ?? ''); ?>">
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Guardar Configuración</button>
                        </form>
                    </div>
                </div>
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

