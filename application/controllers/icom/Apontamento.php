<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento extends MY_Controller
{
    public function index()
    {
        $empresa = $this->session->userdata('empresa');

        $arrDeptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->where('nome', 'ICOM')
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $deptos = array_column($arrDeptos, 'nome', 'id');

        if (count($deptos) === 1) {
            $arrAreas = $this->db
                ->select('a.id, a.nome')
                ->join('empresa_departamentos b', 'b.id = a.id_departamento')
                ->where_in('b.id', array_column($arrDeptos, 'id'))
                ->order_by('a.nome', 'asc')
                ->get('empresa_areas a')
                ->result();

            $areas = ['' => 'selecione...'] + array_column($arrAreas, 'nome', 'id');
        } else {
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

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $nivelPerformance = [];
        foreach ($this->IcomAlocadoModel::NIVEIS_PERFORMANCE as $k => $nivel) {
            $nivelPerformance[] = '<strong>' . $k . '</strong> - ' . $nivel;
        }
        $nivelPerformance2 = $nivelPerformance;
        $nivelPerformance2[] = '<strong>6</strong> - Atende';
        $nivelPerformance2[] = '<strong>7</strong> - Não atende';

        $areaAtual = $this->db
            ->select('id, ')
            ->where('nome', 'ICOM')
            ->get('empresa_areas')
            ->row();

        $setorAtual = $this->db
            ->select('id')
            ->where('nome', 'ICOM')
            ->get('empresa_setores')
            ->row();

        $rowSupervisores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_setores b', 'b.id = a.id_setor OR b.nome = a.setor')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.status', 1)
            ->where('a.nivel_acesso', 10)
            ->where('b.id', $setorAtual->id ?? '')
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $supervisores = ['' => 'Todos'] + array_column($rowSupervisores, 'nome', 'id');

        $this->load->model('Icom_apontamento_model', 'IcomApontamentoModel');

        $data = [
            'id_empresa' => $empresa,
            'tipo_evento' => ['' => 'selecione...'] + $this->IcomApontamentoModel::TIPOS_EVENTO,
            'nivel_performance' => implode(';<br> ', $nivelPerformance),
            'nivel_performance2' => implode(';<br> ', $nivelPerformance2),
            'deptos' => count($deptos) === 1 ? $deptos : ['' => 'selecione...'] + $deptos,
            'areas' => $areas,
            'setores' => $setores,
            'supervisores' => $supervisores,
            'depto_atual' => count($deptos) === 1 ? array_keys($deptos)[0] : '',
            'area_atual' => $areaAtual->id ?? '',
            'setor_atual' => $setorAtual->id ?? '',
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

        $this->load->view('icom/apontamento', $data);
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
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.status', 1)
            ->where('a.nivel_acesso', 10)
            ->where('b.id', $depto)
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $rowUsuarios = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_setores b', 'b.id = a.id_setor OR b.nome = a.setor')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where_in('a.status', [1, 3])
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

    public function montar_estrutura_posto()
    {
        $depto = $this->input->post('id_depto');
        $area = $this->input->post('id_area');
        $setor = $this->input->post('id_setor');
        $supervisor = $this->input->post('id_supervisor');
        $usuario = $this->input->post('id_usuario');

        $data = $this->carregarEstrutura($depto, $area, $setor, $supervisor, $usuario);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    private function carregarEstrutura(?string $idDepto = null, ?string $idArea = null, ?string $idSetor = null, $idSupervisor = null, $idUsuario = null): array
    {
        $rowDeptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('nome', 'ICOM')
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $arrDeptos = array_column($rowDeptos, 'nome', 'id');

        $deptos = count($arrDeptos) === 1 ? $arrDeptos : ['' => 'selecione...'] + $arrDeptos;

        $rowAreas = $this->db
            ->select('id, nome')
            ->where('id_departamento', $idDepto)
            ->order_by('nome', 'asc')
            ->get('empresa_areas')
            ->result();

        $areas = ['' => 'selecione...'] + array_column($rowAreas, 'nome', 'id');

        $rowSetores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->where('a.id_area', $idArea)
            ->where('b.id_departamento', $idDepto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $setores = ['' => 'selecione...'] + array_column($rowSetores, 'nome', 'id');

        $rowSupervisores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.status', 1)
            ->where('a.nivel_acesso', 10)
            ->where('b.id', $idDepto)
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $supervisores = ['' => 'selecione...'] + array_column($rowSupervisores, 'nome', 'id');

        $rowUsuarios = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_setores b', 'b.id = a.id_setor OR b.nome = a.setor')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where_in('a.status', [1, 3])
            ->where('b.id', $idSetor)
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $usuarios = ['' => 'selecione...'] + array_column($rowUsuarios, 'nome', 'id');

        $rowFuncoes = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->order_by('a.nome', 'asc')
            ->get('empresa_funcoes a')
            ->result();

        $funcoes = ['' => 'selecione...'] + array_column($rowFuncoes, 'nome', 'id');

        return [
            'deptos' => form_dropdown('id_depto', $deptos, $idDepto, 'onchange="filtrar_alocacao();" class="form-control input-sm"'),
            'areas' => form_dropdown('id_area', $areas, $idArea, 'onchange="filtrar_alocacao();" class="form-control input-sm"'),
            'setores' => form_dropdown('id_setor', $setores, $idSetor, 'class="form-control input-sm"'),
            'supervisores' => form_dropdown('id_supervisor', $supervisores, $idSupervisor, 'class="form-control input-sm"'),
            'usuarios' => form_dropdown('id_usuario', $usuarios, $idUsuario, 'class="form-control input-sm"'),
            'funcoes' => form_dropdown('id_funcao', $funcoes, '', 'class="form-control input-sm"'),
        ];
    }

    //--------------------------------------------------------------------

    public function editar_colaborador_alocado_posto()
    {
        $data = $this->db
            ->select('a.*, c.nome AS nome_funcao, b.tipo_vinculo, b.endereco_ip1 AS endereco_ip1_original, b.endereco_ip2 AS endereco_ip2_original', false)
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('empresa_funcoes c', 'c.id = b.id_funcao OR c.nome = b.funcao', 'left')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('b.id_setor', $this->input->post('id_setor'))
            ->where('a.id_usuario', $this->input->post('id_usuario'))
            ->get('icom_postos a')
            ->row();

        if (empty($data)) {
            $data = $this->db
                ->select('a.id_funcao, a.tipo_vinculo, a.matricula, b.nome AS nome_funcao, a.matricula, a.endereco_ip1, a.endereco_ip2', false)
                ->select("(CASE a.tipo_vinculo WHEN 1 THEN 'CLT' WHEN 2 THEN 'MEI' WHEN 2 THEN 'MEI Esporádico' END) AS categoria", false)
                ->join('empresa_funcoes b', 'b.id = a.id_funcao OR b.nome = a.funcao', 'left')
                ->where('a.id_empresa', $this->session->userdata('empresa'))
                ->where('a.id_setor', $this->input->post('id_setor'))
                ->where('a.id', $this->input->post('id_usuario'))
                ->get('usuarios a')
                ->row();
        }

        if (empty($data)) {
            exit(json_encode(['erro' => 'Colaborador alocado não encontrado']));
        }

        if (!empty($data->id_funcao)) {
            $data->funcao = form_dropdown('', [$data->id_funcao => $data->nome_funcao], $data->id_funcao);
        }

        $tipoVinculo = ['CLT' => 'CLT', 'MEI' => 'MEI'];
        if (!empty($data->categoria)) {
            $data->tipo_vinculo = form_dropdown('', $tipoVinculo, $data->categoria);
        } elseif (!empty($data->tipo_vinculo) and in_array($data->tipo_vinculo, [1, 2])) {
            $data->tipo_vinculo = $data->tipo_vinculo == 2 ? 'MEI' : 'CLT';
            $data->tipo_vinculo = form_dropdown('', $tipoVinculo, $data->tipo_vinculo);
        }

        if (!empty($data->valor_hora_mei)) {
            $data->valor_hora_mei = number_format($data->valor_hora_mei, 2, ',', '.');
        }
        if (!empty($data->valor_mes_clt)) {
            $data->valor_mes_clt = number_format($data->valor_mes_clt, 2, ',', '.');
        }

        $this->load->helper('time');

        if (!empty($data->endereco_ip1_original)) {
            $data->endereco_ip1 = $data->endereco_ip1_original;
        }
        if (!empty($data->endereco_ip2_original)) {
            $data->endereco_ip2 = $data->endereco_ip2_original;
        }
        if (!empty($data->qtde_horas_mei)) {
            $data->qtde_horas_mei = timeSimpleFormat($data->qtde_horas_mei);
        }
        if (!empty($data->qtde_horas_dia_mei)) {
            $data->qtde_horas_dia_mei = timeSimpleFormat($data->qtde_horas_dia_mei);
        }
        if (!empty($data->qtde_meses_clt)) {
            $data->qtde_meses_clt = timeSimpleFormat($data->qtde_meses_clt);
        }
        if (!empty($data->qtde_horas_dia_clt)) {
            $data->qtde_horas_dia_clt = timeSimpleFormat($data->qtde_horas_dia_clt);
        }
        if (!empty($data->horario_entrada)) {
            $data->horario_entrada = timeSimpleFormat($data->horario_entrada);
        }
        if (!empty($data->horario_intervalo)) {
            $data->horario_intervalo = timeSimpleFormat($data->horario_intervalo);
        }
        if (!empty($data->horario_retorno)) {
            $data->horario_retorno = timeSimpleFormat($data->horario_retorno);
        }
        if (!empty($data->horario_saida)) {
            $data->horario_saida = timeSimpleFormat($data->horario_saida);
        }
        if (!empty($data->horas_dia)) {
            $data->horas_dia = timeSimpleFormat($data->horas_dia);
        }
        if (!empty($data->minutos_descanso_dia)) {
            $data->minutos_descanso_dia = timeSimpleFormat($data->minutos_descanso_dia);
        }
        if (!empty($data->horario_entrada_extra_1)) {
            $data->horario_entrada_extra_1 = timeSimpleFormat($data->horario_entrada_extra_1);
        }
        if (!empty($data->horario_intervalo_extra_1)) {
            $data->horario_intervalo_extra_1 = timeSimpleFormat($data->horario_intervalo_extra_1);
        }
        if (!empty($data->horario_retorno_extra_1)) {
            $data->horario_retorno_extra_1 = timeSimpleFormat($data->horario_retorno_extra_1);
        }
        if (!empty($data->horario_saida_extra_1)) {
            $data->horario_saida_extra_1 = timeSimpleFormat($data->horario_saida_extra_1);
        }
        if (!empty($data->horario_entrada_extra_2)) {
            $data->horario_entrada_extra_2 = timeSimpleFormat($data->horario_entrada_extra_2);
        }
        if (!empty($data->horario_intervalo_extra_2)) {
            $data->horario_intervalo_extra_2 = timeSimpleFormat($data->horario_intervalo_extra_2);
        }
        if (!empty($data->horario_retorno_extra_2)) {
            $data->horario_retorno_extra_2 = timeSimpleFormat($data->horario_retorno_extra_2);
        }
        if (!empty($data->horario_saida_extra_2)) {
            $data->horario_saida_extra_2 = timeSimpleFormat($data->horario_saida_extra_2);
        }
        if (!empty($data->dia_semana)) {
            $data->dia_semana = explode(',', $data->dia_semana);
        }
        if (!empty($data->dia_semana_extra_1)) {
            $data->dia_semana_extra_1 = explode(',', $data->dia_semana_extra_1);
        }
        if (!empty($data->dia_semana_extra_2)) {
            $data->dia_semana_extra_2 = explode(',', $data->dia_semana_extra_2);
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_posto()
    {
        $this->load->library('entities');
        $post = $this->input->post();
        if (isset($post['dia_semana'])) {
            $post['dia_semana'] = implode(',', $post['dia_semana']);
        } else {
            $post['dia_semana'] = null;
        }
        if (isset($post['dia_semana_extra_1'])) {
            $post['dia_semana_extra_1'] = implode(',', $post['dia_semana_extra_1']);
        } else {
            $post['dia_semana_extra_1'] = null;
        }
        if (isset($post['dia_semana_extra_2'])) {
            $post['dia_semana_extra_2'] = implode(',', $post['dia_semana_extra_2']);
        } else {
            $post['dia_semana_extra_2'] = null;
        }

        $data = $this->entities->create('IcomPosto', $post);
        $this->load->model('icom_posto_model', 'IcomPostoModel');

        $oldData = $this->IcomPostoModel
            ->where('id_setor', $post['id_setor'])
            ->where('id_supervisor', $post['id_supervisor'])
            ->where('id_usuario', $post['id_usuario'])
            ->where('id_funcao', $post['id_funcao'])
            ->first();
        if ($oldData) {
            $data->id = $oldData->id;
        }

        $this->IcomPostoModel->setValidationRule('id_depto', 'required|is_natural_no_zero|max_length[11]');
        $this->IcomPostoModel->setValidationRule('id_area', 'required|is_natural_no_zero|max_length[11]');

        $this->IcomPostoModel->setValidationLabel('id_depto', 'Departamento');
        $this->IcomPostoModel->setValidationLabel('id_area', 'Área');
        $this->IcomPostoModel->setValidationLabel('id_setor', 'Setor');
        $this->IcomPostoModel->setValidationLabel('id_supervisor', 'Supervisor(a)');
        $this->IcomPostoModel->setValidationLabel('id_usuario', 'Colaborador(a)');
        $this->IcomPostoModel->setValidationLabel('id_funcao', 'Função');
        $this->IcomPostoModel->setValidationLabel('matricula', 'Matrícula');
        $this->IcomPostoModel->setValidationLabel('categoria', 'CLT/MEI');
        $this->IcomPostoModel->setValidationLabel('endereco_ip1', 'Endereço IP 1');
        $this->IcomPostoModel->setValidationLabel('endereco_ip2', 'Endereço IP 2');
        $this->IcomPostoModel->setValidationLabel('valor_hora_mei', 'Valor Hora Colaborador');
        $this->IcomPostoModel->setValidationLabel('valor_mes_clt', 'Valor Remuneração Mensal');
        $this->IcomPostoModel->setValidationLabel('qtde_horas_mei', 'Qtde. Horas/Mês MEI');
        $this->IcomPostoModel->setValidationLabel('qtde_horas_dia_mei', 'Qtde. Horas/Dia MEI');
        $this->IcomPostoModel->setValidationLabel('qtde_meses_clt', 'Qtde. Horas/Mês CLT');
        $this->IcomPostoModel->setValidationLabel('qtde_horas_dia_clt', 'Qtde. Horas/Dia CLT');
        $this->IcomPostoModel->setValidationLabel('dia_semana', 'Dia Especial');
        $this->IcomPostoModel->setValidationLabel('horas_dia', 'Qtde. Horas/Dia');
        $this->IcomPostoModel->setValidationLabel('minutos_descanso_dia', 'Qtde. Minutos Descanso/Dia');
        $this->IcomPostoModel->setValidationLabel('horario_entrada', 'Horário Entrada');
        $this->IcomPostoModel->setValidationLabel('horario_intervalo', 'Horário Saída Intervalo');
        $this->IcomPostoModel->setValidationLabel('horario_retorno', 'Horário Entrada Intervalo');
        $this->IcomPostoModel->setValidationLabel('horario_saida', 'Horário Saída');
        $this->IcomPostoModel->setValidationLabel('dia_semana_extra_1', 'Dia Especial 1');
        $this->IcomPostoModel->setValidationLabel('horas_dia_extra_1', 'Qtde. Horas/Dia 1');
        $this->IcomPostoModel->setValidationLabel('minutos_descanso_dia_extra_1', 'Qtde. Minutos Descanso/Dia 1');
        $this->IcomPostoModel->setValidationLabel('horario_entrada_extra_1', 'Horário Entrada 1');
        $this->IcomPostoModel->setValidationLabel('horario_intervalo_extra_1', 'Horário Saída Intervalo 1');
        $this->IcomPostoModel->setValidationLabel('horario_retorno_extra_1', 'Horário Entrada Intervalo 1');
        $this->IcomPostoModel->setValidationLabel('horario_saida_extra_1', 'Horário Saída 1');
        $this->IcomPostoModel->setValidationLabel('dia_semana_extra_2', 'Dia Especial 2');
        $this->IcomPostoModel->setValidationLabel('horas_dia_extra_2', 'Qtde. Horas/Dia 2');
        $this->IcomPostoModel->setValidationLabel('minutos_descanso_dia_extra_2', 'Qtde. Minutos Descanso/Dia 2');
        $this->IcomPostoModel->setValidationLabel('horario_entrada_extra_2', 'Horário Entrada 2');
        $this->IcomPostoModel->setValidationLabel('horario_intervalo_extra_2', 'Horário Saída Intervalo 2');
        $this->IcomPostoModel->setValidationLabel('horario_retorno_extra_2', 'Horário Entrada Intervalo 2');
        $this->IcomPostoModel->setValidationLabel('horario_saida_extra_2', 'Horário Saída 2');

        $this->IcomPostoModel->validate($data) or exit(json_encode(['erro' => $this->IcomPostoModel->errors()]));

        unset($data->id_depto, $data->id_area);

        $this->IcomPostoModel->skipValidation();

        $this->IcomPostoModel->save($data) or exit(json_encode(['erro' => $this->IcomPostoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function alocar_novo_mes()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomAlocacao', $this->input->post());
        $data->id_empresa = $this->session->userdata('empresa');

        $alocacaoExistente = $this->db
            ->where($data->toArray())
            ->get('icom_alocacoes')
            ->num_rows();

        if ($alocacaoExistente) {
            exit(json_encode(['erro' => 'Este mês já foi iniciado.']));
        }

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $this->IcomAlocacaoModel->save($data) or exit(json_encode(['erro' => $this->IcomAlocacaoModel->errors()]));

        $idAlocacao = !empty($data->id) ? $data->id : $this->IcomAlocacaoModel->getInsertID();

        $dataAlocados = $this->db
            ->select("'$idAlocacao' AS id_alocacao", false)
            ->select('a.id AS id_usuario, a.nome AS nome_usuario, a.id_funcao, a.matricula')
            ->select("(CASE a.tipo_vinculo WHEN 1 THEN 'CLT' WHEN 2 THEN 'MEI' WHEN 7 THEN 'MEI Esporádico' END) AS categoria", false)
            ->select("b.valor_hora_mei, b.valor_mes_clt, '00:00:00' AS desconto_folha", false)
            ->select('b.qtde_horas_mei, b.qtde_horas_dia_mei, b.qtde_meses_clt, b.qtde_horas_dia_clt')
            ->select('b.horario_entrada, b.horario_intervalo, b.horario_retorno, b.horario_saida')
            ->join('icom_postos b', 'b.id_usuario = a.id AND b.id_setor = a.id_setor', 'left')
            ->where('a.id_empresa', $data->id_empresa)
            ->where('a.tipo', 'funcionario')
            ->where('a.id_depto', $data->id_depto)
            ->where('a.id_area', $data->id_area)
            ->where('a.id_setor', $data->id_setor)
            ->where_in('a.status', [1, 3])
            ->where_in('a.tipo_vinculo', [1, 2, 7])
            ->order_by('a.nome', 'asc')
            ->order_by('b.updated_at', 'desc')
            ->order_by('b.created_at', 'desc')
            ->group_by('a.id')
            ->get('usuarios a')
            ->result_array();

        $this->db->insert_batch('icom_alocados', $dataAlocados);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function desalocar_mes()
    {
        $post = $this->input->post();
        $senhaExclusao = $post['senha_exclusao'];
        unset($post['senha_exclusao']);
        if ($senhaExclusao != 'ameicom19') {
            exit(json_encode(['erro' => 'Senha incorreta.']));
        }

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
        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $alocacao = $this->IcomAlocacaoModel->where($this->input->post())->first();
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
            ->where_in('a.status', [1, 3])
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
            ->where_in('a.status', [1, 3])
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

        $areas = ['' => 'selecione...'] + array_column($rowAreas, 'nome', 'id');

        $rowSetores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->where('a.id_area', $idArea)
            ->where('b.id_departamento', $idDepto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $setores = ['' => 'selecione...'] + array_column($rowSetores, 'nome', 'id');

        return [
            'areas' => form_dropdown('', $areas, $idArea),
            'setores' => form_dropdown('', $setores, $idSetor),
        ];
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
            'folha' => $this->montarRelatorioFeedbackMensal($busca['mes'], $busca['ano']),
        ];

        echo json_encode($data);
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
        $this->m_pdf->pdf->writeHTML($this->montarRelatorioFeedbackMensal($mes, $ano, true));

        $this->calendar->month_type = 'short';

        $nome = 'Folha de Controle e Recebimento de Feedback - ' . $this->calendar->get_month_name($mes) . '_' . $ano;

        $this->m_pdf->pdf->Output($nome . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    private function montarRelatorioFeedbackMensal(?string $mes, ?int $ano, ?bool $isPdf = false): string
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

    public function editar_banco_horas_old()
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

    public function salvar_banco_horas_old()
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

    public function gerenciar_eventos()
    {
        parse_str($this->input->post('busca'), $busca);
        $periodo = $this->input->post('periodo');
        $date = date('Y-m-d', mktime(0, 0, 0, $busca['mes'], $this->input->post('dia'), $busca['ano']));
        $dia = date('d/m/Y', strtotime($date));

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $alocacao = $this->IcomAlocacaoModel->where($busca)->first();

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
}
