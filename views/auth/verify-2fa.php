<!-- views/auth/verify-2fa.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificación 2FA - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <h1>Verificación de Dos Factores</h1>
    <?php if (isset($_SESSION['error'])): ?>
        <p class="error"><?= $_SESSION['error']; ?></p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    <form method="POST" action="/?controller=auth&action=verifyTwoFactor">
        <label>Código 2FA:</label>
        <input type="text" name="code" required>
        <button type="submit">Verificar</button>
    </form>
</body>
</html>