<?php
session_start();
require 'conexion.php'; 

// 1. Detección de modo (Editar o Insertar)
$id_producto = isset($_GET['id']) ? $_GET['id'] : null;
$producto = null;
$mensaje_error = "";

if ($id_producto) {
    $sql = "SELECT * FROM producto WHERE id_producto = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $id_producto);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $producto = $resultado->fetch_assoc();

    if (!$producto) {
        header("Location: crud1.php?msg=error");
        exit;
    }
}

// 2. Obtener listas para los Selects (Proveedores y Categorías)
$res_proveedores = $connection->query("SELECT id_prov, nombre_prov FROM proveedor");
$res_categorias = $connection->query("SELECT id_categoria, nombre_categoria FROM categoria");

// 3. Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre_producto']);
    $precio = trim($_POST['precio_unitario']);
    $id_prov = $_POST['id_prov'];
    $id_cat  = $_POST['id_categoria'];

    if (!empty($nombre) && !empty($precio)) {
        if ($id_producto) {
            $sql_save = "UPDATE producto SET nombre_producto=?, precio_unitario=?, id_prov=?, id_categoria=? WHERE id_producto=?";
            $stmt_save = $connection->prepare($sql_save);
            $stmt_save->bind_param("sdiii", $nombre, $precio, $id_prov, $id_cat, $id_producto);
        } else {
            $sql_save = "INSERT INTO producto (nombre_producto, precio_unitario, id_prov, id_categoria) VALUES (?, ?, ?, ?)";
            $stmt_save = $connection->prepare($sql_save);
            $stmt_save->bind_param("sdii", $nombre, $precio, $id_prov, $id_cat);
        }

        if ($stmt_save->execute()) {
            header("Location: crud1.php?msg=success");
            exit;
        } else {
            $mensaje_error = "Error en MariaDB: " . $connection->error;
        }
    } else {
        $mensaje_error = "Nombre y precio son campos obligatorios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id_producto ? 'Editar' : 'Insertar'; ?> Producto - MarkeTec</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container { max-width: 600px; margin: 30px auto; padding: 25px; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-save { background-color: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <h1>MarkeTec - Gestión</h1>
            <nav>
                <ul>
                    <li><a href="inicio.php">Inicio</a></li>
                    <li><a href="crud1.php" class="active">Productos</a></li>
                    <li><a href="proveedor.php">Proveedores</a></li>
                    <li><a href="empleado.php">Empleados</a></li>
                    <li><a href="cliente.php">Clientes</a></li>
                    <li><a href="movimiento.php">Movimientos</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="form-container">
            <h2><?php echo $id_producto ? 'Editar Producto' : 'Nuevo Producto'; ?></h2>
            
            <?php if ($mensaje_error): ?>
                <div style="color: #721c24; background: #f8d7da; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    <?php echo $mensaje_error; ?>
                </div>
            <?php endif; ?>

            <form action="insertar.php<?php echo $id_producto ? '?id='.$id_producto : ''; ?>" method="POST">
                <div class="form-group">
                    <label>Nombre del Producto</label>
                    <input type="text" name="nombre_producto" required 
                           value="<?php echo $producto ? htmlspecialchars($producto['nombre_producto']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label>Precio Unitario ($)</label>
                    <input type="number" step="0.01" name="precio_unitario" required 
                           value="<?php echo $producto ? htmlspecialchars($producto['precio_unitario']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label>Proveedor</label>
                    <select name="id_prov" required>
                        <option value="">Seleccione un proveedor</option>
                        <?php while($p = $res_proveedores->fetch_assoc()): ?>
                            <option value="<?php echo $p['id_prov']; ?>" 
                                <?php echo ($producto && $producto['id_prov'] == $p['id_prov']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p['nombre_prov']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Categoría</label>
                    <select name="id_categoria" required>
                        <option value="">Seleccione una categoría</option>
                        <?php while($c = $res_categorias->fetch_assoc()): ?>
                            <option value="<?php echo $c['id_categoria']; ?>" 
                                <?php echo ($producto && $producto['id_categoria'] == $c['id_categoria']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['nombre_categoria']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div style="margin-top: 25px;">
                    <button type="submit" class="btn-save">
                        <?php echo $id_producto ? 'Guardar Cambios' : 'Registrar Producto'; ?>
                    </button>
                    <a href="crud1.php" style="margin-left: 10px; text-decoration: none; color: #666;">Cancelar</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
