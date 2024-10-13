<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Estruturas extends MY_Controller
{
    public function index()
    {
        $this->departamentos();
    }

    //--------------------------------------------------------------------

    public function departamentos()
    {
        $data = $this->input->get();
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['indice'] = 0;

        $this->load->view('estruturas', $data);
    }

    //--------------------------------------------------------------------

    public function areas()
    {
        $data = $this->input->get();
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['indice'] = 1;

        $this->load->view('estruturas', $data);
    }

    //--------------------------------------------------------------------

    public function setores()
    {
        $data = $this->input->get();
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['indice'] = 2;

        $this->load->view('estruturas', $data);
    }

    //--------------------------------------------------------------------

    public function listar_departamentos()
    {
        $query = $this->db
            ->select('nome, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('empresa_departamentos');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                '<button class="btn btn-sm btn-info" onclick="editDepto(\'' . $row->id . '\')" title="Editar departamento"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteDepto(\'' . $row->id . '\')" title="Excluir departamento"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="nextArea(\'' . $row->id . '\', \'' . $row->nome . '\')" title="Áreas"><i class="glyphicon glyphicon-list"></i> Áreas</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_areas()
    {
        $idDepartamento = $this->input->post('id_depto');

        $qb = $this->db
            ->select('a.nome AS nome_departamento, b.nome AS nome_area, b.id AS id_area')
            ->join('empresa_areas b', 'b.id_departamento = a.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if ($idDepartamento) {
            $qb->where('a.id', $idDepartamento);
        }
        $query = $qb->get('empresa_departamentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->id_area) {
                $btn = '<button class="btn btn-sm btn-info" onclick="editArea(\'' . $row->id_area . '\', \'' . $row->nome_departamento . '\')" title="Editar área"><i class="glyphicon glyphicon-pencil"></i></button>
                        <button class="btn btn-sm btn-danger" onclick="deleteArea(\'' . $row->id_area . '\')" title="Excluir área"><i class="glyphicon glyphicon-trash"></i></button>
                        <button class="btn btn-sm btn-primary" onclick="nextSetor(\'' . $row->id_area . '\', \'' . $row->nome_area . '\')" title="Setores"><i class="glyphicon glyphicon-list"></i> Setores</button>';
            } else {
                $btn = '<button class="btn btn-sm btn-info disabled" title="Editar área"><i class="glyphicon glyphicon-pencil"></i></button>
                        <button class="btn btn-sm btn-danger disabled" title="Excluir área"><i class="glyphicon glyphicon-trash"></i></button>
                        <button class="btn btn-sm btn-primary disabled" title="Setores"><i class="glyphicon glyphicon-list"></i> Setores</button>';
            }

            $data[] = [
                $row->nome_departamento,
                $row->nome_area,
                $btn,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_setores()
    {
        $idDepartamento = $this->input->post('id_depto');
        $idArea = $this->input->post('id_area');

        $qb = $this->db
            ->select('a.nome AS nome_departamento, b.nome AS nome_area, c.nome AS nome_setor, c.id AS id_setor')
            ->join('empresa_areas b', 'b.id_departamento = a.id')
            ->join('empresa_setores c', 'c.id_area = b.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if ($idDepartamento) {
            $qb->where('a.id', $idDepartamento);
        }
        if ($idArea) {
            $qb->where('b.id', $idArea);
        }
        $query = $qb->get('empresa_departamentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->id_setor) {
                $btn = '<button class="btn btn-sm btn-info" onclick="editSetor(\'' . $row->id_setor . '\', \'' . $row->nome_departamento . '\',\'' . $row->nome_area . '\')" title="Editar setor"><i class="glyphicon glyphicon-pencil"></i></button>
                        <button class="btn btn-sm btn-danger" onclick="deleteSetor(\'' . $row->id_setor . '\')" title="Excluir setor"><i class="glyphicon glyphicon-trash"></i></button>';
            } else {
                $btn = '<button class="btn btn-sm btn-info disabled" title="Editar setor"><i class="glyphicon glyphicon-pencil"></i></button>
                        <button class="btn btn-sm btn-danger disabled" title="Excluir setor"><i class="glyphicon glyphicon-trash"></i></button>';
            }

            $data[] = [
                $row->nome_departamento,
                $row->nome_area,
                $row->nome_setor,
                $btn,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editar_departamento()
    {
        $this->load->model('empresa_departamento_model', 'EmpresaDepartamentoModel');

        $data = $this->EmpresaDepartamentoModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->EmpresaDepartamentoModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_area()
    {
        $this->load->model('empresa_area_model', 'EmpresaAreaModel');

        $data = $this->EmpresaAreaModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->EmpresaAreaModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_setor()
    {
        $this->load->model('empresa_setor_model', 'EmpresaSetorModel');

        $data = $this->EmpresaSetorModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->EmpresaSetorModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_departamento()
    {
        $this->load->library('entities');

        $data = $this->entities->create('EmpresaDepartamento', $this->input->post());

        $this->load->model('empresa_departamento_model', 'EmpresaDepartamentoModel');

        $this->EmpresaDepartamentoModel->setValidationLabel('nome', 'Depto.');

        $this->EmpresaDepartamentoModel->save($data) or
        exit(json_encode(['erro' => $this->EmpresaDepartamentoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar_area()
    {
        $this->load->library('entities');

        $data = $this->entities->create('EmpresaArea', $this->input->post());

        $this->load->model('empresa_area_model', 'EmpresaAreaModel');

        $this->EmpresaAreaModel->setValidationRule('nome_depto', 'required|max_length[255]');

        $this->EmpresaAreaModel->setValidationLabel('nome_depto', 'Depto.');
        $this->EmpresaAreaModel->setValidationLabel('nome', 'Área');

        $this->EmpresaAreaModel->validate($data) or
        exit(json_encode(['erro' => $this->EmpresaAreaModel->errors()]));

        unset($data->nome_depto);

        $this->EmpresaAreaModel->skipValidation();

        $this->EmpresaAreaModel->save($data) or
        exit(json_encode(['erro' => $this->EmpresaAreaModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar_setor()
    {
        $this->load->library('entities');

        $data = $this->entities->create('EmpresaSetor', $this->input->post());

        $this->load->model('empresa_setor_model', 'EmpresaSetorModel');

        $this->EmpresaSetorModel->setValidationRule('nome_depto', 'required|max_length[255]');
        $this->EmpresaSetorModel->setValidationRule('nome_area', 'required|max_length[255]');

        $this->EmpresaSetorModel->setValidationLabel('nome_depto', 'Depto.');
        $this->EmpresaSetorModel->setValidationLabel('nome_area', 'Área');
        $this->EmpresaSetorModel->setValidationLabel('nome', 'Setor');
        $this->EmpresaSetorModel->setValidationLabel('cnpj', 'CNPJ');

        $this->EmpresaSetorModel->validate($data) or
        exit(json_encode(['erro' => $this->EmpresaSetorModel->errors()]));

        unset($data->nome_depto, $data->nome_area);

        $this->EmpresaSetorModel->skipValidation();

        $this->EmpresaSetorModel->save($data) or
        exit(json_encode(['erro' => $this->EmpresaSetorModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_departamento()
    {
        $this->load->model('empresa_departamento_model', 'EmpresaDepartamentoModel');

        $this->EmpresaDepartamentoModel->delete($this->input->post('id')) or
        exit(json_encode(['erro' => $this->EmpresaDepartamentoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_area()
    {
        $this->load->model('empresa_area_model', 'EmpresaAreaModel');

        $this->EmpresaAreaModel->delete($this->input->post('id')) or
        exit(json_encode(['erro' => $this->EmpresaAreaModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_setor()
    {
        $this->load->model('empresa_setor_model', 'EmpresaSetorModel');

        $this->EmpresaSetorModel->delete($this->input->post('id')) or
        exit(json_encode(['erro' => $this->EmpresaSetorModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
