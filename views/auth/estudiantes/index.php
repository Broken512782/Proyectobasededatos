<!-- views/estudiantes/index.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estudiantes - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <h1>Lista de Estudiantes</h1>
    <a href="/?controller=estudiante&action=create">Agregar Estudiante</a>
    <ul>
        <?php foreach ($estudiantes as $estudiante): ?>
            <li>
                <?= htmlspecialchars($estudiante->getNombre()) . ' ' . htmlspecialchars($estudiante->getApellido()) ?> (RUT: <?= htmlspecialchars($estudiante->getRut()) ?>)
                <a href="/?controller=estudiante&action=edit&rut=<?= urlencode($estudiante->getRut()) ?>">Editar</a>
                <a href="/?controller=estudiante&action=delete&rut=<?= urlencode($estudiante->getRut()) ?>" onclick="return confirm('¿Seguro que quieres eliminar?');">Eliminar</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>