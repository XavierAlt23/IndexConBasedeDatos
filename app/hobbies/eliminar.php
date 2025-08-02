<?php
require_once '../../conexion/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Eliminar el hobbie
    $sql = "DELETE FROM hobbies WHERE id_hobbie = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Hobbie eliminado exitosamente');
                window.location.href = 'listar.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al eliminar el hobbie.');
                window.location.href = 'listar.php';
              </script>";
    }
} else {
    header("Location: listar.php");
}
exit();
?>
