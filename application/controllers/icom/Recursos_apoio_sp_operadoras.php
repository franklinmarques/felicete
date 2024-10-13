<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp_operadoras extends MY_Controller
{
    public function ajax_list()
    {
        $sql = $this->db
            ->select('nome_operadora, link_acesso, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get_compiled_select('icom_sp_operadoras');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome_operadora,
                $row->link_acesso,
                '<button type="button" class="btn btn-info btn-sm" onclick="editOperadora(\'' . $row->id . '\')" title="Editar operadora"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button type="button" class="btn btn-danger btn-sm" onclick="deleteOperadora(\'' . $row->id . '\')" title="Excluir operadora"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('icom_sp_operadora_model', 'IcomSpOperadoraModel');

        $data = $this->IcomSpOperadoraModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpOperadoraModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpOperadora', $this->input->post());

        $this->load->model('icom_sp_operadora_model', 'IcomSpOperadoraModel');

        $this->IcomSpOperadoraModel->setValidationLabel('nome_operadora', 'Operadora/Cliente');
        $this->IcomSpOperadoraModel->setValidationLabel('link_acesso', 'Link de Acesso');

        $this->IcomSpOperadoraModel->save($data) or exit(json_encode(['erro' => $this->IcomSpOperadoraModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('icom_sp_operadora_model', 'IcomSpOperadoraModel');

        $this->IcomSpOperadoraModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpOperadoraModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
