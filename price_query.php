<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin();

$conn = getConnection();

$search_results = [];
$search_term = '';

// Handle search
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    $search_term = mysqli_real_escape_string($conn, $_POST['search_term']);
    
    if (!empty($search_term)) {
        $query = "SELECT product_id, product_code, p.name, p.description, price, stock, c.name as category_name 
                  FROM products p JOIN categories c ON p.category_id = c.category_id 
                  WHERE name LIKE '%$search_term%' 
                     OR product_code LIKE '%$search_term%' 
                     OR description LIKE '%$search_term%' OR c.name LIKE '%$search_term%'
                  ORDER BY name";
        
        $result = mysqli_query($conn, $query);
        $search_results = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}

// Get all products for initial display
if (empty($search_term)) {
    $query = "SELECT product_id, product_code, p.name, p.description, price, stock, c.name as category_name 
              FROM products p JOIN categories c ON p.category_id = c.category_id 
              ORDER BY name 
              LIMIT 20";
    $result = mysqli_query($conn, $query);
    $search_results = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Precios - Sistema de Facturación</title>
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

        .card {
            background: var(--light-surface);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow-lg);
            margin-bottom: 2rem;
        }

        .search-section {
            margin-bottom: 2rem;
        }

        .search-form {
            display: flex;
            gap: 1rem;
            align-items: end;
        }

        .form-group {
            flex: 1;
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

        .btn-secondary {
            background: var(--text-secondary);
            color: white;
        }

        .btn-secondary:hover {
            background: #4a5568;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .results-section {
            margin-top: 2rem;
        }

        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .results-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .results-count {
            color: var(--text-secondary);
            font-weight: 500;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .product-card {
            background: var(--light-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: var(--primary-color);
        }

        .product-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }

        .product-name {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .product-code {
            font-size: 0.875rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .product-description {
            color: var(--text-secondary);
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .product-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-stock {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
        }

        .stock-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .stock-high {
            background: rgba(72, 187, 120, 0.1);
            color: var(--success-color);
        }

        .stock-medium {
            background: rgba(237, 137, 54, 0.1);
            color: var(--warning-color);
        }

        .stock-low {
            background: rgba(245, 101, 101, 0.1);
            color: var(--error-color);
        }

        .no-results {
            text-align: center;
            padding: 3rem;
            color: var(--text-secondary);
        }

        .no-results i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--border-color);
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
            
            .search-form {
                flex-direction: column;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .product-header {
                flex-direction: column;
                align-items: start;
            }
            
            .product-details {
                flex-direction: column;
                align-items: start;
                gap: 0.5rem;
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
            <h1><i class="fas fa-search-dollar"></i> Consulta de Precios</h1>
            <p>Busca y consulta los precios de productos en tu inventario</p>
        </div>

        <div class="card">
            <div class="search-section">
                <form method="POST" class="search-form">
                    <div class="form-group">
                        <label class="form-label">Buscar Producto</label>
                        <input type="text" 
                               name="search_term" 
                               class="form-control" 
                               placeholder="Ingresa el nombre, código o descripción del producto..."
                               value="<?php echo htmlspecialchars($search_term); ?>">
                    </div>
                    <button type="submit" name="search" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                        Buscar
                    </button>
                    <?php if (!empty($search_term)): ?>
                        <a href="price_inquiry.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i>
                            Limpiar
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="results-section">
                <div class="results-header">
                    <h2 class="results-title">
                        <?php if (!empty($search_term)): ?>
                            Resultados de búsqueda
                        <?php else: ?>
                            Productos disponibles
                        <?php endif; ?>
                    </h2>
                    <span class="results-count">
                        <?php echo count($search_results); ?> producto(s) encontrado(s)
                    </span>
                </div>

                <?php if (empty($search_results)): ?>
                    <div class="no-results">
                        <i class="fas fa-search"></i>
                        <h3>No se encontraron productos</h3>
                        <p>Intenta con otros términos de búsqueda</p>
                    </div>
                <?php else: ?>
                    <div class="products-grid">
                        <?php foreach ($search_results as $product): ?>
                            <div class="product-card">
                                <div class="product-header">
                                    <div>
                                        <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                                        <div class="product-code">Código: <?php echo htmlspecialchars($product['product_code']); ?></div>
                                    </div>
                                    <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                </div>
                                
                                <?php if (!empty($product['description'])): ?>
                                    <div class="product-description">
                                        <?php echo htmlspecialchars($product['description']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="product-details">
                                    <div class="product-stock">
                                        <i class="fas fa-boxes"></i>
                                        Stock: <?php echo $product['stock']; ?>
                                        <?php
                                        $stock = intval($product['stock']);
                                        $stock_class = 'stock-high';
                                        $stock_text = 'Disponible';
                                        
                                        if ($stock <= 5) {
                                            $stock_class = 'stock-low';
                                            $stock_text = 'Stock Bajo';
                                        } elseif ($stock <= 20) {
                                            $stock_class = 'stock-medium';
                                            $stock_text = 'Stock Medio';
                                        }
                                        ?>
                                        <span class="stock-badge <?php echo $stock_class; ?>">
                                            <?php echo $stock_text; ?>
                                        </span>
                                    </div>
                                    
                                    <?php if (!empty($product['category_name'])): ?>
                                        <div class="product-category_name">
                                            <i class="fas fa-tag"></i>
                                            <?php echo htmlspecialchars($product['category_name']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Auto-focus on search input
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[name="search_term"]');
            if (searchInput && !searchInput.value) {
                searchInput.focus();
            }
        });

        // Handle Enter key in search input
        document.querySelector('input[name="search_term"]').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.querySelector('button[name="search"]').click();
            }
        });
    </script>
</body>
</html>

