<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Fornecedores_prestadores extends MY_Controller
{
    public function index()
    {
        $this->load->model('compra_fornecedor_prestador_model', 'CompraFornecedorPrestadorModel');
        $vinculos = ['' => 'selecione...'] + $this->CompraFornecedorPrestadorModel::VINCULOS;
        $data = [
            'idEmpresa' => $this->session->userdata('empresa'),
            'status' => ['' => 'Todos'] + $this->CompraFornecedorPrestadorModel::STATUS,
            'tipos' => ['' => 'Todos'] + $this->CompraFornecedorPrestadorModel::TIPOS,
            'subtipos' => $this->getSubtipos(),
            'vinculos' => $vinculos,
        ];
        $this->load->view('compras/fornecedores_prestadores', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $post = $this->input->post();

        $qb = $this->db
            ->select('nome, tipo, id_subtipo, vinculo, pessoa_contato, telefone, email, id')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if (strlen($post['tipo'])) {
            $qb->where('tipo', $post['tipo']);
        }
        if (strlen($post['subtipo'])) {
            $qb->where('id_subtipo', $post['subtipo']);
        }
        if (strlen($post['status'])) {
            $qb->where('status', $post['status']);
        }
        $sql = $qb->get_compiled_select('compras_fornecedores_prestadores');

        $this->load->library('dataTables');
        $rows = $this->datatables->query($sql);

        $this->load->model('compra_fornecedor_prestador_model', 'CompraFornecedorPrestadorModel');

        $data = [];
        $tipos = ['' => 'Todos'] + $this->CompraFornecedorPrestadorModel::TIPOS;
        $tipos[''] = 'Todos';

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('compras_fornecedores_prestadores b', 'b.id_subtipo = a.id');
        if (strlen($post['tipo'])) {
            $qb->where('b.tipo', $post['tipo']);
        }
        if (strlen($post['status'])) {
            $qb->where('b.status', $post['status']);
        }
        $subtipos = $qb
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('compras_subtipos_fornecedores a')
            ->result_array();
        $subtipos = ['' => 'Todos'] + array_column($subtipos, 'nome', 'id');

        $vinculos = $this->CompraFornecedorPrestadorModel::VINCULOS;

        foreach ($rows->data as $row) {
            $data[] = [
                $row->nome,
                $tipos[$row->tipo] ?? null,
                $subtipos[$row->id_subtipo] ?? null,
                $vinculos[$row->vinculo] ?? null,
                $row->pessoa_contato,
                $row->telefone,
                $row->email,
                '<button class="btn btn-sm btn-info" onclick="editFornecedorPrestador(\'' . $row->id . '\')" title="Editar fornecedor(a)/prestador(a)"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteFornecedorPrestador(\'' . $row->id . '\')" title="Excluir fornecedor(a)/prestador(a)"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $rows->subtipo = form_dropdown('busca_subtipo', $subtipos, $post['subtipo'], 'class="form-control input-sm" aria-controls="table" style="width: 250px;"  onchange="reloadTable()"');
        $rows->data = $data;
        echo json_encode($rows);
    }

    //--------------------------------------------------------------------

    private function getSubtipos(): array
    {
        $subtipos = $this->db
            ->order_by('IF(id = 0, nome, NULL) ASC')
            ->order_by('IF(id > 0, nome, NULL) ASC')
            ->get('compras_subtipos_fornecedores')
            ->result_array();

        return ['' => 'selecione...'] + array_column($subtipos, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('compra_fornecedor_prestador_model', 'CompraFornecedorPrestadorModel');

        $data = $this->CompraFornecedorPrestadorModel->findOne($this->input->post('id'));
        if (empty($data)) {
            exit(json_encode(['erro' => $this->CompraFornecedorPrestadorModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');
        $data = $this->entities->create('CompraFornecedorPrestador', $this->input->post());

        $this->load->model('compra_fornecedor_prestador_model', 'CompraFornecedorPrestadorModel');

        $this->CompraFornecedorPrestadorModel->setValidationLabel('nome', 'Nome');
        $this->CompraFornecedorPrestadorModel->setValidationLabel('tipo', 'Tipo');
        $this->CompraFornecedorPrestadorModel->setValidationLabel('id_subtipo', 'Subtipo');
        $this->CompraFornecedorPrestadorModel->setValidationLabel('vinculo', 'Vínculo');
        $this->CompraFornecedorPrestadorModel->setValidationLabel('pessoa_contato', 'Contato');
        $this->CompraFornecedorPrestadorModel->setValidationLabel('telefone', 'Telefone');
        $this->CompraFornecedorPrestadorModel->setValidationLabel('email', 'E-mail');

        $this->CompraFornecedorPrestadorModel->save($data) or exit(json_encode(['erro' => $this->CompraFornecedorPrestadorModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('compra_fornecedor_prestador_model', 'CompraFornecedorPrestadorModel');

        $this->CompraFornecedorPrestadorModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->CompraFornecedorPrestadorModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
