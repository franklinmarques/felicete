<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento_eventos extends MY_Controller
{
    public function preparar_faltas()
    {
        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $alocacao = $this->IcomAlocacaoModel
            ->where($this->input->post())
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

    public function salvar_faltas()
    {
        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $idAlocacao = $this->input->post('id_alocacao');
        $dia = $this->input->post('dia');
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

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);
        $supervisor = $this->input->post('supervisor');

        $query = $this->db
            ->select('a.id, a.nome_usuario')
            ->select("CONCAT(TIME_FORMAT(IFNULL(d.horario_entrada, a.horario_entrada), '%H:%i'), ' - ', TIME_FORMAT(IFNULL(d.horario_saida, a.horario_saida), '%H:%i')) AS horario", false)
            ->select('a.categoria')
            ->select('c.banco_horas_icom AS banco_horas', false)
            ->select('c.banco_horas_icom_2 AS banco_horas_2', false)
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
            ->select("DATE_FORMAT(horario_entrada_3, '%H:%i') AS horario_entrada_3", false)
            ->select("DATE_FORMAT(horario_saida_3, '%H:%i') AS horario_saida_3", false)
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
            $rows = [
                '<button type="button" class="btn btn-danger btn-xs" onclick="deleteAlocado(\'' . $row->id . '\')" title="Desalocar colaborador(a)"><i class="glyphicon glyphicon-trash"></i></button>
                 <button type="button" class="btn btn-info btn-xs" onclick="editAvaliacaoPerformance2(\'' . intval($row->id) . '\')" title="Avaliação de performance"><i class="fa fa-line-chart"></i></button>',
                $row->nome_usuario,
                $row->horario,
                $row->categoria,
                timeSimpleFormat($row->banco_horas_2) ?? '',
                timeSimpleFormat($row->desconto_folha)
            ];

            foreach ($dias as $dia) {
                $rows[] = $eventos[$row->id][$dia] ?? '';
            }

            $rows[] = $row->id;
            $data[] = $rows;
        }

        $this->load->library('Calendar');
        $diasSemana = $this->calendar->get_day_names('long');
        $semana = [];
        for ($i = 1; $i <= 7; $i++) {
            $semana[$i] = $diasSemana[date('w', mktime(0, 0, 0, $busca['mes'], $i, $busca['ano']))];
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

    public function excluir_alocado()
    {
        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $this->IcomAlocadoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomAlocadoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function editar_alocado()
    {
        $data = $this->db
            ->select('a.*, b.mes, b.ano', false)
            ->select('c.descricao, c.descricao AS descricao_2, c.avaliacao_desempenho, c.plano_desenvolimento_melhorias, c.resultado')
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('icom_alocados_feedbacks c', 'c.id_alocado = a.id AND c.id_alocacao = b.id', 'left')
            ->where('a.id', $this->input->post('id_alocado'))
            ->get('icom_alocados a')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'A alocação do colaborador não foi encontrada para este mês.']));
        }

        $this->load->library('calendar');

        $nomeMes = $this->calendar->get_month_name($data->mes);

        $data->taxa_ocupacao = str_replace('.', ',', $data->taxa_ocupacao);
        $data->taxa_absenteismo = str_replace('.', ',', $data->taxa_absenteismo);
        $data->dados = $data->nome_usuario . '<br>' . ucfirst($nomeMes) . '/' . $data->ano;

        $this->load->helper('time');

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $feedbacks = $this->IcomAlocadoFeedbackModel
            ->select('id, nome_usuario_orientador')
            ->select(["DATE_FORMAT(data, '%d/%m/%Y') AS data"], false)
            ->where('id_usuario', $data->id_usuario)
            ->where('YEAR(data)', $data->ano)
            ->order_by('nome_usuario_orientador', 'asc')
            ->order_by('data', 'asc')
            ->findAll();

        if ($feedbacks) {
            $data->tipo_feedback = 1;
            $idsFeedback = [];
            foreach ($feedbacks as $feedback) {
                $idsFeedback[$feedback->id] = $feedback->data . ' - ' . $feedback->nome_usuario_orientador;
            }
        } else {
            $data->tipo_feedback = 0;
            $idsFeedback = ['' => 'selecione...'];
        }

        $data->id_feedback = array_keys($idsFeedback)[0] ?? '';
        $data->feedbacks = form_dropdown('', $idsFeedback, $data->id_feedback);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function selecionar_feedback()
    {
        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $data = $this->IcomAlocadoFeedbackModel
            ->select('descricao, avaliacao_desempenho, plano_desenvolimento_melhorias, resultado')
            ->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum colaborador alocado encontrado.']));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function atualizar_alocado()
    {
        $data = $this->input->post();

        $id = $data['id'];
        $idFeedback = $data['id_feedback'];
        $nomeUsuarioOrientador = $data['nome_usuario_orientador'];
        $dataFeedback = $data['data_feedback'];
        $descricao = $data['descricao'];
        $avaliacaoDesempenho = $data['avaliacao_desempenho'];
        $planoDesenvolimentoMelhorias = $data['plano_desenvolimento_melhorias'];
        unset($data['id']);
        unset($data['tipo_feedback']);
        unset($data['id_feedback']);
        unset($data['nome_usuario_orientador']);
        unset($data['data_feedback']);
        unset($data['descricao']);
        unset($data['descricao_2']);
        unset($data['avaliacao_desempenho']);
        unset($data['plano_desenvolimento_melhorias']);

        $this->load->library('entities');

        $data = $this->entities->create('IcomAlocado', $data);

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        if ($idFeedback) {
            $data2 = $this->IcomAlocadoFeedbackModel->findOne($idFeedback);
            if (!empty($data2->alocacao) == false) {
                $alocado = $this->db
                    ->select('id_alocacao')
                    ->where('id', $id)
                    ->get('icom_alocados')
                    ->row();

                $data2->id_alocacao = $alocado->id_alocacao;
            }
            if (!empty($data2->alocado) == false) {
                $data2->id_alocado = $id;
            }
            $data2->descricao = $descricao;
        } else {
            $feedback = [
                'id' => $idFeedback,
                'id_alocacao' => $data->id_alocacao,
                'id_alocado' => $id,
                'id_usuario' => $data->id_usuario,
                'nome_usuario_orientador' => $nomeUsuarioOrientador,
                'data' => $dataFeedback,
                'descricao' => $descricao,
                'avaliacao_desempenho' => $avaliacaoDesempenho,
                'plano_desenvolimento_melhorias' => $planoDesenvolimentoMelhorias,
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

    public function editar_banco_horas()
    {
        $data = $this->db
            ->select('a.id_usuario, b.banco_horas_icom_2 AS banco_horas_2, a.nome_usuario')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('a.id', $this->input->post('id_alocado'))
            ->get('icom_alocados a')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum colaborador alocado encontrado.']));
        }

        $this->load->helper('time');

        if ($data->banco_horas_2) {
            $data->banco_horas_2 = timeSimpleFormat($data->banco_horas_2);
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

        $bancoHoras2 = $this->input->post('banco_horas_2');
        if (strlen($bancoHoras2) > 0) {
            $bancoHoras2 .= ':00';
        } else {
            $bancoHoras2 = null;
        }

        $this->load->library('form_validation');

        $this->form_validation->set_rules('banco_horas_2', 'Banco de Horas 2', 'valid_time');
        if ($this->form_validation->run() == false) {
            exit(json_encode(['erro' => $this->form_validation->error_string(' ', ' ')]));
        }

        $this->db->trans_start();
        $this->db->update('usuarios', ['banco_horas_icom_2' => $bancoHoras2], ['id' => $idUsuario]);
        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível salvar o Banco de Horas 2.']));
        }

        echo json_encode(['status' => true]);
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

    public function ajax_edit()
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

            $evento->horario_entrada_especial_2 = timeSimpleFormat($evento->horario_entrada_especial_2);
            $evento->horario_saida_especial_2 = timeSimpleFormat($evento->horario_saida_especial_2);
            $evento->qtde_horas_diarias_2 = timeSimpleFormat($evento->qtde_horas_diarias_2);
            $evento->qtde_minutos_folga_2 = timeSimpleFormat($evento->qtde_minutos_folga_2);
            $evento->horario_entrada_2 = timeSimpleFormat($evento->horario_entrada_2);
            $evento->horario_intervalo_2 = timeSimpleFormat($evento->horario_intervalo_2);
            $evento->horario_retorno_2 = timeSimpleFormat($evento->horario_retorno_2);
            $evento->horario_saida_2 = timeSimpleFormat($evento->horario_saida_2);
            $evento->saldo_banco_horas_2 = timeSimpleFormat($evento->saldo_banco_horas_2);
            $evento->saida_banco_horas_2 = timeSimpleFormat($evento->saida_banco_horas_2);
            $evento->desconto_folha_2 = timeSimpleFormat($evento->desconto_folha_2);
            $evento->desconto_folha_saida_2 = timeSimpleFormat($evento->desconto_folha_saida_2);
            $evento->credito_folha_2 = timeSimpleFormat($evento->credito_folha_2);

            $evento->horario_entrada_especial_3 = timeSimpleFormat($evento->horario_entrada_especial_3);
            $evento->horario_saida_especial_3 = timeSimpleFormat($evento->horario_saida_especial_3);
            $evento->qtde_horas_diarias_3 = timeSimpleFormat($evento->qtde_horas_diarias_3);
            $evento->qtde_minutos_folga_3 = timeSimpleFormat($evento->qtde_minutos_folga_3);
            $evento->horario_entrada_3 = timeSimpleFormat($evento->horario_entrada_3);
            $evento->horario_intervalo_3 = timeSimpleFormat($evento->horario_intervalo_3);
            $evento->horario_retorno_3 = timeSimpleFormat($evento->horario_retorno_3);
            $evento->horario_saida_3 = timeSimpleFormat($evento->horario_saida_3);
            $evento->saldo_banco_horas_3 = timeSimpleFormat($evento->saldo_banco_horas_3);
            $evento->saida_banco_horas_3 = timeSimpleFormat($evento->saida_banco_horas_3);
            $evento->desconto_folha_3 = timeSimpleFormat($evento->desconto_folha_3);
            $evento->desconto_folha_saida_3 = timeSimpleFormat($evento->desconto_folha_saida_3);
            $evento->credito_folha_3 = timeSimpleFormat($evento->credito_folha_3);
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

    public function ajax_save()
    {
        $post = $this->input->post();
        unset($post['dias']);
        unset($post['dias_2']);

        $this->load->library('entities');
        $data = $this->entities->create('IcomApontamento', $post);

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');
        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');
        $this->load->model('Icom_apontamento_model', 'IcomApontamentoModel');

        $dias = [$data->data];
        if (in_array($post['tipo_evento'], ['FO', 'HE', 'HF', 'FR', 'DL', 'FJ', 'FN', 'FC', 'FA'])) {
            $mes = (int)date('m', strtotime($data->data));
            $ano = (int)date('Y', strtotime($data->data));
            $diasFolga = $this->input->post('dias');
            foreach ($diasFolga as $diaFolga) {
                $dias[] = date('Y-m-d', mktime(0, 0, 0, $mes, (int)$diaFolga, $ano));
            }
            $apontamentos = $this->IcomApontamentoModel
                ->where('id_alocado', $data->id_alocado)
                ->where_in('data', $diasFolga)
                ->where_not_in('tipo_evento', ['FO', 'HE', 'HF', 'FR', 'DL', 'FJ', 'FN', 'FC', 'FA'])
                ->findAll();
            $datasExistentes = array_column($apontamentos, 'data');
            $dias = array_diff(array_unique($dias), $datasExistentes);

            $diasFolga2 = $this->input->post('dias_2');
            if ($diasFolga2) {
                $alocado = $this->IcomAlocadoModel->findOne($data->id_alocado);
                $alocacao = $this->IcomAlocacaoModel->findOne($alocado->id_alocacao);
                $mesSeguinte = (int)$alocacao->mes + ($alocacao->mes == 12 ? -11 : 1);
                $anoSeguinte = (int)$alocacao->ano + ($alocacao->mes == 12 ? 1 : 0);

                $alocadoMesSeguinte = $this->db
                    ->select('a.id AS id_alocado')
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
                        ->where_not_in('tipo_evento', ['FO', 'HE', 'HF', 'FR', 'DL', 'FJ', 'FN', 'FC', 'FA'])
                        ->findAll();

                    $datasExistentes2 = array_column($apontamentos2, 'data');
                    $dias = array_diff(array_unique($dias), $datasExistentes2);
                }
            }
        }

        if (!empty($post['horario_fracionado'])) {
            $this->load->library('form_validation');

            $rulesTurno1 = [
                ['field' => 'horario_entrada_especial', 'rules' => 'required|valid_time'],
                ['field' => 'horario_saida_especial', 'rules' => 'required|valid_time'],
                ['field' => 'qtde_horas_diarias', 'rules' => 'required|valid_time'],
                ['field' => 'qtde_minutos_folga', 'rules' => 'required|valid_time'],
            ];

            $this->form_validation->set_rules($rulesTurno1);
            $validarTurno1 = $this->form_validation->run();
            $this->form_validation->reset_validation();

            $rulesTurno2 = [
                ['field' => 'horario_entrada_especial_2', 'rules' => 'required|valid_time'],
                ['field' => 'horario_saida_especial_2', 'rules' => 'required|valid_time'],
                ['field' => 'qtde_horas_diarias_2', 'rules' => 'required|valid_time'],
                ['field' => 'qtde_minutos_folga_2', 'rules' => 'required|valid_time'],
            ];

            $this->form_validation->set_rules($rulesTurno2);
            $validarTurno2 = $this->form_validation->run();
            $this->form_validation->reset_validation();

            $rulesTurno3 = [
                ['field' => 'horario_entrada_especial_3', 'rules' => 'required|valid_time'],
                ['field' => 'horario_saida_especial_3', 'rules' => 'required|valid_time'],
                ['field' => 'qtde_horas_diarias_3', 'rules' => 'required|valid_time'],
                ['field' => 'qtde_minutos_folga_3', 'rules' => 'required|valid_time'],
            ];

            $this->form_validation->set_rules($rulesTurno3);
            $validarTurno3 = $this->form_validation->run();
            $this->form_validation->reset_validation();

            if (count(array_filter([$validarTurno1, $validarTurno2, $validarTurno3])) < 2) {
                exit(json_encode(['erro' => 'Os campos em verde de pelo menos dois turnos devem ser preenchidos corretamente.']));
            }
        }

        $this->IcomApontamentoModel->setValidationLabel('tipo_evento', 'Tipo de Evento');
        $this->IcomApontamentoModel->setValidationLabel('horario_entrada_especial', 'Horario Entrada Especial (Manhã)');
        $this->IcomApontamentoModel->setValidationLabel('horario_saida_especial', 'Horario Saída Especial (Manhã)');
        $this->IcomApontamentoModel->setValidationLabel('qtde_horas_diarias', 'Qtde. Horas/Dia (Manhã)');
        $this->IcomApontamentoModel->setValidationLabel('qtde_minutos_folga', 'Qtde. Minutos Folga (Manhã)');
        $this->IcomApontamentoModel->setValidationLabel('horario_entrada', 'Horario Entrada');
        $this->IcomApontamentoModel->setValidationLabel('horario_intervalo', 'Horario Intervalo');
        $this->IcomApontamentoModel->setValidationLabel('horario_retorno', 'Horario Retorno');
        $this->IcomApontamentoModel->setValidationLabel('horario_saida', 'Horario Saída');
        $this->IcomApontamentoModel->setValidationLabel('hora_extra', 'Crédito no Banco de Horas');
        $this->IcomApontamentoModel->setValidationLabel('desconto_folha', 'Desconto em Folha Entrada');
        $this->IcomApontamentoModel->setValidationLabel('desconto_folha_saida', 'Desconto em Folha Saída');
        $this->IcomApontamentoModel->setValidationLabel('credito_folha', 'Hora Extra');
        $this->IcomApontamentoModel->setValidationLabel('observacoes', 'Observações');
        $this->IcomApontamentoModel->setValidationLabel('horario_entrada_especial_2', 'Horario Entrada Especial (Tarde)');
        $this->IcomApontamentoModel->setValidationLabel('horario_saida_especial_2', 'Horario Saída Especial (Tarde)');
        $this->IcomApontamentoModel->setValidationLabel('qtde_horas_diarias_2', 'Qtde. Horas/Dia (Tarde)');
        $this->IcomApontamentoModel->setValidationLabel('qtde_minutos_folga_2', 'Qtde. Minutos Folga (Tarde)');
        $this->IcomApontamentoModel->setValidationLabel('horario_entrada_especial_3', 'Horario Entrada Especial (Noite)');
        $this->IcomApontamentoModel->setValidationLabel('horario_saida_especial_3', 'Horario Saída Especial (Noite)');
        $this->IcomApontamentoModel->setValidationLabel('qtde_horas_diarias_3', 'Qtde. Horas/Dia (Noite)');
        $this->IcomApontamentoModel->setValidationLabel('qtde_minutos_folga_3', 'Qtde. Minutos Folga (Noite)');

        foreach ($dias as $dia) {
            $data->data = $dia;
            $data->modo_acesso = 'M';
            $this->IcomApontamentoModel->save($data) or exit(json_encode(['erro' => $this->IcomApontamentoModel->errors()]));
        }

        if ($post['tipo_evento'] == 'DL') {
            $alocado = $this->IcomAlocadoModel->findOne($post['id_alocado']);

            $this->db
                ->set('status', 5)
                ->set('data_demissao', date('Y-m-d H:i:s'))
                ->where('id', $alocado->id_usuario ?? null)
                ->where_in('tipo_vinculo', [2, 3])
                ->update('usuarios');
        }

        echo json_encode(['status' => true, 'alert' => $this->IcomApontamentoModel->alert]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $id = $this->input->post('id');
        $turnoEvento = $this->input->post('turno_evento');
        $horario = $this->input->post('horario');

        $this->load->model('Icom_apontamento_model', 'IcomApontamentoModel');

        $evento = $this->IcomApontamentoModel->findOne($id);
        $eventosTemporais = in_array($evento->tipo_evento, ['AJ', 'AS', 'AC', 'SJ', 'SN', 'EA', 'SP']);
        $this->load->helper('time');

        $status = null;
        if ($horario == 'E' and (timeToSec($evento->horario_saida) != 0 or timeToSec($evento->desconto_folha_saida) != 0) and $eventosTemporais) {
            $status = $this->IcomApontamentoModel->deleteEntrada($id, $turnoEvento);
        } elseif ($horario == 'S' and (timeToSec($evento->horario_entrada) != 0 or timeToSec($evento->desconto_folha) != 0) and $eventosTemporais) {
            $status = $this->IcomApontamentoModel->deleteSaida($id, $turnoEvento);
        } elseif ($horario == 'E' and (timeToSec($evento->horario_saida) != 0 or timeToSec($evento->saldo_banco_horas) != 0) and $eventosTemporais) {
            $status = $this->IcomApontamentoModel->deleteEntrada($id, $turnoEvento);
        } elseif ($horario == 'S' and (timeToSec($evento->horario_entrada) != 0 or timeToSec($evento->saida_banco_horas) != 0) and $eventosTemporais) {
            $status = $this->IcomApontamentoModel->deleteSaida($id, $turnoEvento);
        } elseif (in_array($turnoEvento, ['T', 'N'])) {
            if ($turnoEvento == 'N') {
                $evento->horario_entrada_especial_3 = null;
                $evento->horario_saida_especial_3 = null;
                $evento->qtde_horas_diarias_3 = null;
                $evento->qtde_minutos_folga_3 = null;
                $evento->tipo_evento_3 = null;
                $evento->horario_entrada_3 = null;
                $evento->horario_intervalo_3 = null;
                $evento->horario_retorno_3 = null;
                $evento->horario_saida_3 = null;
                $evento->saldo_banco_horas_3 = null;
                $evento->saida_banco_horas_3 = null;
                $evento->desconto_folha_3 = null;
                $evento->desconto_folha_saida_3 = null;
                $evento->credito_folha_3 = null;
                $evento->observacoes_3 = null;
            } else {
                $evento->horario_entrada_especial_2 = null;
                $evento->horario_saida_especial_2 = null;
                $evento->qtde_horas_diarias_2 = null;
                $evento->qtde_minutos_folga_2 = null;
                $evento->tipo_evento_2 = null;
                $evento->horario_entrada_2 = null;
                $evento->horario_intervalo_2 = null;
                $evento->horario_retorno_2 = null;
                $evento->horario_saida_2 = null;
                $evento->saldo_banco_horas_2 = null;
                $evento->saida_banco_horas_2 = null;
                $evento->desconto_folha_2 = null;
                $evento->desconto_folha_saida_2 = null;
                $evento->credito_folha_2 = null;
                $evento->observacoes_2 = null;
            }
            $status = $this->IcomApontamentoModel->update($id, $evento);
        } elseif ($turnoEvento === 'M') {
            $status = $this->IcomApontamentoModel->delete($id);
        }

        if (!$status) {
            exit(json_encode(['erro' => $this->IcomApontamentoModel->errors()]));
        }

        echo json_encode(['status' => true, 'alert' => $this->IcomApontamentoModel->alert]);
    }
}
