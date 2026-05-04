<?php
class Queries
{
    function getDetalleLote($planta, $especie, $lote)
    {
        $query = "SELECT lote.lote_codigo, lote.lote_totnet, lote.lote_totbul, lote.lote_guisii, prod.prod_nombre, lote.prod_codigo, pred.prpr_prepro, cuar.prcc_cuapro,
        vari.vari_nombre, cama.cama_nombre, frio.frio_nombre, desv.lode_fecing, desv.lode_horing, desv.lode_fesaes,
        desv.lode_hosaes, desv.lode_fesare, desv.lode_hosare, desv.lode_observ, desv.lode_mohod1, desv.lode_mousu1, desv.lode_mohod2,
        desv.lode_mousu2, desv.lode_mohod3, desv.lode_mousu3, desv.lode_diades, desv.lode_estado, desv.lode_hordes, l_cama.cama_codigo
FROM dba.spro_lotesfrutagranel_desverdizado AS desv
JOIN dba.spro_movtofrutagrandeta AS deta ON desv.lote_pltcod = deta.lote_pltcod AND desv.lote_codigo = deta.lote_codigo AND desv.lote_espcod = deta.lote_espcod
LEFT JOIN fcarrasco.lotexcamara AS l_cama ON desv.lote_pltcod = l_cama.plde_codigo AND desv.lote_codigo = l_cama.lote_codigo AND desv.lote_espcod = l_cama.lote_espcod
JOIN dba.spro_lotesfrutagranel AS lote ON desv.lote_pltcod = lote.lote_pltcod AND desv.lote_codigo = lote.lote_codigo AND desv.lote_espcod = lote.lote_espcod
JOIN dba.productores AS prod ON lote.prod_codigo = prod.prod_codigo
JOIN dba.spro_prodpredio AS pred ON lote.prbr_codpre = pred.prpr_codigo AND lote.prod_codigo = pred.prod_codigo
JOIN dba.spro_prodcuarteles AS cuar ON lote.prbr_codpre = cuar.prpr_codigo AND lote.prod_codigo = cuar.prod_codigo AND lote.prcc_codigo = cuar.prcc_codigo
JOIN dba.variedades AS vari ON lote.vari_codigo = vari.vari_codigo AND desv.lote_espcod = vari.espe_codigo
JOIN dba.camarasbode AS cama ON desv.lote_pltcod = cama.plde_codigo AND deta.cama_codigo = cama.cama_codigo
JOIN dba.tipofrio AS frio ON desv.frio_tipofr = frio.frio_codigo
WHERE deta.tpmv_codigo = 1 AND desv.lote_pltcod = $planta AND desv.lote_espcod = $especie AND desv.lote_codigo = $lote";
        return $query;
    }
    function updateMovtoBins()
    {
        $query = "UPDATE DBA.spro_movtobins SET cama_codigo = ? WHERE clie_codigo = ? AND plde_codigo = ? AND lote_pltcod = ? AND lote_espcod = ? AND lote_codigo = ?";
        return $query;
    }
    function insertaMovtoCamaraEnca()
    {
        $query = "INSERT INTO DBA.spro_movtocamarafgenca (clie_codigo,plde_codigo,tpmv_codigo,mvce_numero,mvce_fecmov,cama_coddes,cama_codori)
        VALUES(?,?,?,?,?,?,?)";
        return $query;
    }
    function insertaMovtoCamaraDeta()
    {
        $query = "INSERT INTO DBA.spro_movtocamarafg (plde_codigo,tpmv_codigo,mvce_numero,clie_codigo,lote_pltcod,lote_espcod,lote_codigo,enva_tipoen,enva_codigo,mvca_tipomv,cama_codigo,mvca_canbul)
        VALUES(?,?,?,?,?,?,?,?,?,?,?,?)";
        return $query;
    }
    function updateCamaraLote()
    {
        $query = "UPDATE DBA.spro_camaraexistefg SET cama_codigo = ? WHERE plde_codigo = ? AND cama_codigo = 4 AND lote_pltcod = ? AND lote_espcod = ? AND lote_codigo = ? AND enva_tipoen = ? AND enva_codigo = ?";
        return $query;
    }
    function updateDesverdizadoLote()
    {
        $query = "UPDATE DBA.spro_lotesfrutagranel_desverdizado
        SET lode_observ = ?, lode_fecing = ?, lode_horing = ?, lode_fesaes = ?, lode_hosaes = ?,
        lode_fesare = ?, lode_hosare = ?, lode_diades = ?, lode_estado = ?, lode_mohod1 = ?, lode_mousu1 = ?,
        lode_mohod2 = ?, lode_mousu2 = ?, lode_mohod3 = ?, lode_mousu3 = ?, lode_hordes = ? WHERE lote_pltcod = ? AND lote_espcod = ? AND lote_codigo = ?";
        return $query;
    }
    function insertaUbicacion()
    {
        $query = "INSERT INTO fcarrasco.lotexcamara (plde_codigo,lote_espcod,lote_codigo,cama_codigo)
        VALUES(?,?,?,?)";
        return $query;
    }
    function updateUbicacion()
    {
        $query = "UPDATE fcarrasco.lotexcamara SET cama_codigo = ? WHERE plde_codigo = ? AND lote_espcod = ? AND lote_codigo = ?";
        return $query;
    }
}
