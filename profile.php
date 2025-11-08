<?php
require_once 'auth.php';
requireLogin();

$conn = getConnection();

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Fetch user details from the database if needed
// $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
// $stmt->bind_param("i", $user_id);
// $stmt->execute();
// $user_details = $stmt->get_result()->fetch_assoc();
// $stmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Sistema de Facturación</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #2E7D32;
            color: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        p {
            margin-bottom: 10px;
        }
        .back-btn {
            background-color: #2196F3;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-top: 20px;
        }
        .back-btn:hover {
            background-color: #1976D2;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Mi Perfil</h1>
    </div>
    
    <div class="container">
        <h2>Información del Usuario</h2>
        <p><strong>Nombre de Usuario:</strong> <?php echo htmlspecialchars($username); ?></p>
        <p><strong>Rol:</strong> <?php echo ucfirst(htmlspecialchars($role)); ?></p>
        <a href="dashboard.php" class="back-btn">← Volver al Panel</a>
    </div>
</body>
</html>

