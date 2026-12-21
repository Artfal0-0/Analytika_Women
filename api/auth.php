<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarCsrf($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    exit('Solicitud inválida.');
}

$accion = $_POST['accion'] ?? '';

if ($accion === 'registro') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $cedula    = trim($_POST['cedula'] ?? '');
    $numero    = trim($_POST['numero'] ?? '');
    $gmail     = strtolower(trim($_POST['gmail'] ?? ''));
    $direccion = trim($_POST['direccion'] ?? '');
    $fechaNac  = trim($_POST['fecha_nacimiento'] ?? '');
    $rol       = $_POST['rol'] ?? 'usuario';
    $password  = $_POST['password'] ?? '';

    if (mb_strlen($nombre) < 3 || !validarCedulaEc($cedula) || !preg_match('/^\d{7,15}$/', $numero)
        || !filter_var($gmail, FILTER_VALIDATE_EMAIL) || !str_ends_with($gmail, '@gmail.com')
        || mb_strlen($direccion) < 5 || strlen($password) < 6
        || !in_array($rol, ['usuario', 'creador'], true)) {
        $_SESSION['flash_error'] = 'Datos inválidos. Verifique cédula, correo @gmail.com y campos obligatorios.';
        header('Location: /capacitacion_qa/vistas/registro.php');
        exit;
    }

    $fechaObj = DateTime::createFromFormat('Y-m-d', $fechaNac);
    if (!$fechaObj || $fechaObj->format('Y-m-d') !== $fechaNac || $fechaObj >= new DateTime('today')) {
        $_SESSION['flash_error'] = 'Fecha de nacimiento no válida.';
        header('Location: /capacitacion_qa/vistas/registro.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE cedula = :cedula OR gmail = :gmail LIMIT 1');
    $stmt->execute(['cedula' => $cedula, 'gmail' => $gmail]);
    if ($stmt->fetch()) {
        $_SESSION['flash_error'] = 'Ya existe un usuario con esa cédula o correo.';
        header('Location: /capacitacion_qa/vistas/registro.php');
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $pdo->prepare('
        INSERT INTO usuarios (nombre, cedula, numero, gmail, direccion, fecha_nacimiento, password_hash, rol)
        VALUES (:nombre, :cedula, :numero, :gmail, :direccion, :fecha_nacimiento, :password_hash, :rol)
    ');
    $insert->execute([
        'nombre'           => $nombre,
        'cedula'           => $cedula,
        'numero'           => $numero,
        'gmail'            => $gmail,
        'direccion'        => $direccion,
        'fecha_nacimiento' => $fechaNac,
        'password_hash'    => $hash,
        'rol'              => $rol,
    ]);

    $_SESSION['flash_ok'] = 'Cuenta registrada correctamente. Ya puede iniciar sesión.';
    header('Location: /capacitacion_qa/vistas/login.php');
    exit;
}

if ($accion === 'login') {
    $gmail    = strtolower(trim($_POST['gmail'] ?? ''));
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, nombre, cedula, gmail, rol, password_hash FROM usuarios WHERE gmail = :gmail LIMIT 1');
    $stmt->execute(['gmail' => $gmail]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $_SESSION['flash_error'] = 'Credenciales incorrectas.';
        header('Location: /capacitacion_qa/vistas/login.php');
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'id'     => (int) $user['id'],
        'nombre' => $user['nombre'],
        'cedula' => $user['cedula'],
        'gmail'  => $user['gmail'],
        'rol'    => $user['rol'],
    ];

    header('Location: /capacitacion_qa/vistas/cursos.php');
    exit;
}

http_response_code(400);
exit('Acción no soportada.');