<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Insumos extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!in_array($this->session->userdata('nivel'), [
            0,
            NIVEL_ACESSO_COLABORADOR_CLT,
            NIVEL_ACESSO_PRESIDENTE,
            NIVEL_ACESSO_GERENTE,
            NIVEL_ACESSO_COORDENADOR,
            NIVEL_ACESSO_SUPERVISOR,
        ])) {
            redirect(site_url('home'));
        }
    }

    //--------------------------------------------------------------------

    public function index()
    {
        $this->load->view('ei/insumos', ['id_empresa' => $this->session->userdata('empresa')]);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $this->load->model('ei_insumo_model', 'EiInsumoModel');
        $sql = $this->db
            ->select('nome, tipo, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get_compiled_select($this->EiInsumoModel->getTable());

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->tipo,
                '<button class="btn btn-sm btn-info" onclick="editInsumo(\'' . $row->id . '\')" title="Editar insumo"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteInsumo(\'' . $row->id . '\')" title="Excluir insumo"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('ei_insumo_model', 'EiInsumoModel');
        $data = $this->EiInsumoModel->findOne($this->input->post('id'));
        if (empty($data)) {
            exit(json_encode(['erro' => $this->EiInsumoModel->errors()]));
        }
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->library('entities');
        $data = $this->entities->create('AnaliseEfeAmbiente', $this->input->post());
        $this->load->model('ei_insumo_model', 'EiInsumoModel');
        $this->EiInsumoModel->setValidationLabel('nome', 'Nome');
        $this->EiInsumoModel->setValidationLabel('tipo', 'Tipo');
        if ($this->EiInsumoModel->insert($data) == false) {
            exit(json_encode(['erro' => $this->EiInsumoModel->errors()]));
        }
        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->library('entities');
        $data = $this->entities->create('AnaliseEfeAmbiente', $this->input->post());
        $this->load->model('ei_insumo_model', 'EiInsumoModel');
        $this->EiInsumoModel->setValidationLabel('nome', 'Nome');
        $this->EiInsumoModel->setValidationLabel('tipo', 'Tipo');
        if ($this->EiInsumoModel->update($this->input->post('id'), $data) == false) {
            exit(json_encode(['erro' => $this->EiInsumoModel->errors()]));
        }
        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('ei_insumo_model', 'EiInsumoModel');
        if ($this->EiInsumoModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->EiInsumoModel->errors()]));
        }
        echo json_encode(['status' => true]);
    }
}
