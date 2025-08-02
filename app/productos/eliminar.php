<?php
require_once '../../conexion/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Eliminar el producto
    $sql = "DELETE FROM productos WHERE id_producto = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Producto eliminado exitosamente');
                window.location.href = 'listar.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al eliminar el producto.');
                window.location.href = 'listar.php';
              </script>";
    }
} else {
    header("Location: listar.php");
}
exit();
?>
