<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Subtipos_fornecedores extends MY_Controller
{
    public function index()
    {
        $this->load->view('facilities/subtipos_fornecedores');
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $sql = $this->db
            ->select('nome, id')
            ->get_compiled_select('facilities_subtipos_fornecedores');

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
        $this->load->model('facility_subtipo_fornecedor_model', 'FacilitySubtipoFornecedorModel');
        $data = $this->FacilitySubtipoFornecedorModel->findOne($this->input->post('id'));
        if (empty($data)) {
            exit(json_encode(['erro' => 'Subtipo não encontrado ou excluído recentemente.']));
        }
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');
        $data = $this->entities->create('FacilitySubtipoFornecedor', $this->input->post());

        $this->load->model('facility_subtipo_fornecedor_model', 'FacilitySubtipoFornecedorModel');

        $this->FacilitySubtipoFornecedorModel->setValidationLabel('nome', 'Nome');

        $this->FacilitySubtipoFornecedorModel->save($data) or exit(json_encode(['erro' => $this->FacilitySubtipoFornecedorModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('facility_subtipo_fornecedor_model', 'FacilitySubtipoFornecedorModel');
        
        $this->FacilitySubtipoFornecedorModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->FacilitySubtipoFornecedorModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
