<?php
require_once '../../conexion/db.php';

// Obtener la ciudad a editar
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM ciudades WHERE id_ciudad = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $ciudad = $stmt->fetch();
    
    if (!$ciudad) {
        header("Location: listar.php");
        exit();
    }
} else {
    header("Location: listar.php");
    exit();
}

// Procesar el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_ciudad = $_POST['nombre_ciudad'] ?? '';
    $pais = $_POST['pais'] ?? '';
    $codigo_postal = $_POST['codigo_postal'] ?? '';
    
    $sql = "UPDATE ciudades SET nombre_ciudad = :nombre_ciudad, pais = :pais, codigo_postal = :codigo_postal WHERE id_ciudad = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nombre_ciudad', $nombre_ciudad);
    $stmt->bindParam(':pais', $pais);
    $stmt->bindParam(':codigo_postal', $codigo_postal);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Ciudad actualizada exitosamente');
                window.location.href = 'listar.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al actualizar la ciudad.');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Ciudad</title>
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
</head>
<body>

    <div class="container py-5">
        <h1>Editar Ciudad</h1>
        <form method="POST">
            <div class="mb-3">
                <label for="nombre_ciudad" class="form-label">Nombre de la Ciudad</label>
                <input type="text" class="form-control" id="nombre_ciudad" name="nombre_ciudad" value="<?php echo htmlspecialchars($ciudad['nombre_ciudad']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="pais" class="form-label">País</label>
                <input type="text" class="form-control" id="pais" name="pais" value="<?php echo htmlspecialchars($ciudad['pais']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="codigo_postal" class="form-label">Código Postal</label>
                <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" value="<?php echo htmlspecialchars($ciudad['codigo_postal']); ?>" maxlength="4" required>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Ciudad</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
    
</body>
</html>
