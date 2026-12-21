<?= $this->include('layouts/header') ?>
<?= $this->include('responsabilidad_social/_styles') ?>

<?php
$claseRiesgo = match ($resultado['nivel_riesgo']) {
    'Alto'  => 'riesgo-alto',
    'Medio' => 'riesgo-medio',
    default => 'riesgo-bajo',
};
$esAnonimo = (int) ($resultado['es_anonimo'] ?? 0) === 1;
$tituloPersona = $esAnonimo ? 'Registro Anónimo' : ($resultado['nombre'] ?: 'Sin nombre');
?>

<section class="inst-card">
    <div class="rs-header-row">
        <div>
            <span class="section-breadcrumb">Responsabilidad Social · Consulta de Caso</span>
            <h1><?= esc($resultado['codigo_caso']) ?> — <?= esc($tituloPersona) ?></h1>
        </div>
        <div class="rs-actions">
            <a class="rs-btn rs-btn-secondary" href="<?= site_url('responsabilidad-social/registros') ?>">Volver al Listado</a>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="rs-alert rs-alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="rs-kpi-grid">
        <div class="rs-kpi-card">
            <div class="rs-kpi-label">Riesgo Orientativo</div>
            <div style="margin-top:6px;">
                <span class="rs-badge <?= $claseRiesgo ?>" style="font-size:1.1rem; padding:6px 14px;">
                    <?= esc($resultado['nivel_riesgo']) ?>
                </span>
            </div>
        </div>
        <div class="rs-kpi-card">
            <div class="rs-kpi-label">Calificación</div>
            <div class="rs-kpi-value"><?= number_format((float) $resultado['puntaje_calificacion'], 2) ?>%</div>
        </div>
        <div class="rs-kpi-card">
            <div class="rs-kpi-label">Respuestas "Sí"</div>
            <div class="rs-kpi-value"><?= (int) $resultado['respuestas_si'] ?></div>
        </div>
        <div class="rs-kpi-card">
            <div class="rs-kpi-label">Año / Fecha</div>
            <div class="rs-kpi-value" style="font-size:1.25rem;">
                <?= (int) $resultado['anio'] ?>
                <div style="font-size:0.82rem; font-weight:400; color:#64748b; margin-top:4px;">
                    <?= esc(date('Y-m-d H:i', strtotime((string) $resultado['created_at']))) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="rs-section-box">
        <h2>Información del Caso</h2>
        <table class="inst-table">
            <tr>
                <th>Código de Caso</th>
                <td><strong><?= esc($resultado['codigo_caso']) ?></strong></td>
            </tr>
            <tr>
                <th>Modalidad</th>
                <td><?= $esAnonimo ? 'Anónimo' : 'Identificado' ?></td>
            </tr>
            <?php if (! $esAnonimo): ?>
                <tr>
                    <th>Nombre</th>
                    <td><?= esc($resultado['nombre'] ?: 'No especificado') ?></td>
                </tr>
                <tr>
                    <th>Cédula / Código personal</th>
                    <td><?= esc($resultado['cedula'] ?: 'No proporcionada') ?></td>
                </tr>
            <?php endif; ?>
            <tr>
                <th>Edad</th>
                <td><?= (int) $resultado['edad'] ?> años</td>
            </tr>
            <tr>
                <th>Sexo / Género</th>
                <td><?= esc($resultado['sexo'] ?: 'No especificado') ?> / <?= esc($resultado['genero']) ?></td>
            </tr>
            <tr>
                <th>Ciudad / Provincia / Región</th>
                <td><?= esc($resultado['ciudad']) ?> · <?= esc($resultado['provincia']) ?> (<?= esc($resultado['region']) ?>)</td>
            </tr>
            <tr>
                <th>Carpeta de Evidencias en Servidor</th>
                <td>
                    <?php if (! empty($resultado['ruta_evidencias'])): ?>
                        <span class="rs-path-code"><?= esc($resultado['ruta_evidencias']) ?></span>
                    <?php else: ?>
                        <span>Sin archivos adjuntos</span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </div>

    <div class="rs-section-box">
        <h2>Respuestas del Cuestionario</h2>
        <div class="rs-table-wrap">
            <table class="rs-table">
                <thead>
                    <tr>
                        <th style="width:60px;">#</th>
                        <th>Pregunta</th>
                        <th style="width:140px;">Tipo</th>
                        <th style="width:220px;">Respuesta</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($respuestas as $idx => $resp): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td><?= esc($resp['pregunta_texto']) ?></td>
                            <td><?= $resp['tipo_respuesta'] === 'si_no' ? 'Sí / No' : 'Respuesta corta' ?></td>
                            <td>
                                <?php if ($resp['tipo_respuesta'] === 'si_no'): ?>
                                    <span class="rs-badge <?= $resp['respuesta'] === 'Si' ? 'riesgo-alto' : 'riesgo-bajo' ?>">
                                        <?= $resp['respuesta'] === 'Si' ? 'Sí' : 'No' ?>
                                    </span>
                                <?php else: ?>
                                    <?= esc($resp['respuesta']) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="rs-section-box">
        <h2>Documentos de Evidencia Recuperados</h2>
        <?php if ($evidencias === []): ?>
            <p class="inst-text" style="margin:0;">No hay archivos adjuntos en este caso.</p>
        <?php else: ?>
            <div class="rs-table-wrap">
                <table class="rs-table">
                    <thead>
                        <tr>
                            <th>Archivo Original</th>
                            <th>Tipo</th>
                            <th>Tamaño</th>
                            <th>Ruta en Servidor</th>
                            <th>Descargar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($evidencias as $ev): ?>
                            <tr>
                                <td><strong><?= esc($ev['nombre_original']) ?></strong></td>
                                <td><?= esc($ev['tipo_mime'] ?: 'Desconocido') ?></td>
                                <td><?= number_format(max(1, (int) round(((int) $ev['tamano_bytes']) / 1024))) ?> KB</td>
                                <td><span class="rs-path-code"><?= esc($ev['ruta_completa']) ?></span></td>
                                <td>
                                    <a class="rs-btn rs-btn-primary rs-btn-sm" href="<?= site_url('responsabilidad-social/evidencia/descargar/' . (int) $ev['id']) ?>">
                                        Descargar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

</main>
</body>
</html>
