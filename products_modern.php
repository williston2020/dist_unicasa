<?php
$page_title = "Gestión de Productos";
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
                $description = trim($_POST['description']);
                $price = (float)$_POST['price'];
                $stock = (int)$_POST['stock'];
                $category = trim($_POST['category']);
                
                if (empty($name) || $price <= 0) {
                    $error = 'El nombre del producto y un precio válido son obligatorios.';
                } else {
                    $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, category) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssdis", $name, $description, $price, $stock, $category);
                    
                    if ($stmt->execute()) {
                        $message = 'Producto agregado exitosamente.';
                    } else {
                        $error = 'Error al agregar el producto.';
                    }
                    $stmt->close();
                }
                break;
                
            case 'edit':
                $product_id = (int)$_POST['product_id'];
                $name = trim($_POST['name']);
                $description = trim($_POST['description']);
                $price = (float)$_POST['price'];
                $stock = (int)$_POST['stock'];
                $category = trim($_POST['category']);
                
                if (empty($name) || $price <= 0) {
                    $error = 'El nombre del producto y un precio válido son obligatorios.';
                } else {
                    $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category = ? WHERE product_id = ?");
                    $stmt->bind_param("ssdisi", $name, $description, $price, $stock, $category, $product_id);
                    
                    if ($stmt->execute()) {
                        $message = 'Producto actualizado exitosamente.';
                    } else {
                        $error = 'Error al actualizar el producto.';
                    }
                    $stmt->close();
                }
                break;
                
            case 'delete':
                $product_id = (int)$_POST['product_id'];
                $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
                $stmt->bind_param("i", $product_id);
                
                if ($stmt->execute()) {
                    $message = 'Producto eliminado exitosamente.';
                } else {
                    $error = 'Error al eliminar el producto.';
                }
                $stmt->close();
                break;
        }
    }
}

// Get products
$products = [];
$result = $conn->query("SELECT * FROM products ORDER BY name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Get product for editing
$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_product = $result->fetch_assoc();
    $stmt->close();
}

$conn->close();

ob_start();
?>

<div class="page-header fade-in">
    <h1><i class="fas fa-box"></i> Gestión de Productos</h1>
    <p>Administra tu inventario de productos de manera eficiente</p>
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
            <i class="fas fa-<?php echo $edit_product ? 'edit' : 'plus'; ?>"></i>
            <?php echo $edit_product ? 'Editar Producto' : 'Agregar Nuevo Producto'; ?>
        </h2>
        <?php if ($edit_product): ?>
            <a href="products_modern.php" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancelar
            </a>
        <?php endif; ?>
    </div>
    
    <form method="POST" action="">
        <input type="hidden" name="action" value="<?php echo $edit_product ? 'edit' : 'add'; ?>">
        <?php if ($edit_product): ?>
            <input type="hidden" name="product_id" value="<?php echo $edit_product['product_id']; ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label for="name" class="form-label">
                <i class="fas fa-tag"></i> Nombre del Producto *
            </label>
            <input type="text" id="name" name="name" class="form-input" 
                   value="<?php echo $edit_product ? htmlspecialchars($edit_product['name']) : ''; ?>" 
                   required placeholder="Ingrese el nombre del producto">
        </div>
        
        <div class="form-group">
            <label for="description" class="form-label">
                <i class="fas fa-align-left"></i> Descripción
            </label>
            <textarea id="description" name="description" class="form-input" rows="3"
                      placeholder="Descripción detallada del producto"><?php echo $edit_product ? htmlspecialchars($edit_product['description']) : ''; ?></textarea>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label for="price" class="form-label">
                    <i class="fas fa-dollar-sign"></i> Precio *
                </label>
                <input type="number" id="price" name="price" class="form-input" step="0.01" min="0"
                       value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>" 
                       required placeholder="0.00">
            </div>
            
            <div class="form-group">
                <label for="stock" class="form-label">
                    <i class="fas fa-cubes"></i> Stock
                </label>
                <input type="number" id="stock" name="stock" class="form-input" min="0"
                       value="<?php echo $edit_product ? $edit_product['stock'] : '0'; ?>" 
                       placeholder="Cantidad en inventario">
            </div>
            
            <div class="form-group">
                <label for="category" class="form-label">
                    <i class="fas fa-folder"></i> Categoría
                </label>
                <select id="category" name="category" class="form-select">
                    <option value="">Seleccionar categoría</option>
                    <option value="Agua" <?php echo ($edit_product && $edit_product['category'] == 'Agua') ? 'selected' : ''; ?>>Agua</option>
                    <option value="Bebidas" <?php echo ($edit_product && $edit_product['category'] == 'Bebidas') ? 'selected' : ''; ?>>Bebidas</option>
                    <option value="Accesorios" <?php echo ($edit_product && $edit_product['category'] == 'Accesorios') ? 'selected' : ''; ?>>Accesorios</option>
                    <option value="Equipos" <?php echo ($edit_product && $edit_product['category'] == 'Equipos') ? 'selected' : ''; ?>>Equipos</option>
                    <option value="Otros" <?php echo ($edit_product && $edit_product['category'] == 'Otros') ? 'selected' : ''; ?>>Otros</option>
                </select>
            </div>
        </div>
        
        <div style="display: flex; gap: 1rem; justify-content: flex-end;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i>
                <?php echo $edit_product ? 'Actualizar Producto' : 'Guardar Producto'; ?>
            </button>
        </div>
    </form>
</div>

<div class="card fade-in">
    <div class="card-header">
        <h2 class="card-title">
            <i class="fas fa-list"></i> Inventario de Productos
        </h2>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <span style="color: var(--text-secondary);">
                Total: <?php echo count($products); ?> productos
            </span>
        </div>
    </div>
    
    <?php if (empty($products)): ?>
        <div style="text-align: center; padding: 3rem; color: var(--text-secondary);">
            <i class="fas fa-box-open" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
            <p>No hay productos registrados aún.</p>
            <p>Agrega tu primer producto usando el formulario de arriba.</p>
        </div>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> ID</th>
                        <th><i class="fas fa-tag"></i> Producto</th>
                        <th><i class="fas fa-folder"></i> Categoría</th>
                        <th><i class="fas fa-dollar-sign"></i> Precio</th>
                        <th><i class="fas fa-cubes"></i> Stock</th>
                        <th><i class="fas fa-chart-bar"></i> Estado</th>
                        <th><i class="fas fa-cogs"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo $product['product_id']; ?></td>
                            <td>
                                <div>
                                    <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                    <?php if ($product['description']): ?>
                                        <br><small style="color: var(--text-secondary);">
                                            <?php echo htmlspecialchars(substr($product['description'], 0, 50)) . (strlen($product['description']) > 50 ? '...' : ''); ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($product['category']): ?>
                                    <span style="background: var(--primary-color); color: white; padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.75rem;">
                                        <?php echo htmlspecialchars($product['category']); ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: var(--text-secondary);">Sin categoría</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong style="color: var(--success-color);">
                                    $<?php echo number_format($product['price'], 2); ?>
                                </strong>
                            </td>
                            <td>
                                <span style="font-weight: 600;">
                                    <?php echo $product['stock']; ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $stock = (int)$product['stock'];
                                if ($stock == 0) {
                                    echo '<span style="background: var(--error-color); color: white; padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.75rem;">Sin Stock</span>';
                                } elseif ($stock <= 10) {
                                    echo '<span style="background: var(--warning-color); color: white; padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.75rem;">Stock Bajo</span>';
                                } else {
                                    echo '<span style="background: var(--success-color); color: white; padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.75rem;">Disponible</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="products_modern.php?edit=<?php echo $product['product_id']; ?>" 
                                       class="btn btn-secondary" style="padding: 0.5rem;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" style="display: inline;" 
                                          onsubmit="return confirm('¿Estás seguro de que quieres eliminar este producto?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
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
    textarea.form-input {
        resize: vertical;
        min-height: 80px;
    }
    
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
        
        div[style*="grid-template-columns: 1fr 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<?php
$content = ob_get_clean();
include 'modern_template.php';
?>

