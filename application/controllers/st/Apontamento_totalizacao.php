<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento_totalizacao extends MY_Controller
{
    private function getAlocacao(array $busca, ?bool $consolidado = false)
    {
        $alocacao = $this->db
            ->select('id, data, mes_bloqueado, NULL as id_anterior, NULL AS data_abertura', false)
            ->select('NULLIF(dia_fechamento, 0) AS dia_fechamento', false)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $busca['depto'])
            ->where('area', $busca['area'])
            ->where('setor', $busca['setor'])
            ->where('MONTH(data)', $busca['mes'])
            ->where('YEAR(data)', $busca['ano'])
            ->where('setor !=', 'EMTU- São Jose dos Campos')
            ->get('st_alocacoes')
            ->row();

        if (empty($alocacao)) {
            $alocacao = new stdClass();
            $alocacao->id = null;
            $alocacao->mes_bloqueado = null;
            $alocacao->dia_fechamento = null;
            $alocacao->id_anterior = null;
        }

        if ($consolidado and $alocacao->dia_fechamento) {
            $sql = "SELECT DATE_ADD(DATE_SUB(STR_TO_DATE('{$busca['ano']}-{$busca['mes']}-$alocacao->dia_fechamento', '%Y-%m-%d'), INTERVAL 1 MONTH), INTERVAL 1 DAY) AS mes_ano";
            $alocacao->mes_ano = $this->db->query($sql)->row()->mes_ano;

            $alocacaoAnterior = $this->db
                ->select('id')
                ->where("DATE_FORMAT(data, '%Y-%m') = DATE_FORMAT('$alocacao->mes_ano', '%Y-%m')", null, false)
                ->where('depto', $busca['depto'])
                ->where('area', $busca['area'])
                ->where('setor', $busca['setor'])
                ->where('setor !=', 'EMTU- São Jose dos Campos')
                ->get('st_alocacoes')
                ->row();

            $alocacao->id_anterior = $alocacaoAnterior->id ?? null;

            $alocacao->data_abertura = date('Y-m-d', strtotime($alocacao->mes_ano));
            $alocacao->data_fechamento = date('Y-m-d', strtotime("{$busca['ano']}-{$busca['mes']}-$alocacao->dia_fechamento"));
        } else {
            $alocacao->mes_ano = date('Y-m-d', strtotime("{$busca['ano']}-{$busca['mes']}-01"));
            $alocacao->data_abertura = $alocacao->mes_ano;
            $alocacao->data_fechamento = date('Y-m-t', strtotime($alocacao->data_abertura));
        }

        return $alocacao;
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $post = $this->input->post();
        parse_str($this->input->post('busca'), $busca);

        $alocacao = $this->getAlocacao($busca, $post['consolidado']);

        $sql = "SELECT s.nome,
                       s.dias_faltas,
                       TRIM(ROUND(s.dias_faltas * 100 / s.total_dias_mensais + IFNULL(s.dias_acrescidos, 0), 2)) + 0  AS perc_dias_faltas,
                       s.horas_atraso,
                       TRIM(ROUND(s.minutos_atraso * 100 / s.total_horas_diarias + IFNULL(s.horas_acrescidas, 0), 2)) + 0 AS perc_horas_atraso,
                       FORMAT(s.valor_posto, 2, 'de_DE') AS valor_posto,
                       FORMAT(s.valor_dia, 2, 'de_DE') AS valor_dia,
                       FORMAT(s.valor_dia * NULLIF(s.dias_faltas, 0), 2, 'de_DE') AS glosa_dia,
                       FORMAT(s.valor_posto * (s.dias_faltas * 100 / s.total_dias_mensais + IFNULL(s.dias_acrescidos, 0)) / 100, 2, 'de_DE') AS perc_glosa_dia,
                       FORMAT(s.valor_hora, 2, 'de_DE') AS valor_hora,
                       FORMAT(s.valor_hora * NULLIF(s.minutos_atraso, 0), 2, 'de_DE') AS glosa_hora,
                       FORMAT(s.valor_posto * (s.minutos_atraso * 100 / s.total_horas_diarias + IFNULL(s.horas_acrescidas, 0)) / 100, 2, 'de_DE') AS perc_glosa_hora,
                       CASE {$post['calculo_totalizacao']} WHEN 2 THEN
                            FORMAT(s.valor_posto * (1 - (IFNULL(s.dias_faltas * 100.0 / s.total_dias_mensais + IFNULL(s.dias_acrescidos, 0), 0) + IFNULL(s.minutos_atraso * 100.0 / s.total_horas_diarias + IFNULL(s.horas_acrescidas, 0), 0)) / 100.0) + IFNULL(s.total_acrescido, 0), 2, 'de_DE')
                            ELSE 
                            FORMAT(s.valor_posto - (IFNULL(s.dias_faltas, 0) * s.valor_dia + IFNULL(s.minutos_atraso, 0) * s.valor_hora) + IFNULL(s.total_acrescido, 0), 2, 'de_DE') END AS valor_total,
                       s.dias_acrescidos,
                       s.horas_acrescidas,
                       s.total_acrescido,
                       s.id
                FROM (SELECT a.id,
                             c.nome,
                             d.dias_faltas,
                             TIME_FORMAT(SEC_TO_TIME(d.segundos_atraso), '%k:%i') AS horas_atraso,
                             d.segundos_atraso / 3600 AS minutos_atraso,
                             e.valor_posto, 
                             e.valor_dia, 
                             e.total_dias_mensais,
                             e.valor_hora,
                             e.total_horas_diarias,
                             SUM(a.dias_acrescidos) AS dias_acrescidos,
                             SUM(a.horas_acrescidas) AS horas_acrescidas,
                             SUM(a.total_acrescido) AS total_acrescido
                      FROM st_alocados a
                      INNER JOIN st_alocacoes b ON 
                                b.id = a.id_alocacao AND b.setor != 'EMTU- São Jose dos Campos'
                      INNER JOIN usuarios c ON 
                                c.id = a.id_usuario 
                      LEFT JOIN (SELECT d2.id_usuario,
                                        SUM(CASE WHEN d1.status IN ('FJ','FN','PD','PI') 
                                                 THEN d1.qtde_dias 
                                                 END) AS dias_faltas,
                                        SUM(CASE WHEN d1.status IN ('AJ','AN','SJ','SN') 
                                                 THEN TIME_TO_SEC(d1.hora_atraso) 
                                                 END) AS segundos_atraso
                                 FROM st_apontamentos d1
                                 INNER JOIN st_alocados d2 ON d2.id = d1.id_alocado
                                 INNER JOIN st_alocacoes d3 ON d3.id = d2.id_alocacao AND d3.setor != 'EMTU- São Jose dos Campos'
                                 WHERE d3.id IN ('$alocacao->id', '$alocacao->id_anterior') AND 
                                       d1.data BETWEEN '$alocacao->data_abertura' AND '$alocacao->data_fechamento'
                                 GROUP BY d2.id_usuario) d ON 
                                d.id_usuario = a.id_usuario
                      LEFT JOIN st_postos e ON 
                                e.id_usuario = a.id_usuario AND
                                e.data = (SELECT MAX(e1.data) 
                                          FROM st_postos e1
                                          WHERE e1.id_usuario = e.id_usuario AND 
                                                DATE_FORMAT(e1.data,'%Y-%m') <= DATE_FORMAT(b.data,'%Y-%m'))
                      WHERE b.id = '$alocacao->id' AND
                            (c.cargo = '{$busca['cargo']}' OR CHAR_LENGTH('{$busca['cargo']}') = 0) AND
                            (c.funcao = '{$busca['funcao']}' OR CHAR_LENGTH('{$busca['funcao']}') = 0)
                            GROUP BY a.id_usuario) s 
                ORDER BY s.nome ASC";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];

        $posto = 0;
        $total = 0;

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->dias_faltas,
                str_replace('.', ',', $row->perc_dias_faltas),
                $row->horas_atraso,
                str_replace('.', ',', $row->perc_horas_atraso),
                $row->valor_posto,
                $row->valor_dia,
                str_replace('.', ',', $post['calculo_totalizacao'] === '2' ? $row->perc_glosa_dia : $row->glosa_dia),
                $row->valor_hora,
                str_replace('.', ',', $post['calculo_totalizacao'] === '2' ? $row->perc_glosa_hora : $row->glosa_hora),
                $row->valor_posto ? $row->valor_total : '',
                $row->dias_acrescidos,
                $row->horas_acrescidas,
                $row->total_acrescido,
                $row->id,
            ];

            if ($row->valor_posto) {
                $posto += str_replace(['.', ','], ['', '.'], $row->valor_posto);
            }
            if ($row->valor_total) {
                $total += str_replace(['.', ','], ['', '.'], $row->valor_total);
            }
        }

        $output->total_posto = number_format($posto, 2, ',', '.');
        $output->total = number_format($total, 2, ',', '.');
        $output->total_percentual = str_replace('.', ',', round($total * 100 / max($posto, 1), 2));

        $output->data = $data;

        $this->load->library('Calendar');
        $diasSemana = $this->calendar->get_day_names('long');
        $semana = [];
        for ($i = 1; $i <= 7; $i++) {
            $semana[$i] = $diasSemana[date('w', mktime(0, 0, 0, (int)$busca['mes'], $i, (int)$busca['ano']))];
        }
        $output->calendar = [
            'mes' => $busca['mes'],
            'ano' => $busca['ano'],
            'mes_ano' => $this->calendar->get_month_name($busca['mes']) . ' ' . $busca['ano'],
            'qtde_dias' => date('t', mktime(0, 0, 0, $busca['mes'], 1, $busca['ano'])),
            'semana' => $semana,
            'mes_bloqueado' => boolval($alocacao->mes_bloqueado ?? 0),
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $data = $this->input->post();
        $id = $data['id'];
        unset($data['id']);
        if (empty($data['dias_acrescidos'])) {
            $data['dias_acrescidos'] = null;
        }
        if (empty($data['horas_acrescidas'])) {
            $data['horas_acrescidas'] = null;
        }
        if (empty($data['total_acrescido'])) {
            $data['total_acrescido'] = null;
        }
        $status = $this->db->update('st_alocados', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }
}
