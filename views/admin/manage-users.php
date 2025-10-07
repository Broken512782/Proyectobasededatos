<!-- views/admin/manage-users.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Usuarios - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <h1>Gestionar Usuarios</h1>
    <form method="POST" action="/?controller=admin&action=manage-users">
        <label>Correo:</label>
        <input type="email" name="correo" required>
        <label>Contraseña:</label>
        <input type="password" name="contrasena" required>
        <label>Rol ID:</label>
        <input type="number" name="rol_id" required>
        <button type="submit">Agregar Usuario</button>
    </form>
    <ul>
        <?php foreach ($usuarios as $usuario): ?>
            <li><?= htmlspecialchars($usuario->getCorreo()) ?> (Rol ID: <?= htmlspecialchars($usuario->getRolId()) ?>)</li>
        <?php endforeach; ?>
    </ul>
    <a href="/?controller=admin&action=dashboard">Volver</a>
</body>
</html>