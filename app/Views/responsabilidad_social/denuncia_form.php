<?= $this->include('layouts/header') ?>
<?= $this->include('responsabilidad_social/_styles') ?>

<?php
$esAnonimoPrevio = (bool) old('es_anonimo', false, false);
?>

<section class="inst-card">
    <div class="rs-header-row">
        <div>
            <span class="section-breadcrumb">Responsabilidad Social</span>
            <h1>Denuncia de Violencia de Género</h1>
        </div>
        <div class="rs-actions">
            <a class="rs-btn rs-btn-secondary" href="<?= site_url('areas/responsabilidad-social') ?>">Volver</a>
        </div>
    </div>

    <?php if (session()->getFlashdata('errores')): ?>
        <div class="rs-alert rs-alert-error">
            <strong>Por favor corrige los siguientes errores:</strong>
            <ul>
                <?php foreach ((array) session()->getFlashdata('errores') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($preguntas === []): ?>
        <div class="rs-alert rs-alert-info">
            No hay preguntas activas configuradas para el formulario. Contacta al administrador o al grupo de investigación.
        </div>
    <?php else: ?>
        <form action="<?= site_url('responsabilidad-social/denuncia/guardar') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="rs-section-box">
                <h2>1. Datos de la Persona y Registro</h2>
                <p class="inst-text" style="font-size:0.9rem;">
                    Tu información y evidencias se manejan de forma confidencial bajo un <strong>código de caso único</strong>.
                    Puedes realizar un <strong>registro anónimo</strong> o ingresar tus datos (la cédula es opcional).
                    El año (<strong><?= (int) $anioActual ?></strong>) se registra automáticamente para estadísticas.
                </p>

                <div class="rs-field" style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:7px; padding:12px 14px;">
                    <label style="display:inline-flex; align-items:center; gap:9px; margin:0; cursor:pointer; color:#1e3a8a;">
                        <input type="checkbox" id="es_anonimo" name="es_anonimo" value="1" <?= $esAnonimoPrevio ? 'checked' : '' ?>>
                        <span><strong>Registrar de forma anónima</strong> (no se solicitará nombre ni cédula)</span>
                    </label>
                </div>

                <div class="rs-form-grid" id="bloque-identificacion">
                    <div class="rs-field">
                        <label for="nombre">Nombre completo <span id="marca-nombre-req">*</span></label>
                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="<?= esc((string) old('nombre', '', false)) ?>"
                            placeholder="Nombre y apellidos"
                            minlength="2"
                            maxlength="150"
                            <?= $esAnonimoPrevio ? 'disabled' : 'required' ?>
                        >
                    </div>

                    <div class="rs-field">
                        <label for="cedula">Cédula / Código personal (opcional)</label>
                        <input
                            type="text"
                            id="cedula"
                            name="cedula"
                            value="<?= esc((string) old('cedula', '', false)) ?>"
                            placeholder="Opcional (ej. 1712345678)"
                            minlength="5"
                            maxlength="20"
                            pattern="[A-Za-z0-9-]+"
                            <?= $esAnonimoPrevio ? 'disabled' : '' ?>
                        >
                    </div>
                </div>

                <div class="rs-form-grid">
                    <div class="rs-field">
                        <label for="edad">Edad *</label>
                        <input
                            type="number"
                            id="edad"
                            name="edad"
                            min="1"
                            max="120"
                            step="1"
                            value="<?= esc((string) old('edad', '', false)) ?>"
                            placeholder="Ej. 28"
                            required
                        >
                    </div>

                    <div class="rs-field">
                        <label for="sexo">Sexo</label>
                        <select id="sexo" name="sexo">
                            <option value="">Selecciona una opción</option>
                            <?php foreach (['Mujer', 'Hombre', 'Intersexual', 'Prefiere no decir'] as $opSexo): ?>
                                <option value="<?= esc($opSexo) ?>" <?= old('sexo', '', false) === $opSexo ? 'selected' : '' ?>>
                                    <?= esc($opSexo) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="rs-field">
                        <label for="genero">Género *</label>
                        <select id="genero" name="genero" required>
                            <option value="">Selecciona el género</option>
                            <?php foreach (['Femenino', 'Masculino', 'No binario', 'Otro', 'Prefiere no decir'] as $opGenero): ?>
                                <option value="<?= esc($opGenero) ?>" <?= old('genero', '', false) === $opGenero ? 'selected' : '' ?>>
                                    <?= esc($opGenero) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="rs-field">
                        <label for="provincia">Provincia *</label>
                        <select id="provincia" name="provincia" required>
                            <option value="">Selecciona una provincia</option>
                            <?php foreach ($provincias as $prov): ?>
                                <option value="<?= esc($prov) ?>" <?= old('provincia', '', false) === $prov ? 'selected' : '' ?>>
                                    <?= esc($prov) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="rs-field">
                        <label for="region">Región *</label>
                        <select id="region" name="region" required>
                            <option value="">Selecciona una región</option>
                            <?php foreach ($regiones as $reg): ?>
                                <option value="<?= esc($reg) ?>" <?= old('region', '', false) === $reg ? 'selected' : '' ?>>
                                    <?= esc($reg) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="rs-field">
                        <label for="ciudad">Ciudad *</label>
                        <input
                            type="text"
                            id="ciudad"
                            name="ciudad"
                            value="<?= esc((string) old('ciudad', '', false)) ?>"
                            placeholder="Ej. Latacunga, Quito..."
                            minlength="2"
                            maxlength="100"
                            required
                        >
                    </div>
                </div>
            </div>

            <div class="rs-section-box">
                <h2>2. Cuestionario de Evaluación</h2>
                <p class="inst-text" style="font-size:0.9rem;">
                    Responde las preguntas configuradas. Al finalizar, el sistema generará una clasificación orientativa de riesgo (Bajo, Medio o Alto).
                </p>

                <?php $oldRespuestas = (array) (old('respuestas', null, false) ?? []); ?>
                <?php foreach ($preguntas as $index => $p): ?>
                    <?php $pid = (int) $p['id']; ?>
                    <div class="rs-question-card">
                        <div class="rs-question-title">
                            <?= ($index + 1) ?>. <?= esc($p['pregunta']) ?>
                            <?php if ($p['tipo_respuesta'] === 'si_no'): ?>
                                <span style="color:#b91c1c;">*</span>
                            <?php endif; ?>
                        </div>

                        <?php if ($p['tipo_respuesta'] === 'si_no'): ?>
                            <?php $valorPrevio = $oldRespuestas[$pid] ?? ''; ?>
                            <div class="rs-radio-group">
                                <label class="rs-radio-option">
                                    <input type="radio" name="respuestas[<?= $pid ?>]" value="Si" <?= $valorPrevio === 'Si' ? 'checked' : '' ?> required>
                                    <span>Sí</span>
                                </label>
                                <label class="rs-radio-option">
                                    <input type="radio" name="respuestas[<?= $pid ?>]" value="No" <?= $valorPrevio === 'No' ? 'checked' : '' ?> required>
                                    <span>No</span>
                                </label>
                            </div>
                        <?php else: ?>
                            <div class="rs-field" style="margin-bottom:0;">
                                <textarea
                                    name="respuestas[<?= $pid ?>]"
                                    rows="2"
                                    placeholder="Ingresa tu respuesta corta o detalle adicional..."
                                ><?= esc((string) ($oldRespuestas[$pid] ?? '')) ?></textarea>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="rs-section-box">
                <h2>3. Documentos de Evidencia (Opcional — Uno o varios archivos)</h2>
                <p class="inst-text" style="font-size:0.9rem;">
                    Puedes adjuntar uno o varios archivos de respaldo (imágenes, PDF, documentos, audios, etc.).
                    Se almacenan de forma privada en el servidor asociados únicamente al código de caso generado.
                </p>

                <div class="rs-field" style="margin-bottom:8px;">
                    <label for="evidencias">Seleccionar archivos de evidencia</label>
                    <input type="file" id="evidencias" name="evidencias[]" multiple>
                </div>
                <ul id="lista-archivos-preview" style="margin:8px 0 0 18px; color:#334155; font-size:0.9rem;"></ul>
            </div>

            <div class="rs-actions">
                <button type="submit" class="rs-btn rs-btn-primary">Guardar Denuncia</button>
                <a class="rs-btn rs-btn-secondary" href="<?= site_url('areas/responsabilidad-social') ?>">Cancelar</a>
            </div>
        </form>
    <?php endif; ?>
</section>

<script>
(function () {
    const checkAnonimo = document.getElementById('es_anonimo');
    const bloqueId = document.getElementById('bloque-identificacion');
    const inputNombre = document.getElementById('nombre');
    const inputCedula = document.getElementById('cedula');

    function actualizarAnonimo() {
        if (!checkAnonimo || !bloqueId || !inputNombre || !inputCedula) {
            return;
        }
        const anon = checkAnonimo.checked;
        inputNombre.disabled = anon;
        inputCedula.disabled = anon;
        inputNombre.required = !anon;
        bloqueId.style.display = anon ? 'none' : 'grid';
    }

    if (checkAnonimo) {
        checkAnonimo.addEventListener('change', actualizarAnonimo);
        actualizarAnonimo();
    }

    const provinciasRegion = <?= json_encode($provinciasPorRegion, JSON_UNESCAPED_UNICODE) ?>;
    const selectProvincia = document.getElementById('provincia');
    const selectRegion = document.getElementById('region');

    if (selectProvincia && selectRegion) {
        selectProvincia.addEventListener('change', function () {
            const region = provinciasRegion[this.value] || '';
            if (region) {
                selectRegion.value = region;
            }
        });
    }

    const inputEvidencias = document.getElementById('evidencias');
    const preview = document.getElementById('lista-archivos-preview');
    if (inputEvidencias && preview) {
        inputEvidencias.addEventListener('change', function () {
            preview.innerHTML = '';
            for (const file of this.files) {
                const li = document.createElement('li');
                const kb = Math.max(1, Math.round(file.size / 1024));
                li.textContent = `${file.name} (${kb} KB)`;
                preview.appendChild(li);
            }
        });
    }
})();
</script>

</main>
</body>
</html>
