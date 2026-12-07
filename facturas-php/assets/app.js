document.addEventListener('DOMContentLoaded', function () {
    var base = document.getElementById('base_imponible');
    var iva = document.getElementById('iva_porcentaje');
    var total = document.getElementById('total');
    var formulario = document.getElementById('formulario-factura');

    if (!base || !iva || !total || !formulario) {
        return;
    }

    function calcularTotal() {
        var importe = parseFloat(base.value.replace(',', '.'));
        var porcentaje = parseInt(iva.value, 10);

        if (isNaN(importe) || isNaN(porcentaje)) {
            total.value = '';
            return;
        }
        total.value = (importe * (1 + porcentaje / 100)).toFixed(2);
    }

    base.addEventListener('input', calcularTotal);
    iva.addEventListener('input', calcularTotal);
    calcularTotal();

    formulario.addEventListener('submit', function (evento) {
        if (parseFloat(base.value) <= 0 || base.value === '') {
            evento.preventDefault();
            alert('La base imponible debe ser mayor que 0.');
            base.focus();
        }
    });
});
