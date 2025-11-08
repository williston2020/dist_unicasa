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

<div class="page-header fade-in">
    <h1><i class="fas fa-users"></i> Gestión de Clientes</h1>
    <p>Administra la información de tus clientes de manera eficiente</p>
</div>

<?php if ($message): ?>
    <div class="alert alert-success fade-in">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error fade-in">
        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<div class="card fade-in">
    <div class="card-header">
        <h2 class="card-title">
            <i class="fas fa-<?php echo $edit_client ? 'edit' : 'plus'; ?>"></i>
            <?php echo $edit_client ? 'Editar Cliente' : 'Agregar Nuevo Cliente'; ?>
        </h2>
        <?php if ($edit_client): ?>
            <a href="clients_modern.php" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancelar
            </a>
        <?php endif; ?>
    </div>
    
    <form method="POST" action="">
        <input type="hidden" name="action" value="<?php echo $edit_client ? 'edit' : 'add'; ?>">
        <?php if ($edit_client): ?>
            <input type="hidden" name="client_id" value="<?php echo $edit_client['client_id']; ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label for="name" class="form-label">
                <i class="fas fa-user"></i> Nombre del Cliente *
            </label>
            <input type="text" id="name" name="name" class="form-input" 
                   value="<?php echo $edit_client ? htmlspecialchars($edit_client['name']) : ''; ?>" 
                   required placeholder="Ingrese el nombre completo">
        </div>
        
        <div class="form-group">
            <label for="address" class="form-label">
                <i class="fas fa-map-marker-alt"></i> Dirección
            </label>
            <input type="text" id="address" name="address" class="form-input" 
                   value="<?php echo $edit_client ? htmlspecialchars($edit_client['address']) : ''; ?>" 
                   placeholder="Ingrese la dirección completa">
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label for="phone" class="form-label">
                    <i class="fas fa-phone"></i> Teléfono
                </label>
                <input type="tel" id="phone" name="phone" class="form-input" 
                       value="<?php echo $edit_client ? htmlspecialchars($edit_client['phone']) : ''; ?>" 
                       placeholder="Ej: 0212-1234567">
            </div>
            
            <div class="form-group">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope"></i> Email
                </label>
                <input type="email" id="email" name="email" class="form-input" 
                       value="<?php echo $edit_client ? htmlspecialchars($edit_client['email']) : ''; ?>" 
                       placeholder="cliente@ejemplo.com">
            </div>
        </div>
        
        <div style="display: flex; gap: 1rem; justify-content: flex-end;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i>
                <?php echo $edit_client ? 'Actualizar Cliente' : 'Guardar Cliente'; ?>
            </button>
        </div>
    </form>
</div>

<div class="card fade-in">
    <div class="card-header">
        <h2 class="card-title">
            <i class="fas fa-list"></i> Lista de Clientes
        </h2>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <span style="color: var(--text-secondary);">
                Total: <?php echo count($clients); ?> clientes
            </span>
        </div>
    </div>
    
    <?php if (empty($clients)): ?>
        <div style="text-align: center; padding: 3rem; color: var(--text-secondary);">
            <i class="fas fa-users" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
            <p>No hay clientes registrados aún.</p>
            <p>Agrega tu primer cliente usando el formulario de arriba.</p>
        </div>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> ID</th>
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
                                    <a href="tel:<?php echo htmlspecialchars($client['phone']); ?>" 
                                       style="color: var(--primary-color); text-decoration: none;">
                                        <i class="fas fa-phone"></i> <?php echo htmlspecialchars($client['phone']); ?>
                                    </a>
                                <?php else: ?>
                                    <span style="color: var(--text-secondary);">No especificado</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($client['email']): ?>
                                    <a href="mailto:<?php echo htmlspecialchars($client['email']); ?>" 
                                       style="color: var(--primary-color); text-decoration: none;">
                                        <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($client['email']); ?>
                                    </a>
                                <?php else: ?>
                                    <span style="color: var(--text-secondary);">No especificado</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="clients_modern.php?edit=<?php echo $client['client_id']; ?>" 
                                       class="btn btn-secondary" style="padding: 0.5rem;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" style="display: inline;" 
                                          onsubmit="return confirm('¿Estás seguro de que quieres eliminar este cliente?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="client_id" value="<?php echo $client['client_id']; ?>">
                                        <button type="submit" class="btn btn-error" style="padding: 0.5rem;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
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

<?php
$content = ob_get_clean();
include 'modern_template.php';
?>

