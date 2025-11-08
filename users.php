<?php
$page_title = "Gestión de Usuarios";
require_once 'auth.php';
require_once 'config.php';
requireAdmin(); // Only admin can manage users

$conn = getConnection();
$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $username = trim($_POST['username']);
                $password = $_POST['password'];
                $role_id = (int)$_POST['role_id'];
                
                if (empty($username) || empty($password)) {
                    $error = 'Todos los campos son obligatorios.';
                } else {
                    // Check if username already exists
                    $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
                    $stmt->bind_param("s", $username);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0) {
                        $error = 'El nombre de usuario ya existe.';
                    } else {
                        // Insert new user
                        $hashedPassword = md5($password);
                        $stmt = $conn->prepare("INSERT INTO users (username, password, role_id) VALUES (?, ?, ?)");
                        $stmt->bind_param("ssi", $username, $hashedPassword, $role_id);
                        
                        if ($stmt->execute()) {
                            $message = 'Usuario agregado exitosamente.';
                        } else {
                            $error = 'Error al agregar el usuario.';
                        }
                    }
                    $stmt->close();
                }
                break;
                
            case 'edit':
                $user_id = (int)$_POST['user_id'];
                $username = trim($_POST['username']);
                $role_id = (int)$_POST['role_id'];
                $password = $_POST['password'];
                
                if (empty($username)) {
                    $error = 'El nombre de usuario es obligatorio.';
                } else {
                    if (!empty($password)) {
                        // Update with new password
                        $hashedPassword = md5($password);
                        $stmt = $conn->prepare("UPDATE users SET username = ?, password = ?, role_id = ? WHERE user_id = ?");
                        $stmt->bind_param("ssii", $username, $hashedPassword, $role_id, $user_id);
                    } else {
                        // Update without changing password
                        $stmt = $conn->prepare("UPDATE users SET username = ?, role_id = ? WHERE user_id = ?");
                        $stmt->bind_param("sii", $username, $role_id, $user_id);
                    }
                    
                    if ($stmt->execute()) {
                        $message = 'Usuario actualizado exitosamente.';
                    } else {
                        $error = 'Error al actualizar el usuario.';
                    }
                    $stmt->close();
                }
                break;
                
            case 'delete':
                $user_id = (int)$_POST['user_id'];
                
                // Don't allow deleting current user
                if ($user_id == $_SESSION['user_id']) {
                    $error = 'No puedes eliminar tu propio usuario.';
                } else {
                    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
                    $stmt->bind_param("i", $user_id);
                    
                    if ($stmt->execute()) {
                        $message = 'Usuario eliminado exitosamente.';
                    } else {
                        $error = 'Error al eliminar el usuario.';
                    }
                    $stmt->close();
                }
                break;
        }
    }
}

// Get all users
$users_query = "SELECT u.user_id, u.username, r.role_name, u.created_at 
                FROM users u 
                JOIN roles r ON u.role_id = r.role_id 
                ORDER BY u.created_at DESC";
$users_result = $conn->query($users_query);

// Get all roles
$roles_query = "SELECT role_id, role_name FROM roles ORDER BY role_name";
$roles_result = $conn->query($roles_query);
$roles = [];
while ($role = $roles_result->fetch_assoc()) {
    $roles[] = $role;
}

// Get user for editing if requested
$edit_user = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT user_id, username, role_id FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_user = $result->fetch_assoc();
    $stmt->close();
}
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
                    <div class="nav-section-title">Administración</div>
                    <div class="nav-item">
                        <a href="users.php" class="nav-link active">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <span>Usuarios</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="settings.php" class="nav-link">
                            <i class="nav-icon fas fa-cogs"></i>
                            <span>Configuración</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="backup.php" class="nav-link">
                            <i class="nav-icon fas fa-database"></i>
                            <span>Respaldo</span>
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
                <h1 class="page-title">Gestión de Usuarios</h1>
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
                    <h2 class="welcome-title"><i class="fas fa-users-cog"></i> Gestión de Usuarios</h2>
                    <p class="welcome-subtitle">Administra los usuarios del sistema y sus roles</p>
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

                <!-- Add/Edit User Form -->
                <div class="form-container">
                    <h3 class="form-title">
                        <i class="fas fa-<?php echo $edit_user ? 'edit' : 'plus'; ?>"></i>
                        <?php echo $edit_user ? 'Editar Usuario' : 'Agregar Nuevo Usuario'; ?>
                    </h3>
                    <?php if ($edit_user): ?>
                        <a href="users.php" class="btn btn-secondary" style="float: right; margin-top: -3rem;">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="<?php echo $edit_user ? 'edit' : 'add'; ?>">
                        <?php if ($edit_user): ?>
                            <input type="hidden" name="user_id" value="<?php echo $edit_user['user_id']; ?>">
                        <?php endif; ?>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Nombre de Usuario *</label>
                                <input type="text" name="username" class="form-input" 
                                       value="<?php echo $edit_user ? htmlspecialchars($edit_user['username']) : ''; ?>" 
                                       placeholder="Ingrese el nombre de usuario" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Rol *</label>
                                <select name="role_id" class="form-input" required>
                                    <option value="">Seleccionar rol...</option>
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?php echo $role['role_id']; ?>" 
                                                <?php echo ($edit_user && $edit_user['role_id'] == $role['role_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($role['role_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Contraseña <?php echo $edit_user ? '(dejar en blanco para no cambiar)' : '*'; ?></label>
                                <input type="password" name="password" class="form-input" 
                                       placeholder="Ingrese la contraseña" <?php echo $edit_user ? '' : 'required'; ?>>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i>
                            <?php echo $edit_user ? 'Actualizar Usuario' : 'Guardar Usuario'; ?>
                        </button>
                    </form>
                </div>

                <!-- Users Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">
                            <i class="fas fa-list"></i>
                            Lista de Usuarios
                            <span class="table-count">Total: <?php echo $users_result->num_rows; ?> usuarios</span>
                        </h3>
                    </div>

                    <?php if ($users_result->num_rows == 0): ?>
                        <div style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                            <i class="fas fa-users-cog" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                            <p>No hay usuarios registrados aún.</p>
                            <p>Agrega tu primer usuario usando el formulario de arriba.</p>
                        </div>
                    <?php else: ?>
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th># ID</th>
                                    <th><i class="fas fa-user"></i> Usuario</th>
                                    <th><i class="fas fa-user-tag"></i> Rol</th>
                                    <th><i class="fas fa-calendar"></i> Fecha de Creación</th>
                                    <th><i class="fas fa-cogs"></i> Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($user = $users_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $user['user_id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['role_name']); ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <div style="display: flex; gap: 0.5rem;">
                                            <a href="users.php?edit=<?php echo $user['user_id']; ?>" 
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                                <form method="POST" style="display: inline;" 
                                                      onsubmit="return confirm('¿Estás seguro de que deseas eliminar este usuario?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

