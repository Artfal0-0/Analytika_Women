<?= $this->include('layouts/header') ?>

<section class="empty-view-box">
    <h1>Bienvenido, <?= esc(session()->get('usuario_nombre')) ?></h1>
    <p>Selecciona una opción del menú superior para navegar.</p>
</section>

</main>
</body>
</html>
