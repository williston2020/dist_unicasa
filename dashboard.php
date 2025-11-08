<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Sistema de Facturación</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #667eea;
            --primary-dark: #5a67d8;
            --secondary-color: #764ba2;
            --accent-color: #f093fb;
            --success-color: #48bb78;
            --warning-color: #ed8936;
            --error-color: #f56565;
            --info-color: #4299e1;
            --dark-bg: #1a202c;
            --dark-surface: #2d3748;
            --light-bg: #f7fafc;
            --light-surface: #ffffff;
            --text-primary: #2d3748;
            --text-secondary: #718096;
            --border-color: #e2e8f0;
            --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: var(--text-primary);
            line-height: 1.6;
        }

        .dashboard-container {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .sidebar {
            background: var(--light-surface);
            box-shadow: var(--shadow-lg);
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .company-info h1 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .company-info h2 {
            font-size: 0.875rem;
            opacity: 0.9;
            font-weight: 400;
        }

        .version-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            margin-top: 0.5rem;
            backdrop-filter: blur(10px);
        }

        .nav-menu {
            padding: 1rem 0;
        }

        .nav-section {
            margin-bottom: 2rem;
        }

        .nav-section-title {
            padding: 0 1.5rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-secondary);
        }

        .nav-item {
            margin: 0.25rem 1rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: var(--text-primary);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .nav-link:hover {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            transform: translateX(4px);
            box-shadow: var(--shadow-md);
        }

        .nav-link.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: var(--shadow-md);
        }

        .nav-icon {
            width: 20px;
            text-align: center;
        }

        .main-content {
            background: var(--light-bg);
            overflow-y: auto;
        }

        .top-bar {
            background: var(--light-surface);
            padding: 1rem 2rem;
            box-shadow: var(--shadow-sm);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            box-shadow: var(--shadow-md);
        }

        .user-info {
            text-align: right;
        }

        .username {
            font-weight: 600;
            color: var(--text-primary);
        }

        .user-role {
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .logout-btn {
            background: var(--error-color);
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
            box-shadow: var(--shadow-sm);
        }

        .logout-btn:hover {
            background: #e53e3e;
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .content-area {
            padding: 2rem;
        }

        .welcome-section {
            background: var(--light-surface);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            border: 1px solid rgba(102, 126, 234, 0.2);
        }

        .welcome-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .welcome-subtitle {
            color: var(--text-secondary);
            font-size: 1.125rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--light-surface);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            box-shadow: var(--shadow-md);
        }

        .stat-icon.products { background: linear-gradient(135deg, #667eea, #764ba2); }
        .stat-icon.clients { background: linear-gradient(135deg, #f093fb, #f5576c); }
        .stat-icon.suppliers { background: linear-gradient(135deg, #4facfe, #00f2fe); }
        .stat-icon.invoices { background: linear-gradient(135deg, #43e97b, #38f9d7); }
        .stat-icon.vendors { background: linear-gradient(135deg, #fa709a, #fee140); }
        .stat-icon.users { background: linear-gradient(135deg, #a8edea, #fed6e3); }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .stat-label {
            color: var(--text-secondary);
            font-weight: 500;
        }

        .quick-actions {
            background: var(--light-surface);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--text-primary);
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 1.5rem;
            background: var(--light-surface);
            border: 2px solid var(--border-color);
            border-radius: 12px;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-sm);
        }

        .action-btn:hover {
            border-color: var(--primary-color);
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .action-icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                position: fixed;
                left: -280px;
                top: 0;
                height: 100vh;
                z-index: 1000;
            }
            
            .sidebar.open {
                left: 0;
            }
            
            .content-area {
                padding: 1rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--text-primary);
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .slide-in {
            animation: slideIn 0.4s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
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
                        <h3>RIF-10146841-7</h3>
                        <h4>Soporte +584147241307 Rivero Williston</h4>
                        <h5>WILLISTONR@GMAIL.COM</h5>
                        <span class="version-badge">Versión 1.0</span>
                    </div>
                </div>
            </div>

            <nav class="nav-menu">
                <div class="nav-section">
                    <div class="nav-section-title">Principal</div>
                    <div class="nav-item">
                        <a href="dashboard.php" class="nav-link active">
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
                    <div class="nav-section-title">Reportes</div>
                    <div class="nav-item">
                        <a href="reports.php" class="nav-link">
                            <i class="nav-icon fas fa-chart-line"></i>
                            <span>Reportes</span>
                        </a>
                    </div>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Configuración</div>
                    <div class="nav-item">
                        <a href="settings.php" class="nav-link">
                            <i class="nav-icon fas fa-cog"></i>
                            <span>Ajustes</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="users.php" class="nav-link">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <span>Usuarios</span>
                        </a>
                    </div>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Ayuda</div>
                    <div class="nav-item">
                        <a href="help.php" class="nav-link">
                            <i class="nav-icon fas fa-question-circle"></i>
                            <span>Ayuda</span>
                        </a>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-bar">
                <button class="mobile-menu-btn" aria-label="Abrir menú">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">Panel de Control</h1>
                <div class="user-menu">
                    <div class="user-info">
                        <span class="username">admin</span>
                        <span class="user-role">Administrador</span>
                    </div>
                    <div class="user-avatar">A</div>
                    <a href="logout.php" class="logout-btn">Salir</a>
                </div>
            </header>

            <div class="content-area">
                <div class="welcome-section fade-in">
                    <h1 class="welcome-title">¡Bienvenido !</h1>
                    <p class="welcome-subtitle">
                        Hola <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>, 
                        aquí tienes un resumen de tu sistema de facturación e inventario.
                    </p>
                </div>

                <div class="stats-grid fade-in">
                    <?php
                    $conn = getConnection();
                    
                    // Get statistics
                    $stats = [
                        'products' => $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'],
                        'clients' => $conn->query("SELECT COUNT(*) as total FROM clients")->fetch_assoc()['total'],
                        'suppliers' => $conn->query("SELECT COUNT(*) as total FROM suppliers")->fetch_assoc()['total'],
                        'invoices' => $conn->query("SELECT COUNT(*) as total FROM invoices")->fetch_assoc()['total'],
                        'vendors' => $conn->query("SELECT COUNT(*) as total FROM vendors")->fetch_assoc()['total']
                    ];
                    
                    if (isAdmin()) {
                        $stats['users'] = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
                    }
                    
                    $conn->close();
                    ?>
                    
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon products">
                                <i class="fas fa-box"></i>
                            </div>
                        </div>
                        <div class="stat-value"><?php echo $stats['products']; ?></div>
                        <div class="stat-label">Productos Registrados</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon clients">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <div class="stat-value"><?php echo $stats['clients']; ?></div>
                        <div class="stat-label">Clientes Activos</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon suppliers">
                                <i class="fas fa-truck"></i>
                            </div>
                        </div>
                        <div class="stat-value"><?php echo $stats['suppliers']; ?></div>
                        <div class="stat-label">Proveedores</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon invoices">
                                <i class="fas fa-file-invoice"></i>
                            </div>
                        </div>
                        <div class="stat-value"><?php echo $stats['invoices']; ?></div>
                        <div class="stat-label">Facturas Emitidas</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon vendors">
                                <i class="fas fa-user-tie"></i>
                            </div>
                        </div>
                        <div class="stat-value"><?php echo $stats['vendors']; ?></div>
                        <div class="stat-label">Vendedores</div>
                    </div>

                    <?php if (isAdmin()): ?>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon users">
                                <i class="fas fa-user-cog"></i>
                            </div>
                        </div>
                        <div class="stat-value"><?php echo $stats['users']; ?></div>
                        <div class="stat-label">Usuarios del Sistema</div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="quick-actions fade-in">
                    <h2 class="section-title">Acciones Rápidas</h2>
                    <div class="actions-grid">
                        <a href="invoices.php?action=add" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-plus-circle"></i>
                            </div>
                            <span>Nueva Factura</span>
                        </a>
                        <a href="products.php?action=add" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-box-open"></i>
                            </div>
                            <span>Agregar Producto</span>
                        </a>
                        <a href="clients.php?action=add" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <span>Nuevo Cliente</span>
                        </a>
                        <?php if (isAdmin()): ?>
                        <a href="users.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-users-cog"></i>
                            </div>
                            <span>Usuarios</span>
                        </a>
                        <?php endif; ?>
                        <a href="reports.php?type=sales" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <span>Ver Reportes</span>
                        </a>
                        <a href="register_purchases.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <span>Registrar Compras</span>
                        </a>                        
                        <a href="cash_reconciliation.php" class="action-btn">
                            <span class="action-icon"><i class="fas fa-cash-register"></i></span>
                            Cuadre de Caja
                        </a>                       <a href="invoices.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-file-invoice"></i>
                            </div>
                            <span>Facturacion</span>
                        </a>
                        <a href="cancel_invoice.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <span>Anulacion de Factura</span>
                        </a>
                        <a href="reprint_invoice.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-print"></i>
                            </div>
                            <span>Reimprimir Factura</span>
                        </a>
                        <a href="delivery_note.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-truck"></i>
                            </div>
                            <span>Nota de Entrega</span>
                        </a>
                        <a href="cancel_delivery_note.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-times"></i>
                            </div>
                            <span>Anulacion de Nota de Entrega</span>
                        </a>
                        <a href="withdrawal_self_consumption.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-exchange-alt"></i>
                            </div>
                            <span>Retiro y Auto-Consumo</span>
                        </a>
                        <a href="product_movement.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-arrows-alt-h"></i>
                            </div>
                            <span>Movimiento de Productos</span>
                        </a>
                        <a href="register_cash_deposit.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <span>Registrar Deposito en Efectivo</span>
                        </a>
                        <a href="client_supplier_types.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-users-cog"></i>
                            </div>
                            <span>Tipos de clientes | proveedores</span>
                        </a>
                        <a href="banks.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-bank"></i>
                            </div>
                            <span>Bancos</span>
                        </a>
                        <a href="brands.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-tag"></i>
                            </div>
                            <span>Marcas</span>
                        </a>
                        <a href="models.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-cube"></i>
                            </div>
                            <span>Modelos</span>
                        </a>
                        <a href="taxes.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-calculator"></i>
                            </div>
                            <span>Impuesto</span>
                        </a>
                        <a href="units_of_measure.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-balance-scale"></i>
                            </div>
                            <span>Unidades de Medida</span>
                        </a>
                        <a href="inventory.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-boxes"></i>
                            </div>
                            <span>Inventario</span>
                        </a>
                        <a href="services.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-concierge-bell"></i>
                            </div>
                            <span>Servicios</span>
                        </a>
                        <a href="price_query.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-search-dollar"></i>
                            </div>
                            <span>Consulta de Precio</span>
                        </a>
                        <a href="cash_reconciliation.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-cash-register"></i>
                            </div>
                            <span>Cuadre de Caja</span>
                        </a>
                        <a href="list_clients_suppliers_vendors.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <span>Listado de Clientes, Proveedores o Vendedores</span>
                        </a>
                        <a href="low_stock.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <span>Mercancía con Existencia Baja</span>
                        </a>
                        <a href="list_purchases.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-list-alt"></i>
                            </div>
                            <span>Listado de Compras</span>
                        </a>
                        <a href="sales_book.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <span>Libro de Ventas</span>
                        </a>
                        <a href="purchases_book.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <span>Libro de Compras</span>
                        </a>
                        <a href="monthly_inventory_book.php" class="action-btn">
                            <div class="action-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <span>Libro de Inventario Mensual</span>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
            const sidebar = document.querySelector('.sidebar');

            if (mobileMenuBtn) {
                mobileMenuBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('open');
                });
            }

            // Highlight active nav link
            const currentPath = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('.nav-link');

            navLinks.forEach(link => {
                const linkPath = link.getAttribute('href').split('/').pop();
                if (currentPath === linkPath) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>

