<?php
require_once __DIR__ . '/../config/db.php';
exigirSesion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarCsrf($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    exit('Solicitud inválida.');
}

$cedula  = trim($_POST['cedula'] ?? '');
$cursoId = filter_input(INPUT_POST, 'curso_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if (!validarCedulaEc($cedula) || !$cursoId) {
    $_SESSION['consulta_certificado'] = ['aprobado' => false, 'cedula' => $cedula, 'curso_id' => $cursoId];
    header('Location: /capacitacion_qa/vistas/certificado.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT u.nombre AS usuario_nombre, u.cedula, c.nombre AS curso_nombre, e.calificacion, e.aprobado
    FROM evaluaciones e
    INNER JOIN usuarios u ON u.id = e.usuario_id
    INNER JOIN cursos c ON c.id = e.curso_id
    WHERE u.cedula = :cedula AND c.id = :curso_id AND e.aprobado = 1
    ORDER BY e.calificacion DESC, e.id DESC
    LIMIT 1
");
$stmt->execute(['cedula' => $cedula, 'curso_id' => $cursoId]);
$row = $stmt->fetch();

if ($row) {
    $_SESSION['consulta_certificado'] = [
        'aprobado'       => true,
        'usuario_nombre' => $row['usuario_nombre'],
        'cedula'         => $row['cedula'],
        'curso_id'       => $cursoId,
        'curso_nombre'   => $row['curso_nombre'],
        'calificacion'   => $row['calificacion'],
    ];
} else {
    $_SESSION['consulta_certificado'] = [
        'aprobado' => false,
        'cedula'   => $cedula,
        'curso_id' => $cursoId,
    ];
}

header('Location: /capacitacion_qa/vistas/certificado.php');
exit;