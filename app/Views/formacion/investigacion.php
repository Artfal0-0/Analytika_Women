<?= $this->include('layouts/header') ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* =========================================
   TOKENS
========================================= */

.formacion-container {
    --azul-900: #12305c;
    --azul-700: #1f56a0;
    --azul-600: #2563eb;
    --azul-100: #e6eefb;
    --azul-50:  #f4f8ff;
    --tinta:    #1b2a47;
    --tinta-2:  #5a6b8c;
    --linea:    #e3e9f4;
    --rojo-700: #be123c;
    --rojo-50:  #fff1f4;
    --verde-800: #166534;
    --verde-50:  #effcf3;
    --radio:    12px;

    font-family: 'Public Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
    color: var(--tinta);
}

/* =========================================
   CONTENEDOR PRINCIPAL
========================================= */

.formacion-container {
    max-width: 1250px;
    margin: 35px auto;
    padding: 20px;
    background: #fff;
    border-radius: 16px;
    border: 1px solid var(--linea);
    box-shadow: 0 1px 2px rgba(18, 48, 92, .05), 0 8px 24px rgba(18, 48, 92, .06);
}

/* =========================================
   ENCABEZADO
========================================= */

.formacion-header {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 24px 28px;
    margin-bottom: 24px;
    border-radius: var(--radio);
    background: var(--azul-900);
    color: #fff;
}

.formacion-header .icono {
    flex: none;
    display: grid;
    place-items: center;
    width: 48px;
    height: 48px;
    border-radius: 10px;
    background: rgba(255, 255, 255, .14);
}

.formacion-header .icono svg {
    width: 26px;
    height: 26px;
}

.formacion-header h1 {
    margin: 0;
    font-size: 1.6rem;
    font-weight: 700;
    letter-spacing: -.01em;
    line-height: 1.2;
    color: #fff;
}

.formacion-header p {
    margin: 4px 0 0;
    font-size: .92rem;
    color: rgba(255, 255, 255, .78);
}

/* =========================================
   MENSAJES
========================================= */

.mensaje-exito,
.mensaje-error {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px 16px;
    margin-bottom: 18px;
    border-radius: 10px;
    border: 1px solid;
    border-left-width: 4px;
    font-size: .93rem;
    font-weight: 500;
}

.mensaje-exito svg,
.mensaje-error svg {
    flex: none;
    width: 20px;
    height: 20px;
    margin-top: 1px;
}

.mensaje-exito {
    background: var(--verde-50);
    color: var(--verde-800);
    border-color: #b7e8c8;
    border-left-color: #22a35a;
}

.mensaje-error {
    background: var(--rojo-50);
    color: #991b1b;
    border-color: #f6c2cd;
    border-left-color: var(--rojo-700);
}

/* =========================================
   BARRA DE TÍTULO + AGREGAR
========================================= */

.proyectos-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    margin: 0 0 16px;
}

.proyectos-header h2 {
    margin: 0;
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--azul-900);
}

.proyectos-header .total {
    margin-left: 10px;
    padding: 3px 11px;
    border-radius: 999px;
    background: var(--azul-100);
    color: var(--azul-700);
    font-size: .8rem;
    font-weight: 600;
    vertical-align: middle;
}

.btn-agregar {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 18px;
    border-radius: 9px;
    background: var(--azul-600);
    color: #fff;
    border: 1px solid var(--azul-600);
    font-size: .92rem;
    font-weight: 700;
    line-height: 1;
    text-decoration: none;
    white-space: nowrap;
    transition: background .15s ease, border-color .15s ease;
}

.btn-agregar svg {
    width: 18px;
    height: 18px;
    flex: none;
}

.btn-agregar:hover {
    background: #1d4ed8;
    border-color: #1d4ed8;
    color: #fff;
}

/* =========================================
   TABLA
========================================= */

.tabla-contenedor {
    overflow-x: auto;
    border: 1px solid var(--linea);
    border-radius: var(--radio);
}

.tabla-formaciones {
    width: 100%;
    min-width: 950px;
    border-collapse: separate;
    border-spacing: 0;
    font-size: .94rem;
}

.tabla-formaciones thead th {
    padding: 14px 16px;
    background: var(--azul-100);
    color: var(--azul-900);
    font-size: .85rem;
    font-weight: 600;
    text-align: left;
    border-bottom: 1px solid #cfdcf2;
    white-space: nowrap;
}

.tabla-formaciones thead th.centro,
.tabla-formaciones tbody td.centro {
    text-align: center;
}

.tabla-formaciones tbody td {
    padding: 16px;
    background: #fff;
    color: var(--tinta);
    text-align: left;
    vertical-align: middle;
    border-bottom: 1px solid var(--linea);
}

.tabla-formaciones tbody tr:nth-child(even) td {
    background: var(--azul-50);
}

.tabla-formaciones tbody tr:last-child td {
    border-bottom: 0;
}

.tabla-formaciones tbody tr:hover td {
    background: var(--azul-100);
    transition: background .15s ease;
}

.celda-nombre {
    font-weight: 600;
    color: var(--azul-900);
}

.celda-fecha {
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

.etiqueta-area {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 999px;
    background: var(--azul-100);
    color: var(--azul-700);
    border: 1px solid #c7d8f4;
    font-size: .82rem;
    font-weight: 600;
}

.sin-dato {
    color: var(--tinta-2);
    font-size: .88rem;
}

.imagen-proyecto {
    display: block;
    width: 100px;
    height: 56px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid var(--linea);
}

.btn-detalles {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--azul-600);
    font-weight: 600;
    text-decoration: none;
}

.btn-detalles svg {
    width: 15px;
    height: 15px;
    flex: none;
}

.btn-detalles:hover {
    text-decoration: underline;
}

/* =========================================
   ACCIONES
========================================= */

.acciones {
    white-space: nowrap;
}

.acciones-tabla {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
}

.acciones-tabla form {
    margin: 0;
    display: inline-flex;
}

.btn-editar,
.btn-eliminar {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 14px;
    border-radius: 8px;
    font: inherit;
    font-size: .85rem;
    font-weight: 600;
    line-height: 1;
    text-decoration: none;
    cursor: pointer;
    transition: background .15s ease, color .15s ease, border-color .15s ease;
}

.btn-editar svg,
.btn-eliminar svg {
    width: 16px;
    height: 16px;
    flex: none;
}

.btn-editar {
    background: var(--azul-600);
    color: #fff;
    border: 1px solid var(--azul-600);
}

.btn-editar:hover {
    background: #1d4ed8;
    border-color: #1d4ed8;
    color: #fff;
}

.btn-eliminar {
    background: #fff;
    color: var(--rojo-700);
    border: 1px solid #f3b8c6;
}

.btn-eliminar:hover {
    background: var(--rojo-50);
    border-color: var(--rojo-700);
}

.btn-editar:focus-visible,
.btn-eliminar:focus-visible,
.btn-agregar:focus-visible,
.btn-detalles:focus-visible {
    outline: 3px solid rgba(37, 99, 235, .45);
    outline-offset: 2px;
}

/* =========================================
   SIN REGISTROS
========================================= */

.sin-registros {
    text-align: center;
    padding: 56px 16px;
}

.sin-registros .icono-vacio {
    display: grid;
    place-items: center;
    width: 84px;
    height: 84px;
    margin: 0 auto 18px;
    border-radius: 50%;
    background: var(--azul-100);
    color: var(--azul-700);
}

.sin-registros .icono-vacio svg {
    width: 38px;
    height: 38px;
}

.sin-registros h3 {
    margin: 0 0 6px;
    font-size: 1.2rem;
    color: var(--azul-900);
}

.sin-registros p {
    margin: 0 auto;
    max-width: 38ch;
    color: var(--tinta-2);
}

.sin-registros .btn-agregar {
    margin-top: 22px;
}

/* =========================================
   RESPONSIVE: la tabla se convierte en tarjetas
========================================= */

@media (max-width: 768px) {
    .formacion-container {
        padding: 12px;
        margin: 16px auto;
    }

    .formacion-header {
        padding: 18px;
    }

    .formacion-header h1 {
        font-size: 1.25rem;
    }

    .proyectos-header .btn-agregar {
        width: 100%;
        justify-content: center;
    }

    .tabla-contenedor {
        border: 0;
        overflow: visible;
    }

    .tabla-formaciones {
        min-width: 0;
    }

    .tabla-formaciones thead {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0 0 0 0);
    }

    .tabla-formaciones,
    .tabla-formaciones tbody,
    .tabla-formaciones tr,
    .tabla-formaciones td {
        display: block;
        width: 100%;
    }

    .tabla-formaciones tbody tr.fila-proyecto {
        margin-bottom: 14px;
        border: 1px solid var(--linea);
        border-radius: var(--radio);
        overflow: hidden;
    }

    .tabla-formaciones tbody td,
    .tabla-formaciones tbody tr:nth-child(even) td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        text-align: right;
        padding: 12px 14px;
        background: #fff;
    }

    .tabla-formaciones tbody td::before {
        content: attr(data-label);
        flex: none;
        font-size: .82rem;
        font-weight: 600;
        color: var(--tinta-2);
        text-align: left;
    }

    .tabla-formaciones tbody td.acciones {
        background: var(--azul-50);
        border-bottom: 0;
    }

    .tabla-formaciones tbody td.acciones::before,
    .tabla-formaciones tbody td.celda-vacia::before {
        content: none;
    }

    .tabla-formaciones tbody td.celda-vacia {
        display: block;
        padding: 0;
    }

    .acciones-tabla {
        width: 100%;
    }

    .acciones-tabla form {
        flex: 1;
    }

    .btn-editar,
    .btn-eliminar {
        flex: 1;
        justify-content: center;
        padding: 11px 14px;
    }

    .btn-eliminar {
        width: 100%;
    }
}

@media (prefers-reduced-motion: reduce) {
    .formacion-container * {
        transition: none !important;
    }
}
</style>

<section class="formacion-container">

    <div class="formacion-header">
        <span class="icono" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 10 12 5 2 10l10 5 10-5Z"/>
                <path d="M6 12v5c0 1.2 2.7 3 6 3s6-1.8 6-3v-5"/>
            </svg>
        </span>

        <div>
            <h1>Gestión de formación continua</h1>
            <p>Panel del Grupo de Investigación</p>
        </div>
    </div>

    <?php if (session()->getFlashdata('mensaje')): ?>
        <div class="mensaje-exito" role="status">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9"/>
                <path d="m8 12 3 3 5-6"/>
            </svg>
            <span><?= esc(session()->getFlashdata('mensaje')) ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="mensaje-error" role="alert">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8v5"/>
                <path d="M12 16.5v.01"/>
            </svg>
            <span><?= esc(session()->getFlashdata('error')) ?></span>
        </div>
    <?php endif; ?>

    <div class="proyectos-header">

        <h2>
            Proyectos registrados
            <?php if (!empty($formaciones)): ?>
                <span class="total"><?= count($formaciones) ?></span>
            <?php endif; ?>
        </h2>

        <a href="<?= site_url('investigacion/formacion/crear') ?>"
           class="btn-agregar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 5v14"/>
                <path d="M5 12h14"/>
            </svg>
            Agregar proyecto
        </a>

    </div>

    <div class="tabla-contenedor">

        <table class="tabla-formaciones">

            <thead>
                <tr>
                    <th scope="col">Área de trabajo</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Institución</th>
                    <th scope="col">Fecha de entrega</th>
                    <th scope="col">Imagen</th>
                    <th scope="col">URL informativo</th>
                    <th scope="col" class="centro">Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($formaciones)): ?>

                    <?php foreach ($formaciones as $formacion): ?>

                        <tr class="fila-proyecto">

                            <td data-label="Área de trabajo">
                                <span class="etiqueta-area">
                                    <?= esc($formacion['area_trabajo'] ?? 'Formación') ?>
                                </span>
                            </td>

                            <td data-label="Nombre" class="celda-nombre">
                                <?= esc($formacion['titulo']) ?>
                            </td>

                            <td data-label="Institución">
                                <?= esc($formacion['institucion'] ?? 'No especificada') ?>
                            </td>

                            <td data-label="Fecha de entrega" class="celda-fecha">
                                <?= esc($formacion['fecha_fin']) ?>
                            </td>

                            <td data-label="Imagen">

                                <?php if (!empty($formacion['imagen'])): ?>

                                    <img
                                        src="<?= base_url('uploads/formaciones/' . $formacion['imagen']) ?>"
                                        class="imagen-proyecto"
                                        alt="Imagen de <?= esc($formacion['titulo'], 'attr') ?>">

                                <?php else: ?>

                                    <span class="sin-dato">Sin imagen</span>

                                <?php endif; ?>

                            </td>

                            <td data-label="URL informativo">

                                <?php if (!empty($formacion['enlace_virtual'])): ?>

                                    <a href="<?= esc($formacion['enlace_virtual'], 'attr') ?>"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn-detalles">
                                        Ver detalles
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M14 4h6v6"/>
                                            <path d="M10 14 20 4"/>
                                            <path d="M20 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h5"/>
                                        </svg>
                                    </a>

                                <?php else: ?>

                                    <span class="sin-dato">Sin enlace</span>

                                <?php endif; ?>

                            </td>

                            <td class="acciones centro">

                                <div class="acciones-tabla">

                                    <a href="<?= site_url('investigacion/formacion/editar/' . $formacion['id']) ?>"
                                       class="btn-editar">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 20h9"/>
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                        </svg>
                                        Editar
                                    </a>

                                    <form
                                        action="<?= site_url('investigacion/formacion/eliminar/' . $formacion['id']) ?>"
                                        method="post"
                                        onsubmit="return confirm('¿Seguro que deseas eliminar este proyecto?');">

                                        <?= csrf_field() ?>

                                        <button type="submit"
                                                class="btn-eliminar">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M3 6h18"/>
                                                <path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/>
                                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                            </svg>
                                            Eliminar
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="celda-vacia">

                            <div class="sin-registros">

                                <div class="icono-vacio" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/>
                                    </svg>
                                </div>

                                <h3>No hay proyectos registrados</h3>

                                <p>
                                    Cuando agregues un proyecto desarrollado, aparecerá en esta tabla.
                                </p>

                                <a href="<?= site_url('investigacion/formacion/crear') ?>"
                                   class="btn-agregar">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 5v14"/>
                                        <path d="M5 12h14"/>
                                    </svg>
                                    Agregar el primero
                                </a>

                            </div>

                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

</main>
</body>
</html>