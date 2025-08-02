<?php
require_once '../../conexion/db.php';

// Obtener el producto a editar
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM productos WHERE id_producto = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $producto = $stmt->fetch();
    
    if (!$producto) {
        header("Location: listar.php");
        exit();
    }
} else {
    header("Location: listar.php");
    exit();
}

// Procesar el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_producto = $_POST['nombre_producto'] ?? '';
    $estado_producto = $_POST['estado_producto'] ?? '';
    
    $sql = "UPDATE productos SET nombre_producto = :nombre_producto, estado_producto = :estado_producto WHERE id_producto = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nombre_producto', $nombre_producto);
    $stmt->bindParam(':estado_producto', $estado_producto);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Producto actualizado exitosamente');
                window.location.href = 'listar.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al actualizar el producto.');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
</head>
<body>

    <div class="container py-5">
        <h1>Editar Producto</h1>
        <form method="POST">
            <div class="mb-3">
                <label for="nombre_producto" class="form-label">Nombre del Producto</label>
                <input type="text" class="form-control" id="nombre_producto" name="nombre_producto" value="<?php echo htmlspecialchars($producto['nombre_producto']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="estado_producto" class="form-label">Estado del Producto</label>
                <select class="form-control" id="estado_producto" name="estado_producto" required>
                    <option value="Activo" <?php echo ($producto['estado_producto'] == 'Activo') ? 'selected' : ''; ?>>Activo</option>
                    <option value="Inactivo" <?php echo ($producto['estado_producto'] == 'Inactivo') ? 'selected' : ''; ?>>Inactivo</option>
                    <option value="Descontinuado" <?php echo ($producto['estado_producto'] == 'Descontinuado') ? 'selected' : ''; ?>>Descontinuado</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Producto</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
    
</body>
</html>
