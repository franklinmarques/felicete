<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento_emtu extends MY_Controller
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
        parse_str($this->input->post('busca'), $busca);

        $output = $this->montarEMTU($busca, $this->input->post('consolidado'));

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    /**
     * @throws Exception
     */
    private function montarEMTU(array $busca, ?bool $consolidado = false)
    {
        $alocacao = $this->getAlocacao($busca, $consolidado);

        $sql = "SELECT s.*
                FROM (SELECT a.id_usuario, c.nome, 'qtde_req' AS tipo, 'Req.' AS nome_tipo
                      FROM st_alocados a 
                      INNER JOIN st_alocacoes b ON b.id = a.id_alocacao AND b.setor != 'EMTU- São Jose dos Campos'
                      INNER JOIN usuarios c ON c.id = a.id_usuario
                      WHERE c.status IN (1, 3) AND 
                            b.id IN ('$alocacao->id', '$alocacao->id_anterior') AND 
                            b.area = 'EMTU' AND 
                            b.setor LIKE '%Passe Escolar%' AND
                            (a.cargo = '{$busca['cargo']}' OR CHAR_LENGTH('{$busca['cargo']}') = 0) AND 
                            (a.funcao = '{$busca['funcao']}' OR CHAR_LENGTH('{$busca['funcao']}') = 0)
                      GROUP BY a.id_usuario 
                      UNION
                      SELECT a2.id_usuario, c2.nome, 'qtde_rev' AS tipo, 'Rev.' AS nome_tipo
                      FROM st_alocados a2
                      INNER JOIN st_alocacoes b2 ON b2.id = a2.id_alocacao AND b2.setor != 'EMTU- São Jose dos Campos'
                      INNER JOIN usuarios c2 ON c2.id = a2.id_usuario
                      WHERE c2.status IN (1, 3) AND 
                            b2.id IN ('$alocacao->id', '$alocacao->id_anterior') AND 
                            b2.area = 'EMTU' AND 
                            b2.setor LIKE '%Passe Escolar%' AND
                            (a2.cargo = '{$busca['cargo']}' OR CHAR_LENGTH('{$busca['cargo']}') = 0) AND 
                            (a2.funcao = '{$busca['funcao']}' OR CHAR_LENGTH('{$busca['funcao']}') = 0)
                      GROUP BY a2.id_usuario) s
                GROUP BY s.id_usuario, s.tipo 
                ORDER BY s.id_usuario ASC, s.tipo ASC";

        $this->load->library('dataTables', ['search' => ['nome']]);

        $output = $this->datatables->query($sql);

        $rowsApontamentos = $this->db
            ->select("b.id_usuario, DATE_FORMAT(a.data, '%d') AS dia, SUM(a.qtde_req) AS qtde_req, SUM(a.qtde_rev) AS qtde_rev", false)
            ->join('st_alocados b', 'b.id = a.id_alocado')
            ->join('st_alocacoes c', 'c.id = b.id_alocacao')
            ->where_in('c.id', [$alocacao->id, $alocacao->id_anterior ?? 0])
            ->where("a.data BETWEEN '$alocacao->data_abertura' AND '$alocacao->data_fechamento'")
            ->where('c.setor !=', 'EMTU- São Jose dos Campos')
            ->group_by(['b.id', 'a.data'])
            ->get('st_apontamentos a')
            ->result();

        $eventos = [];

        foreach ($rowsApontamentos as $rowApontamento) {
            $eventos[$rowApontamento->id_usuario][$rowApontamento->dia] = [
                'qtde_req' => $rowApontamento->qtde_req,
                'qtde_rev' => $rowApontamento->qtde_rev,
            ];
        }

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

        $data = [];

        $qtdeDados = null;

        foreach ($output->data as $row) {
            $cols = [
                $row->nome,
                $row->nome_tipo,
            ];

            $total = null;
            foreach ($arrayDias as $dia) {
                $evento = $eventos[$row->id_usuario][$dia][$row->tipo] ?? null;
                $cols[] = $evento;
                $total += $evento;
            }

            $cols[] = $total;
            $data[] = $cols;

            $qtdeDados += $total;
        }

        $output->data = $data;

        $output->calendar = [
            'dias' => $arrayDias,
            'mes_anterior' => $arrDataAnterior[1],
            'ano_anterior' => $arrDataAnterior[0],
            'mes_ano_anterior' => $this->calendar->get_month_name($arrDataAnterior[1]) . ' ' . $arrDataAnterior[0],
            'mes' => $arrDataAtual[1],
            'ano' => $arrDataAtual[0],
            'mes_ano' => $this->calendar->get_month_name($arrDataAtual[1]) . ' ' . $arrDataAtual[0],
            'qtde_dias' => $qtdeDias,
            'qtde_dados' => $qtdeDados,
            'semana' => $semana,
            'mes_bloqueado' => boolval($alocacao->mes_bloqueado ?? 0),
        ];

        return $output;
    }

    //--------------------------------------------------------------------

    /**
     * @throws Exception
     */
    public function ajax_list_producao()
    {
        parse_str($this->input->post('busca'), $busca);

        $output = $this->montarProducaoEMTU($busca, $this->input->post('consolidado'));

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    /**
     * @throws Exception
     */
    private function montarProducaoEMTU(array $busca, ?bool $consolidado = false): array
    {
        $alocacao = $this->getAlocacao($busca, $consolidado);

        $fatorDivisor = max((int)$this->input->get_post('fator_divisor'), 1);

        $feriados = [
            'qtde_novos_processos' => ['Qtde. processos novos'],
            'qtde_analistas' => ['Qtde. analistas'],
            'qtde_pagamentos' => ['Pagamentos gerados para a ANGEL'],
            'qtde_processos_analisados' => ['Qtde. processos analisados'],
            'qtde_linhas_analisadas' => ['Qtde. linhas analisadas'],
            'qtde_retornos' => ['Qtde. retornos'],
            'total_analisados' => ['Total analisados'],
            'qtde_colaboradores_estimada' => ['Qtde. estimada de colaboradores'],
        ];

        $order = $this->input->post('order')[0]['dir'] ?? '';
        if ($order === 'desc') {
            $feriados = array_reverse($feriados);
        }

        $rows = $this->db
            ->select("*, DATE_FORMAT(data, '%d') AS dia", false)
            ->where_in('id_alocacao', [$alocacao->id, $alocacao->id_anterior ?? 0])
            ->where("data BETWEEN '$alocacao->data_abertura' AND '$alocacao->data_fechamento'")
            ->get('st_alocacoes_feriados')
            ->result();

        foreach ($rows as $row) {
            $feriados['qtde_novos_processos'][$row->dia] = $row->qtde_novos_processos;
            $feriados['qtde_analistas'][$row->dia] = $row->qtde_analistas;
            $feriados['qtde_pagamentos'][$row->dia] = $row->qtde_pagamentos;
            $feriados['qtde_processos_analisados'][$row->dia] = $row->qtde_processos_analisados;
            $feriados['qtde_linhas_analisadas'][$row->dia] = $row->qtde_linhas_analisadas;
            $feriados['qtde_retornos'][$row->dia] = $row->qtde_retornos;
            $feriados['total_analisados'][$row->dia] = $row->qtde_processos_analisados + $row->qtde_linhas_analisadas + $row->qtde_retornos;
            $feriados['qtde_colaboradores_estimada'][$row->dia] = round($feriados['total_analisados'][$row->dia] / $fatorDivisor);
        }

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

        $data = [];

        foreach ($feriados as $feriado) {
            $cols = [$feriado[0]];

            $total = null;
            foreach ($arrayDias as $dia) {
                $evento = $feriado[$dia] ?? null;
                $cols[] = $evento;
                $total += $evento;
            }

            $cols[] = $total;
            $data[] = $cols;
        }

        $count = $order === 'desc' ? 0 : count($data) - 1;
        foreach ($data[$count] as &$row2) {
            $row2 = '<strong>' . $row2 . '</strong>';
        }

        $mediaColaboradores = array_filter($feriados['qtde_colaboradores_estimada']);
        unset($mediaColaboradores[0]);
        if (empty($mediaColaboradores)) {
            $mediaColaboradores = [''];
        }
        $calculoFatorDivisor = [
            'base' => $fatorDivisor,
            'min' => min($mediaColaboradores),
            'avg' => round(array_sum($mediaColaboradores) / count($mediaColaboradores)),
            'max' => max($mediaColaboradores),
        ];

        return [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
            'fator_divisor' => $calculoFatorDivisor,
            'calendar' => [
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
            ],
            'data' => $data,
        ];
    }

    //--------------------------------------------------------------------

    public function ajax_list_relatorio_gestao()
    {
        parse_str($this->input->post('busca'), $busca);

        $output = $this->montarRelatorioDeGestaoEMTU($busca);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    private function montarRelatorioDeGestaoEMTU(array $busca)
    {
        $setores = $this->db
            ->select('a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('c.nome', $busca['depto'])
            ->where('b.nome', 'EMTU')
            ->like('a.nome', 'Passe Escolar', 'both')
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result_array();

        $alocacoes = $this->db
            ->select('id, setor', false)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $busca['depto'])
            ->where('area', 'EMTU')
            ->where('setor !=', 'EMTU- São Jose dos Campos')
            ->like('setor', 'Passe Escolar', 'both')
            ->order_by('setor', 'asc')
            ->get('st_alocacoes')
            ->result_array();

        $idAlocacoes = array_column($alocacoes, 'id');
        $unidades = array_column($setores, 'nome', 'nome');


        $unidade = $this->input->post_get('unidade');
        $mesAnoInicio = $this->input->post_get('mes_ano_inicio');
        $mesAnoTermino = $this->input->post_get('mes_ano_termino');

        $anoMesInicio = date('Y-m-d', strtotime(preg_replace('/^(\d+)\/(\d+)*/', '$2-$1-01', $mesAnoInicio)));
        $anoMesTermino = date('Y-m-t', strtotime(preg_replace('/^(\d+)\/(\d+)*/', '$2-$1-01', $mesAnoTermino)));

        $qb = $this->db
            ->select("CONCAT(a.ano, '.', a.mes) AS ano_mes", false)
            ->select('a.qtde_dados, a.qtde_dias_uteis, a.qtde_digitadores, a.valor_receita')
            ->select('a.valor_custo_fixo, a.valor_custo_variavel, a.valor_custo_total')
            ->select('a.valor_resultado, a.resultado_percentual, a.ano, a.mes')
            ->join('st_alocacoes b', 'b.id = a.id_alocacao')
            ->where('b.setor !=', 'EMTU- São Jose dos Campos')
            ->where_in('b.id', $idAlocacoes + [0]);
        if (strlen($unidade) > 0) {
            $qb->where('a.unidade', $unidade);
        }
        if (strlen($mesAnoInicio) > 0) {
            $qb->where("(b.data >= '$anoMesInicio')")
                ->where("STR_TO_DATE(CONCAT(a.ano, '-', a.mes, '-01'), '%Y-%m-%d') >= '$anoMesInicio'");
        }
        if (strlen($mesAnoTermino) > 0) {
            $qb->where("(b.data <= '$anoMesTermino')")
                ->where("LAST_DAY(STR_TO_DATE(CONCAT(a.ano, '-', a.mes, '-01'), '%Y-%m-%d')) <= '$anoMesTermino'");
        }
        $query = $qb
            ->order_by('b.data', 'asc')
            ->get('st_fechamentos_mensais_emtu a');

        $this->load->library('dataTables', ['search' => ['nome']]);

        $output = $this->datatables->generate($query);

        $this->load->library('calendar', ['month_type' => 'short']);

        $data = [];
        $total = [
            'qtde_dados' => 0,
            'receita' => 0,
            'custo_fixo' => 0,
            'custo_extra' => 0,
            'custo_total' => 0,
            'superavit_deficit' => 0,
        ];
        foreach ($output->data as $row) {
            $data[] = [
                $this->calendar->get_month_name($row->mes) . '/' . $row->ano,
                $row->qtde_dados,
                $row->qtde_dias_uteis,
                $row->qtde_digitadores,
                number_format($row->valor_receita, 2, ',', '.'),
                number_format($row->valor_custo_fixo, 2, ',', '.'),
                number_format($row->valor_custo_variavel, 2, ',', '.'),
                number_format($row->valor_custo_total, 2, ',', '.'),
                number_format($row->valor_resultado, 2, ',', '.'),
                str_replace('.', ',', $row->resultado_percentual),
            ];
            $total['qtde_dados'] += $row->qtde_dados;
            $total['receita'] += $row->valor_receita;
            $total['custo_fixo'] += $row->valor_custo_fixo;
            $total['custo_extra'] += $row->valor_custo_variavel;
            $total['custo_total'] += $row->valor_custo_total;
            $total['superavit_deficit'] += $row->valor_resultado;
        }

        $total['desconto'] = number_format($total['superavit_deficit'] * 100 / $total['receita'], 1, ',', '') . '%';
        $total['receita'] = 'R$ ' . number_format($total['receita'], 2, ',', '.');
        $total['custo_fixo'] = 'R$ ' . number_format($total['custo_fixo'], 2, ',', '.');
        $total['custo_extra'] = 'R$ ' . number_format($total['custo_extra'], 2, ',', '.');
        $total['custo_total'] = 'R$ ' . number_format($total['custo_total'], 2, ',', '.');
        $total['superavit_deficit'] = 'R$ ' . number_format($total['superavit_deficit'], 2, ',', '.');

        $output->data = $data;
        $output->total = $total;
        $output->unidades = form_dropdown('', ['' => 'Todas'] + $unidades, $unidade);

        return $output;
    }

    //--------------------------------------------------------------------

    /**
     * @throws Exception
     */
    public function imprimir_medicao_consolidada()
    {
        $busca = $this->input->get();
        unset($busca['consolidado']);

        $output = $this->montarEMTU($busca, $this->input->get('consolidado'));

        $mesAno = $output->calendar['mes_ano'];

        $data = [
            'data' => $output->data,
            'empresa' => $this->db
                ->select('foto, foto_descricao')
                ->where('id', $this->session->userdata('empresa'))
                ->get('usuarios')
                ->row(),
            'mes_ano' => str_replace(' ', ' DE ', $mesAno),
            'dias' => $output->calendar['dias'],
            'is_pdf' => true,
        ];

        unset($output);

        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '#medicao_consolidada { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#medicao_consolidada thead th { font-size: 12px; padding: 4px; background-color: #DFF0D8; border: 1px solid #444; } ';
        $stylesheet .= '#medicao_consolidada thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#medicao_consolidada tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $this->m_pdf->pdf->setTopMargin(38);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('st/medicao_consolidada', $data, true));

        $this->m_pdf->pdf->Output('Serviços Terceirizados - Relatório de Medição Consolidada - ' . lcfirst($mesAno) . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    /**
     * @throws Exception
     */
    public function imprimir_relatorio_producao()
    {
        $busca = $this->input->get();
        unset($busca['consolidado']);

        $output = $this->montarProducaoEMTU($busca, $this->input->get('consolidado'));

        $mesAno = $output['calendar']['mes_ano'];

        $data = [
            'data' => $output['data'],
            'fator_divisor' => $output['fator_divisor'],
            'empresa' => $this->db
                ->select('foto, foto_descricao')
                ->where('id', $this->session->userdata('empresa'))
                ->get('usuarios')
                ->row(),
            'mes_ano' => str_replace(' ', ' DE ', $mesAno),
            'dias' => $output['calendar']['dias'],
            'is_pdf' => true,
        ];

        unset($output);

        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '#relatorio_producao { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#relatorio_producao thead th { font-size: 12px; padding: 4px; background-color: #DFF0D8; border: 1px solid #444; } ';
        $stylesheet .= '#relatorio_producao thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#relatorio_producao tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $this->m_pdf->pdf->setTopMargin(38);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('st/relatorio_producao', $data, true));

        $this->m_pdf->pdf->Output('Serviços Terceirizados - Relatório de Produção - ' . lcfirst($mesAno) . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function imprimir_relatorio_gestao()
    {
        $busca = $this->input->get();
        unset($busca['consolidado']);

        $output = $this->montarRelatorioDeGestaoEMTU($busca);

        $mesAno = $this->calendar->get_month_name($busca['mes']) . '/' . $busca['ano'];

        $data = [
            'data' => $output->data,
            'total' => $output->total,
            'unidade' => $this->input->get('unidade'),
            'mes_ano_inicio' => $this->input->get('mes_ano_inicio'),
            'mes_ano_termino' => $this->input->get('mes_ano_termino'),
            'empresa' => $this->db
                ->select('foto, foto_descricao')
                ->where('id', $this->session->userdata('empresa'))
                ->get('usuarios')
                ->row(),
            'mes_ano' => str_replace(' ', ' DE ', $mesAno),
            'is_pdf' => true,
        ];

        unset($output);

        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '#relatorio_producao { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#relatorio_producao thead th { font-size: 12px; padding: 4px; background-color: #DFF0D8; border: 1px solid #444; } ';
        $stylesheet .= '#relatorio_producao thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#relatorio_producao tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $this->m_pdf->pdf->setTopMargin(38);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('st/relatorio_gestao', $data, true));

        $this->m_pdf->pdf->Output('Serviços Terceirizados - Relatório de Gestão - ' . lcfirst($mesAno) . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    /**
     * @throws Exception
     */
    public function editar_fechamento_mensal()
    {
        $alocacao = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $this->input->post('depto'))
            ->where('area', $this->input->post('area'))
            ->where('setor', $this->input->post('setor'))
            ->where('MONTH(data)', $this->input->post('mes'))
            ->where('YEAR(data)', $this->input->post('ano'))
            ->where('setor !=', 'EMTU- São Jose dos Campos')
            ->get('st_alocacoes')
            ->row();

        if (empty($alocacao)) {
            exit(json_encode(['erro' => 'Alocação mensal não encontrada.']));
        }

        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');

        $data = $this->db
            ->where('id_alocacao', $alocacao->id)
            ->where('mes', $mes)
            ->where('ano', $ano)
            ->get('st_fechamentos_mensais_emtu')
            ->row();

        if (empty($data)) {
            $anoMes = $ano . '.' . $mes;
            $output = $this->montarEMTU($this->input->post(), true);

            $contrato = $this->db
                ->select("(SELECT MAX(c.valor_indice) FROM st_contratos_reajustes c WHERE c.id_contrato = a.id AND DATE_FORMAT(c.data_reajuste, '%Y.%m') <= '$anoMes' ORDER BY c.data_reajuste DESC) AS valor_indice", false)
                ->join('st_contratos_unidades b', 'b.id_contrato = a.id')
                ->join('usuarios c', 'c.id = a.id_usuario', 'left')
                ->where('a.id_empresa', $this->session->userdata('empresa'))
                ->where('a.depto', $this->input->post('depto'))
                ->where('a.area', $this->input->post('area'))
                ->where('b.setor', $this->input->post('setor'))
                ->where('b.setor', $this->input->post('setor'))
                ->order_by('a.data_assinatura', 'desc')
                ->limit(1)
                ->get('st_contratos a')
                ->row();

            $data = new stdClass();
            $dadosEMTU = $output->data;
            $data->qtde_dias_uteis = $output->calendar['qtde_dias'];
            $data->qtde_dados = $output->calendar['qtde_dados'];
            $data->qtde_digitadores = count(array_unique(array_column($dadosEMTU, 0)));
            $data->valor_receita = isset($contrato->valor_indice) ? ($contrato->valor_indice * 100) * $data->qtde_dados : null;
            $data->id = null;
            $data->id_alocacao = $alocacao->id;
            $data->unidade = $this->input->post('setor');
            $data->mes = $mes;
            $data->ano = $ano;
        }

        $this->load->library('Calendar');
        $data->mes_ano = $this->calendar->get_month_name($data->mes) . '/' . $data->ano;

        if (!empty($data->valor_receita)) {
            $data->valor_receita = number_format($data->valor_receita, 2, ',', '.');
        }
        if (!empty($data->valor_custo_fixo)) {
            $data->valor_custo_fixo = number_format($data->valor_custo_fixo, 2, ',', '.');
        }
        if (!empty($data->valor_custo_variavel)) {
            $data->valor_custo_variavel = number_format($data->valor_custo_variavel, 2, ',', '.');
        }
        if (!empty($data->valor_custo_total)) {
            $data->valor_custo_total = number_format($data->valor_custo_total, 2, ',', '.');
        }
        if (!empty($data->valor_resultado)) {
            $data->valor_resultado = number_format($data->valor_resultado, 2, ',', '.');
        }
        if (!empty($data->resultado_percentual)) {
            $data->resultado_percentual = str_replace('.', ',', $data->resultado_percentual);
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_fechamento_mensal()
    {
        $data = $this->input->post();

        if (strlen($data['valor_receita']) > 0) {
            $data['valor_receita'] = str_replace(['.', ','], ['', '.'], $data['valor_receita']);
        } else {
            $data['valor_receita'] = null;
        }

        if (strlen($data['valor_custo_fixo']) > 0) {
            $data['valor_custo_fixo'] = str_replace(['.', ','], ['', '.'], $data['valor_custo_fixo']);
        } else {
            $data['valor_custo_fixo'] = null;
        }

        if (strlen($data['valor_custo_variavel']) > 0) {
            $data['valor_custo_variavel'] = str_replace(['.', ','], ['', '.'], $data['valor_custo_variavel']);
        } else {
            $data['valor_custo_variavel'] = null;
        }

        if (strlen($data['valor_custo_total']) > 0) {
            $data['valor_custo_total'] = str_replace(['.', ','], ['', '.'], $data['valor_custo_total']);
        } else {
            $data['valor_custo_total'] = null;
        }

        if (strlen($data['valor_resultado']) > 0) {
            $data['valor_resultado'] = str_replace(['.', ','], ['', '.'], $data['valor_resultado']);
        } else {
            $data['valor_resultado'] = null;
        }

        if (strlen($data['resultado_percentual']) > 0) {
            $data['resultado_percentual'] = str_replace(',', '.', $data['resultado_percentual']);
        } else {
            $data['resultado_percentual'] = null;
        }

        $id = $data['id'];
        unset($data['id']);

        $this->db->trans_start();
        if ($id) {
            $this->db->update('st_fechamentos_mensais_emtu', $data, ['id' => $id]);
        } else {
            $this->db->insert('st_fechamentos_mensais_emtu', $data);
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível salvar o fechamento mensal.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_fechamento_mensal()
    {
        $id = $this->input->post('id');
        $this->db->trans_start();
        $this->db->delete('st_fechamentos_mensais_emtu', ['id' => $id]);
        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível excluir o fechamento mensal.']));
        }

        echo json_encode(['status' => true]);
    }
}
