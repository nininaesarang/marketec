<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require 'conexion.php'; 

if (!isset($_GET['id'])) {
    echo "<script>
            alert('ERROR: No se recibió ningún ID de producto.');
            window.location.href = 'crud1.php';
          </script>";
    exit;
}

$id_a_eliminar = $_GET['id'];

try {
    $sql = "DELETE FROM producto WHERE id_producto = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $id_a_eliminar);

    if ($stmt->execute()) {
        echo "<script>
                alert('¡ÉXITO!\\n\\nEl producto ha sido eliminado correctamente del inventario.');
                window.location.href = 'crud1.php';
              </script>";
    } else {
        throw new Exception($connection->error, $connection->errno);
    }
    exit;

} catch (Exception $e) {
    if ($e->getCode() == 1451) {
        echo "<script>
                alert('NO SE PUEDE ELIMINAR:\\n\\nEste producto tiene movimientos o detalles registrados en el sistema.\\n\\nPara eliminarlo, primero debes borrar sus registros en la sección de Movimientos.');
                window.location.href = 'crud1.php';
              </script>";
    } else {
        $mensaje_tecnico = addslashes($e->getMessage());
        echo "<script>
                alert('ERROR DE BASE DE DATOS:\\n\\n$mensaje_tecnico');
                window.location.href = 'crud1.php';
              </script>";
    }
    exit;
}
?>
