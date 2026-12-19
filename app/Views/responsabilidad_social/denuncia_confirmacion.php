<?= $this->include('layouts/header') ?>
<?= $this->include('responsabilidad_social/_styles') ?>

<?php
$nivel = (string) ($resultado['nivel_riesgo'] ?? 'Bajo');
$claseRiesgo = match ($nivel) {
    'Alto'  => 'riesgo-alto',
    'Medio' => 'riesgo-medio',
    default => 'riesgo-bajo',
};
$esAnonimo = (int) ($resultado['es_anonimo'] ?? 0) === 1;
?>

<section class="inst-card">
    <div class="rs-header-row">
        <div>
            <span class="section-breadcrumb">Responsabilidad Social</span>
            <h1>Registro Completado — <?= esc($resultado['codigo_caso']) ?></h1>
        </div>
        <div class="rs-actions">
            <a class="rs-btn rs-btn-primary" href="<?= site_url('responsabilidad-social/denuncia') ?>">Registrar Otra Denuncia</a>
            <a class="rs-btn rs-btn-secondary" href="<?= site_url('areas/responsabilidad-social') ?>">Volver al Módulo</a>
        </div>
    </div>

    <?php if (session()->getFlashdata('mensaje')): ?>
        <div class="rs-alert rs-alert-success"><?= esc(session()->getFlashdata('mensaje')) ?></div>
    <?php endif; ?>

    <div class="rs-kpi-grid">
        <div class="rs-kpi-card">
            <div class="rs-kpi-label">Código de Caso</div>
            <div class="rs-kpi-value" style="font-size:1.35rem;"><?= esc($resultado['codigo_caso']) ?></div>
        </div>
        <div class="rs-kpi-card">
            <div class="rs-kpi-label">Riesgo Orientativo</div>
            <div style="margin-top:6px;">
                <span class="rs-badge <?= $claseRiesgo ?>" style="font-size:1.1rem; padding:6px 14px;">
                    <?= esc($nivel) ?>
                </span>
            </div>
        </div>
        <div class="rs-kpi-card">
            <div class="rs-kpi-label">Calificación</div>
            <div class="rs-kpi-value"><?= number_format((float) $resultado['puntaje_calificacion'], 2) ?>%</div>
        </div>
        <div class="rs-kpi-card">
            <div class="rs-kpi-label">Año Registrado</div>
            <div class="rs-kpi-value"><?= (int) $resultado['anio'] ?></div>
        </div>
    </div>

    <div class="rs-section-box">
        <h2>Resumen del Registro</h2>
        <table class="inst-table">
            <tr>
                <th>Modalidad</th>
                <td><?= $esAnonimo ? 'Registro Anónimo' : 'Registro Identificado' ?></td>
            </tr>
            <?php if (! $esAnonimo): ?>
                <tr>
                    <th>Nombre</th>
                    <td><?= esc($resultado['nombre'] ?: 'No especificado') ?></td>
                </tr>
                <?php if (! empty($resultado['cedula'])): ?>
                    <tr>
                        <th>Cédula / Código personal</th>
                        <td><?= esc($resultado['cedula']) ?></td>
                    </tr>
                <?php endif; ?>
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
                <th>Ubicación</th>
                <td><?= esc($resultado['ciudad']) ?>, <?= esc($resultado['provincia']) ?> (<?= esc($resultado['region']) ?>)</td>
            </tr>
        </table>
    </div>

    <?php if ($evidencias !== []): ?>
        <div class="rs-section-box">
            <h2>Evidencias Adjuntas (<?= count($evidencias) ?>)</h2>
            <p class="inst-text" style="font-size:0.9rem;">
                Tus archivos fueron resguardados de forma confidencial bajo el código de caso <strong><?= esc($resultado['codigo_caso']) ?></strong>.
            </p>
            <ul>
                <?php foreach ($evidencias as $ev): ?>
                    <li style="margin-bottom:6px;">
                        <strong><?= esc($ev['nombre_original']) ?></strong>
                        (<?= number_format(max(1, (int) round(((int) $ev['tamano_bytes']) / 1024))) ?> KB)
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($esGestor): ?>
        <div class="rs-actions">
            <a class="rs-btn rs-btn-outline" href="<?= site_url('responsabilidad-social/registros/' . (int) $resultado['id']) ?>">
                Ver en Consulta de Registros
            </a>
        </div>
    <?php endif; ?>
</section>

</main>
</body>
</html>
