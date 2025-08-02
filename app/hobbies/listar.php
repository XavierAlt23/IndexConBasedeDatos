<?php
require_once '../../conexion/db.php';

$sql = "SELECT * FROM hobbies";
$stmt = $conn->prepare($sql);
$stmt->execute();
$hobbies = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <title>Listar Hobbies</title>
</head>
<body>

<div class="container py-5">
    <h1>Listar Hobbies</h1>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Categoría</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($hobbies as $hobbie): ?>
                <tr>
                    <td><?php echo htmlspecialchars($hobbie['id_hobbie']); ?></td>
                    <td><?php echo htmlspecialchars($hobbie['nombre_hobbie']); ?></td>
                    <td><?php echo htmlspecialchars($hobbie['descripcion_hobbie']); ?></td>
                    <td><?php echo htmlspecialchars($hobbie['categoria_hobbie']); ?></td>
                    <td>
                        <a href="editar.php?id=<?php echo $hobbie['id_hobbie']; ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="eliminar.php?id=<?php echo $hobbie['id_hobbie']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este hobbie?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="../../index.html" class="btn btn-secondary">Volver al inicio</a>
</div>

<script src="../../public/lib/bootstrap-5.3.7-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
