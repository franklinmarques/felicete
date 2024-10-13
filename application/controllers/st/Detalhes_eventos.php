<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Detalhes_eventos extends MY_Controller
{
    public function index()
    {
        $this->load->view('st/detalhes_eventos', ['id_empresa' => $this->session->userdata('empresa')]);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $this->load->model('st_detalhe_evento_model', 'StDetalheEventoModel');

        $sql = $this->db
            ->select('codigo, nome, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get_compiled_select($this->StDetalheEventoModel->getTable());

        $this->load->library('dataTables', ['search' => ['codigo', 'nome']]);
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->codigo,
                $row->nome,
                '<button class="btn btn-sm btn-info" onclick="editEvento(\'' . $row->id . '\')" title="Editar evento"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteEvento(\'' . $row->id . '\')" title="Excluir evento"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(): bool
    {
        $this->load->model('st_detalhe_evento_model', 'StDetalheEventoModel');
        $data = $this->StDetalheEventoModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->model('st_detalhe_evento_model', 'StDetalheEventoModel');
        echo $this->StDetalheEventoModel->insertOrFail($this->setData());
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->model('st_detalhe_evento_model', 'StDetalheEventoModel');
        echo $this->StDetalheEventoModel->updateOrFail($this->input->post('id'), $this->setData());
    }

    //--------------------------------------------------------------------

    private function setData()
    {
        $this->load->library('entities');
        $data = $this->entities->create('StDetalheEvento', $this->input->post());
        $this->load->model('st_detalhe_evento_model', 'StDetalheEventoModel');
        $this->StDetalheEventoModel->setValidationLabel('codigo', 'Código Evento');
        $this->StDetalheEventoModel->setValidationLabel('nome', 'Nome Evento');
        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('st_detalhe_evento_model', 'StDetalheEventoModel');
        echo $this->StDetalheEventoModel->deleteOrFail($this->input->post('id'));
    }
}
