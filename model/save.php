<?php

require_once 'connections.php';
require_once 'functions.php';
require_once 'queries.php';

$conn = new Connections();
$func = new Functions();
$queries = new Queries();
$conexion = $conn->connectToServ();

define('TIPO_MOV', 81);
define('CAMARA_DESTINO', 5);
define('CAMARA_ORIGEN', 4);
define('TIPO_MOV_CAM', 1);

$datos = json_decode($_POST['datos']);
$tarjas =  json_decode($func->getTarjasLote($conexion, $datos->cliente, $datos->planta, $datos->especie, $datos->lote));
$maxMov =  json_decode($func->getUltimoMovtoCamara($conexion, $datos->planta, $datos->cliente));
$envases = json_decode($func->getEnvasesLote($conexion, $datos->cliente, $datos->planta, $datos->especie, $datos->lote));
$resultUpdateDesverdizadoLote = odbc_prepare($conexion, $queries->updateDesverdizadoLote());
$resultUpdateCamaraLote = odbc_prepare($conexion, $queries->updateCamaraLote());
$resultInsertaMovtoCamaraEnca = odbc_prepare($conexion, $queries->insertaMovtoCamaraEnca());
$resultInsertaMovtoCamaraDeta = odbc_prepare($conexion, $queries->insertaMovtoCamaraDeta());
$resultUpdateMovtoBins = odbc_prepare($conexion, $queries->updateMovtoBins());

if ($_POST['type'] == 'guardado') {
    //Actualizando desvardizado de lote
    $statusUpdateDesverdizadoLote = odbc_execute($resultUpdateDesverdizadoLote, [
        ($datos->obs == '') ? null : mb_convert_encoding($datos->obs, 'ISO-8859-1', 'UTF-8'),
        $datos->fechaIng,
        $datos->horaIng,
        $datos->fechaEst,
        $datos->horaEst,
        $datos->fechaReal,
        $datos->horaReal,
        $datos->dias,
        $datos->estado,
        ($datos->mod1 != 0) ? $datos->mod1 : null,
        ($datos->mod1 != 0) ? 'sjara' : null,
        ($datos->mod2 != 0) ? $datos->mod2 : null,
        ($datos->mod2 != 0) ? 'sjara' : null,
        ($datos->mod3 != 0) ? $datos->mod3 : null,
        ($datos->mod3 != 0) ? 'sjara' : null,
        $datos->periodo,
        $datos->planta,
        $datos->especie,
        $datos->lote
    ]);
    $statusUpdateCamaraLote = odbc_execute($resultUpdateCamaraLote, [
        CAMARA_DESTINO,
        $datos->planta,
        $datos->planta,
        $datos->especie,
        $datos->lote,
        $envases->tipo,
        $envases->codigo
    ]);
    $statusInsertaMovtoCamaraEnca = odbc_execute($resultInsertaMovtoCamaraEnca, [
        $datos->cliente,
        $datos->planta,
        TIPO_MOV,
        $maxMov->nuevoMov,
        date('Y-m-d'),
        CAMARA_DESTINO,
        CAMARA_ORIGEN
    ]);
    $statusInsertaMovtoCamaraDeta = odbc_execute($resultInsertaMovtoCamaraDeta, [
        $datos->planta,
        TIPO_MOV,
        $maxMov->nuevoMov,
        $datos->cliente,
        $datos->planta,
        $datos->especie,
        $datos->lote,
        $envases->tipo,
        $envases->codigo,
        TIPO_MOV_CAM,
        CAMARA_DESTINO,
        $datos->bultos
    ]);
    $statusUpdateMovtoBins = odbc_execute($resultUpdateMovtoBins, [
        CAMARA_DESTINO,
        $datos->cliente,
        $datos->planta,
        $datos->planta,
        $datos->especie,
        $datos->lote
    ]);
    if ($statusUpdateDesverdizadoLote && $statusUpdateCamaraLote && $statusInsertaMovtoCamaraEnca && $statusInsertaMovtoCamaraDeta && $statusUpdateMovtoBins) {
        echo json_encode(['message' => 'Lote guardado exitosamente']);
    } else {
        echo json_encode(['message' => 'Error al guardar el lote']);
    }
} else if ($_POST['type'] == 'actualizar') {
    $statusUpdateDesverdizadoLote = odbc_execute($resultUpdateDesverdizadoLote, [
        ($datos->obs == '') ? null : mb_convert_encoding($datos->obs, 'ISO-8859-1', 'UTF-8'),
        $datos->fechaIng,
        $datos->horaIng,
        $datos->fechaEst,
        $datos->horaEst,
        ($datos->fechaReal == '') ? null : $datos->fechaReal,
        ($datos->horaReal == '') ? null : $datos->horaReal,
        ($datos->dias == '' || $datos->dias == 'NaN') ? null : $datos->dias,
        $datos->estado,
        ($datos->mod1 != 0) ? $datos->mod1 : null,
        ($datos->mod1 != 0) ? 'sjara' : null,
        ($datos->mod2 != 0) ? $datos->mod2 : null,
        ($datos->mod2 != 0) ? 'sjara' : null,
        ($datos->mod3 != 0) ? $datos->mod3 : null,
        ($datos->mod3 != 0) ? 'sjara' : null,
        $datos->periodo,
        $datos->planta,
        $datos->especie,
        $datos->lote
    ]);
    if ($statusUpdateDesverdizadoLote) {
        echo json_encode(['message' => 'Lote actualizado exitosamente']);
    } else {
        echo json_encode(['message' => 'Error al actualizar el lote']);
    }
} else if ($_POST['type'] == 'reiniciar') {
    //Actualizando desvardizado de lote
    $statusUpdateDesverdizadoLote = odbc_execute($resultUpdateDesverdizadoLote, [
        ($datos->obs == '') ? null : mb_convert_encoding($datos->obs, 'ISO-8859-1', 'UTF-8'),
        $datos->fechaIng,
        $datos->horaIng,
        $datos->fechaEst,
        $datos->horaEst,
        null,
        null,
        null,
        $datos->estado,
        null,
        null,
        null,
        null,
        null,
        null,
        $datos->periodo,
        $datos->planta,
        $datos->especie,
        $datos->lote
    ]);
    $statusUpdateCamaraLote = odbc_execute($resultUpdateCamaraLote, [
        CAMARA_ORIGEN,
        $datos->planta,
        $datos->planta,
        $datos->especie,
        $datos->lote,
        $envases->tipo,
        $envases->codigo
    ]);
    $statusInsertaMovtoCamaraEnca = odbc_execute($resultInsertaMovtoCamaraEnca, [
        $datos->cliente,
        $datos->planta,
        TIPO_MOV,
        $maxMov->nuevoMov,
        date('Y-m-d'),
        CAMARA_ORIGEN,
        CAMARA_DESTINO
    ]);
    $statusInsertaMovtoCamaraDeta = odbc_execute($resultInsertaMovtoCamaraDeta, [
        $datos->planta,
        TIPO_MOV,
        $maxMov->nuevoMov,
        $datos->cliente,
        $datos->planta,
        $datos->especie,
        $datos->lote,
        $envases->tipo,
        $envases->codigo,
        TIPO_MOV_CAM,
        CAMARA_ORIGEN,
        $datos->bultos
    ]);
    $statusUpdateMovtoBins = odbc_execute($resultUpdateMovtoBins, [
        CAMARA_ORIGEN,
        $datos->cliente,
        $datos->planta,
        $datos->planta,
        $datos->especie,
        $datos->lote
    ]);
    if ($statusUpdateDesverdizadoLote && $statusUpdateCamaraLote && $statusInsertaMovtoCamaraEnca && $statusInsertaMovtoCamaraDeta && $statusUpdateMovtoBins) {
        echo json_encode(['message' => 'Lote reiniciado exitosamente']);
    } else {
        echo json_encode(['message' => 'Error reiniciando el lote']);
    }
}
