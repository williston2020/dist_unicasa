<?php
require_once 'auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Sistema de Facturación</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        
        .header {
            background-color: #2E7D32;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header-left {
            display: flex;
            align-items: center;
        }
        
        .logo {
            width: 50px;
            height: 50px;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .header-text h1 {
            font-size: 20px;
            margin-bottom: 2px;
        }
        
        .header-text h2 {
            font-size: 14px;
            font-weight: normal;
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-info {
            text-align: right;
        }
        
        .user-info .username {
            font-weight: bold;
        }
        
        .user-info .role {
            font-size: 12px;
            opacity: 0.8;
        }
        
        .logout-btn {
            background-color: #f44336;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .logout-btn:hover {
            background-color: #d32f2f;
        }
        
        .navbar {
            background-color: #4CAF50;
            padding: 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .nav-item {
            position: relative;
        }
        
        .nav-link {
            display: block;
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .nav-link:hover {
            background-color: #45a049;
        }
        
        .dropdown {
            position: relative;
        }
        
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 200px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            top: 100%;
            left: 0;
        }
        
        .dropdown:hover .dropdown-content {
            display: block;
        }
        
        .dropdown-content a {
            color: #333;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }
        
        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }
        
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }
        
        .welcome-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            text-align: center;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card h3 {
            color: #4CAF50;
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .stat-card p {
            color: #666;
            font-size: 16px;
        }
        
        .quick-actions {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .quick-actions h2 {
            margin-bottom: 20px;
            color: #333;
        }
        
        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .action-btn {
            background-color: #4CAF50;
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            transition: background-color 0.3s;
        }
        
        .action-btn:hover {
            background-color: #45a049;
        }
        
        .action-btn.secondary {
            background-color: #2196F3;
        }
        
        .action-btn.secondary:hover {
            background-color: #1976D2;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .alert-error {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ef5350;
        }
        
        .alert-success {
            background-color: #e8f5e8;
            color: #2e7d32;
            border: 1px solid #4caf50;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="logo">
                <img src="WhatsAppImage2025-08-10at9.23.22AM(1).jpeg" alt="Agua Pura Logo">
            </div>
            <div class="header-text">
                <h1>SOFTWARE ADMINISTRATIVO</h1>
                <h2>DISTRIBUCIONES UNICASA RIF: V-101468417</h2>
                <h3>Versión 1.0</h3>
            </div>
        </div>
        <div class="header-right">
            <div class="user-info">
                <div class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                <div class="role"><?php echo ucfirst(htmlspecialchars($_SESSION['role'])); ?></div>
            </div>
            <a href="?logout=1" class="logout-btn">Cerrar Sesión</a>
        </div>
    </div>
    
    <nav class="navbar">
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link">🏠 Inicio</a>
            </li>
            <li class="nav-item dropdown">
                <a href="#" class="nav-link">👥 Usuarios</a>
                <div class="dropdown-content">
                    <?php if (isAdmin()): ?>
                        <a href="users.php">Gestionar Usuarios</a>
                        <a href="users.php?action=add">Agregar Usuario</a>
                    <?php else: ?>
                        <a href="profile.php">Mi Perfil</a>
                    <?php endif; ?>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a href="#" class="nav-link">📦 Maestros</a>
                <div class="dropdown-content">
                    <a href="clients.php">Clientes</a>
                    <a href="suppliers.php">Proveedores</a>
                    <a href="vendors.php">Vendedores</a>
                    <a href="products.php">Productos</a>

                </div>
            </li>
            <li class="nav-item dropdown">
                <a href="#" class="nav-link">⚙️ Procesos</a>
                <div class="dropdown-content">
                    <a href="register_purchases.php">Registrar Compras</a>
                    <a href="invoices.php">Registrar Ventas</a>
                    <a href="cancel_invoice.php">Anulación de Factura</a>
                    <a href="reprint_invoice.php">Re-imprimir Factura</a>
                    <a href="delivery_note.php">Nota de Entrega</a>
                    <a href="cancel_delivery_note.php">Anulación de Nota de Entrega</a>
                    <a href="withdrawal_self_consumption.php">Retiro y Auto-Consumo</a>
                    <a href="product_movement.php">Movimiento de Productos</a>
                    <a href="register_cash_deposit.php">Registrar Depósito en Efectivo</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a href="#" class="nav-link">🔧 Mantenimiento</a>
                <div class="dropdown-content">
                    <a href="backup.php">Respaldo</a>
                    <a href="settings.php">Configuración</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a href="#" class="nav-link">📊 Reportes</a>
                <div class="dropdown-content">
                    <a href="reports.php?type=sales">Ventas</a>
                    <a href="reports.php?type=inventory">Inventario</a>
                    <a href="reports.php?type=clients">Clientes</a>
                </div>
            </li>

        </ul>
    </nav>
    
    <div class="container">
        <?php if (isset($_GET['error']) && $_GET['error'] == 'access_denied'): ?>
            <div class="alert alert-error">
                No tienes permisos para acceder a esa sección.
            </div>
        <?php endif; ?>
        
        <div class="welcome-card">
            <h1>Bienvenido al Sistema de Facturación e Inventario</h1>
            <p>Hola <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>, 
            has iniciado sesión como <strong><?php echo ucfirst(htmlspecialchars($_SESSION['role'])); ?></strong></p>
        </div>
        
        <div class="stats-grid">
            <?php
            $conn = getConnection();
            
            // Get total products
            $result = $conn->query("SELECT COUNT(*) as total FROM products");
            $totalProducts = $result->fetch_assoc()['total'];
            
            // Get total clients
            $result = $conn->query("SELECT COUNT(*) as total FROM clients");
            $totalClients = $result->fetch_assoc()['total'];
            
            // Get total suppliers
            $result = $conn->query("SELECT COUNT(*) as total FROM suppliers");
            $totalSuppliers = $result->fetch_assoc()['total'];
            
            // Get total vendors
            $result = $conn->query("SELECT COUNT(*) as total FROM vendors");
            $totalVendors = $result->fetch_assoc()['total'];
            
            // Get total invoices
            $result = $conn->query("SELECT COUNT(*) as total FROM invoices");
            $totalInvoices = $result->fetch_assoc()['total'];
            
            // Get total orders
            $result = $conn->query("SELECT COUNT(*) as total FROM orders");
            $totalOrders = $result->fetch_assoc()['total'];
            
            // Get total users (only for admin)
            if (isAdmin()) {
                $result = $conn->query("SELECT COUNT(*) as total FROM users");
                $totalUsers = $result->fetch_assoc()['total'];
            }
            
            $conn->close();
            ?>
            
            <div class="stat-card">
                <h3><?php echo $totalProducts; ?></h3>
                <p>Productos Registrados</p>
            </div>
            
            <div class="stat-card">
                <h3><?php echo $totalClients; ?></h3>
                <p>Clientes Registrados</p>
            </div>
            
            <div class="stat-card">
                <h3><?php echo $totalSuppliers; ?></h3>
                <p>Proveedores Registrados</p>
            </div>
            
            <div class="stat-card">
                <h3><?php echo $totalVendors; ?></h3>
                <p>Vendedores Registrados</p>
            </div>
            
            <div class="stat-card">
                <h3><?php echo $totalInvoices; ?></h3>
                <p>Facturas Emitidas</p>
            </div>
            
            <div class="stat-card">
                <h3><?php echo $totalOrders; ?></h3>
                <p>Pedidos de Tienda</p>
            </div>
            
            <?php if (isAdmin()): ?>
            <div class="stat-card">
                <h3><?php echo $totalUsers; ?></h3>
                <p>Usuarios del Sistema</p>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="quick-actions">
            <h2>Acciones Rápidas</h2>
            <div class="action-buttons">
                <a href="invoices.php?action=add" class="action-btn">Nueva Factura</a>

                <a href="products.php?action=add" class="action-btn">Agregar Producto</a>
                <a href="clients.php?action=add" class="action-btn secondary">Agregar Cliente</a>
                <a href="suppliers.php" class="action-btn secondary">Gestionar Proveedores</a>
                <a href="vendors.php" class="action-btn secondary">Gestionar Vendedores</a>
                <?php if (isAdmin()): ?>
                    <a href="users.php?action=add" class="action-btn secondary">Agregar Usuario</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>



<script>
    document.addEventListener('DOMContentLoaded', function() {
        var dropdowns = document.querySelectorAll(".nav-item.dropdown");

        dropdowns.forEach(function(dropdown) {
            var dropdownLink = dropdown.querySelector(".nav-link");
            var dropdownContent = dropdown.querySelector(".dropdown-content");

            dropdownLink.addEventListener("click", function(event) {
                event.preventDefault();
                dropdownContent.style.display = dropdownContent.style.display === "block" ? "none" : "block";
            });
        });

        window.addEventListener("click", function(event) {
            dropdowns.forEach(function(dropdown) {
                var dropdownLink = dropdown.querySelector(".nav-link");
                var dropdownContent = dropdown.querySelector(".dropdown-content");
                if (!event.target.matches(".nav-item.dropdown .nav-link") && !dropdown.contains(event.target)) {
                    if (dropdownContent.style.display === "block") {
                        dropdownContent.style.display = "none";
                    }
                }
            });
        });
    });
</script>


