<?= $this->include('layouts/header') ?>

<section class="inst-card">
    <span class="section-breadcrumb">Presentación Institucional</span>
    <h1>Quiénes Somos</h1>

    <p class="inst-lead">
        <strong>Analytika Women S.A.S.</strong> es una empresa ecuatoriana con sede en Quito, liderada por mujeres,
        especializada en el procesamiento de datos, analítica avanzada, investigación aplicada, consultoría estratégica
        y soluciones basadas en inteligencia artificial.
    </p>

    <p class="inst-text">
        Nuestro propósito es transformar datos en información de alto valor para la toma de decisiones en los sectores
        público, privado, académico y social, integrando perspectivas de género, derechos, interculturalidad y
        sostenibilidad ambiental.
    </p>

    <h2>Datos Generales</h2>
    <table class="inst-table">
        <tr>
            <th>Razón Social</th>
            <td>Analytika Women S.A.S.</td>
        </tr>
        <tr>
            <th>RUC</th>
            <td>1793208155001</td>
        </tr>
        <tr>
            <th>Fecha de Constitución</th>
            <td>26 de junio de 2023</td>
        </tr>
        <tr>
            <th>Ubicación</th>
            <td>Quito, provincia de Pichincha, Ecuador</td>
        </tr>
        <tr>
            <th>Actividad Principal</th>
            <td>Procesamiento de datos, elaboración de datos facilitados por clientes y generación de informes especializados (CIIU J631102)</td>
        </tr>
        <tr>
            <th>Otras Áreas</th>
            <td>Consultoría estratégica y gerencial, investigación de mercados y ciencias sociales, gestión de proyectos y apoyo educativo</td>
        </tr>
    </table>

    <h2>Explora nuestra identidad institucional</h2>
    <div class="inst-nav-links">
        <a href="<?= site_url('presentacion/historia') ?>">Historia</a>
        <a href="<?= site_url('presentacion/mision') ?>">Misión</a>
        <a href="<?= site_url('presentacion/vision') ?>">Visión</a>
        <a href="<?= site_url('presentacion/valores') ?>">Valores</a>
        <a href="<?= site_url('presentacion/ejes-estrategicos') ?>">Ejes Estratégicos</a>
    </div>
</section>

</main>
</body>
</html>
