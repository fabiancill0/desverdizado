<?php

include 'connections.php';

$conn = new Connections();
$conexion = $conn->connectToServ();
if (isset($_POST['type'])) {
    $connTM = $conn->connectToTM();
    if ($_POST['type'] == 'motivo') {
        $area = $_POST['area'];
        $grupo = $_POST['grupo'];
        $new_motivo = ucfirst(strtolower($_POST['motivo']));
        $query = "INSERT INTO app_motivos(moti_nombre) VALUES ('$new_motivo')";
        mysqli_query($connTM, $query);
        $queryMax = "SELECT MAX(moti_codigo) AS maximo FROM app_motivos";
        $maximo = mysqli_fetch_object(mysqli_query($connTM, $queryMax));
        $queryRelacion = "INSERT INTO app_relaciones(area_codigo, grup_codigo, moti_codigo) VALUES ($area, $grupo, $maximo->maximo)";
        mysqli_query($connTM, $queryRelacion);
        echo json_encode(['status' => true, 'message' => 'Nuevo motivo añadido correctamente']);
    } else if ($_POST['type'] == 'grupo') {
        $new_grupo = ucfirst(strtolower($_POST['grupo']));
        $query = "INSERT INTO app_grupos(grup_nombre) VALUES ('$new_grupo')";
        mysqli_query($connTM, $query);
        echo json_encode(['status' => true, 'message' => 'Nuevo grupo añadido correctamente']);
    } else {
        $new_area = ucfirst(strtolower($_POST['area']));
        $query = "INSERT INTO app_areas(area_nombre) VALUES ('$new_area')";
        mysqli_query($connTM, $query);
        echo json_encode(['status' => true, 'message' => 'Nueva área añadida correctamente']);
    }
} else {
    $datos = json_decode($_POST['datos']);
    if ($datos->fecha_ter == '' || $datos->fecha_ter == null) {
        $fecha = new DateTime($datos->fecha_ini);
        $hora = new DateTime($datos->hora_ini);
        if (in_array(intVal($hora->format('G')), [0, 1, 2, 3, 4, 5])) {
            $fecha->modify('-1 day');
        }
        $queryDeta = "INSERT INTO fcarrasco.tiempomuertoenca(plde_codigo, clie_codigo, espe_codigo, turn_codigo, tmen_fecini, tmen_horini, tmen_linea, tmen_areare, tmen_agrupa, tmen_motivo, tmen_observ, tmen_estado, fech_proces) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $resultDeta = odbc_prepare($conexion, $queryDeta);
        if (!odbc_execute($resultDeta, [$datos->planta, $datos->cliente, $datos->especie, $datos->turno, $datos->fecha_ini, $datos->hora_ini, $datos->line, $datos->area, $datos->grupo, $datos->motivo, ucfirst(strtolower(mb_convert_encoding($datos->obs, 'ISO-8859-1', 'UTF-8'))), 'Vigente', $fecha->format('Y-m-d')])) {
            echo json_encode(['status' => false, 'message' => 'Guardado de detalle con problemas']);
            exit();
        } else {
            echo json_encode(['status' => true, 'message' => "Detalle guardado con éxito. \nEstado: Vigente"]);
        }
    } else {
        $fecha_ini = new DateTime($datos->fecha_ini . ' ' . $datos->hora_ini);
        $fecha_ter = new DateTime($datos->fecha_ter . ' ' . $datos->hora_ter);
        $fecha = new DateTime($datos->fecha_ini);
        $hora = new DateTime($datos->hora_ini);
        if (in_array(intVal($hora->format('G')), [0, 1, 2, 3, 4, 5])) {
            $fecha->modify('-1 day');
        };
        $diferencia_dias = $fecha_ter->diff($fecha_ini);
        $minutos = $diferencia_dias->format('%H') * 60 + $diferencia_dias->format('%I');
        $queryExiste = "SELECT count(1) as existe FROM fcarrasco.tiempomuertoenca WHERE plde_codigo = ? AND clie_codigo = ? AND espe_codigo = ? AND turn_codigo = ? AND tmen_fecini = ? AND tmen_horini = ?";
        $resultExiste = odbc_prepare($conexion, $queryExiste);
        odbc_execute($resultExiste, [$datos->planta, $datos->cliente, $datos->especie, $datos->turno, $datos->fecha_ini, $datos->hora_ini]);
        if (odbc_fetch_object($resultExiste)->existe != 1) {
            $queryDeta = "INSERT INTO fcarrasco.tiempomuertoenca(plde_codigo, clie_codigo, espe_codigo, turn_codigo, tmen_fecini, tmen_horini, tmen_fecter, tmen_horter, tmen_minuto, tmen_linea, tmen_areare, tmen_agrupa, tmen_motivo, tmen_observ, tmen_estado, fech_proces) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $resultDeta = odbc_prepare($conexion, $queryDeta);
            if (!odbc_execute($resultDeta, [$datos->planta, $datos->cliente, $datos->especie, $datos->turno, $datos->fecha_ini, $datos->hora_ini, $datos->fecha_ter, $datos->hora_ter, $minutos, $datos->line, $datos->area, $datos->grupo, $datos->motivo, ucfirst(strtolower(mb_convert_encoding($datos->obs, 'ISO-8859-1', 'UTF-8'))), 'Finalizado', $fecha->format('Y-m-d')])) {
                echo json_encode(['status' => false, 'message' => 'Guardado de detalle con problemas']);
                exit();
            } else {
                echo json_encode(['status' => true, 'message' => "Detalle guardado con éxito. \nEstado: Finalizado"]);
            }
        } else {
            $queryDeta = "UPDATE fcarrasco.tiempomuertoenca SET tmen_fecter = ?, tmen_horter = ?, tmen_minuto = ?, tmen_estado = ?, tmen_areare = ?, tmen_agrupa = ?, tmen_motivo = ?, tmen_observ = ? WHERE plde_codigo = ? AND clie_codigo = ? AND espe_codigo = ? AND turn_codigo = ? AND tmen_fecini = ? AND tmen_horini = ?";
            $resultDeta = odbc_prepare($conexion, $queryDeta);
            if (!odbc_execute($resultDeta, [$datos->fecha_ter, $datos->hora_ter, $minutos, 'Finalizado', $datos->area, $datos->grupo, $datos->motivo, ucfirst(strtolower(mb_convert_encoding($datos->obs, 'ISO-8859-1', 'UTF-8'))), $datos->planta, $datos->cliente, $datos->especie, $datos->turno, $datos->fecha_ini, $datos->hora_ini])) {
                echo json_encode(['status' => false, 'message' => 'Guardado de detalle con problemas']);
                exit();
            } else {
                echo json_encode(['status' => true, 'message' => "Detalle guardado con éxito. \nEstado: Finalizado"]);
            }
        }
    }
}
