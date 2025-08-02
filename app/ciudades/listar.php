<?php
require_once '../../conexion/db.php';

$sql = "SELECT * FROM ciudades";
$stmt = $conn->prepare($sql);
$stmt->execute();
$ciudades = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <title>Listar Ciudades</title>
</head>
<body>

<div class="container py-5">
    <h1>Listar Ciudades</h1>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Ciudad</th>
                <th>País</th>
                <th>Código Postal</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ciudades as $ciudad): ?>
                <tr>
                    <td><?php echo htmlspecialchars($ciudad['id_ciudad']); ?></td>
                    <td><?php echo htmlspecialchars($ciudad['nombre_ciudad']); ?></td>
                    <td><?php echo htmlspecialchars($ciudad['pais']); ?></td>
                    <td><?php echo htmlspecialchars($ciudad['codigo_postal']); ?></td>
                    <td>
                        <a href="editar.php?id=<?php echo $ciudad['id_ciudad']; ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="eliminar.php?id=<?php echo $ciudad['id_ciudad']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar esta ciudad?')">Eliminar</a>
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
