<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Mif extends MY_Controller
{
    public function index()
    {
        $this->load->model('papd_paciente_model', 'PapdPacienteModel');
        $pacientes = $this->PapdPacienteModel->findAll();
        $data = [
            'idPaciente' => null,
            'nomePaciente' => null,
            'pacientes' => ['' => 'selecione'] + array_column($pacientes, 'nome', 'id'),
        ];
        $this->load->view('papd/mif', $data);
    }

    //--------------------------------------------------------------------

    public function gerenciar($idPaciente)
    {
        $this->load->model('papd_paciente_model', 'PapdPacienteModel');
        $paciente = $this->PapdPacienteModel->findOne($idPaciente);
        if (empty($paciente)) {
            redirect(site_url('papd/pacientes'));
        }

        $data = [
            'idPaciente' => $paciente->id,
            'nomePaciente' => ' - ' . $paciente->nome,
            'pacientes' => null,
        ];
        $this->load->view('papd/mif', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $idPaciente = $this->input->post('id_paciente');

        $qb = $this->db
            ->select('a.data_avaliacao, a.avaliador, a.mif, a.observacoes, a.id')
            ->join('papd_pacientes b', 'b.id = a.id_paciente')
            ->where('b.id_empresa', $this->session->userdata('empresa'));
        if ($idPaciente) {
            $qb->where('a.id_paciente', $idPaciente);
        }
        $sql = $qb->get_compiled_select('papd_mif a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                dateFormat($row->data_avaliacao),
                $row->avaliador,
                $row->mif,
                $row->observacoes,
                '<button class="btn btn-sm btn-info" onclick="editMif(\'' . $row->id . '\')" title="Editar MIF"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteMif(\'' . $row->id . '\')" title="Excluir MIF"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" disabled onclick="imprimir(\'' . $row->id . '\')" title="Gerenciar avaliação MIF"><i class="glyphicon glyphicon-print"></i> Imprimir</button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(): bool
    {
        $this->load->model('papd_mif_model', 'PapdMifModel');
        $data = $this->PapdMifModel->findOne($this->input->post('id'));
        if (empty($data)) {
            $keys = $this->db->list_fields($this->PapdMifModel->getTable());
            $values = array_pad([], count($keys), null);
            return $this->respond(array_combine($keys, $values));
        }
        $data->data_avaliacao = dateFormat($data->data_avaliacao);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->model('papd_mif_model', 'PapdMifModel');
        echo $this->PapdMifModel->insertOrFail($this->setData());
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->model('papd_mif_model', 'PapdMifModel');
        echo $this->PapdMifModel->updateOrFail($this->input->post('id'), $this->setData());
    }

    //--------------------------------------------------------------------

    private function setData()
    {
        $this->load->library('entities');
        $data = $this->entities->create('PapdMif', $this->input->post());
        $this->PapdMifModel->setValidationLabel('data_avaliacao', 'Data de Avaliação');
        $this->PapdMifModel->setValidationLabel('avaliador', 'Avaliador');
        $this->PapdMifModel->setValidationLabel('observacoes', 'Observações');
        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('papd_mif_model', 'PapdMifModel');
        echo $this->PapdMifModel->deleteOrFail($this->input->post('id'));
    }
}
