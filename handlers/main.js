$(document).ready(function () {
    $('#search').on('click', function () {
        $.ajax({
            beforeSend: function () {
                $('#enca_vigentes').html('<div class="col-xl"><span class="spinner-border" role="status" aria-hidden="true"></span></div>');
            },
            success: function () {
                $('#enca_vigentes').load('./data/lotesDesv.php', { cliente: $('#cliente').val(), especie: $('#especie').val() });
            }
        });
    });
})

function cargaLote(p, e, l) {
    var lote_input = document.querySelector('#detalle_lote');
    var inputs = lote_input.getElementsByTagName('input');
    $.ajax({
        type: "POST",
        url: "./data/detalleLote.php",
        data: {
            planta: p,
            especie: e,
            lote: l
        },
        dataType: "html",
        beforeSend: function () {
            $('#detalle_lote').html('<div class="col-xl"><span class="spinner-border" role="status" aria-hidden="true"></span></div>');
        },
        success: function (response) {
            $('#detalle_lote').html(response)
        }
    });
}
function getDias() {
    var ingreso = new Date($('#fechaIng').val() + ' ' + $('#horaIng').val());
    var salidaReal = new Date($('#fechaReal').val() + ' ' + $('#horaReal').val());
    var dias = Math.abs(ingreso - salidaReal) / (1000 * 60 * 60 * 24);
    $('#dias').val(dias.toPrecision(3));
}
function updateSalidaEst(end) {
    var estimado = new Date($('#fechaEst').val() + ' ' + $('#horaEst').val());
    var horasMod = $('#mod' + end).val();
    var newHours = estimado.getHours() + parseInt(horasMod);
    estimado.setHours(newHours);
    $('#horaEst').val(estimado.toTimeString().slice(0, 8));
    $('#fechaEst').val(estimado.toISOString().slice(0, 10));
}

function estadoLote(type) {
    if (!$('#fechaReal').val() || !$('#horaReal').val()) {
        alert('Debe ingresar fecha y hora de salida real');
    } else {
        var lote_ingreso = document.querySelector('#ingreso');
        var inputs = lote_ingreso.getElementsByTagName('input');
        var inputs_array = {
            planta: $('#planta').val(),
            especie: $('#especie').val(),
            cliente: $('#cliente').val(),
            lote: $('#lote').val(),
            fechaEst: $('#fechaEst').val(),
            horaEst: $('#horaEst').val(),
            bultos: $('#bultos').val(),
        };

        for (let i = 0; i < inputs.length; i++) {
            if (inputs[i].id == 'estado') {
                inputs_array[inputs[i].id] = ['guardado', 'actualizar'].includes(type) ? 2 : 1;
            } else if (inputs[i].id == 'obs') {
                inputs_array[inputs[i].id] = ['guardado', 'actualizar'].includes(type) ? inputs[i].value : '';
            } else {
                inputs_array[inputs[i].id] = inputs[i].value;
            }

        }
        console.log(inputs_array);
        $.ajax({
            type: "POST",
            url: "./model/save.php",
            data: {
                type: type,
                datos: JSON.stringify(inputs_array)
            },
            dataType: 'json',
            success: function (response) {
                console.log(response.message);
                alert(response.message);
                cargaLote($('#planta').val(), $('#especie').val(), $('#lote').val());
            }
        })
    }

}