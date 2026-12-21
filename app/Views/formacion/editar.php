
<?= $this->include('layouts/header') ?>

<style>
.editar-proyecto {
    max-width: 850px;
    margin: 30px auto;
    padding: 30px;
    background: white;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(30,64,175,.10);
}
.editar-proyecto h1 { color: #173b73; }
.editar-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}
.editar-campo {
    display: flex;
    flex-direction: column;
    gap: 7px;
}
.editar-campo.completo { grid-column: 1 / -1; }
.editar-campo label { font-weight: 600; color: #263b60; }
.editar-campo input, .editar-campo select,
.editar-campo textarea {
    padding: 11px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    font: inherit;
}
@media(max-width:600px) {
    .editar-grid { grid-template-columns: 1fr; }
}
</style>

<section class="editar-proyecto">

    <h1>Editar proyecto</h1>

    <form action="<?= site_url('investigacion/formacion/actualizar/' . $formacion['id']) ?>"
          method="post" enctype="multipart/form-data">

        <?= csrf_field() ?>

        <div class="editar-grid">

            <div class="editar-campo">
                <label>Área de Trabajo</label>
                <input type="text" name="area_trabajo"
                       value="<?= esc(old('area_trabajo', $formacion['area_trabajo'])) ?>" required>
            </div>

            <div class="editar-campo">
                <label>Nombre del proyecto</label>
                <input type="text" name="titulo"
                       value="<?= esc(old('titulo', $formacion['titulo'])) ?>" required>
            </div>

            <div class="editar-campo">
                <label>Institución</label>
                <input type="text" name="institucion"
                       value="<?= esc(old('institucion', $formacion['institucion'])) ?>">
            </div>

            <div class="editar-campo">
                <label>Tipo</label>
                <select name="tipo">
                    <option value="curso" <?= $formacion['tipo'] === 'curso' ? 'selected' : '' ?>>Curso</option>
                    <option value="evento" <?= $formacion['tipo'] === 'evento' ? 'selected' : '' ?>>Evento</option>
                </select>
            </div>

            <div class="editar-campo">
                <label>Modalidad</label>
                <select name="modalidad">
                    <option value="virtual" <?= $formacion['modalidad'] === 'virtual' ? 'selected' : '' ?>>Virtual</option>
                    <option value="presencial" <?= $formacion['modalidad'] === 'presencial' ? 'selected' : '' ?>>Presencial</option>
                    <option value="hibrida" <?= $formacion['modalidad'] === 'hibrida' ? 'selected' : '' ?>>Híbrida</option>
                </select>
            </div>

            <div class="editar-campo">
                <label>Fecha de inicio</label>
                <input type="date" name="fecha_inicio"
                       value="<?= esc($formacion['fecha_inicio']) ?>" required>
            </div>

            <div class="editar-campo">
                <label>Fecha de entrega</label>
                <input type="date" name="fecha_fin"
                       value="<?= esc($formacion['fecha_fin']) ?>" required>
            </div>

            <div class="editar-campo">
                <label>Nueva imagen</label>
                <input type="file" name="imagen" accept="image/*">

                <?php if (!empty($formacion['imagen'])): ?>
                    <img src="<?= base_url('uploads/formaciones/' . $formacion['imagen']) ?>"
                         style="width:130px;margin-top:10px;border-radius:8px;">
                <?php endif; ?>
            </div>

            <div class="editar-campo completo">
                <label>URL informativo</label>
                <input type="url" name="enlace_virtual"
                       value="<?= esc($formacion['enlace_virtual'] ?? '') ?>">
            </div>

            <div class="editar-campo completo">
                <label>Descripción</label>
                <textarea name="descripcion" rows="5" required><?= esc($formacion['descripcion']) ?></textarea>
            </div>

        </div>

        <div style="display:flex;gap:12px;margin-top:25px;">
            <button type="submit"
                    style="background:#1756b5;color:white;padding:12px 22px;border:0;border-radius:7px;cursor:pointer;">
                Guardar cambios
            </button>

            <a href="<?= site_url('areas/formacion') ?>"
               style="background:#64748b;color:white;padding:12px 22px;border-radius:7px;text-decoration:none;">
                Cancelar
            </a>
        </div>

    </form>
</section>

</main>
</body>
</html>
