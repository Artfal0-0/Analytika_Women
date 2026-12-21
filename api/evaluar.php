<?php
require_once __DIR__ . '/../config/db.php';
exigirSesion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarCsrf($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    exit('Solicitud inválida.');
}

$cursoId = filter_input(INPUT_POST, 'curso_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$respuestasEnv = $_POST['respuestas'] ?? [];

if (!$cursoId || !is_array($respuestasEnv)) {
    $_SESSION['flash_error'] = 'Envío de evaluación inválido.';
    header('Location: /capacitacion_qa/vistas/cursos.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, respuesta_correcta FROM preguntas WHERE curso_id = :curso_id');
$stmt->execute(['curso_id' => $cursoId]);
$preguntasDb = $stmt->fetchAll();

if (empty($preguntasDb)) {
    $_SESSION['flash_error'] = 'No existen preguntas para este curso.';
    header('Location: /capacitacion_qa/vistas/cursos.php');
    exit;
}

$total = count($preguntasDb);
$aciertos = 0;

foreach ($preguntasDb as $p) {
    $pid = (int) $p['id'];
    if (isset($respuestasEnv[$pid]) && in_array((string)$respuestasEnv[$pid], ['0', '1'], true)) {
        if ((int)$respuestasEnv[$pid] === (int)$p['respuesta_correcta']) {
            $aciertos++;
        }
    }
}

$calificacion = round(($aciertos / $total) * 100, 2);
$aprobado = $calificacion >= 70.0 ? 1 : 0;

$insert = $pdo->prepare('
    INSERT INTO evaluaciones (usuario_id, curso_id, total_preguntas, aciertos, calificacion, aprobado)
    VALUES (:usuario_id, :curso_id, :total_preguntas, :aciertos, :calificacion, :aprobado)
');
$insert->execute([
    'usuario_id'      => (int) $_SESSION['usuario']['id'],
    'curso_id'        => $cursoId,
    'total_preguntas' => $total,
    'aciertos'        => $aciertos,
    'calificacion'    => $calificacion,
    'aprobado'        => $aprobado,
]);

$_SESSION['ultimo_resultado'] = [
    'calificacion' => $calificacion,
    'aciertos'     => $aciertos,
    'total'        => $total,
    'aprobado'     => (bool) $aprobado,
];

header('Location: /capacitacion_qa/vistas/prueba.php?curso_id=' . $cursoId);
exit;