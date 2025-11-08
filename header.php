<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Facturación e Inventario</title>
    <style>
        /* Estilos generales para el header */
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
        
        .nav-item.dropdown:hover .dropdown-content {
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
                <h2>DISTRIBUCIONES UNICASA RIF: J-000000000-0</h2>
            </div>
        </div>
        <div class="header-right">
            <div class="user-info">
                <div class="username"><?php echo htmlspecialchars($_SESSION["username"]); ?></div>
                <div class="role"><?php echo ucfirst(htmlspecialchars($_SESSION["role"])); ?></div>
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
                    <a href="shop.php">Tienda</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a href="#" class="nav-link">⚙️ Procesos</a>
                <div class="dropdown-content">
                    <a href="register_purchases.php">Registrar Compras</a>
                    <a href="invoices.php">Facturación</a>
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
            <li class="nav-item">
                <a href="chat.php" class="nav-link">💬 Chat</a>
            </li>
        </ul>
    </nav>
</body>
</html>

