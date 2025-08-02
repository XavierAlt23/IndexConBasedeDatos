<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Envío</title>
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
</head>
<body>

    <div class="container py-5">
        <h1>Crear Envío</h1>
        <form action="./guardar.php" method="POST">
            <div class="mb-3">
                <label for="estado_envios" class="form-label">Estado del Envío</label>
                <select class="form-control" id="estado_envios" name="estado_envios" required>
                    <option value="">Seleccionar estado</option>
                    <option value="Pendiente">Pendiente</option>
                    <option value="En Tránsito">En Tránsito</option>
                    <option value="Entregado">Entregado</option>
                    <option value="Cancelado">Cancelado</option>
                    <option value="Devuelto">Devuelto</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Crear Envío</button>
            <a href="../../index.html" class="btn btn-secondary">Volver al inicio</a>
        </form>
    </div>
    
</body>
</html>
