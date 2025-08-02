<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Hobbie</title>
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
</head>
<body>

    <div class="container py-5">
        <h1>Crear Hobbie</h1>
        <form action="./guardar.php" method="POST">
            <div class="mb-3">
                <label for="nombre_hobbie" class="form-label">Nombre del Hobbie</label>
                <input type="text" class="form-control" id="nombre_hobbie" name="nombre_hobbie" required>
            </div>
            <div class="mb-3">
                <label for="descripcion_hobbie" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion_hobbie" name="descripcion_hobbie" rows="3" maxlength="100" required></textarea>
            </div>
            <div class="mb-3">
                <label for="categoria_hobbie" class="form-label">Categoría</label>
                <select class="form-control" id="categoria_hobbie" name="categoria_hobbie" required>
                    <option value="">Seleccionar categoría</option>
                    <option value="Deportes">Deportes</option>
                    <option value="Arte">Arte</option>
                    <option value="Música">Música</option>
                    <option value="Lectura">Lectura</option>
                    <option value="Tecnología">Tecnología</option>
                    <option value="Cocina">Cocina</option>
                    <option value="Otros">Otros</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Crear Hobbie</button>
            <a href="../../index.html" class="btn btn-secondary">Volver al inicio</a>
        </form>
    </div>
    
</body>
</html>
