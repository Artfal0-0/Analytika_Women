<?php
require_once __DIR__ . '/../config/db.php';
exigirRol('creador');

$instructores = $pdo->query("SELECT id, nombre, cedula FROM usuarios WHERE rol IN ('creador', 'usuario') ORDER BY nombre ASC")->fetchAll();
$error = $_SESSION['flash_error'] ?? null;
$ok    = $_SESSION['flash_ok'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_ok']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pantalla 1 - Crear Curso</title>
    <link rel="stylesheet" href="/capacitacion_qa/assets/css/styles.css">
</head>
<body>
<nav class="navbar">
    <div><strong>Creador: <?= e($_SESSION['usuario']['nombre']) ?></strong></div>
    <div>
        <a href="/capacitacion_qa/vistas/crear_curso.php" class="active">1. Crear Curso</a>
        <a href="/capacitacion_qa/vistas/cursos.php">2. Cursos</a>
        <a href="/capacitacion_qa/vistas/registrar_evaluacion.php">3. Evaluaciones</a>
        <a href="/capacitacion_qa/vistas/certificado.php">5. Certificado</a>
        <a href="/capacitacion_qa/vistas/login.php?logout=1">Salir</a>
    </div>
</nav>
<main class="container">
    <div class="panel">
        <h1>Crear Curso de Capacitación</h1>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <?php if ($ok): ?><div class="alert alert-ok"><?= e($ok) ?></div><?php endif; ?>

        <form id="formCurso" action="/capacitacion_qa/api/crear_curso.php" method="POST" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <div class="grid-2">
                <div class="form-group">
                    <label for="nombre">Nombre de la capacitación *</label>
                    <input type="text" id="nombre" name="nombre" required maxlength="150">
                </div>
                <div class="form-group">
                    <label for="modalidad">Modalidad *</label>
                    <select id="modalidad" name="modalidad" required>
                        <option value="Presencial">Presencial</option>
                        <option value="Virtual">Virtual</option>
                        <option value="Híbrida">Híbrida</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tema">Tema de la capacitación *</label>
                    <input type="text" id="tema" name="tema" required maxlength="150">
                </div>
                <div class="form-group">
                    <label for="horas">Horas *</label>
                    <input type="number" id="horas" name="horas" min="1" max="1000" required>
                </div>
                <div class="form-group">
                    <label for="instructor_id">Instructor *</label>
                    <select id="instructor_id" name="instructor_id" required>
                        <option value="">-- Seleccione un instructor --</option>
                        <?php foreach ($instructores as $inst): ?>
                            <option value="<?= (int) $inst['id'] ?>"><?= e($inst['nombre']) ?> (C.I. <?= e($inst['cedula']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="url_informacion">Link de información del curso *</label>
                    <input type="url" id="url_informacion" name="url_informacion" required placeholder="https://...">
                </div>
                <div class="form-group">
                    <label for="fecha_inicio">Fecha inicio *</label>
                    <input type="date" id="fecha_inicio" name="fecha_inicio" required>
                </div>
                <div class="form-group">
                    <label for="fecha_fin">Fecha fin *</label>
                    <input type="date" id="fecha_fin" name="fecha_fin" required>
                </div>
                <div class="form-group">
                    <label for="logo">Logo del curso (JPG, PNG, WEBP - máx. 2MB) *</label>
                    <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp" required>
                </div>
            </div>
            <button type="submit" class="btn">Guardar curso</button>
        </form>
    </div>
</main>
<script src="/capacitacion_qa/assets/js/app.js"></script>
</body>
</html>