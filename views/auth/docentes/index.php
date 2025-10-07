<!-- views/docentes/index.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Docentes - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <h1>Lista de Docentes</h1>
    <a href="/?controller=docente&action=create">Agregar Docente</a>
    <ul>
        <?php foreach ($docentes as $docente): ?>
            <li>
                <?= htmlspecialchars($docente->getNombre()) . ' ' . htmlspecialchars($docente->getApellido()) ?> (RUT: <?= htmlspecialchars($docente->getRut()) ?>)
                <a href="/?controller=docente&action=edit&rut=<?= urlencode($docente->getRut()) ?>">Editar</a>
                <a href="/?controller=docente&action=delete&rut=<?= urlencode($docente->getRut()) ?>" onclick="return confirm('¿Seguro que quieres eliminar?');">Eliminar</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>