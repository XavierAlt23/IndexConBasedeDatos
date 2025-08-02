<?php
header('Content-Type: application/json');

// Conectar a la base de datos
require_once '../../conexion/db.php';

// Recibir datos por JSON
$request = json_decode(file_get_contents("php://input"), true);

// Validar que se recibió el ID
$id = isset($request['id']) ? $request['id'] : null;

if ($id === null) {
    echo json_encode(['error' => 'ID no proporcionado']);
    exit;
}

try {
    // Preparar la consulta
    $consulta = "SELECT * FROM usuarios WHERE id = :id";
    $stmt = $conn->prepare($consulta);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    // Obtener los resultados
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Imprimir datos recibidos
    echo json_encode($usuario ? $usuario : ['error' => 'Usuario no encontrado']);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Error en la base de datos: ' . $e->getMessage()]);
}
?>