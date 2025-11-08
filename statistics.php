<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin();

$conn = getConnection();

// Fetch data for charts

// Clients by registration month
$clients_data = [];
$result = $conn->query("SELECT DATE_FORMAT(registration_date, '%Y-%m') as month, COUNT(*) as total_clients FROM clients GROUP BY month ORDER BY month");
while ($row = $result->fetch_assoc()) {
    $clients_data[] = $row;
}

// Sales over time (example: monthly sales)
$sales_data = [];
$result = $conn->query("SELECT DATE_FORMAT(invoice_date, '%Y-%m') as month, SUM(total_amount) as total_sales FROM invoices GROUP BY month ORDER BY month");
while ($row = $result->fetch_assoc()) {
    $sales_data[] = $row;
}

// Purchases over time (example: monthly purchases)
$purchases_data = [];
$result = $conn->query("SELECT DATE_FORMAT(purchase_date, '%Y-%m') as month, SUM(total_amount) as total_purchases FROM purchases GROUP BY month ORDER BY month");
while ($row = $result->fetch_assoc()) {
    $purchases_data[] = $row;
}

// Deliveries over time (example: monthly deliveries)
$deliveries_data = [];
$result = $conn->query("SELECT DATE_FORMAT(delivery_date, '%Y-%m') as month, COUNT(*) as total_deliveries FROM delivery_notes GROUP BY month ORDER BY month");
while ($row = $result->fetch_assoc()) {
    $deliveries_data[] = $row;
}

$conn->close();

$page_title = "Estadísticas Generales";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Sistema de Facturación</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="modern_style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .chart-container {
            background: var(--light-surface);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
        }
        .chart-container h3 {
            margin-bottom: 1.5rem;
            color: var(--text-primary);
            font-size: 1.5rem;
            font-weight: 700;
        }
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; // Assuming sidebar is in a separate file or can be copied here ?>

        <!-- Main Content -->
        <main class="main-content">
            <div class="top-bar">
                <button class="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">Estadísticas Generales</h1>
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
                <div class="welcome-section">
                    <h2 class="welcome-title"><i class="fas fa-chart-pie"></i> Estadísticas Generales</h2>
                    <p class="welcome-subtitle">Visualiza el rendimiento de tu sistema de facturación e inventario</p>
                </div>

                <div class="chart-grid">
                    <div class="chart-container">
                        <h3>Clientes por Mes</h3>
                        <canvas id="clientsChart"></canvas>
                    </div>
                    <div class="chart-container">
                        <h3>Ventas Mensuales</h3>
                        <canvas id="salesChart"></canvas>
                    </div>
                    <div class="chart-container">
                        <h3>Compras Mensuales</h3>
                        <canvas id="purchasesChart"></canvas>
                    </div>
                    <div class="chart-container">
                        <h3>Entregas Mensuales</h3>
                        <canvas id="deliveriesChart"></canvas>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const clientsData = <?php echo json_encode($clients_data); ?>;
        const salesData = <?php echo json_encode($sales_data); ?>;
        const purchasesData = <?php echo json_encode($purchases_data); ?>;
        const deliveriesData = <?php echo json_encode($deliveries_data); ?>;

        // Clients Chart
        new Chart(document.getElementById('clientsChart'), {
            type: 'bar',
            data: {
                labels: clientsData.map(row => row.month),
                datasets: [{
                    label: 'Total Clientes',
                    data: clientsData.map(row => row.total_clients),
                    backgroundColor: 'rgba(102, 126, 234, 0.8)',
                    borderColor: 'rgba(102, 126, 234, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Sales Chart
        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: salesData.map(row => row.month),
                datasets: [{
                    label: 'Total Ventas',
                    data: salesData.map(row => row.total_sales),
                    backgroundColor: 'rgba(118, 75, 162, 0.8)',
                    borderColor: 'rgba(118, 75, 162, 1)',
                    borderWidth: 1,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Purchases Chart
        new Chart(document.getElementById('purchasesChart'), {
            type: 'line',
            data: {
                labels: purchasesData.map(row => row.month),
                datasets: [{
                    label: 'Total Compras',
                    data: purchasesData.map(row => row.total_purchases),
                    backgroundColor: 'rgba(75, 192, 192, 0.8)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Deliveries Chart
        new Chart(document.getElementById('deliveriesChart'), {
            type: 'bar',
            data: {
                labels: deliveriesData.map(row => row.month),
                datasets: [{
                    label: 'Total Entregas',
                    data: deliveriesData.map(row => row.total_deliveries),
                    backgroundColor: 'rgba(255, 159, 64, 0.8)',
                    borderColor: 'rgba(255, 159, 64, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Mobile menu toggle
        document.querySelector('.mobile-menu-btn').addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('open');
        });
    </script>
</body>
</html>
