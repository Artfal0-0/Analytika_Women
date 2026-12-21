<?php
require_once __DIR__ . '/../config/db.php';
exigirRol('creador');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarCsrf($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    exit('Solicitud inválida.');
}

$nombre       = trim($_POST['nombre'] ?? '');
$modalidad    = $_POST['modalidad'] ?? '';
$tema         = trim($_POST['tema'] ?? '');
$horas        = filter_input(INPUT_POST, 'horas', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000]]);
$instructorId = filter_input(INPUT_POST, 'instructor_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$fechaInicio  = trim($_POST['fecha_inicio'] ?? '');
$fechaFin     = trim($_POST['fecha_fin'] ?? '');
$urlInfo      = trim($_POST['url_informacion'] ?? '');

$fIniObj = DateTime::createFromFormat('Y-m-d', $fechaInicio);
$fFinObj = DateTime::createFromFormat('Y-m-d', $fechaFin);

if ($nombre === '' || $tema === '' || !$horas || !$instructorId
    || !in_array($modalidad, ['Presencial', 'Virtual', 'Híbrida'], true)
    || !$fIniObj || !$fFinObj || $fFinObj < $fIniObj
    || !filter_var($urlInfo, FILTER_VALIDATE_URL)
    || !preg_match('/^https?:\/\//i', $urlInfo)) {
    $_SESSION['flash_error'] = 'Revise los campos del curso, fechas, horas y URL.';
    header('Location: /capacitacion_qa/vistas/crear_curso.php');
    exit;
}

if (empty($_FILES['logo']) || $_FILES['logo']['error'] !== UPLOAD_ERR_OK) {
    $_SESSION['flash_error'] = 'Debe subir una imagen válida para el logo.';
    header('Location: /capacitacion_qa/vistas/crear_curso.php');
    exit;
}

if ($_FILES['logo']['size'] > 2 * 1024 * 1024) {
    $_SESSION['flash_error'] = 'El logo excede los 2 MB.';
    header('Location: /capacitacion_qa/vistas/crear_curso.php');
    exit;
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($_FILES['logo']['tmp_name']);
$extensiones = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];
if (!isset($extensiones[$mime])) {
    $_SESSION['flash_error'] = 'Formato de imagen no permitido.';
    header('Location: /capacitacion_qa/vistas/crear_curso.php');
    exit;
}

$dirDestino = __DIR__ . '/../assets/uploads/cursos';
if (!is_dir($dirDestino)) {
    mkdir($dirDestino, 0775, true);
}
$nombreArchivo = bin2hex(random_bytes(12)) . '.' . $extensiones[$mime];
$rutaFisica = $dirDestino . '/' . $nombreArchivo;
$rutaPublica = '/capacitacion_qa/assets/uploads/cursos/' . $nombreArchivo;

if (!move_uploaded_file($_FILES['logo']['tmp_name'], $rutaFisica)) {
    $_SESSION['flash_error'] = 'No se pudo guardar el logo en el servidor.';
    header('Location: /capacitacion_qa/vistas/crear_curso.php');
    exit;
}

$stmt = $pdo->prepare('
    INSERT INTO cursos (nombre, modalidad, tema, horas, instructor_id, fecha_inicio, fecha_fin, logo_path, url_informacion, creador_id)
    VALUES (:nombre, :modalidad, :tema, :horas, :instructor_id, :fecha_inicio, :fecha_fin, :logo_path, :url_informacion, :creador_id)
');
$stmt->execute([
    'nombre'          => $nombre,
    'modalidad'       => $modalidad,
    'tema'            => $tema,
    'horas'           => $horas,
    'instructor_id'   => $instructorId,
    'fecha_inicio'    => $fechaInicio,
    'fecha_fin'       => $fechaFin,
    'logo_path'       => $rutaPublica,
    'url_informacion' => $urlInfo,
    'creador_id'      => (int) $_SESSION['usuario']['id'],
]);

$_SESSION['flash_ok'] = 'Curso creado con éxito.';
header('Location: /capacitacion_qa/vistas/cursos.php');
exit;