<?php
require_once __DIR__ . '/../config/db.php';
exigirRol('creador');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarCsrf($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    exit('Solicitud inválida.');
}

$cursoId   = filter_input(INPUT_POST, 'curso_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$enunciado = trim($_POST['enunciado'] ?? '');
$respRaw   = $_POST['respuesta_correcta'] ?? null;

if (!$cursoId || $enunciado === '' || !in_array($respRaw, ['0', '1'], true)) {
    $_SESSION['flash_error'] = 'Debe elegir un curso, escribir la pregunta y seleccionar Verdadero o Falso.';
    header('Location: /capacitacion_qa/vistas/registrar_evaluacion.php');
    exit;
}

$stmtCurso = $pdo->prepare('SELECT id FROM cursos WHERE id = :id LIMIT 1');
$stmtCurso->execute(['id' => $cursoId]);
if (!$stmtCurso->fetch()) {
    $_SESSION['flash_error'] = 'El curso seleccionado no existe.';
    header('Location: /capacitacion_qa/vistas/registrar_evaluacion.php');
    exit;
}

$stmt = $pdo->prepare('
    INSERT INTO preguntas (curso_id, enunciado, respuesta_correcta)
    VALUES (:curso_id, :enunciado, :respuesta_correcta)
');
$stmt->execute([
    'curso_id'           => $cursoId,
    'enunciado'          => $enunciado,
    'respuesta_correcta' => (int) $respRaw,
]);

$_SESSION['flash_ok'] = 'Pregunta guardada correctamente en la base de datos.';
header('Location: /capacitacion_qa/vistas/registrar_evaluacion.php');
exit;