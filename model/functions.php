<?php
class Functions
{
  function getClientesCodRecep($conn)
  {
    $query = "SELECT pro.clie_codigo, clie.clie_abrevi FROM DBA.spro_movtofrutagranenca AS pro JOIN dba.clientesprod AS clie ON pro.clie_codigo = clie.clie_codigo
    GROUP BY pro.clie_codigo, clie.clie_abrevi ORDER BY pro.clie_codigo";
    $result = odbc_exec($conn, $query);
    while ($row = odbc_fetch_array($result)) {
      $row = array_map("utf8_encode", $row);
      if ($row['clie_codigo'] == 15) {
?>
        <option value="<?= $row['clie_codigo'] ?>"><?= $row['clie_codigo'] . ' - Bb Trading' ?></option>
      <?php
      } else {
      ?>
        <option value="<?= $row['clie_codigo'] ?>"><?= $row['clie_codigo'] . ' - ' . ucwords(strtolower($row['clie_abrevi'])) ?></option>
      <?php
      }
    }
  }
  function getEspeciesCodRecep($conn)
  {
    $query = "SELECT pro.espe_codigo, espe.espe_nombre FROM DBA.spro_movtofrutagranenca AS pro JOIN dba.especies AS espe ON pro.espe_codigo = espe.espe_codigo
WHERE pro.clie_codigo <> 15 GROUP BY pro.espe_codigo, espe.espe_nombre ORDER BY pro.espe_codigo";
    $result = odbc_exec($conn, $query);
    while ($row = odbc_fetch_array($result)) {
      ?>
      <option value="<?= $row['espe_codigo'] ?>"><?= $row['espe_codigo'] . ' - ' . ucwords(strtolower($row['espe_nombre'])) ?></option>
    <?php
    }
    ?>
  <?php
  }
  function getLotesDesverdizando($conn, $cliente, $especie)
  {
    $query = "SELECT * FROM dba.spro_lotesfrutagranel_desverdizado AS desv
JOIN dba.spro_movtofrutagrandeta AS deta
ON desv.lote_pltcod = deta.lote_pltcod AND desv.lote_codigo = deta.lote_codigo AND desv.lote_espcod = deta.lote_espcod
WHERE deta.tpmv_codigo = 1 AND deta.clie_codigo = ? AND desv.lote_espcod = ? AND desv.lode_fecing is not null";
    $result = odbc_prepare($conn, $query);
    odbc_execute($result, [$cliente, $especie]);
    $contador = 0;
  ?>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Lote</th>
          <th>Fecha ingreso</th>
          <th>Hora ingreso</th>
          <th>Estado</th>
          <th>Mostrar</th>
        </tr>
      </thead>
      <tbody>
        <?php
        while ($row = odbc_fetch_array($result)) {
        ?>
          <tr <?= ($row['lode_estado'] == 1) ? 'class="table-success"' : 'class="table-warning"' ?>>
            <td><?= $row['lote_codigo'] ?></td>
            <td><?= date('d-m-Y', strtotime($row['lode_fecing'])) ?></td>
            <td><?= $row['lode_horing'] ?></td>
            <td><?= ($row['lode_estado'] == 1) ? 'Desverdizando' : 'Disponible' ?></td>
            <td><button class="btn btn-success" data-bs-dismiss="modal" onclick="cargaLote('<?= $row['lote_pltcod'] ?>', '<?= $row['lote_espcod'] ?>', '<?= $row['lote_codigo'] ?>')"><i class="bi bi-search"></i></button></td>
          </tr>
        <?php
          $contador++;
        }
        if ($contador == 0) {
        ?>
          <tr>
            <td colspan="5" class="text-center">No se encontraron lotes en proceso de desverdizado</td>
          </tr>
        <?php
        }
        ?>
      </tbody>
    </table>
<?php
  }
  function getTarjasLote($conn, $cliente, $planta, $especie, $lote)
  {
    $query = "SELECT LIST(fgmb_nrotar) AS tarjas, bins_numero FROM DBA.spro_movtofrutagranpesa
    where clie_codigo = ? and plde_codigo = ? and lote_espcod = ? and lote_codigo = ?
    GROUP BY bins_numero";
    $result = odbc_prepare($conn, $query);
    odbc_execute($result, [$cliente, $planta, $especie, $lote]);
    $row = odbc_fetch_array($result);
    return json_encode(['tarjas' => explode(',', $row['tarjas']), 'bins' => $row['bins_numero']]);
  }
  function getEnvasesLote($conn, $cliente, $planta, $especie, $lote)
  {
    $query = "SELECT enva_tipoen, enva_codigo FROM DBA.spro_movtofrutagrandeta where clie_codigo = ? and plde_codigo = ? and lote_espcod = ? and lote_codigo = ?";
    $result = odbc_prepare($conn, $query);
    odbc_execute($result, [$cliente, $planta, $especie, $lote]);
    $row = odbc_fetch_array($result);
    return json_encode(['tipo' => $row['enva_tipoen'], 'codigo' => $row['enva_codigo']]);
  }
  function getUltimoMovtoCamara($conn, $planta, $cliente)
  {
    $query = "SELECT isnull(MAX(mvce_numero),0) AS movimiento FROM DBA.spro_movtocamarafgenca where plde_codigo = ? and clie_codigo = ? and tpmv_codigo = 81";
    $result = odbc_prepare($conn, $query);
    odbc_execute($result, [$planta, $cliente]);
    $row = odbc_fetch_array($result);
    return json_encode(['nuevoMov' => $row['movimiento'] + 1]);
  }
  function existeLoteEnCamara($conn, $planta, $especie, $lote)
  {
    $query = "SELECT count(1) as existe FROM fcarrasco.lotexcamara where plde_codigo = ? and lote_espcod = ? and lote_codigo = ?";
    $result = odbc_prepare($conn, $query);
    odbc_execute($result, [$planta, $especie, $lote]);
    $row = odbc_fetch_array($result);
    return json_encode(['existe' => $row['existe']]);
  }
}
