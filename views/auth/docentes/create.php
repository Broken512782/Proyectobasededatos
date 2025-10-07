<!-- views/docentes/create.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Docente - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <h1>Crear Nuevo Docente</h1>
    <form method="POST" action="/?controller=docente&action=create">
        <label>RUT:</label>
        <input type="text" name="rut" required>
        <label>Nombre:</label>
        <input type="text" name="nombre" required>
        <label>Apellido:</label>
        <input type="text" name="apellido" required>
        <label>Especialidad:</label>
        <input type="text" name="especialidad" required>
        <label>Usuario ID:</label>
        <input type="number" name="usuario_id" required>
        <button type="submit">Guardar</button>
    </form>
    <a href="/?controller=docente&action=index">Volver</a>
</body>
</html>