<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'conexion.php';

$message = '';
$productos = [];

$sql = "SELECT p.id_producto AS id, p.nombre_producto, p.precio_unitario AS precio, pr.nombre_prov AS proveedor, c.nombre_categoria AS categoria
        FROM producto p
        LEFT JOIN proveedor pr ON p.id_prov = pr.id_prov
        LEFT JOIN categoria c ON p.id_categoria = c.id_categoria";

$resultados = $connection->query($sql);

if ($resultados && $resultados->num_rows > 0) {
    while ($fila = $resultados->fetch_assoc()) {
        $productos[] = $fila;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración de Productos</title>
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
            <h1>MarkeTec - Productos</h1>
            <nav>
                <ul>
                    <li><a href="inicio.php">Inicio</a></li>
                    <li><a href="#" class="active">Productos</a></li>
                    <li><a href="proveedor.php">Proveedores</a></li>
                    <li><a href="empleado.php">Empleados</a></li>
                    <li><a href="cliente.php">Clientes</a></li>
                    <li><a href="movimiento.php">Movimientos</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="table-container">
            <h2>Administración de Productos</h2>
            
            <?php if (!empty($message)): ?>
                <div class="success-message"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <div style="margin-bottom: 15px;">
                <a href="insertar.php" class="btn-dashboard btn-venta">Agregar Nuevo Producto</a>
            </div>
            
            <table class="history-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio Unitario</th>
                        <th>Proveedor</th>
                        <th>Categoría</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($productos) > 0): ?>
                        <?php foreach ($productos as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['nombre_producto']); ?></td>
                                <td><?php echo htmlspecialchars($row['precio']); ?></td>
                                <td><?php echo htmlspecialchars($row['proveedor']); ?></td>
                                <td><?php echo htmlspecialchars($row['categoria']); ?></td>
                                <td class="action-btns" style="min-width: 150px;">
                                    <a href="insertar.php?id=<?php echo $row['id']; ?>" class="btn-dashboard btn-primary">Editar</a>
                                    <a href="eliminar.php?id=<?php echo $row['id']; ?>"
                                       class="btn-dashboard btn-productos"
                                       onclick="return confirm('¿Estás seguro de eliminar este producto?');">
                                       Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No se encontraron productos registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>

