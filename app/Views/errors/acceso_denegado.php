<?= $this->include('layouts/header') ?>

<section class="empty-view-box denied-box">
    <h1>Acceso denegado</h1>
    <p>Tu rol actual (<strong><?= esc(session()->get('usuario_rol')) ?></strong>) no tiene permisos para acceder a esta sección.</p>
    <a class="btn-volver" href="<?= site_url('/') ?>">Volver al inicio</a>
</section>

</main>
</body>
</html>
