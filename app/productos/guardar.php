<?php

//conectar a la base de datos
require_once '../../conexion/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_producto = $_POST['nombre_producto'] ?? '';
    $estado_producto = $_POST['estado_producto'] ?? '';

    //ingresar datos en la base de datos
    $sql = "INSERT INTO productos (nombre_producto, estado_producto) VALUES (:nombre_producto, :estado_producto)";
    //enviar variables con bindParam
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nombre_producto', $nombre_producto);
    $stmt->bindParam(':estado_producto', $estado_producto);
    //ejecutar la consulta
    if ($stmt->execute()) {
        echo "<script>
                alert('Producto creado exitosamente');
                window.location.href = '../../index.html';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al crear el producto.');
                history.back();
              </script>";
    }
}
?>
