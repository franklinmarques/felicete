<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analises_grupos extends MY_Controller
{
    public function index()
    {
        $data = ['id_empresa' => $this->session->userdata('empresa')];
        $this->load->view('analises_grupos', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $this->load->model('analise_grupo_model', 'AnaliseGrupoModel');

        $query = $this->db
            ->select('nome, data, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get($this->AnaliseGrupoModel->getTable());

        $config = [
            'search' => ['nome', 'descricao'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                dateFormat($row->data),
                '<button class="btn btn-sm btn-info" onclick="editAnaliseGrupo(\'' . $row->id . '\')" title="Editar análise grupos"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAnaliseGrupo(\'' . $row->id . '\')" title="Excluir análise grupos"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(): bool
    {
        $this->load->model('analise_grupo_model', 'AnaliseGrupoModel');
        $data = $this->AnaliseGrupoModel->findOrFail($this->input->post('id'));
        $data->data = dateFormat($data->data);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->model('analise_grupo_model', 'AnaliseGrupoModel');
        echo $this->AnaliseGrupoModel->insertOrFail($this->setData());
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->model('analise_grupo_model', 'AnaliseGrupoModel');
        echo $this->AnaliseGrupoModel->updateOrFail($this->input->post('id'), $this->setData());
    }

    //--------------------------------------------------------------------

    private function setData()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnaliseGrupo', $this->input->post());

        $this->AnaliseGrupoModel->setValidationLabel('nome', 'Nome');
        $this->AnaliseGrupoModel->setValidationLabel('data', 'Data');
        $this->AnaliseGrupoModel->setValidationLabel('descricao', 'Descrição');

        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('analise_grupo_model', 'AnaliseGrupoModel');
        echo $this->AnaliseGrupoModel->deleteOrFail($this->input->post('id'));
    }
}
