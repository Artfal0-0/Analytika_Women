<?php
require_once __DIR__ . '/../config/db.php';
exigirRol('creador');

$cursos = $pdo->query("SELECT id, nombre FROM cursos ORDER BY nombre ASC")->fetchAll();
$error = $_SESSION['flash_error'] ?? null;
$ok    = $_SESSION['flash_ok'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_ok']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pantalla 3 - Registrar Evaluación</title>
    <link rel="stylesheet" href="/capacitacion_qa/assets/css/styles.css">
</head>
<body>
<nav class="navbar">
    <div><strong>Creador: <?= e($_SESSION['usuario']['nombre']) ?></strong></div>
    <div>
        <a href="/capacitacion_qa/vistas/crear_curso.php">1. Crear Curso</a>
        <a href="/capacitacion_qa/vistas/cursos.php">2. Cursos</a>
        <a href="/capacitacion_qa/vistas/registrar_evaluacion.php" class="active">3. Evaluaciones</a>
        <a href="/capacitacion_qa/vistas/certificado.php">5. Certificado</a>
        <a href="/capacitacion_qa/vistas/login.php?logout=1">Salir</a>
    </div>
</nav>
<main class="container">
    <div class="panel">
        <h1>Registro de Preguntas (Verdadero o Falso)</h1>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <?php if ($ok): ?><div class="alert alert-ok"><?= e($ok) ?></div><?php endif; ?>

        <form action="/capacitacion_qa/api/crear_pregunta.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <div class="form-group">
                <label for="curso_id">Curso de capacitación *</label>
                <select id="curso_id" name="curso_id" required>
                    <option value="">-- Seleccione un curso --</option>
                    <?php foreach ($cursos as $c): ?>
                        <option value="<?= (int) $c['id'] ?>"><?= e($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="enunciado">Enunciado de la pregunta *</label>
                <textarea id="enunciado" name="enunciado" rows="3" required maxlength="600"></textarea>
            </div>

            <div class="form-group">
                <label>Respuesta correcta (se guarda como Verdadero/Falso en una sola columna) *</label>
                <div class="radio-inline">
                    <label><input type="radio" name="respuesta_correcta" value="1" required> Verdadero</label>
                    <label><input type="radio" name="respuesta_correcta" value="0" required> Falso</label>
                </div>
            </div>

            <button type="submit" class="btn">Guardar pregunta</button>
        </form>
    </div>
</main>
</body>
</html>