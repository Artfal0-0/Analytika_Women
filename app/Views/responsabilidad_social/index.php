<?= $this->include('layouts/header') ?>
<?= $this->include('responsabilidad_social/_styles') ?>

<section class="inst-card">
    <div class="rs-header-row">
        <div>
            <span class="section-breadcrumb">Áreas de Trabajo</span>
            <h1>Responsabilidad Social</h1>
        </div>
    </div>

    <?php if (session()->getFlashdata('mensaje')): ?>
        <div class="rs-alert rs-alert-success"><?= esc(session()->getFlashdata('mensaje')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="rs-alert rs-alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <p class="inst-lead">
        Espacio institucional dedicado a la atención, registro confidencial y análisis estadístico de casos dentro del eje
        de <strong>Género, Derechos y Responsabilidad Social</strong>.
    </p>

    <div class="rs-hero-cta">
        <div>
            <h2>Denuncia de Violencia de Género</h2>
            <p>
                Registra una denuncia o evaluación de riesgo respondiendo el cuestionario configurado
                (<?= (int) $preguntasActivas ?> preguntas activas) y adjunta documentos o archivos de evidencia.
            </p>
        </div>
        <a class="rs-btn rs-btn-cta" href="<?= site_url('responsabilidad-social/denuncia') ?>">
            Denuncia de Violencia de Género
        </a>
    </div>

    <?php if ($esGestor): ?>
        <?php if ($resumen !== null): ?>
            <div class="rs-kpi-grid">
                <div class="rs-kpi-card">
                    <div class="rs-kpi-label">Denuncias Registradas</div>
                    <div class="rs-kpi-value"><?= (int) $resumen['total'] ?></div>
                </div>
                <div class="rs-kpi-card">
                    <div class="rs-kpi-label">Riesgo Alto</div>
                    <div class="rs-kpi-value" style="color:#991b1b;"><?= (int) ($resumen['por_riesgo']['Alto'] ?? 0) ?></div>
                </div>
                <div class="rs-kpi-card">
                    <div class="rs-kpi-label">Riesgo Medio</div>
                    <div class="rs-kpi-value" style="color:#92400e;"><?= (int) ($resumen['por_riesgo']['Medio'] ?? 0) ?></div>
                </div>
                <div class="rs-kpi-card">
                    <div class="rs-kpi-label">Riesgo Bajo</div>
                    <div class="rs-kpi-value" style="color:#166534;"><?= (int) ($resumen['por_riesgo']['Bajo'] ?? 0) ?></div>
                </div>
            </div>
        <?php endif; ?>

        <h2>Gestión y Análisis del Módulo</h2>
        <div class="inst-grid">
            <div class="inst-item">
                <h3>Mantenimiento de Preguntas</h3>
                <p style="margin-bottom: 14px;">
                    Consulta, agrega, edita, ordena, activa/desactiva o elimina las preguntas del cuestionario único de Denuncia de Violencia de Género.
                </p>
                <a class="rs-btn rs-btn-primary rs-btn-sm" href="<?= site_url('responsabilidad-social/preguntas') ?>">
                    Administrar Preguntas
                </a>
            </div>

            <div class="inst-item">
                <h3>Consulta de Registros y Evidencias</h3>
                <p style="margin-bottom: 14px;">
                    Revisa las denuncias registradas, su evaluación orientativa de riesgo y recupera los archivos de evidencia almacenados por código de caso.
                </p>
                <a class="rs-btn rs-btn-primary rs-btn-sm" href="<?= site_url('responsabilidad-social/registros') ?>">
                    Consultar Registros
                </a>
            </div>

            <div class="inst-item">
                <h3>Tablero Estadístico</h3>
                <p style="margin-bottom: 14px;">
                    Visualiza estadísticas y gráficos por provincia, región, rango de años, género y nivel de riesgo.
                </p>
                <a class="rs-btn rs-btn-primary rs-btn-sm" href="<?= site_url('responsabilidad-social/estadisticas') ?>">
                    Ver Estadísticas
                </a>
            </div>
        </div>
    <?php endif; ?>
</section>

</main>
</body>
</html>
