<script>
(function () {
    const fechaDesde = document.getElementById('fecha_desde');
    const fechaHasta = document.getElementById('fecha_hasta');

    if (!fechaDesde || !fechaHasta) {
        return;
    }

    const ahora = new Date();
    const hoyLocal = [
        ahora.getFullYear(),
        String(ahora.getMonth() + 1).padStart(2, '0'),
        String(ahora.getDate()).padStart(2, '0')
    ].join('-');

    const maxHoy = fechaDesde.getAttribute('max') || hoyLocal;
    fechaDesde.max = maxHoy;
    fechaHasta.max = maxHoy;

    function sincronizarLimites() {
        fechaDesde.setCustomValidity('');
        fechaHasta.setCustomValidity('');

        if (fechaDesde.value && fechaDesde.value > maxHoy) {
            fechaDesde.value = maxHoy;
        }

        if (fechaDesde.value) {
            fechaHasta.min = fechaDesde.value;
            if (fechaHasta.value && fechaHasta.value < fechaDesde.value) {
                fechaHasta.value = fechaDesde.value;
            }
        } else {
            fechaHasta.removeAttribute('min');
        }

        if (fechaHasta.value && fechaHasta.value > maxHoy) {
            fechaHasta.value = maxHoy;
        }
    }

    fechaDesde.addEventListener('change', sincronizarLimites);
    fechaDesde.addEventListener('input', sincronizarLimites);

    fechaHasta.addEventListener('change', sincronizarLimites);
    fechaHasta.addEventListener('input', sincronizarLimites);

    const form = fechaDesde.closest('form');
    if (form) {
        form.addEventListener('submit', function (event) {
            sincronizarLimites();

            if (fechaDesde.value && fechaDesde.value > maxHoy) {
                fechaDesde.setCustomValidity('La fecha desde no puede ser posterior al día de hoy.');
                fechaDesde.reportValidity();
                event.preventDefault();
                return;
            }

            if (fechaHasta.value && fechaHasta.value > maxHoy) {
                fechaHasta.setCustomValidity('La fecha hasta no puede ser posterior al día de hoy.');
                fechaHasta.reportValidity();
                event.preventDefault();
                return;
            }

            if (fechaDesde.value && fechaHasta.value && fechaHasta.value < fechaDesde.value) {
                fechaHasta.setCustomValidity('La fecha hasta no puede ser anterior a la fecha desde.');
                fechaHasta.reportValidity();
                event.preventDefault();
            }
        });
    }

    sincronizarLimites();
})();
</script>
