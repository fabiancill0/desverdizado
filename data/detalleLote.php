<?php

require_once '../model/connections.php';
require_once '../model/functions.php';
require_once '../model/queries.php';

$conn = new Connections();
$func = new Functions();
$queries = new Queries();
$conexion = $conn->connectToServ();
$queryDetalle = $queries->getDetalleLote($_POST['planta'], $_POST['especie'], $_POST['lote']);
$result = odbc_exec($conexion, $queryDetalle);
$row = odbc_fetch_object($result);
$datos = [
    'lote' => $row->lote_codigo,
    'kilosNetos' => $row->lote_totnet,
    'bultos' => $row->lote_totbul,
    'guia' => $row->lote_guisii,
    'nombreProd' => $row->prod_nombre,
    'codigoProd' => $row->prod_codigo,
    'predio' => $row->prpr_prepro,
    'cuartel' => $row->prcc_cuapro,
    'variedad' => $row->vari_nombre,
    'camara' => $row->cama_nombre,
    'tipoFrio' => $row->frio_nombre,
    'periodo' => $row->pefr_nombre,
    'fechaIng' => $row->lode_fecing,
    'horaIng' => $row->lode_horing,
    'fechaEst' => $row->lode_fesaes,
    'horaEst' => $row->lode_hosaes,
    'fechaReal' => $row->lode_fesare,
    'horaReal' => $row->lode_hosare,
    'obs' => $row->lode_observ,
    'mod1' => $row->lode_mohod1,
    'mod2' => $row->lode_mohod2,
    'mod3' => $row->lode_mohod3,
    'dias' => $row->lode_diades,
    'estado' => $row->estado
];
echo json_encode($datos);
