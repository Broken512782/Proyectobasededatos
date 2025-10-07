<!-- views/estudiantes/create.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Estudiante - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <h1>Crear Nuevo Estudiante</h1>
    <form method="POST" action="/?controller=estudiante&action=create">
        <label>RUT:</label>
        <input type="text" name="rut" required>
        <label>Nombre:</label>
        <input type="text" name="nombre" required>
        <label>Apellido:</label>
        <input type="text" name="apellido" required>
        <label>Fecha Nacimiento:</label>
        <input type="date" name="fecha_nacimiento" required>
        <label>Género:</label>
        <input type="text" name="genero" required>
        <label>Dirección:</label>
        <input type="text" name="direccion" required>
        <label>Usuario ID:</label>
        <input type="number" name="usuario_id" required>
        <button type="submit">Guardar</button>
    </form>
    <a href="/?controller=estudiante&action=index">Volver</a>
</body>
</html>