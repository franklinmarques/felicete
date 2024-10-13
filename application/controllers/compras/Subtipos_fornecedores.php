<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Subtipos_fornecedores extends MY_Controller
{
    public function index()
    {
        $this->load->view('compras/subtipos_fornecedores');
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $sql = $this->db
            ->select('nome, id')
            ->get_compiled_select('compras_subtipos_fornecedores');

        $this->load->library('dataTables', ['search' => ['nome']]);
        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                '<button class="btn btn-sm btn-info" onclick="editSubtipo(\'' . $row->id . '\')" title="Editar tipo de fornecedor"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteSubtipo(\'' . $row->id . '\')" title="Excluir tipo de fornecedor"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('compra_subtipo_fornecedor_model', 'CompraSubtipoFornecedorModel');
        $data = $this->CompraSubtipoFornecedorModel->findOne($this->input->post('id'));
        if (empty($data)) {
            exit(json_encode(['erro' => 'Subtipo não encontrado ou excluído recentemente.']));
        }
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');
        $data = $this->entities->create('CompraSubtipoFornecedor', $this->input->post());

        $this->load->model('compra_subtipo_fornecedor_model', 'CompraSubtipoFornecedorModel');

        $this->CompraSubtipoFornecedorModel->setValidationLabel('nome', 'Nome');

        $this->CompraSubtipoFornecedorModel->save($data) or exit(json_encode(['erro' => $this->CompraSubtipoFornecedorModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('compra_subtipo_fornecedor_model', 'CompraSubtipoFornecedorModel');

        $this->CompraSubtipoFornecedorModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->CompraSubtipoFornecedorModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
