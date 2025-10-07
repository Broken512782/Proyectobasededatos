<!-- views/estudiantes/edit.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Estudiante - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <h1>Editar Estudiante</h1>
    <form method="POST" action="/?controller=estudiante&action=edit&rut=<?= urlencode($estudiante->getRut()) ?>">
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($estudiante->getNombre()) ?>" required>
        <label>Apellido:</label>
        <input type="text" name="apellido" value="<?= htmlspecialchars($estudiante->getApellido()) ?>" required>
        <label>Fecha Nacimiento:</label>
        <input type="date" name="fecha_nacimiento" value="<?= htmlspecialchars($estudiante->getFechaNacimiento()) ?>" required>
        <label>Género:</label>
        <input type="text" name="genero" value="<?= htmlspecialchars($estudiante->getGenero()) ?>" required>
        <label>Dirección:</label>
        <input type="text" name="direccion" value="<?= htmlspecialchars($estudiante->getDireccion()) ?>" required>
        <label>Usuario ID:</label>
        <input type="number" name="usuario_id" value="<?= htmlspecialchars($estudiante->getUsuarioId()) ?>" required>
        <button type="submit">Actualizar</button>
    </form>
    <a href="/?controller=estudiante&action=index">Volver</a>
</body>
</html>