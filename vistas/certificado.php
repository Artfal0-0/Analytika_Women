<?php
require_once __DIR__ . '/../config/db.php';
exigirSesion();

$cedulaActual = $_SESSION['usuario']['cedula'];
$stmtAprobados = $pdo->prepare("
    SELECT DISTINCT c.id, c.nombre, MAX(e.calificacion) AS mejor_nota
    FROM evaluaciones e
    INNER JOIN usuarios u ON u.id = e.usuario_id
    INNER JOIN cursos c ON c.id = e.curso_id
    WHERE u.cedula = :cedula AND e.aprobado = 1
    GROUP BY c.id, c.nombre
    ORDER BY c.nombre ASC
");
$stmtAprobados->execute(['cedula' => $cedulaActual]);
$cursosAprobados = $stmtAprobados->fetchAll();

$consulta = $_SESSION['consulta_certificado'] ?? null;
unset($_SESSION['consulta_certificado']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pantalla 5 - Certificado</title>
    <link rel="stylesheet" href="/capacitacion_qa/assets/css/styles.css?v=20261220">
</head>
<body>
<nav class="navbar">
    <div><strong>Usuario: <?= e($_SESSION['usuario']['nombre']) ?></strong></div>
    <div>
        <a href="/capacitacion_qa/vistas/cursos.php">2. Cursos</a>
        <a href="/capacitacion_qa/vistas/certificado.php" class="active">5. Certificado</a>
        <a href="/capacitacion_qa/vistas/login.php?logout=1">Salir</a>
    </div>
</nav>
<main class="container">
    <div class="panel certificate-panel">
        <header class="page-header compact">
            <div>
                <span class="page-eyebrow">Documento académico</span>
                <h1>Consulta y Descarga de Certificado</h1>
                <p>Verifica tu aprobación y genera el documento en formato PDF.</p>
            </div>
        </header>

        <form class="certificate-form" action="/capacitacion_qa/api/consultar_aprobado.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <div class="certificate-form-grid">
                <div class="form-group">
                    <label for="cedula">Cédula *</label>
                    <input type="text" id="cedula" name="cedula" value="<?= e($consulta['cedula'] ?? $cedulaActual) ?>" maxlength="10" required>
                </div>
                <div class="form-group">
                    <label for="curso_id">Curso aprobado *</label>
                    <select id="curso_id" name="curso_id" required>
                        <option value="">-- Seleccione curso aprobado --</option>
                        <?php foreach ($cursosAprobados as $ca): ?>
                            <option value="<?= (int)$ca['id'] ?>" <?= (isset($consulta['curso_id']) && (int)$consulta['curso_id'] === (int)$ca['id']) ? 'selected' : '' ?>>
                                <?= e($ca['nombre']) ?> (Nota: <?= e($ca['mejor_nota']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn">Verificar estado</button>
        </form>

        <?php if ($consulta): ?>
            <div class="certificate-result">
                <?php if ($consulta['aprobado']): ?>
                    <div class="certificate-status approved">
                        <div>
                            <span>Estado de aprobación</span>
                            <strong>APROBADO</strong>
                        </div>
                        <div class="certificate-score">
                            <?= e(number_format((float) $consulta['calificacion'], 0)) ?>
                            <small>/100</small>
                        </div>
                    </div>
                    <div class="certificate-details">
                        <div>
                            <span>Participante</span>
                            <strong><?= e($consulta['usuario_nombre']) ?></strong>
                            <small>C.I. <?= e($consulta['cedula']) ?></small>
                        </div>
                        <div>
                            <span>Curso aprobado</span>
                            <strong><?= e($consulta['curso_nombre']) ?></strong>
                        </div>
                        <a class="btn" href="/capacitacion_qa/vistas/generar_certificado.php?cedula=<?= urlencode($consulta['cedula']) ?>&curso_id=<?= (int)$consulta['curso_id'] ?>">
                            Descargar certificado PDF
                        </a>
                    </div>
                <?php else: ?>
                    <div class="certificate-status not-approved">
                        <div>
                            <span>Estado de aprobación</span>
                            <strong>NO APROBADO</strong>
                        </div>
                    </div>
                    <div class="certificate-details">
                        <div>
                            <span>Resultado</span>
                            <strong>No existe una aprobación registrada para esta selección.</strong>
                        </div>
                        <a class="btn btn-secondary" href="/capacitacion_qa/vistas/cursos.php">Volver a los cursos</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
</body>
</html>