<?php

class Views_st
{
    public string $alocacao;
    public string $alocacao2;
    public string $alocacaoApontamento;
    public string $alocacaoConsolidada;

    //--------------------------------------------------------------------

    public function __construct()
    {
        $this->alocacao2 = "SELECT a.id,
                                   a.id_alocacao,
                                   b.data,
                                   b.id_empresa,
                                   a.id_usuario,
                                   c.nome,
                                   b.depto,
                                   b.area,
                                   b.setor,
                                   b.qtde_alocados_potenciais,
                                   b.total_faltas,
                                   b.total_dias_cobertos,
                                   b.total_dias_descobertos,
                                   b.valor_projetado,
                                   b.valor_realizado,
                                   b.turnover_reposicao,
                                   b.turnover_aumento_quadro,
                                   b.turnover_desligamento_empresa,
                                   b.turnover_desligamento_colaborador,
                                   c.cargo,
                                   c.funcao,
                                   c.status,
                                   a.id_usuario_bck,
                                   a.id_usuario_sub,
                                   a.data_recesso,
                                   a.data_retorno,
                                   SUM(d.qtde_dias) AS qtde_dias,
                                   TIME_FORMAT(SEC_TO_TIME(SUM(CASE WHEN d.status IN ('AJ', 'AN', 'SJ', 'SN') THEN TIME_TO_SEC(d.hora_atraso) END)), '%H:%i') AS tempo_atraso,
                                   SUM(IF(ISNULL(d.id_usuario_alocado_bck), 0, 1)) AS qtde_dias_cobertos,
                                   SUM(IF(ISNULL(d.id_usuario_alocado_bck), d.qtde_dias, 0)) AS qtde_faltas,
                                   IF((TO_DAYS(a.data_retorno) - TO_DAYS(a.data_recesso)) > 3, TO_DAYS(a.data_retorno) - TO_DAYS(a.data_recesso), 0) AS dias_ausentes,
                                   SUM(CASE WHEN d.status IN ('AJ', 'AN', 'SJ', 'SN') THEN HOUR(d.hora_atraso) END) AS horas_atraso,
                                   SUM(CASE WHEN d.status IN ('AJ', 'AN', 'SJ', 'SN') THEN MINUTE(d.hora_atraso) END) AS minutos_atraso,
                                   IFNULL(SUM(TIME_TO_SEC(d.apontamento_extra)), 0) - IFNULL(SUM(TIME_TO_SEC(d.apontamento_desc)), 0) AS saldo,
                                   SUM(CASE WHEN d.status in ('AJ', 'AN', 'SJ', 'SN') THEN TIME_TO_SEC(d.hora_atraso) END) AS segundos_atraso,
                                   SUM(IF(d.status = 'PD', d.qtde_dias, 0)) AS posto_descoberto,
                                   e.valor_posto,
                                   e.valor_dia,
                                   e.total_dias_mensais,
                                   e.valor_hora,
                                   e.total_horas_diarias,
                                   a.dias_acrescidos,
                                   a.horas_acrescidas,
                                   a.total_acrescido
                            FROM st_alocados a 
                            INNER JOIN st_alocacoes b ON b.id = a.id_alocacao
                            INNER JOIN usuarios c ON c.id = a.id_usuario 
                            LEFT JOIN st_apontamentos d ON d.id_alocado = a.id
                            LEFT JOIN st_postos e ON e.id_usuario = a.id_usuario AND 
                                                           e.data = (SELECT MAX(f.data)
                                                                     FROM st_postos f
                                                                     WHERE f.id_usuario = e.id_usuario AND 
                                                                           f.data <= b.data)
                            GROUP BY a.id, a.id_usuario, b.data
                            ORDER BY a.id_usuario, b.data";

        $this->alocacaoApontamento = "SELECT a.id,
                                     b.id AS id_alocado,
                                     b.id_usuario,
                                     a.data,
                                     a.status,
                                     a.qtde_dias,
                                     (CASE WHEN a.status IN ('FJ', 'FN', 'PD', 'PI') THEN a.qtde_dias END) AS dias_falta,
                                     (CASE WHEN a.status IN ('AJ', 'AN', 'SJ', 'SN') THEN TIME_TO_SEC(a.hora_atraso) END) AS segundos_atraso,
                                     (CASE WHEN a.id_usuario_alocado_bck IS NOT NULL THEN 1 END) AS dia_coberto,
                                     (CASE WHEN a.status = 'PD' THEN a.qtde_dias END) AS posto_descoberto,
                                     IF(a.apontamento_extra IS NOT NULL OR a.apontamento_desc IS NOT NULL, 
                                        TIME_TO_SEC(IFNULL(a.apontamento_extra, 0)) - TIME_TO_SEC(IFNULL(a.apontamento_desc, 0)),
                                        TIME_TO_SEC(a.apontamento_extra) - TIME_TO_SEC(a.apontamento_desc)) AS segundos_saldo
                              FROM st_apontamentos a
                              INNER JOIN st_alocados b ON b.id = a.id_alocado";

        $this->alocacao = "SELECT a.id,
                                  b.data,
                                  IF((TO_DAYS(a.data_retorno) - TO_DAYS(a.data_recesso)) > 3, TO_DAYS(a.data_retorno) - TO_DAYS(a.data_recesso), 0) AS dias_ausentes,
                                  SUM(d.qtde_dias) AS qtde_dias,
                                  SUM(CASE WHEN d.status IN ('FJ', 'FN', 'PD', 'PI') THEN d.qtde_dias END) AS dias_faltas,
                                  SUM(CASE WHEN d.status IN ('AJ', 'AN', 'SJ', 'SN') THEN TIME_TO_SEC(d.hora_atraso) END) AS segundos_atraso,
                                  SUM(CASE WHEN d.id_usuario_alocado_bck IS NOT NULL THEN 1 END) AS dia_coberto,
                                  SUM(CASE WHEN d.status = 'PD' THEN d.qtde_dias END) AS posto_descoberto,
                                  SUM(c.segundos_saldo) AS segundos_saldo,
                                  e.id AS id_posto
                           FROM st_alocados a 
                           INNER JOIN st_alocacoes b ON b.id = a.id_alocacao 
                           LEFT JOIN ($this->alocacaoApontamento) c ON c.id_usuario = a.id_usuario AND 
                                                                 DATE_FORMAT(c.data, '%Y-%m') <= DATE_FORMAT(b.data, '%Y-%m') 
                           LEFT JOIN st_apontamentos d ON d.id = c.id AND d.id_alocado = a.id
                           LEFT JOIN st_postos e ON e.id_usuario = a.id_usuario AND 
                                                          e.data = (SELECT MAX(f.data)
                                                                    FROM st_postos f
                                                                    WHERE f.id_usuario = e.id_usuario AND
                                                                          DATE_FORMAT(f.data, '%Y-%m') <= DATE_FORMAT(b.data, '%Y-%m'))
                           GROUP BY a.id";

        $this->alocacaoConsolidada = "SELECT a.id,
                                     b.data,
                                     IF((TO_DAYS(a.data_retorno) - TO_DAYS(a.data_recesso)) > 3, TO_DAYS(a.data_retorno) - TO_DAYS(a.data_recesso), 0) AS dias_ausentes,
                                     SUM(d.qtde_dias) AS qtde_dias,
                                     SUM(CASE WHEN d.status IN ('FJ', 'FN', 'PD', 'PI') THEN d.qtde_dias END) AS dias_faltas,
                                     SUM(CASE WHEN d.status IN ('AJ', 'AN', 'SJ', 'SN') THEN TIME_TO_SEC(d.hora_atraso) END) AS segundos_atraso,
                                     SUM(CASE WHEN d.id_usuario_alocado_bck IS NOT NULL THEN 1 END) AS dia_coberto,
                                     SUM(CASE WHEN d.status = 'PD' THEN d.qtde_dias END) AS posto_descoberto,
                                     SUM(c.segundos_saldo) AS segundos_saldo,
                                     e.id AS id_posto
                              FROM st_alocados a
                              INNER JOIN st_alocacoes b ON b.id = a.id_alocacao
                              LEFT JOIN ($this->alocacaoApontamento) c ON c.id_usuario = a.id_usuario AND
                                                                    DATE_FORMAT(c.data, '%Y-%m-%d') <= DATE_FORMAT(b.data, CONCAT('%Y-%m-', IF(b.dia_fechamento > 0, b.dia_fechamento, '%t')))
                              LEFT JOIN st_apontamentos d ON d.id = c.id AND
                                                                  (d.data BETWEEN IF(b.dia_fechamento > 0,
                                                                                   ((DATE_FORMAT(b.data, CONCAT('%Y-%m-', b.dia_fechamento)) - INTERVAL 1 MONTH) + INTERVAL 1 DAY),
                                                                                   b.data) AND c.data)
                              LEFT JOIN st_postos e ON e.id_usuario = a.id_usuario AND
                                                             e.data = (SELECT MAX(f.data)
                                                                       FROM st_postos f
                                                                       WHERE f.id_usuario = e.id_usuario AND
                                                                             DATE_FORMAT(f.data, '%Y-%m') <= DATE_FORMAT(b.data, '%Y-%m'))
                              GROUP BY a.id";
    }

    //--------------------------------------------------------------------

    public function index()
    {
        show_404();
    }
}
