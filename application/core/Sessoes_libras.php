<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Sessoes_libras extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('icom_sessao_libras_model', 'sessaoLibras');
        $this->load->model('icom_faturamento_solicitacao_model', 'faturamento');
        $this->load->model('icom_pagamento_solicitacao_model', 'pagamento');
        $this->load->model('icom_faturamento_aprovacao_model', 'faturamento_aprovacao');
        $this->load->model('icom_pagamento_aprovacao_model', 'pagamento_aprovacao');
    }

    //--------------------------------------------------------------------

    public function index()
    {
        $this->load->model('icom_cliente_model', 'clientes');
        $this->load->model('icom_produto_model', 'produtos');
        $this->load->model('icom_contrato_model', 'contratos');
        $this->load->model('empresa_departamento_model', 'deptos');
        $this->load->model('usuario_model', 'usuarios');

        $this->load->library('calendar');

        $dias = range(1, date('t', mktime(0, 0, 0, (int)date('m'), 1, (int)date('Y'))));
        $diasFormatados = array_map(function ($dia) {
            return str_pad($dia, 2, '0', STR_PAD_LEFT);
        }, $dias);

        /*$filtroClientes = $this->db
            ->select('b.id, b.nome')
            ->join('icom_clientes b', 'b.id = a.id_cliente')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('MONTH(a.data_evento)', date('m'))
            ->where('YEAR(a.data_evento)', date('Y'))
            ->order_by('b.nome', 'asc')
            ->get('icom_sessoes_libras a')
            ->result();*/

        $filtroClientes = $this->db
            ->select('id, nome_fantasia')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('icom_clientes')
            ->result();

        $data = [
            'filtro_clientes' => array_column($filtroClientes, 'nome_fantasia', 'id'),
            'filtro_produtos' => $this->produtos->findColumn('nome', 'id', 'Todos'),
            'filtro_profissionais' => $this->atualizarFiltroProfissionais(['mes' => date('m'), 'ano' => date('Y')]),
            'clientes' => $this->clientes->findColumn('nome_fantasia', 'id', 'selecione...'),
            'produtos' => $this->produtos->findColumn('nome', 'id', 'selecione...'),
            'contratos' => $this->contratos->findColumn('codigo', 'codigo', 'selecione...'),
            'deptos' => $this->deptos->findColumn('nome', 'id', 'selecione...'),
            'mes_ano' => $this->calendar->get_month_name(date('m')) . ' de ' . date('Y'),
            'dias' => ['' => '--'] + array_combine($diasFormatados, $diasFormatados),
            'tipo_recursao' => ['' => 'selecione...'] + $this->sessaoLibras::tipoRecursao(),
            'status' => $this->sessaoLibras::status(),
            'tipo_cliente' => ['' => 'Todos'] + $this->clientes::tipo(),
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
                '12' => 'Dezembro'
            ]
        ];

        $this->load->view('icom/sessoes_libras', $data);
    }

    //--------------------------------------------------------------------

    private function atualizarFiltroProfissionais(array $busca = []): array
    {
        $mes = $busca['mes'] ?? null;
        $ano = $busca['ano'] ?? null;
        $somenteClientesComEvento = $busca['somente_clientes_com_evento'] ?? null;

        $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_depto')
            ->join('icom_sessoes_libras c', "c.id_profissional_alocado = a.id AND MONTH(c.data_evento) = '{$mes}' AND YEAR(c.data_evento) = '{$ano}'", 'left')
            ->where('a.empresa', $this->session->userdata('empresa'))
            ->where('a.tipo', 'funcionario')
            ->where_in('a.status', [1, 3])
            ->where_in('b.nome', ['ICOM', 'Libras']);
        if (!empty($somenteClientesComEvento)) {
            $this->db->where('c.id IS NOT NULL');
        }
        $rowProfissionaisAlocados = $this->db
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        return ['' => 'Todos'] + array_column($rowProfissionaisAlocados, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    public function listar()
    {
        parse_str($this->input->post('busca'), $busca);

        $this->db
            ->select('a.data_evento, b.nome AS produto, e.nome AS cliente')
            ->select(["TIME_FORMAT(a.horario_inicio, '%H:%i') AS horario_inicio"], false)
            ->select(["FORMAT(a.qtde_horas, 4, 'de_DE') AS qtde_horas"], false)
            ->select(["a.qtde_horas AS qtde_horas_original"], false)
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
            ->join('icom_faturamentos_solicitacao g', 'g.id_cliente = a.id_cliente AND g.mes_referencia = MONTH(a.data_evento) AND g.ano_referencia = YEAR(a.data_evento)', 'left')
            ->join('icom_pagamentos_solicitacao h', 'h.id_profissional_alocado = a.id_profissional_alocado AND h.mes_referencia = MONTH(a.data_evento) AND h.ano_referencia = YEAR(a.data_evento)', 'left')
            ->join('icom_faturamentos_aprovacoes i', 'i.mes_referencia = MONTH(a.data_evento) AND i.ano_referencia = YEAR(a.data_evento)', 'left')
            ->join('icom_faturamentos_consolidados j', 'j.id_aprovacao = i.id AND j.id_cliente = a.id_cliente', 'left')
            ->join('icom_pagamentos_aprovacoes k', 'k.mes_referencia = MONTH(a.data_evento) AND k.ano_referencia = YEAR(a.data_evento)', 'left')
            ->join('icom_pagamentos_consolidados l', 'l.id_aprovacao = k.id AND l.id_usuario_prestador = a.id_profissional_alocado', 'left')
            ->where('b.id_empresa', $this->session->userdata('empresa'));
//            ->where('f.id IS NOT NULL');
        if ($busca['dia']) {
            $this->db->where('DAY(a.data_evento)', $busca['dia']);
        }
        if ($busca['mes']) {
            $this->db->where('MONTH(a.data_evento)', $busca['mes']);
        }
        if ($busca['ano']) {
            $this->db->where('YEAR(a.data_evento)', $busca['ano']);
        }
        if ($busca['produto']) {
            $this->db->where('b.id', $busca['produto']);
        }
        if ($busca['tipo_cliente']) {
            $this->db->where('e.tipo', $busca['tipo_cliente']);
        }
        if (!empty($busca['cliente'])) {
            $this->db->where_in('e.id', $busca['cliente']);
        }
        if ($busca['profissional']) {
            $this->db->where('a.id_profissional_alocado', $busca['profissional']);
        }
        $query = $this->db
            ->group_by(['a.id', 'a.data_evento', 'a.id_recursao', 'b.id', 'e.id', "TIME_FORMAT(a.horario_inicio, '%H:%i')"])
            ->order_by('a.data_evento', 'asc')
            ->order_by('b.nome', 'asc')
            ->order_by('e.nome', 'asc')
            ->order_by('a.horario_inicio', 'asc')
            ->order_by('a.qtde_horas', 'asc')
            ->order_by('a.titulo_evento', 'asc')
//            ->group_by(['a.data_evento', 'a.id_recursao', 'b.id', 'e.id', "TIME_FORMAT(a.horario_inicio, '%H:%i')",])
            ->get($this->sessaoLibras->getTable() . ' a');

        $config = [
            'search' => ['produto', 'cliente', 'profissional_alocado']
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];
        $totalHoras = 0;
        $totalFaturado = 0;
        $totalPago = 0;
        // $flagDupla = false;
        // $flagIdProduto = null;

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
                '<button class="btn btn-sm btn-' . $btn . '" onclick="edit_sessao(' . $row->id . ')" title="Editar sessão de atividades"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="preparar_delete_sessao(' . $row->id . ', \'' . $row->data_evento_de . '\', \'' . $row->data_inicio_recursao_de . '\', \'' . $row->data_termino_recursao_de . '\')" title="Excluir sessão de atividades"><i class="glyphicon glyphicon-trash"></i></button>',
                $row->dupla ?? ($row->data_inicio_recursao . ' - ' . $row->data_termino_recursao),
                $row->id_faturamento,
                $row->id_pagamento,
                $row->id_faturamento_consolidado,
                $row->id_pagamento_consolidado,
            ];
            // if ($row->dupla and $row->id_produto === $flagIdProduto) {
            // 	$flagDupla = false;
            // }
            // if ($flagDupla == false) {
            $totalHoras += $row->qtde_horas_original ?? 0;
            $totalFaturado += $row->valor_faturado ?? 0;
            $totalPago += $row->valor_pago ?? 0;
            // }
            // $flagDupla = (bool)$row->dupla;
            // $flagIdProduto = $row->id_produto;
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

        $this->db
            ->select(["COUNT(DISTINCT(CONCAT(a.id_produto, ',', a.id_cliente, ',', IFNULL(a.codigo_contrato, 0), ',', IFNULL(a.id_recursao, 0)))) AS id"], false)
            ->select('DAY(a.data_evento) AS dia', false)
            ->select('FLOOR(TIME_TO_SEC(a.horario_inicio) / 21600) AS periodo', false)
            ->join('icom_produtos b', 'b.id = a.id_produto')
            ->join('icom_clientes e', 'e.id = a.id_cliente')
            ->join('icom_contratos c', 'c.codigo = a.codigo_contrato', 'left')
            ->join('icom_propostas d', 'd.codigo = c.codigo_proposta', 'left')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('MONTH(a.data_evento)', $mes)
            ->where('YEAR(a.data_evento)', $ano);
        if ($busca['dia']) {
            $this->db->where('DAY(a.data_evento)', $busca['dia']);
        }
        if ($busca['tipo_cliente']) {
            $this->db->where('e.tipo', $busca['tipo_cliente']);
        }
        if (!empty($busca['cliente'])) {
            $this->db->where_in('e.id', $busca['cliente']);
        }
        if ($busca['produto']) {
            $this->db->where('b.id', $busca['produto']);
        }
        if ($busca['profissional']) {
            $this->db->where('a.id_profissional_alocado', $busca['profissional']);
        }
        $query = $this->db
            ->group_by(['a.data_evento', 'FLOOR(TIME_TO_SEC(a.horario_inicio) / 21600)'])
            ->get($this->sessaoLibras->getTable() . ' a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $ultimoDiaMes = date('t', mktime(0, 0, 0, (int)$mes, 1, (int)$ano));
        $diasMes = array_pad([], $ultimoDiaMes, '');
        $totalDiasMes = array_pad($diasMes, 31, null);

        $data = [
            array_merge(['Madrugada'], $totalDiasMes),
            array_merge(['Manhã'], $totalDiasMes),
            array_merge(['Tarde'], $totalDiasMes),
            array_merge(['Noite'], $totalDiasMes)
        ];

        foreach ($output->data as $row) {
            $data[$row->periodo][$row->dia] = $row->id;
        }

        $madrugada = $data[0];
        array_shift($madrugada);
        if (empty(array_filter($madrugada))) {
            array_shift($data);
        }

        $this->load->library('calendar');

        $dias = range(1, date('t', mktime(0, 0, 0, (int)$mes, 1, (int)$ano)));
        $diasFormatados = array_map(function ($dia) {
            return str_pad($dia, 2, '0', STR_PAD_LEFT);
        }, $dias);

        $output->data = $data;
        $output->days = form_dropdown('', ['' => '--'] + array_combine($diasFormatados, $diasFormatados), $busca['dia']);
        $output->recordsTotal = count($data);
        $output->recordsFiltered = $output->recordsTotal;
        $output->lastDayOfMonth = $ano . '-' . $mes . '-' . $ultimoDiaMes;

        $this->load->model('icom_cliente_model', 'clientes');

//		$clientes = $this->clientes->findColumn('nome', 'id', 'Todos');
        $profissionais = $this->atualizarFiltroProfissionais($busca);


        /*$filtroClientes = $this->db
            ->select('b.id, b.nome')
            ->join('icom_clientes b', 'b.id = a.id_cliente')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('MONTH(a.data_evento)', $mes)
            ->where('YEAR(a.data_evento)', $ano)
            ->order_by('b.nome', 'asc')
            ->get('icom_sessoes_libras a')
            ->result();*/
        $this->db
            ->select('a.id, a.nome_fantasia')
            ->join('icom_sessoes_libras b', "b.id_cliente = a.id AND MONTH(b.data_evento) = '{$mes}' AND YEAR(b.data_evento) = '{$ano}'", 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($busca['somente_clientes_com_evento'])) {
            $this->db->where('b.id IS NOT NULL');
        }
        $filtroClientes = $this->db
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('icom_clientes a')
            ->result();

        $arrClientes = array_column($filtroClientes, 'nome_fantasia', 'id');

        $output->clientes = form_multiselect('', $arrClientes, $busca['cliente'] ?? []);
        $output->profissionais = form_dropdown('', $profissionais, $busca['profissional'] ?? '');

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editar()
    {
        $data = $this->sessaoLibras->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->sessaoLibras->errors()]));
        };

        $cliente = $this->db
            ->select('c.id')
            ->join('icom_propostas b', 'b.codigo = a.codigo_proposta')
            ->join('icom_clientes c', 'c.id = b.id_cliente')
            ->where('a.codigo', $data->codigo_contrato)
            ->get('icom_contratos a')
            ->row();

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


//		$profissionais = $this->profissionais->where('id_sessao', $this->input->post('id'))->findAll();

        $rowUsuarios = $this->db
            ->select('a.id, a.nome, a.id_depto')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto')
            ->where('a.empresa', $this->session->userdata('empresa'))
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

//        $usuarios = ['' => 'selecione...'] + array_column($rowUsuarios, 'nome', 'id');

        if ($produto->dupla) {
            if ($data->id_recursao) {
                $profissionais = $this->sessaoLibras
                    ->select('id, id_depto_prestador_servico, id_profissional_alocado, valor_faturamento_profissional, valor_pagamento_profissional')
                    ->where('data_evento', $data->data_evento)
                    ->where('id_recursao', $data->id_recursao)
                    ->findAll();
                foreach ($profissionais as $profissional) {
                    $profissional->id_profissional_alocado = form_dropdown('', ['' => 'selecione...'] + ($usuariosPorDepartamento[$profissional->id_depto_prestador_servico] ?? []), $profissional->id_profissional_alocado);
                }
            } else {
                $profissionais = $this->sessaoLibras
                    ->select('id, id_depto_prestador_servico, id_profissional_alocado, valor_faturamento_profissional, valor_pagamento_profissional')
//					->where('id', $data->id)
                    ->where('id_cliente', $data->id_cliente)
                    ->where('id_produto', $data->id_produto)
                    ->where('data_evento', $data->data_evento)
                    ->where('codigo_contrato', $data->codigo_contrato)
                    ->where('data_inicio_recursao', $data->data_inicio_recursao)
                    ->where('data_termino_recursao', $data->data_termino_recursao)
                    ->findAll();
                foreach ($profissionais as $profissional) {
                    $profissional->id_profissional_alocado = form_dropdown('', ['' => 'selecione...'] + ($usuariosPorDepartamento[$profissional->id_depto_prestador_servico] ?? []), $profissional->id_profissional_alocado);
                }
            }
        } else {
            $profissionais = $this->sessaoLibras
                ->select('id, id_depto_prestador_servico, id_profissional_alocado, valor_faturamento_profissional, valor_pagamento_profissional')
                ->where('id', $data->id)
                ->findAll();
            foreach ($profissionais as $profissional) {
                $profissional->id_profissional_alocado = form_dropdown('', ['' => 'selecione...'] + ($usuariosPorDepartamento[$profissional->id_depto_prestador_servico] ?? []), $profissional->id_profissional_alocado);
            }
        }
        unset($data->codigo_contrato);
//		$data->id_profissional_alocado = form_dropdown('', $usuarios, $data->id_profissional_alocado);

//		$data->profissionais = [];
//		foreach ($profissionais as $profissional) {
//			$data->profissionais[] = [
//				'id_sessao_profissional' => $profissional->id,
//				'id_profissional_alocado' => form_dropdown('', $usuarios, $profissional->id_profissional_alocado),
//				'valor_faturamento' => number_format($profissional->valor_faturamento, 2, ',', '.')
//			];
//		}
//
//		unset($data->id_profissional_alocado);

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

        $rowsProdutos = $this->db
            ->select("a.id, a.nome, FORMAT(b.valor_faturamento, 2, 'de_DE') AS valor_faturamento", false)
            ->join('icom_clientes_produtos b', "b.id_produto = a.id AND b.id_cliente = '{$idCliente}'", 'left')
            ->order_by('a.nome', 'asc')
            ->group_by('a.id')
            ->get('icom_produtos a')
            ->result();

        $rowsContratos = $this->db
            ->select('a.codigo')
            ->join('icom_propostas b', 'b.codigo = a.codigo_proposta')
            ->join('icom_clientes c', 'c.id = b.id_cliente')
            ->where('c.id', $idCliente)
            ->order_by('a.codigo', 'asc')
            ->get('icom_contratos a')
            ->result();

        $produtos = ['' => 'selecione...'];
        foreach ($rowsProdutos as $rowProduto) {
            $produtos[$rowProduto->id] = implode(' - R$ ', array_filter([$rowProduto->nome, $rowProduto->valor_faturamento]));
        }

//		$produtos = ['' => 'selecione...'] + array_column($rowsProdutos, 'nome', 'id');
        $contratos = ['' => 'selecione...'] + array_column($rowsContratos, 'codigo', 'codigo');

        $data = [
            'produtos' => form_dropdown('', $produtos, $this->input->post('id_produto')),
            'contratos' => form_dropdown('', $contratos, $this->input->post('codigo_contrato'))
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
            ->where('a.empresa', $this->session->userdata('empresa'))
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
        $this->load->model('icom_produto_model', 'produtos');
        $this->load->model('icom_cliente_produto_model', 'clientes_produtos');

        $produto = $this->produtos->select('preco, dupla, custo, tipo_cobranca')->findOne($this->input->post('id_produto'));

        $clientesProdutos = $this->clientes_produtos
            ->select('valor_faturamento, valor_pagamento')
            ->where('id_cliente', $this->input->post('id_cliente'))
            ->where('id_produto', $this->input->post('id_produto'))
            ->first();

        $data = [
            'faturamento' => floatval($clientesProdutos->valor_faturamento ?? ceil($produto->custo ?? 0)) ?? '',
            'pagamento' => floatval($clientesProdutos->valor_pagamento ?? 0),
            'tipo_cobranca' => $produto->tipo_cobranca ?? '',
            'dupla' => $produto->dupla ?? '',
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar1()
    {
        $rows = $this->input->post();
        $eventoRecursivo = $rows['evento_recursivo'] ?? null;
        if ($rows['id'] and empty($eventoRecursivo)) {
            $rows['id_recursao'] = null;
            $rows['tipo_recursao'] = null;
        }

        $rows['data_inicio_recursao'] = isset($rows['tipo_recursao']) ? $rows['data_evento'] : null;
        if (isset($rows['semanas_recursao'])) {
            $rows['semanas_recursao'] = implode(',', array_filter($rows['semanas_recursao']));
        }

        $this->load->library('entities');
        $rows = $this->entities->create('IcomSessaoLibras', $rows)->toArray();
        if (isset($rows['tipo_recursao'])) {
//            $oldData = $this->sessaoLibras->findOne($rows['id']);
            if (!empty($rows['data_inicio_recursao_periodo'])) {
                $rows['data_inicio_recursao_periodo'] = strToDate($rows['data_inicio_recursao_periodo']);
            } elseif (!empty($rows['eventos_recursivos_anteriores'])) {
                /*$oldDataAnterior = $this->sessaoLibras
                    ->where('id_recursao', $oldData->id_recursao)
                    ->order_by('data_evento', 'asc')
                    ->first();
                $rows['data_inicio_recursao_periodo'] = $oldDataAnterior->data_evento ?? strToDate($rows['data_inicio_recursao_periodo']);*/
            }
            if (!empty($rows['data_termino_recursao_periodo'])) {
                $rows['data_termino_recursao_periodo'] = strToDate($rows['data_termino_recursao_periodo']);
            } elseif (!empty($rows['eventos_recursivos_posteriores'])) {
                /*$oldDataPosterior = $this->sessaoLibras
                    ->where('id_recursao', $oldData->id_recursao)
                    ->order_by('data_evento', 'desc')
                    ->first();
                $rows['data_termino_recursao_periodo'] = $oldDataPosterior->data_evento ?? strToDate($rows['data_termino_recursao_periodo']);*/
            }
        }
        $idSessao = $rows['id_sessao'];

//		$rows['valor_faturamento'] = round($rows['valor_faturamento'] / count($rows['id_profissional_alocado']), 2);
        $datasRecursivas = isset($rows['tipo_recursao']) ? $this->calcularRecursaoDeEvento($rows) : [$rows['data_evento']];

        if (isset($rows['tipo_recursao']) and count($datasRecursivas) > 0) {
            $rows['data_termino_recursao'] = $datasRecursivas[count($datasRecursivas) - 1];
        }

        $eventosRecursivosAnteriores = $rows['eventos_recursivos_anteriores'] ?? null;
        $eventosRecursivosPosteriores = $rows['eventos_recursivos_posteriores'] ?? null;

        unset($rows['evento_recursivo']);
        unset($rows['dupla']);
        unset($rows['id_sessao']);

        $dataRows = $rows;
//
        unset($rows['data_inicio_recursao_periodo']);
        unset($rows['data_termino_recursao_periodo']);

        unset($rows['eventos_recursivos_anteriores']);
        unset($rows['eventos_recursivos_posteriores']);


        $dataGroup = [];
        $dataGroup2 = [$rows];
        $cloneDataGroup = [];
        $id = $rows['id'];
        $eventosRecursivos = [];
        if ($eventosRecursivosAnteriores or $eventosRecursivosPosteriores) {
            $oldData = $this->sessaoLibras->select('id_recursao')->findOne($rows['id']);
            $eventosRecursivos = $this->sessaoLibras
                ->select('id, data_evento')
                ->where('id_recursao', $oldData->id_recursao ?? null)
                ->where_in('id_profissional_alocado', $dataRows['id_profissional_alocado'] ?? [0])
                ->findAll();
            $eventosRecursivos = array_column($eventosRecursivos, 'id', 'data_evento');
        }
//        print_r($datasRecursivas);exit;
        foreach ($datasRecursivas as $dataRecursiva) {
            foreach ($dataRows['id_profissional_alocado'] as $k => $idProfissionalAlocado) {
                $idRecursivo = $eventosRecursivos[$dataRecursiva] ?? $idSessao[$k] ?? $id;
                if ($rows['id'] and empty($idRecursivo)) {
                    continue;
                }
                $cloneDataGroup[$k] = $rows;
                $cloneDataGroup[$k]['id'] = $idRecursivo;
                $cloneDataGroup[$k]['data_evento'] = $dataRecursiva;
                $cloneDataGroup[$k]['id_depto_prestador_servico'] = $dataRows['id_depto_prestador_servico'][$k];
                $cloneDataGroup[$k]['id_profissional_alocado'] = $dataRows['id_profissional_alocado'][$k];
                $cloneDataGroup[$k]['valor_faturamento_profissional'] = $dataRows['valor_faturamento_profissional'][$k];
                $cloneDataGroup[$k]['valor_pagamento_profissional'] = $dataRows['valor_pagamento_profissional'][$k];
                $id = null;
            }

            $dataGroup = array_merge($dataGroup, $cloneDataGroup);
        }
        if (empty($dataGroup)) {
            $dataGroup = $dataGroup2;
        }
        $dataRows = $rows;
        foreach ($dataRows['id_depto_prestador_servico'] as $k => $idProfissional) {
            $dataRows['id_depto_prestador_servico_' . $k] = $rows['id_depto_prestador_servico'][$k] ?? null;
            $dataRows['id_profissional_alocado_' . $k] = $rows['id_profissional_alocado'][$k] ?? null;
            $dataRows['valor_faturamento_profissional_' . $k] = $rows['valor_faturamento_profissional'][$k] ?? null;
            $dataRows['valor_pagamento_profissional_' . $k] = $rows['valor_pagamento_profissional'][$k] ?? null;
        }
        unset($rows['id_depto_prestador_servico']);
        unset($rows['id_profissional_alocado']);
        unset($rows['valor_faturamento_profissional']);
        unset($rows['valor_pagamento_profissional']);

        $this->sessaoLibras->setValidationRule('id_cliente', 'required|is_natural_no_zero|max_length[11]');
//		$this->sessaoLibras->setValidationRule('evento_recursivo', 'is_natural_no_zero|less_than_equal_to[1]');
//		$this->sessaoLibras->setValidationRule('data_termino_evento', 'required_with[evento_recursivo]|valid_date|after_or_equal_date[data_inicio_evento]');
//		$this->sessaoLibras->setValidationRule('dia_semana_evento', 'required_with[evento_recursivo]|in_list[1,2,3,4,5,6,7]');
//        $this->sessaoLibras->setValidationRule('id_depto_prestador_servico', false);
//        $this->sessaoLibras->setValidationRule('id_profissional_alocado', false);
//        $this->sessaoLibras->setValidationRule('valor_faturamento_profissional', false);
//        $this->sessaoLibras->setValidationRule('valor_pagamento_profissional', false);
        foreach ($dataRows['id_depto_prestador_servico'] as $k => $idProfissional) {
            $this->sessaoLibras->setValidationRule('id_depto_prestador_servico_' . $k, 'required|is_natural_no_zero|max_length[11]');
            $this->sessaoLibras->setValidationRule('id_profissional_alocado_' . $k, 'required|is_natural_no_zero|max_length[11]');
            $this->sessaoLibras->setValidationRule('valor_faturamento_profissional_' . $k, 'required|numeric|max_length[11]');
            $this->sessaoLibras->setValidationRule('valor_pagamento_profissional_' . $k, 'required|numeric|max_length[11]');
        }

        $this->sessaoLibras->setValidationLabel('status', 'Status');
        $this->sessaoLibras->setValidationLabel('data_cancelamento', 'Data Cancelamento');
        $this->sessaoLibras->setValidationLabel('hora_cancelamento', 'Horário Cancelamento');
        $this->sessaoLibras->setValidationLabel('id_cliente', 'Cliente');
        $this->sessaoLibras->setValidationLabel('id_produto', 'Produto');
        $this->sessaoLibras->setValidationLabel('codigo_contrato', 'Contrato');
        $this->sessaoLibras->setValidationLabel('data_evento', 'Data Evento');
//		$this->sessaoLibras->setValidationLabel('evento_recursivo', 'Evento Recursivo');
//		$this->sessaoLibras->setValidationLabel('data_inicio_evento', 'Data de Início de Evento Recursivo');
//		$this->sessaoLibras->setValidationLabel('data_termino_evento', 'Data de Término de Evento Recursivo');
//		$this->sessaoLibras->setValidationLabel('dia_semana_evento', 'Dia da Semana de Evento Recursivo');
        $this->sessaoLibras->setValidationLabel('horario_inicio', 'Horário Início');
        $this->sessaoLibras->setValidationLabel('horario_termino', 'Horário Término');
        $this->sessaoLibras->setValidationLabel('qtde_horas', 'Qtde. Horas');
        $this->sessaoLibras->setValidationLabel('valor_desconto', 'Desconto');
        $this->sessaoLibras->setValidationLabel('valor_faturamento', 'Valor a ser Faturado');
        $this->sessaoLibras->setValidationLabel('custo_operacional', 'Custo Operacional');
        $this->sessaoLibras->setValidationLabel('custo_impostos', 'Impostos');
        $this->sessaoLibras->setValidationLabel('titulo_evento', 'Título do Evento');
        $this->sessaoLibras->setValidationLabel('local_evento', 'Local do Evento');
        $this->sessaoLibras->setValidationLabel('requisitante_evento', 'Requisitante');
        $this->sessaoLibras->setValidationLabel('observacoes', 'Observações Sobre o Evento');
        foreach ($dataRows['id_depto_prestador_servico'] as $k => $idProfissional) {
            $this->sessaoLibras->setValidationLabel('id_depto_prestador_servico_' . $k, 'Departamento do Prestador de Serviço #' . ($k + 1));
            $this->sessaoLibras->setValidationLabel('id_profissional_alocado_' . $k, 'Nome do Profissional Alocado(a) #' . ($k + 1));
            $this->sessaoLibras->setValidationLabel('valor_faturamento_profissional_' . $k, 'Valor a ser Faturado pelo Profissional #' . ($k + 1));
            $this->sessaoLibras->setValidationLabel('valor_pagamento_profissional_' . $k, 'Valor a ser Pago ao Profissional #' . ($k + 1));
        }

        unset($dataRows['id_depto_prestador_servico']);
        unset($dataRows['id_profissional_alocado']);
        unset($dataRows['valor_faturamento_profissional']);
        unset($dataRows['valor_pagamento_profissional']);

        $this->sessaoLibras->validate($dataRows) or exit(json_encode(['erro' => $this->sessaoLibras->errors()]));

        $this->sessaoLibras->skipValidation();

        $idRecursao = [];

        foreach ($dataGroup as $data) {
            $this->sessaoLibras->save($data) or exit(json_encode(['erro' => $this->sessaoLibras->errors()]));
            if (empty($rows['id'])) {
                $idRecursao[] = !empty($data['id']) ? $data['id'] : $this->sessaoLibras->getInsertID();
            }
        }
        if ($eventoRecursivo) {
            foreach ($idRecursao as $id) {
                $this->sessaoLibras->update($id, ['id_recursao' => $idRecursao[0]]);
            }
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar()
    {
        $post = $this->input->post();
        $idsSessao = $post['id_sessao'] ?? [null];
        $postArray = [
            'id_depto_prestador_servico' => $post['id_depto_prestador_servico'] ?? [null],
            'id_profissional_alocado' => $post['id_profissional_alocado'] ?? [null],
            'valor_faturamento_profissional' => $post['valor_faturamento_profissional'] ?? [null],
            'valor_pagamento_profissional' => $post['valor_pagamento_profissional'] ?? [null],
        ];

        unset($post['id_sessao']);
        unset($post['id_depto_prestador_servico']);
        unset($post['id_profissional_alocado']);
        unset($post['valor_faturamento_profissional']);
        unset($post['valor_pagamento_profissional']);

        $this->load->library('entities');

        $datasRecursivas = $this->montarDatasRecursivas($post);

        $dataGroup = [];
        foreach ($datasRecursivas as $dataRecursiva) {
            foreach ($idsSessao as $k => $idSessao) {
                $row = $post;
                $row['data_evento'] = $dataRecursiva;
                $row['id_sessao'] = $idSessao;
                foreach ($postArray as $field => $rowArray) {
                    $row[$field] = $rowArray[$k];
                }
                $dataGroup[] = $this->entities->create('IcomSessaoLibras', $row);
            }
        }

        print_r($dataGroup);
        exit;

        return $dataGroup;
    }

    //--------------------------------------------------------------------

    private function montarDatasRecursivas(array $post): array
    {
        $tipoRecursao = $post['tipo_recursao'];
        $post['data_inicio_recursao'] = isset($post['tipo_recursao']) ? $post['data_evento'] : null;
        if (isset($post['semanas_recursao'])) {
            $post['semanas_recursao'] = implode(',', array_filter($post['semanas_recursao']));
        }
        $dataInicio = $post['data_inicio_recursao_periodo'] ?: $post['data_inicio_recursao'];
        $dataTermino = $post['data_termino_recursao_periodo'] ?: $post['data_termino_recursao'];
        return [];
    }

    //--------------------------------------------------------------------

    private function montarEventosRecursivos()
    {
        $post = $this->input->post();
    }

    //--------------------------------------------------------------------

    public function duplicar()
    {
        $rows = $this->input->post();

        $rows['data_inicio_recursao'] = isset($rows['tipo_recursao']) ? $rows['data_evento'] : null;
        if (isset($rows['semanas_recursao'])) {
            $rows['semanas_recursao'] = implode(',', array_filter($rows['semanas_recursao']));
        }

        $this->load->library('entities');
        $rows = $this->entities->create('IcomSessaoLibras', $rows)->toArray();
        if (isset($rows['tipo_recursao'])) {
//            $oldData = $this->sessaoLibras->findOne($rows['id']);
            if (!empty($rows['data_inicio_recursao_periodo'])) {
                $rows['data_inicio_recursao_periodo'] = strToDate($rows['data_inicio_recursao_periodo']);
            } elseif (!empty($rows['eventos_recursivos_anteriores'])) {
//                $oldDataAnterior = $this->sessaoLibras
//                    ->where('id_recursao', $oldData->id_recursao)
//                    ->order_by('data_evento', 'asc')
//                    ->first();
//                $rows['data_inicio_recursao_periodo'] = $oldDataAnterior->data_evento ?? strToDate($rows['data_inicio_recursao_periodo']);
            }
            if (!empty($rows['data_termino_recursao_periodo'])) {
                $rows['data_termino_recursao_periodo'] = strToDate($rows['data_termino_recursao_periodo']);
            } elseif (!empty($rows['eventos_recursivos_posteriores'])) {
//                $oldDataPosterior = $this->sessaoLibras
//                    ->where('id_recursao', $oldData->id_recursao)
//                    ->order_by('data_evento', 'desc')
//                    ->first();
//                $rows['data_termino_recursao_periodo'] = $oldDataPosterior->data_evento ?? strToDate($rows['data_termino_recursao_periodo']);
            }
        }
        $idSessao = $rows['id_sessao'];

        $datasRecursivas = isset($rows['tipo_recursao']) ? $this->calcularRecursaoDeEvento($rows) : [$rows['data_evento']];
        if (isset($rows['tipo_recursao']) and count($datasRecursivas) > 0) {
            $rows['data_termino_recursao'] = $datasRecursivas[count($datasRecursivas) - 1];
        }

        $eventosRecursivosAnteriores = $rows['eventos_recursivos_anteriores'] ?? null;
        $eventosRecursivosPosteriores = $rows['eventos_recursivos_posteriores'] ?? null;

        unset($rows['evento_recursivo']);
        unset($rows['dupla']);
        unset($rows['id_sessao']);

        unset($rows['data_inicio_recursao_periodo']);
        unset($rows['data_termino_recursao_periodo']);

        unset($rows['eventos_recursivos_anteriores']);
        unset($rows['eventos_recursivos_posteriores']);

        $dataRows = $rows;

        $dataGroup = [];
        $cloneDataGroup = [$rows];
        $id = $rows['id'];
        $idOriginal = $id;
        $eventosRecursivos = [];
        if ($eventosRecursivosAnteriores or $eventosRecursivosPosteriores) {
            $oldData = $this->sessaoLibras->select('id_recursao')->findOne($rows['id']);
            $eventosRecursivos = $this->sessaoLibras
                ->select('id, data_evento')
                ->where('id_recursao', $oldData->id_recursao ?? null)
                ->where_in('id_profissional_alocado', $rows['id_profissional_alocado'] ?? [0])
                ->findAll();
            $eventosRecursivos = array_column($eventosRecursivos, 'id', 'data_evento');
        }
        foreach ($datasRecursivas as $dataRecursiva) {
            foreach ($rows['id_profissional_alocado'] as $k => $idProfissionalAlocado) {
                $idRecursivo = $eventosRecursivos[$dataRecursiva] ?? $idSessao[$k] ?? $id;
                if ($rows['id'] and empty($idRecursivo)) {
                    continue;
                }
                $cloneDataGroup[$k] = $rows;
                $cloneDataGroup[$k]['id'] = $idRecursivo;
                $cloneDataGroup[$k]['data_evento'] = $dataRecursiva;
                $cloneDataGroup[$k]['id_depto_prestador_servico'] = $rows['id_depto_prestador_servico'][$k];
                $cloneDataGroup[$k]['id_profissional_alocado'] = $rows['id_profissional_alocado'][$k];
                $cloneDataGroup[$k]['valor_faturamento_profissional'] = $rows['valor_faturamento_profissional'][$k];
                $cloneDataGroup[$k]['valor_pagamento_profissional'] = $rows['valor_pagamento_profissional'][$k];
                $id = null;
            }

            $dataGroup = array_merge($dataGroup, $cloneDataGroup);
        }

        $this->sessaoLibras->setValidationRule('id_cliente', 'required|is_natural_no_zero|max_length[11]');
        $this->sessaoLibras->setValidationRule('id_depto_prestador_servico[]', 'required|is_natural_no_zero|max_length[11]');
        $this->sessaoLibras->setValidationRule('id_profissional_alocado[]', 'required|is_natural_no_zero|max_length[11]');
        $this->sessaoLibras->setValidationRule('valor_faturamento_profissional[]', 'numeric|max_length[11]');
        $this->sessaoLibras->setValidationRule('valor_pagamento_profissional[]', 'numeric|max_length[11]');
        $this->sessaoLibras->setValidationRule('id_depto_prestador_servico', false);
        $this->sessaoLibras->setValidationRule('id_profissional_alocado', false);
        $this->sessaoLibras->setValidationRule('valor_faturamento_profissional', false);
        $this->sessaoLibras->setValidationRule('valor_pagamento_profissional', false);

        $this->sessaoLibras->setValidationLabel('status', 'Status');
        $this->sessaoLibras->setValidationLabel('data_cancelamento', 'Data Cancelamento');
        $this->sessaoLibras->setValidationLabel('hora_cancelamento', 'Horário Cancelamento');
        $this->sessaoLibras->setValidationLabel('id_cliente', 'Cliente');
        $this->sessaoLibras->setValidationLabel('id_produto', 'Produto');
        $this->sessaoLibras->setValidationLabel('codigo_contrato', 'Contrato');
        $this->sessaoLibras->setValidationLabel('data_evento', 'Data Evento');
        $this->sessaoLibras->setValidationLabel('horario_inicio', 'Horário Início');
        $this->sessaoLibras->setValidationLabel('horario_termino', 'Horário Término');
        $this->sessaoLibras->setValidationLabel('qtde_horas', 'Qtde. Horas');
        $this->sessaoLibras->setValidationLabel('valor_desconto', 'Desconto');
        $this->sessaoLibras->setValidationLabel('valor_faturamento', 'Valor a ser Faturado');
        $this->sessaoLibras->setValidationLabel('custo_operacional', 'Custo Operacional');
        $this->sessaoLibras->setValidationLabel('custo_impostos', 'Impostos');
        $this->sessaoLibras->setValidationLabel('titulo_evento', 'Título do Evento');
        $this->sessaoLibras->setValidationLabel('local_evento', 'Local do Evento');
        $this->sessaoLibras->setValidationLabel('requisitante_evento', 'Requisitante');
        $this->sessaoLibras->setValidationLabel('observacoes', 'Observações Sobre o Evento');
        $this->sessaoLibras->setValidationLabel('id_depto_prestador_servico[]', 'Departamento do Prestador de Serviço');
        $this->sessaoLibras->setValidationLabel('id_profissional_alocado[]', 'Nome do Profissional Alocado(a)');
        $this->sessaoLibras->setValidationLabel('valor_faturamento_profissional[]', 'Valor a ser Faturado pelo Profissional');
        $this->sessaoLibras->setValidationLabel('valor_pagamento_profissional[]', 'Valor a ser Pago ao Profissional');

        $this->sessaoLibras->validate($dataRows) or exit(json_encode(['erro' => $this->sessaoLibras->errors()]));

        $this->sessaoLibras->skipValidation();

        $idRecursao = [];
        foreach ($dataGroup as $data) {
            unset($data['id']);
            $this->sessaoLibras->insert($data) or exit(json_encode(['erro' => $this->sessaoLibras->errors()]));
            $idRecursao[] = $this->sessaoLibras->getInsertID();
        }
        foreach ($idRecursao as $id) {
            $this->sessaoLibras->update($id, ['id_recursao' => $idRecursao[0]]);
        }

        echo json_encode(['status' => true, 'id' => $idRecursao[0] ?? $idOriginal]);
    }

    //--------------------------------------------------------------------

    private function calcularRecursaoDeEvento(array $rows = []): array
    {
        $tipoRecursao = $rows['tipo_recursao'];
        $dataInicio = $rows['data_inicio_recursao_periodo'] ?: $rows['data_inicio_recursao'];
        $dataTermino = $rows['data_termino_recursao_periodo'] ?: $rows['data_termino_recursao'];
        if ($rows['id'] and !empty($rows['eventos_recursivos_anteriores']) == false) {
            $dataInicio = $rows['data_evento'];
        }
        if ($rows['id'] and !empty($rows['eventos_recursivos_posteriores']) == false) {
            $dataTermino = $rows['data_evento'];
        }
        $qtdeRecursoes = $rows['qtde_recursoes'] ?: '1';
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

        if ($tipoRecursao === 1) {

            while ($inicio <= $termino) {
                $data[] = $inicio->format('Y-m-d');
                $inicio->add(new DateInterval($intervalo));
            }

        } elseif ($tipoRecursao === 2) {

            while ($inicio <= $termino) {
                $proximaData = clone $inicio;
                $proximaData->add(new DateInterval($intervalo));

                for ($i = 0; $i < 7; $i++) {
                    if (in_array(($inicio->format('w') + 1), $semanas)) {
                        $data[] = $inicio->format('Y-m-d');
                    }
                    $inicio->modify('+1 day');
                    if ($inicio > $termino) {
                        break 2;
                    }
                }
                $inicio = $proximaData;
            }

        } elseif ($tipoRecursao === 3) {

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

        $eventoOriginal = $this->sessaoLibras->findOne($id);

        $produto = $this->db
            ->where('id', $eventoOriginal->id_produto)
            ->get('icom_produtos')
            ->row();

        $this->db->select('id');
        if ($eventoOriginal->id_recursao) {
            if ($recursao !== '1' or $produto->dupla) {
                $this->db->where('id_recursao', $eventoOriginal->id_recursao);
            }
            if ($recursao === '2') {
                $this->db->where("data_evento BETWEEN '{$eventoOriginal->data_inicio_recursao}' AND '{$eventoOriginal->data_evento}'");
            } elseif ($recursao === '3') {
                $this->db->where("data_evento BETWEEN '{$eventoOriginal->data_evento}' AND '{$eventoOriginal->data_termino_recursao}'");
            } elseif ($recursao === '4') {
                $this->db->where("data_evento BETWEEN '{$dataInicio}' AND '{$dataTermino}'");
            } elseif ($produto->dupla) {
                $this->db->where('data_evento', $eventoOriginal->data_evento);
            }
        }
        if ($produto->dupla) {
            $this->db
                ->where('id_produto', $eventoOriginal->id_produto)
                ->where('id_cliente', $eventoOriginal->id_cliente)
                ->where('codigo_contrato', $eventoOriginal->codigo_contrato)
                ->where('data_inicio_recursao', $eventoOriginal->data_inicio_recursao)
                ->where('data_termino_recursao', $eventoOriginal->data_termino_recursao);
        } elseif ($recursao === '1') {
            $this->db->where('id', $eventoOriginal->id);
        }
        $eventos = $this->db->get('icom_sessoes_libras')->result();

        $this->db->trans_start();
        foreach ($eventos as $k => $row) {
            $this->sessaoLibras->delete($row->id) or exit(json_encode(['erro' => $this->sessaoLibras->errors()]));
        }
        $this->db->trans_complete();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_faturamento()
    {
        if ($this->faturamento->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->faturamento->errors()]));
        }
        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_pagamento()
    {
        if ($this->pagamento->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->pagamento->errors()]));
        }
        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_faturamento_aprovacoes()
    {
        if ($this->faturamento_aprovacao->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->faturamento_aprovacao->errors()]));
        }
        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_pagamento_aprovacoes()
    {
        if ($this->pagamento_aprovacao->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->pagamento_aprovacao->errors()]));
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

        $mes_ano = $this->calendar->get_month_name(date('m')) . '/' . date('Y');

        $this->m_pdf->pdf->Output('Gestão Comercial - Sessões de Libras_' . $mes_ano . '.pdf', 'D');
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
            ->select('foto, foto_descricao')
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
//				->select('(a.total_sessoes - a.qtde_horas_contratadas) * 60 AS qtde_minutos_excedentes', false)
//				->select('(a.total_sessoes - a.qtde_horas_contratadas) * 60 * b.valor_minutos_excedidos AS valor_faturamento_excedente', false)
                ->join('icom_clientes b', 'b.id = a.id_cliente')
                ->where_in('a.id_cliente', $get['cliente'] ?? [])
                ->where('a.mes_referencia', $get['mes'])
                ->where('a.ano_referencia', $get['ano'])
                ->get('icom_faturamentos_solicitacao a')
                ->row();
        }
//		print_r($faturamento);exit;

        if (empty($faturamento) or $recuperar) {
            $faturamento = $this->db
                ->select('b.id, a.id AS id_cliente, a.nome AS nome_cliente, a.cnpj, a.endereco, b.telefone', false)
                ->select('a.email_contato_principal AS email, a.email_contato_secundario AS email_secundario')
                ->select('a.contato_principal  AS contato, a.contato_secundario AS contato_secundario, a.valor_contratual_mensal')
                ->select('a.valor_contratual_mensal AS valor_hora_contratado, a.valor_minutos_excedidos, a.qtde_horas_contratadas', false)
                ->select('a.condicoes_pagamento, a.centro_custo, NULL AS data_validacao, NULL AS qtde_minutos_excedentes, 0 AS valor_faturamento_excedente', false)
                ->select('NULL AS total_sessoes, NULL AS valor_total, a.contato_secundario AS assinatura_validador, a.observacoes AS observacoes_cliente', false)
                ->select('a.telefone_contato_secundario AS telefone_validador, a.email_contato_secundario AS email_validador, NULL AS assinatura, NULL AS observacoes, NULL AS bloqueado', false)
                ->join('icom_faturamentos_solicitacao b', "b.id_cliente = a.id AND b.mes_referencia = '{$get['mes']}' AND b.ano_referencia = '{$get['ano']}'", 'left')
                ->join('icom_propostas c', "c.id_cliente = a.id AND DATE_FORMAT(c.data_entrega, '%Y.%m') <= '{$get['ano']}-{$get['mes']}'", 'left')
                ->where_in('a.id', $get['cliente'] ?? [])
                ->group_by('a.id')
                ->get('icom_clientes a')
                ->row();
        }

        $subqueryEventos1 = $this->db
            ->select(["a.id, d.nome AS nome_cliente, DATE_FORMAT(a.data_evento, '%d/%m/%Y') AS data_evento"], false)
            ->select('a.qtde_horas AS qtde_sessoes, a.titulo_evento, a.requisitante_evento, c.nome AS nome_solicitante', false)
            ->select(["IFNULL(a.valor_faturamento, IFNULL(e.valor_faturamento, a.valor_faturamento_profissional)) / GREATEST(1, a.qtde_horas) AS valor_hora"], false)
            ->select(["IFNULL(a.valor_faturamento, IFNULL(e.valor_faturamento, a.valor_faturamento_profissional)) AS valor_total"], false)
//            ->select(["IFNULL(e.valor_faturamento, a.valor_faturamento_profissional) * qtde_horas AS valor_total"], false)
//			->select(["a.requisitante_evento, (a.valor_faturamento_profissional / qtde_horas) AS valor_hora"], false)
//			->select(["a.valor_faturamento_profissional AS valor_total"], false)
            ->select(["a.horario_inicio, a.horario_termino"], false)
            ->select('NULL AS data_validacao, NULL AS assinatura_validador', false)
            ->join('icom_produtos b', 'b.id = a.id_produto')
            ->join('icom_clientes d', 'd.id = a.id_cliente')
            ->join('icom_clientes_produtos e', 'e.id_cliente = d.id AND e.id_produto = b.id', 'left')
            ->join('usuarios c', 'c.id = a.id_profissional_alocado', 'left')
            ->where_in('a.id_cliente', $get['cliente'] ?? [])
            ->group_start()
            ->where('b.dupla', null)
            ->or_where('b.dupla != 1')
            ->group_end()
            ->where('MONTH(a.data_evento)', $get['mes'])
            ->where('YEAR(a.data_evento)', $get['ano'])
            ->group_by('a.id')
            ->get_compiled_select('icom_sessoes_libras a');
        $subqueryEventos2 = $this->db
            ->select(["a.id, d.nome AS nome_cliente, DATE_FORMAT(a.data_evento, '%d/%m/%Y') AS data_evento"], false)
            ->select('a.qtde_horas AS qtde_sessoes, a.titulo_evento, a.requisitante_evento', false)
            ->select(["GROUP_CONCAT(TRIM(c.nome) ORDER BY c.nome ASC SEPARATOR ', ') AS nome_solicitante"], false)
//            ->select(["a.requisitante_evento, SUM(e.valor_faturamento) / COUNT(a.id) AS valor_hora"], false)
            ->select(["IFNULL(SUM(a.valor_faturamento_profissional), IFNULL(a.valor_faturamento, SUM(e.valor_faturamento) / GREATEST(1, COUNT(a.id)))) / GREATEST(1, a.qtde_horas) AS valor_hora"], false)
            ->select(["IFNULL(SUM(a.valor_faturamento_profissional), IFNULL(a.valor_faturamento, SUM(e.valor_faturamento) / GREATEST(1, COUNT(a.id)))) AS valor_total"], false)
//            ->select(["(SUM(e.valor_faturamento) / COUNT(a.id)) * a.qtde_horas AS valor_total"], false)
//			->select(["a.requisitante_evento, SUM(a.valor_faturamento_profissional / qtde_horas) AS valor_hora"], false)
//			->select(["SUM(a.valor_faturamento_profissional) AS valor_total"], false)
            ->select(["MIN(a.horario_inicio) AS horario_inicio, MAX(a.horario_termino) AS horario_termino"], false)
            ->select('NULL AS data_validacao, NULL AS assinatura_validador', false)
            ->join('icom_produtos b', 'b.id = a.id_produto')
            ->join('icom_clientes d', 'd.id = a.id_cliente')
            ->join('icom_clientes_produtos e', 'e.id_cliente = d.id AND e.id_produto = b.id', 'left')
            ->join('usuarios c', 'c.id = a.id_profissional_alocado', 'left')
            ->where('b.dupla', 1)
            ->where_in('a.id_cliente', $get['cliente'] ?? [])
            ->where('MONTH(a.data_evento)', $get['mes'])
            ->where('YEAR(a.data_evento)', $get['ano'])
//            ->group_by(['a.data_evento', 'a.id_recursao', 'b.id', 'e.id', "TIME_FORMAT(a.horario_inicio, '%H:%i')",])
            ->group_by(['a.data_evento', 'a.id_recursao', 'b.id', 'd.id', 'a.horario_inicio', 'a.horario_termino'])
            // ->group_by('a.id')
            ->get_compiled_select('icom_sessoes_libras a');


        $eventos = $this->db->query("SELECT s.*,
											CONCAT(DATE_FORMAT(MIN(s.horario_inicio), '%H:%i'), ' | ', DATE_FORMAT(MAX(s.horario_termino), '%H:%i')) AS horario_inicio_termino 
									 FROM (({$subqueryEventos1}) UNION ({$subqueryEventos2})) s
									 GROUP BY s.id
									 ORDER BY s.data_evento ASC,
									 		  s.horario_inicio ASC, 
									 		  s.horario_termino ASC, 
									 		  s.requisitante_evento ASC, 
									 		  s.titulo_evento ASC, 
									 		  s.nome_solicitante ASC")->result();
        if (empty($eventos)) {
            $eventos = [];
        }

        /*$eventos = $this->db->from("($sqlEventos) s")
            ->group_by(['s.data_evento', 's.id_cliente'])
            ->order_by('s.data_evento', 'asc')
            ->order_by('s.nome_solicitante', 'asc')
            ->get()->result();*/


        if (is_null($faturamento->id) or $recuperar) {
            $faturamento->mes_referencia = $get['mes'];
            $faturamento->ano_referencia = $get['ano'];
            $faturamento->total_sessoes = array_sum(array_column($eventos, 'qtde_sessoes'));
            $faturamento->qtde_minutos_excedentes = ($faturamento->total_sessoes - $faturamento->qtde_horas_contratadas) * 60;
            if ($faturamento->qtde_minutos_excedentes > 0 and false) {
                $faturamento->valor_faturamento_excedente = $faturamento->qtde_minutos_excedentes * $faturamento->valor_minutos_excedidos;
            } else {
                $faturamento->qtde_minutos_excedentes = 0;
                $faturamento->valor_faturamento_excedente = 0;
            }
            $faturamento->valor_hora = array_sum(array_column($eventos, 'valor_hora'));
        }

        $this->load->library('calendar');

        $faturamento->nome_mes_referencia = $this->calendar->get_month_name($get['mes']);
//print_r(count($eventos));
        $faturamento->total_horas = array_sum(array_column($eventos, 'qtde_sessoes'));
        if (count($eventos) == 0) {
            $faturamento->valor_franquia = $recuperar ? $faturamento->valor_hora_contratado : $faturamento->valor_total;
        } elseif (is_null($faturamento->id) or $recuperar) {
            $faturamento->valor_franquia = max($faturamento->valor_hora_contratado, array_sum(array_column($eventos, 'valor_total')));
        } else {
            $faturamento->valor_franquia = $faturamento->valor_hora_contratado * $faturamento->qtde_horas_contratadas;
        }
        /*if (count($eventos) == 0) {
            $faturamento->valor_franquia = $faturamento->valor_hora_contratado * $faturamento->qtde_horas_contratadas;
        } elseif ($faturamento->total_horas < $faturamento->qtde_horas_contratadas) {
            $faturamento->valor_franquia = $faturamento->valor_hora_contratado;
        } else {
            $faturamento->valor_franquia = array_sum(array_column($eventos, 'valor_total'));
        }*/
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
        $this->faturamento->save($data) or exit(json_encode(['erro' => $this->faturamento->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar_solicitacao_faturamento()
    {
        $this->load->library('entities');
        $data = $this->entities->create('IcomFaturamentoSolicitacao', $this->input->post());
        $this->faturamento->save($data->toArray()) or exit(json_encode(['erro' => $this->faturamento->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function imprimir_solicitacao_faturamento()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table_faturamento thead tr th { font-size: 11px; padding: 5px; text-align: center; font-weight: bold; } ';
        $stylesheet .= '#table_faturamento thead tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#table_faturamento tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '#faturamento tr td { font-size: 12px; } ';
        $stylesheet .= '.table thead th { font-size: 11px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '.table tbody td { font-size: 11px; padding: 5px; vertical-align: top; } ';
        $stylesheet .= '.table tbody td { font-size: 11px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->setTopMargin(88);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->solicitacao_faturamento(true));

        $this->load->library('Calendar');

        $mes_ano = $this->calendar->get_month_name(date('m')) . '/' . date('Y');

        $this->m_pdf->pdf->Output('Solicitação de Faturamento - Sessões de Libras_' . $mes_ano . '.pdf', 'D');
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
            ->get('icom_pagamentos_solicitacao a')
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
                ->join('icom_pagamentos_solicitacao e', "e.id_profissional_alocado = c.id AND e.mes_referencia ='{$get['mes']}' AND e.ano_referencia ='{$get['ano']}'", 'left')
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
            ->select(["SUM(a.qtde_horas) AS qtde_horas_original"], false)
            ->select(["SUM(a.valor_pagamento_profissional) AS valor_total_original"], false)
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
                '12' => 'Dezembro'
            ],
            'data_atual' => date('d') . ' de ' . $this->calendar->get_month_name(date('m')) . ' de ' . date('Y'),
            'query_string' => http_build_query($get)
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

        $this->pagamento->setValidationLabel('data_emissao', 'Data Emissão');
        $this->pagamento->setValidationLabel('nome_solicitante ', 'Solicitante');
        $this->pagamento->setValidationLabel('nota_fiscal', 'Nº Nota Fiscal');
        $this->pagamento->setValidationLabel('mes_referencia', 'Mês Referência');
        $this->pagamento->setValidationLabel('tipo_pagamento', 'Tipo Pagamento');
        $this->pagamento->setValidationLabel('total_horas', 'Total Horas');
        $this->pagamento->setValidationLabel('valor_total', 'Valor Total');
        $this->pagamento->setValidationLabel('data_validacao', 'Assinatura');
        $this->pagamento->setValidationLabel('assinatura_validador', 'Assinatura');
        $this->pagamento->setValidationLabel('assinatura', 'Assinatura');

        $this->pagamento->save($data) or exit(json_encode(['erro' => $this->pagamento->errors()]));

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


//		$stylesheet = '#table thead tr th { font-size: 10px; padding: 5px; text-align: center; font-weight: bold; } ';
//		$stylesheet .= '#table thead tr { border-width: 5px; border-color: #ddd; } ';
//		$stylesheet .= '#table tbody td { font-size: 10px; padding: 5px; } ';
//		$stylesheet .= '#pagamento thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: bold; } ';
//		$stylesheet .= '#pagamento thead tr { border-width: 5px; border-color: #ddd; } ';
//		$stylesheet .= '#pagamento tbody td { font-size: 11px; padding: 5px; } ';
//		$stylesheet .= '.table thead tr th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
//		$stylesheet .= '.table tbody tr td { font-size: 12px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->setTopMargin(50);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->solicitacao_pagamento(true));

        $this->load->library('Calendar');

        $mes_ano = $this->calendar->get_month_name(date('m')) . '/' . date('Y');

        $this->m_pdf->pdf->Output('Solicitação de Pagamento - Sessões de Libras_' . $mes_ano . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function consolidado_faturamento($isPdf = false)
    {
        $empresa = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')->row();

        $usuario = $this->db
            ->select('a.nome, a.email, b.nome AS departamento')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->get('usuarios a')->row();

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
                ->or_where("CHAR_LENGTH('{$tipoCliente}') = 0")
                ->group_end()
                ->order_by('b.nome', 'asc')
                ->order_by('a.data_validacao', 'asc')
                ->get('icom_faturamentos_solicitacao a')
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
                ->or_where("CHAR_LENGTH('{$tipoCliente}') = 0")
                ->group_end()
                ->order_by('b.nome', 'asc')
                ->order_by('a.data_validacao', 'asc')
                ->get('icom_faturamentos_consolidados a')
                ->result();
        }

        $this->load->library('calendar');
        $aprovacao->nome_mes_referencia = $this->calendar->get_month_name($get['mes']);

        $get['recuperar'] = (int)(!$recuperar);

        $this->load->model('icom_cliente_model', 'clientes');

        $totalHoras = array_sum(array_filter(array_column($faturamentos, 'total_horas')));
        $valorTotal = array_sum(array_filter(array_column($faturamentos, 'valor_total')));

        $data = [
            'aprovacao' => $aprovacao,
            'mes' => $get['mes'],
            'ano' => $get['ano'],
            'empresa' => $empresa,
            'usuario' => $usuario,
            'tipos_clientes' => ['' => 'Todos'] + $this->clientes::tipo(),
            'tipo_cliente' => $tipoCliente,
            'faturamentos' => $faturamentos,
            'total_horas' => $totalHoras,
            'valor_total' => $valorTotal,
            'is_pdf' => $isPdf === true,
            'recuperado' => $recuperar,
            'data_atual' => date('d') . ' de ' . $this->calendar->get_month_name(date('m')) . ' de ' . date('Y'),
            'query_string' => http_build_query($get)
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
        $recuperado = $this->input->post('recuperado');

        $this->load->model('icom_faturamento_consolidado_model', 'consolidados');
        $consolidados = $this->consolidados->where('id_aprovacao', $id)->findAll();

//		if (empty($consolidados) or $recuperado) {
        $data = $this->db
            ->select("c.id, '{$id}' AS id_aprovacao, a.id_cliente", false)
            ->select('a.total_sessoes AS total_horas, a.valor_total, a.data_validacao, a.assinatura_validador')
            ->join('icom_clientes b', 'b.id = a.id_cliente')
            ->join('icom_faturamentos_consolidados c', 'c.id_cliente = a.id_cliente', 'left')
            ->join('icom_faturamentos_aprovacoes d', "d.id = c.id_aprovacao AND d.id = '{$id}' AND d.mes_referencia = a.mes_referencia AND d.ano_referencia = a.ano_referencia", 'left')
            ->where('a.mes_referencia', $this->input->post('mes'))
            ->where('a.ano_referencia', $this->input->post('ano'))
            ->order_by('b.nome', 'asc')
            ->order_by('a.data_validacao', 'asc')
            ->group_by('a.id')
            ->get('icom_faturamentos_solicitacao a')
            ->result();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum prestador validado encontrado.']));
        }
//		}

        $this->load->model('icom_faturamento_aprovacao_model', 'aprovacoes');

        $this->db->trans_start();

        $aprovacao = [
            'id' => $id,
            'id_empresa' => $this->session->userdata('empresa'),
            'mes_referencia' => $this->input->post('mes'),
            'ano_referencia' => $this->input->post('ano'),
            'data_aprovacao' => date('Y-m-d H:i:s'),
            'id_usuario_aprovador' => $this->session->userdata('id')
        ];
        $this->aprovacoes->save($aprovacao);
        if (empty($id)) {
            $id = $this->db->insert_id();
        }

        if ($consolidados or $recuperado) {
            /*$this->consolidados
                ->where('id_aprovacao', $id)
                ->where_not_in('id', array_filter(array_column($data, 'id')) + [0])
                ->delete();*/
        }
//		if (empty($consolidados) or $recuperado) {
        foreach ($data as $row) {
            $row->id_aprovacao = $id;
            if ($row->id) {
                $this->consolidados->update($row->id, $row);
            } else {
                $this->consolidados->insert($row);
            }
        }
//		}
        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => $this->consolidados->errors()]));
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

        $this->load->model('icom_faturamento_consolidado_model', 'consolidados');
        $consolidados = $this->consolidados->where('id_aprovacao', $id)->findAll();

//		if (empty($consolidados) or $recuperado) {
        $data = $this->db
            ->select("c.id, '{$id}' AS id_aprovacao, a.id_cliente", false)
            ->select('a.total_sessoes AS total_horas, a.valor_total, a.data_validacao, a.assinatura_validador')
            ->select('c.data_nova_validacao, c.data_aprovacao, c.data_faturado')
            ->join('icom_clientes b', 'b.id = a.id_cliente')
            ->join('icom_faturamentos_consolidados c', 'c.id_cliente = a.id_cliente', 'left')
            ->join('icom_faturamentos_aprovacoes d', "d.id = c.id_aprovacao AND d.id = '{$id}' AND d.mes_referencia = a.mes_referencia AND d.ano_referencia = a.ano_referencia", 'left')
            ->where('a.mes_referencia', $this->input->post('mes'))
            ->where('a.ano_referencia', $this->input->post('ano'))
            ->group_by(['a.id', 'b.nome', 'a.data_validacao'])
            ->order_by('b.nome', 'asc')
            ->order_by('a.data_validacao', 'asc')
            ->get('icom_faturamentos_solicitacao a')
            ->result();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum prestador validado encontrado.']));
        }
//		}

        $this->load->model('icom_faturamento_aprovacao_model', 'aprovacoes');

        $this->db->trans_start();

        $aprovacao = [
            'id_empresa' => $this->session->userdata('empresa'),
            'mes_referencia' => $this->input->post('mes'),
            'ano_referencia' => $this->input->post('ano'),
            'data_aprovacao' => strToDate($this->input->post('data_aprovacao')),
            'id_usuario_aprovador' => $this->input->post('id_usuario_aprovador')
        ];
        $this->aprovacoes->update($this->input->post('id'), $aprovacao);

        if ($recuperado) {
            $this->consolidados
                ->where('id_aprovacao', $id)
                ->where_not_in('id', array_filter(array_column($data, 'id')) + [0])
                ->delete();
        }

        $dataNovaValidacao = $this->input->post('data_nova_validacao');
        $dataAprovacaoFaturamento = $this->input->post('data_aprovacao_faturamento');
        $dataFaturado = $this->input->post('data_faturado');
        $this->consolidados->skipValidation();
        foreach ($data as $k => $row) {
            $row->id_aprovacao = $id;
            $row->data_nova_validacao = strToDate($dataNovaValidacao[$row->id ?? $k] ?? '');
            $row->data_aprovacao = strToDate($dataAprovacaoFaturamento[$row->id ?? $k] ?? '');
            $row->data_faturado = strToDate($dataFaturado[$row->id ?? $k] ?? '');
            $this->consolidados->save($row);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => $this->consolidados->errors()]));
        }

        /*$dataNovaValidacao = $this->input->post('data_nova_validacao');
        $dataAprovacaoFaturamento = $this->input->post('data_aprovacao_faturamento');
        $dataFaturado = $this->input->post('data_faturado');
        foreach ($dataNovaValidacao as $id => $value) {
            $dataSolicitacao = [
                'data_nova_validacao' => strToDate($value),
                'data_aprovacao' => strToDate($dataAprovacaoFaturamento[$id]),
                'data_faturado' => strToDate($dataFaturado[$id]),
            ];
            $this->db->update('icom_faturamentos_consolidado', $dataSolicitacao, ['id' => $id]);
        }*/

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function consolidado_pagamento($isPdf = false)
    {
        $empresa = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')->row();

        $usuario = $this->db
            ->select('a.nome, a.email, b.nome AS departamento')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->get('usuarios a')->row();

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

        if (empty($recuperar)) {
            $pagamentos = $this->db
                ->select('b.nome, a.total_horas, a.valor_total, a.assinatura_validador, a.data_validacao')
                ->join('usuarios b', 'b.id = a.id_usuario_prestador')
                ->join('icom_pagamentos_aprovacoes c', 'c.id = a.id_aprovacao')
                ->where('c.mes_referencia', $get['mes'])
                ->where('c.ano_referencia', $get['ano'])
                ->order_by('b.nome', 'asc')
                ->order_by('a.data_validacao', 'asc')
                ->get('icom_pagamentos_consolidados a')
                ->result();
        } else {
            $aprovacao = $this->db
                ->select('a.id, b.nome AS nome_usuario_aprovador')
                ->select('a.mes_referencia, a.ano_referencia, a.data_aprovacao')
                ->join('usuarios b', 'b.id = a.id_usuario_aprovador')
                ->where('a.id_empresa', $this->session->userdata('empresa'))
                ->where('a.mes_referencia', $get['mes'])
                ->where('a.ano_referencia', $get['ano'])
                ->get('icom_pagamentos_aprovacoes a')
                ->row();


//			$idAprovacao = $aprovacao->id ?? null;
//			$aprovacao = new stdClass();
//			$aprovacao->id = $idAprovacao;
//			$aprovacao->ano_referencia = $aprovacao->ano_referencia ?? $get['ano'];
        }

        if (empty($aprovacao)) {
            $aprovacao = new stdClass();
            $aprovacao->id = null;
            $aprovacao->nome_usuario_aprovador = null;
            $aprovacao->mes_referencia = $get['mes'];
            $aprovacao->ano_referencia = $get['ano'];
            $aprovacao->data_aprovacao = null;
        }

//		if (!empty($pagamentos) == false or $recuperar) {
        if ($recuperar) {
            $pagamentos = $this->db
                ->select('b.nome, a.total_horas, a.valor_total, a.assinatura_validador, a.data_validacao')
                ->join('usuarios b', 'b.id = a.id_profissional_alocado')
                ->where('a.mes_referencia', $get['mes'])
                ->where('a.ano_referencia', $get['ano'])
                ->order_by('b.nome', 'asc')
                ->order_by('a.data_validacao', 'asc')
                ->get('icom_pagamentos_solicitacao a')
                ->result();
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
            'query_string' => http_build_query($get)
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
            'id_usuario_aprovador' => $this->session->userdata('id')
        ];

        $this->load->model('icom_pagamento_aprovacao_model', 'aprovacoes');

        if ($this->aprovacoes->save($data) == false) {
            exit(json_encode(['erro' => $this->aprovacoes->errors()]));
        }
        $data['id'] = $this->aprovacoes->getInsertId() ?: $id;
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

        $this->load->model('icom_pagamento_consolidado_model', 'consolidados');
        $consolidados = $this->consolidados->where('id_aprovacao', $id)->findAll();

        if (empty($consolidados) or $recuperado) {
            $data = $this->db
                ->select("c.id, '{$id}' AS id_aprovacao", false)
                ->select('a.id_profissional_alocado AS id_usuario_prestador')
                ->select('a.total_horas, a.valor_total, a.data_validacao, a.assinatura_validador')
                ->join('usuarios b', 'b.id = a.id_profissional_alocado')
                ->join('icom_pagamentos_consolidados c', 'c.id_usuario_prestador = a.id_profissional_alocado', 'left')
                ->join('icom_pagamentos_aprovacoes d', "d.id = c.id_aprovacao AND d.id = '{$id}' AND d.mes_referencia = a.mes_referencia AND d.ano_referencia = a.ano_referencia", 'left')
                ->where('a.mes_referencia', $this->input->post('mes'))
                ->where('a.ano_referencia', $this->input->post('ano'))
                ->order_by('b.nome', 'asc')
                ->order_by('a.data_validacao', 'asc')
                ->group_by('a.id')
                ->get('icom_pagamentos_solicitacao a')
                ->result();

            if (empty($data)) {
                exit(json_encode(['erro' => 'Nenhum prestador validado encontrado.']));
            }
        }

        $this->load->model('icom_pagamento_aprovacao_model', 'aprovacoes');

        $this->db->trans_start();

        $aprovacao = [
            'id_empresa' => $this->session->userdata('empresa'),
            'mes_referencia' => $this->input->post('mes'),
            'ano_referencia' => $this->input->post('ano'),
            'data_aprovacao' => strToDate($this->input->post('data_aprovacao')),
            'id_usuario_aprovador' => $this->input->post('id_usuario_aprovador')
        ];
        $this->aprovacoes->update($this->input->post('id'), $aprovacao);

        if ($recuperado) {
            $this->consolidados
                ->where('id_aprovacao', $id)
                ->where_not_in('id', array_filter(array_column($data, 'id')) + [0])
                ->delete();
        }
        $this->consolidados->skipValidation();
        foreach ($data as $row) {
            $row->id_aprovacao = $id;
            $this->consolidados->save($row);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => $this->consolidados->errors()]));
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

        $mes_ano = $this->calendar->get_month_name(date('m')) . '/' . date('Y');

        $this->m_pdf->pdf->Output('Consolidado de Faturamento - Sessões de Libras_' . $mes_ano . '.pdf', 'D');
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

        $mes_ano = $this->calendar->get_month_name(date('m')) . '/' . date('Y');

        $this->m_pdf->pdf->Output('Consolidado de Pagamento - Sessões de Libras_' . $mes_ano . '.pdf', 'D');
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
                    'bold' => true
                ]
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
                ->or_where("CHAR_LENGTH('{$tipoCliente}') = 0")
                ->group_end()
                ->order_by('b.nome', 'asc')
                ->order_by('a.data_validacao', 'asc')
                ->get('icom_faturamentos_solicitacao a')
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
                ->or_where("CHAR_LENGTH('{$tipoCliente}') = 0")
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

        $fileName = "arquivos/temp/Consolidado_faturamento_{$mesAno}.xlsx";

        $this->phpspreadsheet->writer->save($fileName);
        header("Content-Type: application/vnd.ms-excel");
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
                    'bold' => true
                ]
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
            ->get('icom_pagamentos_solicitacao a')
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

        $fileName = "arquivos/temp/ConsolidadoPagPrest_{$mesAno}.xlsx";

        $this->phpspreadsheet->writer->save($fileName);
        header("Content-Type: application/vnd.ms-excel");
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
            ->update('icom_faturamentos_solicitacao');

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
