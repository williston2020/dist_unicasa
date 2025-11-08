<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin();

$conn = getConnection();

$entity_type = isset($_GET['type']) ? $_GET['type'] : 'clients'; // Default to clients

$data = [];
$page_title = '';
$icon_class = '';

switch ($entity_type) {
    case 'clients':
        $page_title = 'Listado de Clientes';
        $icon_class = 'fas fa-users';
        $query = "SELECT client_id as id, name, address, phone, email FROM clients ORDER BY name";
        break;
    case 'suppliers':
        $page_title = 'Listado de Proveedores';
        $icon_class = 'fas fa-truck';
        $query = "SELECT supplier_id as id, name, contact_person as contact, phone, email, address FROM suppliers ORDER BY name";
        break;
    case 'vendors':
        $page_title = 'Listado de Vendedores';
        $icon_class = 'fas fa-handshake';
        $query = "SELECT vendor_id as id, name, phone, email FROM vendors ORDER BY name";
        break;
    default:
        // Handle invalid type or redirect
        header('Location: entity_list.php?type=clients');
        exit();
}

$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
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
    <style>
        /* Basic styles, similar to other pages */
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: var(--text-primary);
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .header { background: var(--light-surface); border-radius: 16px; padding: 2rem; margin-bottom: 2rem; text-align: center; }
        .header h1 { font-size: 2.5rem; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .card { background: var(--light-surface); border-radius: 16px; padding: 2rem; margin-bottom: 2rem; }
        .btn { padding: 0.75rem 1.5rem; border: none; border-radius: 12px; font-weight: 500; cursor: pointer; }
        .btn-primary { background: var(--primary-color); color: white; }
        .table-container { overflow-x: auto; border-radius: 12px; box-shadow: var(--shadow-md); }
        .table { width: 100%; border-collapse: collapse; background: var(--light-surface); }
        .table th, .table td { padding: 1rem; text-align: left; border-bottom: 1px solid var(--border-color); }
        .tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
            background: var(--light-surface);
            border-radius: 12px;
            padding: 0.5rem;
            box-shadow: var(--shadow-sm);
        }
        .tab-btn {
            padding: 0.75rem 1.5rem;
            border: none;
            background: none;
            cursor: pointer;
            font-weight: 600;
            color: var(--text-secondary);
            transition: all 0.3s ease;
            border-radius: 8px;
        }
        .tab-btn.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: var(--shadow-md);
        }
        .tab-btn:hover:not(.active) {
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="btn btn-primary" style="margin-bottom: 2rem;"><i class="fas fa-arrow-left"></i> Volver</a>
        <div class="header">
            <h1><i class="<?php echo $icon_class; ?>"></i> <?php echo $page_title; ?></h1>
             <p>Administra la información de tus clientes proveedores y vendedores</p> 
        </div>

        <div class="tabs">
            <button class="tab-btn <?php echo ($entity_type == 'clients') ? 'active' : ''; ?>" onclick="location.href='entity_list.php?type=clients'">Clientes</button>
            <button class="tab-btn <?php echo ($entity_type == 'suppliers') ? 'active' : ''; ?>" onclick="location.href='entity_list.php?type=suppliers'">Proveedores</button>
            <button class="tab-btn <?php echo ($entity_type == 'vendors') ? 'active' : ''; ?>" onclick="location.href='entity_list.php?type=vendors'">Vendedores</button>
        </div>

        <div class="card">
            <h2>Lista de <?php echo $page_title; ?></h2>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <?php if ($entity_type == 'clients' || $entity_type == 'suppliers'): ?>
                                <th>Dirección</th>
                            <?php endif; ?>
                            <?php if ($entity_type == 'suppliers'): ?>
                                <th>Contacto</th>
                            <?php endif; ?>
                            <th>Teléfono</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data)): ?>
                            <tr>
                                <td colspan="<?php
                                    if ($entity_type == 'clients') echo 5;
                                    else if ($entity_type == 'suppliers') echo 6;
                                    else if ($entity_type == 'vendors') echo 4;
                                    else echo 5; // Default or error case
                                ?>" style="text-align: center;">No hay <?php echo $entity_type; ?> registrados.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($data as $row): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <?php if ($entity_type == 'clients' || $entity_type == 'suppliers'): ?>
                                        <td><?php echo htmlspecialchars($row['address'] ?? 'N/A'); ?></td>
                                    <?php endif; ?>
                                    <?php if ($entity_type == 'suppliers'): ?>
                                        <td><?php echo htmlspecialchars($row['contact'] ?? 'N/A'); ?></td>
                                    <?php endif; ?>
                                    <td><?php echo htmlspecialchars($row['phone'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($row['email'] ?? 'N/A'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

