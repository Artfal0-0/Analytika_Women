
<?= $this->include('layouts/header') ?>

<style>
    .admin-formacion {
        max-width: 850px;
        margin: 35px auto;
        padding: 25px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
    }

    .admin-formacion h2 {
        color: #333;
        margin-bottom: 10px;
    }

    .descripcion {
        color: #666;
        margin-bottom: 25px;
    }

    .estado-modulo {
        padding: 18px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .estado-activo {
        background: #e8f7ed;
        border: 1px solid #a8dfb8;
        color: #176b35;
    }

    .estado-inactivo {
        background: #fff3e6;
        border: 1px solid #f2c99e;
        color: #92520b;
    }

    .acciones {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-modulo {
        border: none;
        padding: 11px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        color: white;
    }

    .btn-habilitar {
        background: #198754;
    }

    .btn-deshabilitar {
        background: #dc3545;
    }

    .mensaje {
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 18px;
    }

    .mensaje-exito {
        background: #d1e7dd;
        color: #0f5132;
    }

    .mensaje-error {
        background: #f8d7da;
        color: #842029;
    }
</style>

<div class="admin-formacion">

    <h2><?= esc($titulo) ?></h2>

    <p class="descripcion">
        Desde esta sección puedes controlar la disponibilidad
        del módulo de Formación Continua y Eventos.
    </p>

    <?php if (session()->getFlashdata('mensaje')): ?>
        <div class="mensaje mensaje-exito">
            <?= esc(session()->getFlashdata('mensaje')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="mensaje mensaje-error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if ($habilitado): ?>

        <div class="estado-modulo estado-activo">
            <strong>Estado del módulo: HABILITADO</strong>
            <p>
                El módulo está disponible para los usuarios autorizados.
            </p>
        </div>

        <div class="acciones">
            <form action="<?= site_url('admin/formacion/habilitar') ?>"
                  method="post">
                <?= csrf_field() ?>

                <input type="hidden" name="habilitado" value="0">

                <button type="submit"
                        class="btn-modulo btn-deshabilitar"
                        onclick="return confirm('¿Estás seguro de deshabilitar el módulo?')">
                    Deshabilitar módulo
                </button>
            </form>
        </div>

    <?php else: ?>

        <div class="estado-modulo estado-inactivo">
            <strong>Estado del módulo: DESHABILITADO</strong>
            <p>
                El módulo permanece oculto para los usuarios.
                Habilítalo cuando esté listo para su utilización.
            </p>
        </div>

        <div class="acciones">
            <form action="<?= site_url('admin/formacion/habilitar') ?>"
                  method="post">
                <?= csrf_field() ?>

                <input type="hidden" name="habilitado" value="1">

                <button type="submit"
                        class="btn-modulo btn-habilitar"
                        onclick="return confirm('¿Deseas habilitar el módulo?')">
                    Habilitar módulo
                </button>
            </form>
        </div>

    <?php endif; ?>

</div>
</main>
</body>
</html>
