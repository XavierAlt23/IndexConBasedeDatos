<?php

//conectar a la base de datos
require_once '../../conexion/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_hobbie = $_POST['nombre_hobbie'] ?? '';
    $descripcion_hobbie = $_POST['descripcion_hobbie'] ?? '';
    $categoria_hobbie = $_POST['categoria_hobbie'] ?? '';

    //ingresar datos en la base de datos
    $sql = "INSERT INTO hobbies (nombre_hobbie, descripcion_hobbie, categoria_hobbie) VALUES (:nombre_hobbie, :descripcion_hobbie, :categoria_hobbie)";
    //enviar variables con bindParam
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nombre_hobbie', $nombre_hobbie);
    $stmt->bindParam(':descripcion_hobbie', $descripcion_hobbie);
    $stmt->bindParam(':categoria_hobbie', $categoria_hobbie);
    //ejecutar la consulta
    if ($stmt->execute()) {
        echo "<script>
                alert('Hobbie creado exitosamente');
                window.location.href = '../../index.html';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al crear el hobbie.');
                history.back();
              </script>";
    }
}
?>
