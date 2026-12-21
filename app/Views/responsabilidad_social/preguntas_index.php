<?= $this->include('layouts/header') ?>
<?= $this->include('responsabilidad_social/_styles') ?>

<section class="inst-card">
    <div class="rs-header-row">
        <div>
            <span class="section-breadcrumb">Responsabilidad Social · Denuncia de Violencia de Género</span>
            <h1>Mantenimiento de Preguntas</h1>
        </div>
        <div class="rs-actions">
            <a class="rs-btn rs-btn-primary" href="<?= site_url('responsabilidad-social/preguntas/nueva') ?>">
                + Nueva Pregunta
            </a>
            <a class="rs-btn rs-btn-outline" href="<?= site_url('responsabilidad-social/denuncia') ?>">
                Abrir Formulario
            </a>
            <a class="rs-btn rs-btn-secondary" href="<?= site_url('areas/responsabilidad-social') ?>">Volver</a>
        </div>
    </div>

    <?php if (session()->getFlashdata('mensaje')): ?>
        <div class="rs-alert rs-alert-success"><?= esc(session()->getFlashdata('mensaje')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="rs-alert rs-alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <p class="inst-text">
        Configura las preguntas del cuestionario único <strong>Denuncia de Violencia de Género</strong>.
        Las preguntas activas se muestran dinámicamente en el formulario respetando el orden definido.
    </p>

    <?php if ($preguntas === []): ?>
        <div class="rs-alert rs-alert-info">
            Aún no hay preguntas configuradas. Haz clic en <strong>+ Nueva Pregunta</strong> para agregar la primera.
        </div>
    <?php else: ?>
        <div class="rs-table-wrap">
            <table class="rs-table">
                <thead>
                    <tr>
                        <th style="width:80px;">Orden</th>
                        <th>Pregunta</th>
                        <th style="width:150px;">Tipo de Respuesta</th>
                        <th style="width:110px;">Estado</th>
                        <th style="width:270px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($preguntas as $p): ?>
                        <tr>
                            <td><strong>#<?= (int) $p['orden'] ?></strong></td>
                            <td><?= esc($p['pregunta']) ?></td>
                            <td>
                                <?= $p['tipo_respuesta'] === 'si_no' ? 'Sí / No' : 'Respuesta corta' ?>
                            </td>
                            <td>
                                <?php if ((int) $p['activo'] === 1): ?>
                                    <span class="rs-badge estado-activo">Activa</span>
                                <?php else: ?>
                                    <span class="rs-badge estado-inactivo">Inactiva</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="rs-actions" style="gap:6px;">
                                    <a class="rs-btn rs-btn-outline rs-btn-sm" href="<?= site_url('responsabilidad-social/preguntas/editar/' . (int) $p['id']) ?>">
                                        Editar
                                    </a>
                                    <form action="<?= site_url('responsabilidad-social/preguntas/estado/' . (int) $p['id']) ?>" method="post" style="display:inline;">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="rs-btn rs-btn-secondary rs-btn-sm">
                                            <?= (int) $p['activo'] === 1 ? 'Desactivar' : 'Activar' ?>
                                        </button>
                                    </form>
                                    <form action="<?= site_url('responsabilidad-social/preguntas/eliminar/' . (int) $p['id']) ?>" method="post" onsubmit="return confirm('¿Seguro que deseas eliminar esta pregunta? Las respuestas históricas ya registradas se conservarán.');" style="display:inline;">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="rs-btn rs-btn-danger rs-btn-sm">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

</main>
</body>
</html>
