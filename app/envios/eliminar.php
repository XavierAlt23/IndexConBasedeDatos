<?php
require_once '../../conexion/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Eliminar el envío
    $sql = "DELETE FROM envios WHERE id_envios = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Envío eliminado exitosamente');
                window.location.href = 'listar.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al eliminar el envío.');
                window.location.href = 'listar.php';
              </script>";
    }
} else {
    header("Location: listar.php");
}
exit();
?>
