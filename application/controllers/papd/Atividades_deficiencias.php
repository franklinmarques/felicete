<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Atividades_deficiencias extends MY_Controller
{
    public function index()
    {
        $this->load->view('papd/atividades_deficiencias');
    }

    //--------------------------------------------------------------------

    public function ajax_list_atividades()
    {
        $sql = $this->db
            ->select('id, nome, valor')
            ->where('id_instituicao', $this->session->userdata('empresa'))
            ->get_compiled_select('papd_atividades');

        $this->load->library('dataTables', ['search' => ['nome', 'valor']]);

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                priceFormat($row->valor),
                '<button class="btn btn-xs btn-danger" title="Excluir" onclick="deleteAtividade(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
                $row->id,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_deficiencias()
    {
        $sql = $this->db
            ->select('id, nome')
            ->where('id_instituicao', $this->session->userdata('empresa'))
            ->get_compiled_select('papd_hipoteses_diagnosticas');

        $this->load->library('dataTables', ['search' => ['nome']]);

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                '<button class="btn btn-xs btn-danger" title="Excluir" onclick="deleteDeficiencia(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
                $row->id,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_deficiencia(): bool
    {
        $this->load->model('papd_hipotese_diagnostica_model', 'PapdHipoteseDiagnosticaModel');
        $data = $this->PapdHipoteseDiagnosticaModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_atividade(): bool
    {
        $this->load->model('papd_atividade_model', 'PapdAtividadeModel');
        $data = $this->PapdAtividadeModel->findOrFail($this->input->post('id'));
        $data->valor = priceFormat($data->valor);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add_deficiencia()
    {
        $this->load->model('papd_hipotese_diagnostica_model', 'PapdHipoteseDiagnosticaModel');
        echo $this->PapdHipoteseDiagnosticaModel->insertOrFail($this->setDataDeficiencia());
    }

    //--------------------------------------------------------------------

    public function ajax_update_deficiencia()
    {
        $this->load->model('papd_hipotese_diagnostica_model', 'PapdHipoteseDiagnosticaModel');
        echo $this->PapdHipoteseDiagnosticaModel->updateOrFail($this->input->post('id'), $this->setDataDeficiencia());
    }

    //--------------------------------------------------------------------

    private function setDataDeficiencia()
    {
        $this->PapdHipoteseDiagnosticaModel->setValidationLabel('nome', 'Hipótese Diagnóstica');
        $this->load->library('entities');
        $post = [
            'nome' => $this->input->post('nome'),
            'id_instituicao' => $this->session->userdata('empresa'),
        ];
        return $this->entities->create('PapdHipoteseDiagnostica', $post);
    }

    //--------------------------------------------------------------------

    public function ajax_add_atividade()
    {
        $this->load->model('papd_atividade_model', 'PapdAtividadeModel');
        echo $this->PapdAtividadeModel->insertOrFail($this->setDataAtividade());
    }

    //--------------------------------------------------------------------

    public function ajax_update_atividade()
    {
        $this->load->model('papd_atividade_model', 'PapdAtividadeModel');
        echo $this->PapdAtividadeModel->updateOrFail($this->input->post('id'), $this->setDataAtividade());
    }

    //--------------------------------------------------------------------

    private function setDataAtividade()
    {
        $this->PapdAtividadeModel->setValidationLabel('nome', 'Atividade de Atendimento');
        $this->PapdAtividadeModel->setValidationLabel('valor', 'Valor de Atendimento');
        $this->load->library('entities');
        $post = [
            'nome' => $this->input->post('nome'),
            'valor' => $this->input->post('valor'),
            'id_instituicao' => $this->session->userdata('empresa'),
        ];
        return $this->entities->create('PapdAtividade', $post);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_deficiencia()
    {
        $this->load->model('papd_hipotese_diagnostica_model', 'PapdHipoteseDiagnosticaModel');
        echo $this->PapdHipoteseDiagnosticaModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_atividade()
    {
        $this->load->model('papd_atividade_model', 'PapdAtividadeModel');
        echo $this->PapdAtividadeModel->deleteOrFail($this->input->post('id'));
    }
}
