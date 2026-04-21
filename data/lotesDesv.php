<?php

require_once '../model/connections.php';
require_once '../model/functions.php';

$conn = new Connections();
$func = new Functions();
$conexion = $conn->connectToServ();
$func->getLotesDesverdizando($conexion, $_POST['cliente'], $_POST['especie']);
