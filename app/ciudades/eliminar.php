<?php
require_once '../../conexion/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Eliminar la ciudad
    $sql = "DELETE FROM ciudades WHERE id_ciudad = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Ciudad eliminada exitosamente');
                window.location.href = 'listar.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al eliminar la ciudad.');
                window.location.href = 'listar.php';
              </script>";
    }
} else {
    header("Location: listar.php");
}
exit();
?>
