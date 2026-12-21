<?php
require_once __DIR__ . '/../config/db.php';
$error = $_SESSION['flash_error'] ?? null;
$ok    = $_SESSION['flash_ok'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_ok']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="/capacitacion_qa/assets/css/styles.css">
</head>
<body>
<nav class="navbar">
    <div><strong>Sistema de Capacitación</strong></div>
    <div>
        <a href="/capacitacion_qa/vistas/login.php">Iniciar Sesión</a>
        <a href="/capacitacion_qa/vistas/registro.php" class="active">Registrarse</a>
    </div>
</nav>
<main class="container">
    <div class="panel">
        <h1>Registro de Cuenta</h1>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <?php if ($ok): ?><div class="alert alert-ok"><?= e($ok) ?></div><?php endif; ?>

        <form id="formRegistro" action="/capacitacion_qa/api/auth.php" method="POST" novalidate>
            <input type="hidden" name="accion" value="registro">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <div class="grid-2">
                <div class="form-group">
                    <label for="nombre">Nombre completo *</label>
                    <input type="text" id="nombre" name="nombre" required maxlength="120">
                </div>
                <div class="form-group">
                    <label for="cedula">Cédula *</label>
                    <input type="text" id="cedula" name="cedula" required maxlength="10" inputmode="numeric">
                </div>
                <div class="form-group">
                    <label for="numero">Número de teléfono *</label>
                    <input type="text" id="numero" name="numero" required maxlength="15" inputmode="numeric">
                </div>
                <div class="form-group">
                    <label for="gmail">Correo Gmail *</label>
                    <input type="email" id="gmail" name="gmail" required maxlength="150" placeholder="usuario@gmail.com">
                </div>
                <div class="form-group">
                    <label for="direccion">Dirección *</label>
                    <input type="text" id="direccion" name="direccion" required maxlength="200">
                </div>
                <div class="form-group">
                    <label for="fecha_nacimiento">Fecha de nacimiento *</label>
                    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
                </div>
                <div class="form-group">
                    <label for="rol">Tipo de cuenta *</label>
                    <select id="rol" name="rol" required>
                        <option value="usuario">Usuario (Estudiante / Evaluado)</option>
                        <option value="creador">Creador (Administrador / Instructor)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña (mín. 6 caracteres) *</label>
                    <input type="password" id="password" name="password" required minlength="6">
                </div>
            </div>
            <button type="submit" class="btn">Registrar cuenta</button>
        </form>
    </div>
</main>
<script src="/capacitacion_qa/assets/js/app.js"></script>
</body>
</html>