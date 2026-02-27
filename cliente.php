<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'conexion.php';

$message = '';
$cliente = [];

$sql = "SELECT * FROM cliente";

$resultados = $connection->query($sql);

if ($resultados && $resultados->num_rows > 0) {
    while ($fila = $resultados->fetch_assoc()) {
        $cliente[] = $fila;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de clientes</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .action-btns a {
            padding: 5px 10px; margin-right: 5px; text-decoration: none;
            color: white; border-radius: 4px; font-size: 0.9em;
        }
        .success-message { background-color: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb; border-radius: 5px; text-align: center; margin-bottom: 20px;}
        .history-table th, .history-table td { font-size: 0.9em; padding: 8px; }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <h1>MarkeTec - Clientes</h1>
            <nav>
                <ul>
                    <li><a href="inicio.php">Inicio</a></li>
                    <li><a href="crud1.php">Productos</a></li>
                    <li><a href="proveedores.php">Proveedores</a></li>
                    <li><a href="empleado.php">Empleados</a></li>
                    <li><a href="#" class="active">Clientes</a></li>
                    <li><a href="movimiento.php">Movimientos</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="table-container">
            <h2>Consulta de Clientes</h2>
            
            <?php if (!empty($message)): ?>
                <div class="success-message"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <table class="history-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($cliente) > 0): ?>
                        <?php foreach ($cliente as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id_cliente']); ?></td>
                                <td><?php echo htmlspecialchars($row['nombre_cliente']); ?></td>
                                <td><?php echo htmlspecialchars($row['apellido_cliente']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No se encontraron clientes registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
