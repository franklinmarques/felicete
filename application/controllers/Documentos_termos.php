<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Documentos_termos extends MY_Controller
{
    public function index()
    {
        $this->load->model('documento_termo_model', 'DocumentoTermoModel');
        $data = ['tipos' => ['' => 'selecione...'] + $this->DocumentoTermoModel::TIPOS];
        $this->load->view('documentos_termos', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $sql = $this->db
            ->select('nome, tipo, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get_compiled_select('documentos_termos');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $this->load->model('documento_termo_model', 'DocumentoTermoModel');

        $data = [];
        $tipos = $this->DocumentoTermoModel::TIPOS;
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $tipos[$row->tipo] ?? null,
                '<button class="btn btn-sm btn-info" onclick="editDocumento(\'' . $row->id . '\')" title="Editar"><i class="fa fa-pencil"></i> Editar</button>
                 <button class="btn btn-sm btn-info" onclick="visualizarDocumento(\'' . $row->id . '\')" title="Visualizar"><i class="fa fa-eye"></i> Visualizar</button>
                 <button class="btn btn-sm btn-info" onclick="downloadDocumento(\'' . $row->id . '\')" title="Download"><i class="fa fa-download"></i> Download</button>
                 <button class="btn btn-sm btn-danger" onclick="deleteDocumento(\'' . $row->id . '\')" title="Excluir"><i class="fa fa-trash"></i> Excluir</button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_show(): bool
    {
        $this->load->model('documento_termo_model', 'DocumentoTermoModel');
        $data = $this->DocumentoTermoModel
            ->select('nome, arquivo')
            ->findOrFail($this->input->post('id'));
        $path = $this->DocumentoTermoModel->getUploadConfig();
        $data->arquivo = base_url($path['arquivo']['upload_path'] . $data->arquivo);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(): bool
    {
        $this->load->model('documento_termo_model', 'DocumentoTermoModel');
        $data = $this->DocumentoTermoModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->setData();
        $oldData = $this->DocumentoTermoModel
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('tipo', $this->input->post('tipo'))
            ->first();
        if ($oldData) {
            exit(json_encode(['erro' => 'O tipo de termo escolhido já foi cadastrado.']));
        }
        echo $this->DocumentoTermoModel->insertOrFail($data);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->setData();
        $oldData = $this->DocumentoTermoModel
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('tipo', $this->input->post('tipo'))
            ->where('id !=', $this->input->post('id'))
            ->first();
        if ($oldData) {
            exit(json_encode(['erro' => 'O tipo de termo escolhido já foi cadastrado em outro registro.']));
        }
        echo $this->DocumentoTermoModel->updateOrFail($this->input->post('id'), $data);
    }

    //--------------------------------------------------------------------

    private function setData()
    {
        $this->load->library('entities');
        $data = $this->entities->create('DocumentoTermo', $this->input->post());

        $this->load->model('documento_termo_model', 'DocumentoTermoModel');

        $this->DocumentoTermoModel->setValidationLabel('nome', 'Nome');
        $this->DocumentoTermoModel->setValidationLabel('tipo', 'Tipo');
        $this->DocumentoTermoModel->setValidationLabel('arquivo', 'Arquivo');
        if ($this->DocumentoTermoModel->validate($data) == false) {
            $this->failValidationError($this->DocumentoTermoModel->errors());
        }
        $this->DocumentoTermoModel->skipValidation();
        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('documento_termo_model', 'DocumentoTermoModel');
        echo $this->DocumentoTermoModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function download(): bool
    {
        $this->load->model('documento_termo_model', 'DocumentoTermoModel');
        $data = $this->DocumentoTermoModel->findOrFail($this->input->post('id'));
        $path = $this->DocumentoTermoModel->getUploadConfig();
        $arquivo = $path['arquivo']['upload_path'] . $data->arquivo;

        if (!file_exists($arquivo)) {
            return false;
        }

        $this->load->helper('download');
        $data = file_get_contents($arquivo);
        force_download($arquivo, $data);
        return true;
    }
}
