<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Postos extends MY_Controller
{
    public function filtrar_estrutura()
    {
        $depto = $this->input->post('id_depto');
        $area = $this->input->post('id_area');
        $setor = $this->input->post('id_setor');
        $supervisor = $this->input->post('id_supervisor');
        $usuario = $this->input->post('id_usuario');

        $data = $this->carregarEstrutura($depto, $area, $setor, $supervisor, $usuario, true);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function montar_estrutura()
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

    public function editar_colaborador_alocado()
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

    private function carregarEstrutura(?string $idDepto = null, ?string $idArea = null, ?string $idSetor = null, ?int $idSupervisor = null, ?int $idUsuario = null, ?bool $todos = false): array
    {
        $rowDeptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('nome', 'ICOM')
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $arrDeptos = array_column($rowDeptos, 'nome', 'id');

        $deptos = count($arrDeptos) === 1 ? $arrDeptos : ['' => ($todos ? 'Todos' : 'selecione...')] + $arrDeptos;

        $rowAreas = $this->db
            ->select('id, nome')
            ->where('id_departamento', $idDepto)
            ->order_by('nome', 'asc')
            ->get('empresa_areas')
            ->result();

        $areas = ['' => ($todos ? 'Todas' : 'selecione...')] + array_column($rowAreas, 'nome', 'id');

        $rowSetores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->where('a.id_area', $idArea)
            ->where('b.id_departamento', $idDepto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $setores = ['' => ($todos ? 'Todos' : 'selecione...')] + array_column($rowSetores, 'nome', 'id');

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

        $supervisores = ['' => ($todos ? 'Todos' : 'selecione...')] + array_column($rowSupervisores, 'nome', 'id');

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

        $usuarios = ['' => ($todos ? 'Todos' : 'selecione...')] + array_column($rowUsuarios, 'nome', 'id');

        $rowFuncoes = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->order_by('a.nome', 'asc')
            ->get('empresa_funcoes a')
            ->result();

        $funcoes = ['' => ($todos ? 'Todas' : 'selecione...')] + array_column($rowFuncoes, 'nome', 'id');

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

    public function listar()
    {
        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db
            ->select('a.codigo, a.status, a.descricao, b.nome AS nome_cliente')
            ->select(["DATE_FORMAT(a.data_entrega, '%d/%m/%Y') AS data_entrega"], false)
            ->select(["FORMAT(a.valor, 2, 'de_DE') AS valor"], false)
            ->select(["FORMAT(a.margem_liquida, 2, 'de_DE') AS margem_liquida"], false)
            ->join('icom_clientes b', 'b.id = a.id_cliente')
            ->join('empresa_setores c', 'c.id = a.id_setor')
            ->join('empresa_areas d', 'd.id = c.id_area')
            ->join('empresa_departamentos e', 'e.id = d.id_departamento')
            ->where('b.id_empresa', $this->session->userdata('empresa'));
        if ($busca['id_depto']) {
            $qb->where('e.id', $busca['id_depto']);
        }
        if ($busca['id_area']) {
            $qb->where('d.id', $busca['id_area']);
        }
        if ($busca['id_setor']) {
            $qb->where('c.id', $busca['id_setor']);
        }
        if ($busca['id_cliente']) {
            $qb->where('b.id', $busca['id_cliente']);
        }
        $query = $qb->get('icom_propostas a');

        $config = ['search' => ['codigo', 'descricao', 'nome_cliente']];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->codigo,
                $this->propostas::STATUS[$row->status],
                $row->descricao,
                $row->nome_cliente,
                $row->data_entrega,
                $row->valor,
                $row->margem_liquida,
                '<button class="btn btn-sm btn-info" onclick="editProposta(\'' . $row->codigo . '\')" title="Editar proposta"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteProposta(\'' . $row->codigo . '\')" title="Excluir proposta"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editar()
    {
        $this->load->model('icom_posto_model', 'IcomPostoModel');

        $data = $this->IcomPostoModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomPostoModel->errors()]));
        }

        $data->valor = number_format($data->valor, 2, ',', '.');
        $data->dia_semana = explode(',', $data->dia_semana);
        $data->dia_semana_extra_1 = explode(',', $data->dia_semana_extra_1);
        $data->dia_semana_extra_2 = explode(',', $data->dia_semana_extra_2);

        $data->data_entrega = date('d/m/Y', strtotime($data->data_entrega));

        if ($data->custo_produto_servico) {
            $data->custo_produto_servico = number_format($data->custo_produto_servico, 2, ',', '.');
        }

        if ($data->custo_administrativo) {
            $data->custo_administrativo = number_format($data->custo_administrativo, 2, ',', '.');
        }

        if ($data->impostos) {
            $data->impostos = number_format($data->impostos, 2, ',', '.');
        }

        if ($data->margem_liquida) {
            $data->margem_liquida = number_format($data->margem_liquida, 2, ',', '.');
        }

        $idEstrutura = $this->db
            ->select('a.codigo, a.id_setor, c.id_area, d.id_departamento', false)
            ->join('icom_clientes b', 'b.id = a.id_cliente')
            ->join('empresa_setores c', 'c.id = a.id_setor', 'left')
            ->join('empresa_areas d', 'd.id = c.id_area', 'left')
            ->where('a.codigo', $data->codigo)
            ->get('icom_propostas a')
            ->row();

        $estrutura = $this->carregarEstrutura($idEstrutura->id_departamento, $idEstrutura->id_area, $idEstrutura->id_setor, $data->id_supervisor, $data->id_cliente);

        $data->deptos = $estrutura['deptos'];
        $data->areas = $estrutura['areas'];
        $data->setores = $estrutura['setores'];
        $data->supervisores = $estrutura['supervisores'];
        $data->clientes = $estrutura['clientes'];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar()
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

    public function excluir()
    {
        $this->load->model('icom_posto_model', 'IcomPostoModel');

        $this->IcomPostoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomPostoModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
