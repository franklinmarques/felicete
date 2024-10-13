<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Requisicao_pessoal_fontes extends MY_Controller
{
    public function index()
    {
        $data['id_empresa'] = $this->session->userdata('empresa');

        $this->load->view('requisicao_pessoal_fontes', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $sql = "SELECT a.nome, 
                       a.id
                FROM requisicoes_pessoal_fontes a
                WHERE a.id_empresa = '{$this->session->userdata('empresa')}'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                '<button class="btn btn-sm btn-info" onclick="editFonte(\'' . $row->id . '\')" title="Editar evento"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteFonte(\'' . $row->id . '\')" title="Excluir evento"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_aprovador()
    {
        $sql = "SELECT b.nome,
                       a.id_usuario
                FROM requisicoes_pessoal_aprovadores a
                INNER JOIN usuarios b ON b.id = a.id_usuario
                WHERE b.id_empresa = '{$this->session->userdata('empresa')}'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                '<button class="btn btn-sm btn-danger" onclick="deleteAprovador(\'' . $row->id_usuario . '\')" title="Excluir aprovador"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $id = $this->input->post('id');

        $data = $this->db
            ->get_where('requisicoes_pessoal_fontes', ['id' => $id])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_aprovador()
    {
        $cargos = $this->db
            ->select('DISTINCT(a.cargo) AS cargo', false)
            ->join('requisicoes_pessoal_aprovadores b', 'b.id_usuario = a.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.tipo', 'funcionario')
            ->where('CHAR_LENGTH(a.cargo) >', 0)
            ->where('b.id_usuario', null)
            ->order_by('a.cargo', 'asc')
            ->get('usuarios a')
            ->result();

        $options['cargo'] = ['' => 'Todos'] + array_column($cargos, 'cargo', 'cargo');

        $usuarios = $this->db
            ->select('a.id, a.nome')
            ->join('requisicoes_pessoal_aprovadores b', 'b.id_usuario = a.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.tipo', 'funcionario')
            ->where('b.id_usuario', null)
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $options['id_usuario'] = ['' => 'selecione...'] + array_column($usuarios, 'nome', 'id');

        $data['cargo'] = form_dropdown('cargo', $options['cargo'], '');
        $data['id_usuario'] = form_dropdown('id_usuario', $options['id_usuario'], '');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function atualizar_aprovador()
    {
        $cargo = $this->input->post('cargo');
        $idUsuario = $this->input->post('id_usuario');

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('requisicoes_pessoal_aprovadores b', 'b.id_usuario = a.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.tipo', 'funcionario')
            ->where('b.id_usuario', null);
        if ($cargo) {
            $qb->where('a.cargo', $cargo);
        }
        $usuarios = $qb
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $options['id_usuario'] = ['' => 'selecione...'] + array_column($usuarios, 'nome', 'id');

        $data['id_usuario'] = form_dropdown('id_usuario', $options['id_usuario'], $idUsuario);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();

        if (empty($data['nome'])) {
            exit(json_encode(['error' => 'O nome é obrigatório']));
        }

        if (empty($data['id_empresa'])) {
            $data['id_empresa'] = $this->session->userdata('empresa');
        }

        $count = $this->db
            ->where('id_empresa', $data['id_empresa'])
            ->where('nome', $data['nome'])
            ->get('requisicoes_pessoal_fontes')
            ->num_rows();

        if ($count > 0) {
            exit(json_encode(['error' => 'Já existe uma fonte cadastrada com este nome']));
        }

        unset($data['id']);

        $status = $this->db->insert('requisicoes_pessoal_fontes', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_aprovador()
    {
        $data = $this->input->post();

        if (empty($data['id_usuario'])) {
            exit(json_encode(['error' => 'O nome é obrigatório']));
        }

        $count = $this->db
            ->where('id_usuario', $data['id_usuario'])
            ->get('requisicoes_pessoal_aprovadores')
            ->num_rows();

        if ($count > 0) {
            exit(json_encode(['error' => 'O usuário já está cadastrado como aprovador']));
        }

        $status = $this->db->insert('requisicoes_pessoal_aprovadores', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();

        if (empty($data['nome'])) {
            exit(json_encode(['error' => 'O nome é obrigatório']));
        }

        if (empty($data['id_empresa'])) {
            $data['id_empresa'] = $this->session->userdata('empresa');
        }

        $count = $this->db
            ->where('id_empresa', $data['id_empresa'])
            ->where('nome', $data['nome'])
            ->where('id !=', $data['id'])
            ->get('requisicoes_pessoal_fontes')
            ->num_rows();

        if ($count > 0) {
            exit(json_encode(['error' => 'Já existe uma fonte cadastrada com este nome']));
        }

        $id = $data['id'];
        unset($data['id']);

        $status = $this->db->update('requisicoes_pessoal_fontes', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $id = $this->input->post('id');

        $status = $this->db->delete('requisicoes_pessoal_fontes', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_aprovador()
    {
        $id = $this->input->post('id');

        $status = $this->db->delete('requisicoes_pessoal_aprovadores', ['id_usuario' => $id]);

        echo json_encode(['status' => $status !== false]);
    }
}
