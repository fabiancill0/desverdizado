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
    updateSalidaEst()
    var ingreso = new Date($('#fechaIng').val() + ' ' + $('#horaIng').val());
    var salidaReal = new Date($('#fechaReal').val() + ' ' + $('#horaReal').val());
    console.log($('#fechaReal').val() + ' ' + $('#horaReal').val())
    var dias = Math.abs(ingreso - salidaReal) / (1000 * 60 * 60 * 24);
    $('#dias').val(dias.toPrecision(3));
}
function updateSalidaEst() {
    var ingreso = new Date($('#fechaIng').val() + ' ' + $('#horaIng').val());
    var horasMod = 0;
    for (let i = 1; i < 4; i++) {
        horasMod += parseFloat($('#mod' + i).val());
    }
    var periodo = parseInt($('#periodo').val());
    var newHours = ingreso.getHours() + horasMod + periodo;
    ingreso.setHours(newHours);
    $('#horaEst').val(`${String(ingreso.getHours()).padStart(2, '0')}:${String(ingreso.getMinutes()).padStart(2, '0')}`);
    $('#fechaEst').val(`${ingreso.getFullYear()}-${String(ingreso.getMonth() + 1).padStart(2, '0')}-${String(ingreso.getDate()).padStart(2, '0')}`);
}

function estadoLote(type) {
    if (!$('#fechaReal').val() || !$('#horaReal').val()) {
        if (confirm('Esta acción no liberará el lote de desverdizado, desea continuar?')) {
            var lote_ingreso = document.querySelector('#ingreso');
            var inputs = lote_ingreso.getElementsByTagName('input');
            var inputsObject = {
                planta: $('#planta').val(),
                especie: $('#especie').val(),
                cliente: $('#cliente').val(),
                lote: $('#lote').val(),
                fechaEst: $('#fechaEst').val(),
                horaEst: $('#horaEst').val(),
                bultos: $('#bultos').val(),
                ubicacion: $('#ubicacion').val()
            };

            for (let i = 0; i < inputs.length; i++) {
                if (inputs[i].id == 'estado') {
                    inputsObject[inputs[i].id] = 1;
                } else if (inputs[i].id == 'obs') {
                    inputsObject[inputs[i].id] = ['guardado', 'actualizar'].includes(type) ? inputs[i].value : '';
                } else {
                    inputsObject[inputs[i].id] = inputs[i].value;
                }

            }
            console.log(inputsObject);
            $.ajax({
                type: "POST",
                url: "./model/save.php",
                data: {
                    type: 'actualizar',
                    datos: JSON.stringify(inputsObject)
                },
                dataType: 'json',
                success: function (response) {
                    console.log(response.message);
                    alert(response.message);
                    cargaLote($('#planta').val(), $('#especie').val(), $('#lote').val());
                }
            })
        } else {
            alert('Si desea liberar el lote, antes debe asignar la fecha y hora de salida.')
        }
    } else {
        var lote_ingreso = document.querySelector('#ingreso');
        var inputs = lote_ingreso.getElementsByTagName('input');
        var inputsObject = {
            planta: $('#planta').val(),
            especie: $('#especie').val(),
            cliente: $('#cliente').val(),
            lote: $('#lote').val(),
            fechaEst: $('#fechaEst').val(),
            horaEst: $('#horaEst').val(),
            bultos: $('#bultos').val(),
            ubicacion: $('#ubicacion').val()
        };

        for (let i = 0; i < inputs.length; i++) {
            if (inputs[i].id == 'estado') {
                inputsObject[inputs[i].id] = ['guardado', 'actualizar'].includes(type) ? 2 : 1;
            } else if (inputs[i].id == 'obs') {
                inputsObject[inputs[i].id] = ['guardado', 'actualizar'].includes(type) ? inputs[i].value : '';
            } else {
                inputsObject[inputs[i].id] = inputs[i].value;
            }

        }
        console.log(inputsObject);
        $.ajax({
            type: "POST",
            url: "./model/save.php",
            data: {
                type: type,
                datos: JSON.stringify(inputsObject)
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