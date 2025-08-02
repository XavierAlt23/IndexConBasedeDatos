<?php
require_once '../../conexion/db.php';

// Obtener el hobbie a editar
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM hobbies WHERE id_hobbie = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $hobbie = $stmt->fetch();
    
    if (!$hobbie) {
        header("Location: listar.php");
        exit();
    }
} else {
    header("Location: listar.php");
    exit();
}

// Procesar el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_hobbie = $_POST['nombre_hobbie'] ?? '';
    $descripcion_hobbie = $_POST['descripcion_hobbie'] ?? '';
    $categoria_hobbie = $_POST['categoria_hobbie'] ?? '';
    
    $sql = "UPDATE hobbies SET nombre_hobbie = :nombre_hobbie, descripcion_hobbie = :descripcion_hobbie, categoria_hobbie = :categoria_hobbie WHERE id_hobbie = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nombre_hobbie', $nombre_hobbie);
    $stmt->bindParam(':descripcion_hobbie', $descripcion_hobbie);
    $stmt->bindParam(':categoria_hobbie', $categoria_hobbie);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Hobbie actualizado exitosamente');
                window.location.href = 'listar.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al actualizar el hobbie.');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Hobbie</title>
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
</head>
<body>

    <div class="container py-5">
        <h1>Editar Hobbie</h1>
        <form method="POST">
            <div class="mb-3">
                <label for="nombre_hobbie" class="form-label">Nombre del Hobbie</label>
                <input type="text" class="form-control" id="nombre_hobbie" name="nombre_hobbie" value="<?php echo htmlspecialchars($hobbie['nombre_hobbie']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="descripcion_hobbie" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion_hobbie" name="descripcion_hobbie" rows="3" maxlength="100" required><?php echo htmlspecialchars($hobbie['descripcion_hobbie']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="categoria_hobbie" class="form-label">Categoría</label>
                <select class="form-control" id="categoria_hobbie" name="categoria_hobbie" required>
                    <option value="Deportes" <?php echo ($hobbie['categoria_hobbie'] == 'Deportes') ? 'selected' : ''; ?>>Deportes</option>
                    <option value="Arte" <?php echo ($hobbie['categoria_hobbie'] == 'Arte') ? 'selected' : ''; ?>>Arte</option>
                    <option value="Música" <?php echo ($hobbie['categoria_hobbie'] == 'Música') ? 'selected' : ''; ?>>Música</option>
                    <option value="Lectura" <?php echo ($hobbie['categoria_hobbie'] == 'Lectura') ? 'selected' : ''; ?>>Lectura</option>
                    <option value="Tecnología" <?php echo ($hobbie['categoria_hobbie'] == 'Tecnología') ? 'selected' : ''; ?>>Tecnología</option>
                    <option value="Cocina" <?php echo ($hobbie['categoria_hobbie'] == 'Cocina') ? 'selected' : ''; ?>>Cocina</option>
                    <option value="Otros" <?php echo ($hobbie['categoria_hobbie'] == 'Otros') ? 'selected' : ''; ?>>Otros</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Hobbie</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
    
</body>
</html>
