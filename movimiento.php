<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'conexion.php';

$message = '';
$movimientos = [];

$sql = "SELECT 
            m.id_mov, 
            m.fecha, 
            m.tipoMovimiento, 
            p.nombre_producto AS producto, 
            e.nombre_emp AS empleado, 
            c.nombre_cliente AS cliente 
        FROM movimientos m
        INNER JOIN detalleMovimientos d ON m.id_mov = d.id_mov
        INNER JOIN producto p ON d.id_producto = p.id_producto
        INNER JOIN empleado e ON m.id_emp = e.id_emp
        INNER JOIN cliente c ON m.id_cliente = c.id_cliente";

$resultados = $connection->query($sql);

if ($resultados && $resultados->num_rows > 0) {
    while ($fila = $resultados->fetch_assoc()) {
        $movimientos[] = $fila;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Movimientos Detallada</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .history-table th, .history-table td { font-size: 0.85em; padding: 10px; }
        .highlight { color: #2c3e50; font-weight: bold; }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <h1>MarkeTec - Movimientos</h1>
            <nav>
                <ul>
                    <li><a href="inicio.php">Inicio</a></li>
                    <li><a href="crud1.php">Productos</a></li>
                    <li><a href="proveedor.php">Proveedores</a></li>
                    <li><a href="empleado.php">Empleados</a></li>
                    <li><a href="cliente.php">Clientes</a></li>
                    <li><a href="#" class="active">Movimientos</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="table-container">
            <h2>Registro Detallado de Inventario</h2>
            
            <table class="history-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Descripción del Movimiento</th>
                        <th>Producto</th>
                        <th>Empleado</th>
                        <th>Cliente</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($movimientos) > 0): ?>
                        <?php foreach ($movimientos as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id_mov']); ?></td>
                                <td><?php echo htmlspecialchars($row['fecha'] ?? 'Sin fecha'); ?></td>
                                <td><?php echo htmlspecialchars($row['tipoMovimiento']); ?></td>
                                <td class="highlight"><?php echo htmlspecialchars($row['producto']); ?></td>
                                <td><?php echo htmlspecialchars($row['empleado']); ?></td>
                                <td><?php echo htmlspecialchars($row['cliente']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No hay datos que coincidan en todas las tablas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
