<?php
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
                
                // Check if client has invoices
                $stmt = $conn->prepare("SELECT COUNT(*) as count FROM invoices WHERE client_id = ?");
                $stmt->bind_param("i", $client_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $count = $result->fetch_assoc()['count'];
                $stmt->close();
                
                if ($count > 0) {
                    $error = 'No se puede eliminar el cliente porque tiene facturas asociadas.';
                } else {
                    $stmt = $conn->prepare("DELETE FROM clients WHERE client_id = ?");
                    $stmt->bind_param("i", $client_id);
                    
                    if ($stmt->execute()) {
                        $message = 'Cliente eliminado exitosamente.';
                    } else {
                        $error = 'Error al eliminar el cliente.';
                    }
                    $stmt->close();
                }
                break;
        }
    }
}

// Get all clients
$clients_query = "SELECT * FROM clients ORDER BY name";
$clients_result = $conn->query($clients_query);

// Get client for editing if requested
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
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Clientes - Sistema de Facturación</title>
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
        }
        
        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            width: 50px;
            height: 50px;
            
            
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            
            
            
        }
        
        .back-btn {
            background-color: #4CAF50;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .back-btn:hover {
            background-color: #45a049;
        }
        
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }
        
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .card h2 {
            margin-bottom: 20px;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #4CAF50;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            margin-right: 10px;
        }
        
        .btn-primary {
            background-color: #4CAF50;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #45a049;
        }
        
        .btn-danger {
            background-color: #f44336;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #d32f2f;
        }
        
        .btn-secondary {
            background-color: #2196F3;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #1976D2;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .table tr:hover {
            background-color: #f5f5f5;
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
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="logo"><img src="WhatsAppImage2025-08-10at9.23.22AM(1).jpeg" alt="Agua Pura Logo"></div>
            <div class="header-text">
                <h1>Gestión de Clientes</h1>
            </div>
        </div>
        <div class="header-right">
            <a href="dashboard.php" class="back-btn">← Volver al Panel</a>
        </div>
    </div>
    
    <div class="container">
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <!-- Add/Edit Client Form -->
        <div class="card">
            <h2><?php echo $edit_client ? 'Editar Cliente' : 'Agregar Nuevo Cliente'; ?></h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="<?php echo $edit_client ? 'edit' : 'add'; ?>">
                <?php if ($edit_client): ?>
                    <input type="hidden" name="client_id" value="<?php echo $edit_client['client_id']; ?>">
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Nombre del Cliente:</label>
                        <input type="text" id="name" name="name" 
                               value="<?php echo $edit_client ? htmlspecialchars($edit_client['name']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Teléfono:</label>
                        <input type="text" id="phone" name="phone" 
                               value="<?php echo $edit_client ? htmlspecialchars($edit_client['phone']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo $edit_client ? htmlspecialchars($edit_client['email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Dirección:</label>
                        <textarea id="address" name="address" rows="3"><?php echo $edit_client ? htmlspecialchars($edit_client['address']) : ''; ?></textarea>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <?php echo $edit_client ? 'Actualizar Cliente' : 'Agregar Cliente'; ?>
                </button>
                
                <?php if ($edit_client): ?>
                    <a href="clients.php" class="btn btn-secondary">Cancelar</a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Clients List -->
        <div class="card">
            <h2>Lista de Clientes</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Dirección</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($client = $clients_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $client['client_id']; ?></td>
                            <td><?php echo htmlspecialchars($client['name']); ?></td>
                            <td><?php echo htmlspecialchars($client['phone']); ?></td>
                            <td><?php echo htmlspecialchars($client['email']); ?></td>
                            <td><?php echo htmlspecialchars($client['address']); ?></td>
                            <td>
                                <a href="clients.php?edit=<?php echo $client['client_id']; ?>" class="btn btn-secondary">Editar</a>
                                
                                <form method="POST" style="display: inline;" action="clients.php">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="client_id" value="<?php echo $client["client_id"]; ?>">
                                    <button type="submit" class="btn btn-danger" onclick="return confirm(\'¿Estás seguro de que quieres eliminar este cliente?\');">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>

