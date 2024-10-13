<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp_ead extends MY_Controller
{
    public function ajax_list()
    {
        $sql = $this->db
            ->select('titulo, descricao, id, tipo_arquivo')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get_compiled_select('icom_sp_ead');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->tipo_arquivo == 'P') {
                $acoes = '<button type="button" class="btn btn-sm btn-info" onclick="editEad(\'' . $row->id . '\')" title="Editar EAD"><i class="glyphicon glyphicon-pencil"></i></button>
				          <button type="button" class="btn btn-sm btn-danger" onclick="deleteEad(\'' . $row->id . '\')" title="Excluir EAD"><i class="glyphicon glyphicon-trash"></i></button>
				          <button type="button" class="btn btn-sm btn-info" onclick="visualizarEadPdf(\'' . $row->id . '\')" title="Visualizar PDF"><i class="fa fa-eye"></i> Visualizar</button>';
            } else {
                $acoes = '<button type="button" class="btn btn-sm btn-info" onclick="editEad(\'' . $row->id . '\')" title="Editar EAD"><i class="glyphicon glyphicon-pencil"></i></button>
				          <button type="button" class="btn btn-sm btn-danger" onclick="deleteEad(\'' . $row->id . '\')" title="Excluir EAD"><i class="glyphicon glyphicon-trash"></i></button>
				          <button type="button" class="btn btn-sm btn-info" onclick="visualizarEadVideo(\'' . $row->id . '\')" title="Visualizar vídeo"><i class="fa fa-eye"></i> Visualizar</button>';
            }

            $data[] = [
                $row->titulo,
                $row->descricao,
                $acoes,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('icom_sp_ead_model', 'IcomSpEadModel');

        $data = $this->IcomSpEadModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpEadModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpEad', $this->input->post());

        $this->load->model('icom_sp_ead_model', 'IcomSpEadModel');

        if ($data->tipo_arquivo == 'P') {
            $this->IcomSpEadModel->setValidationRule('arquivo_pdf', 'required|max_length[255]');
        } elseif ($data->tipo_arquivo == 'V') {
            $this->IcomSpEadModel->setValidationRule('arquivo_video', 'required|max_length[255]');
        }
        $this->IcomSpEadModel->setValidationLabel('titulo', 'Título');
        $this->IcomSpEadModel->setValidationLabel('descricao', 'Descrição');
        $this->IcomSpEadModel->setValidationLabel('tipo_arquivo', 'Tipo Arquivo');
        $this->IcomSpEadModel->setValidationLabel('arquivo_pdf', 'Arquivo PDF');
        $this->IcomSpEadModel->setValidationLabel('arquivo_video', 'Arquivo Vídeo');

        $this->IcomSpEadModel->save($data) or exit(json_encode(['erro' => $this->IcomSpEadModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('icom_sp_ead_model', 'IcomSpEadModel');

        $this->IcomSpEadModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpEadModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function visualizar_pdf()
    {
        $this->load->model('icom_sp_ead_model', 'IcomSpEadModel');

        $data = $this->IcomSpEadModel
            ->select('titulo, arquivo_pdf')
            ->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpEadModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function visualizar_video()
    {
        $this->load->model('icom_sp_ead_model', 'IcomSpEadModel');

        $data = $this->IcomSpEadModel
            ->select('titulo, arquivo_video')
            ->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpEadModel->errors()]));
        }

        echo json_encode($data);
    }
}
