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
            ->get('compras_fornecedores_prestadores')
            ->result_array();

        $this->load->model('compra_orcamento_model', 'CompraOrcamentoModel');
        $this->load->model('compra_orcamento_empresa_model', 'CompraOrcamentoEmpresaModel');

        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipos' => ['' => 'selecione...'] + $this->CompraOrcamentoModel::TIPOS,
            'empresas' => array_column($empresas, 'nome', 'id'),
            'status' => ['' => 'selecione...'] + $this->CompraOrcamentoEmpresaModel::STATUS,
            'iq' => ['' => 'selecione...'] + $this->CompraOrcamentoEmpresaModel::IQ,
        ];

        $this->load->view('compras/orcamentos_entregas', $data);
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
            ->join('compras_subtipos_fornecedores b', 'b.id = a.id_subtipo', 'left')
            ->join('compras_orcamentos_empresas c', 'c.id_orcamento = a.id', 'left')
            ->join('compras_fornecedores_prestadores d', 'd.id = c.id_fornecedor', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->group_by(['a.id', 'd.id'])
            ->get_compiled_select('compras_orcamentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $this->load->model('compra_orcamento_model', 'CompraOrcamentoModel');
        $this->load->model('compra_orcamento_empresa_model', 'CompraOrcamentoEmpresaModel');

        $tipos = $this->CompraOrcamentoModel::TIPOS;
        $status = $this->CompraOrcamentoEmpresaModel::STATUS;
        $iq = $this->CompraOrcamentoEmpresaModel::IQ;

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
                ->where_not_in('id', $empresasOrcadas)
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

    public function ajax_delete()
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
}
