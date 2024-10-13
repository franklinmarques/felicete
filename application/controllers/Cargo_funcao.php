<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cargo_funcao extends MY_Controller
{
    public function index()
    {
        $this->load->view('cargo_funcao');
    }

    //--------------------------------------------------------------------

    public function listar()
    {
        $query = $this->db
            ->select('a.nome AS nome_cargo, a.familia_cbo, a.id AS id_cargo')
            ->select('b.nome AS nome_funcao, b.ocupacao_cbo, b.id AS id_funcao')
            ->join('empresa_funcoes b', 'b.id_cargo = a.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->get('empresa_cargos a');

        $config = [
            'search' => ['nome_cargo', 'nome_funcao'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->id_funcao) {
                $btnFuncao = '<button class="btn btn-sm btn-info" onclick="editFuncao(\'' . $row->id_funcao . '\', \'' . $row->nome_cargo . '\')" title="Editar função"><i class="glyphicon glyphicon-pencil"></i></button>
                              <button class="btn btn-sm btn-danger" onclick="deleteFuncao(\'' . $row->id_funcao . '\')" title="Excluir função"><i class="glyphicon glyphicon-trash"></i></button>';
            } else {
                $btnFuncao = '<button class="btn btn-sm btn-info disabled" title="Editar função"><i class="glyphicon glyphicon-pencil"></i></button>
                              <button class="btn btn-sm btn-danger disabled" title="Excluir função"><i class="glyphicon glyphicon-trash"></i></button>';
            }

            $data[] = [
                $row->nome_cargo,
                $row->familia_cbo,
                '<button class="btn btn-sm btn-info" onclick="editCargo(\'' . $row->id_cargo . '\')" title="Editar cargo"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteCargo(\'' . $row->id_cargo . '\')" title="Excluir cargo"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="addFuncao(\'' . $row->id_cargo . '\', \'' . $row->nome_cargo . '\')" title="Adicionar Função"><i class="glyphicon glyphicon-plus"></i> Função</button>',
                implode(' - ', [$row->id_funcao, $row->nome_funcao]),
                $row->ocupacao_cbo,
                $btnFuncao,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editar_cargo()
    {
        $this->load->model('empresa_cargo_model', 'EmpresaCargoModel');

        $data = $this->EmpresaCargoModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->EmpresaCargoModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_funcao()
    {
        $this->load->model('empresa_funcao_model', 'EmpresaFuncaoModel');

        $data = $this->EmpresaFuncaoModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->EmpresaFuncaoModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_cargo()
    {
        $this->load->library('entities');

        $data = $this->entities->create('EmpresaCargo', $this->input->post());

        $this->load->model('empresa_cargo_model', 'EmpresaCargoModel');

        $this->EmpresaCargoModel->setValidationLabel('nome', 'Cargo');
        $this->EmpresaCargoModel->setValidationLabel('familia_cbo', 'Família CBO');

        $this->EmpresaCargoModel->save($data) or exit(json_encode(['erro' => $this->EmpresaCargoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar_funcao()
    {
        $this->load->library('entities');

        $data = $this->entities->create('EmpresaFuncao', $this->input->post());

        $this->load->model('empresa_funcao_model', 'EmpresaFuncaoModel');

        $this->EmpresaFuncaoModel->setValidationRule('nome_cargo', 'required|max_length[255]');

        $this->EmpresaFuncaoModel->setValidationLabel('nome_cargo', 'Cargo');
        $this->EmpresaFuncaoModel->setValidationLabel('nome', 'Função');
        $this->EmpresaFuncaoModel->setValidationLabel('ocupacao_cbo', 'CBO - Ocupação');

        $this->EmpresaFuncaoModel->validate($data) or exit(json_encode(['erro' => $this->EmpresaFuncaoModel->errors()]));

        unset($data->nome_cargo);

        $this->EmpresaFuncaoModel->skipValidation();

        $this->EmpresaFuncaoModel->save($data) or exit(json_encode(['erro' => $this->EmpresaFuncaoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_cargo()
    {
        $this->load->model('empresa_cargo_model', 'EmpresaCargoModel');

        $this->EmpresaCargoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->EmpresaCargoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_funcao()
    {
        $this->load->model('empresa_funcao_model', 'EmpresaFuncaoModel');

        $this->EmpresaFuncaoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->EmpresaFuncaoModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
