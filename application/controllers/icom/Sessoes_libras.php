<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Sessoes_libras extends MY_Controller
{
    public function index()
    {
        $this->load->library('calendar');

        $dias = range(1, date('t', mktime(0, 0, 0, (int)date('m'), 1, (int)date('Y'))));
        $diasFormatados = array_map(function ($dia) {
            return str_pad($dia, 2, '0', STR_PAD_LEFT);
        }, $dias);

        $filtroClientes = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('icom_clientes')
            ->result();

        $this->load->model('icom_sessao_libras_model', 'IcomSessaoLibrasModel');
        $this->load->model('icom_sessao_pagamento_model', 'IcomSessaoPagamentoModel');
        $this->load->model('empresa_departamento_model', 'EmpresaDepartamentoModel');
        $this->load->model('icom_contrato_model', 'IcomContratoModel');
        $this->load->model('icom_produto_model', 'IcomProdutoModel');
        $this->load->model('icom_cliente_model', 'IcomClienteModel');

        $data = [
            'filtro_clientes' => array_column($filtroClientes, 'nome', 'id'),
            'filtro_produtos' => $this->IcomProdutoModel->findColumn('nome', 'id', 'Todos'),
            'filtro_profissionais' => $this->atualizarFiltroProfissionais(['mes' => date('m'), 'ano' => date('Y')]),
            'clientes' => $this->IcomClienteModel->findColumn('nome_fantasia', 'id', 'selecione...'),
            'produtos' => $this->IcomProdutoModel->findColumn('nome', 'id', 'selecione...'),
            'contratos' => $this->IcomContratoModel->findColumn('codigo', 'codigo', 'selecione...'),
            'deptos' => $this->EmpresaDepartamentoModel->findColumn('nome', 'id', 'selecione...'),
            'mes_ano' => $this->calendar->get_month_name(date('m')) . ' de ' . date('Y'),
            'dias' => ['' => '--'] + array_combine($diasFormatados, $diasFormatados),
            'tipo_recursao' => ['' => 'selecione...'] + $this->IcomSessaoLibrasModel::TIPOS_RECURSAO,
            'status' => $this->IcomSessaoLibrasModel::STATUS,
            'tipo_cliente' => ['' => 'Todos'] + $this->IcomClienteModel::TIPOS,
            'pagamento_status' => ['' => 'selecione...'] + $this->IcomSessaoPagamentoModel::STATUS,
            'meses' => [
                '01' => 'Janeiro',
                '02' => 'Fevereiro',
                '03' => 'Março',
                '04' => 'Abril',
                '05' => 'Maio',
                '06' => 'Junho',
                '07' => 'Julho',
                '08' => 'Agosto',
                '09' => 'Setembro',
                '10' => 'Outubro',
                '11' => 'Novembro',
                '12' => 'Dezembro',
            ],
        ];

        $this->load->view('icom/sessoes_libras', $data);
    }

    //--------------------------------------------------------------------

    private function atualizarFiltroProfissionais(array $busca = []): array
    {
        $mes = $busca['mes'] ?? null;
        $ano = $busca['ano'] ?? null;
        $profissional = $busca['profissional'] ?? null;
        $clientes = $busca['clientes'] ?? [];
        $somenteClientesComEvento = $busca['somente_clientes_com_evento'] ?? null;

        $qb = $this->db
            ->select('b.id, b.nome')
            ->join('usuarios b', 'b.id = a.id_profissional')
            ->join('icom_sessoes_libras c', "c.id_profissional_alocado = b.id AND MONTH(c.data_evento) = '$mes' AND YEAR(c.data_evento) = '$ano'", 'left')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('b.tipo', 'funcionario')
            ->where_in('b.status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA]);
        if (!empty($somenteClientesComEvento)) {
            $qb->where('c.id IS NOT NULL');
        }
        if ($profissional) {
            $qb->where('b.id', $profissional);
        }
        if ($clientes) {
            $qb->where_in('b.id', $clientes);
        }
        $rowProfissionaisAlocados = $qb
            ->group_by('b.id')
            ->order_by('b.nome', 'asc')
            ->get('icom_clientes a')
            ->result();

        return ['' => 'Todos'] + array_column($rowProfissionaisAlocados, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    public function listar()
    {
        parse_str($this->input->post('busca'), $busca);

        $this->load->model('icom_sessao_libras_model', 'IcomSessaoLibrasModel');

        $qb = $this->db
            ->select('a.data_evento, b.nome AS produto, e.nome AS cliente')
            ->select(["TIME_FORMAT(a.horario_inicio, '%H:%i') AS horario_inicio"], false)
            ->select(["FORMAT(a.qtde_horas, 4, 'de_DE') AS qtde_horas"], false)
            ->select(['a.qtde_horas AS qtde_horas_original'], false)
            ->select("GROUP_CONCAT(f.nome ORDER BY f.nome ASC SEPARATOR ', ') AS profissional_alocado")
            ->select(["FORMAT(SUM(a.valor_faturamento_profissional), 2, 'de_DE') AS valor_faturamento"], false)
            ->select(["FORMAT(SUM(a.valor_pagamento_profissional), 2, 'de_DE') AS valor_pagamento_profissional"], false)
            ->select('SUM(a.valor_faturamento_profissional) AS valor_faturado, SUM(a.valor_pagamento_profissional) AS valor_pago, a.id')
            ->select('g.id AS id_faturamento, h.id AS id_pagamento, a.status', false)
            ->select('j.id AS id_faturamento_consolidado, l.id AS id_pagamento_consolidado', false)
            ->select(["DATE_FORMAT(a.data_evento, '%d/%m/%Y') AS data_evento_de"], false)
            ->select(["DATE_FORMAT(a.data_inicio_recursao, '%d/%m/%Y') AS data_inicio_recursao_de"], false)
            ->select(["DATE_FORMAT(a.data_termino_recursao, '%d/%m/%Y') AS data_termino_recursao_de"], false)
            ->select('a.data_inicio_recursao, a.data_termino_recursao, a.id_produto, b.dupla, a.titulo_evento', false)
            ->join('icom_produtos b', 'b.id = a.id_produto')
            ->join('icom_clientes e', 'e.id = a.id_cliente')
            ->join('icom_contratos c', 'c.codigo = a.codigo_contrato', 'left')
            ->join('icom_propostas d', 'd.codigo = c.codigo_proposta', 'left')
            ->join('usuarios f', 'f.id = a.id_profissional_alocado', 'left')
            ->join('icom_faturamentos_solicitacoes g', 'g.id_cliente = a.id_cliente AND g.mes_referencia = MONTH(a.data_evento) AND g.ano_referencia = YEAR(a.data_evento)', 'left')
            ->join('icom_pagamentos_solicitacoes h', 'h.id_profissional_alocado = a.id_profissional_alocado AND h.mes_referencia = MONTH(a.data_evento) AND h.ano_referencia = YEAR(a.data_evento)', 'left')
            ->join('icom_faturamentos_aprovacoes i', 'i.mes_referencia = MONTH(a.data_evento) AND i.ano_referencia = YEAR(a.data_evento)', 'left')
            ->join('icom_faturamentos_consolidados j', 'j.id_aprovacao = i.id AND j.id_cliente = a.id_cliente', 'left')
            ->join('icom_pagamentos_aprovacoes k', 'k.mes_referencia = MONTH(a.data_evento) AND k.ano_referencia = YEAR(a.data_evento)', 'left')
            ->join('icom_pagamentos_consolidados l', 'l.id_aprovacao = k.id AND l.id_usuario_prestador = a.id_profissional_alocado', 'left')
            ->where('b.id_empresa', $this->session->userdata('empresa'));
        if ($busca['dia']) {
            $qb->where('DAY(a.data_evento)', $busca['dia']);
        }
        if ($busca['mes']) {
            $qb->where('MONTH(a.data_evento)', $busca['mes']);
        }
        if ($busca['ano']) {
            $qb->where('YEAR(a.data_evento)', $busca['ano']);
        }
//        if ($busca['produto']) {
//            $qb->where('b.id', $busca['produto']);
//        }
//        if ($busca['tipo_cliente']) {
//            $qb->where('e.tipo', $busca['tipo_cliente']);
//        }
        if (!empty($busca['cliente'])) {
            $qb->where_in('e.id', $busca['cliente']);
        }
        if ($busca['profissional']) {
            $qb->where('a.id_profissional_alocado', $busca['profissional']);
        }
        $query = $qb
            ->group_by(['a.id', 'a.data_evento', 'a.id_recursao', 'b.id', 'e.id', "TIME_FORMAT(a.horario_inicio, '%H:%i')"])
            ->order_by('a.data_evento', 'asc')
            ->order_by('b.nome', 'asc')
            ->order_by('e.nome', 'asc')
            ->order_by('a.horario_inicio', 'asc')
            ->order_by('a.qtde_horas', 'asc')
            ->order_by('a.titulo_evento', 'asc')
            ->get($this->IcomSessaoLibrasModel->getTable() . ' a');

        $config = [
            'search' => ['produto', 'cliente', 'profissional_alocado'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];
        $totalHoras = 0;
        $totalFaturado = 0;
        $totalPago = 0;

        foreach ($output->data as $row) {
            $btn = $row->status == 4 ? 'success' : ($row->status == 1 ? 'info' : 'warning');

            $data[] = [
                $row->data_evento_de,
                $row->produto,
                $row->cliente,
                $row->horario_inicio,
                $row->qtde_horas,
                $row->titulo_evento,
                $row->profissional_alocado,
                $row->valor_faturamento,
                $row->valor_pagamento_profissional,
                '<button class="btn btn-sm btn-' . $btn . '" onclick="editSessao(\'' . $row->id . '\')" title="Editar sessão de atividades"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="prepararDeleteSessao(\'' . $row->id . '\', \'' . $row->data_evento_de . '\', \'' . $row->data_inicio_recursao_de . '\', \'' . $row->data_termino_recursao_de . '\')" title="Excluir sessão de atividades"><i class="glyphicon glyphicon-trash"></i></button>',
                $row->dupla ?? ($row->data_inicio_recursao . ' - ' . $row->data_termino_recursao),
                $row->id_faturamento,
                $row->id_pagamento,
                $row->id_faturamento_consolidado,
                $row->id_pagamento_consolidado,
            ];

            $totalHoras += $row->qtde_horas_original ?? 0;
            $totalFaturado += $row->valor_faturado ?? 0;
            $totalPago += $row->valor_pago ?? 0;
        }

        $output->data = $data;
        $output->totalHoras = number_format($totalHoras, 4, ',', '.');
        $output->totalFaturamento = number_format($totalFaturado, 2, ',', '.');
        $output->totalPagamento = number_format($totalPago, 2, ',', '.');

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_periodos()
    {
        parse_str($this->input->post('busca'), $busca);

        $mes = strlen($busca['mes']) > 0 ? $busca['mes'] : date('m');
        $ano = strlen($busca['ano']) > 0 ? $busca['ano'] : date('Y');

        $this->load->model('icom_sessao_libras_model', 'IcomSessaoLibrasModel');

        $cliente = $this->db->select('id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('email_contato_principal', $this->session->userdata('email'))
            ->get('icom_clientes')
            ->row();

        $qb = $this->db
            ->select(["COUNT(DISTINCT(CONCAT(a.id_produto, ',', a.id_cliente, ',', IFNULL(a.codigo_contrato, 0), ',', IFNULL(a.id_recursao, 0)))) AS id"], false)
            ->select('e.nome AS paciente, b.nome AS produto', false)
            ->select('DAY(a.data_evento) AS dia, a.status', false);
        if ($isPaciente = $this->session->userdata('nivel') == NIVEL_ACESSO_PACIENTE) {
            $qb->select("IF(e.id = '" . ($cliente->id ?? null) . "', '1', '0') AS acesso_livre", false);
        } else {
            $qb->select("'1' AS acesso_livre", false);
        }
//            ->select('FLOOR(TIME_TO_SEC(a.horario_inicio) / 21600) AS periodo', false)
        $qb->select('FLOOR(TIME_TO_SEC(a.horario_inicio) / 1800) - 14 AS horario', false)
            ->select('(FLOOR(TIME_TO_SEC(a.horario_termino) / 1800) - 15) - (FLOOR(TIME_TO_SEC(a.horario_inicio) / 1800) - 14) AS linhas', false)
            ->join('icom_produtos b', 'b.id = a.id_produto')
            ->join('icom_clientes e', 'e.id = a.id_cliente AND e.id_profissional = a.id_profissional_alocado')
            ->join('icom_contratos c', 'c.codigo = a.codigo_contrato', 'left')
            ->join('icom_propostas d', 'd.codigo = c.codigo_proposta', 'left')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('MONTH(a.data_evento)', $mes)
            ->where('YEAR(a.data_evento)', $ano);
        if (!empty($busca['dia'])) {
            $qb->where('DAY(a.data_evento)', $busca['dia']);
        }
//        if ($busca['tipo_cliente']) {
//            $qb->where('e.tipo', $busca['tipo_cliente']);
//        }
        if (!empty($busca['cliente'])) {
            $qb->where_in('e.id', $busca['cliente']);
        }
//        if ($busca['produto']) {
//            $qb->where('b.id', $busca['produto']);
//        }
        if (!empty($busca['profissional'])) {
            $qb->where('a.id_profissional_alocado', $busca['profissional']);
        }
        if (!empty($busca['status'])) {
            $qb->where('a.status', $busca['status']);
        }
        $query = $qb
//            ->group_by(['a.data_evento', 'FLOOR(TIME_TO_SEC(a.horario_inicio) / 21600)'])
            ->group_by(['a.data_evento', 'FLOOR(TIME_TO_SEC(a.horario_inicio) / 1800) - 14'])
            ->get($this->IcomSessaoLibrasModel->getTable() . ' a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $ultimoDiaMes = date('t', mktime(0, 0, 0, (int)$mes, 1, (int)$ano));
        $diasMes = array_pad([], $ultimoDiaMes, '');
        $totalDiasMes = array_pad($diasMes, 31, null);

        $data = [
            array_merge(['07:00 às 07:30'], $totalDiasMes),
            array_merge(['07:30 às 08:00'], $totalDiasMes),
            array_merge(['08:00 às 08:30'], $totalDiasMes),
            array_merge(['08:30 às 09:00'], $totalDiasMes),
            array_merge(['09:00 às 09:30'], $totalDiasMes),
            array_merge(['09:30 às 10:00'], $totalDiasMes),
            array_merge(['10:00 às 10:30'], $totalDiasMes),
            array_merge(['10:30 às 11:00'], $totalDiasMes),
            array_merge(['11:00 às 11:30'], $totalDiasMes),
            array_merge(['11:30 às 12:00'], $totalDiasMes),
            array_merge(['12:00 às 12:30'], $totalDiasMes),
            array_merge(['12:30 às 13:00'], $totalDiasMes),
            array_merge(['13:00 às 13:30'], $totalDiasMes),
            array_merge(['13:30 às 14:00'], $totalDiasMes),
            array_merge(['14:00 às 14:30'], $totalDiasMes),
            array_merge(['14:30 às 15:00'], $totalDiasMes),
            array_merge(['15:00 às 15:30'], $totalDiasMes),
            array_merge(['15:30 às 16:00'], $totalDiasMes),
            array_merge(['16:00 às 16:30'], $totalDiasMes),
            array_merge(['16:30 às 17:00'], $totalDiasMes),
            array_merge(['17:00 às 17:30'], $totalDiasMes),
            array_merge(['17:30 às 18:00'], $totalDiasMes),
            array_merge(['18:00 às 18:30'], $totalDiasMes),
            array_merge(['18:30 às 19:00'], $totalDiasMes),
            array_merge(['19:00 às 19:30'], $totalDiasMes),
            array_merge(['19:30 às 20:00'], $totalDiasMes),
            array_merge(['20:00 às 20:30'], $totalDiasMes),
            array_merge(['20:30 às 21:00'], $totalDiasMes),
            array_merge(['21:00 às 21:30'], $totalDiasMes),
            array_merge(['21:30 às 22:00'], $totalDiasMes),
        ];

        $status = $data;
        $acesso_livre = $data;
        $tooltips = $data;

//        print_r($output->data);exit;

        foreach ($output->data as $row) {
            for ($i = $row->horario; $i <= $row->horario + $row->linhas; $i++) {
                $data[$i][$row->dia] = $row->id;
                $status[$i][$row->dia] = $row->status;
                $acesso_livre[$i][$row->dia] = $row->acesso_livre;
                $tooltips[$i][$row->dia] = $row->id ? ($isPaciente ? '' : "Paciente: $row->paciente\n") . "Produto: $row->produto" : null;
            }
        }

//        $madrugada = $data[0];
//        array_shift($madrugada);
//        if (empty(array_filter($madrugada))) {
//            array_shift($data);
//        }

        $this->load->library('calendar');

        $dias = range(1, date('t', mktime(0, 0, 0, (int)$mes, 1, (int)$ano)));
        $diasFormatados = array_map(function ($dia) {
            return str_pad($dia, 2, '0', STR_PAD_LEFT);
        }, $dias);

        $output->data = $data;
        $output->tooltip = $tooltips;
        $output->status = $status;
        $output->acesso_livre = $acesso_livre;
        $output->days = form_dropdown('', ['' => '--'] + array_combine($diasFormatados, $diasFormatados), $busca['dia'] ?? null);
        $output->recordsTotal = count($data);
        $output->recordsFiltered = $output->recordsTotal;
        $output->lastDayOfMonth = $ano . '-' . $mes . '-' . $ultimoDiaMes;

        $profissionais = $this->atualizarFiltroProfissionais(['mes' => $mes, 'ano' => $ano]);

//        $qb = $this->db
//            ->select('a.id, a.nome_fantasia')
//            ->join('icom_sessoes_libras b', "b.id_cliente = a.id AND MONTH(b.data_evento) = '$mes' AND YEAR(b.data_evento) = '$ano'", 'left')
//            ->where('a.id_empresa', $this->session->userdata('empresa'));
//        if (!empty($busca['somente_clientes_com_evento'])) {
//            $qb->where('b.id IS NOT NULL');
//        }
//        $filtroClientes = $qb
//            ->group_by('a.id')
//            ->order_by('a.nome', 'asc')
//            ->get('icom_clientes a')
//            ->result();
//
//        $arrClientes = array_column($filtroClientes, 'nome_fantasia', 'id');
//
//        $output->clientes = form_multiselect('', $arrClientes, $busca['cliente'] ?? []);
        $output->profissionais = form_dropdown('', $profissionais, $busca['profissional'] ?? '');

        $qb = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if ($busca['profissional']) {
            $qb->where('id_profissional', $busca['profissional']);
        }
        $queryClientes = $qb
            ->get('icom_clientes')
            ->result_array();
        $clientes = array_column($queryClientes, 'nome', 'id');
        $output->clientes = form_multiselect('', $clientes ?? [], $busca['cliente'] ?? []);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_pagamentos()
    {
        parse_str($this->input->post('busca'), $busca);
        $status = $this->input->post('status');

        $mes = strlen($busca['mes']) > 0 ? $busca['mes'] : date('m');
        $ano = strlen($busca['ano']) > 0 ? $busca['ano'] : date('Y');

        $this->load->model('icom_sessao_pagamento_model', 'IcomSessaoPagamentoModel');

        $this->db->start_cache();
        $qb = $this->db
            ->select('b.nome AS nome_profissional, d.nome AS produto, c.nome AS nome_cliente', false)
            ->select("CONCAT(a.ano, '-', a.mes) AS ano_mes, a.data_evento", false)
            ->select("DATE_FORMAT(a.horario_inicio, '%H:%i') AS horario_inicio", false)
            ->select("DATE_FORMAT(a.horario_termino, '%H:%i') AS horario_termino", false)
            ->select('a.qtde_horas, a.valor_total, a.valor_pagamento', false)
            ->select('a.valor_recebido, a.valor_residuo, a.data_pagamento', false)
            ->select('a.status, a.observacoes, a.id, a.mes, a.ano', false)
            ->select("FORMAT(a.valor_total, 2, 'de_DE') AS valor_total_de", false)
            ->select("FORMAT(a.valor_pagamento, 2, 'de_DE') AS valor_pagamento_de", false)
            ->select("FORMAT(a.valor_recebido, 2, 'de_DE') AS valor_recebido_de", false)
            ->select("FORMAT(a.valor_residuo, 2, 'de_DE') AS valor_residuo_de", false)
            ->select("DATE_FORMAT(a.data_evento, '%d/%m/%Y') AS data_evento_de", false)
            ->select("DATE_FORMAT(a.data_pagamento, '%d/%m/%Y') AS data_pagamento_de", false)
            ->join('usuarios b', 'b.id = a.id_profissional')
            ->join('icom_clientes c', 'c.id = a.id_cliente')
            ->join('icom_produtos d', 'd.id = a.id_produto')
            ->join('icom_sessoes_libras e', 'e.id_cliente = a.id_cliente AND e.id_produto = a.id_produto AND e.id_profissional_alocado = a.id_profissional AND e.data_evento = a.data_evento', 'left')
            ->where('b.id_empresa', $this->session->userdata('empresa'));
//            ->where('a.ano', $ano)
//            ->where('a.mes', $mes);
        if ($mes) {
            $qb->where('a.mes', $mes);
        }
        if ($ano) {
            $qb->where('a.ano', $ano);
        }
        if (!empty($busca['cliente'])) {
            $qb->where_in('c.id', $busca['cliente']);
        }
        if (!empty($busca['status'])) {
            $qb->where_in('e.status', $busca['status']);
        }
        if (!empty($busca['status_finaiceiro'])) {
            $qb->where_in('a.status', $busca['status_finaiceiro']);
        }
        if (!empty($busca['profissional'])) {
            $qb->where('a.id_profissional', $busca['profissional']);
        }
        $qb->group_by('a.id');
        $this->db->stop_cache();
        $query2 = $qb->get($this->IcomSessaoPagamentoModel->getTable() . ' a');
        if (!empty($status)) {
            $qb->where('a.status', $status);
        }

        $query = $qb->get($this->IcomSessaoPagamentoModel->getTable() . ' a');
        $this->db->flush_cache();
        $this->load->library('dataTables');
        $output = $this->datatables->generate($query);

        $this->load->library('Calendar');
        /*$meses = [];
        for ($i = 0; $i <= 12; $i++) {
            $meses[$i] = $this->calendar->get_month_name(strval($i));
        }*/
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
//                $row->nome_profissional,
                $row->nome_cliente,
                $row->produto,
                $row->data_evento_de,
                $row->horario_inicio,
                $row->horario_termino,
                $row->qtde_horas,
//                $this->calendar->get_month_name($row->mes) . '/' . $row->ano,
                $row->valor_total_de,
                $row->valor_pagamento_de,
                $row->valor_recebido_de,
                $row->valor_residuo_de,
                $row->data_pagamento_de,
                $row->status,
//                $row->observacoes,
                '<button class="btn btn-sm btn-info" onclick="editPagamento(\'' . $row->id . '\')" title="Editar pagamento"><i class="glyphicon glyphicon-pencil"></i></button>',
//                '<button class="btn btn-sm btn-info" onclick="editPagamento(\'' . $row->id . '\')" title="Editar pagamento"><i class="glyphicon glyphicon-pencil"></i></button>
//                 <button class="btn btn-sm btn-danger" onclick="deletePagamento(\'' . $row->id . '\')" title="Excluir pagamento"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $valorTotal = number_format(array_sum(array_column($output->data, 'valor_total')), 2, ',', '.');
        $valorPagamento = number_format(array_sum(array_column($output->data, 'valor_pagamento')), 2, ',', '.');
        $valorRecebido = number_format(array_sum(array_column($output->data, 'valor_recebido')), 2, ',', '.');
        $valorAReceber = number_format(array_sum(array_column($output->data, 'valor_residuo')), 2, ',', '.');
        $output->pagamento_totais = '<div class="row">';
        $output->pagamento_totais .= "<div class='col col-xs-12 col-sm-3'>Crédito programado: $valorTotal&emsp;&emsp;</div>";
        $output->pagamento_totais .= "<div class='col col-xs-12 col-sm-3'>Crédito cobrado: $valorPagamento&emsp;&emsp;</div>";
        $output->pagamento_totais .= "<div class='col col-xs-12 col-sm-3'>Valor recebido: $valorRecebido&emsp;&emsp;</div>";
        $output->pagamento_totais .= "<div class='col col-xs-12 col-sm-3'>Valor a receber: $valorAReceber</div></div>";

        $output->data = $data;

        $pagamentoStatus = array_filter(array_column($query2->result_array(), 'status', 'status'));
        asort($pagamentoStatus);
        $output->pagamento_status = form_dropdown('status', ['' => 'Todos'] + $pagamentoStatus, $status, 'class="form-control input-sm" aria-controls="table_pagamento" onchange="table_pagamento.draw();"');

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editarEventoProfissional2()
    {
        $idProfissional = $this->input->post('profissional');
        $profissionais = $this->atualizarFiltroProfissionais([
            'mes' => $this->input->post('mes'),
            'ano' => $this->input->post('ano'),
            'profissional' => $idProfissional,
            'clientes' => $this->input->post('cliente'),
        ]);
        $data = [
            'profissionais' => form_dropdown('', ['' => 'selecione...'] + $profissionais, $idProfissional),
        ];
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editarEventoProfissional()
    {
        $this->load->model('icom_sessao_libras_model', 'IcomSessaoLibrasModel');
        $dataEvento = $this->input->post('data');
        $horario = $this->input->post('horario');
        $idProfissionalAlocado = $this->input->post('profissional');
        $this->load->helper('time');

        $data = $this->IcomSessaoLibrasModel
            ->select('a.*')
            ->from($this->IcomSessaoLibrasModel->getTable() . ' a')
            ->join('usuarios b', 'b.id = a.id_profissional_alocado')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_start()
            ->where('a.id_profissional_alocado', $idProfissionalAlocado)
            ->or_where("CHAR_LENGTH('$idProfissionalAlocado') = 0")
            ->group_end()
            ->where('a.data_evento', $dataEvento)
            ->where("'$horario' BETWEEN (FLOOR(TIME_TO_SEC(a.horario_inicio) / 1800) - 14) AND (FLOOR(TIME_TO_SEC(a.horario_termino) / 1800) - 15)")
            ->findOne();

        if (empty($data)) {
            $idDeptoPrestadorServico = $this->db
                ->select('id_depto')
                ->where('id', $idProfissionalAlocado)->get('usuarios')
                ->row();
            $idDeptoPrestadorServico = $idDeptoPrestadorServico->id_depto ?? null;

            $data = new stdClass();
            $data->id = null;
            $data->id_cliente = null;
            $data->id_profissional_alocado = $idProfissionalAlocado;
            $data->id_depto_prestador_servico = $idDeptoPrestadorServico;
            $data->data_evento = $dataEvento;
            $data->data_inicio_recursao = null;
            $data->data_termino_recursao = null;
            $data->horario_inicio = secToTime(($horario + 14) * 1800);
            $data->horario_termino = secToTime(($horario + 16) * 1800);
            $data->qtde_horas = 0;
            $data->valor_faturamento = 0;
            $data->valor_desconto = 0;
            $data->custo_operacional = 0;
            $data->custo_impostos = 0;
        }
        $data->data_evento = date('d/m/Y', strtotime($data->data_evento));
        if ($data->data_inicio_recursao) {
            $data->data_inicio_recursao = date('d/m/Y', strtotime($data->data_inicio_recursao));
        }
        if ($data->data_termino_recursao) {
            $data->data_termino_recursao = date('d/m/Y', strtotime($data->data_termino_recursao));
        }
        $data->horario_inicio = timeSimpleFormat($data->horario_inicio);
        $data->horario_termino = timeSimpleFormat($data->horario_termino);
        if (strlen($data->qtde_horas) > 0) {
            $data->qtde_horas = number_format($data->qtde_horas, 4, ',', '.');
        }
        if (strlen($data->valor_faturamento) > 0) {
            $data->valor_faturamento = number_format($data->valor_faturamento, 2, ',', '.');
        } else {
            $data->valor_faturamento = null;
        }
        if (strlen($data->valor_desconto) > 0) {
            $data->valor_desconto = number_format($data->valor_desconto, 2, ',', '.');
        }
        if (strlen($data->custo_operacional) > 0) {
            $data->custo_operacional = number_format($data->custo_operacional, 2, ',', '.');
        }
        if (strlen($data->custo_impostos) > 0) {
            $data->custo_impostos = number_format($data->custo_impostos, 2, ',', '.');
        }

        $profissionais = $this->db
            ->select('a.id, a.nome')
            ->join('icom_clientes b', 'b.id_profissional = a.id AND b.id_empresa = a.id_empresa')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result_array();
        $profissionais = ['' => 'selecione...'] + array_column($profissionais, 'nome', 'id');
        $data->dropdown_profissionais = form_dropdown('', $profissionais, $data->id_profissional_alocado ?? $idProfissionalAlocado);

        $clientes = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('id_profissional', $data->id_profissional_alocado)
            ->order_by('nome', 'asc')
            ->get('icom_clientes')
            ->result_array();
        $clientes = ['' => 'selecione...'] + array_column($clientes, 'nome', 'id');
        $data->dropdown_clientes = form_dropdown('', $clientes, $data->id_cliente ?? '');

        $this->load->model('icom_produto_model', 'IcomProdutoModel');
        $produtos = $this->db
            ->select('a.id, a.nome')
            ->join('icom_clientes_produtos b', 'b.id_produto = a.id')
            ->join('icom_clientes c', 'c.id = b.id_cliente')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('c.id_profissional', $data->id_profissional_alocado)
            ->where('c.id', $data->id_cliente)
            ->get('icom_produtos a')
            ->result_array();
        $produtos = ['' => 'selecione...'] + array_column($produtos, 'nome', 'id');
        $data->dropdown_produtos = form_dropdown('', $produtos, $data->id_produto ?? '');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editarEventoFuncionario()
    {
        $this->load->model('icom_sessao_libras_model', 'IcomSessaoLibrasModel');
        $dataEvento = $this->input->post('data');
        $horario = $this->input->post('horario');
        $idProfissionalAlocado = $this->input->post('id_profissional');
        $idCliente = $this->input->post('id_cliente');
        $this->load->helper('time');

        if ($idProfissionalAlocado) {
            $profissionais = ['' => 'selecione...'];
            $idDeptoPrestadorServico = $this->db
                ->select('id_depto')
                ->where('id', $idProfissionalAlocado)->get('usuarios')
                ->row();
            $idDeptoPrestadorServico = $idDeptoPrestadorServico->id_depto ?? null;
        } else {
            $idProfissionalAlocado = $this->session->userdata('id');
            $idDeptoPrestadorServico = $this->session->userdata('depto');
            $profissionais = $this->IcomSessaoLibrasModel
                ->select('b.id, b.nome')
                ->from($this->IcomSessaoLibrasModel->getTable() . ' a')
                ->join('usuarios b', 'b.id = a.id_profissional_alocado')
                ->where('b.id_empresa', $this->session->userdata('empresa'))
                ->where('a.data_evento', $dataEvento)
                ->where("'$horario' BETWEEN (FLOOR(TIME_TO_SEC(a.horario_inicio) / 1800) - 14) AND (FLOOR(TIME_TO_SEC(a.horario_termino) / 1800) - 15)")
                ->findAll();
            $profissionais = ['' => 'selecione...'] + array_column($profissionais, 'nome', 'id');
        }

        if ($this->session->userdata('nivel') == NIVEL_ACESSO_PACIENTE) {
            $otherData = $this->IcomSessaoLibrasModel
                ->select('a.*')
                ->from($this->IcomSessaoLibrasModel->getTable() . ' a')
                ->join('usuarios b', 'b.id = a.id_profissional_alocado')
                ->where('b.id_empresa', $this->session->userdata('empresa'))
                ->where('a.id_cliente !=', $idCliente)
                ->where('a.id_profissional_alocado', $idProfissionalAlocado)
                ->where('a.data_evento', $dataEvento)
                ->where("'$horario' BETWEEN (FLOOR(TIME_TO_SEC(a.horario_inicio) / 1800) - 14) AND (FLOOR(TIME_TO_SEC(a.horario_termino) / 1800) - 15)")
                ->findOne();
            if ($otherData) {
                exit('Horário não disponível.');
            }
        }

        $data = $this->IcomSessaoLibrasModel
            ->select('a.*')
            ->from($this->IcomSessaoLibrasModel->getTable() . ' a')
            ->join('usuarios b', 'b.id = a.id_profissional_alocado')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_start()
            ->where('a.id_cliente', $idCliente)
            ->or_where("CHAR_LENGTH('$idCliente') = 0")
            ->group_end()
            ->group_start()
            ->where('a.id_profissional_alocado', $idProfissionalAlocado)
            ->or_where("CHAR_LENGTH('$idProfissionalAlocado') = 0")
            ->group_end()
            ->where('a.data_evento', $dataEvento)
            ->where("'$horario' BETWEEN (FLOOR(TIME_TO_SEC(a.horario_inicio) / 1800) - 14) AND (FLOOR(TIME_TO_SEC(a.horario_termino) / 1800) - 15)")
            ->findOne();

        if (empty($data)) {
            $data = new stdClass();
            $data->id = null;
            $data->id_profissional_alocado = $idProfissionalAlocado;
            $data->id_depto_prestador_servico = $idDeptoPrestadorServico;
            $data->data_evento = $dataEvento;
            $data->data_inicio_recursao = null;
            $data->data_termino_recursao = null;
            $data->horario_inicio = secToTime(($horario + 14) * 1800);
            $data->horario_termino = secToTime(($horario + 16) * 1800);
            $data->qtde_horas = ((($horario + 16) * 1800) - (($horario + 14) * 1800)) / 3600;
            $data->valor_faturamento = 0;
            $data->valor_desconto = 0;
            $data->custo_operacional = 0;
            $data->custo_impostos = 0;
        }
        $data->data_evento = date('d/m/Y', strtotime($data->data_evento));
        if ($data->data_inicio_recursao) {
            $data->data_inicio_recursao = date('d/m/Y', strtotime($data->data_inicio_recursao));
        }
        if ($data->data_termino_recursao) {
            $data->data_termino_recursao = date('d/m/Y', strtotime($data->data_termino_recursao));
        }
        $data->horario_inicio = timeSimpleFormat($data->horario_inicio);
        $data->horario_termino = timeSimpleFormat($data->horario_termino);
        if (strlen($data->qtde_horas) > 0) {
            $data->qtde_horas = number_format($data->qtde_horas, 4, ',', '.');
        }
        if (strlen($data->valor_faturamento) > 0) {
            $data->valor_faturamento = number_format($data->valor_faturamento, 2, ',', '.');
        } else {
            $data->valor_faturamento = null;
        }
        if (strlen($data->valor_desconto) > 0) {
            $data->valor_desconto = number_format($data->valor_desconto, 2, ',', '.');
        }
        if (strlen($data->custo_operacional) > 0) {
            $data->custo_operacional = number_format($data->custo_operacional, 2, ',', '.');
        }
        if (strlen($data->custo_impostos) > 0) {
            $data->custo_impostos = number_format($data->custo_impostos, 2, ',', '.');
        }

        $isPaciente = $this->session->userdata('tipo') == 'funcionario' && $this->session->userdata('nivel') == NIVEL_ACESSO_PACIENTE;
        $qb = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('id_profissional', $idProfissionalAlocado);
        if ($isPaciente) {
            $qb->where('id', $idCliente);
        }
        $clientes = $this->db
            ->order_by('nome', 'asc')
            ->get('icom_clientes')
            ->result_array();
        $clientes = array_column($clientes, 'nome', 'id');
        if (!$isPaciente) {
            $clientes = ['' => 'selecione...'] + $clientes;
        }
        $data->dropdown_clientes = form_dropdown('', $clientes, $idCliente ?: $data->id_cliente ?? '');

        $this->load->model('icom_produto_model', 'IcomProdutoModel');
        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('icom_clientes_produtos b', 'b.id_produto = a.id')
            ->join('icom_clientes c', 'c.id = b.id_cliente')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('c.id_profissional', $idProfissionalAlocado);
        if ($isPaciente or $idCliente) {
            $qb->where('c.id', $idCliente);
        }
        $produtos = $qb
            ->get('icom_produtos a')
            ->result_array();
        $produtos = ['' => 'selecione...'] + array_column($produtos, 'nome', 'id');
        $data->dropdown_produtos = form_dropdown('', $produtos, $data->id_produto ?? '');
        $data->dropdown_profissionais = form_dropdown('', $profissionais, $data->id_profissional_alocado ?? $idProfissionalAlocado);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar()
    {
        $this->load->model('icom_sessao_libras_model', 'IcomSessaoLibrasModel');

        $data = $this->IcomSessaoLibrasModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSessaoLibrasModel->errors()]));
        }

        $produto = $this->db
            ->where('id', $data->id_produto)
            ->get('icom_produtos')
            ->row();

        $data->dupla = $produto->dupla;

        $rowsContratos = $this->db
            ->select('a.codigo')
            ->join('icom_propostas b', 'b.codigo = a.codigo_proposta')
            ->join('icom_clientes c', 'c.id = b.id_cliente')
            ->where('c.id', $data->id_cliente)
            ->order_by('a.codigo', 'asc')
            ->get('icom_contratos a')
            ->result();

        $contratos = ['' => 'selecione...'] + array_column($rowsContratos, 'codigo', 'codigo');

        $data->contratos = form_dropdown('', $contratos, $data->codigo_contrato);

        $rowUsuarios = $this->db
            ->select('a.id, a.nome, a.id_depto')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.tipo', 'funcionario')
            ->where('a.status', 1)
            ->order_by('a.id_depto', 'asc')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $usuariosPorDepartamento = [];
        foreach ($rowUsuarios as $usuario) {
            $usuariosPorDepartamento[$usuario->id_depto][$usuario->id] = $usuario->nome;
        }

        if ($produto->dupla) {
            if ($data->id_recursao) {
                $profissionais = $this->IcomSessaoLibrasModel
                    ->select('id, id_depto_prestador_servico, id_profissional_alocado, valor_faturamento_profissional, valor_pagamento_profissional')
                    ->where('titulo_evento', $data->titulo_evento)
                    ->where('data_evento', $data->data_evento)
                    ->where('id_recursao', $data->id_recursao)
                    ->findAll();
            } else {
                $profissionais = $this->IcomSessaoLibrasModel
                    ->select('id, id_depto_prestador_servico, id_profissional_alocado, valor_faturamento_profissional, valor_pagamento_profissional')
                    ->where('titulo_evento', $data->titulo_evento)
                    ->where('id_cliente', $data->id_cliente)
                    ->where('id_produto', $data->id_produto)
                    ->where('data_evento', $data->data_evento)
                    ->where('codigo_contrato', $data->codigo_contrato)
                    ->where('data_inicio_recursao', $data->data_inicio_recursao)
                    ->where('data_termino_recursao', $data->data_termino_recursao)
                    ->findAll();
            }
        } else {
            $profissionais = $this->IcomSessaoLibrasModel
                ->select('id, id_depto_prestador_servico, id_profissional_alocado, valor_faturamento_profissional, valor_pagamento_profissional')
                ->where('id', $data->id)
                ->findAll();
        }
        foreach ($profissionais as $profissional) {
            $profissional->id_profissional_alocado = form_dropdown('', ['' => 'selecione...'] + ($usuariosPorDepartamento[$profissional->id_depto_prestador_servico] ?? []), $profissional->id_profissional_alocado);
        }
        unset($data->codigo_contrato);

        $this->load->helper('time');

        $data->data_evento = date('d/m/Y', strtotime($data->data_evento));
        if ($data->data_inicio_recursao) {
            $data->data_inicio_recursao = date('d/m/Y', strtotime($data->data_inicio_recursao));
        }
        if ($data->data_termino_recursao) {
            $data->data_termino_recursao = date('d/m/Y', strtotime($data->data_termino_recursao));
        }
        $data->horario_inicio = timeSimpleFormat($data->horario_inicio);
        $data->horario_termino = timeSimpleFormat($data->horario_termino);
        if (strlen($data->qtde_horas) > 0) {
            $data->qtde_horas = number_format($data->qtde_horas, 4, ',', '.');
        }
        if (strlen($data->valor_faturamento) > 0) {
            $data->valor_faturamento = number_format($data->valor_faturamento, 2, ',', '.');
        }
        if (strlen($data->valor_desconto) > 0) {
            $data->valor_desconto = number_format($data->valor_desconto, 2, ',', '.');
        }
        if (strlen($data->custo_operacional) > 0) {
            $data->custo_operacional = number_format($data->custo_operacional, 2, ',', '.');
        }
        if (strlen($data->custo_impostos) > 0) {
            $data->custo_impostos = number_format($data->custo_impostos, 2, ',', '.');
        }
        if (strlen($data->valor_faturamento_profissional) > 0) {
            $data->valor_faturamento_profissional = number_format($data->valor_faturamento_profissional, 2, ',', '.');
        }
        if (strlen($data->valor_pagamento_profissional) > 0) {
            $data->valor_pagamento_profissional = number_format($data->valor_pagamento_profissional, 2, ',', '.');
        }

        echo json_encode(['data' => $data, 'profissionais' => $profissionais]);
    }

    //--------------------------------------------------------------------

    public function filtrar_contratos()
    {
        $idCliente = $this->input->post('id_cliente');

        $qb = $this->db
            ->select("a.id, a.nome, FORMAT(b.valor_faturamento, 2, 'de_DE') AS valor_faturamento", false)
            ->join('icom_clientes_produtos b', 'b.id_produto = a.id', 'left')
            ->join('icom_clientes c', 'c.id = b.id_cliente', 'left');
        if ($idCliente) {
            $qb->where('c.id', $idCliente);
        }
        $rowsProdutos = $qb
            ->order_by('a.nome', 'asc')
            ->group_by('a.id')
            ->get('icom_produtos a')
            ->result();

        $qb = $this->db
            ->select('a.codigo')
            ->join('icom_propostas b', 'b.codigo = a.codigo_proposta')
            ->join('icom_clientes c', 'c.id = b.id_cliente');
        if ($idCliente) {
            $qb->where('c.id', $idCliente);
        }
        $rowsContratos = $qb
            ->order_by('a.codigo', 'asc')
            ->get('icom_contratos a')
            ->result();

        $produtos = ['' => 'selecione...'];
        foreach ($rowsProdutos as $rowProduto) {
            $produtos[$rowProduto->id] = implode(' - R$ ', array_filter([$rowProduto->nome, $rowProduto->valor_faturamento]));
        }

        $contratos = ['' => 'selecione...'] + array_column($rowsContratos, 'codigo', 'codigo');

        $data = [
            'produtos' => form_dropdown('', $produtos, $this->input->post('id_produto')),
            'contratos' => form_dropdown('', $contratos, $this->input->post('codigo_contrato')),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function filtrar_profissionais()
    {
        $rowUsuarios = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto')
            ->where('b.id', $this->input->post('id_depto'))
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.tipo', 'funcionario')
            ->where('a.status', 1)
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $usuarios = ['' => 'selecione...'] + array_column($rowUsuarios, 'nome', 'id');

        $data = ['usuarios' => form_dropdown('', $usuarios, $this->input->post('id_usuario'))];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function calcular_valor_produto()
    {
        $this->load->model('icom_produto_model', 'IcomProdutoModel');
        $this->load->model('icom_cliente_produto_model', 'IcomClienteProdutoModel');

        $produto = $this->IcomProdutoModel
            ->select('preco, dupla, custo, tipo_cobranca')
            ->findOne($this->input->post('id_produto'));

        $clientesProdutos = $this->IcomClienteProdutoModel
            ->select('valor_faturamento, valor_pagamento')
            ->where('id_cliente', $this->input->post('id_cliente'))
            ->where('id_produto', $this->input->post('id_produto'))
            ->first();

        $data = [
            'faturamento' => floatval($clientesProdutos->valor_faturamento ?? $produto->custo ?? 0) ?? '',
            'pagamento' => floatval($clientesProdutos->valor_pagamento ?? 0),
            'tipo_cobranca' => $produto->tipo_cobranca ?? '',
            'dupla' => $produto->dupla ?? '',
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_pagamento()
    {
        $this->load->model('icom_sessao_pagamento_model', 'IcomSessaoPagamentoModel');
        $data = $this->db
            ->select('a.id, a.status, a.mes, a.ano, a.observacoes')
            ->select("FORMAT(a.valor_total, 2, 'de_DE') AS valor_total", false)
            ->select("FORMAT(IFNULL(a.valor_recebido, a.valor_pagamento), 2, 'de_DE') AS valor_recebido", false)
            ->select("FORMAT(a.valor_residuo, 2, 'de_DE') AS valor_residuo", false)
            ->select("DATE_FORMAT(a.data_pagamento, '%d/%m/%Y') AS data_pagamento", false)
            ->select('b.nome AS nome_profissional, c.nome AS nome_cliente', false)
            ->join('usuarios b', 'b.id = a.id_profissional')
            ->join('icom_clientes c', 'c.id = a.id_cliente')
            ->where('a.id', $this->input->post('id'))
            ->get('icom_sessoes_pagamentos a')
            ->row();
        if ($data) {
            $this->load->library('Calendar');
            $data->mes_ano_referencia = $this->calendar->get_month_name($data->mes) . '/' . $data->ano;
        }
        echo json_encode($data);
    }
    //--------------------------------------------------------------------

    /**
     * @throws Exception
     */
    public function ajax_add()
    {
        $this->load->model('icom_sessao_libras_model', 'IcomSessaoLibrasModel');

        $dadosRequisicao = $this->setDadosRequisicao();
        $dadosProfissionais = $this->setDadosProfissionais();
        $eventosDosProfissionais = $this->setEventosDosProfissionais($dadosRequisicao, $dadosProfissionais);
        $eventosRecursivos = $this->setEventosRecursivos($dadosRequisicao, $eventosDosProfissionais);
        $idRecursao = null;

        $this->db->trans_start();

        foreach ($eventosRecursivos as $evento) {
            unset($evento->id);
            $evento->id_recursao = $idRecursao;
            $this->IcomSessaoLibrasModel->insertOrFail($evento);
            if (is_null($idRecursao)) {
                $idRecursao = $this->IcomSessaoLibrasModel->getInsertID();
                $this->IcomSessaoLibrasModel->updateOrFail($idRecursao, ['id_recursao' => $idRecursao]);
            }
        }

        $this->db->trans_complete();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    /**
     * @throws Exception
     */
    public function ajax_update()
    {
        $this->load->model('icom_sessao_libras_model', 'IcomSessaoLibrasModel');

        $dadosRequisicao = $this->setDadosRequisicao();
        $dadosProfissionais = $this->setDadosProfissionais();
        $eventosDosProfissionais = $this->setEventosDosProfissionais($dadosRequisicao, $dadosProfissionais);
        $eventosRecursivos = $this->setEventosRecursivos($dadosRequisicao, $eventosDosProfissionais);

        $this->db->trans_start();

        foreach ($eventosRecursivos as $evento) {
            $this->IcomSessaoLibrasModel->updateOrFail($evento->id, $evento);
        }

        $this->db->trans_complete();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    /**
     * @throws Exception
     */
    public function ajax_save()
    {
        $this->load->model('icom_sessao_libras_model', 'IcomSessaoLibrasModel');
        $this->load->model('icom_sessao_pagamento_model', 'IcomSessaoPagamentoModel');

        $dadosRequisicao = $this->setDadosRequisicao();
        $dadosProfissionais = [[
            'id_depto_prestador_servico' => $this->input->post('id_depto_prestador_servico'),
            'id_profissional_alocado' => $this->input->post('id_profissional_alocado'),
        ]];
        $eventosDosProfissionais = $this->setEventosDosProfissionais($dadosRequisicao, $dadosProfissionais);
        $eventosRecursivos = $this->setEventosRecursivos($dadosRequisicao, $eventosDosProfissionais);
        $idRecursao = null;

        $this->db->trans_start();

        foreach ($eventosRecursivos as $evento) {
            $eventoExistente = $this->IcomSessaoLibrasModel
                ->where('id !=', $evento->id)
                ->where('id_profissional_alocado', $evento->id_profissional_alocado)
                ->where('data_evento', $evento->data_evento)
                ->group_start()
                ->where("horario_inicio BETWEEN '$evento->horario_inicio' AND '$evento->horario_termino'")
                ->or_where("horario_termino BETWEEN '$evento->horario_inicio' AND '$evento->horario_termino'")
                ->or_where("(horario_inicio < '$evento->horario_inicio' AND horario_termino > '$evento->horario_termino')")
                ->group_end()
                ->findOne();
            if ($eventoExistente) {
                exit(json_encode(['erro' => 'Já existe um evento no dia e horários selecionados']));
            }
            if ($evento->id) {
                $this->IcomSessaoLibrasModel->updateOrFail($evento->id, $evento);
            } else {
                unset($evento->id);
                $evento->id_recursao = $idRecursao;
                $this->IcomSessaoLibrasModel->insertOrFail($evento);
                if (is_null($idRecursao)) {
                    $idRecursao = $this->IcomSessaoLibrasModel->getInsertID();
                    $this->IcomSessaoLibrasModel->updateOrFail($idRecursao, ['id_recursao' => $idRecursao]);
                }
            }
            $mes = date('m', strtotime($dadosRequisicao['data_evento']));
            $ano = date('Y', strtotime($dadosRequisicao['data_evento']));
            $pagamento = $this->IcomSessaoPagamentoModel
                ->select('id, valor_pagamento, valor_recebido, valor_residuo')
                ->where([
                    'id_profissional' => $this->input->post('id_profissional_alocado'),
                    'id_cliente' => $dadosRequisicao['id_cliente'],
                    'id_produto' => $dadosRequisicao['id_produto'],
                    'data_evento' => $dadosRequisicao['data_evento'],
                    'horario_inicio' => $dadosRequisicao['horario_inicio'],
                    'horario_termino' => $dadosRequisicao['horario_termino'],
                ])->findOne();
            $pagamentoMensal = $this->db
                ->join('icom_produtos b', 'b.id = a.id_produto')
                ->where([
                    'a.id !=' => $pagamento->id ?? null,
                    'a.id_profissional' => $this->input->post('id_profissional_alocado'),
                    'a.id_cliente' => $dadosRequisicao['id_cliente'],
                    'a.id_produto' => $dadosRequisicao['id_produto'],
                    'a.ano' => $ano,
                    'a.mes' => $mes,
                    'b.tipo_cobranca' => 'M',
                ])
                ->get('icom_sessoes_pagamentos a')
                ->num_rows();
            $data = [
                'id' => $pagamento->id ?? null,
                'id_profissional' => $this->input->post('id_profissional_alocado'),
                'id_cliente' => $dadosRequisicao['id_cliente'],
                'id_produto' => $dadosRequisicao['id_produto'],
                'ano' => $ano,
                'mes' => $mes,
                'data_evento' => $dadosRequisicao['data_evento'],
                'horario_inicio' => $dadosRequisicao['horario_inicio'],
                'horario_termino' => $dadosRequisicao['horario_termino'],
                'qtde_horas' => $dadosRequisicao['qtde_horas'],
                'valor_total' => $pagamentoMensal ? 0 : $dadosRequisicao['valor_faturamento'],
                'valor_pagamento' => $pagamentoMensal ? 0 : ($pagamento->valor_pagamento ?? null),
                'valor_recebido' => $pagamentoMensal ? 0 : ($pagamento->valor_recebido ?? null),
                'valor_residuo' => $pagamentoMensal ? 0 : ($pagamento->valor_residuo ?? null),
            ];
            $this->IcomSessaoPagamentoModel->saveOrFail($data);
        }

        $this->db->trans_complete();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    /**
     * @throws Exception
     */
    public function ajax_duplicar()
    {
        $post = $this->input->post();
        $idSessoes = $post['id_sessao'] ?? [];

        $this->load->model('icom_sessao_libras_model', 'IcomSessaoLibrasModel');

        $oldData = $this->IcomSessaoLibrasModel->where('data_evento', strToDate($post['data_evento']));
        if ($idSessoes) {
            $oldData = $oldData->group_start();
            foreach ($idSessoes as $k => $idSessao) {
                $oldData = $oldData
                    ->or_group_start()
                    ->where('id', $idSessao)
                    ->where('id_depto_prestador_servico', $post['id_depto_prestador_servico'][$k] ?? null)
                    ->where('id_profissional_alocado', $post['id_profissional_alocado'][$k] ?? null)
                    ->group_end();
            }
            $oldData = $oldData->group_end();
        }
        $oldData = $oldData->findAll();

        if ($oldData) {
            exit(json_encode(['erro' => "Alguns profissionais já estão alocados nesta data de evento.\nMude a data, o departamento ou o profissional, ou clique em \"Salvar\""]));
        }

        $this->ajax_add();
    }

    //--------------------------------------------------------------------

    public function salvar_relatorio_pagamento()
    {
        $idProfissional = $this->input->post('id_profissional');
        $idsProfissionais = $idProfissional ? [$idProfissional] : $this->input->post('ids_profissional');
        if (empty($idsProfissionais)) {
            exit(json_encode(['erro' => 'Nenhum profissional encontrado']));
        }
        $idCliente = $this->input->post('id_cliente');
        $mes = $this->input->post('mes_referencia');
        $ano = $this->input->post('ano_referencia');
//        $valorTotal = $this->input->post('valor_total');
        $observacoes = $this->input->post('observacoes');

        $this->load->model('icom_sessao_pagamento_model', 'IcomSessaoPagamentoModel');

        $pagamentos = $this->IcomSessaoPagamentoModel
            ->select('id, id_profissional, valor_total')
            ->where('id_cliente', $idCliente)
            ->where('mes', $mes)
            ->where('ano', $ano)
            ->where_in('id_profissional', $idsProfissionais + [0])
            ->findAll();
        $profissionais = array_column($pagamentos, 'id_profissional', 'id');
        $valoresPagamento = array_column($pagamentos, 'valor_total', 'id');

        $data = [];
        foreach ($profissionais as $id => $idProfissional) {
            $data[] = [
                'id' => $id,
                'id_profissional' => $idProfissional,
                'id_cliente' => $idCliente,
                'mes' => $mes,
                'ano' => $ano,
                'valor_pagamento' => floatval($valoresPagamento[$id] ?? 0),
                'observacoes' => $observacoes,
            ];
        }

        $this->db->trans_start();
        foreach ($data as $row) {
            $this->IcomSessaoPagamentoModel->saveOrFail($row);
        }
        $this->db->trans_complete();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_pagamento()
    {
        $this->load->model('icom_sessao_pagamento_model', 'IcomSessaoPagamentoModel');
        $post = $this->input->post();
        unset($post['nome_profissional'], $post['nome_cliente'], $post['mes_ano_referencia']);
        $this->load->library('entities');
        $data = $this->entities->create('IcomSessaoPagamento', $post);
        $this->IcomSessaoPagamentoModel->updateOrFail($data->id, $data);
        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_sessao_pagamento()
    {
        $this->load->model('icom_sessao_pagamento_model', 'IcomSessaoPagamentoModel');
        if ($this->IcomSessaoPagamentoModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->IcomSessaoPagamentoModel->errors()]));
        }
        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    private function setDadosRequisicao(): array
    {
        $dadosEvento = $this->input->post();
        $dadosEvento['data_evento'] = strToDate($dadosEvento['data_evento']);
        if (isset($dadosEvento['semanas_recursao'])) {
            $dadosEvento['semanas_recursao'] = implode(',', array_filter($dadosEvento['semanas_recursao']));
        }
        $dadosEvento['data_inicio_recursao'] = isset($dadosEvento['tipo_recursao']) ? strToDate($dadosEvento['data_evento']) : null;
        $dadosEvento['data_inicio_recursao_periodo'] = strToDate($dadosEvento['data_inicio_recursao_periodo'] ?? '');
        if (strlen($dadosEvento['data_inicio_recursao']) == 0) {
            $dadosEvento['data_inicio_recursao'] = $dadosEvento['data_inicio_recursao_periodo'];
        } elseif (strlen($dadosEvento['data_inicio_recursao_periodo']) == 0) {
            $dadosEvento['data_inicio_recursao_periodo'] = $dadosEvento['data_inicio_recursao'];
        }
        $dadosEvento['data_termino_recursao'] = strToDate($dadosEvento['data_termino_recursao'] ?? '');
        $dadosEvento['data_termino_recursao_periodo'] = strToDate($dadosEvento['data_termino_recursao_periodo'] ?? '');
        if (strlen($dadosEvento['data_termino_recursao']) == 0) {
            $dadosEvento['data_termino_recursao'] = $dadosEvento['data_termino_recursao_periodo'];
        } elseif (strlen($dadosEvento['data_termino_recursao_periodo']) == 0) {
            $dadosEvento['data_termino_recursao_periodo'] = $dadosEvento['data_termino_recursao'];
        }
        $dadosEvento['qtde_horas'] = strToFloat($dadosEvento['qtde_horas']);
        if (array_key_exists('valor_desconto', $dadosEvento)) {
            $dadosEvento['valor_desconto'] = strToFloat($dadosEvento['valor_desconto']);
        }
        $dadosEvento['valor_faturamento'] = strToFloat($dadosEvento['valor_faturamento']);
        if (array_key_exists('custo_operacional', $dadosEvento)) {
            $dadosEvento['custo_operacional'] = strToFloat($dadosEvento['custo_operacional']);
        }
        if (array_key_exists('custo_impostos', $dadosEvento)) {
            $dadosEvento['custo_impostos'] = strToFloat($dadosEvento['custo_impostos']);
        }
        if (isset($dadosEvento['data_cancelamento'])) {
            $dadosEvento['data_cancelamento'] = strToDate($dadosEvento['data_cancelamento']);
        }
        unset($dadosEvento['dupla']);
        unset($dadosEvento['evento_recursivo']);
        unset($dadosEvento['id_sessao']);
        unset($dadosEvento['data_inicio_recursao_periodo']);
        unset($dadosEvento['data_termino_recursao_periodo']);
        unset($dadosEvento['eventos_recursivos_posteriores']);
        unset($dadosEvento['id_depto_prestador_servico']);
        unset($dadosEvento['id_profissional_alocado']);
        unset($dadosEvento['valor_faturamento_profissional']);
        unset($dadosEvento['valor_pagamento_profissional']);

        $this->IcomSessaoLibrasModel->setValidationRule('id_cliente', 'required|is_natural_no_zero|max_length[11]');
        $this->IcomSessaoLibrasModel->setValidationLabel('status', 'Status');
        $this->IcomSessaoLibrasModel->setValidationLabel('data_cancelamento', 'Data Cancelamento');
        $this->IcomSessaoLibrasModel->setValidationLabel('hora_cancelamento', 'Horário Cancelamento');
        $this->IcomSessaoLibrasModel->setValidationLabel('id_cliente', 'Cliente');
        $this->IcomSessaoLibrasModel->setValidationLabel('id_produto', 'Produto');
        $this->IcomSessaoLibrasModel->setValidationLabel('codigo_contrato', 'Contrato');
        $this->IcomSessaoLibrasModel->setValidationLabel('data_evento', 'Data Evento');
        $this->IcomSessaoLibrasModel->setValidationLabel('horario_inicio', 'Horário Início');
        $this->IcomSessaoLibrasModel->setValidationLabel('horario_termino', 'Horário Término');
        $this->IcomSessaoLibrasModel->setValidationLabel('qtde_horas', 'Qtde. Horas');
        $this->IcomSessaoLibrasModel->setValidationLabel('valor_desconto', 'Desconto');
        $this->IcomSessaoLibrasModel->setValidationLabel('valor_faturamento', 'Valor a ser Faturado');
        $this->IcomSessaoLibrasModel->setValidationLabel('custo_operacional', 'Custo Operacional');
        $this->IcomSessaoLibrasModel->setValidationLabel('custo_impostos', 'Impostos');
        $this->IcomSessaoLibrasModel->setValidationLabel('titulo_evento', 'Título do Evento');
        $this->IcomSessaoLibrasModel->setValidationLabel('local_evento', 'Local do Evento');
        $this->IcomSessaoLibrasModel->setValidationLabel('requisitante_evento', 'Requisitante');
        $this->IcomSessaoLibrasModel->setValidationLabel('observacoes', 'Observações Sobre o Evento');

        if ($this->IcomSessaoLibrasModel->validate($dadosEvento) == false) {
            return [];
        }

        return $dadosEvento;
    }

    //--------------------------------------------------------------------

    private function setDadosProfissionais(): array
    {
        $dadosProfissionais = [];
        $dadosValidacao = [];
        $post = $this->input->post();
        $idSessoes = $post['id_sessao'] ?? [];

        if ($post['dupla'] and count($idSessoes) != 2) {
            exit(json_encode(['erro' => 'Eventos em dupla devem conter 2 profissionais.']));
        }

        foreach ($idSessoes as $k => $idSessao) {
            $dadosProfissionais[$k] = [
                'id' => $idSessao ?: null,
                'id_depto_prestador_servico' => $post['id_depto_prestador_servico'][$k],
                'id_profissional_alocado' => $post['id_profissional_alocado'][$k],
                'valor_faturamento_profissional' => $post['valor_faturamento_profissional'][$k],
                'valor_pagamento_profissional' => $post['valor_pagamento_profissional'][$k],
            ];

            $dadosValidacao['id_depto_prestador_servico_' . $k] = $post['id_depto_prestador_servico'][$k];
            $dadosValidacao['id_profissional_alocado_' . $k] = $post['id_profissional_alocado'][$k];
            $dadosValidacao['valor_faturamento_profissional_' . $k] = strToFloat($post['valor_faturamento_profissional'][$k]);
            $dadosValidacao['valor_pagamento_profissional_' . $k] = strToFloat($post['valor_pagamento_profissional'][$k]);

            $this->IcomSessaoLibrasModel->setValidationRule('id_depto_prestador_servico_' . $k, 'required|is_natural_no_zero|max_length[11]');
            $this->IcomSessaoLibrasModel->setValidationRule('id_profissional_alocado_' . $k, 'required|is_natural_no_zero|max_length[11]');
            $this->IcomSessaoLibrasModel->setValidationRule('valor_faturamento_profissional_' . $k, 'required|numeric|max_length[11]');
            $this->IcomSessaoLibrasModel->setValidationRule('valor_pagamento_profissional_' . $k, 'required|numeric|max_length[11]');

            $this->IcomSessaoLibrasModel->setValidationLabel('id_depto_prestador_servico_' . $k, 'Departamento do Prestador de Serviço #' . ($k + 1));
            $this->IcomSessaoLibrasModel->setValidationLabel('id_profissional_alocado_' . $k, 'Nome do Profissional Alocado(a) #' . ($k + 1));
            $this->IcomSessaoLibrasModel->setValidationLabel('valor_faturamento_profissional_' . $k, 'Valor a ser Faturado pelo Profissional #' . ($k + 1));
            $this->IcomSessaoLibrasModel->setValidationLabel('valor_pagamento_profissional_' . $k, 'Valor a ser Pago ao Profissional #' . ($k + 1));
        }

        if ($this->IcomSessaoLibrasModel->validate($dadosValidacao) == false) {
            return [];
        }

        return $dadosProfissionais;
    }

    //--------------------------------------------------------------------

    private function setEventosDosProfissionais($dadosEvento, $dadosProfissionais): array
    {
        if (empty($dadosEvento) or empty($dadosProfissionais)) {
            exit(json_encode(['erro' => $this->IcomSessaoLibrasModel->errors()]));
        }

        $this->IcomSessaoLibrasModel->skipValidation();

        $eventosPorProfissionais = [];
        $this->load->library('entities');
        foreach ($dadosProfissionais as $dadosProfissional) {
            $row = $dadosEvento;
            foreach ($dadosProfissional as $k => $v) {
                $row[$k] = $v;
            }
            $eventosPorProfissionais[] = $this->entities->create('IcomSessaoLibras', $row);
        }

        return $eventosPorProfissionais;
    }

    //--------------------------------------------------------------------

    /**
     * @throws Exception
     */
    private function setEventosRecursivos($dadosEvento, $eventosPorProfissionais): array
    {
        $datasRecursivas = $this->calcularDatasRecursivas($dadosEvento);
        if (empty($datasRecursivas)) {
            return $eventosPorProfissionais;
        }

        $dataInicio = $datasRecursivas[0];
        $dataTermino = $datasRecursivas[count($datasRecursivas) - 1];
        $oldEventosRecursivos = [];

        $data = $this->IcomSessaoLibrasModel
            ->select('id_recursao')
            ->findOne($dadosEvento['id']);

        $oldData = $this->IcomSessaoLibrasModel
            ->select('id, data_evento, id_profissional_alocado')
            ->where('id_recursao', $data->id_recursao ?? '')
            ->where('id_recursao IS NOT NULL')
            ->where("data_evento BETWEEN '$dataInicio' AND '$dataTermino'", null, false)
            ->order_by('data_evento', 'asc')
            ->findAll();

        foreach ($oldData as $oldRow) {
            $oldEventosRecursivos[$oldRow->id_profissional_alocado][$oldRow->data_evento] = $oldRow->id;
        }
        $eventosRecursivos = [];
        foreach ($datasRecursivas as $dataRecursiva) {
            foreach ($eventosPorProfissionais as $eventoDoProfissional) {
                $row = clone $eventoDoProfissional;
                $row->id = $oldEventosRecursivos[$row->id_profissional_alocado][$dataRecursiva] ?? null;
                $row->data_evento = $dataRecursiva;
                $eventosRecursivos[] = $row;
            }
        }

        return $eventosRecursivos;
    }

    //--------------------------------------------------------------------

    /**
     * @throws Exception
     */
    private function calcularDatasRecursivas(array $rows = []): array
    {
        $dataInicioRecursaoPeriodo = strToDate($this->input->post('data_inicio_recursao_periodo'));
        $dataTerminoRecursaoPeriodo = strToDate($this->input->post('data_termino_recursao_periodo'));
        $eventosRecursivosPosteriores = $this->input->post('eventos_recursivos_posteriores');
        $tipoRecursao = $rows['tipo_recursao'] ?? null;
        $dataInicio = $dataInicioRecursaoPeriodo ?: $rows['data_inicio_recursao'];
        $dataTermino = $dataTerminoRecursaoPeriodo ?: $rows['data_termino_recursao'];
        if ($rows['id']) {
            $dataInicio = $rows['data_evento'];
        }
        if ($rows['id'] and !empty($eventosRecursivosPosteriores) == false) {
            $dataTermino = $rows['data_evento'];
        }
        $qtdeRecursoes = isset($rows['qtde_recursoes']) ? ($rows['qtde_recursoes'] ?: '1') : 0;
        $semanasRecursao = $rows['semanas_recursao'] ?? null;
        if ($semanasRecursao == '8') {
            $semanasRecursao = date('w', strtotime($dataInicio)) + 1;
        } elseif ($tipoRecursao == '1' or ($tipoRecursao == '3' and empty($semanasRecursao))) {
            $semanasRecursao = '0';
        }
        $semanas = array_intersect(explode(',', $semanasRecursao), range(0, 7));

        if (!($dataInicio and $qtdeRecursoes and $tipoRecursao and $semanas and $dataTermino)) {
            return [];
        }

        $inicio = new DateTime($dataInicio);
        $termino = new DateTime($dataTermino);
        $intervalo = 'P' . $qtdeRecursoes;
        switch ($tipoRecursao) {
            case '2':
                $intervalo .= 'W';
                break;
            case '3':
                $intervalo .= 'M';
                break;
            case '1':
            default:
                $intervalo .= 'D';
                break;
        }

        $data = [];

        if ($tipoRecursao === '1') {

            while ($inicio <= $termino) {
                $data[] = $inicio->format('Y-m-d');
                $inicio->add(new DateInterval($intervalo));
            }

        } elseif ($tipoRecursao === '2') {

            while ($inicio <= $termino) {
                $proximaData = clone $inicio;
                $proximaData->add(new DateInterval($intervalo));

                for ($i = 0; $i < 7; $i++) {
                    if (in_array(((int)$inicio->format('w') + 1), $semanas)) {
                        $data[] = $inicio->format('Y-m-d');
                    }
                    $inicio->modify('+1 day');
                    if ($inicio > $termino) {
                        break 2;
                    }
                }
                $inicio = $proximaData;
            }

        } elseif ($tipoRecursao === '3') {

            $diaInicial = $inicio->format('d');
            $semanaInicial = $semanas[0] ? $inicio->format('w') : null;

            while ($inicio <= $termino) {
                $data[] = $inicio->format('Y-m-d');
                $proximaData = clone $inicio;
                $proximaData->setDate((int)$inicio->format('Y'), (int)$inicio->format('m'), 1);
                $proximaData->add(new DateInterval($intervalo));
                if ($semanaInicial) {
                    for ($i = 0; $i < 7; $i++) {
                        if ($proximaData->format('w') == $semanaInicial) {
                            break;
                        }
                        $proximaData->modify('+1 day');
                    }
                } else {
                    $proximaData->setDate((int)$proximaData->format('Y'), (int)$proximaData->format('m'), (int)min($diaInicial, $proximaData->format('t')));
                }
                $inicio = $proximaData;
            }
        }

        return $data;
    }

    //--------------------------------------------------------------------

    public function validar_senha_exclusao()
    {
        $senhaExclusao = $this->input->post('senha_exclusao');
        if (strlen($senhaExclusao) == 0) {
            exit(json_encode(['erro' => 'Senha obrigatória']));
        } elseif ($senhaExclusao !== 'libras2020') {
            exit(json_encode(['erro' => 'Senha inválida']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir()
    {
        $id = $this->input->post('id');
        $senhaExclusao = $this->input->post('senha_exclusao');
        $recursao = $this->input->post('recursao');
        $dataInicio = $this->input->post('data_inicio');
        $dataTermino = $this->input->post('data_termino');

        if (strlen($senhaExclusao) == 0) {
            exit(json_encode(['erro' => 'Senha obrigatória']));
        } elseif ($senhaExclusao !== 'libras2020') {
            exit(json_encode(['erro' => 'Senha inválida']));
        }

        if ($recursao === '4') {
            $dataInicio = strToDate((string)$dataInicio);
            $dataTermino = strToDate((string)$dataTermino);
            $this->load->library('form_validation');
            $this->form_validation->set_rules('data_inicio', 'Data Início', 'required|valid_date');
            $this->form_validation->set_rules('data_termino', 'Data Término', 'required|valid_date|after_or_equal_date[data_inicio]');
            if ($this->form_validation->run() == false) {
                exit(json_encode(['erro' => 'O intervalo de datas para a exclusão é inválido.']));
            }
        }

        $this->load->model('icom_sessao_libras_model', 'IcomSessaoLibrasModel');

        $eventoOriginal = $this->IcomSessaoLibrasModel->findOne($id);

        $produto = $this->db
            ->where('id', $eventoOriginal->id_produto)
            ->get('icom_produtos')
            ->row();

        $qb = $this->db->select('id');
        if ($eventoOriginal->id_recursao) {
            if ($recursao !== '1' or $produto->dupla) {
                $qb->where('id_recursao', $eventoOriginal->id_recursao);
            }
            if ($recursao === '2') {
                $qb->where("data_evento BETWEEN '$eventoOriginal->data_inicio_recursao' AND '$eventoOriginal->data_evento'");
            } elseif ($recursao === '3') {
                $qb->where("data_evento BETWEEN '$eventoOriginal->data_evento' AND '$eventoOriginal->data_termino_recursao'");
            } elseif ($recursao === '4') {
                $qb->where("data_evento BETWEEN '$dataInicio' AND '$dataTermino'");
            } elseif ($produto->dupla) {
                $qb->where('data_evento', $eventoOriginal->data_evento);
            }
        }
        if ($produto->dupla) {
            $qb->where('id_produto', $eventoOriginal->id_produto)
                ->where('id_cliente', $eventoOriginal->id_cliente)
                ->where('codigo_contrato', $eventoOriginal->codigo_contrato)
                ->where('data_inicio_recursao', $eventoOriginal->data_inicio_recursao)
                ->where('data_termino_recursao', $eventoOriginal->data_termino_recursao);
        } elseif ($recursao === '1') {
            $qb->where('id', $eventoOriginal->id);
        }
        $eventos = $qb
            ->get('icom_sessoes_libras')
            ->result();

        $this->db->trans_start();

        foreach ($eventos as $row) {
            $this->IcomSessaoLibrasModel->delete($row->id) or exit(json_encode(['erro' => $this->IcomSessaoLibrasModel->errors()]));
        }

        $this->db->trans_complete();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluirEventoFuncionario()
    {
        $this->load->model('icom_sessao_libras_model', 'IcomSessaoLibrasModel');
        $this->load->model('icom_sessao_pagamento_model', 'IcomSessaoPagamentoModel');
        $this->db->trans_start();
        $evento = $this->IcomSessaoLibrasModel
            ->where('id', $this->input->post('id'))
            ->findOne();
        $this->IcomSessaoLibrasModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSessaoLibrasModel->errors()]));
        $this->IcomSessaoPagamentoModel
            ->where([
                'id_profissional' => $evento->id_profissional_alocado,
                'id_cliente' => $evento->id_cliente,
                'data_evento' => $evento->data_evento,
                'horario_inicio' => $evento->horario_inicio,
                'horario_termino' => $evento->horario_termino,
            ])->delete();
        $this->db->trans_complete();
        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_faturamento()
    {
        $this->load->model('icom_faturamento_solicitacao_model', 'IcomFaturamentoSolicitacaoModel');

        if ($this->IcomFaturamentoSolicitacaoModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->IcomFaturamentoSolicitacaoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_pagamento()
    {
        $this->load->model('icom_pagamento_solicitacao_model', 'IcomPagamentoSolicitacaoModel');

        if ($this->IcomPagamentoSolicitacaoModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->IcomPagamentoSolicitacaoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_faturamento_aprovacoes()
    {
        $this->load->model('icom_faturamento_aprovacao_model', 'IcomFaturamentoAprovacaoModel');

        if ($this->IcomFaturamentoAprovacaoModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->IcomFaturamentoAprovacaoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_pagamento_aprovacoes()
    {
        $this->load->model('icom_pagamento_aprovacao_model', 'IcomPagamentoAprovacaoModel');

        if ($this->IcomPagamentoAprovacaoModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->IcomPagamentoAprovacaoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#sessoes thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#sessoes thead tr, #medicao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#sessoes tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio(true));

        $this->load->library('Calendar');

        $mesAno = $this->calendar->get_month_name(date('m')) . '/' . date('Y');

        $this->m_pdf->pdf->Output('Gestão Comercial - Sessões de Libras_' . $mesAno . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function relatorio($isPdf = false)
    {
        $data = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row_array();

        $data['rows'] = $this->db
            ->select('nome, contato_principal, telefone_contato_principal, email_contato_principal')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('icom_sessoes_libras')
            ->result();

        $data['data'] = date('d/m/Y');

        $data['is_pdf'] = $isPdf === true;

        if ($data['is_pdf']) {
            return $this->load->view('icom/pdf_sessoes', $data, true);
        }

        $this->load->view('icom/relatorio_sessoes', $data);
    }

    //--------------------------------------------------------------------

    public function solicitacao_faturamento($isPdf = false)
    {
        $get = $this->input->get();
        $observacoesImpresso = $get['obs'] ?? null;
        unset($get['obs']);
        $recuperar = $get['recuperar'] ?? 0;

        $empresa = $this->db
            ->select('foto, foto_descricao, email, telefone')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        if ($recuperar) {
            $faturamento = null;
        } else {
            $faturamento = $this->db
                ->select('a.id, a.id_cliente, b.nome AS nome_cliente, a.cnpj, a.endereco, a.telefone, a.email')
                ->select('a.contato, a.email_secundario, a.contato_secundario, a.condicoes_pagamento, a.centro_custo')
                ->select(["DATE_FORMAT(a.data_validacao, '%d/%m/%Y') AS data_validacao"], false)
                ->select('a.total_sessoes, a.valor_total, a.assinatura_validador, a.telefone_validador')
                ->select('a.email_validador, a.assinatura, a.mes_referencia, a.ano_referencia', false)
                ->select('IF(a.valor_hora_contratado IS NULL, b.valor_contratual_mensal, NULL) AS valor_contratual_mensal', false)
                ->select('IFNULL(a.valor_hora_contratado, b.valor_contratual_mensal) AS valor_hora_contratado', false)
                ->select('a.valor_minutos_excedidos, a.qtde_horas_contratadas, b.observacoes AS observacoes_cliente')
                ->select('a.qtde_minutos_excedentes, a.valor_faturamento_excedente, a.observacoes, a.bloqueado')
                ->select('b.id_profissional, c.operacao_conta_bancaria, c.nome_banco, c.agencia_bancaria, c.conta_bancaria, c.chave_pix')
                ->join('icom_clientes b', 'b.id = a.id_cliente')
                ->join('usuarios c', array_key_exists('profissional', $get) ? "c.id = '{$get['profissional']}'" : 'c.id = b.id_profissional')
                ->where_in('a.id_cliente', $get['cliente'] ?? [0])
                ->where('a.mes_referencia', $get['mes'])
                ->where('a.ano_referencia', $get['ano'])
                ->get('icom_faturamentos_solicitacoes a')
                ->row();
        }

        if (empty($faturamento) or $recuperar) {
            $faturamento = $this->db
                ->select('b.id, a.id AS id_cliente, a.nome AS nome_cliente, a.cpf, a.endereco, b.telefone', false)
                ->select('a.email_contato_principal AS email, a.email_contato_secundario AS email_secundario')
                ->select('a.contato_principal  AS contato, a.contato_secundario AS contato_secundario, a.valor_contratual_mensal')
                ->select('a.valor_contratual_mensal AS valor_hora_contratado, a.valor_minutos_excedidos, a.qtde_horas_contratadas', false)
                ->select('a.condicoes_pagamento, a.centro_custo, NULL AS data_validacao, NULL AS qtde_minutos_excedentes, 0 AS valor_faturamento_excedente', false)
                ->select('NULL AS total_sessoes, NULL AS valor_total, a.contato_secundario AS assinatura_validador, a.observacoes AS observacoes_cliente', false)
                ->select('a.telefone_contato_secundario AS telefone_validador, a.email_contato_secundario AS email_validador, NULL AS assinatura, NULL AS observacoes, NULL AS bloqueado', false)
                ->select('a.id_profissional, d.operacao_conta_bancaria, d.nome_banco, d.agencia_bancaria, d.conta_bancaria, d.chave_pix')
                ->join('icom_faturamentos_solicitacoes b', "b.id_cliente = a.id AND b.mes_referencia = '{$get['mes']}' AND b.ano_referencia = '{$get['ano']}'", 'left')
                ->join('icom_propostas c', "c.id_cliente = a.id AND DATE_FORMAT(c.data_entrega, '%Y.%m') <= '{$get['ano']}-{$get['mes']}'", 'left')
                ->join('usuarios d', array_key_exists('profissional', $get) ? "d.id = '{$get['profissional']}'" : 'd.id = a.id_profissional')
                ->where_in('a.id', $get['cliente'] ?? [0])
                ->group_by('a.id')
                ->get('icom_clientes a')
                ->row();
        }

        $qb = $this->db
            ->select(["a.id, d.nome AS nome_cliente, DATE_FORMAT(a.data_evento, '%d/%m/%Y') AS data_evento, b.nome AS nome_produto"], false)
            ->select('a.qtde_horas AS qtde_sessoes, a.titulo_evento, a.requisitante_evento, a.observacoes, c.nome AS nome_solicitante', false)
            ->select(['IFNULL(a.valor_faturamento, IFNULL(e.valor_faturamento, a.valor_faturamento_profissional)) / GREATEST(0.0001, a.qtde_horas) AS valor_hora'], false)
            ->select(['IFNULL(a.valor_faturamento, IFNULL(e.valor_faturamento, a.valor_faturamento_profissional)) AS valor_total'], false)
            ->select(['a.horario_inicio, a.horario_termino, c.foto, c.foto_descricao'], false)
            ->select('NULL AS data_validacao, NULL AS assinatura_validador, a.id_profissional_alocado', false)
            ->join('icom_produtos b', 'b.id = a.id_produto')
            ->join('icom_clientes d', 'd.id = a.id_cliente')
            ->join('icom_clientes_produtos e', 'e.id_cliente = d.id AND e.id_produto = b.id', 'left')
            ->join('usuarios c', 'c.id = a.id_profissional_alocado', 'left');
        if (array_key_exists('cliente', $get)) {
            $qb->where_in('a.id_cliente', $get['cliente'] ?? [0]);
        }
        $subqueryEventos1 = $qb
            ->group_start()
            ->where('b.dupla', null)
            ->or_where('b.dupla != 1')
            ->group_end()
            ->where('MONTH(a.data_evento)', $get['mes'])
            ->where('YEAR(a.data_evento)', $get['ano'])
            ->where_in('a.status', [2, 4, 5])
            ->group_by('a.id')
            ->get_compiled_select('icom_sessoes_libras a');

        $qb = $this->db
            ->select(["a.id, d.nome AS nome_cliente, DATE_FORMAT(a.data_evento, '%d/%m/%Y') AS data_evento, b.nome AS nome_produto"], false)
            ->select('a.qtde_horas AS qtde_sessoes, a.titulo_evento, a.requisitante_evento, a.observacoes', false)
            ->select(["GROUP_CONCAT(TRIM(c.nome) ORDER BY c.nome ASC SEPARATOR ', ') AS nome_solicitante"], false)
            ->select(['IFNULL(SUM(a.valor_faturamento_profissional), IFNULL(a.valor_faturamento, SUM(e.valor_faturamento) / GREATEST(1, COUNT(a.id)))) / GREATEST(0.0001, a.qtde_horas) AS valor_hora'], false)
            ->select(['IFNULL(SUM(a.valor_faturamento_profissional), IFNULL(a.valor_faturamento, SUM(e.valor_faturamento) / GREATEST(1, COUNT(a.id)))) AS valor_total'], false)
            ->select(['MIN(a.horario_inicio) AS horario_inicio, MAX(a.horario_termino) AS horario_termino, c.foto, c.foto_descricao'], false)
            ->select('NULL AS data_validacao, NULL AS assinatura_validador, a.id_profissional_alocado', false)
            ->join('icom_produtos b', 'b.id = a.id_produto')
            ->join('icom_clientes d', 'd.id = a.id_cliente')
            ->join('icom_clientes_produtos e', 'e.id_cliente = d.id AND e.id_produto = b.id', 'left')
            ->join('usuarios c', 'c.id = a.id_profissional_alocado', 'left')
            ->where('b.dupla', 1);
        if (array_key_exists('cliente', $get)) {
            $qb->where_in('a.id_cliente', $get['cliente'] ?? [0]);
        }
        $subqueryEventos2 = $qb
            ->where('MONTH(a.data_evento)', $get['mes'])
            ->where('YEAR(a.data_evento)', $get['ano'])
            ->where_in('a.status', [2, 4, 5])
            ->group_by(['a.data_evento', 'a.id_recursao', 'b.id', 'd.id', 'a.horario_inicio', 'a.horario_termino'])
            ->get_compiled_select('icom_sessoes_libras a');

        $eventos = $this->db
            ->query("SELECT s.*,
						    CONCAT(DATE_FORMAT(MIN(s.horario_inicio), '%H:%i'), ' | ', DATE_FORMAT(MAX(s.horario_termino), '%H:%i')) AS horario_inicio_termino 
					 FROM (($subqueryEventos1) UNION ($subqueryEventos2)) s
					 GROUP BY s.id
					 ORDER BY s.data_evento ASC,
							  s.horario_inicio ASC, 
							  s.horario_termino ASC, 
							  s.requisitante_evento ASC, 
							  s.titulo_evento ASC, 
							  s.nome_solicitante ASC")
            ->result();

        if (empty($eventos)) {
            $eventos = [];
        }

        if (is_null($faturamento->id) or $recuperar) {
            $faturamento->mes_referencia = $get['mes'];
            $faturamento->ano_referencia = $get['ano'];
            $faturamento->total_sessoes = array_sum(array_column($eventos, 'qtde_sessoes'));
            $faturamento->qtde_minutos_excedentes = ($faturamento->total_sessoes - $faturamento->qtde_horas_contratadas) * 60;
            $faturamento->qtde_minutos_excedentes = 0;
            $faturamento->valor_faturamento_excedente = 0;
            $faturamento->valor_hora = array_sum(array_column($eventos, 'valor_hora'));
        }

        $this->load->library('calendar');

        $faturamento->foto = $eventos[0]->foto ?? $empresa->foto;
        $faturamento->foto_descricao = $eventos[0]->foto_descricao ?? $empresa->foto_descricao;
        $faturamento->nome_mes_referencia = $this->calendar->get_month_name($get['mes']);
        $faturamento->total_horas = array_sum(array_column($eventos, 'qtde_sessoes'));
        if (count($eventos) == 0) {
            $faturamento->valor_franquia = $recuperar ? $faturamento->valor_hora_contratado : $faturamento->valor_total;
        } elseif (is_null($faturamento->id) or $recuperar) {
            $faturamento->valor_franquia = max($faturamento->valor_hora_contratado, array_sum(array_column($eventos, 'valor_total')));
        } else {
            $faturamento->valor_franquia = $faturamento->valor_hora_contratado * $faturamento->qtde_horas_contratadas;
        }
        if (!is_null($faturamento->valor_contratual_mensal)) {
            $faturamento->valor_hora_contratado /= max($faturamento->qtde_horas_contratadas, 1);
        }
        if (is_null($faturamento->id) or $recuperar) {
            $faturamento->valor_total = $faturamento->valor_franquia + $faturamento->valor_faturamento_excedente;
        }

        $recuperar = (int)(!$recuperar);
        $get['recuperar'] = $recuperar;

        $data = [
            'empresa' => $empresa,
            'faturamento' => $faturamento,
            'eventos' => $eventos,
            'recuperar' => $recuperar,
            'is_pdf' => $isPdf === true,
            'data_atual' => date('d') . ' de ' . $this->calendar->get_month_name(date('m')) . ' de ' . date('Y'),
            'query_string' => http_build_query($get),
            'observacoes' => $get['observacoes'] ?? null,
            'observacoes_impresso' => $observacoesImpresso,
        ];

        $get['recuperar'] = (int)(!$recuperar);
        $get['obs'] = $isPdf === true ? $observacoesImpresso : 1;
        $data['query_string_pdf'] = http_build_query($get);

        if ($isPdf === true) {
            return $this->load->view('icom/relatorio_solicitacao_faturamento', $data, true);
        }

        $this->load->view('icom/relatorio_solicitacao_faturamento', $data);
    }

    //--------------------------------------------------------------------

    public function validar_solicitacao_faturamento()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomFaturamentoSolicitacao', $this->input->post());

        $data->data_validacao = date('Y-m-d');
        $data->assinatura_validador = $this->session->userdata('nome');

        $this->load->model('icom_faturamento_solicitacao_model', 'IcomFaturamentoSolicitacaoModel');

        $this->IcomFaturamentoSolicitacaoModel->save($data) or exit(json_encode(['erro' => $this->IcomFaturamentoSolicitacaoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar_solicitacao_faturamento()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomFaturamentoSolicitacao', $this->input->post());

        $this->load->model('icom_faturamento_solicitacao_model', 'IcomFaturamentoSolicitacaoModel');

        $this->IcomFaturamentoSolicitacaoModel->save($data->toArray()) or exit(json_encode(['erro' => $this->IcomFaturamentoSolicitacaoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function imprimir_solicitacao_faturamento()
    {
        $this->gerarPdfFaturamento();
    }

    private function gerarPdfFaturamento($salvarPdf = false)
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table_faturamento thead tr th { font-size: 11px; padding: 5px; text-align: center; font-weight: bold; } ';
        $stylesheet .= '#table_faturamento thead tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#table_faturamento tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '#faturamento tr td { font-size: 13px; border-top: 1px solid #ddd} ';
        $stylesheet .= '.table thead th { font-size: 11px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '.table tbody td { font-size: 11px; padding: 5px; vertical-align: top; } ';
        $stylesheet .= '.table tbody td { font-size: 11px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->setTopMargin(80);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->solicitacao_faturamento(true));

        $this->load->library('Calendar');

        $mesAno = $this->calendar->get_month_name(date('m')) . ($salvarPdf ? '_' : '/') . date('Y');

        $get = $this->input->get();
        $recuperar = $get['recuperar'] ?? 0;
        if ($recuperar) {
            $faturamento = null;
        } else {
            $faturamento = $this->db
                ->select('b.nome AS nome_cliente, c.nome AS nome_profissional')
                ->join('icom_clientes b', 'b.id = a.id_cliente')
                ->join('usuarios c', 'c.id = b.id_profissional')
                ->where_in('a.id_cliente', $get['cliente'] ?? [])
                ->where('a.mes_referencia', $get['mes'])
                ->where('a.ano_referencia', $get['ano'])
                ->where('b.id_profissional', $get['profissional'])
                ->get('icom_faturamentos_solicitacoes a')
                ->row();
        }

        if (empty($faturamento) or $recuperar) {
            $faturamento = $this->db
                ->select('a.nome AS nome_cliente, d.nome AS nome_profissional', false)
                ->join('icom_faturamentos_solicitacoes b', "b.id_cliente = a.id AND b.mes_referencia = '{$get['mes']}' AND b.ano_referencia = '{$get['ano']}'", 'left')
                ->join('icom_propostas c', "c.id_cliente = a.id AND DATE_FORMAT(c.data_entrega, '%Y.%m') <= '{$get['ano']}-{$get['mes']}'", 'left')
                ->join('usuarios d', 'd.id = a.id_profissional')
                ->where_in('a.id', $get['cliente'] ?? [])
                ->where('a.id_profissional', $get['profissional'])
                ->group_by('a.id')
                ->get('icom_clientes a')
                ->row();
        }
        $cliente = $faturamento->nome_cliente ?? '';
        $profissional = $faturamento->nome_profissional ?? '';
        $nomePdf = implode('-', array_filter([$cliente, $profissional, $mesAno]));

        if ($salvarPdf) {
            $filename = "arquivos/temp/Pagamento - $nomePdf.pdf";
            $this->m_pdf->pdf->Output($filename, 'F');
            return is_file($filename) ? $filename : '';
        }
        $this->m_pdf->pdf->Output('Pagamento - ' . $nomePdf . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function enviar_faturamento_email()
    {
        $idClientes = $this->input->get('cliente');
        if (empty($idClientes)) {
            $idClientes = [0];
        }
        $clientes = $this->db
            ->select('email_contato_principal')
            ->where_in('id', $idClientes)
            ->get('icom_clientes')
            ->result_array();
        $clientes = array_column($clientes, 'email_contato_principal');
        if (empty($clientes)) {
            exit(json_encode(['erro' => 'Nenhum paciente encontrado.']));
        }
        $filename = $this->gerarPdfFaturamento(true);
        $this->load->library('email');
        $emailEnviado = $this->email
            ->from('sistema@rhsuite.com.br', 'RhSuite')
            ->to($clientes)
            ->subject('Relatório de Pagamento')
            ->message('Segue Relatório de Pagamento de suas Sessões de Psicologia.')
            ->attach($filename)
            ->send();
        unlink($filename);
        echo json_encode(['status' => $emailEnviado]);
    }

    //--------------------------------------------------------------------

    public function enviar_faturamento_whatsapp()
    {
        $filename = $this->gerarPdfFaturamento(true);
        $params = [
            'token' => 'YourToken',
            'to' => '16315555555',
            'document' => $filename,
            'filename' => '',
            'priority' => '',
            'message_id' => '',
        ];
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.alvochat.com/instance1199/messages/document',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => http_build_query($params),
            CURLOPT_HTTPHEADER => [
                'content-type: application/x-www-form-urlencoded',
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);
        unlink($filename);

        if ($err) {
            exit(json_encode(['erro' => $err]));
        }
        echo json_encode(['status' => $response]);
    }

    //--------------------------------------------------------------------

    public function solicitacao_pagamento($isPdf = false)
    {
        $get = $this->input->get();
        $recuperar = $get['recuperar'] ?? 0;

        $empresa = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $profissional = $this->db
            ->select('a.id AS id_pagamento, a.nome_solicitante, a.nota_fiscal, a.assinatura_validador, a.assinatura')
            ->select(["DATE_FORMAT(a.data_emissao, '%d/%m/%Y') AS data_emissao"], false)
            ->select(["DATE_FORMAT(a.data_validacao, '%d/%m/%Y') AS data_validacao, a.id_depto_prestador"], false)
            ->select('a.centro_custo, b.nome AS nome_depto_prestador_servico, a.mes_referencia, a.ano_referencia, a.valor_total, a.nota_fiscal')
            ->select('c.id, c.nome AS nome_profissional_alocado, c.cnpj, c.nome_banco, c.agencia_bancaria, c.conta_bancaria')
            ->join('empresa_departamentos b', 'b.id = a.id_depto_prestador')
            ->join('usuarios c', 'c.id = a.id_profissional_alocado')
            ->where('a.id_profissional_alocado', $get['profissional'])
            ->where('a.mes_referencia', $get['mes'])
            ->where('a.ano_referencia', $get['ano'])
            ->get('icom_pagamentos_solicitacoes a')
            ->row();

        if (empty($profissional) or $recuperar) {
            $profissional = $this->db
                ->select('f.nome AS nome_solicitante, c.centro_custo, b.nome AS nome_depto_prestador_servico', false)
                ->select('c.nome AS nome_profissional_alocado, c.cnpj, c.id, b.id AS id_depto_prestador', false)
                ->select('c.nome_banco, c.agencia_bancaria, c.conta_bancaria', false)
                ->select('e.id AS id_pagamento, e.mes_referencia, e.ano_referencia, e.valor_total, e.nota_fiscal, e.assinatura', false)
                ->select("DATE_FORMAT(e.data_emissao, '%d/%m/%Y') AS data_emissao", false)
                ->select("DATE_FORMAT(e.data_validacao, '%d/%m/%Y') AS data_validacao, e.assinatura_validador", false)
                ->join('empresa_departamentos b', 'b.id = a.id_depto_prestador_servico')
                ->join('usuarios c', 'c.id = a.id_profissional_alocado')
                ->join('icom_clientes d', 'd.id = a.id_cliente')
                ->join('icom_pagamentos_solicitacoes e', "e.id_profissional_alocado = c.id AND e.mes_referencia ='{$get['mes']}' AND e.ano_referencia ='{$get['ano']}'", 'left')
                ->join('usuarios f', "(f.id_depto = 9 OR f.depto = 'Libras') AND f.tipo = 'funcionario' AND f.nivel_acesso = 9", 'left')
                ->where('c.id', $get['profissional'])
                ->where('MONTH(a.data_evento)', $get['mes'])
                ->where('YEAR(a.data_evento)', $get['ano'])
                ->get('icom_sessoes_libras a')
                ->row();
        }

        $clientes = $this->db
            ->select(["DATE_FORMAT(a.data_evento, '%d/%m/%Y') AS data_evento"], false)
            ->select('b.nome_fantasia AS nome_cliente , COUNT(a.id) AS qtde_sessoes', false)
            ->select(["FORMAT(a.qtde_horas, 4, 'de_DE') AS qtde_horas"], false)
            ->select(["FORMAT(a.valor_pagamento_profissional, 2, 'de_DE') AS valor_total"], false)
            ->select(['SUM(a.qtde_horas) AS qtde_horas_original'], false)
            ->select(['SUM(a.valor_pagamento_profissional) AS valor_total_original'], false)
            ->join('icom_clientes b', 'b.id = a.id_cliente')
            ->join('icom_produtos c', 'c.id = a.id_produto')
            ->where('a.id_profissional_alocado', $get['profissional'])
            ->where('MONTH(a.data_evento)', $get['mes'])
            ->where('YEAR(a.data_evento)', $get['ano'])
            ->group_by('a.id')
            ->order_by('a.data_evento', 'asc')
            ->order_by('b.nome', 'asc')
            ->get('icom_sessoes_libras a')
            ->result();

        if (empty($profissional)) {
            $profissional = $this->db
                ->select('NULL AS id_pagamento, NULL AS nome_solicitante, a.centro_custo, b.nome AS nome_depto_prestador_servico', false)
                ->select('a.nome AS nome_profissional_alocado, a.cnpj, a.id, b.id AS id_depto_prestador, NULL AS data_emissao', false)
                ->select('a.nome_banco, a.agencia_bancaria, a.conta_bancaria, NULL AS nota_fiscal, NULL AS assinatura', false)
                ->join('empresa_departamentos b', 'b.id = a.id_depto')
                ->where('a.id', $get['profissional'])
                ->get('usuarios a')
                ->row();

            $profissional->data_validacao = date('d/m/Y');
            $profissional->assinatura_validador = $this->session->userdata('nome');
            $profissional->mes_referencia = $get['mes'];
            $profissional->ano_referencia = $get['ano'];
            $profissional->total_sessoes = array_sum(array_column($clientes, 'qtde_sessoes'));
        } else {
            $profissional->mes_referencia = $profissional->mes_referencia ?? $get['mes'];
            $profissional->ano_referencia = $profissional->ano_referencia ?? $get['ano'];
        }
        $profissional->total_horas = array_sum(array_column($clientes, 'qtde_horas_original'));
        $profissional->valor_total = array_sum(array_column($clientes, 'valor_total_original'));

        $this->load->library('calendar');

        $profissional->nome_mes_referencia = $this->calendar->get_month_name($get['mes']);

        $recuperar = (int)(!$recuperar);
        $get['recuperar'] = $recuperar;

        $data = [
            'empresa' => $empresa,
            'profissional' => $profissional,
            'clientes' => $clientes,
            'is_pdf' => $isPdf === true,
            'recuperar' => $recuperar,
            'meses' => [
                '01' => 'Janeiro',
                '02' => 'Fevereiro',
                '03' => 'Março',
                '04' => 'Abril',
                '05' => 'Maio',
                '06' => 'Junho',
                '07' => 'Julho',
                '08' => 'Agosto',
                '09' => 'Setembro',
                '10' => 'Outubro',
                '11' => 'Novembro',
                '12' => 'Dezembro',
            ],
            'data_atual' => date('d') . ' de ' . $this->calendar->get_month_name(date('m')) . ' de ' . date('Y'),
            'query_string' => http_build_query($get),
        ];

        if ($isPdf === true) {
            return $this->load->view('icom/relatorio_solicitacao_pagamento', $data, true);
        }

        $this->load->view('icom/relatorio_solicitacao_pagamento', $data);
    }

    //--------------------------------------------------------------------

    public function salvar_solicitacao_pagamento()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomPagamentoSolicitacao', $this->input->post());

        $this->load->model('icom_pagamento_solicitacao_model', 'IcomPagamentoSolicitacaoModel');

        $this->IcomPagamentoSolicitacaoModel->setValidationLabel('data_emissao', 'Data Emissão');
        $this->IcomPagamentoSolicitacaoModel->setValidationLabel('nome_solicitante ', 'Solicitante');
        $this->IcomPagamentoSolicitacaoModel->setValidationLabel('nota_fiscal', 'Nº Nota Fiscal');
        $this->IcomPagamentoSolicitacaoModel->setValidationLabel('mes_referencia', 'Mês Referência');
        $this->IcomPagamentoSolicitacaoModel->setValidationLabel('tipo_pagamento', 'Tipo Pagamento');
        $this->IcomPagamentoSolicitacaoModel->setValidationLabel('total_horas', 'Total Horas');
        $this->IcomPagamentoSolicitacaoModel->setValidationLabel('valor_total', 'Valor Total');
        $this->IcomPagamentoSolicitacaoModel->setValidationLabel('data_validacao', 'Assinatura');
        $this->IcomPagamentoSolicitacaoModel->setValidationLabel('assinatura_validador', 'Assinatura');
        $this->IcomPagamentoSolicitacaoModel->setValidationLabel('assinatura', 'Assinatura');

        $this->IcomPagamentoSolicitacaoModel->save($data) or exit(json_encode(['erro' => $this->IcomPagamentoSolicitacaoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function imprimir_solicitacao_pagamento()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#totalizacao thead tr th { font-size: 10px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#totalizacao thead tr, #totalizacao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#totalizacao tbody td { font-size: 10px; padding: 5px; } ';
        $stylesheet .= '#table thead th { font-size: 10px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 10px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->setTopMargin(50);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->solicitacao_pagamento(true));

        $this->load->library('Calendar');

        $mesAno = $this->calendar->get_month_name(date('m')) . '/' . date('Y');

        $this->m_pdf->pdf->Output('Solicitação de Pagamento - Sessões de Libras_' . $mesAno . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function consolidado_faturamento($isPdf = false)
    {
        $empresa = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $usuario = $this->db
            ->select('a.nome, a.email, b.nome AS departamento')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->get('usuarios a')
            ->row();

        $get = $this->input->get();
        $recuperar = $get['recuperar'] ?? 0;

        if ($recuperar) {
            $aprovacao = $this->db
                ->select('id, mes_referencia, ano_referencia')
                ->select('NULL AS nome_usuario_aprovador, NULL AS data_aprovacao', false)
                ->where('id_empresa', $this->session->userdata('empresa'))
                ->where('mes_referencia', $get['mes'])
                ->where('ano_referencia', $get['ano'])
                ->get('icom_faturamentos_aprovacoes')
                ->row();
        } else {
            $aprovacao = $this->db
                ->select('a.id, b.nome AS nome_usuario_aprovador')
                ->select('a.mes_referencia, a.ano_referencia, a.data_aprovacao')
                ->join('usuarios b', 'b.id = a.id_usuario_aprovador')
                ->where('a.id_empresa', $this->session->userdata('empresa'))
                ->where('a.mes_referencia', $get['mes'])
                ->where('a.ano_referencia', $get['ano'])
                ->get('icom_faturamentos_aprovacoes a')
                ->row();
        }

        if (empty($aprovacao)) {
            $aprovacao = new stdClass();
            $aprovacao->id = null;
            $aprovacao->nome_usuario_aprovador = null;
            $aprovacao->mes_referencia = $get['mes'];
            $aprovacao->ano_referencia = $get['ano'];
            $aprovacao->data_aprovacao = null;
        }

        $tipoCliente = $this->input->get('tipo_cliente');

        if (is_null($aprovacao->id)) {
            $faturamentos = $this->db
                ->select('b.nome, a.total_sessoes AS total_horas, a.valor_total, a.assinatura_validador, a.data_validacao')
                ->select('NULL AS id, NULL AS data_nova_validacao, NULL AS data_aprovacao, NULL AS data_faturado', false)
                ->join('icom_clientes b', 'b.id = a.id_cliente')
                ->where('a.mes_referencia', $get['mes'])
                ->where('a.ano_referencia', $get['ano'])
                ->group_start()
                ->where('b.tipo', $tipoCliente)
                ->or_where("CHAR_LENGTH('$tipoCliente') = 0")
                ->group_end()
                ->order_by('b.nome', 'asc')
                ->order_by('a.data_validacao', 'asc')
                ->get('icom_faturamentos_solicitacoes a')
                ->result();
        } else {
            $faturamentos = $this->db
                ->select('a.id, b.nome, a.total_horas, a.valor_total, a.assinatura_validador, a.data_validacao')
                ->select('a.data_nova_validacao, a.data_aprovacao, a.data_faturado', false)
                ->join('icom_clientes b', 'b.id = a.id_cliente')
                ->join('icom_faturamentos_aprovacoes c', 'c.id = a.id_aprovacao')
                ->where('c.mes_referencia', $get['mes'])
                ->where('c.ano_referencia', $get['ano'])
                ->group_start()
                ->where('b.tipo', $tipoCliente)
                ->or_where("CHAR_LENGTH('$tipoCliente') = 0")
                ->group_end()
                ->order_by('b.nome', 'asc')
                ->order_by('a.data_validacao', 'asc')
                ->get('icom_faturamentos_consolidados a')
                ->result();
        }

        $this->load->library('calendar');
        $aprovacao->nome_mes_referencia = $this->calendar->get_month_name($get['mes']);

        $get['recuperar'] = (int)(!$recuperar);

        $this->load->model('icom_cliente_model', 'IcomClienteModel');

        $totalHoras = array_sum(array_filter(array_column($faturamentos, 'total_horas')));
        $valorTotal = array_sum(array_filter(array_column($faturamentos, 'valor_total')));

        $data = [
            'aprovacao' => $aprovacao,
            'mes' => $get['mes'],
            'ano' => $get['ano'],
            'empresa' => $empresa,
            'usuario' => $usuario,
            'tipos_clientes' => ['' => 'Todos'] + $this->IcomClienteModel::TIPOS,
            'tipo_cliente' => $tipoCliente,
            'faturamentos' => $faturamentos,
            'total_horas' => $totalHoras,
            'valor_total' => $valorTotal,
            'is_pdf' => $isPdf === true,
            'recuperado' => $recuperar,
            'data_atual' => date('d') . ' de ' . $this->calendar->get_month_name(date('m')) . ' de ' . date('Y'),
            'query_string' => http_build_query($get),
        ];

        if ($isPdf === true) {
            return $this->load->view('icom/relatorio_consolidado_faturamento', $data, true);
        }

        $this->load->view('icom/relatorio_consolidado_faturamento', $data);
    }

    //--------------------------------------------------------------------

    public function aprovar_faturamento_consolidado()
    {
        $id = $this->input->post('id');
        if (empty($id)) {
            $id = null;
        }

        $this->load->model('icom_faturamento_consolidado_model', 'IcomFaturamentoConsolidadoModel');

        $data = $this->db
            ->select("c.id, '$id' AS id_aprovacao, a.id_cliente", false)
            ->select('a.total_sessoes AS total_horas, a.valor_total, a.data_validacao, a.assinatura_validador')
            ->join('icom_clientes b', 'b.id = a.id_cliente')
            ->join('icom_faturamentos_consolidados c', 'c.id_cliente = a.id_cliente', 'left')
            ->join('icom_faturamentos_aprovacoes d', "d.id = c.id_aprovacao AND d.id = '$id' AND d.mes_referencia = a.mes_referencia AND d.ano_referencia = a.ano_referencia", 'left')
            ->where('a.mes_referencia', $this->input->post('mes'))
            ->where('a.ano_referencia', $this->input->post('ano'))
            ->order_by('b.nome', 'asc')
            ->order_by('a.data_validacao', 'asc')
            ->group_by('a.id')
            ->get('icom_faturamentos_solicitacoes a')
            ->result();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum prestador validado encontrado.']));
        }

        $this->load->model('icom_faturamento_aprovacao_model', 'IcomFaturamentoAprovacaoModel');

        $this->db->trans_start();

        $aprovacao = [
            'id' => $id,
            'id_empresa' => $this->session->userdata('empresa'),
            'mes_referencia' => $this->input->post('mes'),
            'ano_referencia' => $this->input->post('ano'),
            'data_aprovacao' => date('Y-m-d H:i:s'),
            'id_usuario_aprovador' => $this->session->userdata('id'),
        ];

        $this->IcomFaturamentoAprovacaoModel->save($aprovacao);
        if (empty($id)) {
            $id = $this->db->insert_id();
        }

        foreach ($data as $row) {
            $row->id_aprovacao = $id;
            if ($row->id) {
                $this->IcomFaturamentoConsolidadoModel->update($row->id, $row);
            } else {
                $this->IcomFaturamentoConsolidadoModel->insert($row);
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => $this->IcomFaturamentoConsolidadoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar_faturamento_consolidado()
    {
        $id = $this->input->post('id');
        if (empty($id)) {
            exit(json_encode(['erro' => 'Aprovação pendente.']));
        }

        $recuperado = $this->input->post('recuperado');

        $this->load->model('icom_faturamento_consolidado_model', 'IcomFaturamentoConsolidadoModel');

        $data = $this->db
            ->select("c.id, '$id' AS id_aprovacao, a.id_cliente", false)
            ->select('a.total_sessoes AS total_horas, a.valor_total, a.data_validacao, a.assinatura_validador')
            ->select('c.data_nova_validacao, c.data_aprovacao, c.data_faturado')
            ->join('icom_clientes b', 'b.id = a.id_cliente')
            ->join('icom_faturamentos_consolidados c', 'c.id_cliente = a.id_cliente', 'left')
            ->join('icom_faturamentos_aprovacoes d', "d.id = c.id_aprovacao AND d.id = '$id' AND d.mes_referencia = a.mes_referencia AND d.ano_referencia = a.ano_referencia", 'left')
            ->where('a.mes_referencia', $this->input->post('mes'))
            ->where('a.ano_referencia', $this->input->post('ano'))
            ->group_by(['a.id', 'b.nome', 'a.data_validacao'])
            ->order_by('b.nome', 'asc')
            ->order_by('a.data_validacao', 'asc')
            ->get('icom_faturamentos_solicitacoes a')
            ->result();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum prestador validado encontrado.']));
        }

        $this->load->model('icom_faturamento_aprovacao_model', 'IcomFaturamentoAprovacaoModel');

        $this->db->trans_start();

        $aprovacao = [
            'id_empresa' => $this->session->userdata('empresa'),
            'mes_referencia' => $this->input->post('mes'),
            'ano_referencia' => $this->input->post('ano'),
            'data_aprovacao' => strToDate($this->input->post('data_aprovacao')),
            'id_usuario_aprovador' => $this->input->post('id_usuario_aprovador'),
        ];

        $this->IcomFaturamentoAprovacaoModel->update($this->input->post('id'), $aprovacao);

        if ($recuperado) {
            $this->IcomFaturamentoConsolidadoModel
                ->where('id_aprovacao', $id)
                ->where_not_in('id', array_filter(array_column($data, 'id')) + [0])
                ->delete();
        }

        $dataNovaValidacao = $this->input->post('data_nova_validacao');
        $dataAprovacaoFaturamento = $this->input->post('data_aprovacao_faturamento');
        $dataFaturado = $this->input->post('data_faturado');

        $this->IcomFaturamentoConsolidadoModel->skipValidation();

        foreach ($data as $k => $row) {
            $row->id_aprovacao = $id;
            $row->data_nova_validacao = strToDate($dataNovaValidacao[$row->id ?? $k] ?? '');
            $row->data_aprovacao = strToDate($dataAprovacaoFaturamento[$row->id ?? $k] ?? '');
            $row->data_faturado = strToDate($dataFaturado[$row->id ?? $k] ?? '');

            $this->IcomFaturamentoConsolidadoModel->save($row);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => $this->IcomFaturamentoConsolidadoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function consolidado_pagamento($isPdf = false)
    {
        $empresa = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $usuario = $this->db
            ->select('a.nome, a.email, b.nome AS departamento')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->get('usuarios a')
            ->row();

        $get = $this->input->get();
        $recuperar = $get['recuperar'] ?? 0;

        $aprovacao = $this->db
            ->select('a.id, b.nome AS nome_usuario_aprovador')
            ->select('a.mes_referencia, a.ano_referencia, a.data_aprovacao')
            ->join('usuarios b', 'b.id = a.id_usuario_aprovador')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.mes_referencia', $get['mes'])
            ->where('a.ano_referencia', $get['ano'])
            ->get('icom_pagamentos_aprovacoes a')
            ->row();

        if ($recuperar) {
            $aprovacao = $this->db
                ->select('a.id, b.nome AS nome_usuario_aprovador')
                ->select('a.mes_referencia, a.ano_referencia, a.data_aprovacao')
                ->join('usuarios b', 'b.id = a.id_usuario_aprovador')
                ->where('a.id_empresa', $this->session->userdata('empresa'))
                ->where('a.mes_referencia', $get['mes'])
                ->where('a.ano_referencia', $get['ano'])
                ->get('icom_pagamentos_aprovacoes a')
                ->row();
        }

        if (empty($aprovacao)) {
            $aprovacao = new stdClass();
            $aprovacao->id = null;
            $aprovacao->nome_usuario_aprovador = null;
            $aprovacao->mes_referencia = $get['mes'];
            $aprovacao->ano_referencia = $get['ano'];
            $aprovacao->data_aprovacao = null;
        }

        if ($recuperar) {
            $pagamentos = $this->db
                ->select('b.nome, a.total_horas, a.valor_total, a.assinatura_validador, a.data_validacao')
                ->join('usuarios b', 'b.id = a.id_profissional_alocado')
                ->where('a.mes_referencia', $get['mes'])
                ->where('a.ano_referencia', $get['ano'])
                ->order_by('b.nome', 'asc')
                ->order_by('a.data_validacao', 'asc')
                ->get('icom_pagamentos_solicitacoes a')
                ->result();
        } else {
            $pagamentos = [];
        }

        $this->load->library('calendar');

        $aprovacao->nome_mes_referencia = $this->calendar->get_month_name($get['mes']);

        $get['recuperar'] = (int)(!$recuperar);
        $data = [
            'aprovacao' => $aprovacao,
            'mes' => $get['mes'],
            'ano' => $get['ano'],
            'empresa' => $empresa,
            'usuario' => $usuario,
            'pagamentos' => $pagamentos,
            'is_pdf' => $isPdf === true,
            'recuperado' => $recuperar,
            'data_atual' => date('d') . ' de ' . $this->calendar->get_month_name(date('m')) . ' de ' . date('Y'),
            'query_string' => http_build_query($get),
        ];

        if ($isPdf === true) {
            return $this->load->view('icom/relatorio_consolidado_pagamento', $data, true);
        }

        $this->load->view('icom/relatorio_consolidado_pagamento', $data);
    }

    //--------------------------------------------------------------------

    public function aprovar_pagamento_consolidado()
    {
        $id = $this->input->post('id');

        $data = [
            'id' => $id ?: null,
            'id_empresa' => $this->session->userdata('empresa'),
            'mes_referencia' => $this->input->post('mes'),
            'ano_referencia' => $this->input->post('ano'),
            'data_aprovacao' => date('Y-m-d H:i:s'),
            'id_usuario_aprovador' => $this->session->userdata('id'),
        ];

        $this->load->model('icom_pagamento_aprovacao_model', 'IcomPagamentoAprovacaoModel');

        if ($this->IcomPagamentoAprovacaoModel->save($data) == false) {
            exit(json_encode(['erro' => $this->IcomPagamentoAprovacaoModel->errors()]));
        }

        $data['id'] = $this->IcomPagamentoAprovacaoModel->getInsertId() ?: $id;
        $data['nome_aprovador'] = $this->session->userdata('nome');
        $data['data_aprovacao'] = datetimeFormat($data['data_aprovacao'], true);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_pagamento_consolidado()
    {
        $id = $this->input->post('id');
        if (empty($id)) {
            exit(json_encode(['erro' => 'Aprovação pendente.']));
        }

        $recuperado = $this->input->post('recuperado');

        $this->load->model('icom_pagamento_consolidado_model', 'IcomPagamentoConsolidadoModel');

        $consolidados = $this->IcomPagamentoConsolidadoModel
            ->where('id_aprovacao', $id)
            ->findAll();

        if (empty($consolidados) or $recuperado) {
            $data = $this->db
                ->select("c.id, '$id' AS id_aprovacao", false)
                ->select('a.id_profissional_alocado AS id_usuario_prestador')
                ->select('a.total_horas, a.valor_total, a.data_validacao, a.assinatura_validador')
                ->join('usuarios b', 'b.id = a.id_profissional_alocado')
                ->join('icom_pagamentos_consolidados c', 'c.id_usuario_prestador = a.id_profissional_alocado', 'left')
                ->join('icom_pagamentos_aprovacoes d', "d.id = c.id_aprovacao AND d.id = '$id' AND d.mes_referencia = a.mes_referencia AND d.ano_referencia = a.ano_referencia", 'left')
                ->where('a.mes_referencia', $this->input->post('mes'))
                ->where('a.ano_referencia', $this->input->post('ano'))
                ->order_by('b.nome', 'asc')
                ->order_by('a.data_validacao', 'asc')
                ->group_by('a.id')
                ->get('icom_pagamentos_solicitacoes a')
                ->result();

            if (empty($data)) {
                exit(json_encode(['erro' => 'Nenhum prestador validado encontrado.']));
            }
        } else {
            $data = [];
        }

        $this->load->model('icom_pagamento_aprovacao_model', 'IcomPagamentoAprovacaoModel');

        $this->db->trans_start();

        $aprovacao = [
            'id_empresa' => $this->session->userdata('empresa'),
            'mes_referencia' => $this->input->post('mes'),
            'ano_referencia' => $this->input->post('ano'),
            'data_aprovacao' => strToDate($this->input->post('data_aprovacao')),
            'id_usuario_aprovador' => $this->input->post('id_usuario_aprovador'),
        ];

        $this->IcomPagamentoAprovacaoModel->update($this->input->post('id'), $aprovacao);

        if ($recuperado) {
            $this->IcomPagamentoConsolidadoModel
                ->where('id_aprovacao', $id)
                ->where_not_in('id', array_filter(array_column($data, 'id')) + [0])
                ->delete();
        }

        $this->IcomPagamentoConsolidadoModel->skipValidation();

        foreach ($data as $row) {
            $row->id_aprovacao = $id;

            $this->IcomPagamentoConsolidadoModel->save($row);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => $this->IcomPagamentoConsolidadoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function pdf_faturamento_consolidado()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#sessoes thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#sessoes thead tr, #medicao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#sessoes tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->setTopMargin(12);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->consolidado_faturamento(true));

        $this->load->library('Calendar');

        $mesAno = $this->calendar->get_month_name(date('m')) . '/' . date('Y');

        $this->m_pdf->pdf->Output('Consolidado de Faturamento - Sessões de Libras_' . $mesAno . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_pagamento_consolidado()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#sessoes thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#sessoes thead tr, #medicao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#sessoes tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->consolidado_pagamento(true));

        $this->load->library('Calendar');

        $mesAno = $this->calendar->get_month_name(date('m')) . '/' . date('Y');

        $this->m_pdf->pdf->Output('Consolidado de Pagamento - Sessões de Libras_' . $mesAno . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function xlsx_faturamento_consolidado()
    {
        $this->load->library('phpSpreadsheet');

        $this->phpspreadsheet->sheet->setCellValue('A1', 'Estabelecimento');
        $this->phpspreadsheet->sheet->setCellValue('B1', 'Documento');
        $this->phpspreadsheet->sheet->setCellValue('C1', 'Número do documento');
        $this->phpspreadsheet->sheet->setCellValue('D1', 'Série do documento fiscal');
        $this->phpspreadsheet->sheet->setCellValue('E1', 'Fornecedor (CNPJ)');
        $this->phpspreadsheet->sheet->setCellValue('F1', 'Tipo de recebimento');
        $this->phpspreadsheet->sheet->setCellValue('G1', 'Data de emissão');
        $this->phpspreadsheet->sheet->setCellValue('H1', 'Data de entrada da nota');
        $this->phpspreadsheet->sheet->setCellValue('I1', 'Tipo de desconto');
        $this->phpspreadsheet->sheet->setCellValue('J1', 'Natureza da operação');
        $this->phpspreadsheet->sheet->setCellValue('K1', 'Produto ou serviço');
        $this->phpspreadsheet->sheet->setCellValue('L1', 'Quantidade');
        $this->phpspreadsheet->sheet->setCellValue('M1', 'Valor unitário');
        $this->phpspreadsheet->sheet->setCellValue('N1', 'Operação fiscal');
        $this->phpspreadsheet->sheet->setCellValue('O1', 'Data de vencimento');
        $this->phpspreadsheet->sheet->setCellValue('P1', 'Valor a pagar');
        $this->phpspreadsheet->sheet->setCellValue('Q1', 'Forma de pagamento');
        $this->phpspreadsheet->sheet->setCellValue('R1', 'Grupo contábil');
        $this->phpspreadsheet->sheet->setCellValue('S1', 'Percentual de rateio');
        $this->phpspreadsheet->sheet->setCellValue('T1', 'Valor do rateio');
        $this->phpspreadsheet->sheet->setCellValue('U1', 'Tipo de visão');
        $this->phpspreadsheet->sheet->setCellValue('V1', 'Visão');
        $this->phpspreadsheet->sheet->setCellValue('W1', 'Tipo de visão do projeto');
        $this->phpspreadsheet->sheet->setCellValue('X1', 'Visão do projeto');
        $this->phpspreadsheet->sheet->setCellValue('Y1', 'Código de verificação');

        $this->phpspreadsheet->sheet->getStyle('A1:Y1')
            ->applyFromArray([
                'font' => [
                    'bold' => true,
                ],
            ]);

        $mes = $this->input->get('mes');
        $ano = $this->input->get('ano');
        $recuperar = $this->input->get('recuperar');
        $tipoCliente = $this->input->get('tipo_cliente');

        if ($recuperar) {
            $aprovacao = $this->db
                ->select('id, mes_referencia, ano_referencia')
                ->select('NULL AS nome_usuario_aprovador, NULL AS data_aprovacao', false)
                ->where('id_empresa', $this->session->userdata('empresa'))
                ->where('mes_referencia', $mes)
                ->where('ano_referencia', $ano)
                ->get('icom_faturamentos_aprovacoes')
                ->row();
        } else {
            $aprovacao = $this->db
                ->select('a.id, b.nome AS nome_usuario_aprovador')
                ->select('a.mes_referencia, a.ano_referencia, a.data_aprovacao')
                ->join('usuarios b', 'b.id = a.id_usuario_aprovador')
                ->where('a.id_empresa', $this->session->userdata('empresa'))
                ->where('a.mes_referencia', $mes)
                ->where('a.ano_referencia', $ano)
                ->get('icom_faturamentos_aprovacoes a')
                ->row();
        }

        if (empty($aprovacao)) {
            $aprovacao = new stdClass();
            $aprovacao->id = null;
            $aprovacao->nome_usuario_aprovador = null;
            $aprovacao->mes_referencia = $mes;
            $aprovacao->ano_referencia = $ano;
            $aprovacao->data_aprovacao = null;
        }

        if (is_null($aprovacao->id)) {
            $pagamentosSolicitacoes = $this->db
                ->select('b.nome, a.total_sessoes AS total_horas, a.valor_total, a.assinatura_validador, a.data_validacao')
                ->select('NULL AS id, NULL AS data_nova_validacao, NULL AS data_aprovacao, NULL AS data_faturado', false)
                ->join('icom_clientes b', 'b.id = a.id_cliente')
                ->where('a.mes_referencia', $mes)
                ->where('a.ano_referencia', $ano)
                ->group_start()
                ->where('b.tipo', $tipoCliente)
                ->or_where("CHAR_LENGTH('$tipoCliente') = 0")
                ->group_end()
                ->order_by('b.nome', 'asc')
                ->order_by('a.data_validacao', 'asc')
                ->get('icom_faturamentos_solicitacoes a')
                ->result();
        } else {
            $pagamentosSolicitacoes = $this->db
                ->select('a.id, b.nome, a.total_horas, a.valor_total, a.assinatura_validador, a.data_validacao')
                ->select('a.data_nova_validacao, a.data_aprovacao, a.data_faturado', false)
                ->join('icom_clientes b', 'b.id = a.id_cliente')
                ->join('icom_faturamentos_aprovacoes c', 'c.id = a.id_aprovacao')
                ->where('c.mes_referencia', $mes)
                ->where('c.ano_referencia', $ano)
                ->group_start()
                ->where('b.tipo', $tipoCliente)
                ->or_where("CHAR_LENGTH('$tipoCliente') = 0")
                ->group_end()
                ->order_by('b.nome', 'asc')
                ->order_by('a.data_validacao', 'asc')
                ->get('icom_faturamentos_consolidados a')
                ->result();
        }

        $rows = 2;

        foreach ($pagamentosSolicitacoes as $pagamentoSolicitacao) {
            $this->phpspreadsheet->sheet->setCellValue('A' . $rows, '01001');
            $this->phpspreadsheet->sheet->setCellValue('B' . $rows, 'NFSe - NOTA FISCAL DE SERVIÇO ELETRÔNICA');
            $this->phpspreadsheet->sheet->setCellValue('C' . $rows, $pagamentoSolicitacao->nota_fiscal);
            $this->phpspreadsheet->sheet->setCellValue('D' . $rows, null);
            $this->phpspreadsheet->sheet->setCellValue('E' . $rows, 'ER 012 - Entrada prest. serviço geral s/OC');
            $this->phpspreadsheet->sheet->setCellValue('F' . $rows, null);
            if ($pagamentoSolicitacao->data_emissao) {
                $this->phpspreadsheet->sheet->setCellValue('G' . $rows,
                    \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($pagamentoSolicitacao->data_emissao)));
                $this->phpspreadsheet->sheet->getStyle('G' . $rows)
                    ->getNumberFormat()
                    ->setFormatCode(
                        \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY
                    );
            }
            if ($pagamentoSolicitacao->data_emissao) {
                $this->phpspreadsheet->sheet->setCellValue('H' . $rows,
                    \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($pagamentoSolicitacao->data_emissao)));
                $this->phpspreadsheet->sheet->getStyle('H' . $rows)
                    ->getNumberFormat()
                    ->setFormatCode(
                        \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY
                    );
            }
            $this->phpspreadsheet->sheet->setCellValue('I' . $rows, 'Capa');
            $this->phpspreadsheet->sheet->setCellValue('J' . $rows, 'E933');
            $this->phpspreadsheet->sheet->setCellValue('K' . $rows, 'SERVIÇOS DE ASSESSORIA');
            $this->phpspreadsheet->sheet->setCellValue('L' . $rows, 1);
            $this->phpspreadsheet->sheet->setCellValue('M' . $rows, priceFormat($pagamentoSolicitacao->valor_total));
            $this->phpspreadsheet->sheet->setCellValue('N' . $rows, 'E933N01');
            if ($pagamentoSolicitacao->data_emissao) {
                $this->phpspreadsheet->sheet->setCellValue('O' . $rows,
                    \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($pagamentoSolicitacao->data_emissao)));
                $this->phpspreadsheet->sheet->getStyle('O' . $rows)
                    ->getNumberFormat()
                    ->setFormatCode(
                        \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY
                    );
            }
            $this->phpspreadsheet->sheet->setCellValue('P' . $rows, priceFormat($pagamentoSolicitacao->valor_total));
            $this->phpspreadsheet->sheet->setCellValue('Q' . $rows, 'CNAB');
            $this->phpspreadsheet->sheet->setCellValue('R' . $rows, 3511);
            $this->phpspreadsheet->sheet->setCellValue('S' . $rows, 100);
            $this->phpspreadsheet->sheet->setCellValue('T' . $rows, priceFormat($pagamentoSolicitacao->valor_total));
            $this->phpspreadsheet->sheet->setCellValue('U' . $rows, 'CCUSTO');
            $this->phpspreadsheet->sheet->setCellValue('V' . $rows, 512010001);
            $this->phpspreadsheet->sheet->setCellValue('W' . $rows, 'PROJ');
            $this->phpspreadsheet->sheet->setCellValue('X' . $rows, null);
            $this->phpspreadsheet->sheet->setCellValue('Y' . $rows, null);
            $rows++;
        }

        $this->load->library('calendar');

        $mesAno = $this->calendar->get_month_name($mes) . '-' . $ano;
        $fileName = "arquivos/temp/Consolidado_faturamento_$mesAno.xlsx";

        $this->phpspreadsheet->writer->save($fileName);

        header('Content-Type: application/vnd.ms-excel');
        redirect(base_url($fileName));
    }

    //--------------------------------------------------------------------

    public function xlsx_pagamento_consolidado()
    {
        $this->load->library('phpSpreadsheet');

        $this->phpspreadsheet->sheet->setCellValue('A1', 'Estabelecimento');
        $this->phpspreadsheet->sheet->setCellValue('B1', 'Documento');
        $this->phpspreadsheet->sheet->setCellValue('C1', 'Número do documento');
        $this->phpspreadsheet->sheet->setCellValue('D1', 'Série do documento fiscal');
        $this->phpspreadsheet->sheet->setCellValue('E1', 'Fornecedor (CNPJ)');
        $this->phpspreadsheet->sheet->setCellValue('F1', 'Tipo de recebimento');
        $this->phpspreadsheet->sheet->setCellValue('G1', 'Data de emissão');
        $this->phpspreadsheet->sheet->setCellValue('H1', 'Data de entrada da nota');
        $this->phpspreadsheet->sheet->setCellValue('I1', 'Tipo de desconto');
        $this->phpspreadsheet->sheet->setCellValue('J1', 'Natureza da operação');
        $this->phpspreadsheet->sheet->setCellValue('K1', 'Produto ou serviço');
        $this->phpspreadsheet->sheet->setCellValue('L1', 'Quantidade');
        $this->phpspreadsheet->sheet->setCellValue('M1', 'Valor unitário');
        $this->phpspreadsheet->sheet->setCellValue('N1', 'Operação fiscal');
        $this->phpspreadsheet->sheet->setCellValue('O1', 'Data de vencimento');
        $this->phpspreadsheet->sheet->setCellValue('P1', 'Valor a pagar');
        $this->phpspreadsheet->sheet->setCellValue('Q1', 'Forma de pagamento');
        $this->phpspreadsheet->sheet->setCellValue('R1', 'Grupo contábil');
        $this->phpspreadsheet->sheet->setCellValue('S1', 'Percentual de rateio');
        $this->phpspreadsheet->sheet->setCellValue('T1', 'Valor do rateio');
        $this->phpspreadsheet->sheet->setCellValue('U1', 'Tipo de visão');
        $this->phpspreadsheet->sheet->setCellValue('V1', 'Visão');
        $this->phpspreadsheet->sheet->setCellValue('W1', 'Tipo de visão do projeto');
        $this->phpspreadsheet->sheet->setCellValue('X1', 'Visão do projeto');
        $this->phpspreadsheet->sheet->setCellValue('Y1', 'Código de verificação');

        $this->phpspreadsheet->sheet->getStyle('A1:Y1')
            ->applyFromArray([
                'font' => [
                    'bold' => true,
                ],
            ]);

        $mes = $this->input->get('mes');
        $ano = $this->input->get('ano');

        $pagamentosSolicitacoes = $this->db
            ->select('a.*', false)
            ->join('usuarios b', 'b.id = a.id_profissional_alocado')
            ->where('a.mes_referencia', $mes)
            ->where('a.ano_referencia', $ano)
            ->order_by('b.nome', 'asc')
            ->order_by('a.data_validacao', 'asc')
            ->get('icom_pagamentos_solicitacoes a')
            ->result();

        $rows = 2;

        foreach ($pagamentosSolicitacoes as $pagamentoSolicitacao) {
            $this->phpspreadsheet->sheet->setCellValue('A' . $rows, '01001');
            $this->phpspreadsheet->sheet->setCellValue('B' . $rows, 'NFSe - NOTA FISCAL DE SERVIÇO ELETRÔNICA');
            $this->phpspreadsheet->sheet->setCellValue('C' . $rows, $pagamentoSolicitacao->nota_fiscal);
            $this->phpspreadsheet->sheet->setCellValue('D' . $rows, null);
            $this->phpspreadsheet->sheet->setCellValue('E' . $rows, 'ER 012 - Entrada prest. serviço geral s/OC');
            $this->phpspreadsheet->sheet->setCellValue('F' . $rows, null);
            if ($pagamentoSolicitacao->data_emissao) {
                $this->phpspreadsheet->sheet->setCellValue('G' . $rows,
                    \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($pagamentoSolicitacao->data_emissao)));
                $this->phpspreadsheet->sheet->getStyle('G' . $rows)
                    ->getNumberFormat()
                    ->setFormatCode(
                        \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY
                    );
            }
            if ($pagamentoSolicitacao->data_emissao) {
                $this->phpspreadsheet->sheet->setCellValue('H' . $rows,
                    \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($pagamentoSolicitacao->data_emissao)));
                $this->phpspreadsheet->sheet->getStyle('H' . $rows)
                    ->getNumberFormat()
                    ->setFormatCode(
                        \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY
                    );
            }
            $this->phpspreadsheet->sheet->setCellValue('I' . $rows, 'Capa');
            $this->phpspreadsheet->sheet->setCellValue('J' . $rows, 'E933');
            $this->phpspreadsheet->sheet->setCellValue('K' . $rows, 'SERVIÇOS DE ASSESSORIA');
            $this->phpspreadsheet->sheet->setCellValue('L' . $rows, 1);
            $this->phpspreadsheet->sheet->setCellValue('M' . $rows, priceFormat($pagamentoSolicitacao->valor_total));
            $this->phpspreadsheet->sheet->setCellValue('N' . $rows, 'E933N01');
            if ($pagamentoSolicitacao->data_emissao) {
                $this->phpspreadsheet->sheet->setCellValue('O' . $rows,
                    \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($pagamentoSolicitacao->data_emissao)));
                $this->phpspreadsheet->sheet->getStyle('O' . $rows)
                    ->getNumberFormat()
                    ->setFormatCode(
                        \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY
                    );
            }
            $this->phpspreadsheet->sheet->setCellValue('P' . $rows, priceFormat($pagamentoSolicitacao->valor_total));
            $this->phpspreadsheet->sheet->setCellValue('Q' . $rows, 'CNAB');
            $this->phpspreadsheet->sheet->setCellValue('R' . $rows, 3511);
            $this->phpspreadsheet->sheet->setCellValue('S' . $rows, 100);
            $this->phpspreadsheet->sheet->setCellValue('T' . $rows, priceFormat($pagamentoSolicitacao->valor_total));
            $this->phpspreadsheet->sheet->setCellValue('U' . $rows, 'CCUSTO');
            $this->phpspreadsheet->sheet->setCellValue('V' . $rows, 512010001);
            $this->phpspreadsheet->sheet->setCellValue('W' . $rows, 'PROJ');
            $this->phpspreadsheet->sheet->setCellValue('X' . $rows, null);
            $this->phpspreadsheet->sheet->setCellValue('Y' . $rows, null);
            $rows++;
        }

        $this->load->library('calendar');

        $mesAno = $this->calendar->get_month_name($mes) . '-' . $ano;
        $fileName = "arquivos/temp/ConsolidadoPagPrest_$mesAno.xlsx";

        $this->phpspreadsheet->writer->save($fileName);

        header('Content-Type: application/vnd.ms-excel');
        redirect(base_url($fileName));
    }

    //--------------------------------------------------------------------

    public function alternar_bloqueio_faturamento()
    {
        $id = $this->input->post('id');
        $bloqueado = $this->input->post('bloqueado');

        $this->db->trans_start();

        $this->db
            ->set('bloqueado', $bloqueado)
            ->where('id', $id)
            ->update('icom_faturamentos_solicitacoes');

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'erro ao alternar o bloqueio da solicitação de faturamento']));
        }

        echo json_encode(['status' => 'true']);
    }

    //--------------------------------------------------------------------

    public function notificar_profissional()
    {
        $idUsuario = $this->input->post('id_usuario');

        $usuario = $this->db
            ->select('nome, email')
            ->where('id', $idUsuario)
            ->get('usuarios')
            ->row();

        if (empty($usuario)) {
            exit(json_encode(['erro' => 'Profissional não encontrado.']));
        }

        $idSessao = $this->input->post('id');

        $sessao = $this->db
            ->select('b.nome_fantasia, a.data_evento, a.horario_inicio, a.horario_termino')
            ->select('a.titulo_evento, a.local_evento, a.requisitante_evento, a.observacoes')
            ->join('icom_clientes b', 'b.id = a.id_cliente')
            ->where('a.id', $idSessao)
            ->get('icom_sessoes_libras a')
            ->row();

        if (empty($sessao)) {
            exit(json_encode(['erro' => 'Sessão de Atividades não encontrada.']));
        }

        $this->load->library('email');
        $this->load->helper('time');

        $data = [
            'logoEmpresa' => 'imagens/usuarios/' . $this->session->userdata('logomarca'),
            'cliente' => $sessao->nome_fantasia,
            'dataEvento' => dateFormat($sessao->data_evento),
            'horarioInicio' => timeSimpleFormat($sessao->horario_inicio),
            'horarioTermino' => timeSimpleFormat($sessao->horario_termino),
            'tituloEvento' => $sessao->titulo_evento,
            'localEvento' => $sessao->local_evento,
            'requisitanteEvento' => $sessao->requisitante_evento,
            'observacoes' => $sessao->observacoes,
        ];

        $this->email
            ->set_mailtype('html')
            ->from('contato@rhsuite.com.br', 'RhSuite')
            ->to($usuario->email)
            ->cc('apoio.icom@angel-sp.org.br')
            ->subject($usuario->nome . ' - Confirmação de Agendamento de Sessão de Libras')
            ->message($this->load->view('icom/sessoes_libras_email', $data, true));

        if ($this->email->send() == false) {
            exit(json_encode(['erro' => 'Não foi possível enviar o e-mail, tente novamente.']));
        }

        echo json_encode(['status' => true]);
    }
}
