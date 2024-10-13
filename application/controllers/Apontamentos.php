<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamentos extends MY_Controller
{
    public function index()
    {
        $empresa = $this->session->userdata('empresa');

        $qb = $this->db
            ->where('id_empresa', $empresa);
        if (!in_array($this->session->userdata('nivel'), [8, 9, 10, 18]) and
            $this->session->userdata('tipo') != 'empresa') {
            $qb->where('nome', $this->session->userdata('depto'));
        }
        $arrDeptos = $qb
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $deptos = array_column($arrDeptos, 'nome', 'id');

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $nivelPerformance = [];
        foreach ($this->IcomAlocadoModel::NIVEIS_PERFORMANCE as $k => $nivel) {
            $nivelPerformance[] = '<strong>' . $k . '</strong> - ' . $nivel;
        }

        $rowSupervisores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_setores b', 'b.id = a.id_setor OR b.nome = a.setor')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.status', 1)
            ->where('a.nivel_acesso', 10)
            ->where('b.id', $this->session->userdata('setor'))
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $supervisores = ['' => 'Todos'] + array_column($rowSupervisores, 'nome', 'id');

        $this->load->model('usuario_model', 'UsuarioModel');
        $this->load->model('Icom_apontamento_model', 'IcomApontamentoModel');

        $data = [
            'id_empresa' => $empresa,
            'tipo_evento' => ['' => 'selecione...'] + $this->IcomApontamentoModel::TIPOS_EVENTO,
            'nivel_performance' => implode('; ', $nivelPerformance),
            'deptos' => count($deptos) === 1 ? $deptos : ['' => 'Todos'] + $deptos,
            'areas' => ['' => 'Todas'],
            'setores' => ['' => 'Todos'],
            'status' => ['' => 'Todos'] + $this->UsuarioModel::STATUS,
            'supervisores' => $supervisores,
            'depto_atual' => count($deptos) === 1 ? array_keys($deptos)[0] : '',
            'area_atual' => $this->session->userdata('area'),
            'setor_atual' => $this->session->userdata('setor'),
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

        $this->load->view('apontamentos', $data);
    }

    //--------------------------------------------------------------------

    public function montar_filtragem()
    {
        $depto = $this->input->post('id_depto');
        $area = $this->input->post('id_area');
        $setor = $this->input->post('id_setor');

        $rowAreas = $this->db
            ->where('id_departamento', $depto)
            ->order_by('nome', 'asc')
            ->get('empresa_areas')
            ->result();

        $rowSetores = $this->db
            ->select('a.*', false)
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->where('b.id', $area)
            ->where('b.id_departamento', $depto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $areas = ['' => 'Todas'] + array_column($rowAreas, 'nome', 'id');
        $setores = ['' => 'Todos'] + array_column($rowSetores, 'nome', 'id');

        $data = [
            'areas' => form_dropdown('', $areas, $area),
            'setores' => form_dropdown('', $setores, $setor),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function filtrar_alocacao()
    {
        $depto = $this->input->post('id_depto');
        $area = $this->input->post('id_area');
        $setor = $this->input->post('id_setor');

        $data = $this->montarEstrutura($depto, $area, $setor);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    private function montarEstrutura(?string $idDepto = null, ?string $idArea = null, ?string $idSetor = null): array
    {
        $rowAreas = $this->db
            ->select('id, nome')
            ->where('id_departamento', $idDepto)
            ->order_by('nome', 'asc')
            ->get('empresa_areas')
            ->result();

        $areas = ['' => 'Todas'] + array_column($rowAreas, 'nome', 'id');

        $rowSetores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->where('a.id_area', $idArea)
            ->where('b.id_departamento', $idDepto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $setores = ['' => 'Todos'] + array_column($rowSetores, 'nome', 'id');

        return [
            'areas' => form_dropdown('', $areas, $idArea),
            'setores' => form_dropdown('', $setores, $idSetor),
        ];
    }

    //--------------------------------------------------------------------

    public function alocar_novo_mes()
    {
        $this->load->library('entities');

        $post = $this->input->post();
        unset($post['status']);

        $data = $this->entities->create('IcomAlocacao', $post);
        $data->id_empresa = $this->session->userdata('empresa');

        $alocacaoExistente = $this->db
            ->where($data->toArray())
            ->get('icom_alocacoes')
            ->num_rows();

        if ($alocacaoExistente) {
            exit(json_encode(['erro' => 'Este mês já foi iniciado.']));
        }

        $alocadosExistentes = $this->db
            ->where('id_empresa', $data->id_empresa)
            ->where('tipo', 'funcionario')
            ->where('id_depto', $data->id_depto)
            ->where('id_area', $data->id_area)
            ->where('id_setor', $data->id_setor)
            ->where('status', 1)
            ->where_in('tipo_vinculo', [1, 2, 7])
            ->get('usuarios')
            ->num_rows();

        if (empty($alocadosExistentes)) {
            exit(json_encode(['erro' => 'Nenhum colaborador ativo ou com tipo de vínculo apropriado encontrado.']));
        }

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $this->IcomAlocacaoModel->save($data) or exit(json_encode(['erro' => $this->IcomAlocacaoModel->errors()]));

        $idAlocacao = !empty($data->id) ? $data->id : $this->IcomAlocacaoModel->getInsertID();

        $dataAlocados = $this->db
            ->select("'$idAlocacao' AS id_alocacao", false)
            ->select('a.id AS id_usuario, a.nome AS nome_usuario, a.id_funcao, a.matricula')
            ->select("(CASE a.tipo_vinculo WHEN 1 THEN 'CLT' WHEN 2 THEN 'MEI' WHEN 7 THEN 'MEI Esporádico' END) AS categoria", false)
            ->where('a.id_empresa', $data->id_empresa)
            ->where('a.tipo', 'funcionario')
            ->where('a.id_depto', $data->id_depto)
            ->where('a.id_area', $data->id_area)
            ->where('a.id_setor', $data->id_setor)
            ->where('a.status', 1)
            ->where_in('a.tipo_vinculo', [1, 2, 7])
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result_array();

        $this->db->insert_batch('icom_alocados', $dataAlocados);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function desalocar_mes()
    {
        $post = $this->input->post();
        unset($post['status']);
        unset($post['senha_exclusao']);

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $alocacao = $this->IcomAlocacaoModel->where($post)->first();
        if (empty($alocacao)) {
            exit(json_encode(['erro' => 'Mês não encontrado ou desalocado recentemente.']));
        }

        $this->IcomAlocacaoModel->delete($alocacao->id) or exit(json_encode(['erro' => $this->IcomAlocacaoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function preparar_novo_alocado()
    {
        $post = $this->input->post();
        unset($post['status']);

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $alocacao = $this->IcomAlocacaoModel->where($post)->first();
        if (empty($alocacao)) {
            exit(json_encode(['erro' => 'Mês não alocado']));
        }

        $usuarios = $this->db
            ->select('a.id, a.nome')
            ->join('icom_alocados b', "b.id_usuario = a.id AND b.id_alocacao = '$alocacao->id'", 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.tipo', 'funcionario')
            ->where('a.id_depto', $alocacao->id_depto)
            ->where('a.id_area', $alocacao->id_area)
            ->where('a.id_setor', $alocacao->id_setor)
            ->where('a.status', 1)
            ->where_in('a.tipo_vinculo', [1, 2, 7])
            ->where('b.id', null)
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        if (empty($usuarios)) {
            exit(json_encode(['erro' => 'Nenhum colaborador encontrado.']));
        }

        $data = [
            'id_alocacao' => $alocacao->id,
            'id_usuario' => form_multiselect('', array_column($usuarios, 'nome', 'id')),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function inserir_alocado()
    {
        $idAlocacao = $this->input->post('id_alocacao');
        $idUsuario = $this->input->post('id_usuario');
        if (is_array($idUsuario) == false) {
            $idUsuario = [$idUsuario];
        }

        $data = $this->db
            ->select("'$idAlocacao' AS id_alocacao", false)
            ->select('a.id AS id_usuario, a.nome AS nome_usuario, a.id_funcao, a.matricula')
            ->select("(CASE a.tipo_vinculo WHEN 1 THEN 'CLT' WHEN 2 THEN 'MEI' WHEN 7 THEN 'MEI Esporádico' END) AS categoria", false)
            ->select("b.valor_hora_mei, b.valor_mes_clt, '00:00:00' AS desconto_folha", false)
            ->select('b.qtde_horas_mei, b.qtde_horas_dia_mei, b.qtde_meses_clt, b.qtde_horas_dia_clt')
            ->select('b.horario_entrada, b.horario_intervalo, b.horario_retorno, b.horario_saida')
            ->join('icom_postos b', 'b.id_usuario = a.id AND b.id_setor = a.id_setor', 'left')
            ->join('icom_alocados c', "c.id_usuario = a.id AND c.id_alocacao = '$idAlocacao'", 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.tipo', 'funcionario')
            ->where_in('a.id', $idUsuario)
            ->where('a.status', 1)
            ->where_in('a.tipo_vinculo', [1, 2, 7])
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result_array();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum colaborador selecionado.']));
        }

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $this->IcomAlocadoModel->skipValidation();

        $this->IcomAlocadoModel->insertBatch($data) or exit(json_encode(['erro' => $this->IcomAlocadoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function alterar_alocado()
    {
        $post = $this->input->post();
        $id = $post['id'];
        unset($post['id']);

        $this->load->library('entities');
        $data = $this->entities->create('IcomAlocado', $post);

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $this->IcomAlocadoModel->setValidationLabel('nota_fiscal_pagto', 'Nota Fiscal');
        $this->IcomAlocadoModel->setValidationLabel('justificativa_pagto', 'Justificativa');
        $this->IcomAlocadoModel->setValidationLabel('data_liberacao_pagto', 'Data de Liberação de Pagamento');
        $this->IcomAlocadoModel->setValidationLabel('observacoes_pagto', 'Observações');
        $this->IcomAlocadoModel->setValidationLabel('qtde_horas_pagto', 'Quantidade');
        $this->IcomAlocadoModel->setValidationLabel('valor_total_pagto', 'Valor Total (R$)');

        $this->IcomAlocadoModel->update($id, $data) or exit(json_encode(['erro' => $this->IcomAlocadoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function aprovar_pagamento_prestador()
    {
        $data = [
            'data_aprovacao_pagto' => date('Y-m-d H:i:s'),
            'id_usuario_aprovador_pagto' => $this->session->userdata('id'),
            'nome_aprovador_pagto' => $this->session->userdata('nome'),
        ];

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        if ($this->IcomAlocadoModel->update($this->input->post('id'), $data) == false) {
            exit(json_encode(['erro' => $this->IcomAlocadoModel->errors()]));
        }

        $data['data_aprovacao_pagto'] = datetimeFormat($data['data_aprovacao_pagto'], true);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function aprovar_pagamento_prestadores()
    {
        $data = [
            'data_aprovacao_pagto' => date('Y-m-d H:i:s'),
            'id_usuario_aprovador_pagto' => $this->session->userdata('id'),
        ];

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        if ($this->IcomAlocacaoModel->update($this->input->post('id'), $data) == false) {
            exit(json_encode(['erro' => $this->IcomAlocacaoModel->errors()]));
        }

        $data['nome_aprovador_pagto'] = $this->session->userdata('nome');
        $data['data_aprovacao_pagto'] = datetimeFormat($data['data_aprovacao_pagto'], true);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_pagamento_prestadores()
    {
        $recalculado = $this->input->post('recalculado');
        if ($recalculado) {
            $data = $this->db
                ->select('d.id, a.id_alocacao, a.id AS id_alocado, a.nome_usuario')
                ->select('a.desconto_folha, a.qtde_horas_pagto, a.valor_total_pagto')
                ->select(["(CASE c.categoria WHEN 'MEI' THEN c.qtde_horas_mei WHEN 'CLT' THEN c.qtde_meses_clt END) AS qtde_horas_mes"], false)
                ->select('a.id_usuario_aprovador_pagto, a.nome_aprovador_pagto, a.data_aprovacao_pagto')
                ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
                ->join('icom_postos c', 'c.id_usuario = a.id_usuario AND c.id_setor = b.id_setor', 'left')
                ->join('icom_pagamento_prestadores d', 'd.id_alocacao = b.id AND d.id_alocado = a.id', 'left')
                ->where('a.id_alocacao', $this->input->post('id'))
                ->group_by('a.id')
                ->get('icom_alocados a')
                ->result();
        } else {
            $data = $this->db
                ->select('d.id, a.id_alocacao, a.id AS id_alocado, a.nome_usuario')
                ->select(['IFNULL(d.desconto_folha, a.desconto_folha) AS desconto_folha'], false)
                ->select(["IFNULL(d.qtde_horas_mes, (CASE c.categoria WHEN 'MEI' THEN c.qtde_horas_mei WHEN 'CLT' THEN c.qtde_meses_clt END)) AS qtde_horas_mes"], false)
                ->select(['IFNULL(d.qtde_horas_pagto, a.qtde_horas_pagto) AS qtde_horas_pagto'], false)
                ->select(['IFNULL(d.valor_total_pagto, a.valor_total_pagto) AS valor_total_pagto'], false)
                ->select('a.id_usuario_aprovador_pagto, a.nome_aprovador_pagto, a.data_aprovacao_pagto')
                ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
                ->join('icom_postos c', 'c.id_usuario = a.id_usuario AND c.id_setor = b.id_setor', 'left')
                ->join('icom_pagamento_prestadores d', 'd.id_alocacao = b.id AND d.id_alocado = a.id', 'left')
                ->where('a.id_alocacao', $this->input->post('id'))
                ->group_by('a.id')
                ->get('icom_alocados a')
                ->result();
        }

        $this->load->model('Icom_alocado_pagamento_model', 'IcomAlocadoPagamentoModel');

        $this->db->trans_start();

        if ($data) {
            $alocacao = [
                'data_aprovacao_pagto' => strToDate($this->input->post('data_aprovacao_pagto')),
                'id_usuario_aprovador_pagto' => $this->input->post('id_usuario_aprovador_pagto'),
            ];

            $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

            $this->IcomAlocacaoModel->updadte($this->input->post('id'), $alocacao);
        }

        foreach ($data as $row) {
            $this->IcomAlocadoPagamentoModel->save($row);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => $this->IcomAlocadoPagamentoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_alocado()
    {
        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $this->IcomAlocadoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomAlocadoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function listar_eventos()
    {
        parse_str($this->input->post('busca'), $busca);
        $supervisor = $this->input->post('supervisor');

        $query = $this->db
            ->select('a.id, a.nome_usuario')
            ->select("CONCAT(TIME_FORMAT(IFNULL(d.horario_entrada, a.horario_entrada), '%H:%i'), ' - ', TIME_FORMAT(IFNULL(d.horario_saida, a.horario_saida), '%H:%i')) AS horario", false)
            ->select('a.categoria')
            ->select('c.banco_horas_icom AS banco_horas', false)
            ->select(["IFNULL(a.desconto_folha, IFNULL(SEC_TO_TIME(SUM(TIME_TO_SEC(e.desconto_folha))), '')) AS desconto_folha"], false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('usuarios c', 'c.id = a.id_usuario')
            ->join('icom_postos d', 'd.id_setor = b.id_setor AND d.id_usuario = a.id_usuario', 'left')
            ->join('icom_apontamentos e', 'e.id_alocado = a.id', 'left')
            ->where('b.id_empresa', $busca['id_empresa'])
            ->where('b.id_depto', $busca['id_depto'])
            ->where('b.id_area', $busca['id_area'])
            ->where('b.id_setor', $busca['id_setor'])
            ->where('b.mes', $busca['mes'])
            ->where('b.ano', $busca['ano'])
            ->group_start()
            ->where('c.status', $busca['status'])
            ->or_where("CHAR_LENGTH('{$busca['status']}')", 0)
            ->group_end()
            ->group_start()
            ->where('d.id_supervisor', $supervisor)
            ->or_where("CHAR_LENGTH('$supervisor')", 0)
            ->group_end()
            ->group_by('a.id')
            ->get('icom_alocados a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $this->load->model('Icom_apontamento_model', 'IcomApontamentoModel');

        $apontamentos = $this->IcomApontamentoModel
            ->select("id_alocado, DATE_FORMAT(data, '%e') AS dia, tipo_evento", false)
            ->select("DATE_FORMAT(horario_entrada, '%H:%i') AS horario_entrada", false)
            ->select("DATE_FORMAT(horario_saida, '%H:%i') AS horario_saida", false)
            ->select("DATE_FORMAT(horario_entrada_2, '%H:%i') AS horario_entrada_2", false)
            ->select("DATE_FORMAT(horario_saida_2, '%H:%i') AS horario_saida_2", false)
            ->where_in('id_alocado', array_column($output->data, 'id') + [0])
            ->where('MONTH(data)', $busca['mes'])
            ->where('YEAR(data)', $busca['ano'])
            ->group_by(['id_alocado', 'data'])
            ->findAll();

        $eventos = [];

        foreach ($apontamentos as $apontamento) {
            $eventos[$apontamento->id_alocado][$apontamento->dia] = $apontamento;
        }

        $data = [];

        $dias = range(1, 31);

        $this->load->helper('time');

        foreach ($output->data as $row) {
            $cols = [
                '<button type="button" class="btn btn-danger btn-xs" onclick="deleteAlocado(\'' . $row->id . '\')" title="Desalocar colaborador(a)"><i class="glyphicon glyphicon-trash"></i></button>',
                $row->nome_usuario,
                $row->horario,
                $row->categoria,
                timeSimpleFormat($row->banco_horas),
                timeSimpleFormat($row->desconto_folha),
            ];

            foreach ($dias as $dia) {
                $cols[] = $eventos[$row->id][$dia] ?? '';
            }

            $cols[] = $row->id;
            $data[] = $cols;
        }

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
            'qtde_dias' => $this->calendar->get_total_days($busca['mes'], $busca['ano']),
            'semana' => $semana,
        ];

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_totalizacoes()
    {
        parse_str($this->input->post('busca'), $busca);

        $output = $this->montarTotalizacao($busca);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    private function montarTotalizacao(array $busca)
    {
        $idUsuario = $this->input->post('id_usuario');

        $query = $this->db
            ->select('a.nome_usuario')
            ->select(["TIME_FORMAT(a.horario_entrada, '%H:%i') AS horario_entrada"], false)
            ->select(["TIME_FORMAT(a.horario_saida, '%H:%i') AS horario_saida"], false)
            ->select(['c.banco_horas_icom AS banco_horas'], false)
            ->select(['SUM(TIME_TO_SEC(IF(d.saldo_banco_horas > 0, d.saldo_banco_horas, NULL)) + TIME_TO_SEC(IF(d.saida_banco_horas > 0, d.saida_banco_horas, NULL))) AS saldo_positivo'], false)
            ->select(['SUM(TIME_TO_SEC(IF(d.saldo_banco_horas < 0, d.saldo_banco_horas, NULL)) + TIME_TO_SEC(IF(d.saida_banco_horas < 0, d.saida_banco_horas, NULL))) AS saldo_negativo'], false)
            ->select(['SUM(TIME_TO_SEC(d.saldo_banco_horas) + TIME_TO_SEC(d.saida_banco_horas)) AS saldo_banco_horas'], false)
            ->select(['IFNULL(TIME_TO_SEC(a.desconto_folha), 0) AS desconto_folha'], false)
            ->select(['SUM(TIME_TO_SEC(d.hora_extra)) AS hora_extra, a.id, a.id_usuario'], false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('usuarios c', 'c.id = a.id_usuario')
            ->join('icom_apontamentos d', 'd.id_alocado = a.id', 'left')
            ->where('b.id_empresa', $busca['id_empresa'])
            ->where('b.id_depto', $busca['id_depto'])
            ->where('b.id_area', $busca['id_area'])
            ->where('b.id_setor', $busca['id_setor'])
            ->group_start()
            ->where('c.status', $busca['status'])
            ->or_where("CHAR_LENGTH('{$busca['status']}')", 0)
            ->group_end()
            ->group_start()
            ->where('a.id_usuario', $idUsuario)
            ->or_where("CHAR_LENGTH('$idUsuario') = 0")
            ->group_end()
            ->where('b.mes', $busca['mes'])
            ->where('b.ano', $busca['ano'])
            ->group_by('a.id_usuario')
            ->order_by('a.nome_usuario', 'asc')
            ->get('icom_alocados a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        $this->load->helper('time');

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome_usuario,
                $row->horario_entrada,
                $row->horario_saida,
                timeSimpleFormat($row->banco_horas),
                secToTime($row->saldo_positivo, false),
                secToTime($row->saldo_negativo, false),
                secToTime($row->saldo_banco_horas, false),
                secToTime($row->desconto_folha, false),
                secToTime($row->hora_extra, false),
                $row->id,
            ];
        }

        $colaboradores = ['' => 'Todos'] + array_column($output->data, 'nome_usuario', 'id_usuario');

        $output->data = $data;
        $output->colaboradores = form_dropdown('', $colaboradores, $idUsuario);

        return $output;
    }

    //--------------------------------------------------------------------

    public function listar_avaliacoes_performance()
    {
        parse_str($this->input->post('busca'), $busca);

        $output = $this->montarAvaliacaoPerformance($busca);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    private function montarPlanilhaPagamentoPrestador(?bool $isPdf = false): array
    {
        $id = $this->input->get_post('id');
        $depto = $this->input->get_post('id_depto');
        $area = $this->input->get_post('id_area');
        $setor = $this->input->get_post('id_setor');
        $status = $this->input->get_post('status');

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $alocado = $this->IcomAlocadoModel->findOne($id);
        if (empty($alocado)) {
            exit(json_encode(['erro' => 'Nenhum colaborador alocado encontrado.']));
        }

        $empresa = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $usuario = $this->db
            ->select('a.nome, a.email, b.nome AS departamento')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->group_start()
            ->where('a.id_depto', $depto)
            ->or_where("CHAR_LENGTH('$depto')", 0)
            ->group_end()
            ->group_start()
            ->where('a.id_area', $area)
            ->or_where("CHAR_LENGTH('$area')", 0)
            ->group_end()
            ->group_start()
            ->where('a.id_setor', $status)
            ->or_where("CHAR_LENGTH('$setor')", 0)
            ->group_end()
            ->group_start()
            ->where('a.status', $status)
            ->or_where("CHAR_LENGTH('$status')", 0)
            ->group_end()
            ->get('usuarios a')
            ->row();

        $colaborador = $this->db
            ->where('id', $alocado->id_usuario)
            ->get('usuarios')
            ->row();

        $alocacao = $this->db
            ->select('a.mes, a.ano, a.id_setor, b.nome AS departamento, c.nome AS setor', false)
            ->join('empresa_departamentos b', 'b.id = a.id_depto')
            ->join('empresa_setores c', 'c.id = a.id_setor')
            ->where('a.id', $alocado->id_alocacao)
            ->get('icom_alocacoes a')
            ->row();

        $posto = $this->db
            ->select('b.*, c.nome AS supervisor', false)
            ->join('icom_postos b', "b.id_setor = '$alocacao->id_setor' AND b.id_usuario = a.id_usuario", 'left')
            ->join('usuarios c', 'c.id = b.id_supervisor', 'left')
            ->where('a.id', $id)
            ->get('icom_alocados a')
            ->row();

        $recalcular = $this->input->post('recalcular');

        $this->load->helper('time');
        if ($recalcular) {
            if ($alocado->data_aprovacao_pagto) {
                $alocado->id_usuario_aprovador_pagto = $this->session->userdata('id');
                $alocado->nome_aprovador_pagto = $this->session->userdata('nome');
                $alocado->data_aprovacao_pagto = date('Y-m-d H:i:s');
            }
            $descontoFolha = (int)timeToSec($alocado->desconto_folha);
            if ($posto->categoria == 'MEI') {
                $alocado->qtde_horas_pagto = secToTime(timeToSec($posto->qtde_horas_mei) + $descontoFolha, false);
                $alocado->valor_total_pagto = $posto->valor_hora_mei * (timeToSec($alocado->qtde_horas_pagto) / 3600);
            } elseif ($posto->categoria == 'CLT') {
                $alocado->qtde_horas_pagto = secToTime(timeToSec($posto->qtde_meses_clt) + $descontoFolha, false);
                $alocado->valor_total_pagto = $posto->valor_mes_clt;
            }
        }

        $this->load->library('Calendar');

        $planilha = [
            'empresa' => $empresa,
            'usuario' => $usuario,
            'colaborador' => $colaborador,
            'alocado' => $alocado,
            'alocacao' => $alocacao,
            'posto' => $posto,
            'is_pdf' => $isPdf === true,
            'mesAno' => $this->calendar->get_month_name($alocacao->mes) . '/' . $alocacao->ano,
            'mesAtual' => $this->calendar->get_month_name(date('m')),
            'query_string' => "id=$id",
        ];

        return [
            'id' => $alocado->id,
            'id_usuario_aprovador_pagto' => $alocado->id_usuario_aprovador_pagto,
            'nota_fiscal_pagto' => $alocado->nota_fiscal_pagto,
            'justificativa_pagto' => $alocado->justificativa_pagto,
            'data_liberacao_pagto' => dateFormat($alocado->data_liberacao_pagto),
            'nome_aprovador_pagto' => $alocado->nome_aprovador_pagto,
            'data_aprovacao_pagto' => datetimeFormat($alocado->data_aprovacao_pagto, true),
            'colaborador' => $colaborador->nome,
            'mesAno' => $planilha['mesAno'],
            'planilha' => $this->load->view('icom/planilha_pagamento_prestador', $planilha, true),
        ];
    }

    //--------------------------------------------------------------------

    private function montarPlanilhaPagamentoPrestadores(?bool $isPdf = false): array
    {
        if ($this->input->post_get('id')) {
            $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

            $alocacao = $this->IcomAlocacaoModel->findOne($this->input->post_get('id'));
            $busca = (array)$alocacao;
        } elseif ($isPdf === true) {
            $busca = $this->input->get();
        } else {
            $busca = $this->input->post();
        }

        $alocacao = $this->db
            ->select('a.*, b.nome AS departamento, c.nome AS setor, d.nome AS nome_aprovador_pagto', false)
            ->join('empresa_departamentos b', 'b.id = a.id_depto')
            ->join('empresa_setores c', 'c.id = a.id_setor')
            ->join('usuarios d', 'd.id = a.id_usuario_aprovador_pagto', 'left')
            ->where('a.id_empresa', $busca['id_empresa'])
            ->where('a.id_depto', $busca['id_depto'])
            ->where('a.id_area', $busca['id_area'])
            ->where('a.id_setor', $busca['id_setor'])
            ->where('a.mes', $busca['mes'])
            ->where('a.ano', $busca['ano'])
            ->get('icom_alocacoes a')
            ->row();

        if (empty($alocacao)) {
            exit(json_encode(['erro' => 'O mês não foi alocado.']));
        }

        $this->load->model('Icom_alocado_pagamento_model', 'IcomAlocadoPagamentoModel');

        $alocados = $this->IcomAlocadoPagamentoModel
            ->where('id_alocacao', $alocacao->id)
            ->findAll();

        $recalcular = $this->input->post('recalcular');

        if (empty($alocados) or $recalcular) {
            $alocados = $this->db
                ->select('a.*, c.categoria, c.qtde_horas_mei, c.qtde_meses_clt, c.valor_hora_mei, c.valor_mes_clt')
                ->select("(CASE c.categoria WHEN 'MEI' THEN c.qtde_horas_mei WHEN 'CLT' THEN c.qtde_meses_clt END) AS qtde_horas_mes")
                ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
                ->join('icom_postos c', 'c.id_usuario = a.id_usuario AND c.id_setor = b.id_setor', 'left')
                ->where('a.id_alocacao', $alocacao->id)
                ->get('icom_alocados a')
                ->result();
        }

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

        $this->load->library('Calendar');
        $this->load->helper('time');

        $this->load->helper('time');
        if ($recalcular) {
            if ($alocacao->data_aprovacao_pagto) {
                $alocacao->id_usuario_aprovador_pagto = $this->session->userdata('id');
                $alocacao->nome_aprovador_pagto = $this->session->userdata('nome');
                $alocacao->data_aprovacao_pagto = date('Y-m-d H:i:s');
            }
        }

        $planilha = [
            'empresa' => $empresa,
            'usuario' => $usuario,
            'alocacao' => $alocacao,
            'alocados' => $alocados,
            'is_pdf' => $isPdf === true,
            'mesAno' => $this->calendar->get_month_name($alocacao->mes) . '/' . $alocacao->ano,
            'mesAtual' => $this->calendar->get_month_name(date('m')),
            'query_string' => http_build_query($busca),
        ];

        return [
            'id' => $alocacao->id,
            'recalculado' => ($recalcular ? '1' : null),
            'id_usuario_aprovador_pagto' => $alocacao->id_usuario_aprovador_pagto,
            'nome_aprovador_pagto' => $alocacao->nome_aprovador_pagto,
            'data_aprovacao_pagto' => datetimeFormat($alocacao->data_aprovacao_pagto, true),
            'mesAno' => $planilha['mesAno'],
            'planilha' => $this->load->view('icom/planilha_pagamento_prestadores', $planilha, true),
        ];
    }

    //--------------------------------------------------------------------

    private function montarAvaliacaoPerformance(array $busca)
    {
        $supervisor = $this->input->post_get('supervisor');
        $status = $busca['status'];
        unset($busca['status']);

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $alocacao = $this->IcomAlocacaoModel->where($busca)->first();
        $idAlocacao = $alocacao->id ?? null;

        $query = $this->db
            ->select('b.nome AS nome_usuario, d.id, d.comprometimento, d.pontualidade')
            ->select('d.script, d.simpatia, d.empatia, d.postura, d.ferramenta')
            ->select('d.tradutorio, d.linguistico, d.neutralidade, d.discricao, d.fidelidade')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('icom_alocacoes c', "c.id_setor = a.id_setor AND c.id = '$idAlocacao'", 'left')
            ->join('icom_alocados d', 'd.id_alocacao = c.id AND d.id_usuario = b.id', 'left')
            ->group_start()
            ->where('b.id_depto', $busca['id_depto'])
            ->or_where("CHAR_LENGTH('{$busca['id_depto']}')", 0)
            ->group_end()
            ->group_start()
            ->where('b.id_area', $busca['id_area'])
            ->or_where("CHAR_LENGTH('{$busca['id_area']}')", 0)
            ->group_end()
            ->group_start()
            ->where('b.id_setor', $busca['id_setor'])
            ->or_where("CHAR_LENGTH('{$busca['id_setor']}')", 0)
            ->group_end()
            ->group_start()
            ->where('a.id_supervisor', $supervisor)
            ->or_where("CHAR_LENGTH('$supervisor')", 0)
            ->group_end()
            ->group_start()
            ->where('b.status', $status)
            ->or_where("CHAR_LENGTH('$status')", 0)
            ->group_end()
            ->order_by('b.nome', 'asc')
            ->get('icom_postos a');

        $this->load->library('dataTables');
        $output = $this->datatables->generate($query);

        $data = [];
        $mediaPerformance = [];

        foreach ($output->data as $row) {
            $avaliacoesPerformance = [
                $row->comprometimento !== null ? (int)$row->comprometimento : null,
                $row->pontualidade !== null ? (int)$row->pontualidade : null,
                $row->script !== null ? (int)$row->script : null,
                $row->simpatia !== null ? (int)$row->simpatia : null,
                $row->empatia !== null ? (int)$row->empatia : null,
                $row->postura !== null ? (int)$row->postura : null,
                $row->ferramenta !== null ? (int)$row->ferramenta : null,
                $row->tradutorio !== null ? (int)$row->tradutorio : null,
                $row->linguistico !== null ? (int)$row->linguistico : null,
                $row->neutralidade !== null ? (int)$row->neutralidade : null,
                $row->discricao !== null ? (int)$row->discricao : null,
                $row->fidelidade !== null ? (int)$row->fidelidade : null,
            ];

            $mediaPerformance[0][] = $row->comprometimento;
            $mediaPerformance[1][] = $row->pontualidade;
            $mediaPerformance[2][] = $row->script;
            $mediaPerformance[3][] = $row->simpatia;
            $mediaPerformance[4][] = $row->empatia;
            $mediaPerformance[5][] = $row->postura;
            $mediaPerformance[6][] = $row->ferramenta;
            $mediaPerformance[7][] = $row->tradutorio;
            $mediaPerformance[8][] = $row->linguistico;
            $mediaPerformance[9][] = $row->neutralidade;
            $mediaPerformance[10][] = $row->discricao;
            $mediaPerformance[11][] = $row->fidelidade;

            $media = round(array_sum($avaliacoesPerformance) / max(count(array_filter($avaliacoesPerformance)), 1), 2);
            $mediaPerformance[12][] = $media;

            $data[] = array_merge(
                [$row->nome_usuario],
                [
                    '<button type="button" class="btn btn-info btn-xs" onclick="editAvaliacaoPerformance(\'' . $row->id . '\')" title="Avaliação de performance">AV</button>
				     <button type="button" class="btn btn-info btn-xs" onclick="editFeedback(\'' . $row->id . '\')" title="Gerenciar feedbacks">FB</button>',
                ],
                $avaliacoesPerformance,
                [$media > 0 ? str_replace('.', ',', $media) : null],
                [$row->id]
            );
        }

        $output->data = $data;

        $output->media = array_map(function ($value) {
            return str_replace('.', ',', round(array_sum($value) / max(count(array_filter($value)), 1), 2));
        }, $mediaPerformance);

        $output->media_real = array_map(function ($value) {
            return array_sum($value) / max(count(array_filter($value)), 1);
        }, $mediaPerformance);

        $output->abaixo_media = array_map(function ($value2) {
            $value2 = array_filter($value2);
            $total2 = max(count($value2), 1);
            $media2 = array_sum($value2) / $total2;

            $abaixoMedia = array_filter($value2, function ($v2) use ($media2) {
                return $v2 <= $media2;
            });

            return str_replace('.', ',', round(count($abaixoMedia) / $total2 * 100, 2));
        }, $mediaPerformance);

        $output->acima_media = array_map(function ($value3) {
            $value3 = array_filter($value3);
            $total3 = max(count($value3), 1);
            $media3 = array_sum($value3) / $total3;

            $acimaMedia = array_filter($value3, function ($v3) use ($media3) {
                return $v3 > $media3;
            });

            return str_replace('.', ',', round(count($acimaMedia) / $total3 * 100, 2));
        }, $mediaPerformance);

        return $output;
    }

    //--------------------------------------------------------------------

    public function gerenciar_eventos()
    {
        parse_str($this->input->post('busca'), $busca);
        $periodo = $this->input->post('periodo');
        $date = date('Y-m-d', mktime(0, 0, 0, (int)$busca['mes'], (int)$this->input->post('dia'), (int)$busca['ano']));
        $dia = date('d/m/Y', strtotime($date));

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $alocacao = $this->IcomAlocacaoModel
            ->where($busca)
            ->first();

        if (empty($alocacao)) {
            exit(json_encode(['erro' => 'Nenhuma alocação encontrada ou excluída recentemente.']));
        }

        $this->load->model('Icom_apontamento_model', 'IcomApontamentoModel');

        $apontamentos = $this->IcomApontamentoModel
            ->where('id_alocacao', $alocacao->id)
            ->where('periodo', $periodo)
            ->where('data', $date)
            ->findAll();

        $eventos = ['' => '-- Novo evento --'];

        $this->load->helper('time');

        foreach ($apontamentos as $apontamento) {
            $eventos[$apontamento->id] = 'Das ' . timeSimpleFormat($apontamento->horario_inicio) . 'h às ' . timeSimpleFormat($apontamento->horario_termino) . 'h';
        }

        if ($apontamentos) {
            $data = (array)array_pop($apontamentos);
            $data['data'] = $date;
            $data['data_periodo'] = implode(' - ', array_filter([$dia, $this->IcomApontamentoModel::PERIODOS[$data['periodo']] ?? null]));

            $this->load->helper('time');

            $data['horario_inicio'] = timeSimpleFormat($data['horario_inicio']);
            $data['horario_termino'] = timeSimpleFormat($data['horario_termino']);
            $data['total_horas'] = timeSimpleFormat($data['total_horas']);
        } else {
            $listFields = $this->db->list_fields($this->IcomApontamentoModel->getTable());

            $data = array_combine($listFields, array_pad([], count($listFields), null));
            $data['id_alocacao'] = $alocacao->id;
            $data['data'] = $date;
            $data['periodo'] = $periodo;
            $data['data_periodo'] = implode(' - ', array_filter([$dia, $this->IcomApontamentoModel::PERIODOS[$periodo] ?? null]));
        }

        $data['id'] = form_dropdown('', $eventos, $data['id']);

        $rowClientes = $this->db
            ->select('id, nome')
            ->where('id_setor', $busca['id_setor'])
            ->order_by('nome', 'asc')
            ->get('icom_clientes')
            ->result();

        $clientes = ['' => 'selecione...'] + array_column($rowClientes, 'nome', 'id');

        $data['id_cliente'] = form_dropdown('', $clientes, $data['id_cliente']);

        $rowContratos = $this->db
            ->select('a.codigo')
            ->join('icom_propostas b', 'b.codigo = a.codigo_proposta')
            ->join('icom_clientes c', 'c.id = b.id_cliente')
            ->where('c.id_setor', $busca['id_setor'])
            ->order_by('a.codigo', 'asc')
            ->get('icom_contratos a')
            ->result();

        $contratos = ['' => 'selecione...'] + array_column($rowContratos, 'codigo', 'codigo');

        $data['codigo_contrato'] = form_dropdown('', $contratos, $data['codigo_contrato']);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function preparar_eventos_faltas()
    {
        $post = $this->input->post();
        unset($post['status']);

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $alocacao = $this->IcomAlocacaoModel
            ->where($post)
            ->first();

        if (empty($alocacao)) {
            exit(json_encode(['erro' => $this->IcomAlocacaoModel->errors()]));
        }

        $qtdeDiasMes = date('t', mktime(0, 0, 0, (int)$alocacao->mes, 1, (int)$alocacao->ano));
        $dias = [];
        for ($i = 1; $i <= $qtdeDiasMes; $i++) {
            $dia = str_pad($i, 2, '0', STR_PAD_LEFT);
            $dias[$dia] = $dia;
        }

        $data = [
            'id_alocacao' => $alocacao->id,
            'dias' => form_dropdown('', $dias, '01'),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_evento()
    {
        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $alocado = $this->IcomAlocadoModel->findOne($this->input->post('id_alocado'));

        if (empty($alocado)) {
            exit(json_encode(['erro' => $this->IcomAlocadoModel->errors()]));
        }

        $data = $this->input->post('data');

        $this->load->model('Icom_apontamento_model', 'IcomApontamentoModel');

        $evento = $this->IcomApontamentoModel
            ->where('id_alocado', $alocado->id)
            ->where('data', $data)
            ->first();

        if (($msgErro2 = $this->IcomApontamentoModel->errors())) {
            exit(json_encode(['erro' => $msgErro2]));
        }

        if ($evento) {
            $this->load->helper('time');

            $evento->horario_entrada_especial = timeSimpleFormat($evento->horario_entrada_especial);
            $evento->horario_saida_especial = timeSimpleFormat($evento->horario_saida_especial);
            $evento->qtde_horas_diarias = timeSimpleFormat($evento->qtde_horas_diarias);
            $evento->qtde_minutos_folga = timeSimpleFormat($evento->qtde_minutos_folga);
            $evento->horario_entrada_especial_2 = timeSimpleFormat($evento->horario_entrada_especial_2);
            $evento->horario_saida_especial_2 = timeSimpleFormat($evento->horario_saida_especial_2);
            $evento->qtde_horas_diarias_2 = timeSimpleFormat($evento->qtde_horas_diarias_2);
            $evento->qtde_minutos_folga_2 = timeSimpleFormat($evento->qtde_minutos_folga_2);
            $evento->horario_entrada = timeSimpleFormat($evento->horario_entrada);
            $evento->horario_intervalo = timeSimpleFormat($evento->horario_intervalo);
            $evento->horario_retorno = timeSimpleFormat($evento->horario_retorno);
            $evento->horario_saida = timeSimpleFormat($evento->horario_saida);
            $evento->hora_extra = timeSimpleFormat($evento->hora_extra);
            $evento->saldo_banco_horas = timeSimpleFormat($evento->saldo_banco_horas);
            $evento->saida_banco_horas = timeSimpleFormat($evento->saida_banco_horas);
            $evento->desconto_folha = timeSimpleFormat($evento->desconto_folha);
            $evento->desconto_folha_saida = timeSimpleFormat($evento->desconto_folha_saida);
            $evento->credito_folha = timeSimpleFormat($evento->credito_folha);
        } else {
            $keys = $this->db->list_fields($this->IcomApontamentoModel->getTable());
            $evento = (object)array_combine($keys, array_pad([], count($keys), null));

            $evento->id_alocado = $alocado->id;
            $evento->data = $data;
        }

        $evento->colaborador_data = $alocado->nome_usuario . '<br>' . date('d/m/Y', strtotime($data));

        echo json_encode($evento);
    }

    //--------------------------------------------------------------------

    public function salvar_evento()
    {
        $post = $this->input->post();
        unset($post['dias']);
        unset($post['dias_2']);

        $this->load->library('entities');
        $data = $this->entities->create('IcomApontamento', $post);

        $dias = [];
        $dias[] = $data->data;

        $this->load->model('Icom_apontamento_model', 'IcomApontamentoModel');

        if (in_array($post['tipo_evento'], ['FO', 'HE', 'FR', 'HF'])) {
            $mes = (int)date('m', strtotime($data->data));
            $ano = (int)date('Y', strtotime($data->data));
            $diasFolga = $this->input->post('dias');
            foreach ($diasFolga as $diaFolga) {
                $dias[] = date('Y-m-d', mktime(0, 0, 0, $mes, (int)$diaFolga, $ano));
            }

            $apontamentos = $this->IcomApontamentoModel
                ->where('id_alocado', $data->id_alocado)
                ->where_in('data', $diasFolga)
                ->where_not_in('tipo_evento', ['FO', 'HE', 'FR', 'HF'])
                ->findAll();

            $datasExistentes = array_column($apontamentos, 'data');
            $dias = array_diff(array_unique($dias), $datasExistentes);

            $diasFolga2 = $this->input->post('dias_2');
            if ($diasFolga2) {
                $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');
                $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

                $alocado = $this->IcomAlocadoModel->findOne($data->id_alocado);
                $alocacao = $this->IcomAlocacaoModel->findOne($alocado->id);

                $mesSeguinte = (int)$alocacao->mes + ($alocacao->mes == 12 ? -11 : 1);
                $anoSeguinte = (int)$alocacao->ano + ($alocacao->mes == 12 ? 1 : 0);

                $alocadoMesSeguinte = $this->db
                    ->select('a.id_alocado')
                    ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
                    ->where('a.id_usuario', $alocado->id_usuario)
                    ->where('b.id_empresa', $alocacao->id_empresa)
                    ->where('b.id_depto', $alocacao->id_depto)
                    ->where('b.id_area', $alocacao->id_area)
                    ->where('b.id_setor', $alocacao->id_setor)
                    ->where('b.mes', $mesSeguinte)
                    ->where('b.ano', $anoSeguinte)
                    ->get('icom_alocados a')
                    ->row();

                if ($alocadoMesSeguinte) {
                    foreach ($diasFolga2 as $diaFolga2) {
                        $dias[] = date('Y-m-d', mktime(0, 0, 0, $mesSeguinte, (int)$diaFolga2, $anoSeguinte));
                    }

                    $apontamentos2 = $this->IcomApontamentoModel
                        ->where('id_alocado', $alocadoMesSeguinte->id_alocado)
                        ->where_in('data', $diasFolga2)
                        ->where_not_in('tipo_evento', ['FO', 'HE', 'FR', 'HF'])
                        ->findAll();

                    $datasExistentes2 = array_column($apontamentos2, 'data');
                    $dias = array_diff(array_unique($dias), $datasExistentes2);
                }
            }
        }

        $this->IcomApontamentoModel->setValidationLabel('tipo_evento', 'Tipo de Evento');
        $this->IcomApontamentoModel->setValidationLabel('horario_entrada_especial', 'Horario Entrada Especial');
        $this->IcomApontamentoModel->setValidationLabel('horario_saida_especial', 'Horario Saída Especial');
        $this->IcomApontamentoModel->setValidationLabel('qtde_horas_diarias', 'Qtde. Horas/Dia');
        $this->IcomApontamentoModel->setValidationLabel('qtde_minutos_folga', 'Qtde. Minutos Folga');
        $this->IcomApontamentoModel->setValidationLabel('horario_entrada', 'Horario Entrada');
        $this->IcomApontamentoModel->setValidationLabel('horario_intervalo', 'Horario Intervalo');
        $this->IcomApontamentoModel->setValidationLabel('horario_retorno', 'Horario Retorno');
        $this->IcomApontamentoModel->setValidationLabel('horario_saida', 'Horario Saída');
        $this->IcomApontamentoModel->setValidationLabel('hora_extra', 'Crédito no Banco de Horas');
        $this->IcomApontamentoModel->setValidationLabel('desconto_folha', 'Desconto em Folha Entrada');
        $this->IcomApontamentoModel->setValidationLabel('desconto_folha_saida', 'Desconto em Folha Saída');
        $this->IcomApontamentoModel->setValidationLabel('credito_folha', 'Hora Extra');
        $this->IcomApontamentoModel->setValidationLabel('observacoes', 'Observações');

        foreach ($dias as $dia) {
            $data->data = $dia;
            $this->IcomApontamentoModel->save($data) or exit(json_encode(['erro' => $this->IcomApontamentoModel->errors()]));
        }

        echo json_encode(['status' => true, 'alert' => $this->IcomApontamentoModel->alert]);
    }

    //--------------------------------------------------------------------

    public function salvar_eventos_faltas()
    {
        $idAlocacao = $this->input->post('id_alocacao');
        $dia = $this->input->post('dia');

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $alocacao = $this->IcomAlocacaoModel->findOne($idAlocacao);
        $data = date('Y-m-d', mktime(0, 0, 0, (int)$alocacao->mes, (int)$dia, (int)$alocacao->ano));
        $diaSemana = date('w', strtotime($data)) + 1;

        $rows = $this->db
            ->select("a.id AS id_alocado, '$data' AS data, 'FN' AS tipo_evento", false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('icom_postos c', 'c.id_usuario = a.id_usuario AND c.id_setor = b.id_setor', 'left')
            ->join('icom_apontamentos d', "d.id_alocado = a.id AND d.data = '$data'", 'left')
            ->where('a.id_alocacao', $idAlocacao)
            ->group_start()
            ->like('c.dia_semana', $diaSemana)
            ->or_like('c.dia_semana_extra_1', $diaSemana)
            ->or_like('c.dia_semana_extra_2', $diaSemana)
            ->group_end()
            ->where('d.id', null)
            ->group_by('a.id')
            ->get('icom_alocados a')
            ->result();

        if (empty($rows)) {
            exit(json_encode(['erro' => 'Todos os colaboradores já possuem evento no dia selecionado.']));
        }

        $this->load->model('Icom_apontamento_model', 'IcomApontamentoModel');

        $this->db->trans_start();

        foreach ($rows as $row) {
            $this->IcomApontamentoModel->insert($row) or exit(json_encode(['erro' => $this->IcomApontamentoModel->errors()]));
        }

        $this->db->trans_complete();

        echo json_encode(['status' => $this->db->trans_status()]);
    }

    //--------------------------------------------------------------------

    public function excluir_evento()
    {
        $id = $this->input->post('id');
        $turnoEvento = $this->input->post('turno_evento');

        $this->load->model('Icom_apontamento_model', 'IcomApontamentoModel');

        $evento = $this->IcomApontamentoModel->findOne($id);

        $eventosTemporais = in_array($evento->tipo_evento, ['AJ', 'AS', 'AC', 'SJ', 'SN', 'EA', 'SP']);
        $this->load->helper('time');

        if ($turnoEvento == 'E' and (timeToSec($evento->horario_saida) != 0 or timeToSec($evento->desconto_folha_saida) != 0) and $eventosTemporais) {
            $status = $this->IcomApontamentoModel->deleteEntrada($id);
        } elseif ($turnoEvento == 'S' and (timeToSec($evento->horario_entrada) != 0 or timeToSec($evento->desconto_folha) != 0) and $eventosTemporais) {
            $status = $this->IcomApontamentoModel->deleteSaida($id);
        } elseif ($turnoEvento == 'E' and (timeToSec($evento->horario_saida) != 0 or timeToSec($evento->saldo_banco_horas) != 0) and $eventosTemporais) {
            $status = $this->IcomApontamentoModel->deleteEntrada($id);
        } elseif ($turnoEvento == 'S' and (timeToSec($evento->horario_entrada) != 0 or timeToSec($evento->saida_banco_horas) != 0) and $eventosTemporais) {
            $status = $this->IcomApontamentoModel->deleteSaida($id);
        } else {
            $status = $this->IcomApontamentoModel->delete($id);
        }

        if (!$status) {
            exit(json_encode(['erro' => $this->IcomApontamentoModel->errors()]));
        }

        echo json_encode(['status' => true, 'alert' => $this->IcomApontamentoModel->alert]);
    }

    //--------------------------------------------------------------------

    public function excluir_feedback()
    {
        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $this->IcomAlocadoFeedbackModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomAlocadoFeedbackModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function editar_posto()
    {
        $depto = $this->input->post('id_depto');
        $area = $this->input->post('id_area');
        $setor = $this->input->post('id_setor');

        $data = new stdClass();

        $arrDeptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('nome', 'ICOM')
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $deptos = array_column($arrDeptos, 'nome', 'id');

        if (count($deptos) === 1) {
            $data->deptos = form_dropdown('', $deptos, $depto);

            $arrAreas = $this->db
                ->select('a.id, a.nome')
                ->join('empresa_departamentos b', 'b.id = a.id_departamento')
                ->where_in('b.id', array_column($arrDeptos, 'id'))
                ->order_by('a.nome', 'asc')
                ->get('empresa_areas a')
                ->result();

            $areas = ['' => 'selecione...'] + array_column($arrAreas, 'nome', 'id');
        } else {
            $data->deptos = form_dropdown('', ['' => 'selecione...'] + $deptos, $depto);
            $arrAreas = [];
            $areas = ['' => 'selecione...'];
        }

        if (count($deptos) === 1 and count($areas) > 1) {
            $arrSetores = $this->db
                ->select('a.id, a.nome')
                ->join('empresa_areas b', 'b.id = a.id_area')
                ->join('empresa_departamentos c', 'c.id = b.id_departamento')
                ->where_in('b.id', array_column($arrAreas, 'id'))
                ->where_in('c.id', array_column($arrDeptos, 'id'))
                ->order_by('a.nome', 'asc')
                ->get('empresa_setores a')
                ->result();

            $setores = ['' => 'selecione...'] + array_column($arrSetores, 'nome', 'id');

        } else {
            $setores = ['' => 'selecione...'];
        }

        $data->areas = form_dropdown('', $areas, $area);
        $data->setores = form_dropdown('', $setores, $setor);

        $rowSupervisores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_setores b', 'b.id = a.id_setor OR b.nome = a.setor')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.status', 1)
            ->where('a.nivel_acesso', 10)
            ->where('b.id', $setor)
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $rowUsuarios = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_setores b', 'b.id = a.id_setor OR b.nome = a.setor')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.status', 1)
            ->where('b.id', $setor)
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $rowFuncoes = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->order_by('a.nome', 'asc')
            ->get('empresa_funcoes a')
            ->result();

        $data->supervisores = form_dropdown('', ['' => 'selecione...'] + array_column($rowSupervisores, 'nome', 'id'));
        $data->usuarios = form_dropdown('', ['' => 'selecione...'] + array_column($rowUsuarios, 'nome', 'id'));
        $data->funcoes = form_dropdown('', ['' => 'selecione...'] + array_column($rowFuncoes, 'nome', 'id'));

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_avaliacao_performance()
    {
        $data = $this->db
            ->select('a.*, b.mes, b.ano', false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->where('a.id', $this->input->post('id_alocado'))
            ->get('icom_alocados a')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum colaborador alocado encontrado.']));
        }

        $this->load->library('calendar');

        $nomeMes = $this->calendar->get_month_name($data->mes);

        $data->dados = $data->nome_usuario . '<br>' . ucfirst($nomeMes) . '/' . $data->ano;

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $feedbacks = $this->IcomAlocadoFeedbackModel
            ->select('id, nome_usuario_orientador')
            ->select(["DATE_FORMAT(data, '%d/%m/%Y') AS data"], false)
            ->where('id_usuario', $data->id_usuario)
            ->where('YEAR(data)', $data->ano)
            ->order_by('nome_usuario_orientador', 'asc')
            ->order_by('data', 'asc')
            ->findAll();

        $idsFeedback = ['' => 'selecione...'];
        if ($feedbacks) {
            foreach ($feedbacks as $feedback) {
                $idsFeedback[$feedback->id] = $feedback->data . ' - ' . $feedback->nome_usuario_orientador;
            }
        }

        $data->id_feedback = form_dropdown('', $idsFeedback, '');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_pagamento_prestador()
    {
        $data = $this->montarPlanilhaPagamentoPrestador();
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_pagamento_prestadores()
    {
        $data = $this->montarPlanilhaPagamentoPrestadores();
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_feedback()
    {
        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $data = $this->IcomAlocadoModel
            ->select('id_alocacao, id_usuario, nome_usuario AS nome_usuario_orientado')
            ->findOne($this->input->post('id_alocado'));

        $alocacao = $this->db->select('id, ano')
            ->where('id', $data->id_alocacao)
            ->get('icom_alocacoes')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum colaborador alocado encontrado.']));
        }

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $feedbacks = $this->IcomAlocadoFeedbackModel
            ->select('id, nome_usuario_orientador')
            ->select(["DATE_FORMAT(data, '%d/%m/%Y') AS data"], false)
            ->where('id_usuario', $data->id_usuario)
            ->where('YEAR(data)', $alocacao->ano)
            ->order_by('nome_usuario_orientador', 'asc')
            ->order_by('data', 'asc')
            ->findAll();

        $idsFeedback = ['' => 'selecione...'];
        if ($feedbacks) {
            foreach ($feedbacks as $feedback) {
                $idsFeedback[$feedback->id] = $feedback->data . ' - ' . $feedback->nome_usuario_orientador;
            }
        }

        $data->id_feedback = form_dropdown('', $idsFeedback, '');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function selecionar_feedback()
    {
        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $data = $this->IcomAlocadoFeedbackModel
            ->select('descricao, resultado')
            ->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum colaborador alocado encontrado.']));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_avaliacao_performance()
    {
        $data = $this->input->post();

        $id = $data['id'];
        $idFeedback = $data['id_feedback'];
        $nomeUsuarioOrientador = $data['nome_usuario_orientador'];
        $dataFeedback = $data['data_feedback'];
        $descricao = $data['descricao'];
        unset($data['id']);
        unset($data['tipo_feedback']);
        unset($data['id_feedback']);
        unset($data['nome_usuario_orientador']);
        unset($data['data_feedback']);
        unset($data['descricao']);

        $this->load->library('entities');

        $data = $this->entities->create('IcomAlocado', $data);

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        if ($idFeedback) {
            $data2 = $this->IcomAlocadoFeedbackModel->findOne($idFeedback);
            $data2->descricao = $descricao;
        } else {
            $feedback = [
                'id' => $idFeedback,
                'id_usuario' => $data->id_usuario,
                'nome_usuario_orientador' => $nomeUsuarioOrientador,
                'data' => $dataFeedback,
                'descricao' => $descricao,
            ];
            $data2 = $this->entities->create('IcomAlocadoFeedback', $feedback);
        }

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $this->db->trans_start();

        $this->IcomAlocadoModel->update($id, $data) or exit(json_encode(['erro' => $this->IcomAlocadoModel->errors()]));
        $this->IcomAlocadoFeedbackModel->save($data2) or exit(json_encode(['erro' => $this->IcomAlocadoFeedbackModel->errors()]));

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível salvar a Avaliação de Performance.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar_feedback()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomAlocadoFeedback', $this->input->post());

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        if ($data->tipo === '1') {
            $this->IcomAlocadoFeedbackModel->setValidationLabel('id', 'Colaborador Orientador');
            $this->IcomAlocadoFeedbackModel->requireAutoIncrement();
            unset($data->nome_usuario_orientador, $data->data);
        } else {
            $this->IcomAlocadoFeedbackModel->setValidationLabel('nome_usuario_orientador', 'Colaborador(a) Orientador(a)');
            $this->IcomAlocadoFeedbackModel->setValidationLabel('data', 'Data');
        }
        $this->IcomAlocadoFeedbackModel->setValidationLabel('descricao', 'Feedback Repassado');
        $this->IcomAlocadoFeedbackModel->setValidationLabel('resultado', 'Resultado do Feedback');
        unset($data->tipo);

        $this->IcomAlocadoFeedbackModel->save($data) or exit(json_encode(['erro' => $this->IcomAlocadoFeedbackModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function editar_banco_horas()
    {
        $data = $this->db
            ->select('a.id_usuario, b.banco_horas_icom AS banco_horas, a.nome_usuario')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('a.id', $this->input->post('id_alocado'))
            ->get('icom_alocados a')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum colaborador alocado encontrado.']));
        }

        $this->load->helper('time');

        if ($data->banco_horas) {
            $data->banco_horas = timeSimpleFormat($data->banco_horas);
        }

        $this->load->library('calendar');

        $nomeMes = $this->calendar->get_month_name(date('m'));

        $data->dados = $data->nome_usuario . '<br>' . date('d') . ' de ' . $nomeMes . ' de ' . date('Y');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_desconto_folha()
    {
        $data = $this->db
            ->select('id, desconto_folha, nome_usuario')
            ->where('id', $this->input->post('id_alocado'))
            ->get('icom_alocados')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum colaborador alocado encontrado.']));
        }

        $this->load->helper('time');

        if ($data->desconto_folha) {
            $data->desconto_folha = timeSimpleFormat($data->desconto_folha);
        }

        $this->load->library('calendar');

        $nomeMes = $this->calendar->get_month_name(date('m'));

        $data->dados = $data->nome_usuario . '<br>' . date('d') . ' de ' . $nomeMes . ' de ' . date('Y');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_banco_horas()
    {
        $idUsuario = $this->input->post('id_usuario');
        if (empty($idUsuario)) {
            exit(json_encode(['erro' => 'Nenhum colaborador alocado encontrado.']));
        }

        $bancoHoras = $this->input->post('banco_horas');
        if (strlen($bancoHoras) > 0) {
            $bancoHoras .= ':00';
        } else {
            $bancoHoras = null;
        }

        $this->load->library('form_validation');

        $this->form_validation->set_rules('banco_horas', 'Banco de Horas', 'valid_time');
        if ($this->form_validation->run() == false) {
            exit(json_encode(['erro' => $this->form_validation->error_string(' ', ' ')]));
        }

        $this->db->trans_start();

        $this->db->update('usuarios', ['banco_horas_icom' => $bancoHoras], ['id' => $idUsuario]);

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível salvar o Banco de Horas.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar_desconto_folha()
    {
        $id = $this->input->post('id');
        if (empty($id)) {
            exit(json_encode(['erro' => 'Nenhum colaborador alocado encontrado.']));
        }

        $descontoFolha = $this->input->post('desconto_folha');
        if (strlen($descontoFolha) > 0) {
            $descontoFolha .= ':00';
        } else {
            $descontoFolha = null;
        }

        $this->load->library('form_validation');

        $this->form_validation->set_rules('desconto_folha', 'Desconto em Folha', 'valid_time');
        if ($this->form_validation->run() == false) {
            exit(json_encode(['erro' => $this->form_validation->error_string(' ', ' ')]));
        }

        $this->db->trans_start();

        $this->db->update('icom_alocados', ['desconto_folha' => $descontoFolha], ['id' => $id]);

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível salvar o Desconto em Folha.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function pdf_totalizacao()
    {
        $data = $this->db
            ->select('id AS id_empresa, foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row_array();

        $busca = $this->input->get();
        $busca['id_empresa'] = $data['id_empresa'];

        $this->load->library('Calendar');
        $mesAno = ucfirst($this->calendar->get_month_name($busca['mes'])) . '/' . $busca['ano'];
        $data['mes_ano'] = $mesAno;

        $estruturas = $this->db
            ->select('a.nome AS depto, b.nome AS area, c.nome AS setor')
            ->join('empresa_areas b', 'b.id_departamento = a.id')
            ->join('empresa_setores c', 'c.id_area = b.id')
            ->where('a.id', $busca['id_depto'])
            ->where('b.id', $busca['id_area'])
            ->where('c.id', $busca['id_setor'])
            ->get('empresa_departamentos a')
            ->row();

        $data['depto'] = $estruturas->depto ?? '';
        $data['area'] = $estruturas->area ?? '';
        $data['setor'] = $estruturas->setor ?? '';

        $this->load->library('m_pdf');

        $stylesheet = '#totalizacao thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#totalizacao thead tr, #totalizacao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#totalizacao tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $data['rows'] = $this->montarTotalizacao($busca);
        $this->m_pdf->pdf->writeHTML($this->load->view('icom/pdf_totalizacao', $data, true));
        unset($data);

        $this->m_pdf->pdf->Output('Totalização_' . $mesAno . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_pagamento_prestador()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '#table { border-bottom: 1px solid #ddd; } ';
        $stylesheet .= '#periodo { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#periodo thead th { font-size: 11px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#periodo tbody td { font-size: 11px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';
        $stylesheet .= 'p strong { font-weight: bold; }';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);

        $data = $this->montarPlanilhaPagamentoPrestador(true);
        $this->m_pdf->pdf->writeHTML($data['planilha']);

        $this->m_pdf->pdf->Output("PP-{$data['colaborador']} - {$data['mesAno']}.pdf", 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_pagamento_prestadores()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '#table { border-bottom: 1px solid #ddd; } ';
        $stylesheet .= '#periodo { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#periodo thead th { font-size: 11px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#periodo tbody td { font-size: 11px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';
        $stylesheet .= 'p strong { font-weight: bold; }';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);

        $data = $this->montarPlanilhaPagamentoPrestadores(true);
        $this->m_pdf->pdf->writeHTML($data['planilha']);

        $this->m_pdf->pdf->Output("PP-{$data['nome_aprovador_pagto']} - {$data['mesAno']}.pdf", 'D');
    }

    //--------------------------------------------------------------------

    public function xlsx_pagamento_prestadores()
    {
        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $alocacao = $this->IcomAlocacaoModel->findOne($this->input->get('id'));

        $this->load->model('Icom_alocado_pagamento_model', 'IcomAlocadoPagamentoModel');
        $pagamentoPrestadores = $this->IcomAlocadoPagamentoModel->where('id_alocacao', $alocacao->id)->findAll();

        $table = [[
            'Colaborador(a)',
            'Desconto crédito (horas)',
            'Qtde. horas mês',
            'Qtde. horas devidas',
            'Valor devido (R$)',
            'Conferência supervisão',
            'Data conferência',
        ]];

        $this->load->helper('time');

        foreach ($pagamentoPrestadores as $alocado) {
            $table[] = [
                $alocado->nome_usuario,
                timeSimpleFormat($alocado->desconto_folha),
                timeSimpleFormat($alocado->qtde_horas_mes),
                timeSimpleFormat($alocado->qtde_horas_pagto),
                priceFormat($alocado->valor_total_pagto),
                $alocado->nome_aprovador_pagto,
                dateFormat($alocado->data_aprovacao_pagto),
            ];
        }

        $aprovador = $this->db
            ->select('nome')
            ->where('id', $alocacao->id_usuario_aprovador_pagto)
            ->get('usuarios')
            ->row();

        $this->load->library('calendar');
        $mesAno = $this->calendar->get_month_name($alocacao->mes) . '/' . $alocacao->ano;

        $this->load->library('table');
        $dadosXls = $this->table->generate($table);
        $arquivo = "PP-$aprovador->nome - $mesAno";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $arquivo . '"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');

        echo $dadosXls;
        exit;
    }

    //--------------------------------------------------------------------

    public function pdf_avaliacao_performance()
    {
        $data = $this->db
            ->select('id AS id_empresa, foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row_array();

        $busca = $this->input->get();
        $busca['id_empresa'] = $data['id_empresa'];

        $this->load->library('Calendar');
        $mesAno = ucfirst($this->calendar->get_month_name($busca['mes'])) . '/' . $busca['ano'];
        $data['mes_ano'] = $mesAno;

        $estruturas = $this->db
            ->select('a.nome AS depto, b.nome AS area, c.nome AS setor')
            ->join('empresa_areas b', 'b.id_departamento = a.id')
            ->join('empresa_setores c', 'c.id_area = b.id')
            ->where('a.id', $busca['id_depto'])
            ->where('b.id', $busca['id_area'])
            ->where('c.id', $busca['id_setor'])
            ->get('empresa_departamentos a')
            ->row();

        $data['depto'] = $estruturas->depto ?? '';
        $data['area'] = $estruturas->area ?? '';
        $data['setor'] = $estruturas->setor ?? '';

        $this->load->library('m_pdf');

        $stylesheet = '#avaliacao_performance thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#avaliacao_performance thead tr, #avaliacao_performance tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#avaliacao_performance tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $data['rows'] = $this->montarAvaliacaoPerformance($busca);
        $this->m_pdf->pdf->writeHTML($this->load->view('icom/pdf_avaliacao_performance', $data, true));
        unset($data);

        $this->m_pdf->pdf->Output('Avaliação de Performance_' . $mesAno . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_avaliado_feedback()
    {
        $data = $this->db
            ->select('id AS id_empresa, foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row_array();

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $feedback = $this->IcomAlocadoFeedbackModel->findOne($this->input->get('id'));

        $data['id'] = $feedback->id;
        $data['data'] = date('d/m/Y', strtotime($feedback->data));
        $data['nome_usuario_orientador'] = $feedback->nome_usuario_orientador;
        $data['descricao'] = $feedback->descricao;
        $data['resultado'] = $feedback->resultado;

        $usuario = $this->db
            ->select('nome')
            ->where('id', $feedback->id_usuario)
            ->get('usuarios')
            ->row();

        $data['nome_usuario_orientado'] = $usuario->nome;

        $this->load->library('m_pdf');

        $stylesheet = '#feedback thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#feedback thead tr, #feedback tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('icom/pdf_alocado_feedback', $data, true));

        $this->m_pdf->pdf->Output('Relatório Feedback - ' . str_replace('/', '-', $data['data']) . ' - ' . $usuario->nome . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function relatorio_feedback_mensal()
    {
        parse_str($this->input->post('busca'), $busca);

        $this->load->library('calendar');

        $data = [
            'mes' => $busca['mes'],
            'ano' => $busca['ano'],
            'mes_ano' => lcfirst($this->calendar->get_month_name($busca['mes'])) . ' de ' . $busca['ano'],
            'folha' => $this->montarRelatorioDeFeedbackMensal($busca['mes'], $busca['ano']),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    private function montarRelatorioDeFeedbackMensal(?string $mes, ?int $ano, ?bool $isPdf = false): string
    {
        $empresa = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $usuario = $this->db
            ->select('nome, email')
            ->where('id', $this->session->userdata('id'))
            ->get('usuarios')
            ->row();

        $feedbacks = $this->db
            ->select('b.nome_usuario, a.nome_usuario_orientador')
            ->select(["DATE_FORMAT(a.data, '%d/%m/%Y') AS data"], false)
            ->select("CONCAT(TIME_FORMAT(b.horario_entrada, '%H:%i'), ' - ', TIME_FORMAT(b.horario_saida, '%H:%i')) AS horario", false)
            ->select('b.categoria')
            ->join('icom_alocados b', 'b.id_usuario = a.id_usuario')
            ->join('icom_alocacoes c', 'c.id = b.id_alocacao')
            ->join('usuarios d', 'd.id = b.id_usuario')
            ->where('c.mes', $mes)
            ->where('c.ano', $ano)
            ->where('MONTH(data)', $mes)
            ->where('YEAR(data)', $ano)
            ->order_by('b.nome_usuario', 'asc')
            ->order_by('a.data', 'asc')
            ->order_by('a.nome_usuario_orientador', 'asc')
            ->get('icom_alocados_feedbacks a')
            ->result();

        $data = [
            'empresa' => $empresa,
            'usuario' => $usuario,
            'feedbacks' => $feedbacks,
            'nomeMes' => $this->calendar->get_month_name($mes),
            'ano' => $ano,
            'query_string' => "mes=$mes&ano=$ano",
            'is_pdf' => $isPdf,
        ];

        return $this->load->view('icom/pdf_feedback_mensal', $data, true);
    }

    //--------------------------------------------------------------------

    public function pdf_feedback_mensal()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= 'table.feedback {  border: 1px solid #333; margin-bottom: 0px; } ';
        $stylesheet .= 'table.feedback thead tr th { font-size: 13px; padding: 4px; background-color: #f5f5f5; border: 1px solid #333;  } ';
        $stylesheet .= 'table.feedback tbody tr td { font-size: 12px; padding: 4px; vertical-align: top; border: 1px solid #333;  } ';

        $mes = $this->input->get('mes');
        $ano = $this->input->get('ano');

        $this->m_pdf->pdf->setTopMargin(12);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);

        $this->load->library('Calendar');
        $this->m_pdf->pdf->writeHTML($this->montarRelatorioDeFeedbackMensal($mes, $ano, true));

        $this->calendar->month_type = 'short';

        $nome = 'Folha de Controle e Recebimento de Feedback - ' . $this->calendar->get_month_name($mes) . '_' . $ano;

        $this->m_pdf->pdf->Output($nome . '.pdf', 'D');
    }
}
