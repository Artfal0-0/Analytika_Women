<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// =========================================================
// AUTENTICACIÓN (públicas)
// =========================================================
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');
$routes->post('logout', 'AuthController::logout');
$routes->get('acceso-denegado', 'AuthController::accesoDenegado', ['filter' => 'auth']);

// Inicio (requiere iniciar sesión)
$routes->get('/', 'Home::index', ['filter' => 'auth']);

// =========================================================
// PRESENTACIÓN INSTITUCIONAL (acceso: todos los roles)
// =========================================================
$soloLogueados = ['filter' => 'role:admin,investigacion,usuario'];

$routes->get('presentacion/quienes-somos', 'SeccionesController::quienesSomos', $soloLogueados);
$routes->get('presentacion/historia', 'SeccionesController::historia', $soloLogueados);
$routes->get('presentacion/mision', 'SeccionesController::mision', $soloLogueados);
$routes->get('presentacion/vision', 'SeccionesController::vision', $soloLogueados);
$routes->get('presentacion/valores', 'SeccionesController::valores', $soloLogueados);
$routes->get('presentacion/ejes-estrategicos', 'SeccionesController::ejesEstrategicos', $soloLogueados);

// =========================================================
// ÁREAS DE TRABAJO (acceso: todos los roles)
// =========================================================
$routes->get('areas/tecnologia', 'SeccionesController::areaTecnologia', $soloLogueados);
$routes->get('areas/ciencia-datos', 'SeccionesController::areaCienciaDatos', $soloLogueados);
$routes->get('areas/investigacion', 'SeccionesController::areaInvestigacion', $soloLogueados);
$routes->get('areas/formacion', 'FormacionController::index', $soloLogueados);
$routes->get('areas/consultoria', 'SeccionesController::areaConsultoria', $soloLogueados);
$routes->get('areas/responsabilidad-social', 'ResponsabilidadSocialController::index', $soloLogueados);

// =========================================================
// RESPONSABILIDAD SOCIAL - DENUNCIA VIOLENCIA DE GÉNERO
// =========================================================
$soloGestoresRS = ['filter' => 'role:admin,investigacion'];

// Formulario de denuncia y confirmación (acceso: todos los roles logueados)
$routes->get('responsabilidad-social', 'ResponsabilidadSocialController::index', $soloLogueados);
$routes->get('responsabilidad-social/denuncia', 'ResponsabilidadSocialController::formularioDenuncia', $soloLogueados);
$routes->post('responsabilidad-social/denuncia/guardar', 'ResponsabilidadSocialController::guardarDenuncia', $soloLogueados);
$routes->get('responsabilidad-social/denuncia/confirmacion/(:num)', 'ResponsabilidadSocialController::confirmacionDenuncia/$1', $soloLogueados);

// Mantenimiento de preguntas del cuestionario único (admin e investigación)
$routes->get('responsabilidad-social/preguntas', 'ResponsabilidadSocialController::preguntasIndex', $soloGestoresRS);
$routes->get('responsabilidad-social/preguntas/nueva', 'ResponsabilidadSocialController::preguntaForm', $soloGestoresRS);
$routes->get('responsabilidad-social/preguntas/editar/(:num)', 'ResponsabilidadSocialController::preguntaForm/$1', $soloGestoresRS);
$routes->post('responsabilidad-social/preguntas/guardar', 'ResponsabilidadSocialController::preguntaGuardar', $soloGestoresRS);
$routes->post('responsabilidad-social/preguntas/estado/(:num)', 'ResponsabilidadSocialController::preguntaToggle/$1', $soloGestoresRS);
$routes->post('responsabilidad-social/preguntas/eliminar/(:num)', 'ResponsabilidadSocialController::preguntaEliminar/$1', $soloGestoresRS);

// Consulta de registros, recuperación de evidencias y tablero estadístico (admin e investigación)
$routes->get('responsabilidad-social/registros', 'ResponsabilidadSocialController::registrosIndex', $soloGestoresRS);
$routes->get('responsabilidad-social/registros/(:num)', 'ResponsabilidadSocialController::registroDetalle/$1', $soloGestoresRS);
$routes->get('responsabilidad-social/evidencia/descargar/(:num)', 'ResponsabilidadSocialController::descargarEvidencia/$1', $soloGestoresRS);
$routes->get('responsabilidad-social/estadisticas', 'ResponsabilidadSocialController::estadisticas', $soloGestoresRS);

// =========================================================
// CONTACTO (acceso: todos los roles)
// =========================================================
$routes->get('contacto/formulario', 'SeccionesController::contactoFormulario', $soloLogueados);

// =========================================================
// CATÁLOGOS (acceso restringido por rol)
// =========================================================
// Personal: solo admin e investigacion
$routes->get('catalogos/personal', 'SeccionesController::catalogoPersonal', [
    'filter' => 'role:admin,investigacion',
]);

// Gestión de Usuarios: solo admin
$routes->get('catalogos/usuarios', 'SeccionesController::catalogoUsuarios', [
    'filter' => 'role:admin',
]);

// MODULO 4: FORMACIÓN CONTINUA Y EVENTOS (acceso restringido por rol)

// ADMINISTRACION
$routes->group('admin/formacion', [
    'filter' => 'role:admin'
], static function($routes) {

    $routes->get('/', 'FormacionController::admin');

    $routes->post(
        'habilitar',
        'FormacionController::habilitar'
    );

});

//Modulo 4: Investigación (Crear,editar y eliminar)
$routes->group('investigacion/formacion', [
    'filter' => 'role:investigacion'
], static function($routes) {

    $routes->get('crear', 'FormacionController::crear');

    $routes->post('guardar', 'FormacionController::guardar');

    $routes->get('editar/(:num)', 'FormacionController::editar/$1');

    $routes->post('actualizar/(:num)', 'FormacionController::actualizar/$1');

    $routes->post('eliminar/(:num)', 'FormacionController::eliminar/$1');

});


