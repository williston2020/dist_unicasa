<?php
require_once 'config.php';
require_once 'auth.php';

// Verificar si el usuario está autenticado
if (!isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$conn = getConnection();

$message = '';
$messageType = '';

// Manejar operaciones CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'add':
            $model_name = trim($_POST['model_name']);
            if (!empty($model_name)) {
                $stmt = $conn->prepare("INSERT INTO models (model_name) VALUES (?)");
                $stmt->bind_param("s", $model_name);
                if ($stmt->execute()) {
                    $success_message = "Modelo agregado exitosamente.";
                } else {
                    $error_message = "Error al agregar el modelo: " . $conn->error;
                }
                $stmt->close();
            } else {
                $error_message = "El nombre del modelo es requerido.";
            }
            break;
            
        case 'edit':
            $model_id = $_POST['model_id'];
            $model_name = trim($_POST['model_name']);
            if (!empty($model_name) && !empty($model_id)) {
                $stmt = $conn->prepare("UPDATE models SET model_name = ? WHERE model_id = ?");
                $stmt->bind_param("si", $model_name, $model_id);
                if ($stmt->execute()) {
                    $success_message = "Modelo actualizado exitosamente.";
                } else {
                    $error_message = "Error al actualizar el modelo: " . $conn->error;
                }
                $stmt->close();
            } else {
                $error_message = "Datos incompletos para actualizar el modelo.";
            }
            break;
            
        case 'delete':
            $model_id = $_POST['model_id'];
            if (!empty($model_id)) {
                // Verificar si el modelo está siendo usado por productos
                $check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE model_id = ?");
                $check_stmt->bind_param("i", $model_id);
                $check_stmt->execute();
                $result = $check_stmt->get_result();
                $row = $result->fetch_assoc();
                
                if ($row['count'] > 0) {
                    $error_message = "No se puede eliminar el modelo porque está siendo utilizado por productos.";
                } else {
                    $stmt = $conn->prepare("DELETE FROM models WHERE model_id = ?");
                    $stmt->bind_param("i", $model_id);
                    if ($stmt->execute()) {
                        $success_message = "Modelo eliminado exitosamente.";
                    } else {
                        $error_message = "Error al eliminar el modelo: " . $conn->error;
                    }
                    $stmt->close();
                }
                $check_stmt->close();
            }
            break;
    }
}

// Obtener todos los modelos
$models_query = "SELECT * FROM models ORDER BY model_name ASC";
$models_result = $conn->query($models_query);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Modelos - Sistema de Facturación</title>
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
            --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1 ), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .header {
            background: var(--light-surface);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
            text-align: center;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header p {
            color: var(--text-secondary);
            font-size: 1.125rem;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--primary-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-md);
            margin-bottom: 2rem;
        }

        .back-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            font-weight: 500;
        }

        .alert-success {
            background: rgba(72, 187, 120, 0.1);
            border: 1px solid var(--success-color);
            color: var(--success-color);
        }

        .alert-error {
            background: rgba(245, 101, 101, 0.1);
            border: 1px solid var(--error-color);
            color: var(--error-color);
        }

        .card {
            background: var(--light-surface);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow-lg);
            margin-bottom: 2rem;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 12px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-sm);
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-success {
            background: var(--success-color);
            color: white;
        }

        .btn-success:hover {
            background: #38a169;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-warning {
            background: var(--warning-color);
            color: white;
        }

        .btn-warning:hover {
            background: #dd6b20;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-danger {
            background: var(--error-color);
            color: white;
        }

        .btn-danger:hover {
            background: #e53e3e;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--light-surface);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .table-container {
            overflow-x: auto;
            border-radius: 12px;
            box-shadow: var(--shadow-md);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            background: var(--light-surface);
        }

        .table th,
        .table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .table th {
            background: var(--light-bg);
            font-weight: 600;
            color: var(--text-primary);
        }

        .table tbody tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: var(--light-surface);
            margin: 5% auto;
            padding: 2rem;
            border-radius: 16px;
            width: 90%;
            max-width: 600px;
            box-shadow: var(--shadow-xl);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-secondary);
            transition: color 0.3s ease;
        }

        .close:hover {
            color: var(--text-primary);
        }

        .actions {
            display: flex;
            gap: 0.5rem;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .card {
                padding: 1.5rem;
            }
            
            .table-container {
                font-size: 0.875rem;
            }
            
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Volver al Dashboard
        </a>

        <div class="header">
            <h1><i class="fas fa-cube"></i> Gestión de Modelos</h1>
            <p>Administra los modelos de tus productos</p>
        </div>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Lista de Modelos</h2>
                <button class="btn btn-primary" onclick="openAddModal()">
                    <i class="fas fa-plus"></i>
                    Agregar Modelo
                </button>
            </div>

            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre del Modelo</th>
                            <th>Fecha de Creación</th>
                            <th>Última Actualización</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($models_result->num_rows > 0): ?>
                            <?php while ($model = $models_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $model['model_id']; ?></td>
                                    <td><?php echo htmlspecialchars($model['model_name']); ?></td>
                                    <td><?php echo isset($model['created_at']) ? date('d/m/Y H:i', strtotime($model['created_at'])) : 'N/A'; ?></td>
                                    <td><?php echo isset($model['updated_at']) && $model['updated_at'] ? date('d/m/Y H:i', strtotime($model['updated_at'])) : 'N/A'; ?></td>
                                    <td>
                                        <div class="actions">
                                            <button class="btn btn-warning btn-sm" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($model)); ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo $model['model_id']; ?>, '<?php echo htmlspecialchars($model['model_name']); ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">No hay modelos registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal para Agregar/Editar Modelo -->
    <div id="modelModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="modalTitle">Agregar Modelo</h2>
                <button type="button" class="close" onclick="closeModal()">&times;</button>
            </div>
            <form id="modelForm" method="POST">
                <input type="hidden" name="action" id="modalAction" value="add">
                <input type="hidden" name="model_id" id="modelId">
                <div class="form-group">
                    <label for="modelName" class="form-label">Nombre del Modelo</label>
                    <input type="text" id="modelName" name="model_name" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary" id="submitBtn">Agregar</button>
            </form>
        </div>
    </div>

    <!-- Modal de Confirmación de Eliminación -->
    <div id="deleteConfirmModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Confirmar Eliminación</h2>
                <button type="button" class="close" onclick="closeDeleteModal()">&times;</button>
            </div>
            <p>¿Estás seguro de que deseas eliminar el modelo "<span id="deleteModelName"></span>"?</p>
            <div class="actions" style="justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Cancelar</button>
                <form method="POST" style="display: inline-block;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="model_id" id="deleteModelId">
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').innerText = 'Agregar Modelo';
            document.getElementById('modalAction').value = 'add';
            document.getElementById('modelId').value = '';
            document.getElementById('modelName').value = '';
            document.getElementById('submitBtn').innerText = 'Agregar';
            document.getElementById('modelModal').style.display = 'block';
        }

        function openEditModal(model) {
            document.getElementById('modalTitle').innerText = 'Editar Modelo';
            document.getElementById('modalAction').value = 'edit';
            document.getElementById('modelId').value = model.model_id;
            document.getElementById('modelName').value = model.model_name;
            document.getElementById('submitBtn').innerText = 'Actualizar';
            document.getElementById('modelModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('modelModal').style.display = 'none';
        }

        function confirmDelete(modelId, modelName) {
            document.getElementById('deleteModelId').value = modelId;
            document.getElementById('deleteModelName').innerText = modelName;
            document.getElementById('deleteConfirmModal').style.display = 'block';
        }

        function closeDeleteModal() {
            document.getElementById('deleteConfirmModal').style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById('modelModal')) {
                closeModal();
            }
            if (event.target == document.getElementById('deleteConfirmModal')) {
                closeDeleteModal();
            }
        }
    </script>
</body>
</html>

