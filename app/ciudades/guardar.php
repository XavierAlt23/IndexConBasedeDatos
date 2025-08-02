<?php

//conectar a la base de datos
require_once '../../conexion/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_ciudad = $_POST['nombre_ciudad'] ?? '';
    $pais = $_POST['pais'] ?? '';
    $codigo_postal = $_POST['codigo_postal'] ?? '';

    //ingresar datos en la base de datos
    $sql = "INSERT INTO ciudades (nombre_ciudad, pais, codigo_postal) VALUES (:nombre_ciudad, :pais, :codigo_postal)";
    //enviar variables con bindParam
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nombre_ciudad', $nombre_ciudad);
    $stmt->bindParam(':pais', $pais);
    $stmt->bindParam(':codigo_postal', $codigo_postal);
    //ejecutar la consulta
    if ($stmt->execute()) {
        echo "<script>
                alert('Ciudad creada exitosamente');
                window.location.href = '../../index.html';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al crear la ciudad.');
                history.back();
              </script>";
    }
}
?>
