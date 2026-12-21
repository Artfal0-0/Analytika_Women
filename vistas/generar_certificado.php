<?php
require_once __DIR__ . '/../config/db.php';
exigirSesion();

$cedula  = trim($_GET['cedula'] ?? '');
$cursoId = filter_input(INPUT_GET, 'curso_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if (!validarCedulaEc($cedula) || !$cursoId) {
    $_SESSION['flash_error'] = 'No se puede generar el certificado: curso no aprobado o datos inválidos.';
    header('Location: /capacitacion_qa/vistas/cursos.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT u.nombre AS usuario_nombre, u.cedula AS usuario_cedula,
           c.nombre AS curso_nombre, c.tema, c.modalidad, c.horas, c.logo_path,
           c.fecha_inicio, c.fecha_fin,
           inst.nombre AS instructor_nombre, inst.cedula AS instructor_cedula,
           e.calificacion
    FROM evaluaciones e
    INNER JOIN usuarios u ON u.id = e.usuario_id
    INNER JOIN cursos c ON c.id = e.curso_id
    INNER JOIN usuarios inst ON inst.id = c.instructor_id
    WHERE u.cedula = :cedula AND c.id = :curso_id AND e.aprobado = 1
    ORDER BY e.calificacion DESC, e.id DESC
    LIMIT 1
");
$stmt->execute(['cedula' => $cedula, 'curso_id' => $cursoId]);
$datos = $stmt->fetch();

if (!$datos) {
    $_SESSION['flash_error'] = 'El curso no figura como aprobado. Revise las tarjetas de cursos disponibles.';
    header('Location: /capacitacion_qa/vistas/cursos.php');
    exit;
}

function pdfEscape(string $txt): string {
    $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $txt);
    $limpio = $ascii !== false ? $ascii : $txt;
    return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $limpio);
}

$fechaDescarga = date('d/m/Y');
$nombreUsuario = pdfEscape($datos['usuario_nombre']);
$nombreCurso = pdfEscape($datos['curso_nombre']);
$temaCurso = pdfEscape($datos['tema']);
$instructor = pdfEscape($datos['instructor_nombre']);

$imageData = null;
$imageInfo = null;
$logoPath = trim((string) $datos['logo_path']);
$projectRoot = realpath(__DIR__ . '/..');
if ($logoPath !== '' && $projectRoot !== false) {
    $logoUrlPath = parse_url($logoPath, PHP_URL_PATH) ?: $logoPath;
    $relativeLogo = preg_replace('#^/capacitacion_qa/#', '', $logoUrlPath);
    $physicalLogo = realpath($projectRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($relativeLogo, '/')));
    if ($physicalLogo !== false && str_starts_with($physicalLogo, $projectRoot . DIRECTORY_SEPARATOR)) {
        $imageInfo = getimagesize($physicalLogo);
        if ($imageInfo !== false && in_array($imageInfo['mime'], ['image/jpeg', 'image/pjpeg'], true)) {
            $imageData = file_get_contents($physicalLogo);
        }
        elseif ($imageInfo !== false && function_exists('imagecreatefromstring')) {
            $sourceImage = imagecreatefromstring(file_get_contents($physicalLogo));
            if ($sourceImage !== false) {
                ob_start();
                imagejpeg($sourceImage, null, 90);
                $imageData = ob_get_clean();
                imagedestroy($sourceImage);
                $imageInfo = getimagesizefromstring($imageData);
            }
        }
    }
}

$stream = "q\n";
$stream .= "0.96 0.98 1.00 rg\n0 0 792 612 re f\n";
$stream .= "0.10 0.25 0.55 rg\n0 542 792 70 re f\n";
$stream .= "0.83 0.67 0.20 rg\n0 535 792 7 re f\n";
$stream .= "1 1 1 RG\n2 w\n20 20 752 572 re S\n";
$stream .= "0.83 0.67 0.20 RG\n1 w\n32 32 728 548 re S\n";

if ($imageData !== null) {
    $watermarkWidth = 280;
    $watermarkHeight = $watermarkWidth * (int) $imageInfo[1] / (int) $imageInfo[0];
    $watermarkX = (792 - $watermarkWidth) / 2;
    $watermarkY = 300 - $watermarkHeight / 2;
    $stream .= "q\n/GS1 gs\n";
    $stream .= sprintf("%.2F 0 0 %.2F %.2F %.2F cm\n", $watermarkWidth, $watermarkHeight, $watermarkX, $watermarkY);
    $stream .= "/Im1 Do\nQ\n";
}
$stream .= "Q\n";

$stream .= "BT\n/F2 30 Tf\n1 1 1 rg\n";
$title = pdfEscape('CERTIFICADO DE CAPACITACION');
$titleWidth = strlen($title) * 30 * 0.52;
$stream .= "1 0 0 1 " . (396 - $titleWidth / 2) . " 580 Tm\n(" . $title . ") Tj\nET\n";

$stream .= "BT\n/F1 13 Tf\n0.10 0.25 0.55 rg\n";
$label = pdfEscape('OTORGADO A');
$labelWidth = strlen($label) * 13 * 0.52;
$stream .= "1 0 0 1 " . (396 - $labelWidth / 2) . " 488 Tm\n(" . $label . ") Tj\nET\n";

$stream .= "BT\n/F2 27 Tf\n0.12 0.16 0.22 rg\n";
$userWidth = strlen($nombreUsuario) * 27 * 0.52;
$stream .= "1 0 0 1 " . (396 - $userWidth / 2) . " 447 Tm\n(" . $nombreUsuario . ") Tj\nET\n";

$stream .= "BT\n/F1 12 Tf\n0.30 0.34 0.40 rg\n";
$phrase = pdfEscape('Por haber aprobado satisfactoriamente el curso');
$phraseWidth = strlen($phrase) * 12 * 0.52;
$stream .= "1 0 0 1 " . (396 - $phraseWidth / 2) . " 404 Tm\n(" . $phrase . ") Tj\nET\n";

$stream .= "BT\n/F2 22 Tf\n0.10 0.25 0.55 rg\n";
$courseWidth = strlen($nombreCurso) * 22 * 0.52;
$stream .= "1 0 0 1 " . (396 - $courseWidth / 2) . " 365 Tm\n(" . $nombreCurso . ") Tj\nET\n";

$stream .= "BT\n/F1 11 Tf\n0.30 0.34 0.40 rg\n";
$details = pdfEscape('Tema: ' . $temaCurso . '   |   Modalidad: ' . $datos['modalidad'] . '   |   Duracion: ' . (int) $datos['horas'] . ' horas');
$detailsWidth = strlen($details) * 11 * 0.52;
$stream .= "1 0 0 1 " . (396 - $detailsWidth / 2) . " 326 Tm\n(" . $details . ") Tj\nET\n";

$stream .= "BT\n/F1 10 Tf\n0.30 0.34 0.40 rg\n";
$dates = pdfEscape('Periodo: ' . $datos['fecha_inicio'] . ' al ' . $datos['fecha_fin'] . '   |   Calificacion aprobatoria: ' . $datos['calificacion'] . '/100');
$datesWidth = strlen($dates) * 10 * 0.52;
$stream .= "1 0 0 1 " . (396 - $datesWidth / 2) . " 298 Tm\n(" . $dates . ") Tj\nET\n";

$stream .= "q\n0.90 0.94 0.98 rg\n0.10 0.25 0.55 RG\n1 w\n315 238 162 38 re b\n";
$stream .= "BT\n/F2 14 Tf\n0.10 0.25 0.55 rg\n";
$score = pdfEscape('APROBADO - ' . $datos['calificacion'] . '/100');
$scoreWidth = strlen($score) * 14 * 0.52;
$stream .= "1 0 0 1 " . (396 - $scoreWidth / 2) . " 251 Tm\n(" . $score . ") Tj\nET\nQ\n";

$stream .= "0.35 0.38 0.42 RG\n1 w\n120 150 m 310 150 l S\n482 150 m 672 150 l S\n";
$stream .= "BT\n/F1 10 Tf\n0.12 0.16 0.22 rg\n";
$stream .= "1 0 0 1 215 132 Tm\n(" . $instructor . ") Tj\n";
$stream .= "1 0 0 1 215 118 Tm\n(" . pdfEscape('C.I. ' . $datos['instructor_cedula']) . ") Tj\n";
$stream .= "1 0 0 1 577 132 Tm\n(" . $nombreUsuario . ") Tj\n";
$stream .= "1 0 0 1 577 118 Tm\n(" . pdfEscape('C.I. ' . $datos['usuario_cedula']) . ") Tj\n";
$stream .= "1 0 0 1 215 100 Tm\n(FIRMA DEL INSTRUCTOR) Tj\n";
$stream .= "1 0 0 1 577 100 Tm\n(FIRMA DEL PARTICIPANTE) Tj\n";
$stream .= "ET\n";
$stream .= "BT\n/F2 9 Tf\n0.30 0.34 0.40 rg\n";
$foot = pdfEscape('Emitido el ' . $fechaDescarga);
$footWidth = strlen($foot) * 9 * 0.52;
$stream .= "1 0 0 1 " . (396 - $footWidth / 2) . " 73 Tm\n(" . $foot . ") Tj\nET\n";

$objs = [];
$objs[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
$objs[] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";

$resources = "/Font << /F1 4 0 R /F2 5 0 R >>";
if ($imageData !== null) {
    $resources .= " /XObject << /Im1 6 0 R >> /ExtGState << /GS1 7 0 R >>";
}
$contentId = $imageData !== null ? 8 : 6;
$objs[] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 792 612] /Resources << " . $resources . " >> /Contents " . $contentId . " 0 R >>\nendobj\n";
$objs[] = "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
$objs[] = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>\nendobj\n";

if ($imageData !== null) {
    $colorSpace = (($imageInfo['channels'] ?? 3) === 4) ? '/DeviceCMYK' : '/DeviceRGB';
    $objs[] = "6 0 obj\n<< /Type /XObject /Subtype /Image /Width " . (int) $imageInfo[0] . " /Height " . (int) $imageInfo[1] . " /ColorSpace " . $colorSpace . " /BitsPerComponent 8 /Filter /DCTDecode /Length " . strlen($imageData) . " >>\nstream\n" . $imageData . "\nendstream\nendobj\n";
    $objs[] = "7 0 obj\n<< /Type /ExtGState /CA 0.08 /ca 0.08 >>\nendobj\n";
}
$objs[] = $contentId . " 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream\nendobj\n";

$pdf = "%PDF-1.4\n";
$offsets = [0];
foreach ($objs as $obj) {
    $offsets[] = strlen($pdf);
    $pdf .= $obj;
}
$xrefPos = strlen($pdf);
$pdf .= "xref\n0 " . count($offsets) . "\n";
$pdf .= "0000000000 65535 f \n";
for ($i = 1; $i < count($offsets); $i++) {
    $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
}
$pdf .= "trailer\n<< /Size " . count($offsets) . " /Root 1 0 R >>\nstartxref\n" . $xrefPos . "\n%%EOF";

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="certificado_curso_' . (int)$cursoId . '.pdf"');
header('Content-Length: ' . strlen($pdf));
echo $pdf;
exit;