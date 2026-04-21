<?php
require_once('./model/connections.php');
require_once('./model/functions.php');
require_once('./model/queries.php');

$conn = new Connections;
$function = new Functions;
$queries = new Queries;
?>
<!DOCTYPE html>
<html data-bs-theme="dark" lang="es">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Desverdizado</title>
    <link rel="icon" href="./assets/img/favicon.ico" sizes="32x32">
    <link rel="apple-touch-icon" href="./assets/img/apple-touch-icon.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500&family=Datatype:wdth,wght@150,100..900&display=swap" rel="stylesheet">
    <script type="text/javascript" src="https://code.jquery.com/jquery-3.6.3.js"></script>
    <meta name="author" content="Fabian Carrasco">
    <script src="./handlers/main.js?<?= md5(time()) ?>"></script>
</head>

<body style="font-family: DM Mono, monospace;">
    <div class="container-fluid mt-3">
        <div class="card">
            <div class="card-header">
                <a style="position:absolute; z-index: 100" href="http://190.196.68.187/app_hub"><button class="btn btn-primary btn-lg" type="button" id="button-addon1"><i class="bi bi-house"></i></button></a>
                <h3 class="text-center mb-3">Mantenedor Desverdizado</h3>
            </div>
            <div class="card-body">
                <input id="planta" type="hidden" value="85" disabled>
                <div class="row justify-content-center mb-2" id="encabezado">
                    <div class="input-group col-xl col-lg  col-12 mb-2 mb-xl-0">
                        <div class="form-floating">
                            <select id="cliente" class="form-select">
                                <?php
                                $function->getClientesCodRecep($conn->connectToServ());
                                ?>
                            </select>
                            <label for="cliente">Cliente</label>
                        </div>
                        <div class="form-floating">
                            <select id="especie" class="form-select">
                                <?php
                                $function->getEspeciesCodRecep($conn->connectToServ());
                                ?>
                            </select>
                            <label for="especie">Especie</label>
                        </div>
                        <button class="btn btn-primary" id="search" data-bs-target="#searchModalToggle" data-bs-toggle="modal">Buscar Lotes</button>
                    </div>
                </div>
                <div id="loader" class="text-center"></div>
                <div class="card mt-2 bg-success-subtle" id="detalle_lote" style="display: none">
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="input-group mb-2">
                                <div class="form-floating">
                                    <input id="lote" class="form-control" type="text" placeholder="Detalle Lote" disabled>
                                    <label for="lote">Detalle Lote</label>
                                </div>
                                <div class="form-floating">
                                    <input id="kilosNetos" class="form-control" type="text" placeholder="Kilos Netos" disabled>
                                    <label for="kilosNetos">Kilos Netos</label>
                                </div>
                                <div class="form-floating">
                                    <input id="bultos" class="form-control" type="text" placeholder="Bultos" disabled>
                                    <label for="bultos">Bultos</label>
                                </div>
                                <div class="form-floating">
                                    <input id="guia" class="form-control" type="text" placeholder="Guía" disabled>
                                    <label for="guia">Guía</label>
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-center">
                            <div class="col-xl-6 col-lg-6 col-12" id="detalle">
                                <div class="input-group mb-2">
                                    <div class="form-floating col-xl-4 col-4">
                                        <input id="codigoProd" class="form-control" type="text" placeholder="Codigo" disabled>
                                        <label for="codigoProd">Código</label>
                                    </div>
                                    <div class="form-floating col-xl-8 col-8">
                                        <input id="nombreProd" class="form-control" type="text" placeholder="Productor" disabled>
                                        <label for="nombreProd">Productor</label>
                                    </div>
                                </div>
                                <div class="input-group mb-2">
                                    <div class="form-floating">
                                        <input id="predio" class="form-control" type="text" placeholder="Predio" disabled>
                                        <label for="predio">Predio</label>
                                    </div>
                                    <div class="form-floating">
                                        <input id="cuartel" class="form-control" type="text" placeholder="Cuartel" disabled>
                                        <label for="cuartel">Cuartel</label>
                                    </div>
                                    <div class="form-floating">
                                        <input id="variedad" class="form-control" type="text" placeholder="Variedad" disabled>
                                        <label for="variedad">Variedad</label>
                                    </div>
                                </div>
                                <div class="input-group mb-2">
                                    <div class="form-floating">
                                        <input id="camara" class="form-control" type="text" placeholder="Camara" disabled>
                                        <label for="camara">Camara</label>
                                    </div>
                                    <div class="form-floating">
                                        <input id="tipoFrio" class="form-control" type="text" placeholder="Tipo Frío" disabled>
                                        <label for="tipoFrio">Tipo Frío</label>
                                    </div>
                                    <div class="form-floating">
                                        <input id="periodo" class="form-control" type="text" placeholder="Periodo" disabled>
                                        <label for="periodo">Período</label>
                                    </div>
                                </div>
                                <div class="input-group mb-2">
                                    <span class="input-group-text">Ingreso</span>
                                    <div class="form-floating">
                                        <input id="fechaIng" class="form-control" type="date" placeholder="Fecha" disabled>
                                        <label for="fechaIng">Fecha</label>
                                    </div>
                                    <div class="form-floating">
                                        <input id="horaIng" class="form-control" type="time" placeholder="Hora" disabled>
                                        <label for="horaIng">Hora</label>
                                    </div>
                                </div>
                                <div class="input-group mb-2">
                                    <span class="input-group-text">Salida Estimada</span>
                                    <div class="form-floating">
                                        <input id="fechaEst" class="form-control" type="date" placeholder="Fecha" disabled>
                                        <label for="fechaEst">Fecha</label>
                                    </div>
                                    <div class="form-floating">
                                        <input id="horaEst" class="form-control" type="time" placeholder="Hora" disabled>
                                        <label for="horaEst">Hora</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-12">
                                <div class="input-group mb-2">
                                    <span class="input-group-text">Salida Real</span>
                                    <div class="form-floating">
                                        <input id="fechaReal" class="form-control" type="date" placeholder="Fecha">
                                        <label for="fechaReal">Fecha</label>
                                    </div>
                                    <div class="form-floating">
                                        <input id="horaReal" class="form-control" type="time" placeholder="Hora">
                                        <label for="horaReal">Fecha</label>
                                    </div>
                                </div>
                                <div class="form-floating mb-2">
                                    <input id="obs" class="form-control" type="text" placeholder="Observaciones">
                                    <label for="obs">Observaciones</label>
                                </div>
                                <div class="input-group mb-2">
                                    <div class="form-floating">
                                        <input id="mod1" class="form-control" type="text" placeholder="1° Mod">
                                        <label for="mod1">1° Mod</label>
                                    </div>
                                    <div class="form-floating">
                                        <input id="mod2" class="form-control" type="text" placeholder="2° Mod">
                                        <label for="mod2">2° Mod</label>
                                    </div>
                                    <div class="form-floating">
                                        <input id="mod3" class="form-control" type="text" placeholder="3° Mod">
                                        <label for="mod3">3° Mod</label>
                                    </div>
                                </div>
                                <div class="input-group mb-2">
                                    <div class="form-floating">
                                        <input id="dias" class="form-control" type="text" placeholder="Días Desv." disabled>
                                        <label for="dias">Días Desv.</label>
                                    </div>
                                    <div class="form-floating">
                                        <input id="estado" class="form-control" type="text" placeholder="Estado" disabled>
                                        <label for="estado">Estado</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex justify-content-center col-xl col-lg col-12 mb-0 mb-xl-0">
                                <button id="save" class="col-xl-4 col-lg-4 col-12 btn btn-success" type="button"><i class="bi bi-floppy"></i> Guardar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="searchModalToggle" aria-hidden="true" aria-labelledby="searchModalLabel" tabindex="-1">
            <div class="modal-dialog modal-fullscreen-lg modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="searchModalLabel">Seleccionar Lote</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-center" id="enca_vigentes"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>