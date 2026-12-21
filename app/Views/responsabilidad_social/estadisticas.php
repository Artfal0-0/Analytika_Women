<?= $this->include('layouts/header') ?>
<?= $this->include('responsabilidad_social/_styles') ?>

<?php
$total = max(1, (int) $resumen['total']);
$riesgos = $resumen['por_riesgo'];
?>

<section class="inst-card">
    <div class="rs-header-row">
        <div>
            <span class="section-breadcrumb">Responsabilidad Social · Analítica</span>
            <h1>Tablero Estadístico de Denuncias</h1>
        </div>
        <div class="rs-actions">
            <a class="rs-btn rs-btn-outline" href="<?= site_url('responsabilidad-social/registros') ?>">Consultar Registros</a>
            <a class="rs-btn rs-btn-secondary" href="<?= site_url('areas/responsabilidad-social') ?>">Volver</a>
        </div>
    </div>

    <?php if (! empty($fechaError)): ?>
        <div class="rs-alert rs-alert-error"><?= esc($fechaError) ?></div>
    <?php endif; ?>

    <form method="get" action="<?= site_url('responsabilidad-social/estadisticas') ?>" class="rs-section-box">
        <div class="rs-form-grid">
            <div class="rs-field" style="margin-bottom:0;">
                <label for="provincia">Provincia</label>
                <select id="provincia" name="provincia">
                    <option value="">Todas las provincias</option>
                    <?php foreach ($provincias as $prov): ?>
                        <option value="<?= esc($prov) ?>" <?= ($filtros['provincia'] ?? '') === $prov ? 'selected' : '' ?>>
                            <?= esc($prov) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="rs-field" style="margin-bottom:0;">
                <label for="region">Región</label>
                <select id="region" name="region">
                    <option value="">Todas las regiones</option>
                    <?php foreach ($regiones as $reg): ?>
                        <option value="<?= esc($reg) ?>" <?= ($filtros['region'] ?? '') === $reg ? 'selected' : '' ?>>
                            <?= esc($reg) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="rs-field" style="margin-bottom:0;">
                <label for="fecha_desde">Fecha desde</label>
                <input type="date" id="fecha_desde" name="fecha_desde" value="<?= esc((string) ($filtros['fecha_desde'] ?? '')) ?>" max="<?= esc($fechaHoy) ?>">
            </div>

            <div class="rs-field" style="margin-bottom:0;">
                <label for="fecha_hasta">Fecha hasta</label>
                <input type="date" id="fecha_hasta" name="fecha_hasta" value="<?= esc((string) ($filtros['fecha_hasta'] ?? '')) ?>" max="<?= esc($fechaHoy) ?>"<?= ! empty($filtros['fecha_desde']) ? ' min="' . esc((string) $filtros['fecha_desde']) . '"' : '' ?>>
            </div>
        </div>

        <div class="rs-actions" style="margin-top:14px;">
            <button type="submit" class="rs-btn rs-btn-primary rs-btn-sm">Aplicar Filtros</button>
            <a class="rs-btn rs-btn-secondary rs-btn-sm" href="<?= site_url('responsabilidad-social/estadisticas') ?>">Limpiar</a>
        </div>
    </form>

    <div class="rs-kpi-grid">
        <div class="rs-kpi-card">
            <div class="rs-kpi-label">Total Denuncias</div>
            <div class="rs-kpi-value"><?= (int) $resumen['total'] ?></div>
        </div>
        <div class="rs-kpi-card">
            <div class="rs-kpi-label">Riesgo Alto</div>
            <div class="rs-kpi-value" style="color:#991b1b;"><?= (int) ($riesgos['Alto'] ?? 0) ?></div>
        </div>
        <div class="rs-kpi-card">
            <div class="rs-kpi-label">Riesgo Medio</div>
            <div class="rs-kpi-value" style="color:#92400e;"><?= (int) ($riesgos['Medio'] ?? 0) ?></div>
        </div>
        <div class="rs-kpi-card">
            <div class="rs-kpi-label">Riesgo Bajo</div>
            <div class="rs-kpi-value" style="color:#166534;"><?= (int) ($riesgos['Bajo'] ?? 0) ?></div>
        </div>
        <div class="rs-kpi-card">
            <div class="rs-kpi-label">Promedio Calificación</div>
            <div class="rs-kpi-value"><?= number_format((float) $resumen['promedio_puntaje'], 1) ?>%</div>
        </div>
    </div>

    <?php if ((int) $resumen['total'] === 0): ?>
        <div class="rs-alert rs-alert-info">
            Aún no existen datos para los filtros seleccionados. Registra una denuncia para visualizar los gráficos estadísticos.
        </div>
    <?php else: ?>
        <div class="inst-grid">
            <div class="inst-item">
                <h3>Distribución por Nivel de Riesgo</h3>
                <?php
                $coloresRiesgo = [
                    'Alto'  => '#dc2626',
                    'Medio' => '#d97706',
                    'Bajo'  => '#16a34a',
                ];
                ?>
                <?php foreach (['Alto', 'Medio', 'Bajo'] as $nivel): ?>
                    <?php
                    $cant = (int) ($riesgos[$nivel] ?? 0);
                    $pct  = round(($cant / $total) * 100, 1);
                    ?>
                    <div class="rs-bar-row">
                        <div class="rs-bar-meta">
                            <span>Riesgo <?= $nivel ?></span>
                            <span><?= $cant ?> (<?= $pct ?>%)</span>
                        </div>
                        <div class="rs-bar-track">
                            <div class="rs-bar-fill" style="width:<?= $pct ?>%; background:<?= $coloresRiesgo[$nivel] ?>;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="inst-item">
                <h3>Casos por Región</h3>
                <?php foreach ($resumen['por_region'] as $item): ?>
                    <?php
                    $cant = (int) $item['cantidad'];
                    $pct  = round(($cant / $total) * 100, 1);
                    ?>
                    <div class="rs-bar-row">
                        <div class="rs-bar-meta">
                            <span><?= esc($item['region']) ?></span>
                            <span><?= $cant ?> (<?= $pct ?>%)</span>
                        </div>
                        <div class="rs-bar-track">
                            <div class="rs-bar-fill" style="width:<?= $pct ?>%; background:#172554;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="inst-item">
                <h3>Casos por Género</h3>
                <?php foreach ($resumen['por_genero'] as $item): ?>
                    <?php
                    $cant = (int) $item['cantidad'];
                    $pct  = round(($cant / $total) * 100, 1);
                    ?>
                    <div class="rs-bar-row">
                        <div class="rs-bar-meta">
                            <span><?= esc($item['genero']) ?></span>
                            <span><?= $cant ?> (<?= $pct ?>%)</span>
                        </div>
                        <div class="rs-bar-track">
                            <div class="rs-bar-fill" style="width:<?= $pct ?>%; background:#2563eb;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="inst-grid" style="margin-top:20px;">
            <div class="inst-item">
                <h3>Desglose por Provincia</h3>
                <table class="rs-table">
                    <thead>
                        <tr>
                            <th>Provincia</th>
                            <th>Total</th>
                            <th>Riesgo Alto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resumen['por_provincia'] as $item): ?>
                            <tr>
                                <td><?= esc($item['provincia']) ?></td>
                                <td><strong><?= (int) $item['cantidad'] ?></strong></td>
                                <td><?= (int) $item['alto'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="inst-item">
                <h3>Histórico por Año</h3>
                <table class="rs-table">
                    <thead>
                        <tr>
                            <th>Año</th>
                            <th>Total Casos</th>
                            <th>Promedio Riesgo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resumen['por_anio'] as $item): ?>
                            <tr>
                                <td><strong><?= (int) $item['anio'] ?></strong></td>
                                <td><?= (int) $item['cantidad'] ?></td>
                                <td><?= number_format((float) $item['promedio_puntaje'], 1) ?>%</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</section>

<?= $this->include('responsabilidad_social/_fecha_rango_script') ?>

</main>
</body>
</html>
