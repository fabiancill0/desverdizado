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
    'periodo' => $row->lode_hordes,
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
    'estado' => ($row->lode_estado == 1) ? 'Desverdizando' : 'Disponible',
    'ubicacion' => $row->cama_codigo
];

?>
<div class="container-fluid p-0 mt-1">
    <div class="card bg-<?= ($row->lode_estado == 1) ? 'success' : 'warning' ?>-subtle">
        <div class="card-body m-1 p-0">
            <div class="row justify-content-center m-0 p-0 g-1">
                <div class="col-xl-6 col-lg-6 col-12" id="detalle">
                    <span class="g-0 m-0 p-0">Información Lote</span>

                    <div class="g-0 m-0 p-0">
                        <div class="input-group mb-1">
                            <div class="form-floating">
                                <input id="lote" class="form-control" type="text" placeholder="Lote" disabled value="<?= $datos['lote'] ?>">
                                <label for="lote">Lote</label>
                            </div>
                            <div class="form-floating">
                                <input id="guia" class="form-control" type="text" placeholder="Guía" disabled value="<?= $datos['guia'] ?>">
                                <label for="guia">Guía</label>
                            </div>
                        </div>
                        <div class="input-group mb-1">
                            <div class="form-floating">
                                <input id="kilosNetos" class="form-control" type="text" placeholder="Kilos Netos" disabled value="<?= $datos['kilosNetos'] ?>">
                                <label for="kilosNetos">Kilos Netos</label>
                            </div>
                            <div class="form-floating">
                                <input id="bultos" class="form-control" type="text" placeholder="Bultos" disabled value="<?= $datos['bultos'] ?>">
                                <label for="bultos">Bultos</label>
                            </div>
                        </div>
                        <div class="input-group mb-1">
                            <div class="form-floating col-xl-4 col-4">
                                <input id="codigoProd" class="form-control" type="text" placeholder="Codigo" disabled value="<?= $datos['codigoProd'] ?>">
                                <label for="codigoProd">Código</label>
                            </div>
                            <div class="form-floating col-xl-8 col-8">
                                <input id="nombreProd" class="form-control" type="text" placeholder="Productor" disabled value="<?= $datos['nombreProd'] ?>">
                                <label for="nombreProd">Productor</label>
                            </div>
                        </div>
                        <div class="input-group mb-1">
                            <div class="form-floating">
                                <input id="predio" class="form-control" type="text" placeholder="Predio" disabled value="<?= $datos['predio'] ?>">
                                <label for="predio">Predio</label>
                            </div>
                            <div class="form-floating">
                                <input id="cuartel" class="form-control" type="text" placeholder="Cuartel" disabled value="<?= $datos['cuartel'] ?>">
                                <label for="cuartel">Cuartel</label>
                            </div>
                            <div class="form-floating">
                                <input id="variedad" class="form-control" type="text" placeholder="Variedad" disabled value="<?= $datos['variedad'] ?>">
                                <label for="variedad">Variedad</label>
                            </div>
                        </div>
                        <div class="input-group mb-1">
                            <div class="form-floating">
                                <input id="camara" class="form-control" type="text" placeholder="Camara" disabled value="<?= $datos['camara'] ?>">
                                <label for="camara">Camara</label>
                            </div>
                            <div class="form-floating">
                                <input id="tipoFrio" class="form-control" type="text" placeholder="Tipo Frío" disabled value="<?= $datos['tipoFrio'] ?>">
                                <label for="tipoFrio">Tipo Frío</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-12" id="ingreso">
                    <span class="g-0 m-0 p-0">Ingreso</span>
                    <div class="mb-1">
                        <div class="g-0 m-0 p-0">
                            <div class="row justify-content-center">
                                <div class="col-xl-6 col-6 pe-0">
                                    <div class="form-floating">
                                        <input id="fechaIng" onchange="getDias()" class="form-control" type="date" placeholder="Fecha" value="<?= $datos['fechaIng'] ?>">
                                        <label for="fechaIng">Fecha</label>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-6 ps-0">
                                    <div class="form-floating">
                                        <input id="horaIng" onchange="getDias()" class="form-control" type="time" placeholder="Hora" value="<?= $datos['horaIng'] ?>">
                                        <label for="horaIng">Hora</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <span class="g-0 m-0 p-0">Salida</span>
                    <div class="mb-1">
                        <div class="g-0 m-0 p-0 mb-1">
                            <div class="row justify-content-center">
                                <div class="col-xl-6 col-6 pe-0">
                                    <div class="card">
                                        <div class="g-0 m-0 p-0">Estimada</div>
                                        <div class="g-0 m-0 p-0">
                                            <div class="row g-0">
                                                <div class="col-xl-6 col-12">
                                                    <div class="form-floating">
                                                        <input id="fechaEst" class="form-control" type="date" placeholder="Fecha" disabled value="<?= $datos['fechaEst'] ?>">
                                                        <label for="fechaEst">Fecha</label>
                                                    </div>
                                                </div>
                                                <div class="col-xl-6 col-12">
                                                    <div class="form-floating">
                                                        <input id="horaEst" class="form-control" type="time" placeholder="Hora" disabled value="<?= $datos['horaEst'] ?>">
                                                        <label for="horaEst">Hora</label>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-6 ps-0">
                                    <div class="card">
                                        <div class="g-0 m-0 p-0">Real</div>
                                        <div class="g-0 m-0 p-0">
                                            <div class="row g-0">
                                                <div class="col-xl-6 col-12">
                                                    <div class="form-floating">
                                                        <input id="fechaReal" onchange="getDias()" class="form-control" type="date" placeholder="Fecha" value="<?= $datos['fechaReal'] ?>">
                                                        <label for="fechaReal">Fecha</label>
                                                    </div>
                                                </div>
                                                <div class="col-xl-6 col-12">
                                                    <div class="form-floating">
                                                        <input id="horaReal" onchange="getDias()" class="form-control" type="time" placeholder="Hora" value="<?= $datos['horaReal'] ?>">
                                                        <label for="horaReal">Hora</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-floating mb-1">
                            <input id="obs" class="form-control" type="text" placeholder="Observaciones" value="<?= mb_convert_encoding($datos['obs'], 'UTF-8', 'ISO-8859-1') ?>">
                            <label for="obs">Observaciones</label>
                        </div>
                        <span class="g-0 m-0 p-0">Modificaciones</span>
                        <div class="mb-1">
                            <div class="g-0 m-0 p-0">
                                <div class="row justify-content-center g-0">
                                    <div class="col-xl-3 col-4">
                                        <div class="form-floating">
                                            <input id="mod1" onchange="updateSalidaEst()" class="form-control" type="number" placeholder="1° Mod" value="<?= ($datos['mod1'] !== null) ? $datos['mod1'] : 0 ?>" <?= ($datos['mod1'] > 0) ? 'disabled' : '' ?>>
                                            <label for="mod1">1° Mod</label>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-4">
                                        <div class="form-floating">
                                            <input id="mod2" onchange="updateSalidaEst()" class="form-control" type="number" placeholder="2° Mod" value="<?= ($datos['mod2'] !== null) ? $datos['mod2'] : 0 ?>" <?= ($datos['mod2'] > 0) ? 'disabled' : '' ?>>
                                            <label for="mod2">2° Mod</label>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-4">
                                        <div class="form-floating">
                                            <input id="mod3" onchange="updateSalidaEst()" class="form-control" type="number" placeholder="3° Mod" value="<?= ($datos['mod3'] !== null) ? $datos['mod3'] : 0 ?>" <?= ($datos['mod3'] > 0) ? 'disabled' : '' ?>>
                                            <label for="mod3">3° Mod</label>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-12 mt-1 mt-xl-0">
                                        <div class="form-floating">
                                            <input id="periodo" onchange="updateSalidaEst()" class="form-control" type="number" placeholder="Periodo" value="<?= $datos['periodo'] ?>">
                                            <label for="periodo">Período</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="g-0 m-0 p-0 mb-1">
                            <div class="row justify-content-center g-0">
                                <div class="col-xl-4 col-6">
                                    <div class="form-floating">
                                        <input id="estado" class="form-control" type="text" placeholder="Estado" disabled value="<?= $datos['estado'] ?>">
                                        <label for="estado">Estado</label>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-6">
                                    <div class="form-floating">
                                        <input id="dias" class="form-control" type="text" placeholder="Días Desv." disabled value="<?= $datos['dias'] ?>">
                                        <label for="dias">Días Desv.</label>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-12 mt-xl-0 mt-1">
                                    <div class="form-floating">
                                        <select id="ubicacion" class="form-select">
                                            <option value="0">Elegir ubicación</option>
                                            <option value="8" <?= ($datos['ubicacion'] == 8) ? 'selected' : '' ?>>CAMARA 8</option>
                                            <option value="9" <?= ($datos['ubicacion'] == 9) ? 'selected' : '' ?>>CAMARA 9</option>
                                        </select>
                                        <label for="ubicacion">Ubicación Física</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                        if ($row->lode_estado == 1) {
                        ?>
                            <div class="row mt-2">
                                <div class="d-flex justify-content-center col-xl col-lg col-12 mb-0 mb-xl-0">
                                    <button id="save" onclick="estadoLote('guardado')" class="col-xl-6 col-lg-6 col-12 btn btn-success" type="button"><i class="bi bi-floppy"></i> Liberar lote</button>
                                </div>
                            </div>
                        <?php
                        } else {
                        ?>
                            <div class="row mt-2">
                                <div class="d-flex justify-content-center col-xl col-lg col-12 mb-1 mb-xl-0">
                                    <button id="update" onclick="estadoLote('actualizar')" class="col-xl-6 col-lg-6 col-12 btn btn-warning" type="button"><i class="bi bi-arrow-repeat"></i> Modificar</button>
                                </div>
                                <div class="d-flex justify-content-center col-xl col-lg col-12 mb-0 mb-xl-0">
                                    <button id="update" onclick="estadoLote('reiniciar')" class="col-xl-6 col-lg-6 col-12 btn btn-danger" type="button"><i class="bi bi-trash"></i> Reiniciar</button>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>