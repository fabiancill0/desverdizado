$(document).ready(function () {
    var encabezado = document.querySelector('#encabezado');
    var encab = encabezado.getElementsByTagName('select');
    var detalles = document.querySelector('#detalle');
    var detalle = detalles.getElementsByTagName('input')
    var detalle_select = detalles.getElementsByTagName('select')
    var observacion = detalles.getElementsByTagName('textarea')
    var detalle_completo = [...encab, ...detalle, ...detalle_select, ...observacion]

    $('#save').on('click', function () {
        var contador = 0;
        var deta = {};
        for (let i = 0; i < detalle_completo.length; i++) {
            if (['fecha_ter', 'hora_ter'].includes(detalle_completo[i].id)) {
                deta[detalle_completo[i].id] = detalle_completo[i].value
            } else if (detalle_completo[i].value == '' || detalle_completo[i].value == 0) {
                contador++;
                $('#' + detalle_completo[i].id).addClass('border border-danger bg-danger-subtle')
            } else {
                $('#' + detalle_completo[i].id).removeClass('border border-danger bg-danger-subtle')
                deta[detalle_completo[i].id] = detalle_completo[i].value
            }
        }
        console.log(deta)
        if (contador > 1) {
            alert('Por favor, complete los ' + contador + ' campos que faltan')
        } else if (contador == 1) {
            alert('Por favor, complete el campo que falta')
        } else {
            $.ajax({
                type: "POST",
                url: "./model/save.php",
                data: {
                    datos: JSON.stringify(deta)
                },
                dataType: "json",
                beforeSend: function () {
                    $('#save').prop('disabled', true);
                    $('#save').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                },
                success: function (response) {
                    if (response.status) {
                        alert(response.message)
                        $('#save').prop('disabled', false);
                        $('#save').html('<i class="bi bi-floppy"></i>');
                        $('#area').load('./data/areas.php')
                        $('#grupo').load('./data/grupos.php')
                        $('#grupo').prop('disabled', true);
                        $('#motivo').load('./data/motivos.php')
                        $('#motivo').prop('disabled', true);
                        $('#fecha_ter').val('')
                        $('#hora_ter').val('')
                    } else {
                        alert(response.message)
                        $('#save').prop('disabled', false);
                        $('#save').html('<i class="bi bi-floppy"></i>');
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error en la solicitud:", status, error);
                    console.error("Detalles de la respuesta:", xhr.responseText);
                    alert('Error al procesar la solicitud' + xhr.responseText);
                    $('#save').prop('disabled', false);
                    $('#save').html('<i class="bi bi-floppy"></i>');
                }
            })


        }
    });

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
    const lote_input = document.querySelector('#detalle_lote');
    var inputs = lote_input.getElementsByTagName('input');
    $.ajax({
        type: "POST",
        url: "./data/detalleLote.php",
        data: {
            planta: p,
            especie: e,
            lote: l
        },
        dataType: "json",
        beforeSend: function () {
            $('#loader').html('<div class="col-xl"><span class="spinner-border" role="status" aria-hidden="true"></span></div>');
        },
        success: function (response) {
            $('#detalle_lote').show();
            $('#loader').hide();
            for (let i = 0; i < inputs.length; i++) {
                if (response[inputs[i].id]) {
                    inputs[i].value = response[inputs[i].id]
                }

            }
        }
    });
}

