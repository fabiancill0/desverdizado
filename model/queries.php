<?php
class Queries
{
    function updateDesverdizado(/*$conn, $planta, $especie, $codigo, $tipoFrio, $fechaSalRe, $horaSalRe, $dias,*/$obs = null, $mod = null)
    {
        $query = "UPDATE DBA.spro_lotesfrutagranel_desverdizado SET lode_fesare = ?, lode_hosare = ?, lode_diades = ?, lode_estado = 2";
        if (isset($mod) and $mod != null) {
            $query .= ", lode_modhor$mod = ?, lode_mousu$mod = ?";
        }
        if (isset($obs) and $obs != null) {
            $query .= ", lode_observ = ?";
        }
        $query .= " WHERE lote_pltcod = ? AND lote_espcod = ? AND lote_codigo = ? AND frio_tipofr = ?";
        return $query;
    }
    function getDetalleLote($planta, $especie, $lote)
    {
        $query = "SELECT lote.lote_codigo, lote.lote_totnet, lote.lote_totbul, lote.lote_guisii, prod.prod_nombre, lote.prod_codigo, pred.prpr_prepro, cuar.prcc_cuapro,
        vari.vari_nombre, cama.cama_nombre, frio.frio_nombre, peri.pefr_nombre, desv.lode_fecing, desv.lode_horing, desv.lode_fesaes,
        desv.lode_hosaes, desv.lode_fesare, desv.lode_hosare, desv.lode_observ, desv.lode_mohod1, desv.lode_mousu1, desv.lode_mohod2,
        desv.lode_mousu2, desv.lode_mohod3, desv.lode_mousu3, desv.lode_diades, CASE WHEN desv.lode_estado = 1 THEN 'Desverdizando' ELSE 'Disponible' END AS estado
FROM dba.spro_lotesfrutagranel_desverdizado AS desv
JOIN dba.spro_movtofrutagrandeta AS deta ON desv.lote_pltcod = deta.lote_pltcod AND desv.lote_codigo = deta.lote_codigo AND desv.lote_espcod = deta.lote_espcod
JOIN dba.spro_lotesfrutagranel AS lote ON desv.lote_pltcod = lote.lote_pltcod AND desv.lote_codigo = lote.lote_codigo AND desv.lote_espcod = lote.lote_espcod
JOIN dba.productores AS prod ON lote.prod_codigo = prod.prod_codigo
JOIN dba.spro_prodpredio AS pred ON lote.prbr_codpre = pred.prpr_codigo AND lote.prod_codigo = pred.prod_codigo
JOIN dba.spro_prodcuarteles AS cuar ON lote.prbr_codpre = cuar.prpr_codigo AND lote.prod_codigo = cuar.prod_codigo AND lote.prcc_codigo = cuar.prcc_codigo
JOIN dba.variedades AS vari ON lote.vari_codigo = vari.vari_codigo AND desv.lote_espcod = vari.espe_codigo
JOIN dba.camarasbode AS cama ON desv.lote_pltcod = cama.plde_codigo AND deta.cama_codigo = cama.cama_codigo
JOIN dba.tipofrio AS frio ON desv.frio_tipofr = frio.frio_codigo
JOIN dba.periodofrio AS peri ON lote.pefr_codigo = peri.pefr_codigo
WHERE deta.tpmv_codigo = 1 AND desv.lote_pltcod = $planta AND desv.lote_espcod = $especie AND desv.lote_codigo = $lote";
        return $query;
    }
}
