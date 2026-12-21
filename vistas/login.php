<?php
require_once __DIR__ . '/../config/db.php';
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: /capacitacion_qa/vistas/login.php');
    exit;
}
$error = $_SESSION['flash_error'] ?? null;
$ok    = $_SESSION['flash_ok'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_ok']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="/capacitacion_qa/assets/css/styles.css">
</head>
<body>
<nav class="navbar">
    <div><strong>Sistema de Capacitación</strong></div>
    <div>
        <a href="/capacitacion_qa/vistas/login.php" class="active">Iniciar Sesión</a>
        <a href="/capacitacion_qa/vistas/registro.php">Registrarse</a>
    </div>
</nav>
<main class="container">
    <div class="panel" style="max-width: 460px; margin: 0 auto;">
        <h1>Iniciar Sesión</h1>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <?php if ($ok): ?><div class="alert alert-ok"><?= e($ok) ?></div><?php endif; ?>

        <form action="/capacitacion_qa/api/auth.php" method="POST">
            <input type="hidden" name="accion" value="login">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <div class="form-group">
                <label for="gmail">Correo Gmail</label>
                <input type="email" id="gmail" name="gmail" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">Entrar</button>
        </form>
    </div>
</main>
</body>
</html>