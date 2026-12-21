<?php
require_once __DIR__ . '/config/db.php';
if (!empty($_SESSION['usuario'])) {
    header('Location: /capacitacion_qa/vistas/cursos.php');
    exit;
}
header('Location: /capacitacion_qa/vistas/login.php');
exit;