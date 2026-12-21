<?= $this->include('layouts/header') ?>

<?php
$listaFormaciones = $formaciones ?? [];

/* ---------- Ayudantes (closures para evitar redeclaraciones) ---------- */

// Resuelve la URL de la imagen. Prueba primero la carpeta que usa el panel
// de gestión (uploads/formaciones/) y luego la antigua (uploads/formacion/).
$resolverImagen = function (string $img): string {
    $img = trim($img);

    if ($img === '') {
        return '';
    }

    if (preg_match('#^(https?:)?//#i', $img)) {
        return $img;
    }

    $ruta = ltrim($img, '/');

    if (strpos($ruta, '/') === false) {
        foreach (['uploads/formaciones/', 'uploads/formacion/'] as $carpeta) {
            if (is_file(FCPATH . $carpeta . $ruta)) {
                return base_url($carpeta . rawurlencode($ruta));
            }
        }

        return base_url('uploads/formaciones/' . rawurlencode($ruta));
    }

    return base_url($ruta);
};

$fmtFecha = function ($valor): string {
    $valor = trim((string) $valor);

    if ($valor === '') {
        return '';
    }

    $t = strtotime($valor);

    return $t ? date('d/m/Y', $t) : $valor;
};

$fmtHora = function ($valor): string {
    $valor = trim((string) $valor);

    return $valor === '' ? '' : substr($valor, 0, 5);
};
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* =========================================
   TOKENS (aplican a la página y al modal)
========================================= */

.m4-container,
.m4-modal {
    --azul-900: #12305c;
    --azul-700: #1f56a0;
    --azul-600: #2563eb;
    --azul-100: #e6eefb;
    --azul-50:  #f4f8ff;
    --tinta:    #1b2a47;
    --tinta-2:  #5a6b8c;
    --linea:    #e3e9f4;
    --radio:    12px;

    font-family: 'Public Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
    color: var(--tinta);
}

/* =========================================
   CONTENEDOR Y ENCABEZADO
========================================= */

.m4-container {
    max-width: 1250px;
    margin: 28px auto;
    padding: 0 20px;
}

.m4-header {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 24px 28px;
    margin-bottom: 22px;
    border-radius: var(--radio);
    background: var(--azul-900);
    color: #fff;
}

.m4-header-icon {
    flex: none;
    display: grid;
    place-items: center;
    width: 48px;
    height: 48px;
    border-radius: 10px;
    background: rgba(255, 255, 255, .14);
}

.m4-header-icon svg {
    width: 26px;
    height: 26px;
}

.m4-header h1 {
    margin: 0;
    font-size: 1.6rem;
    font-weight: 700;
    letter-spacing: -.01em;
    line-height: 1.2;
    color: #fff;
}

.m4-header p {
    margin: 4px 0 0;
    font-size: .92rem;
    color: rgba(255, 255, 255, .78);
}

/* =========================================
   TABLA
========================================= */

.m4-table-wrapper {
    overflow-x: auto;
    background: #fff;
    border: 1px solid var(--linea);
    border-radius: var(--radio);
    box-shadow: 0 1px 2px rgba(18, 48, 92, .05), 0 8px 24px rgba(18, 48, 92, .06);
}

.m4-table {
    width: 100%;
    min-width: 980px;
    border-collapse: separate;
    border-spacing: 0;
    font-size: .94rem;
}

.m4-table thead th {
    padding: 14px 16px;
    background: var(--azul-100);
    color: var(--azul-900);
    font-size: .85rem;
    font-weight: 600;
    text-align: left;
    border-bottom: 1px solid #cfdcf2;
    white-space: nowrap;
}

.m4-table thead th.centro,
.m4-table tbody td.centro {
    text-align: center;
}

.m4-table tbody td {
    padding: 16px;
    background: #fff;
    color: var(--tinta);
    text-align: left;
    vertical-align: middle;
    border-bottom: 1px solid var(--linea);
}

.m4-table tbody tr:nth-child(even) td {
    background: var(--azul-50);
}

.m4-table tbody tr:last-child td {
    border-bottom: 0;
}

.m4-table tbody tr:hover td {
    background: var(--azul-100);
    transition: background .15s ease;
}

.m4-nombre {
    font-weight: 600;
    color: var(--azul-900);
}

.m4-fecha {
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

.m4-tipo {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 999px;
    background: var(--azul-100);
    color: var(--azul-700);
    border: 1px solid #c7d8f4;
    font-size: .82rem;
    font-weight: 600;
}

.m4-sin-dato {
    color: var(--tinta-2);
    font-size: .88rem;
}

.m4-thumb {
    display: block;
    width: 110px;
    height: 62px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid var(--linea);
    background: var(--azul-100);
}

.m4-thumb-vacia {
    display: grid;
    place-items: center;
    width: 110px;
    height: 62px;
    border-radius: 8px;
    border: 1px dashed #c4d3ec;
    background: var(--azul-50);
    color: var(--tinta-2);
    font-size: .78rem;
    text-align: center;
    line-height: 1.2;
}

.m4-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--azul-600);
    font-weight: 600;
    text-decoration: none;
}

.m4-link svg {
    width: 15px;
    height: 15px;
    flex: none;
}

.m4-link:hover {
    text-decoration: underline;
}

.m4-btn-detail {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 15px;
    border-radius: 8px;
    border: 1px solid var(--azul-600);
    background: var(--azul-600);
    color: #fff;
    font: inherit;
    font-size: .86rem;
    font-weight: 600;
    line-height: 1;
    white-space: nowrap;
    cursor: pointer;
    transition: background .15s ease, border-color .15s ease;
}

.m4-btn-detail svg {
    width: 16px;
    height: 16px;
    flex: none;
}

.m4-btn-detail:hover {
    background: #1d4ed8;
    border-color: #1d4ed8;
}

.m4-btn-detail:focus-visible,
.m4-link:focus-visible,
.m4-close:focus-visible,
.m4-btn-back:focus-visible,
.m4-btn-enlace:focus-visible {
    outline: 3px solid rgba(37, 99, 235, .45);
    outline-offset: 2px;
}

/* =========================================
   SIN ACTIVIDADES
========================================= */

.m4-empty {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border: 1px solid var(--linea);
    border-radius: var(--radio);
}

.m4-empty .icono-vacio {
    display: grid;
    place-items: center;
    width: 84px;
    height: 84px;
    margin: 0 auto 18px;
    border-radius: 50%;
    background: var(--azul-100);
    color: var(--azul-700);
}

.m4-empty .icono-vacio svg {
    width: 38px;
    height: 38px;
}

.m4-empty h2 {
    margin: 0 0 6px;
    font-size: 1.2rem;
    color: var(--azul-900);
}

.m4-empty p {
    margin: 0 auto;
    max-width: 40ch;
    color: var(--tinta-2);
}

/* =========================================
   MODAL
========================================= */

.m4-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 99999;
    justify-content: center;
    align-items: center;
    padding: 20px;
    background: rgba(15, 23, 42, .55);
    backdrop-filter: blur(3px);
}

.m4-modal.active {
    display: flex;
}

.m4-modal-content {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: 1150px;
    max-height: 92vh;
    background: #f8fafc;
    border-radius: 16px;
    box-shadow: 0 15px 45px rgba(0, 0, 0, .3);
    overflow: hidden;
    animation: m4Appear .22s ease;
}

@keyframes m4Appear {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Encabezado del modal */

.m4-modal-header {
    flex: none;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    padding: 18px 25px;
    background: linear-gradient(110deg, #12366f, #2055a0);
    color: #fff;
}

.m4-modal-header h2 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 700;
    color: #fff;
}

.m4-close {
    background: transparent;
    color: #fff;
    border: 0;
    border-radius: 8px;
    padding: 0 8px;
    font-size: 2.1rem;
    line-height: 1;
    cursor: pointer;
}

.m4-close:hover {
    background: rgba(255, 255, 255, .16);
}

/* Barra de tres columnas */

.m4-modal-table-head {
    flex: none;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    background: #dce8fb;
    text-align: center;
    font-weight: 700;
    color: var(--azul-900);
    border-bottom: 1px solid #cbd5e1;
}

.m4-modal-table-head div {
    padding: 14px;
    border-right: 1px solid #cbd5e1;
}

.m4-modal-table-head div:last-child {
    border-right: 0;
}

/* Cuerpo del modal */

.m4-modal-body {
    flex: 1;
    overflow-y: auto;
    display: grid;
    grid-template-columns: 1fr 1.25fr;
    gap: 24px;
    padding: 22px;
}

.m4-details {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.m4-detail-item {
    display: flex;
    align-items: flex-start;
    gap: 13px;
}

.m4-detail-icon {
    flex: none;
    width: 43px;
    height: 43px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    background: #e0edff;
    font-size: 20px;
}

.m4-detail-text {
    padding-top: 3px;
    min-width: 0;
    overflow-wrap: anywhere;
}

.m4-detail-text strong {
    display: block;
    margin-bottom: 3px;
    color: var(--azul-900);
}

.m4-detail-text span {
    color: #334155;
    line-height: 1.5;
}

.m4-detail-text a {
    color: var(--azul-600);
    font-weight: 600;
}

.m4-image-container {
    display: flex;
    justify-content: center;
    align-items: center;
    align-self: start;
    position: sticky;
    top: 0;
    min-height: 200px;
    padding: 18px;
    background: #e8eef8;
    border-radius: var(--radio);
    overflow: hidden;
}

.m4-image-container img {
    display: block;
    width: 100%;
    height: auto;
    max-height: min(420px, 62vh);
    object-fit: contain;
    border-radius: 8px;
}

.m4-image-placeholder {
    padding: 30px;
    text-align: center;
    color: var(--tinta-2);
    font-size: 1rem;
}

.m4-image-placeholder svg {
    display: block;
    width: 42px;
    height: 42px;
    margin: 0 auto 10px;
    color: #9db3d8;
}

.m4-modal-footer {
    flex: none;
    padding: 4px 25px 22px;
}

.m4-btn-back {
    padding: 12px 24px;
    border: 0;
    border-radius: 8px;
    background: #164b91;
    color: #fff;
    font: inherit;
    font-weight: 600;
    cursor: pointer;
    transition: background .15s ease;
}

.m4-btn-back:hover {
    background: #0d3265;
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 768px) {
    .m4-container {
        padding: 0 12px;
        margin: 16px auto;
    }

    .m4-header {
        padding: 18px;
    }

    .m4-header h1 {
        font-size: 1.25rem;
    }

    /* La tabla pasa a tarjetas */
    .m4-table-wrapper {
        border: 0;
        box-shadow: none;
        background: transparent;
        overflow: visible;
    }

    .m4-table {
        min-width: 0;
    }

    .m4-table thead {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0 0 0 0);
    }

    .m4-table,
    .m4-table tbody,
    .m4-table tr,
    .m4-table td {
        display: block;
        width: 100%;
    }

    .m4-table tbody tr {
        margin-bottom: 14px;
        border: 1px solid var(--linea);
        border-radius: var(--radio);
        overflow: hidden;
        background: #fff;
    }

    .m4-table tbody td,
    .m4-table tbody tr:nth-child(even) td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 12px 14px;
        text-align: right;
        background: #fff;
    }

    .m4-table tbody td::before {
        content: attr(data-label);
        flex: none;
        font-size: .82rem;
        font-weight: 600;
        color: var(--tinta-2);
        text-align: left;
    }

    .m4-table tbody td.celda-detalle {
        background: var(--azul-50);
        border-bottom: 0;
    }

    .m4-table tbody td.celda-detalle::before {
        content: none;
    }

    .m4-btn-detail {
        width: 100%;
        justify-content: center;
        padding: 12px 15px;
    }

    /* Modal */
    .m4-modal {
        padding: 10px;
    }

    .m4-modal-header {
        padding: 14px 18px;
    }

    .m4-modal-header h2 {
        font-size: 1.15rem;
    }

    .m4-modal-table-head {
        font-size: .75rem;
    }

    .m4-modal-table-head div {
        padding: 10px 6px;
    }

    .m4-modal-body {
        grid-template-columns: 1fr;
        gap: 20px;
        padding: 16px;
    }

    .m4-image-container {
        order: -1;
        position: static;
        min-height: 160px;
        padding: 12px;
    }

    .m4-modal-footer {
        padding: 0 16px 16px;
    }

    .m4-btn-back {
        width: 100%;
    }
}

@media (prefers-reduced-motion: reduce) {
    .m4-container *,
    .m4-modal,
    .m4-modal * {
        transition: none !important;
        animation: none !important;
    }
}
</style>

<section class="m4-container">

    <!-- ENCABEZADO -->
    <div class="m4-header">
        <span class="m4-header-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 10 12 5 2 10l10 5 10-5Z"/>
                <path d="M6 12v5c0 1.2 2.7 3 6 3s6-1.8 6-3v-5"/>
            </svg>
        </span>

        <div>
            <h1>Formaciones y eventos</h1>
            <p>Cursos, talleres y capacitaciones especializadas. Consulta los detalles de cada actividad.</p>
        </div>
    </div>

    <!-- TABLA DE FORMACIONES -->

    <?php if (!empty($listaFormaciones)): ?>

        <div class="m4-table-wrapper">

            <table class="m4-table">

                <thead>
                    <tr>
                        <th scope="col">Área de trabajo</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Institución</th>
                        <th scope="col">Fecha de entrega</th>
                        <th scope="col">Imagen</th>
                        <th scope="col">URL informativo</th>
                        <th scope="col" class="centro">Detalles</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($listaFormaciones as $formacion): ?>

                        <?php
                        $imagenUrl = $resolverImagen((string) ($formacion['imagen'] ?? ''));
                        $url       = trim((string) ($formacion['enlace_virtual'] ?? ''));
                        $urlValida = (bool) preg_match('/^https?:\/\/[^\s]+$/i', $url);
                        $area      = trim((string) ($formacion['area_trabajo'] ?? '')) ?: 'Formación continua';
                        $titulo    = (string) ($formacion['titulo'] ?? '');
                        $inst      = trim((string) ($formacion['institucion'] ?? '')) ?: 'No especificada';

                        $horaIni = $fmtHora($formacion['hora_inicio'] ?? '');
                        $horaFin = $fmtHora($formacion['hora_fin'] ?? '');

                        // Solo los campos que el modal necesita (no se expone la fila completa)
                        $detalle = [
                            'titulo'         => $titulo,
                            'institucion'    => $inst,
                            'area_trabajo'   => $area,
                            'descripcion'    => $formacion['descripcion'] ?? '',
                            'tipo'           => $formacion['tipo'] ?? '',
                            'modalidad'      => $formacion['modalidad'] ?? '',
                            'fecha_inicio'   => $fmtFecha($formacion['fecha_inicio'] ?? ''),
                            'fecha_fin'      => $fmtFecha($formacion['fecha_fin'] ?? ''),
                            'horario'        => ($horaIni || $horaFin) ? $horaIni . ($horaFin ? ' - ' . $horaFin : '') : '',
                            'lugar'          => $formacion['lugar'] ?? '',
                            'cupo'           => $formacion['cupo'] ?? '',
                            'estado'         => $formacion['estado'] ?? '',
                            'enlace_virtual' => $urlValida ? $url : '',
                        ];
                        ?>

                        <tr>

                            <td data-label="Área de trabajo">
                                <span class="m4-tipo"><?= esc($area) ?></span>
                            </td>

                            <td data-label="Nombre" class="m4-nombre">
                                <?= esc($titulo) ?>
                            </td>

                            <td data-label="Institución">
                                <?= esc($inst) ?>
                            </td>

                            <td data-label="Fecha de entrega" class="m4-fecha">
                                <?= esc($fmtFecha($formacion['fecha_fin'] ?? '')) ?>
                            </td>

                            <td data-label="Imagen">

                                <?php if ($imagenUrl): ?>

                                    <img
                                        src="<?= esc($imagenUrl, 'attr') ?>"
                                        alt="Imagen de <?= esc($titulo, 'attr') ?>"
                                        class="m4-thumb"
                                        loading="lazy">

                                <?php else: ?>

                                    <span class="m4-sin-dato">Sin imagen</span>

                                <?php endif; ?>

                            </td>

                            <td data-label="URL informativo">

                                <?php if ($urlValida): ?>

                                    <a href="<?= esc($url, 'attr') ?>"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="m4-link">
                                        Ver enlace
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M14 4h6v6"/>
                                            <path d="M10 14 20 4"/>
                                            <path d="M20 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h5"/>
                                        </svg>
                                    </a>

                                <?php else: ?>

                                    <span class="m4-sin-dato">No disponible</span>

                                <?php endif; ?>

                            </td>

                            <td class="celda-detalle centro">

                                <button
                                    type="button"
                                    class="m4-btn-detail"
                                    data-formacion="<?= esc(json_encode($detalle, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'attr') ?>"
                                    data-imagen="<?= esc($imagenUrl, 'attr') ?>"
                                    onclick="m4MostrarDetalles(this)">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    Ver detalles
                                </button>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="m4-empty">
            <div class="icono-vacio" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M3 10h18"/>
                    <path d="M8 3v4"/>
                    <path d="M16 3v4"/>
                </svg>
            </div>
            <h2>Próximamente tendremos actividades</h2>
            <p>Actualmente no hay cursos ni eventos publicados.</p>
        </div>

    <?php endif; ?>

</section>

<!-- ================================
     MODAL DE DETALLES
================================ -->

<div class="m4-modal"
     id="m4Modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="m4ModalTitle"
     onclick="if(event.target === this) m4CerrarDetalles()">

    <div class="m4-modal-content">

        <div class="m4-modal-header">

            <h2 id="m4ModalTitle">🎓 Detalles de la Formación</h2>

            <button
                type="button"
                class="m4-close"
                id="m4BtnCerrar"
                aria-label="Cerrar"
                onclick="m4CerrarDetalles()">
                &times;
            </button>

        </div>

        <div class="m4-modal-table-head">
            <div>Información</div>
            <div>Datos de la capacitación</div>
            <div>Imagen</div>
        </div>

        <div class="m4-modal-body">

            <!-- INFORMACIÓN -->
            <div class="m4-details">

                <div class="m4-detail-item">
                    <div class="m4-detail-icon" aria-hidden="true">🎓</div>
                    <div class="m4-detail-text">
                        <strong>Nombre:</strong>
                        <span id="m4Titulo"></span>
                    </div>
                </div>

                <div class="m4-detail-item">
                    <div class="m4-detail-icon" aria-hidden="true">🏛️</div>
                    <div class="m4-detail-text">
                        <strong>Institución:</strong>
                        <span id="m4Institucion"></span>
                    </div>
                </div>

                <div class="m4-detail-item">
                    <div class="m4-detail-icon" aria-hidden="true">📄</div>
                    <div class="m4-detail-text">
                        <strong>Descripción:</strong>
                        <span id="m4Descripcion"></span>
                    </div>
                </div>

                <div class="m4-detail-item">
                    <div class="m4-detail-icon" aria-hidden="true">💼</div>
                    <div class="m4-detail-text">
                        <strong>Área de trabajo:</strong>
                        <span id="m4Area"></span>
                    </div>
                </div>

                <div class="m4-detail-item">
                    <div class="m4-detail-icon" aria-hidden="true">📚</div>
                    <div class="m4-detail-text">
                        <strong>Tipo:</strong>
                        <span id="m4Tipo"></span>
                    </div>
                </div>

                <div class="m4-detail-item">
                    <div class="m4-detail-icon" aria-hidden="true">💻</div>
                    <div class="m4-detail-text">
                        <strong>Modalidad:</strong>
                        <span id="m4Modalidad"></span>
                    </div>
                </div>

                <div class="m4-detail-item">
                    <div class="m4-detail-icon" aria-hidden="true">📅</div>
                    <div class="m4-detail-text">
                        <strong>Fecha de inicio:</strong>
                        <span id="m4FechaInicio"></span>
                    </div>
                </div>

                <div class="m4-detail-item">
                    <div class="m4-detail-icon" aria-hidden="true">📅</div>
                    <div class="m4-detail-text">
                        <strong>Fecha de finalización:</strong>
                        <span id="m4FechaFin"></span>
                    </div>
                </div>

                <div class="m4-detail-item">
                    <div class="m4-detail-icon" aria-hidden="true">🕒</div>
                    <div class="m4-detail-text">
                        <strong>Horario:</strong>
                        <span id="m4Horario"></span>
                    </div>
                </div>

                <div class="m4-detail-item">
                    <div class="m4-detail-icon" aria-hidden="true">📍</div>
                    <div class="m4-detail-text">
                        <strong>Lugar:</strong>
                        <span id="m4Lugar"></span>
                    </div>
                </div>

                <div class="m4-detail-item">
                    <div class="m4-detail-icon" aria-hidden="true">👥</div>
                    <div class="m4-detail-text">
                        <strong>Cupo:</strong>
                        <span id="m4Cupo"></span>
                    </div>
                </div>

                <div class="m4-detail-item">
                    <div class="m4-detail-icon" aria-hidden="true">✅</div>
                    <div class="m4-detail-text">
                        <strong>Estado:</strong>
                        <span id="m4Estado"></span>
                    </div>
                </div>

                <div class="m4-detail-item"
                     id="m4EnlaceContainer"
                     style="display:none;">

                    <div class="m4-detail-icon" aria-hidden="true">🔗</div>

                    <div class="m4-detail-text">
                        <strong>Enlace informativo / virtual:</strong>

                        <a id="m4Enlace"
                           href="#"
                           target="_blank"
                           rel="noopener noreferrer">
                            Acceder a la capacitación
                        </a>
                    </div>

                </div>

            </div>

            <!-- IMAGEN -->
            <div class="m4-image-container" id="m4ImageContainer"></div>

        </div>

        <div class="m4-modal-footer">

            <button type="button" class="m4-btn-back" onclick="m4CerrarDetalles()">
                ← Volver
            </button>

        </div>

    </div>

</div>

<script>
/* ================================
   FUNCIONES DEL MODULO 4
================================ */

var m4UltimoFoco = null;

var M4_ICONO_IMAGEN =
    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" ' +
    'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
    '<rect x="3" y="4" width="18" height="16" rx="2"/>' +
    '<circle cx="9" cy="10" r="1.6"/><path d="m21 16-5-5-9 9"/></svg>';

function m4Placeholder(contenedor, texto) {
    contenedor.replaceChildren();

    var caja = document.createElement('div');
    caja.className = 'm4-image-placeholder';
    caja.innerHTML = M4_ICONO_IMAGEN;
    caja.appendChild(document.createTextNode(texto));

    contenedor.appendChild(caja);
}

function m4SetText(id, value) {
    document.getElementById(id).textContent =
        (value !== null && value !== undefined && String(value).trim() !== '')
            ? value
            : 'No especificado';
}

function m4MostrarDetalles(boton) {

    try {

        var datos = JSON.parse(boton.dataset.formacion);

        m4SetText('m4Titulo', datos.titulo);
        m4SetText('m4Institucion', datos.institucion);
        m4SetText('m4Descripcion', datos.descripcion);

        m4SetText('m4Area', datos.area_trabajo);
        m4SetText('m4Tipo', datos.tipo);
        m4SetText('m4Modalidad', datos.modalidad);
        m4SetText('m4Estado', datos.estado);
        m4SetText('m4FechaInicio', datos.fecha_inicio);
        m4SetText('m4FechaFin', datos.fecha_fin);
        m4SetText('m4Horario', datos.horario);
        m4SetText('m4Lugar', datos.lugar);
        m4SetText('m4Cupo', datos.cupo);

        // Enlace informativo / virtual (ya validado en el servidor)
        var enlace = document.getElementById('m4Enlace');
        var enlaceBox = document.getElementById('m4EnlaceContainer');

        if (datos.enlace_virtual && /^https?:\/\/[^\s]+$/i.test(datos.enlace_virtual)) {
            enlace.href = datos.enlace_virtual;
            enlaceBox.style.display = 'flex';
        } else {
            enlace.removeAttribute('href');
            enlaceBox.style.display = 'none';
        }

        // Imagen
        var contenedor = document.getElementById('m4ImageContainer');
        var imagenUrl = boton.dataset.imagen;

        contenedor.replaceChildren();

        if (imagenUrl) {

            var img = document.createElement('img');
            img.alt = 'Imagen de ' + (datos.titulo || 'la capacitación');

            img.onerror = function () {
                m4Placeholder(contenedor, 'No se pudo cargar la imagen.');
            };

            img.src = imagenUrl;
            contenedor.appendChild(img);

        } else {
            m4Placeholder(contenedor, 'Esta formación no tiene imagen.');
        }

        // Abrir
        m4UltimoFoco = boton;
        document.getElementById('m4Modal').classList.add('active');
        document.body.style.overflow = 'hidden';
        document.getElementById('m4BtnCerrar').focus();

    } catch (error) {

        console.error('Error al mostrar la formación:', error);
        alert('No se pudieron cargar los detalles de esta capacitación.');

    }

}

function m4CerrarDetalles() {

    document.getElementById('m4Modal').classList.remove('active');
    document.body.style.overflow = '';

    if (m4UltimoFoco) {
        m4UltimoFoco.focus();
        m4UltimoFoco = null;
    }

}

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' &&
        document.getElementById('m4Modal').classList.contains('active')) {
        m4CerrarDetalles();
    }
});

/* Miniaturas rotas de la tabla: se reemplazan por un aviso */
document.querySelectorAll('.m4-thumb').forEach(function (img) {

    function reemplazar() {
        var aviso = document.createElement('span');
        aviso.className = 'm4-thumb-vacia';
        aviso.textContent = 'Imagen no disponible';
        img.replaceWith(aviso);
    }

    img.addEventListener('error', reemplazar);

    if (img.complete && img.naturalWidth === 0) {
        reemplazar();
    }

});
</script>

</main>
</body>
</html>