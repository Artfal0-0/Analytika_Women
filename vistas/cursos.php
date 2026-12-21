<?php
require_once __DIR__ . '/../config/db.php';
exigirSesion();

$rol = $_SESSION['usuario']['rol'];
$ok  = $_SESSION['flash_ok'] ?? null;
$err = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_ok'], $_SESSION['flash_error']);

$cursos = $pdo->query("
    SELECT c.*, u.nombre AS instructor_nombre,
           (SELECT COUNT(*) FROM preguntas p WHERE p.curso_id = c.id) AS total_preguntas
    FROM cursos c
    INNER JOIN usuarios u ON u.id = c.instructor_id
    ORDER BY c.id DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pantalla 2 - Cursos Disponibles</title>
    <link rel="stylesheet" href="/capacitacion_qa/assets/css/styles.css?v=20261220">
</head>
<body>
<nav class="navbar">
    <div><strong><?= e(ucfirst($rol)) ?>: <?= e($_SESSION['usuario']['nombre']) ?></strong></div>
    <div>
        <?php if ($rol === 'creador'): ?>
            <a href="/capacitacion_qa/vistas/crear_curso.php">1. Crear Curso</a>
        <?php endif; ?>
        <a href="/capacitacion_qa/vistas/cursos.php" class="active">2. Cursos</a>
        <?php if ($rol === 'creador'): ?>
            <a href="/capacitacion_qa/vistas/registrar_evaluacion.php">3. Evaluaciones</a>
        <?php endif; ?>
        <a href="/capacitacion_qa/vistas/certificado.php">5. Certificado</a>
        <a href="/capacitacion_qa/vistas/login.php?logout=1">Salir</a>
    </div>
</nav>
<main class="container">
    <header class="page-header">
        <div>
            <span class="page-eyebrow">Catálogo disponible</span>
            <h1>Cursos de Capacitación</h1>
            <p>Consulta la información, revisa los datos de cada curso y realiza la evaluación correspondiente.</p>
        </div>
        <div class="course-count">
            <strong><?= count($cursos) ?></strong>
            <span><?= count($cursos) === 1 ? 'curso disponible' : 'cursos disponibles' ?></span>
        </div>
    </header>
    <?php if ($ok): ?><div class="alert alert-ok"><?= e($ok) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>

    <?php if (empty($cursos)): ?>
        <div class="panel">No hay cursos registrados todavía.</div>
    <?php else: ?>
        <div class="cards-grid">
            <?php foreach ($cursos as $curso): ?>
                <article class="curso-card">
                    <div class="curso-logo">
                        <img src="<?= e($curso['logo_path']) ?>" alt="Logo de <?= e($curso['nombre']) ?>">
                    </div>
                    <div class="curso-content">
                        <div class="curso-heading">
                            <div>
                                <span class="curso-topic"><?= e($curso['tema']) ?></span>
                                <h3><?= e($curso['nombre']) ?></h3>
                            </div>
                            <span class="status-badge"><?= e($curso['modalidad']) ?></span>
                        </div>
                        <div class="curso-details">
                            <div class="detail-item">
                                <span>Instructor</span>
                                <strong><?= e($curso['instructor_nombre']) ?></strong>
                            </div>
                            <div class="detail-item">
                                <span>Duración</span>
                                <strong><?= (int) $curso['horas'] ?> horas</strong>
                            </div>
                            <div class="detail-item">
                                <span>Fechas</span>
                                <strong><?= e(date('d/m/Y', strtotime($curso['fecha_inicio']))) ?> - <?= e(date('d/m/Y', strtotime($curso['fecha_fin']))) ?></strong>
                            </div>
                            <div class="detail-item">
                                <span>Evaluación</span>
                                <strong><?= (int) $curso['total_preguntas'] ?> preguntas</strong>
                            </div>
                        </div>
                        <div class="curso-actions">
                            <a class="btn btn-secondary" href="<?= e($curso['url_informacion']) ?>" target="_blank" rel="noopener noreferrer">
                                Ver información
                            </a>
                            <a class="btn" href="/capacitacion_qa/vistas/prueba.php?curso_id=<?= (int) $curso['id'] ?>">
                                Dar prueba
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
</body>
</html>