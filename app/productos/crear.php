<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Producto</title>
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
</head>
<body>

    <div class="container py-5">
        <h1>Crear Producto</h1>
        <form action="./guardar.php" method="POST">
            <div class="mb-3">
                <label for="nombre_producto" class="form-label">Nombre del Producto</label>
                <input type="text" class="form-control" id="nombre_producto" name="nombre_producto" required>
            </div>
            <div class="mb-3">
                <label for="estado_producto" class="form-label">Estado del Producto</label>
                <select class="form-control" id="estado_producto" name="estado_producto" required>
                    <option value="">Seleccionar estado</option>
                    <option value="Activo">Activo</option>
                    <option value="Inactivo">Inactivo</option>
                    <option value="Descontinuado">Descontinuado</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Crear Producto</button>
            <a href="../../index.html" class="btn btn-secondary">Volver al inicio</a>
        </form>
    </div>
    
</body>
</html>
