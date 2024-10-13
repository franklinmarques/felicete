<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Orcamentos_entregas extends MY_Controller
{
    public function index()
    {
        $empresas = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('facilities_fornecedores_prestadores')
            ->result_array();

        $this->load->model('facility_orcamento_model', 'FacilityOrcamentoModel');
        $this->load->model('facility_orcamento_empresa_model', 'FacilityOrcamentoEmpresaModel');

        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipos' => ['' => 'selecione...'] + $this->FacilityOrcamentoModel::TIPOS,
            'empresas' => array_column($empresas, 'nome', 'id'),
            'status' => ['' => 'selecione...'] + $this->FacilityOrcamentoEmpresaModel::STATUS,
            'iq' => ['' => 'selecione...'] + $this->FacilityOrcamentoEmpresaModel::IQ,
        ];

        $this->load->view('facilities/orcamentos_entregas', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $sql = $this->db
            ->select('a.id, a.data, a.tipo, d.nome AS empresa_orcada')
            ->select(["FORMAT(c.preco, 2, 'de_DE') AS preco"], false)
            ->select('c.empresa_contratada, b.nome AS subtipo')
            ->select('c.status, c.iq, c.observacoes, c.id AS id_empresa_fornecedora')
            ->select(["DATE_FORMAT(a.data, '%d/%m/%Y') AS data_de"], false)
            ->join('facilities_subtipos_fornecedores b', 'b.id = a.id_subtipo', 'left')
            ->join('facilities_orcamentos_empresas c', 'c.id_orcamento = a.id', 'left')
            ->join('facilities_fornecedores_prestadores d', 'd.id = c.id_fornecedor', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->group_by(['a.id', 'd.id'])
            ->get_compiled_select('facilities_orcamentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $this->load->model('facility_orcamento_model', 'FacilityOrcamentoModel');
        $this->load->model('facility_orcamento_empresa_model', 'FacilityOrcamentoEmpresaModel');

        $tipos = $this->FacilityOrcamentoModel::TIPOS;
        $status = $this->FacilityOrcamentoEmpresaModel::STATUS;
        $iq = $this->FacilityOrcamentoEmpresaModel::IQ;

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->data_de,
                $tipos[$row->tipo] ?? null,
                $row->empresa_orcada,
                $row->preco,
                $row->empresa_contratada,
                $status[$row->status] ?? null,
                $iq[$row->iq] ?? null,
                $row->observacoes,
                '<button class="btn btn-sm btn-info" onclick="editOrcamentoEntrega(\'' . $row->id . '\')" title="Editar orçamento/entrega"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteOrcamentoEntrega(\'' . $row->id . '\')" title="Excluir orçamento/entrega"><i class="glyphicon glyphicon-trash"></i></button>',
                $row->id_empresa_fornecedora,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $id = $this->input->post('id');

        $this->load->model('facility_orcamento_model', 'FacilityOrcamentoModel');

        $data = $this->FacilityOrcamentoModel->findOne($id);

        if (empty($data)) {
            exit(json_encode(['erro' => $this->FacilityOrcamentoModel->errors()]));
        }

        $data = $this->FacilityOrcamentoModel->formatData($data);

        $subtipos = $this->db
            ->select('b.*')
            ->join('facilities_subtipos_fornecedores b', 'b.id = a.id_subtipo')
            ->where('a.tipo', $data->tipo)
            ->group_by('b.id')
            ->order_by('b.nome', 'asc')
            ->get('facilities_fornecedores_prestadores a')
            ->result_array();
        $subtipos = ['' => 'selecione...'] + array_column($subtipos, 'nome', 'id');

        $fornecedores = $this->db
            ->select('id, nome')
            ->where('tipo', $data->tipo)
            ->where('id_subtipo', $data->id_subtipo)
            ->order_by('nome', 'asc')
            ->get('facilities_fornecedores_prestadores')
            ->result_array();
        $idFornecedores = array_column($fornecedores, 'id');
        $fornecedores = array_column($fornecedores, 'nome', 'id');

        $empresasOrcadas = $this->db
            ->select('id_fornecedor')
            ->where('id_orcamento', $id)
            ->get('facilities_orcamentos_empresas')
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
            ->join('facilities_subtipos_fornecedores b', 'b.id = a.id_subtipo')
            ->where('a.tipo', $tipo)
            ->group_by('b.id')
            ->order_by('b.nome', 'asc')
            ->get('facilities_fornecedores_prestadores a')
            ->result_array();
        $subtipos = ['' => 'selecione...'] + array_column($subtipos, 'nome', 'id');

        $fornecedores = $this->db
            ->select('id, nome')
            ->where('tipo', $tipo)
            ->where('id_subtipo', $subtipo)
            ->order_by('nome', 'asc')
            ->get('facilities_fornecedores_prestadores')
            ->result_array();
        $fornecedores = array_column($fornecedores, 'nome', 'id');
        $data = [
            'subtipos' => form_dropdown('', $subtipos, $subtipo),
            'fornecedores_orcados' => form_multiselect('', $fornecedores, $fornecedoresOrcados),
        ];
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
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

        $data = $this->entities->create('FacilityOrcamento', $post);

        $this->load->model('facility_orcamento_model', 'FacilityOrcamentoModel');

        $this->FacilityOrcamentoModel->setValidationLabel('data', 'Data');
        $this->FacilityOrcamentoModel->setValidationLabel('tipo', 'Tipo');

        $this->db->trans_begin();

        $this->FacilityOrcamentoModel->save($data);

        if ($this->db->trans_status() == false) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => $this->FacilityOrcamentoModel->errors()]));
        }

        $this->load->model('facility_orcamento_empresa_model', 'FacilityOrcamentoEmpresaModel');

        if (!empty($post['id'])) {
            $idOrcamento = $post['id'];
            $empresasNaoContratadas = $this->FacilityOrcamentoEmpresaModel
                ->where('id_orcamento', $idOrcamento)
                ->where_not_in('id', $empresasOrcadas)
                ->findAll();
            $empresasNaoContratadas = array_column($empresasNaoContratadas, 'id') + [0];
            $this->FacilityOrcamentoEmpresaModel->delete($empresasNaoContratadas);
        } else {
            $this->load->model('facility_orcamento_model', 'FacilityOrcamentoModel');
            $idOrcamento = $this->FacilityOrcamentoModel->getInsertID();
        }

        foreach ($empresasOrcadas as $empresa) {
            $dataEmpresa = [
                'id_orcamento' => $idOrcamento,
                'id_fornecedor' => $empresa,
                'empresa_contratada' => (in_array($empresa, $empresasContratadas) ? 1 : 0),
            ];
            $dataEmpresa = $this->entities->create('FacilityOrcamentoEmpresa', $dataEmpresa);
            $this->FacilityOrcamentoEmpresaModel->save($dataEmpresa);
            if ($this->db->trans_status() == false) {
                $this->db->trans_rollback();
                exit(json_encode(['erro' => $this->FacilityOrcamentoEmpresaModel->errors()]));
            }
        }

        $this->db->trans_commit();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('facility_orcamento_model', 'FacilityOrcamentoModel');
        
        if ($this->FacilityOrcamentoModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->FacilityOrcamentoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_empresa()
    {
        $this->load->model('facility_orcamento_empresa_model', 'FacilityOrcamentoEmpresaModel');

        $data = $this->FacilityOrcamentoEmpresaModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->FacilityOrcamentoEmpresaModel->errors()]));
        }

        $data = $this->FacilityOrcamentoEmpresaModel->formatData($data);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_empresa()
    {
        $this->load->library('entities');

        $data = $this->entities->create('FacilityOrcamentoEmpresa', $this->input->post());

        $this->load->model('facility_orcamento_empresa_model', 'FacilityOrcamentoEmpresaModel');

        $this->FacilityOrcamentoEmpresaModel->setValidationLabel('preco', 'Preço');
        $this->FacilityOrcamentoEmpresaModel->setValidationLabel('frete', 'Frete');
        $this->FacilityOrcamentoEmpresaModel->setValidationLabel('desconto', 'Desconto');
        $this->FacilityOrcamentoEmpresaModel->setValidationLabel('prazo_entrega', 'Prazo de Entrega');
        $this->FacilityOrcamentoEmpresaModel->setValidationLabel('validade_proposta', 'Validade da Proposta');
        $this->FacilityOrcamentoEmpresaModel->setValidationLabel('contato', 'Contato');
        $this->FacilityOrcamentoEmpresaModel->setValidationLabel('telefone', 'Telefone');
        $this->FacilityOrcamentoEmpresaModel->setValidationLabel('email', 'E-mail');

        if ($this->FacilityOrcamentoEmpresaModel->save($data) == false) {
            exit(json_encode(['erro' => $this->FacilityOrcamentoEmpresaModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function edit_empresa_contratada()
    {
        $this->load->model('facility_orcamento_empresa_model', 'FacilityOrcamentoEmpresaModel');
        
        $id = $this->input->post('id');
        $data = $this->FacilityOrcamentoEmpresaModel->findOne($id);

        if (empty($data)) {
            exit(json_encode(['erro' => $this->FacilityOrcamentoEmpresaModel->errors()]));
        }

        $empresaContratada = $data->empresa_contratada ? 0 : 1;
        $this->FacilityOrcamentoEmpresaModel->update($id, ['empresa_contratada' => $empresaContratada]);

        echo json_encode(['status' => true]);
    }
}
