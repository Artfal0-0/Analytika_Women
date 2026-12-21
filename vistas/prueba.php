<?php
require_once __DIR__ . '/../config/db.php';
exigirSesion();

$cursoId = filter_input(INPUT_GET, 'curso_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$cursoId) {
    $_SESSION['flash_error'] = 'Curso no especificado.';
    header('Location: /capacitacion_qa/vistas/cursos.php');
    exit;
}

$stmtCurso = $pdo->prepare('SELECT id, nombre, tema FROM cursos WHERE id = :id LIMIT 1');
$stmtCurso->execute(['id' => $cursoId]);
$curso = $stmtCurso->fetch();
if (!$curso) {
    $_SESSION['flash_error'] = 'Curso inexistente.';
    header('Location: /capacitacion_qa/vistas/cursos.php');
    exit;
}

$stmtPreg = $pdo->prepare('SELECT id, enunciado FROM preguntas WHERE curso_id = :curso_id ORDER BY id ASC');
$stmtPreg->execute(['curso_id' => $cursoId]);
$preguntas = $stmtPreg->fetchAll();

$resultado = $_SESSION['ultimo_resultado'] ?? null;
unset($_SESSION['ultimo_resultado']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pantalla 4 - Prueba de Capacitación</title>
    <link rel="stylesheet" href="/capacitacion_qa/assets/css/styles.css">
</head>
<body>
<nav class="navbar">
    <div><strong>Usuario: <?= e($_SESSION['usuario']['nombre']) ?></strong></div>
    <div>
        <a href="/capacitacion_qa/vistas/cursos.php">2. Cursos</a>
        <a href="/capacitacion_qa/vistas/certificado.php">5. Certificado</a>
        <a href="/capacitacion_qa/vistas/login.php?logout=1">Salir</a>
    </div>
</nav>
<main class="container">
    <div class="panel evaluation-panel">
        <header class="page-header compact">
            <div>
                <span class="page-eyebrow">Evaluación del curso</span>
                <h1><?= e($curso['nombre']) ?></h1>
                <p><strong>Tema:</strong> <?= e($curso['tema']) ?></p>
            </div>
        </header>

        <?php if ($resultado): ?>
            <div class="result-card <?= $resultado['aprobado'] ? 'result-approved' : 'result-not-approved' ?>">
                <div class="result-score">
                    <strong><?= e(number_format((float)$resultado['calificacion'], 0)) ?></strong>
                    <span>/ 100</span>
                </div>
                <div class="result-info">
                    <span>Resultado de la evaluación</span>
                    <h2><?= $resultado['aprobado'] ? 'Aprobado' : 'No aprobado' ?></h2>
                    <p><?= (int)$resultado['aciertos'] ?> respuestas correctas de <?= (int)$resultado['total'] ?> preguntas</p>
                </div>
                <?php if ($resultado['aprobado']): ?>
                    <a class="btn" href="/capacitacion_qa/vistas/certificado.php">Descargar certificado</a>
                <?php else: ?>
                    <a class="btn btn-secondary" href="/capacitacion_qa/vistas/cursos.php">Volver a cursos</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($preguntas)): ?>
            <p class="alert alert-error">Este curso aún no tiene preguntas registradas.</p>
        <?php else: ?>
            <form action="/capacitacion_qa/api/evaluar.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="curso_id" value="<?= (int) $curso['id'] ?>">

                <?php foreach ($preguntas as $idx => $preg): ?>
                    <div class="pregunta-box">
                        <p><strong><?= ($idx + 1) ?>. <?= e($preg['enunciado']) ?></strong></p>
                        <div class="radio-inline">
                            <label><input type="radio" name="respuestas[<?= (int)$preg['id'] ?>]" value="1" required> Verdadero</label>
                            <label><input type="radio" name="respuestas[<?= (int)$preg['id'] ?>]" value="0" required> Falso</label>
                        </div>
                    </div>
                <?php endforeach; ?>

                <button type="submit" class="btn">Enviar evaluación</button>
            </form>
        <?php endif; ?>
    </div>
</main>
</body>
</html>