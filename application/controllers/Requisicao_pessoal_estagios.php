<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Requisicao_pessoal_estagios extends MY_Controller
{
    public function index()
    {
        $data = ['id_empresa' => $this->session->userdata('empresa')];

        $this->load->view('requisicao_pessoal_estagios', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $query = $this->db
            ->select('nome, destino_email, email_responsavel, mensagem, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('requisicoes_pessoal_estagios');

        $this->load->library('dataTables');

        $rows = $this->datatables->generate($query);

        $data = [];

        foreach ($rows->data as $row) {
            $data[] = [
                $row->nome,
                $row->destino_email,
                $row->email_responsavel,
                $row->mensagem,
                '<button class="btn btn-sm btn-info" onclick="editEstagio(\'' . $row->id . '\')" title="Editar texto e-mail de apoio"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteEstagio(\'' . $row->id . '\')" title="Excluir texto e-mail de apoio"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $rows->data = $data;

        echo json_encode($rows);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->get('requisicoes_pessoal_estagios')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Texto não encontrado ou excluído recentemente.']));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();

        $status = $this->db->insert('requisicoes_pessoal_estagios', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $id = $this->input->post('id');
        $data = $this->input->post();

        $status = $this->db
            ->set($data)
            ->where('id', $id)
            ->update('requisicoes_pessoal_estagios');

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $id = $this->input->post('id');

        $status = $this->db->delete('requisicoes_pessoal_estagios', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }
}
