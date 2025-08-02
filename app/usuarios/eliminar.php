<?php
require_once '../../conexion/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Eliminar el usuario
    $sql = "DELETE FROM usuarios WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Usuario eliminado exitosamente');
                window.location.href = 'listar.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al eliminar el usuario.');
                window.location.href = 'listar.php';
              </script>";
    }
} else {
    header("Location: listar.php");
}
exit();
?>
