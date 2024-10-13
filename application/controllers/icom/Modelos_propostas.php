<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Modelos_propostas extends MY_Controller
{
    public function index()
    {
        $empresa = $this->session->userdata('empresa');

        $this->load->model('icom_produto_model', 'IcomProdutoModel');

        $rowProdutos = $this->IcomProdutoModel
            ->where('id_empresa', $empresa)
            ->order_by('nome', 'asc')
            ->findAll();

        $produtos = ['' => 'selecione...'] + array_column($rowProdutos, 'nome', 'id');

        $data = [
            'id_empresa' => $empresa,
            'produtos' => $produtos,
        ];

        $this->load->view('icom/modelos_propostas', $data);
    }

    //--------------------------------------------------------------------

    public function listar()
    {
        $this->load->model('icom_modelo_proposta_model', 'IcomModeloPropostaModel');

        $query = $this->db
            ->select('a.nome AS modelo, b.nome AS produto')
            ->select('a.descricao_abertura, a.descricao_objeto')
            ->select('a.descricao_complemento, a.descricao_condicoes_pagamento, a.id')
            ->join('icom_produtos b', 'b.id = a.id_produto')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get($this->IcomModeloPropostaModel->getTable() . ' a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->modelo,
                $row->produto,
                $row->descricao_abertura,
                $row->descricao_objeto,
                $row->descricao_complemento,
                $row->descricao_condicoes_pagamento,
                '<button class="btn btn-sm btn-info" onclick="editModelo(\'' . $row->id . '\')" title="Editar modelo"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteModelo(\'' . $row->id . '\')" title="Excluir modelo"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editar()
    {
        $this->load->model('icom_modelo_proposta_model', 'IcomModeloPropostaModel');

        $data = $this->IcomModeloPropostaModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomModeloPropostaModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomCliente', $this->input->post());

        $this->load->model('icom_modelo_proposta_model', 'IcomModeloPropostaModel');

        $this->IcomModeloPropostaModel->setValidationLabel('nome', 'Modelo');
        $this->IcomModeloPropostaModel->setValidationLabel('id_produto', 'Produto');
        $this->IcomModeloPropostaModel->setValidationLabel('descricao_abertura', 'Abertura');
        $this->IcomModeloPropostaModel->setValidationLabel('descricao_objeto', 'Objeto');
        $this->IcomModeloPropostaModel->setValidationLabel('descricao_complemento', 'Complemento');
        $this->IcomModeloPropostaModel->setValidationLabel('descricao_condicoes_pagamento', 'Condições de Pagamento');

        $this->IcomModeloPropostaModel->save($data) or exit(json_encode(['erro' => $this->IcomModeloPropostaModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir()
    {
        $this->load->model('icom_modelo_proposta_model', 'IcomModeloPropostaModel');

        $this->IcomModeloPropostaModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomModeloPropostaModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
