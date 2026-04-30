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
                <input id="statusPass" type="hidden" value="false" disabled>
                <div class="row g-1 justify-content-center" id="encabezado">
                    <div class="col-xl-5 col-6">
                        <div class="form-floating">
                            <select id="cliente" class="form-select">
                                <?php
                                $function->getClientesCodRecep($conn->connectToServ());
                                ?>
                            </select>
                            <label for="cliente">Cliente</label>
                        </div>
                    </div>
                    <div class="col-xl-5 col-6">
                        <div class="form-floating">
                            <select id="especie" class="form-select">
                                <?php
                                $function->getEspeciesCodRecep($conn->connectToServ());
                                ?>
                            </select>
                            <label for="especie">Especie</label>
                        </div>
                    </div>
                    <div class="col-xl-2 col-12">
                        <button class="btn btn-primary col-12 h-100" id="search" data-bs-target="#searchModalToggle" data-bs-toggle="modal">Buscar Lotes</button>
                    </div>
                </div>
                <div id="detalle_lote" class="text-center"></div>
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
        <!--<div class="modal fade" id="passwordToggle" aria-hidden="true" aria-labelledby="passwordLabel" tabindex="-1">
            <div class="modal-dialog modal-fullscreen-lg modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="passwordLabel">Ingrese la contraseña para cargar lotes</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-floating mb-1">
                            <input id="pass" class="form-control" type="password" placeholder="Contraseña">
                            <label for="pass">Contrasaña</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="col-xl-2 col-12">
                            <button class="btn btn-primary col-12 h-100" id="search" data-bs-target="#searchModalToggle" data-bs-toggle="modal">Buscar Lotes</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->
    </div>
</body>