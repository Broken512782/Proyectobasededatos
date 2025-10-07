<!-- views/admin/dashboard.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <h1>Panel de Administración</h1>
    <a href="/?controller=admin&action=manage-users">Gestionar Usuarios</a>
    <a href="/?controller=admin&action=manage-resources">Gestionar Recursos</a>
    <h2>Usuarios</h2>
    <ul>
        <?php foreach ($usuarios as $usuario): ?>
            <li><?= htmlspecialchars($usuario->getCorreo()) ?> (Rol ID: <?= htmlspecialchars($usuario->getRolId()) ?>)</li>
        <?php endforeach; ?>
    </ul>
    <h2>Recursos</h2>
    <ul>
        <?php foreach ($recursos as $recurso): ?>
            <li><?= htmlspecialchars($recurso->getNombre()) ?> (Tipo: <?= htmlspecialchars($recurso->getTipo()) ?>, Estado: <?= htmlspecialchars($recurso->getEstado()) ?>)</li>
        <?php endforeach; ?>
    </ul>
    <a href="/?controller=auth&action=logout">Cerrar Sesión</a>
</body>
</html>