function validarCedulaJS(cedula) {
    if (!/^\d{10}$/.test(cedula)) return false;
    const prov = parseInt(cedula.slice(0, 2), 10);
    const tercero = parseInt(cedula[2], 10);
    if (prov < 1 || prov > 24 || tercero >= 6) return false;
    const coef = [2, 1, 2, 1, 2, 1, 2, 1, 2];
    let suma = 0;
    for (let i = 0; i < 9; i++) {
        let prod = parseInt(cedula[i], 10) * coef[i];
        if (prod >= 10) prod -= 9;
        suma += prod;
    }
    const dig = (10 - (suma % 10)) % 10;
    return dig === parseInt(cedula[9], 10);
}

function mostrarErrorCliente(form, mensaje) {
    let box = form.querySelector('.js-error-box');
    if (!box) {
        box = document.createElement('div');
        box.className = 'alert alert-error js-error-box';
        form.prepend(box);
    }
    box.textContent = mensaje;
    box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

document.addEventListener('DOMContentLoaded', () => {
    // Validación de registro de usuario
    const formRegistro = document.getElementById('formRegistro');
    if (formRegistro) {
        formRegistro.addEventListener('submit', (e) => {
            const nombre = formRegistro.nombre.value.trim();
            const cedula = formRegistro.cedula.value.trim();
            const numero = formRegistro.numero.value.trim();
            const gmail = formRegistro.gmail.value.trim().toLowerCase();
            const direccion = formRegistro.direccion.value.trim();
            const fechaNac = formRegistro.fecha_nacimiento.value;

            if (nombre.length < 3) {
                e.preventDefault();
                return mostrarErrorCliente(formRegistro, 'El nombre debe tener al menos 3 caracteres.');
            }
            if (!validarCedulaJS(cedula)) {
                e.preventDefault();
                return mostrarErrorCliente(formRegistro, 'Ingrese una cédula ecuatoriana válida de 10 dígitos.');
            }
            if (!/^\d{7,15}$/.test(numero)) {
                e.preventDefault();
                return mostrarErrorCliente(formRegistro, 'El número de contacto debe contener entre 7 y 15 dígitos.');
            }
            if (!gmail.endsWith('@gmail.com') || gmail.length < 13) {
                e.preventDefault();
                return mostrarErrorCliente(formRegistro, 'Ingrese un correo @gmail.com válido.');
            }
            if (direccion.length < 5) {
                e.preventDefault();
                return mostrarErrorCliente(formRegistro, 'Ingrese una dirección válida.');
            }
            if (!fechaNac || new Date(fechaNac) >= new Date()) {
                e.preventDefault();
                return mostrarErrorCliente(formRegistro, 'La fecha de nacimiento debe ser anterior a hoy.');
            }
        });
    }

    // Validación de creación de curso (Pantalla 1)
    const formCurso = document.getElementById('formCurso');
    if (formCurso) {
        formCurso.addEventListener('submit', (e) => {
            const horas = parseInt(formCurso.horas.value, 10);
            const fInicio = formCurso.fecha_inicio.value;
            const fFin = formCurso.fecha_fin.value;
            const url = formCurso.url_informacion.value.trim();
            const fileInput = formCurso.logo;

            if (isNaN(horas) || horas < 1 || horas > 1000) {
                e.preventDefault();
                return mostrarErrorCliente(formCurso, 'Las horas deben estar entre 1 y 1000.');
            }
            if (fFin < fInicio) {
                e.preventDefault();
                return mostrarErrorCliente(formCurso, 'La fecha de fin no puede ser anterior a la fecha de inicio.');
            }
            if (!/^https?:\/\/.+/i.test(url)) {
                e.preventDefault();
                return mostrarErrorCliente(formCurso, 'El link de información debe iniciar con http:// o https://.');
            }
            if (!fileInput.files || fileInput.files.length === 0) {
                e.preventDefault();
                return mostrarErrorCliente(formCurso, 'Debe seleccionar una imagen para el logo del curso.');
            }
            const archivo = fileInput.files[0];
            const permitidos = ['image/jpeg', 'image/png', 'image/webp'];
            if (!permitidos.includes(archivo.type)) {
                e.preventDefault();
                return mostrarErrorCliente(formCurso, 'Solo se permiten imágenes JPG, PNG o WEBP.');
            }
            if (archivo.size > 2 * 1024 * 1024) {
                e.preventDefault();
                return mostrarErrorCliente(formCurso, 'La imagen no debe superar los 2 MB.');
            }
        });
    }
});