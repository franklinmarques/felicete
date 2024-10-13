<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Atendimento extends MY_Controller
{
    public function index()
    {
        $this->load->view('papd/atendimento');
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $dataInicio = $this->input->post('data_inicio');
        $dataTermino = $this->input->post('data_termino');
        $idPaciente = $this->input->post('paciente');
        $idAtividade = $this->input->post('atividade');
        $idDeficiencia = $this->input->post('deficiencia');

        $this->db->start_cache();
        $this->db
            ->select('b.nome AS paciente, a.data_atendimento, c.nome AS atividade, d.nome AS deficiencia')
            ->select('a.id, a.id_paciente, a.id_atividade, b.id_deficiencia')
            ->join('papd_pacientes b', 'b.id = a.id_paciente')
            ->join('papd_atividades c', 'c.id = a.id_atividade AND c.id_instituicao = b.id_instituicao', 'left')
            ->join('papd_hipoteses_diagnosticas d', 'd.id = b.id_deficiencia AND d.id_instituicao = b.id_instituicao', 'left')
            ->where('a.id_usuario', $this->session->userdata('id'));
        $this->db->stop_cache();
        $sqlFiltro = $this->db->get_compiled_select('papd_atendimentos a');
        if ($dataInicio) {
            $this->db->where('a.data_atendimento >=', strToDate($dataInicio, '00:00:00'));
        }
        if ($dataTermino) {
            $this->db->where('a.data_atendimento <=', strToDate($dataTermino, '23:59:59'));
        }
        if ($idPaciente) {
            $this->db->where('a.id_paciente', $idPaciente);
        }
        if ($idAtividade) {
            $this->db->where('a.id_atividade', $idAtividade);
        }
        if ($idDeficiencia) {
            $this->db->where('b.id_hipotese_diagnostica', $idDeficiencia);
        }
        $sql = $this->db->get_compiled_select('papd_atendimentos a');
        $this->db->flush_cache();

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->paciente,
                datetimeFormat($row->data_atendimento, true),
                $row->atividade,
                $row->deficiencia,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editAtendimento(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteAtendimento(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        $pacientes = $this->db
            ->select('s.id_paciente, s.paciente')
            ->from('(' . $sqlFiltro . ') s', false)
            ->group_by('s.paciente')
            ->order_by('s.paciente', 'asc')
            ->get()
            ->result_array();
        $pacientes = ['' => 'Todos'] + array_filter(array_column($pacientes, 'paciente', 'id_paciente'));
        $output->pacientes = form_dropdown('', $pacientes, $idPaciente);

        $atividades = $this->db
            ->select('s.id_atividade, s.atividade')
            ->from('(' . $sqlFiltro . ') s', false)
            ->group_by('s.atividade')
            ->order_by('s.atividade', 'asc')
            ->get()
            ->result_array();
        $atividades = ['' => 'Todas'] + array_filter(array_column($atividades, 'atividade', 'id_atividade'));
        $output->atividades = form_dropdown('', $atividades, $idAtividade);

        $deficiencias = $this->db
            ->select('s.id_deficiencia, s.deficiencia')
            ->from('(' . $sqlFiltro . ') s', false)
            ->group_by('s.deficiencia')
            ->order_by('s.deficiencia', 'asc')
            ->get()
            ->result_array();
        $deficiencias = ['' => 'Todas'] + array_filter(array_column($deficiencias, 'deficiencia', 'id_deficiencia'));
        $output->deficiencias = form_dropdown('', $deficiencias, $idDeficiencia);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_new(): bool
    {
        $data = [
            'pacientes' => $this->getPacientes(),
            'atividades' => $this->getAtividades(),
        ];
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(): bool
    {
        $this->load->model('papd_atendimento_model', 'PapdAtendimentoModel');
        $data = $this->PapdAtendimentoModel->findOrFail($this->input->post('id'));
        $this->load->helper('time');
        $data->hora_atendimento = timeSimpleFormat($data->data_atendimento);
        $data->data_atendimento = datetimeFormat($data->data_atendimento);
        $data->pacientes = $this->getPacientes($data->id_paciente);
        $data->atividades = $this->getAtividades($data->id_atividade);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    private function getPacientes($id = ''): string
    {
        $this->load->model('papd_paciente_model', 'PapdPacienteModel');
        $pacientes = $this->PapdPacienteModel
            ->select('id, nome')
            ->where('id_instituicao', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->findAll();
        $pacientes = ['' => 'selecione...'] + array_column($pacientes, 'nome', 'id');
        return form_dropdown('', $pacientes, $id);
    }

    //--------------------------------------------------------------------

    private function getAtividades($id = ''): string
    {
        $this->load->model('papd_atividade_model', 'PapdAtividadeModel');
        $atividades = $this->PapdAtividadeModel
            ->select('id, nome')
            ->where('id_instituicao', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->findAll();
        $atividades = ['' => 'selecione...'] + array_column($atividades, 'nome', 'id');
        return form_dropdown('', $atividades, $id);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->model('papd_atendimento_model', 'PapdAtendimentoModel');
        $this->db->trans_start();
        foreach ($this->setData() as $data) {
            $this->PapdAtendimentoModel->insert($data);
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => $this->PapdAtendimentoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->model('papd_atendimento_model', 'PapdAtendimentoModel');
        echo $this->PapdAtendimentoModel->updateOrFail($this->input->post('id'), $this->setData()[0] ?? []);
    }

    //--------------------------------------------------------------------

    private function setData(): array
    {
        $id = array_filter($this->input->post('id'));
        $idPaciente = $this->input->post('id_paciente');
        $idAtividades = $this->input->post('id_atividade');
        $dataAtendimento = $this->input->post('data_atendimento');
        $horaAtendimento = $this->input->post('hora_atendimento');

        $this->load->model('papd_atendimento_model', 'PapdAtendimentoModel');

        $validationData = ['id_paciente' => $idPaciente];
        $this->PapdAtendimentoModel->setValidationLabel('id_paciente', 'Nome Paciente');
        $this->load->library('entities');

        $data = [];
        foreach ($idAtividades as $k => $idAtividade) {
            $validationData['id_atividade_' . $k] = $idAtividade;
            $validationData['data_atendimento_' . $k] = $dataAtendimento[$k] ?? null;
            $validationData['hora_atendimento_' . $k] = $horaAtendimento[$k] ?? null;

            $labelAtendimento = $id ? '' : ' ' . ($k + 1);
            if ($k > 0 and empty($validationData['id_atividade_' . $k]) and empty($validationData['data_atendimento_' . $k]) and empty($validationData['hora_atendimento_' . $k])) {
                $this->PapdAtendimentoModel->setValidationRule('data_atendimento_' . $k, 'valid_date');
                $this->PapdAtendimentoModel->setValidationRule('hora_atendimento_' . $k, 'valid_time_24h');
                $this->PapdAtendimentoModel->setValidationRule('id_atividade_' . $k, 'is_natural_no_zero|max_length[11]');
            } else {
                $this->PapdAtendimentoModel->setValidationRule('data_atendimento_' . $k, 'required|valid_date');
                $this->PapdAtendimentoModel->setValidationRule('hora_atendimento_' . $k, 'required|valid_time_24h');
                $this->PapdAtendimentoModel->setValidationRule('id_atividade_' . $k, 'required|is_natural_no_zero|max_length[11]');
            }
            $this->PapdAtendimentoModel->setValidationLabel('data_atendimento_' . $k, 'Data Atendimento' . $labelAtendimento);
            $this->PapdAtendimentoModel->setValidationLabel('hora_atendimento_' . $k, 'Hora Atendimento' . $labelAtendimento);
            $this->PapdAtendimentoModel->setValidationLabel('id_atividade_' . $k, 'Atividade/Procedimento Atendimento' . $labelAtendimento);

            $row = [
                'id_usuario' => $this->session->userdata('id'),
                'id_paciente' => $idPaciente,
                'id_atividade' => $idAtividade,
                'data_atendimento' => strToDate($dataAtendimento[$k] ?? null, $horaAtendimento[$k] ?? null),
            ];
            if ($k > 0 and empty($row['data_atendimento']) and empty($row['id_atividade'])) {
                continue;
            }
            $data[] = $this->entities->create('PapdAtendimento', $row);
        }

        if ($this->PapdAtendimentoModel->validate($validationData) == false) {
            exit(json_encode(['erro' => $this->PapdAtendimentoModel->errors()]));
        }
        $this->PapdAtendimentoModel->skipValidation();

        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('papd_atendimento_model', 'PapdAtendimentoModel');

        echo $this->PapdAtendimentoModel->deleteOrFail($this->input->post('id'));
    }
}
