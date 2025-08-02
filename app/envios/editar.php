<?php
require_once '../../conexion/db.php';

// Obtener el envío a editar
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM envios WHERE id_envios = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $envio = $stmt->fetch();
    
    if (!$envio) {
        header("Location: listar.php");
        exit();
    }
} else {
    header("Location: listar.php");
    exit();
}

// Procesar el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $estado_envios = $_POST['estado_envios'] ?? '';
    
    $sql = "UPDATE envios SET estado_envios = :estado_envios WHERE id_envios = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':estado_envios', $estado_envios);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Envío actualizado exitosamente');
                window.location.href = 'listar.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al actualizar el envío.');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Envío</title>
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
</head>
<body>

    <div class="container py-5">
        <h1>Editar Envío</h1>
        <form method="POST">
            <div class="mb-3">
                <label for="estado_envios" class="form-label">Estado del Envío</label>
                <select class="form-control" id="estado_envios" name="estado_envios" required>
                    <option value="Pendiente" <?php echo ($envio['estado_envios'] == 'Pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                    <option value="En Tránsito" <?php echo ($envio['estado_envios'] == 'En Tránsito') ? 'selected' : ''; ?>>En Tránsito</option>
                    <option value="Entregado" <?php echo ($envio['estado_envios'] == 'Entregado') ? 'selected' : ''; ?>>Entregado</option>
                    <option value="Cancelado" <?php echo ($envio['estado_envios'] == 'Cancelado') ? 'selected' : ''; ?>>Cancelado</option>
                    <option value="Devuelto" <?php echo ($envio['estado_envios'] == 'Devuelto') ? 'selected' : ''; ?>>Devuelto</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Envío</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
    
</body>
</html>
