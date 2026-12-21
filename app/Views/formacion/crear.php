
<?= $this->include('layouts/header') ?>

<style>
.formulario-proyecto {
    max-width: 850px;
    margin: 30px auto;
    padding: 30px;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(30,64,175,.10);
}
.formulario-proyecto h1 {
    color: #173b73;
    margin-bottom: 25px;
}
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}
.campo {
    display: flex;
    flex-direction: column;
    gap: 7px;
}
.campo.completo {
    grid-column: 1 / -1;
}
.campo label {
    font-weight: 600;
    color: #263b60;
}
.campo input, .campo select, .campo textarea {
    padding: 11px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    font: inherit;
}
.form-acciones {
    display: flex;
    gap: 12px;
    margin-top: 25px;
}
.btn-guardar {
    background: #1756b5;
    color: white;
    border: 0;
    padding: 12px 22px;
    border-radius: 7px;
    cursor: pointer;
}
.btn-cancelar {
    background: #64748b;
    color: white;
    padding: 12px 22px;
    border-radius: 7px;
    text-decoration: none;
}
@media(max-width:600px) {
    .form-grid { grid-template-columns: 1fr; }
}
</style>

<section class="formulario-proyecto">

    <h1>Registrar nuevo proyecto</h1>

    <?php if (session()->getFlashdata('errors')): ?>
        <div style="color:#b91c1c;margin-bottom:15px;">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <p><?= esc($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('investigacion/formacion/guardar') ?>"
          method="post" enctype="multipart/form-data">

        <?= csrf_field() ?>

        <div class="form-grid">

            <div class="campo">
                <label>Área de Trabajo</label>
                <input type="text" name="area_trabajo"
                       value="<?= old('area_trabajo') ?>" required>
            </div>

            <div class="campo">
                <label>Nombre del proyecto</label>
                <input type="text" name="titulo"
                       value="<?= old('titulo') ?>" required>
            </div>

            <div class="campo">
                <label>Institución</label>
                <input type="text" name="institucion"
                       value="<?= old('institucion') ?>">
            </div>

            <div class="campo">
                <label>Tipo</label>
                <select name="tipo" required>
                    <option value="curso">Curso</option>
                    <option value="evento">Evento</option>
                </select>
            </div>

            <div class="campo">
                <label>Modalidad</label>
                <select name="modalidad" required>
                    <option value="virtual">Virtual</option>
                    <option value="presencial">Presencial</option>
                    <option value="hibrida">Híbrida</option>
                </select>
            </div>

            <div class="campo">
                <label>Fecha de inicio</label>
                <input type="date" name="fecha_inicio" required>
            </div>

            <div class="campo">
                <label>Fecha de entrega</label>
                <input type="date" name="fecha_fin" required>
            </div>

            <div class="campo">
                <label>Imagen del proyecto</label>
                <input type="file" name="imagen" accept="image/*">
            </div>

            <div class="campo completo">
                <label>URL informativo</label>
                <input type="url" name="enlace_virtual"
                       placeholder="https://..." >
            </div>

            <div class="campo completo">
                <label>Descripción</label>
                <textarea name="descripcion" rows="5" required><?= old('descripcion') ?></textarea>
            </div>

        </div>

        <div class="form-acciones">
            <button type="submit" class="btn-guardar">
                Guardar proyecto
            </button>

            <a href="<?= site_url('areas/formacion') ?>"
               class="btn-cancelar">Cancelar</a>
        </div>

    </form>
</section>

</main>
</body>
</html>
