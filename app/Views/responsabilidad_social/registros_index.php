<?= $this->include('layouts/header') ?>
<?= $this->include('responsabilidad_social/_styles') ?>

<section class="inst-card">
    <div class="rs-header-row">
        <div>
            <span class="section-breadcrumb">Responsabilidad Social</span>
            <h1>Consulta de Denuncias y Evidencias</h1>
        </div>
        <div class="rs-actions">
            <a class="rs-btn rs-btn-outline" href="<?= site_url('responsabilidad-social/estadisticas') ?>">Tablero Estadístico</a>
            <a class="rs-btn rs-btn-primary" href="<?= site_url('responsabilidad-social/denuncia') ?>">+ Nueva Denuncia</a>
            <a class="rs-btn rs-btn-secondary" href="<?= site_url('areas/responsabilidad-social') ?>">Volver</a>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="rs-alert rs-alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if (! empty($fechaError)): ?>
        <div class="rs-alert rs-alert-error"><?= esc($fechaError) ?></div>
    <?php endif; ?>

    <form method="get" action="<?= site_url('responsabilidad-social/registros') ?>" class="rs-section-box">
        <div class="rs-form-grid">
            <div class="rs-field" style="margin-bottom:0;">
                <label for="busqueda">Código de caso, Nombre, Cédula o Ciudad</label>
                <input type="text" id="busqueda" name="busqueda" value="<?= esc((string) ($filtros['busqueda'] ?? '')) ?>" placeholder="Buscar...">
            </div>

            <div class="rs-field" style="margin-bottom:0;">
                <label for="provincia">Provincia</label>
                <select id="provincia" name="provincia">
                    <option value="">Todas</option>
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
                    <option value="">Todas</option>
                    <?php foreach ($regiones as $reg): ?>
                        <option value="<?= esc($reg) ?>" <?= ($filtros['region'] ?? '') === $reg ? 'selected' : '' ?>>
                            <?= esc($reg) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="rs-field" style="margin-bottom:0;">
                <label for="nivel_riesgo">Nivel de Riesgo</label>
                <select id="nivel_riesgo" name="nivel_riesgo">
                    <option value="">Todos</option>
                    <?php foreach (['Alto', 'Medio', 'Bajo'] as $nr): ?>
                        <option value="<?= $nr ?>" <?= ($filtros['nivel_riesgo'] ?? '') === $nr ? 'selected' : '' ?>>
                            <?= $nr ?>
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
            <button type="submit" class="rs-btn rs-btn-primary rs-btn-sm">Filtrar</button>
            <a class="rs-btn rs-btn-secondary rs-btn-sm" href="<?= site_url('responsabilidad-social/registros') ?>">Limpiar</a>
        </div>
    </form>

    <?php if ($registros === []): ?>
        <div class="rs-alert rs-alert-info">
            No se encontraron registros con los criterios seleccionados.
        </div>
    <?php else: ?>
        <div class="rs-table-wrap">
            <table class="rs-table">
                <thead>
                    <tr>
                        <th>Código de Caso</th>
                        <th>Fecha / Año</th>
                        <th>Persona</th>
                        <th>Ubicación</th>
                        <th>Calificación</th>
                        <th>Riesgo</th>
                        <th>Evidencias</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $r): ?>
                        <?php
                        $claseRiesgo = match ($r['nivel_riesgo']) {
                            'Alto'  => 'riesgo-alto',
                            'Medio' => 'riesgo-medio',
                            default => 'riesgo-bajo',
                        };
                        $esAnonimo = (int) ($r['es_anonimo'] ?? 0) === 1;
                        ?>
                        <tr>
                            <td><strong><?= esc($r['codigo_caso']) ?></strong></td>
                            <td>
                                <div><?= esc(date('Y-m-d H:i', strtotime((string) $r['created_at']))) ?></div>
                                <small style="color:#64748b;">Año: <?= (int) $r['anio'] ?></small>
                            </td>
                            <td>
                                <?php if ($esAnonimo): ?>
                                    <div><span class="rs-badge estado-inactivo">Anónimo</span></div>
                                <?php else: ?>
                                    <div><strong><?= esc($r['nombre'] ?: 'Sin nombre') ?></strong></div>
                                    <?php if (! empty($r['cedula'])): ?>
                                        <small style="color:#64748b;">ID: <?= esc($r['cedula']) ?> · </small>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <small style="color:#64748b;"><?= (int) $r['edad'] ?> años · <?= esc($r['genero']) ?></small>
                            </td>
                            <td>
                                <div><?= esc($r['ciudad']) ?>, <?= esc($r['provincia']) ?></div>
                                <small style="color:#64748b;">Región: <?= esc($r['region']) ?></small>
                            </td>
                            <td>
                                <strong><?= number_format((float) $r['puntaje_calificacion'], 1) ?>%</strong>
                                <div style="font-size:0.8rem; color:#64748b;"><?= (int) $r['respuestas_si'] ?> Sí</div>
                            </td>
                            <td>
                                <span class="rs-badge <?= $claseRiesgo ?>"><?= esc($r['nivel_riesgo']) ?></span>
                            </td>
                            <td><?= (int) $r['total_evidencias'] ?> archivo(s)</td>
                            <td>
                                <a class="rs-btn rs-btn-primary rs-btn-sm" href="<?= site_url('responsabilidad-social/registros/' . (int) $r['id']) ?>">
                                    Ver detalle
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?= $this->include('responsabilidad_social/_fecha_rango_script') ?>

</main>
</body>
</html>
