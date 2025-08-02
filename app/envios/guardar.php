<?php

//conectar a la base de datos
require_once '../../conexion/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $estado_envios = $_POST['estado_envios'] ?? '';

    //ingresar datos en la base de datos
    $sql = "INSERT INTO envios (estado_envios) VALUES (:estado_envios)";
    //enviar variables con bindParam
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':estado_envios', $estado_envios);
    //ejecutar la consulta
    if ($stmt->execute()) {
        echo "<script>
                alert('Envío creado exitosamente');
                window.location.href = '../../index.html';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al crear el envío.');
                history.back();
              </script>";
    }
}
?>
