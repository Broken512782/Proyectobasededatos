<!-- views/admin/manage-resources.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Recursos - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <h1>Gestionar Recursos</h1>
    <form method="POST" action="/?controller=admin&action=manage-resources">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>
        <label>Tipo:</label>
        <input type="text" name="tipo" required>
        <label>Estado:</label>
        <input type="text" name="estado" required>
        <button type="submit">Agregar Recurso</button>
    </form>
    <ul>
        <?php foreach ($recursos as $recurso): ?>
            <li><?= htmlspecialchars($recurso->getNombre()) ?> (Tipo: <?= htmlspecialchars($recurso->getTipo()) ?>, Estado: <?= htmlspecialchars($recurso->getEstado()) ?>)</li>
        <?php endforeach; ?>
    </ul>
    <a href="/?controller=admin&action=dashboard">Volver</a>
</body>
</html>