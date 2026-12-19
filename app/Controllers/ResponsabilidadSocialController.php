<?php

namespace App\Controllers;

use App\Libraries\EvidenciaStorage;
use App\Libraries\ResponsabilidadSchema;
use App\Libraries\UbicacionesEcuador;
use App\Models\CuestionarioPreguntaModel;
use App\Models\EvidenciaEncuestaModel;
use App\Models\PersonaCuestionarioModel;
use App\Models\PersonaModel;
use App\Models\ResultadoEncuestaModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;
use Psr\Log\LoggerInterface;

class ResponsabilidadSocialController extends BaseController
{
    private const BLOCKED_EXTENSIONS = ['php', 'phtml', 'phar', 'exe', 'bat', 'cmd', 'sh', 'ps1', 'vbs', 'msi'];

    private const MAX_EVIDENCIA_BYTES = 10485760; // 10 MB por archivo
    private const SEXOS_PERMITIDOS    = ['', 'Mujer', 'Hombre', 'Intersexual', 'Prefiere no decir'];
    private const GENEROS_PERMITIDOS  = ['Femenino', 'Masculino', 'No binario', 'Otro', 'Prefiere no decir'];
    private const RIESGOS_PERMITIDOS  = ['Bajo', 'Medio', 'Alto'];

    private function obtenerFechaHoy(): string
    {
        return (new \DateTimeImmutable('today', new \DateTimeZone('America/Guayaquil')))->format('Y-m-d');
    }

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        ResponsabilidadSchema::ensureTables();
    }

    /**
     * Portada del módulo Responsabilidad Social.
     */
    public function index(): string
    {
        $preguntaModel  = new CuestionarioPreguntaModel();
        $resultadoModel = new ResultadoEncuestaModel();

        $preguntasActivas = count($preguntaModel->listarPreguntas(true));
        $rol              = (string) session()->get('usuario_rol');
        $esGestor         = in_array($rol, ['admin', 'investigacion'], true);
        $resumen          = $esGestor ? $resultadoModel->obtenerResumenEstadistico() : null;

        return view('responsabilidad_social/index', [
            'titulo'           => 'Responsabilidad Social',
            'preguntasActivas' => $preguntasActivas,
            'esGestor'         => $esGestor,
            'resumen'          => $resumen,
        ]);
    }

    // =========================================================
    // FORMULARIO DE DENUNCIA DE VIOLENCIA DE GÉNERO
    // =========================================================

    public function formularioDenuncia(): string
    {
        $preguntaModel = new CuestionarioPreguntaModel();
        $preguntas     = $preguntaModel->listarPreguntas(true);

        return view('responsabilidad_social/denuncia_form', [
            'titulo'              => 'Denuncia de Violencia de Género',
            'preguntas'           => $preguntas,
            'provincias'          => UbicacionesEcuador::obtenerProvincias(),
            'provinciasPorRegion' => UbicacionesEcuador::PROVINCIAS_POR_REGION,
            'regiones'            => UbicacionesEcuador::REGIONES,
            'anioActual'          => (int) substr($this->obtenerFechaHoy(), 0, 4),
        ]);
    }

    public function guardarDenuncia(): RedirectResponse
    {
        $esAnonimo = (bool) $this->request->getPost('es_anonimo');
        $cedula    = $esAnonimo ? '' : trim((string) $this->request->getPost('cedula'));
        $nombre    = $esAnonimo ? '' : trim((string) $this->request->getPost('nombre'));
        $edadRaw   = trim((string) $this->request->getPost('edad'));
        $edad      = filter_var($edadRaw, FILTER_VALIDATE_INT);
        $sexo      = trim((string) $this->request->getPost('sexo'));
        $genero    = trim((string) $this->request->getPost('genero'));
        $provincia = trim((string) $this->request->getPost('provincia'));
        $region    = trim((string) $this->request->getPost('region'));
        $ciudad    = trim((string) $this->request->getPost('ciudad'));

        if ($region === '' && $provincia !== '') {
            $region = UbicacionesEcuador::obtenerRegionDeProvincia($provincia);
        }

        $errores = [];
        if (! $esAnonimo) {
            if ($nombre === '' || mb_strlen($nombre) < 2 || mb_strlen($nombre) > 150) {
                $errores[] = 'Ingresa un nombre válido (entre 2 y 150 caracteres) o marca registro anónimo.';
            }
            if ($cedula !== '') {
                if (strlen($cedula) < 5 || strlen($cedula) > 20 || ! preg_match('/^[A-Za-z0-9-]+$/', $cedula)) {
                    $errores[] = 'Si ingresas cédula o código personal, debe tener entre 5 y 20 caracteres alfanuméricos.';
                }
            }
        }
        if ($edad === false || $edad < 1 || $edad > 120) {
            $errores[] = 'Ingresa una edad entera válida (entre 1 y 120 años).';
        }
        if (! in_array($sexo, self::SEXOS_PERMITIDOS, true)) {
            $errores[] = 'El valor de sexo seleccionado no es válido.';
        }
        if (! in_array($genero, self::GENEROS_PERMITIDOS, true)) {
            $errores[] = 'Selecciona un género válido.';
        }
        if (! in_array($provincia, UbicacionesEcuador::obtenerProvincias(), true)) {
            $errores[] = 'Selecciona una provincia válida.';
        }
        if (! in_array($region, UbicacionesEcuador::REGIONES, true)) {
            $errores[] = 'Selecciona una región válida.';
        }
        if ($ciudad === '' || mb_strlen($ciudad) < 2 || mb_strlen($ciudad) > 100) {
            $errores[] = 'Ingresa una ciudad válida (entre 2 y 100 caracteres).';
        }

        $preguntaModel = new CuestionarioPreguntaModel();
        $preguntas     = $preguntaModel->listarPreguntas(true);
        if ($preguntas === []) {
            $errores[] = 'El cuestionario no tiene preguntas activas configuradas.';
        }

        $respuestasPost = $this->request->getPost('respuestas');
        if (! is_array($respuestasPost)) {
            $respuestasPost = [];
        }

        $respuestasProcesadas = [];
        $totalSiNo            = 0;
        $respuestasSi         = 0;

        foreach ($preguntas as $pregunta) {
            $pid   = (int) $pregunta['id'];
            $valor = trim((string) ($respuestasPost[$pid] ?? ''));

            if ($pregunta['tipo_respuesta'] === 'si_no') {
                $totalSiNo++;
                if (! in_array($valor, ['Si', 'No'], true)) {
                    $errores[] = 'Responde Sí o No en la pregunta: "' . $pregunta['pregunta'] . '".';
                } elseif ($valor === 'Si') {
                    $respuestasSi++;
                }
            }

            $respuestasProcesadas[] = [
                'pregunta_id'    => $pid,
                'pregunta_texto' => $pregunta['pregunta'],
                'tipo_respuesta' => $pregunta['tipo_respuesta'],
                'respuesta'      => $valor !== '' ? $valor : 'Sin respuesta',
            ];
        }

        $archivosSubidos = $this->request->getFileMultiple('evidencias') ?? [];
        foreach ($archivosSubidos as $archivo) {
            if ($archivo->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if (! $archivo->isValid()) {
                $errores[] = 'Error al subir el archivo "' . $archivo->getClientName() . '": ' . $archivo->getErrorString();
                continue;
            }
            $ext = strtolower((string) pathinfo($archivo->getClientName(), PATHINFO_EXTENSION));
            if (in_array($ext, self::BLOCKED_EXTENSIONS, true)) {
                $errores[] = 'Por seguridad no se permiten archivos ejecutables (.' . $ext . ').';
            }
            if ((int) $archivo->getSize() > self::MAX_EVIDENCIA_BYTES) {
                $errores[] = 'El archivo "' . $archivo->getClientName() . '" supera el límite permitido de 10 MB.';
            }
        }

        if ($errores !== []) {
            return redirect()->back()
                ->withInput()
                ->with('errores', $errores);
        }

        $calculo = ResultadoEncuestaModel::calcularRiesgo($totalSiNo, $respuestasSi);
        $anio    = (int) substr($this->obtenerFechaHoy(), 0, 4);

        $db = Database::connect();
        $db->transBegin();

        try {
            $personaId = null;
            if (! $esAnonimo) {
                $personaModel = new PersonaModel();
                $personaId    = $personaModel->guardarOReutilizar($cedula, $nombre);
            }

            $resultadoModel = new ResultadoEncuestaModel();
            $codigoTemporal = 'TMP-' . bin2hex(random_bytes(6));

            $resultadoModel->insert([
                'codigo_caso'          => $codigoTemporal,
                'persona_id'           => $personaId,
                'usuario_registro_id'  => session()->get('usuario_id') ? (int) session()->get('usuario_id') : null,
                'es_anonimo'           => $esAnonimo ? 1 : 0,
                'edad'                 => $edad,
                'sexo'                 => $sexo !== '' ? $sexo : null,
                'genero'               => $genero,
                'ciudad'               => $ciudad,
                'provincia'            => $provincia,
                'region'               => $region,
                'anio'                 => $anio,
                'respuestas_si'        => $calculo['respuestas_si'],
                'puntaje_calificacion' => $calculo['puntaje'],
                'nivel_riesgo'         => $calculo['nivel_riesgo'],
                'ruta_evidencias'      => null,
            ]);

            $resultadoId = (int) $resultadoModel->getInsertID();
            $codigoCaso  = ResultadoEncuestaModel::generarCodigoCaso($anio, $resultadoId);
            $resultadoModel->update($resultadoId, ['codigo_caso' => $codigoCaso]);

            $pcModel = new PersonaCuestionarioModel();
            foreach ($respuestasProcesadas as $item) {
                $pcModel->insert([
                    'resultado_encuesta_id' => $resultadoId,
                    'pregunta_id'           => $item['pregunta_id'],
                    'pregunta_texto'        => $item['pregunta_texto'],
                    'tipo_respuesta'        => $item['tipo_respuesta'],
                    'respuesta'             => $item['respuesta'],
                ]);
            }

            $storage = EvidenciaStorage::guardarEvidencias($codigoCaso, $archivosSubidos);
            if ($storage['guardados'] !== []) {
                $evidenciaModel = new EvidenciaEncuestaModel();
                foreach ($storage['guardados'] as $ev) {
                    $evidenciaModel->insert([
                        'resultado_encuesta_id' => $resultadoId,
                        'nombre_original'       => $ev['nombre_original'],
                        'ruta_completa'         => $ev['ruta_completa'],
                        'tipo_mime'             => $ev['tipo_mime'],
                        'tamano_bytes'          => $ev['tamano_bytes'],
                    ]);
                }

                $resultadoModel->update($resultadoId, [
                    'ruta_evidencias' => $storage['carpeta'],
                ]);
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return redirect()->back()
                    ->withInput()
                    ->with('errores', ['Ocurrió un error al guardar el registro en la base de datos.']);
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Error al guardar denuncia: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('errores', ['No se pudo completar el registro. Inténtalo nuevamente.']);
        }

        session()->set('ultima_denuncia_id', $resultadoId);

        return redirect()->to(site_url('responsabilidad-social/denuncia/confirmacion/' . $resultadoId))
            ->with('mensaje', 'La denuncia y evaluación orientativa de riesgo se registraron correctamente.');
    }

    public function confirmacionDenuncia(int $id)
    {
        $rol          = (string) session()->get('usuario_rol');
        $esGestor     = in_array($rol, ['admin', 'investigacion'], true);
        $ultimaPropia = (int) (session()->get('ultima_denuncia_id') ?? 0);

        if (! $esGestor && $ultimaPropia !== $id) {
            return redirect()->to(site_url('acceso-denegado'));
        }

        $resultadoModel = new ResultadoEncuestaModel();
        $resultado      = $resultadoModel->obtenerDetalle($id);
        if (! $resultado) {
            return redirect()->to(site_url('areas/responsabilidad-social'))
                ->with('error', 'Registro no encontrado.');
        }

        $evidenciaModel = new EvidenciaEncuestaModel();

        return view('responsabilidad_social/denuncia_confirmacion', [
            'titulo'     => 'Confirmación de Registro',
            'resultado'  => $resultado,
            'evidencias' => $evidenciaModel->listarPorResultado($id),
            'esGestor'   => $esGestor,
        ]);
    }

    // =========================================================
    // MANTENIMIENTO DE PREGUNTAS (CUESTIONARIO ÚNICO)
    // =========================================================

    public function preguntasIndex(): string
    {
        $preguntaModel = new CuestionarioPreguntaModel();

        return view('responsabilidad_social/preguntas_index', [
            'titulo'    => 'Mantenimiento de Preguntas',
            'preguntas' => $preguntaModel->listarPreguntas(false),
        ]);
    }

    public function preguntaForm(?int $id = null)
    {
        $preguntaModel = new CuestionarioPreguntaModel();
        $pregunta      = null;

        if ($id !== null) {
            $pregunta = $preguntaModel->find($id);
            if (! $pregunta) {
                return redirect()->to(site_url('responsabilidad-social/preguntas'))
                    ->with('error', 'La pregunta solicitada no existe.');
            }
        }

        return view('responsabilidad_social/pregunta_form', [
            'titulo'         => $pregunta ? 'Editar Pregunta' : 'Nueva Pregunta',
            'pregunta'       => $pregunta,
            'siguienteOrden' => $preguntaModel->siguienteOrden(),
        ]);
    }

    public function preguntaGuardar(): RedirectResponse
    {
        $id            = (int) ($this->request->getPost('id') ?? 0);
        $textoPregunta = trim((string) $this->request->getPost('pregunta'));
        $tipoRespuesta = (string) $this->request->getPost('tipo_respuesta');
        $ordenRaw      = trim((string) $this->request->getPost('orden'));
        $orden         = filter_var($ordenRaw, FILTER_VALIDATE_INT);
        $activo        = $this->request->getPost('activo') ? 1 : 0;

        if ($textoPregunta === '' || mb_strlen($textoPregunta) < 5 || mb_strlen($textoPregunta) > 1000) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El texto de la pregunta debe tener entre 5 y 1000 caracteres.');
        }

        if ($orden === false || $orden < 1 || $orden > 9999) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ingresa un orden entero válido (entre 1 y 9999).');
        }

        if (! in_array($tipoRespuesta, ['si_no', 'texto_corto'], true)) {
            $tipoRespuesta = 'si_no';
        }

        $preguntaModel = new CuestionarioPreguntaModel();
        $data = [
            'pregunta'       => $textoPregunta,
            'tipo_respuesta' => $tipoRespuesta,
            'orden'          => $orden,
            'activo'         => $activo,
        ];

        if ($id > 0) {
            $preguntaModel->update($id, $data);
            $mensaje = 'Pregunta actualizada correctamente.';
        } else {
            $preguntaModel->insert($data);
            $mensaje = 'Nueva pregunta agregada correctamente.';
        }

        return redirect()->to(site_url('responsabilidad-social/preguntas'))
            ->with('mensaje', $mensaje);
    }

    public function preguntaToggle(int $id): RedirectResponse
    {
        $preguntaModel = new CuestionarioPreguntaModel();
        $pregunta      = $preguntaModel->find($id);

        if (! $pregunta) {
            return redirect()->to(site_url('responsabilidad-social/preguntas'))
                ->with('error', 'La pregunta no existe.');
        }

        $nuevoEstado = ((int) $pregunta['activo'] === 1) ? 0 : 1;
        $preguntaModel->update($id, ['activo' => $nuevoEstado]);

        return redirect()->to(site_url('responsabilidad-social/preguntas'))
            ->with('mensaje', $nuevoEstado === 1 ? 'Pregunta activada en el formulario.' : 'Pregunta desactivada del formulario.');
    }

    public function preguntaEliminar(int $id): RedirectResponse
    {
        $preguntaModel = new CuestionarioPreguntaModel();
        $pregunta      = $preguntaModel->find($id);

        if (! $pregunta) {
            return redirect()->to(site_url('responsabilidad-social/preguntas'))
                ->with('error', 'La pregunta no existe o ya fue eliminada.');
        }

        $preguntaModel->delete($id);

        return redirect()->to(site_url('responsabilidad-social/preguntas'))
            ->with('mensaje', 'Pregunta eliminada del cuestionario (se conserva el historial de respuestas previas).');
    }

    // =========================================================
    // CONSULTA DE REGISTROS Y RECUPERACIÓN DE EVIDENCIAS
    // =========================================================

    private function extraerFiltrosFecha(): array
    {
        $hoy     = $this->obtenerFechaHoy();
        $errores = [];

        $rawDesde = trim((string) ($this->request->getGet('fecha_desde') ?? ''));
        $rawHasta = trim((string) ($this->request->getGet('fecha_hasta') ?? ''));

        $desde = $this->normalizarFecha($rawDesde);
        $hasta = $this->normalizarFecha($rawHasta);

        if ($rawDesde !== '' && $desde === '') {
            $errores[] = 'La fecha "desde" no tiene un formato válido.';
        }
        if ($rawHasta !== '' && $hasta === '') {
            $errores[] = 'La fecha "hasta" no tiene un formato válido.';
        }

        if ($desde !== '' && $desde > $hoy) {
            $desde     = $hoy;
            $errores[] = 'La fecha "desde" no puede ser posterior al día de hoy (' . $hoy . ').';
        }
        if ($hasta !== '' && $hasta > $hoy) {
            $hasta     = $hoy;
            $errores[] = 'La fecha "hasta" no puede ser posterior al día de hoy (' . $hoy . ').';
        }
        if ($desde !== '' && $hasta !== '' && $hasta < $desde) {
            $hasta     = $desde;
            $errores[] = 'La fecha "hasta" no puede ser anterior a la fecha "desde".';
        }

        return [
            'fecha_desde' => $desde,
            'fecha_hasta' => $hasta,
            'fecha_hoy'   => $hoy,
            'fecha_error' => implode(' ', $errores),
        ];
    }

    private function normalizarFecha(string $fecha): string
    {
        if ($fecha === '') {
            return '';
        }

        $dt = \DateTimeImmutable::createFromFormat('Y-m-d', $fecha);
        return ($dt && $dt->format('Y-m-d') === $fecha) ? $fecha : '';
    }

    public function registrosIndex(): string
    {
        $fechas      = $this->extraerFiltrosFecha();
        $provincia   = trim((string) ($this->request->getGet('provincia') ?? ''));
        $region      = trim((string) ($this->request->getGet('region') ?? ''));
        $nivelRiesgo = trim((string) ($this->request->getGet('nivel_riesgo') ?? ''));
        $busqueda    = mb_substr(trim((string) ($this->request->getGet('busqueda') ?? '')), 0, 100);

        $filtros = [
            'fecha_desde'  => $fechas['fecha_desde'],
            'fecha_hasta'  => $fechas['fecha_hasta'],
            'provincia'    => in_array($provincia, UbicacionesEcuador::obtenerProvincias(), true) ? $provincia : '',
            'region'       => in_array($region, UbicacionesEcuador::REGIONES, true) ? $region : '',
            'nivel_riesgo' => in_array($nivelRiesgo, self::RIESGOS_PERMITIDOS, true) ? $nivelRiesgo : '',
            'busqueda'     => $busqueda,
        ];

        $resultadoModel = new ResultadoEncuestaModel();

        return view('responsabilidad_social/registros_index', [
            'titulo'     => 'Consulta de Denuncias y Evidencias',
            'registros'  => $resultadoModel->buscarRegistros($filtros),
            'filtros'    => $filtros,
            'fechaHoy'   => $fechas['fecha_hoy'],
            'fechaError' => $fechas['fecha_error'],
            'provincias' => UbicacionesEcuador::obtenerProvincias(),
            'regiones'   => UbicacionesEcuador::REGIONES,
        ]);
    }

    public function registroDetalle(int $id)
    {
        $resultadoModel = new ResultadoEncuestaModel();
        $resultado      = $resultadoModel->obtenerDetalle($id);

        if (! $resultado) {
            return redirect()->to(site_url('responsabilidad-social/registros'))
                ->with('error', 'El registro solicitado no existe.');
        }

        $pcModel        = new PersonaCuestionarioModel();
        $evidenciaModel = new EvidenciaEncuestaModel();

        return view('responsabilidad_social/registro_detalle', [
            'titulo'     => 'Caso ' . $resultado['codigo_caso'],
            'resultado'  => $resultado,
            'respuestas' => $pcModel->listarPorResultado($id),
            'evidencias' => $evidenciaModel->listarPorResultado($id),
        ]);
    }

    public function descargarEvidencia(int $evidenciaId)
    {
        $evidenciaModel = new EvidenciaEncuestaModel();
        $evidencia      = $evidenciaModel->find($evidenciaId);

        if (! $evidencia) {
            return redirect()->back()->with('error', 'El archivo de evidencia no existe.');
        }

        $rutaSegura = EvidenciaStorage::resolverArchivoSeguro((string) $evidencia['ruta_completa']);
        if ($rutaSegura === null) {
            return redirect()->back()->with('error', 'No se encontró el archivo físico en el almacenamiento confidencial del servidor.');
        }

        return $this->response->download($rutaSegura, null)->setFileName($evidencia['nombre_original']);
    }

    // =========================================================
    // TABLERO ESTADÍSTICO (AÑO, PROVINCIA, REGIÓN, RIESGO)
    // =========================================================

    public function estadisticas(): string
    {
        $fechas    = $this->extraerFiltrosFecha();
        $provincia = trim((string) ($this->request->getGet('provincia') ?? ''));
        $region    = trim((string) ($this->request->getGet('region') ?? ''));

        $filtros = [
            'fecha_desde' => $fechas['fecha_desde'],
            'fecha_hasta' => $fechas['fecha_hasta'],
            'provincia'   => in_array($provincia, UbicacionesEcuador::obtenerProvincias(), true) ? $provincia : '',
            'region'      => in_array($region, UbicacionesEcuador::REGIONES, true) ? $region : '',
        ];

        $resultadoModel = new ResultadoEncuestaModel();

        return view('responsabilidad_social/estadisticas', [
            'titulo'     => 'Estadísticas - Responsabilidad Social',
            'resumen'    => $resultadoModel->obtenerResumenEstadistico($filtros),
            'filtros'    => $filtros,
            'fechaHoy'   => $fechas['fecha_hoy'],
            'fechaError' => $fechas['fecha_error'],
            'provincias' => UbicacionesEcuador::obtenerProvincias(),
            'regiones'   => UbicacionesEcuador::REGIONES,
        ]);
    }
}
