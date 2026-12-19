<?= $this->include('layouts/header') ?>
<?= $this->include('responsabilidad_social/_styles') ?>

<?php
$esEdicion        = is_array($pregunta);
$tipoSeleccionado = (string) old('tipo_respuesta', $pregunta['tipo_respuesta'] ?? 'si_no', false);
$ordenValor       = (int) old('orden', $pregunta['orden'] ?? $siguienteOrden, false);
$activoChecked    = old('pregunta', null, false) !== null
    ? (bool) old('activo', null, false)
    : ($esEdicion ? ((int) $pregunta['activo'] === 1) : true);
?>

<section class="inst-card">
    <div class="rs-header-row">
        <div>
            <span class="section-breadcrumb">Responsabilidad Social · Denuncia de Violencia de Género</span>
            <h1><?= $esEdicion ? 'Editar Pregunta' : 'Nueva Pregunta' ?></h1>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="rs-alert rs-alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form action="<?= site_url('responsabilidad-social/preguntas/guardar') ?>" method="post" class="rs-section-box">
        <?= csrf_field() ?>
        <?php if ($esEdicion): ?>
            <input type="hidden" name="id" value="<?= (int) $pregunta['id'] ?>">
        <?php endif; ?>

        <div class="rs-form-grid">
            <div class="rs-field">
                <label for="tipo_respuesta">Tipo de Respuesta *</label>
                <select id="tipo_respuesta" name="tipo_respuesta" required>
                    <option value="si_no" <?= $tipoSeleccionado === 'si_no' ? 'selected' : '' ?>>Sí / No (evalúa riesgo)</option>
                    <option value="texto_corto" <?= $tipoSeleccionado === 'texto_corto' ? 'selected' : '' ?>>Respuesta corta (informativa)</option>
                </select>
            </div>

            <div class="rs-field">
                <label for="orden">Orden de Presentación *</label>
                <input type="number" id="orden" name="orden" min="1" max="9999" step="1" value="<?= $ordenValor ?>" required>
            </div>
        </div>

        <div class="rs-field">
            <label for="pregunta">Texto de la Pregunta *</label>
            <textarea id="pregunta" name="pregunta" rows="3" minlength="5" maxlength="1000" placeholder="Escribe el texto de la pregunta..." required><?= esc((string) old('pregunta', $pregunta['pregunta'] ?? '', false)) ?></textarea>
        </div>

        <div class="rs-field">
            <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-weight:600;">
                <input type="checkbox" name="activo" value="1" <?= $activoChecked ? 'checked' : '' ?>>
                <span>Pregunta activa en el formulario</span>
            </label>
        </div>

        <div class="rs-actions">
            <button type="submit" class="rs-btn rs-btn-primary">Guardar</button>
            <a class="rs-btn rs-btn-secondary" href="<?= site_url('responsabilidad-social/preguntas') ?>">
                Cancelar
            </a>
        </div>
    </form>
</section>

</main>
</body>
</html>
