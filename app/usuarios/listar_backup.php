<?php
require_once '../../conexion/db.php';

$sql = "SELECT * FROM usuarios";
$stmt = $conn->prepare($sql);
$stmt->execute();
$usuarios = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <title>Listar usuarios</title>
</head>
<body>

<div class="container py-5">
    <h1>Listar usuarios</h1>

    <table class="table" id="tabla_usuarios">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Edad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?php echo htmlspecialchars($usuario['id']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['edad']); ?></td>
                    <td>
                        <a href="editar.php?id=<?php echo $usuario['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="eliminar.php?id=<?php echo $usuario['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="../../index.html" class="btn btn-secondary">Volver al inicio</a>
</div>

<script src="../../public/lib/bootstrap-5.3.7-dist/js/bootstrap.bundle.min.js"></script>


    <script>
        var tablaUsuarios = document.getElementById('tabla_usuarios');
        if (tablaUsuarios) {
            tablaUsuarios.addEventListener('click', function(event) {
                if (event.target.classList.contains('btn-editar-usuario')) {
                    var id = event.target.dataset.id;
                    console.log('Editando usuario con ID:', id);
                    
                    fetch('buscar_usuario.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ id: id })
                    })
                    .then(function(response) {
                        console.log('Response status:', response.status);
                        if (!response.ok) {
                            throw new Error('Network response was not ok: ' + response.status);
                        }
                        return response.text(); // Primero obtenemos como texto para debug
                    })
                    .then(function(text) {
                        console.log('Response text:', text);
                        try {
                            var data = JSON.parse(text);
                            console.log('Parsed data:', data);
                            
                            if (data.error) {
                                alert('Error: ' + data.error);
                            } else {
                                // Aquí puedes manejar los datos del usuario
                                // Por ejemplo, redirigir a la página de edición
                                window.location.href = 'editar.php?id=' + id;
                            }
                        } catch (parseError) {
                            console.error('JSON parse error:', parseError);
                            console.log('Raw response:', text);
                            alert('Error al procesar la respuesta del servidor');
                        }
                    })
                    .catch(function(error) {
                        console.error('Fetch error:', error);
                        alert('Error de conexión: ' + error.message);
                    });
                }
            });
        }
    </script>
</body>
</html>