<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento_eventos extends MY_Controller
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

    /**
     * @throws Exception
     */
    public function ajax_list()
    {
        $post = $this->input->post();
        parse_str($this->input->post('busca'), $busca);

        $alocacao = $this->getAlocacao($busca, $post['consolidado']);

        $sql = "SELECT s.nome,
                       s.bck_sub, 
                       IFNULL(s.total_saldo, '') AS total_saldo, 
                       SUM(s.total_faltas) AS total_faltas, 
                       TIME_FORMAT(SEC_TO_TIME(SUM(s.total_atrasos)), '%H:%i') AS total_atrasos, 
                       s.id,
                       s.id_alocacao, 
                       s.id_usuario_bck, 
                       s.id_bck, 
                       s.nome_bck, 
                       s.id_usuario_sub, 
                       s.id_sub, 
                       s.nome_sub, 
                       s.data_recesso, 
                       s.data_retorno, 
                       s.data_desligamento, 
                       s.id_usuario, 
                       s.data, 
                       s.tipo_bck 
                FROM (SELECT a.id, 
                             a.id_alocacao, 
                             b1.nome, 
                             IFNULL(a.nome_bck, a.nome_sub) AS bck_sub,
                             TIME_FORMAT(SEC_TO_TIME(SUM(TIME_TO_SEC(e.apontamento_saldo))), '%H:%i') AS total_saldo, 
                             SUM(CASE WHEN f.status IN ('FJ', 'FN', 'PD', 'PI') 
                                      THEN f.qtde_dias 
                                      END) AS total_faltas,
                             SUM(CASE WHEN f.status IN ('AJ', 'AN', 'SJ', 'SN') 
                                      THEN TIME_TO_SEC(f.hora_atraso) 
                                      END) AS total_atrasos,
                             a.id_usuario_bck, 
                             c1.id AS id_bck,
                             a.nome_bck, 
                             a.id_usuario_sub, 
                             d1.id AS id_sub, 
                             a.nome_sub, 
                             DATE_FORMAT(a.data_recesso, '%d/%m/%Y') AS data_recesso, 
                             DATE_FORMAT(a.data_retorno, '%d/%m/%Y') AS data_retorno,
                             DATE_FORMAT(a.data_desligamento, '%d/%m/%Y') AS data_desligamento, 
                             a.id_usuario, 
                             b.data,
                             a.tipo_bck
                      FROM st_alocados a
                      INNER JOIN st_alocacoes b ON 
                                 b.id = a.id_alocacao AND b.setor != 'EMTU- São Jose dos Campos'
                      INNER JOIN usuarios b1 ON b1.id = a.id_usuario
                      LEFT JOIN usuarios c ON c.id = a.id_usuario_bck
                      LEFT JOIN (SELECT x.id, x.id_usuario, y.depto, y.area, y.setor, y.data 
                                 FROM st_alocados x 
                                 INNER JOIN st_alocacoes y ON 
                                            y.id = x.id_alocacao AND y.setor != 'EMTU- São Jose dos Campos') c1 ON 
                                c1.id_usuario = c.id AND
                                c1.depto = b.depto AND 
                                c1.area = b.area AND 
                                c1.setor = 'Backup' AND 
                                DATE_FORMAT(c1.data, '%Y-%m') = DATE_FORMAT(b.data, '%Y-%m')
                      LEFT JOIN usuarios d ON d.id = a.id_usuario_sub
                      LEFT JOIN (SELECT x2.id, x2.id_usuario, y2.depto, y2.area, y2.setor, y2.data 
                                 FROM st_alocados x2 
                                 INNER JOIN st_alocacoes y2 ON 
                                            y2.id = x2.id_alocacao AND y2.setor != 'EMTU- São Jose dos Campos') d1 ON 
                                d1.id_usuario = d.id AND
                                d1.depto = b.depto AND 
                                d1.area = b.area AND 
                                d1.setor = b.setor AND 
                                DATE_FORMAT(d1.data, '%Y-%m') = DATE_FORMAT(b.data, '%Y-%m')
                      LEFT JOIN (SELECT e1.id, 
                                        e1.apontamento_saldo, 
                                        e2.id_usuario
                                 FROM st_apontamentos e1 
                                 INNER JOIN st_alocados e2 ON 
                                            e2.id = e1.id_alocado
                                 WHERE e1.data <= '$alocacao->data_fechamento') e ON 
                                e.id_usuario = a.id_usuario
                      LEFT JOIN (SELECT f1.id, 
                                        f1.id_alocado,
                                        f1.qtde_dias, 
                                        f1.hora_atraso,
                                        f1.status
                                 FROM st_apontamentos f1
                                 INNER JOIN st_alocados f2 ON 
                                            f2.id = f1.id_alocado
                                 WHERE f2.id_alocacao IN ('$alocacao->id', '$alocacao->id_anterior') AND 
                                       f1.data BETWEEN '$alocacao->data_abertura' AND '$alocacao->data_fechamento') f ON 
                                f.id_alocado = a.id AND
                                f.id = e.id    
                      WHERE b.id = '$alocacao->id' AND 
                            (a.cargo = '{$busca['cargo']}' OR CHAR_LENGTH('{$busca['cargo']}') = 0 ) AND
                            (a.funcao = '{$busca['funcao']}' OR CHAR_LENGTH('{$busca['funcao']}') = 0 ) AND 
                            a.nivel = 'P'
                      GROUP BY a.id
                      ORDER BY a.nome ASC) s
                GROUP BY s.id_usuario";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $this->load->library('Calendar');
        $diasSemana = $this->calendar->get_day_names('long');
        $semana = [];

        $arrDataAnterior = explode('-', $alocacao->data_abertura);
        $arrDataAtual = explode('-', $alocacao->data_fechamento);
        for ($i = 0; $i <= 6; $i++) {
            $semana[$i + 1] = $diasSemana[date('w', mktime(0, 0, 0, $arrDataAnterior[1], $arrDataAnterior[2] + $i, $arrDataAnterior[0]))];
        }

        $arrayDias = array_pad([], 32, null);
        unset($arrayDias[0]);

        $begin = new DateTime($alocacao->data_abertura);
        $end = new DateTime($alocacao->data_fechamento);
        $end = $end->modify('+1 day');

        $interval = new DateInterval('P1D');
        $daterange = new DatePeriod($begin, $interval, $end);
        $qtdeDias = 0;
        foreach ($daterange as $k => $date) {
            $qtdeDias++;
            if (strtotime($date->format('Y-m-d')) <= strtotime(date('Y-m-d'))) {
                $arrayDias[$k + 1] = $date->format('d');
            }
        }

        $output->calendar = [
            'dias' => $arrayDias,
            'mes_anterior' => $arrDataAnterior[1],
            'ano_anterior' => $arrDataAnterior[0],
            'mes_ano_anterior' => $this->calendar->get_month_name($arrDataAnterior[1]) . ' ' . $arrDataAnterior[0],
            'mes' => $arrDataAtual[1],
            'ano' => $arrDataAtual[0],
            'mes_ano' => $this->calendar->get_month_name($arrDataAtual[1]) . ' ' . $arrDataAtual[0],
            'qtde_dias' => $qtdeDias,
            'semana' => $semana,
            'mes_bloqueado' => boolval($alocacao->mes_bloqueado ?? 0),
        ];

        $qb = $this->db
            ->select(["e.id, a.id_usuario, DATE_FORMAT(e.data, '%d') AS dia"], false)
            ->select('e.qtde_dias, f.nome AS detalhe, e.observacoes, e.status, e.qtde_req, e.qtde_rev')
            ->select('e.id_usuario_alocado_bck, e.id_detalhe_evento AS id_detalhe, g.nome, g.nome')
            ->select(["DATE_FORMAT(e.hora_atraso, '%H:%i') AS hora_atraso"], false)
            ->select(["DATE_FORMAT(e.hora_entrada, '%H:%i') AS hora_entrada"], false)
            ->select(["DATE_FORMAT(e.hora_intervalo, '%H:%i') AS hora_intervalo"], false)
            ->select(["DATE_FORMAT(e.hora_retorno, '%H:%i') AS hora_retorno"], false)
            ->select(["DATE_FORMAT(e.hora_saida, '%H:%i') AS hora_saida"], false)
            ->select(["DATE_FORMAT(e.hora_glosa, '%H:%i') AS hora_glosa"], false)
            ->select(["DATE_FORMAT(e.apontamento_extra, '%H:%i') AS apontamento_extra"], false)
            ->select(["DATE_FORMAT(e.apontamento_desc, '%H:%i') AS apontamento_desc"], false)
            ->select(['TIME_TO_SEC(e.apontamento_saldo) AS apontamento_saldo'], false)
            ->join('st_alocados a', 'a.id = e.id_alocado')
            ->join('st_detalhes_eventos f', 'f.id = e.id_detalhe_evento', 'left')
            ->join('usuarios g', 'g.id = e.id_usuario_alocado_bck', 'left');
        if ($alocacao->id_anterior) {
            $qb->where_in('a.id_alocacao', [$alocacao->id_anterior, $alocacao->id]);
        } else {
            $qb->where('a.id_alocacao', $alocacao->id);
        }
        $eventos = $qb
            ->where_in('a.id_usuario', array_column($output->data, 'id_usuario') + [0])
            ->where("e.data BETWEEN '$alocacao->data_abertura' AND '$alocacao->data_fechamento'")
            ->get('st_apontamentos e')
            ->result();

        $apontamentos = [];

        foreach ($eventos as $evento) {
            $apontamentos[$evento->id_usuario][$evento->dia] = [
                $evento->id . '',
                $evento->qtde_dias . '',
                $evento->hora_atraso . '',
                $evento->hora_entrada . '',
                $evento->hora_intervalo . '',
                $evento->hora_retorno . '',
                $evento->hora_saida . '',
                $evento->detalhe . '',
                $evento->observacoes . '',
                $evento->status . '',
                $evento->id_usuario_alocado_bck . '',
                $evento->id_usuario_alocado_bck . '',
                $evento->hora_glosa . '',
                $evento->id_detalhe . '',
                $evento->nome . '',
                $evento->nome . '',
                $evento->apontamento_extra . '',
                $evento->apontamento_desc . '',
                $evento->apontamento_saldo . '',
                $evento->qtde_req . '',
                $evento->qtde_rev . '',
            ];
        }

        $data = [];

        $sqlFeriados = $this->db
            ->select('DAY(a.data) AS dia', false)
            ->select('IF(CAST(a.qtde_pagamentos AS SIGNED INT) != SUM(IFNULL(d.qtde_req, 0) + IFNULL(d.qtde_rev, 0)), 1, NULL) AS pagamento_diferente', false)
            ->join('st_alocacoes b', 'b.id = a.id_alocacao')
            ->join('st_alocados c', 'c.id_alocacao = b.id', 'left')
            ->join('st_apontamentos d', 'd.id_alocado = c.id AND d.data = a.data', 'left')
            ->where_in('a.id_alocacao', [$alocacao->id_anterior, $alocacao->id])
            ->where("a.data BETWEEN '$alocacao->data_abertura' AND '$alocacao->data_fechamento'")
            ->group_by('a.id')
            ->get('st_alocacoes_feriados a')
            ->result_array();
        $feriados = array_column($sqlFeriados, 'pagamento_diferente', 'dia');

        foreach ($output->data as $row) {
            $cols = [
                [
                    $row->id,
                    $row->nome,
                    $row->data_recesso,
                    $row->data_retorno,
                    $row->id_usuario_bck,
                    $row->tipo_bck,
                    $row->nome_bck,
                    $row->id_bck,
                ], [
                    $row->id,
                    $row->nome_sub,
                    $row->data_desligamento,
                    $row->id_usuario_sub,
                    $row->id_sub,
                ],
            ];

            $cols[] = $row->total_saldo;

            for ($i = 1; $i <= 31; $i++) {
                if (empty($arrayDias[$i])) {
                    $cols[] = [];
                    continue;
                }
                $cols[] = $apontamentos[$row->id_usuario][$arrayDias[$i]] ?? [''];
            }

            $cols[] = $row->total_faltas;
            $cols[] = $row->total_atrasos;

            $data[] = $cols;
        }

        $output->data = $data;
        $output->feriado_pagto_diferente = $feriados;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editar_feriado()
    {
        parse_str($this->input->post('busca'), $busca);

        $alocacao = $this->db
            ->select('id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $busca['depto'])
            ->where('area', $busca['area'])
            ->where('setor', $busca['setor'])
            ->where('YEAR(data)', $busca['ano'])
            ->where('MONTH(data)', $busca['mes'])
            ->get('st_alocacoes')
            ->row();

        if (empty($alocacao)) {
            exit(json_encode(['erro' => 'Alocação do mês não encontrada.']));
        }

        $data = $this->db
            ->where('id_alocacao', $alocacao->id)
            ->where('data', $this->input->post('dia'))
            ->get('st_alocacoes_feriados')
            ->row_array();

        if (empty($data)) {
            $data['id_alocacao'] = $alocacao->id;
            $data['data'] = $this->input->post('dia');
        }

        $alocados = $this->db
            ->select('SUM(IFNULL(b.qtde_req, 0) + IFNULL(b.qtde_rev, 0)) as total_pagamentos')
            ->join('st_apontamentos b', 'b.id_alocado = a.id')
            ->where('a.id_alocacao', $alocacao->id)
            ->where('b.data', $this->input->post('dia'))
            ->get('st_alocados a')
            ->row();

        $data['total_pagamentos'] = $alocados->total_pagamentos ?? 0;

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_feriado()
    {
        $data = $this->input->post();
        if (strlen($data['status']) == 0) {
            $data['status'] = null;
        }
        if (strlen($data['qtde_retornos']) == 0) {
            $data['qtde_retornos'] = null;
        }

        $id = $data['id'];
        unset($data['id']);
        unset($data['total_pagamentos']);

        $this->db->trans_start();

        if ($id) {
            $this->db->update('st_alocacoes_feriados', $data, ['id' => $id]);

            if ($data['status']) {
                $apontamentos = $this->db
                    ->select(["a.id AS id_alocado, '{$data['data']}' AS data, '{$data['status']}' AS status"], false)
                    ->join('st_alocacoes b', 'b.id = a.id_alocacao')
                    ->join('st_alocacoes_feriados c', 'c.id_alocacao = b.id')
                    ->join('st_apontamentos d', "d.id_alocado = a.id AND d.data = '{$data['data']}'")
                    ->where('c.id', $id)
                    ->where('b.setor !=', 'EMTU- São Jose dos Campos')
                    ->where('d.status', null)
                    ->group_by('a.id')
                    ->get('st_alocados a')
                    ->result_array();
            }
        } else {
            $this->db->insert('st_alocacoes_feriados', $data);
            $id = $this->db->insert_id();

            if ($data['status']) {
                $apontamentos = $this->db
                    ->select(["a.id AS id_alocado, '{$data['data']}' AS data, '{$data['status']}' AS status"], false)
                    ->join('st_alocacoes b', 'b.id = a.id_alocacao')
                    ->join('st_alocacoes_feriados c', 'c.id_alocacao = b.id')
                    ->join('st_apontamentos d', "d.id_alocado = a.id AND d.data = '{$data['data']}'", 'left')
                    ->where('c.id', $id)
                    ->where('b.setor !=', 'EMTU- São Jose dos Campos')
                    ->where('d.status', null)
                    ->group_by('a.id')
                    ->get('st_alocados a')
                    ->result_array();
            }
        }

        if (!empty($apontamentos) and $data['status']) {
            $this->db->insert_batch('st_apontamentos', $apontamentos);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível salvar os eventos do dia.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function limpar_feriado()
    {
        $this->db->trans_start();

        $apontamento = $this->db
            ->select('a.id')
            ->join('st_alocados b', 'b.id = a.id_alocado')
            ->join('st_alocacoes c', 'c.id = b.id_alocacao')
            ->join('st_alocacoes_feriados d', 'd.id_alocacao = c.id AND d.data = a.data AND d.status = a.status')
            ->where('d.id', $this->input->post('id'))
            ->where('c.setor !=', 'EMTU- São Jose dos Campos')
            ->get('st_apontamentos a')
            ->result();

        $apontamentos = array_column($apontamento, 'id');

        $this->db
            ->where_in('id', $apontamentos)
            ->delete('st_apontamentos');

        $this->db->delete('st_alocacoes_feriados', ['id' => $this->input->post('id')]);

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível limpar os eventos do dia.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_ferias()
    {
        $data = $this->input->post();
        if ($data['data_recesso'] xor $data['data_retorno']) {
            exit('O período de férias está incompleto');
        }

        if ($data['data_recesso']) {
            $data['data_recesso'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_recesso'])));
        } else {
            $data['data_recesso'] = null;
        }
        if ($data['data_retorno']) {
            $data['data_retorno'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_retorno'])));

            $dataInicio = date_create($data['data_recesso']);
            $dataRetorno = date_create($data['data_retorno']);
            $tempoFerias = date_diff($dataInicio, $dataRetorno);

            if ($dataInicio > $dataRetorno) {
                exit('A data de retorno de férias deve ser maior que a data de início de férias');
            } elseif ($tempoFerias->format('a') > 30) {
                exit('O tempo máximo de férias deve ser de 30 dias');
            }
        } else {
            $data['data_retorno'] = null;
        }
        if (empty($data['id_usuario_bck'])) {
            $data['id_usuario_bck'] = null;
        }

        if (empty($data['tipo_bck']) and empty($data['data_recesso']) and empty($data['data_retorno'])) {
            $data['tipo_bck'] = null;
        }

        $alocado = $this->db
            ->select('a.*, b.id_empresa, b.data, b.depto, b.area', false)
            ->join('st_alocacoes b', 'b.id = a.id_alocacao')
            ->where('b.setor !=', 'EMTU- São Jose dos Campos')
            ->get_where('st_alocados a', ['a.id' => $data['id']])
            ->row();

        $this->db->update('st_alocados', $data, ['id' => $data['id']]);

        $update = "UPDATE st_alocados 
                   SET data_recesso = '{$data['data_recesso']}', data_retorno = '{$data['data_retorno'] }' 
                   WHERE id_alocacao != $alocado->id_alocacao AND 
                         id_usuario = $alocado->id_usuario AND
                        (DATE_FORMAT(data_recesso, '%Y-%m') = DATE_FORMAT('{$data['data_recesso']}', '%Y-%m') OR 
                         DATE_FORMAT(data_retorno, '%Y-%m') = DATE_FORMAT('{$data['data_retorno']}', '%Y-%m'))";
        $this->db->query($update);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_substituto()
    {
        $data = $this->input->post();

        if ($data['data_desligamento']) {
            $data['data_desligamento'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_desligamento'])));

            $row = $this->db
                ->select("DATE_FORMAT(b.data, '%Y%m') as data", false)
                ->join('st_alocacoes b', 'b.id = a.id_alocacao')
                ->where('b.setor !=', 'EMTU- São Jose dos Campos')
                ->get_where('st_alocados a', ['a.id' => $data['id']])
                ->row();

            if ($row->data != date('Ym', strtotime(str_replace('/', '-', $data['data_desligamento'])))) {
                exit('A data de início deve pertencer ao mês e ano correspondentes');
            }
        } else {
            $data['data_desligamento'] = null;
        }
        if (empty($data['id_usuario_sub'])) {
            $data['id_usuario_sub'] = null;
        }

        $alocado = $this->db
            ->select('a.*, b.id_empresa, b.data, b.depto, b.area, b.setor', false)
            ->join('st_alocacoes b', 'b.id = a.id_alocacao')
            ->where('b.setor !=', 'EMTU- São Jose dos Campos')
            ->get_where('st_alocados a', ['a.id' => $data['id']])
            ->row();

        $this->db->update('st_alocados', $data, ['id' => $data['id']]);

        $update = "UPDATE st_alocados 
                   SET data_desligamento = '{$data['data_desligamento']}'
                   WHERE id_alocacao != $alocado->id_alocacao AND 
                         id_usuario = $alocado->id_usuario AND
                         DATE_FORMAT(data_desligamento, '%Y-%m') = DATE_FORMAT('$alocado->data_desligamento', '%Y-%m')";
        $this->db->query($update);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $detalhes = $this->db
            ->select('id, codigo, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('codigo', 'asc')
            ->get('st_detalhes_eventos')
            ->result();

        $data = ['' => 'selecione...'];
        foreach ($detalhes as $detalhe) {
            $data[$detalhe->id] = $detalhe->codigo . ' - ' . $detalhe->nome;
        }

        echo form_dropdown('detalhes', $data, '', 'class="form-control"');
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $data = $this->input->post();
        if (empty($data['id_alocado'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Colaborador não encontrado']));
        }

        $data['data'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data'])));
        if (!empty($data['hora_entrada'])) {
            $data['hora_entrada'] = date('Y-m-d H:i', strtotime(str_replace('/', '-', $data['data']) . ' ' . $data['hora_entrada']));
        } else {
            $data['hora_entrada'] = null;
        }
        if (!empty($data['hora_intervalo'])) {
            $data['hora_intervalo'] = date('Y-m-d H:i', strtotime(str_replace('/', '-', $data['data']) . ' ' . $data['hora_intervalo']));
        } else {
            $data['hora_intervalo'] = null;
        }
        if (!empty($data['hora_retorno'])) {
            $data['hora_retorno'] = date('Y-m-d H:i', strtotime(str_replace('/', '-', $data['data']) . ' ' . $data['hora_retorno']));
        } else {
            $data['hora_retorno'] = null;
        }
        if (!empty($data['hora_saida'])) {
            $data['hora_saida'] = date('Y-m-d H:i', strtotime(str_replace('/', '-', $data['data']) . ' ' . $data['hora_saida']));
        } else {
            $data['hora_saida'] = null;
        }
        if (!empty($data['hora_atraso'])) {
            $data['hora_atraso'] = date('H:i', strtotime($data['hora_atraso']));
        } else {
            $data['hora_atraso'] = null;
        }
        if (!empty($data['apontamento_extra'])) {
            $data['apontamento_extra'] = date('H:i', strtotime($data['apontamento_extra']));
        } else {
            $data['apontamento_extra'] = null;
        }
        if (!empty($data['apontamento_desc'])) {
            $data['apontamento_desc'] = date('H:i', strtotime($data['apontamento_desc']));
        } else {
            $data['apontamento_desc'] = null;
        }
        if ($data['apontamento_extra'] === null and $data['apontamento_desc'] === null) {
            $data['apontamento_saldo'] = null;
        } else {
            $sqlSaldo = "SELECT TIMEDIFF(IFNULL('{$data['apontamento_extra']}', 0), IFNULL('{$data['apontamento_desc']}', 0)) AS saldo";
            $data['apontamento_saldo'] = $this->db->query($sqlSaldo)->row()->saldo ?? null;
        }
        if (!empty($data['hora_glosa'])) {
            $data['hora_glosa'] = date('H:i', strtotime($data['hora_glosa']));
        } else {
            $data['hora_glosa'] = null;
        }
        if (!empty($data['qtde_dias'])) {
            $data['qtde_dias'] = in_array($data['status'], ['FJ', 'FN', 'PD', 'PI']) ? max($data['qtde_dias'], 0) : null;
        } else {
            $data['qtde_dias'] = null;
        }

        if (empty($data['id_detalhe_evento'])) {
            $data['id_detalhe_evento'] = null;
        }
        if (empty($data['id_usuario_alocado_bck'])) {
            $data['id_usuario_alocado_bck'] = null;
        }
        if (empty($data['observacoes'])) {
            $data['observacoes'] = null;
        } else {
            $data['observacoes'] = str_replace([chr(9), chr(10), chr(13)], ['\t', '\n', '\r'], $data['observacoes']);
        }

        if ($data['id']) {
            $rowSaldo = $this->db
                ->select('IFNULL(apontamento_saldo, 0) AS apontamento_saldo', false)
                ->get_where('st_apontamentos', ['id' => $data['id']])
                ->row();

            $saldoOld = $rowSaldo->apontamento_saldo ?? 0;

            $status = $this->db->update('st_apontamentos', $data, ['id' => $data['id']]);
            $id = $data['id'];
        } else {
            $saldoOld = 0;
            unset($data['id']);
            $status = $this->db->insert('st_apontamentos', $data);
            $id = $this->db->insert_id();
        }

        if ($status !== false) {
            $sql = "SELECT c.id,
                           CASE WHEN a.apontamento_saldo IS NOT NULL 
                                     OR c.saldo_apontamentos IS NOT NULL 
                                     OR '$saldoOld' > 0
                                THEN ADDTIME(SUBTIME(IFNULL(c.saldo_apontamentos, 0), '$saldoOld'), IFNULL(a.apontamento_saldo, 0))
                                ELSE c.saldo_apontamentos END AS saldo
                FROM st_apontamentos a
                INNER JOIN st_alocados b
                           ON b.id = a.id_alocado
                INNER JOIN usuarios c
                           ON c.id = b.id_usuario
                WHERE a.id = '$id'";
            $row = $this->db->query($sql)->row();

            $data2 = ['saldo_apontamentos' => $row->saldo];
            $status = $this->db->update('usuarios', $data2, ['id' => $row->id]);
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $id = $this->input->post('id');

        $sql = "SELECT c.id,
                       CASE WHEN a.apontamento_saldo IS NOT NULL OR c.saldo_apontamentos IS NOT NULL
                            THEN SUBTIME(IFNULL(c.saldo_apontamentos, 0), IFNULL(a.apontamento_saldo, 0))
                            ELSE c.saldo_apontamentos END AS saldo
                FROM st_apontamentos a
                INNER JOIN st_alocados b
                           ON b.id = a.id_alocado
                INNER JOIN usuarios c
                           ON c.id = b.id_usuario
                WHERE a.id = '$id'";
        $row = $this->db->query($sql)->row();

        $data = ['saldo_apontamentos' => $row->saldo];
        $status = $this->db->update('usuarios', $data, ['id' => $row->id]);

        if ($status !== false) {
            $status = $this->db->delete('st_apontamentos', ['id' => $id]);
        }

        echo json_encode(['status' => $status !== false]);
    }
}
