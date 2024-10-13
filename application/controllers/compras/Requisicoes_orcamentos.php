<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Requisicoes_orcamentos extends MY_Controller
{
    public function index()
    {
        $usuario = $this->db
            ->select('id, id_depto, id_area, id_setor')
            ->where('id', $this->session->userdata('id'))
            ->get('usuarios')
            ->row();

        $deptos = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result_array();

        $areas = $this->db
            ->where('id_departamento', $usuario->id_depto)
            ->order_by('nome', 'asc')
            ->get('empresa_areas')
            ->result_array();

        $setores = $this->db
            ->where('id_area', $usuario->id_area)
            ->order_by('nome', 'asc')
            ->get('empresa_setores')
            ->result_array();

        $empresas = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('compras_fornecedores_prestadores')
            ->result_array();

        $this->load->model('compra_orcamento_empresa_model', 'CompraOrcamentoEmpresaModel');
        $this->load->model('compra_orcamento_model', 'CompraOrcamentoModel');
        $this->load->model('compra_requisicao_orcamento_model', 'CompraRequisicaoOrcamentoModel');

        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'status' => $this->CompraRequisicaoOrcamentoModel::STATUS,
            'prioridades' => ['' => 'selecione...'] + $this->CompraRequisicaoOrcamentoModel::PRIORIDADES,
            'usuario' => $usuario,
            'deptos' => ['' => 'selecione...'] + array_column($deptos, 'nome', 'id'),
            'areas' => ['' => 'selecione...'] + array_column($areas, 'nome', 'id'),
            'setores' => ['' => 'selecione...'] + array_column($setores, 'nome', 'id'),
            'tipos' => ['' => 'selecione...'] + $this->CompraOrcamentoModel::TIPOS,
            'empresas' => array_column($empresas, 'nome', 'id'),
            'status_orcamento' => ['' => 'selecione...'] + $this->CompraOrcamentoEmpresaModel::STATUS,
            'iq' => ['' => 'selecione...'] + $this->CompraOrcamentoEmpresaModel::IQ,
        ];

        $this->load->view('compras/requisicoes_orcamentos', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);

        $sql = $this->db
            ->select('a.id, a.data_abertura, b.nome AS requisitante')
            ->select('a.itens_solicitados, a.prioridade, a.status')
            ->select(["DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura_de"], false)
            ->select('c.id AS id_orcamento, f.nome AS empresa_orcada')
            ->select(["FORMAT(e.preco, 2, 'de_DE') AS preco"], false)
            ->select('e.empresa_contratada, d.nome AS subtipo')
            ->select('e.status AS status_orcamento, e.iq, e.observacoes, e.id AS id_empresa_fornecedora')
            ->join('usuarios b', 'b.id = a.id_requisitante')
            ->join('compras_orcamentos c', 'c.id_requisicao = a.id', 'left')
            ->join('compras_subtipos_fornecedores d', 'd.id = c.id_subtipo', 'left')
            ->join('compras_orcamentos_empresas e', 'e.id_orcamento = c.id', 'left')
            ->join('compras_fornecedores_prestadores f', 'f.id = e.id_fornecedor', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where("(a.id_depto = '{$busca['depto']}' OR CHAR_LENGTH('{$busca['depto']}') = 0)")
            ->where("(a.id_area = '{$busca['area']}' OR CHAR_LENGTH('{$busca['area']}') = 0)")
            ->where("(a.id_setor = '{$busca['setor']}' OR CHAR_LENGTH('{$busca['setor']}') = 0)")
            ->group_by(['a.id', 'c.id', 'f.id'])
            ->get_compiled_select('compras_requisicoes_orcamentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $this->load->model('compra_orcamento_empresa_model', 'CompraOrcamentoEmpresaModel');
        $this->load->model('compra_requisicao_orcamento_model', 'CompraRequisicaoOrcamentoModel');

        $prioridades = $this->CompraRequisicaoOrcamentoModel::PRIORIDADES;
        $status = $this->CompraRequisicaoOrcamentoModel::STATUS;
        $statusOrcamento = $this->CompraOrcamentoEmpresaModel::STATUS;
        $iq = $this->CompraOrcamentoEmpresaModel::IQ;

        $data = [];
        foreach ($output->data as $row) {
            if ($row->id_orcamento) {
                $btnOrcamento = '<button class="btn btn-sm btn-info" onclick="editOrcamento(\'' . $row->id_orcamento . '\')" title="Editar orçamento/entrega"><i class="glyphicon glyphicon-pencil"></i></button>
                                 <button class="btn btn-sm btn-danger" onclick="deleteOrcamento(\'' . $row->id_orcamento . '\')" title="Excluir orçamento/entrega"><i class="glyphicon glyphicon-trash"></i></button>';
            } else {
                $btnOrcamento = '<button class="btn btn-sm btn-info" disabled title="Editar orçamento/entrega"><i class="glyphicon glyphicon-pencil"></i></button>
                                 <button class="btn btn-sm btn-danger" disabled title="Excluir orçamento/entrega"><i class="glyphicon glyphicon-trash"></i></button>';
            }
            $data[] = [
                $row->id,
                $row->data_abertura_de,
                $row->requisitante,
                $row->itens_solicitados,
                $prioridades[$row->prioridade] ?? null,
                $status[$row->status] ?? null,
                '<button class="btn btn-sm btn-info" onclick="editRequisicao(\'' . $row->id . '\')" title="Editar requisição"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteRequisicao(\'' . $row->id . '\')" title="Excluir requisição"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('compras/requisicoes_orcamentos/relatorio/' . $row->id) . '" target="_blank" title="Relatório"><i class="glyphicon glyphicon-print"></i></a>
                 <button class="btn btn-sm btn-info" onclick="addOrcamento(\'' . $row->id . '\')" title="Adicionar orçamento/entrega"><i class="glyphicon glyphicon-plus"></i> Fornecedores</button>',
                $row->empresa_orcada,
                $statusOrcamento[$row->status_orcamento] ?? null,
                '<button class="btn btn-sm btn-info" onclick="editOrcamentoFornecedor(\'' . $row->id_empresa_fornecedora . '\')" title="Editar orçamento/entrega"><i class="glyphicon glyphicon-eye-open"></i></button>',
                $row->empresa_contratada,
                $iq[$row->iq] ?? null,
                $row->observacoes,
                $btnOrcamento,
                $row->id_orcamento,
                $row->id_empresa_fornecedora,
            ];
        }
        $output->data = $data;

        $deptos = $this->db
            ->select('a.id, a.nome')
            ->join('compras_requisicoes_orcamentos b', 'b.id_depto = a.id')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->order_by('a.nome', 'asc')
            ->get('empresa_departamentos a')
            ->result_array();

        $deptos = ['' => 'Todos'] + array_column($deptos, 'nome', 'id');
        $output->deptos = form_dropdown('', $deptos, $busca['depto']);

        $areas = $this->db
            ->select('a.id, a.nome')
            ->join('compras_requisicoes_orcamentos b', 'b.id_area = a.id')
            ->where('a.id_departamento', $busca['depto'])
            ->order_by('a.nome', 'asc')
            ->get('empresa_areas a')
            ->result_array();

        $areas = ['' => 'Todas'] + array_column($areas, 'nome', 'id');
        $output->areas = form_dropdown('', $areas, $busca['area']);

        $setores = $this->db
            ->select('a.id, a.nome')
            ->join('compras_requisicoes_orcamentos b', 'b.id_setor = a.id')
            ->where('a.id_area', $busca['area'])
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result_array();

        $setores = ['' => 'Todos'] + array_column($setores, 'nome', 'id');
        $output->setores = form_dropdown('', $setores, $busca['setor']);

        $statusRequisitados = $this->db
            ->select('DISTINCT(status) AS status', false)
            ->where('status IS NOT NULL')
            ->get('compras_requisicoes_orcamentos')
            ->result_array();
        $statusRequisitados = array_column($statusRequisitados, 'status', 'status');
        $statusRequisitados = ['' => 'Todos'] + array_intersect_key($status, $statusRequisitados);
        $output->status = form_dropdown('', $statusRequisitados, $busca['setor']);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $id = $this->input->post('id');

        $this->load->model('compra_requisicao_orcamento_model', 'CompraRequisicaoOrcamentoModel');

        $data = $this->CompraRequisicaoOrcamentoModel->findOne($id);
        if (empty($data)) {
            exit(json_encode(['erro' => $this->CompraRequisicaoOrcamentoModel->errors()]));
        }

        $output = $this->montarEstruturas($data->id_depto, $data->id_area, $data->id_setor, $data->id_requisitante);

        $output['requisicao'] = $this->CompraRequisicaoOrcamentoModel->formatData($data);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function filtrar_estruturas()
    {
        $idDepto = $this->input->post('id_depto');
        $idArea = $this->input->post('id_area');
        $idSetor = $this->input->post('id_setor');
        $idRequisitante = $this->input->post('id_requisitante');

        $data = $this->montarEstruturas($idDepto, $idArea, $idSetor, $idRequisitante);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    private function montarEstruturas(?int $idDepto = null, ?int $idArea = null, ?int $idSetor = null, ?int $idRequisitante = null): array
    {
        $areas = $this->db
            ->where('id_departamento', $idDepto)
            ->order_by('nome', 'asc')
            ->get('empresa_areas')
            ->result_array();

        $areas = ['' => 'selecione...'] + array_column($areas, 'nome', 'id');

        $setores = $this->db
            ->where('id_area', $idArea)
            ->order_by('nome', 'asc')
            ->get('empresa_setores')
            ->result_array();

        $setores = ['' => 'selecione...'] + array_column($setores, 'nome', 'id');

        $requisitantes = $this->db
            ->where('id_depto', $idDepto)
            ->where('id_area', $idArea)
            ->where('id_setor', $idSetor)
            ->where('tipo', 'funcionario')
            ->where_in('status', [1, 3])
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result_array();

        $requisitantes = ['' => 'selecione...'] + array_column($requisitantes, 'nome', 'id');

        return [
            'areas' => form_dropdown('', $areas, $idArea),
            'setores' => form_dropdown('', $setores, $idSetor),
            'requisitantes' => form_dropdown('', $requisitantes, $idRequisitante),
        ];
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');

        $data = $this->entities->create('CompraRequisicaoOrcamento', $this->input->post());

        $this->load->model('compra_requisicao_orcamento_model', 'CompraRequisicaoOrcamentoModel');

        $this->CompraRequisicaoOrcamentoModel->setValidationLabel('id', 'RC');
        $this->CompraRequisicaoOrcamentoModel->setValidationLabel('status', 'Status Atual');
        $this->CompraRequisicaoOrcamentoModel->setValidationLabel('prioridade', 'Prioridade da RC');
        $this->CompraRequisicaoOrcamentoModel->setValidationLabel('data_desejada', 'Data Desejada de Recebimento');
        $this->CompraRequisicaoOrcamentoModel->setValidationLabel('data_abertura', 'Data Abertura');
        $this->CompraRequisicaoOrcamentoModel->setValidationLabel('data_recebimento', 'Data Recebimento Produto');
        $this->CompraRequisicaoOrcamentoModel->setValidationLabel('data_encerramento', 'Data Encerramento Processo');
        $this->CompraRequisicaoOrcamentoModel->setValidationLabel('id_depto', 'Departamento');
        $this->CompraRequisicaoOrcamentoModel->setValidationLabel('id_area', 'Área');
        $this->CompraRequisicaoOrcamentoModel->setValidationLabel('id_setor', 'Setor');
        $this->CompraRequisicaoOrcamentoModel->setValidationLabel('id_requisitante', 'Requisitante');
        $this->CompraRequisicaoOrcamentoModel->setValidationLabel('itens_solicitados', 'Itens Solicitados');
        $this->CompraRequisicaoOrcamentoModel->setValidationLabel('sugestao_fornecedor_preferencial', 'Sugestão de Fornecedor Preferencial');

        if ($this->CompraRequisicaoOrcamentoModel->save($data) == false) {
            exit(json_encode(['erro' => $this->CompraRequisicaoOrcamentoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('compra_requisicao_orcamento_model', 'CompraRequisicaoOrcamentoModel');

        if ($this->CompraRequisicaoOrcamentoModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->CompraRequisicaoOrcamentoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_orcamento()
    {
        $id = $this->input->post('id');

        $this->load->model('compra_orcamento_model', 'CompraOrcamentoModel');

        $data = $this->CompraOrcamentoModel->findOne($id);

        if (empty($data)) {
            exit(json_encode(['erro' => $this->CompraOrcamentoModel->errors()]));
        }

        $data = $this->CompraOrcamentoModel->formatData($data);

        $subtipos = $this->db
            ->select('b.*')
            ->join('compras_subtipos_fornecedores b', 'b.id = a.id_subtipo')
            ->where('a.tipo', $data->tipo)
            ->group_by('b.id')
            ->order_by('b.nome', 'asc')
            ->get('compras_fornecedores_prestadores a')
            ->result_array();
        $subtipos = ['' => 'selecione...'] + array_column($subtipos, 'nome', 'id');

        $fornecedores = $this->db
            ->select('id, nome')
            ->where('tipo', $data->tipo)
            ->where('id_subtipo', $data->id_subtipo)
            ->order_by('nome', 'asc')
            ->get('compras_fornecedores_prestadores')
            ->result_array();
        $idFornecedores = array_column($fornecedores, 'id');
        $fornecedores = array_column($fornecedores, 'nome', 'id');

        $empresasOrcadas = $this->db
            ->select('id_fornecedor')
            ->where('id_orcamento', $id)
            ->get('compras_orcamentos_empresas')
            ->result_array();

        $empresasOrcadas = array_intersect($idFornecedores, array_column($empresasOrcadas, 'id_fornecedor'));

        $output = [
            'orcamento' => $data,
            'subtipos' => form_dropdown('', $subtipos, $data->id_subtipo),
            'empresas_orcadas' => form_multiselect('', $fornecedores, $empresasOrcadas),
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function filtrar_fornecedores()
    {
        $tipo = $this->input->post('tipo');
        $subtipo = $this->input->post('subtipo');
        $fornecedoresOrcados = $this->input->post('fornecedores');
        if (!is_array($fornecedoresOrcados)) {
            $fornecedoresOrcados = [];
        }

        $subtipos = $this->db
            ->select('b.*')
            ->join('compras_subtipos_fornecedores b', 'b.id = a.id_subtipo')
            ->where('a.tipo', $tipo)
            ->group_by('b.id')
            ->order_by('b.nome', 'asc')
            ->get('compras_fornecedores_prestadores a')
            ->result_array();
        $subtipos = ['' => 'selecione...'] + array_column($subtipos, 'nome', 'id');

        $fornecedores = $this->db
            ->select('id, nome')
            ->where('tipo', $tipo)
            ->where('id_subtipo', $subtipo)
            ->order_by('nome', 'asc')
            ->get('compras_fornecedores_prestadores')
            ->result_array();
        $fornecedores = array_column($fornecedores, 'nome', 'id');
        $data = [
            'subtipos' => form_dropdown('', $subtipos, $subtipo),
            'fornecedores_orcados' => form_multiselect('', $fornecedores, $fornecedoresOrcados),
        ];
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_orcamento()
    {
        $post = $this->input->post();
        $empresasOrcadas = $this->input->post('empresas_orcadas');
        if (!is_array($empresasOrcadas)) {
            $empresasOrcadas = [];
        }
        $empresasContratadas = $this->input->post('empresas_contratadas');
        if (!is_array($empresasContratadas)) {
            $empresasContratadas = [];
        }
        unset($post['empresas_orcadas']);
        unset($post['empresas_contratadas']);

        $this->load->library('entities');

        $data = $this->entities->create('CompraOrcamento', $post);

        $this->load->model('compra_orcamento_model', 'CompraOrcamentoModel');

        $this->CompraOrcamentoModel->setValidationLabel('data', 'Data');
        $this->CompraOrcamentoModel->setValidationLabel('tipo', 'Tipo');

        $this->db->trans_begin();

        $this->CompraOrcamentoModel->save($data);

        if ($this->db->trans_status() == false) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => $this->CompraOrcamentoModel->errors()]));
        }

        $this->load->model('compra_orcamento_empresa_model', 'CompraOrcamentoEmpresaModel');

        if (!empty($post['id'])) {
            $idOrcamento = $post['id'];
            $empresasNaoContratadas = $this->CompraOrcamentoEmpresaModel
                ->where('id_orcamento', $idOrcamento)
                ->where_not_in('id_fornecedor', $empresasOrcadas)
                ->findAll();
            $empresasNaoContratadas = array_column($empresasNaoContratadas, 'id') + [0];
            $this->CompraOrcamentoEmpresaModel->delete($empresasNaoContratadas);
        } else {
            $idOrcamento = $this->CompraOrcamentoModel->getInsertID();
        }

        foreach ($empresasOrcadas as $empresa) {
            $dataEmpresa = [
                'id_orcamento' => $idOrcamento,
                'id_fornecedor' => $empresa,
                'empresa_contratada' => (in_array($empresa, $empresasContratadas) ? 1 : 0),
            ];
            $dataEmpresa = $this->entities->create('CompraOrcamentoEmpresa', $dataEmpresa);
            $this->CompraOrcamentoEmpresaModel->save($dataEmpresa);
            if ($this->db->trans_status() == false) {
                $this->db->trans_rollback();
                exit(json_encode(['erro' => $this->CompraOrcamentoEmpresaModel->errors()]));
            }
        }

        $this->db->trans_commit();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_orcamento()
    {
        $this->load->model('compra_orcamento_model', 'CompraOrcamentoModel');

        if ($this->CompraOrcamentoModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->CompraOrcamentoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_empresa()
    {
        $this->load->model('compra_orcamento_empresa_model', 'CompraOrcamentoEmpresaModel');

        $data = $this->CompraOrcamentoEmpresaModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->CompraOrcamentoEmpresaModel->errors()]));
        }

        $data = $this->CompraOrcamentoEmpresaModel->formatData($data);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_empresa()
    {
        $this->load->library('entities');

        $data = $this->entities->create('CompraOrcamentoEmpresa', $this->input->post());

        $this->load->model('compra_orcamento_empresa_model', 'CompraOrcamentoEmpresaModel');

        $this->CompraOrcamentoEmpresaModel->setValidationLabel('preco', 'Preço');
        $this->CompraOrcamentoEmpresaModel->setValidationLabel('frete', 'Frete');
        $this->CompraOrcamentoEmpresaModel->setValidationLabel('desconto', 'Desconto');
        $this->CompraOrcamentoEmpresaModel->setValidationLabel('prazo_entrega', 'Prazo de Entrega');
        $this->CompraOrcamentoEmpresaModel->setValidationLabel('validade_proposta', 'Validade da Proposta');
        $this->CompraOrcamentoEmpresaModel->setValidationLabel('contato', 'Contato');
        $this->CompraOrcamentoEmpresaModel->setValidationLabel('telefone', 'Telefone');
        $this->CompraOrcamentoEmpresaModel->setValidationLabel('email', 'E-mail');

        if ($this->CompraOrcamentoEmpresaModel->save($data) == false) {
            exit(json_encode(['erro' => $this->CompraOrcamentoEmpresaModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function edit_empresa_contratada()
    {
        $id = $this->input->post('id');

        $this->load->model('compra_orcamento_empresa_model', 'CompraOrcamentoEmpresaModel');

        $data = $this->CompraOrcamentoEmpresaModel->findOne($id);

        if (empty($data)) {
            exit(json_encode(['erro' => $this->CompraOrcamentoEmpresaModel->errors()]));
        }

        $empresaContratada = $data->empresa_contratada ? 0 : 1;
        $this->CompraOrcamentoEmpresaModel->update($id, ['empresa_contratada' => $empresaContratada]);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function relatorio(string $id = null, ?bool $isPdf = false)
    {
        $requisicao = $this->db
            ->select('a.*, e.nome AS requisitante', false)
            ->select(["CONCAT_WS('/', b.nome, c.nome, d.nome) AS estrutura"], false)
            ->join('empresa_departamentos b', 'b.id = a.id_depto')
            ->join('empresa_areas c', 'c.id = a.id_area')
            ->join('empresa_setores d', 'd.id = a.id_setor')
            ->join('usuarios e', 'e.id = a.id_requisitante')
            ->where('a.id', $id)
            ->get('compras_requisicoes_orcamentos a')
            ->row();
        if (empty($requisicao)) {
            show_404();
        }

        $orcamentos = $this->db
            ->select('b.*, c.nome AS fornecedor', false)
            ->join('compras_orcamentos_empresas b', 'b.id_orcamento = a.id')
            ->join('compras_fornecedores_prestadores c', 'c.id = b.id_fornecedor')
            ->where('a.id_requisicao', $requisicao->id)
            ->get('compras_orcamentos a')
            ->result();

        $empresa = $this->db
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $data = [
            'empresa' => $empresa,
            'requisicao' => $requisicao,
            'orcamentos' => $orcamentos,
            'is_pdf' => $isPdf === true,
        ];

        if ($isPdf) {
            return $this->load->view('compras/requisicoes_orcamentos_pdf', $data, true);
        }

        $this->load->view('compras/requisicoes_orcamentos_relatorio', $data);
    }

    //--------------------------------------------------------------------

    public function pdf(string $id = null)
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.requisicao thead th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= 'table.requisicao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.requisicao tbody tr th { font-size: 11px; padding: 2px; } ';
        $stylesheet .= 'table.requisicao tbody td { font-size: 12px; padding: 1px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.requisicao tbody td strong { font-weight: bold; } ';

        $stylesheet .= 'table.dados thead th { font-size: 12px; padding: 5px; border-bottom: 2px solid #ddd; } ';
        $stylesheet .= 'table.dados thead tr.active td { background-color: #e5e5e5; }';
        $stylesheet .= 'table.dados tbody td { font-size: 12px; padding: 5px; border-top: 1px solid #ddd; word-wrap: break-word;} ';

        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio($id, true));

        $this->m_pdf->pdf->Output('Requisição compra - ' . $id . '.pdf', 'D');
    }
}
