<!-- views/docentes/edit.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Docente - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <h1>Editar Docente</h1>
    <form method="POST" action="/?controller=docente&action=edit&rut=<?= urlencode($docente->getRut()) ?>">
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($docente->getNombre()) ?>" required>
        <label>Apellido:</label>
        <input type="text" name="apellido" value="<?= htmlspecialchars($docente->getApellido()) ?>" required>
        <label>Especialidad:</label>
        <input type="text" name="especialidad" value="<?= htmlspecialchars($docente->getEspecialidad()) ?>" required>
        <label>Usuario ID:</label>
        <input type="number" name="usuario_id" value="<?= htmlspecialchars($docente->getUsuarioId()) ?>" required>
        <button type="submit">Actualizar</button>
    </form>
    <a href="/?controller=docente&action=index">Volver</a>
</body>
</html>