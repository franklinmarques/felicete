<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Itens_despesas extends MY_Controller
{
    public function index()
    {
        $data['idSala'] = null;
        $data['id_empresa'] = $this->session->userdata('empresa');

        $rows = $this->db
            ->select('DISTINCT(tipo)', false)
            ->where('ativo', 1)
            ->where('tipo IS NOT NULL')
            ->get('facilities_itens')
            ->result();

        $data['tipos'] = ['' => 'digite ou selecione...'] + array_column($rows, 'tipo', 'tipo');

        $this->load->view('facilities/itens_despesas', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $query = $this->db
            ->select('a.nome AS empresa, a.id')
            ->select('b.nome AS unidade, b.id AS id_unidade')
            ->select('c.nome AS item, c.id AS id_item')
            ->join('facilities_contas_unidades b', 'b.id_conta_empresa = a.id', 'left')
            ->join('facilities_contas_itens c', 'c.id_unidade = b.id', 'left')
            ->get('facilities_contas_empresas a');

        $options = [
            'search' => ['empresa', 'unidade', 'item'],
        ];

        $this->load->library('dataTables', $options);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->empresa,
                '<button class="btn btn-sm btn-info" onclick="editEmpresa(\'' . $row->id . '\')" title="Editar empresa"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteEmpresa(\'' . $row->id . '\')" title="Excluir empresa"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="addUnidade(\'' . $row->id . '\')" title="Gerenciar unidade"><i class="glyphicon glyphicon-plus"></i> Unidades</button>',
                $row->unidade,
                '<button class="btn btn-sm btn-info" onclick="editUnidade(\'' . $row->id_unidade . '\')" title="Editar unidade"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteUnidade(\'' . $row->id_unidade . '\')" title="Excluir unidade"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="addItem(\'' . $row->id_unidade . '\')" title="Gerenciar itens"><i class="glyphicon glyphicon-plus"></i> Itens</button>',
                $row->item,
                '<button class="btn btn-sm btn-info" onclick="editItem(\'' . $row->id_item . '\')" title="Editar item"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteItem(\'' . $row->id_item . '\')" title="Excluir item"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('facilities_contas_empresas')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_unidade()
    {
        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->get('facilities_contas_unidades')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_item()
    {
        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->get('facilities_contas_itens')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome da empresa é obrigatório']));
        }
        $status = $this->db->insert('facilities_contas_empresas', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_unidade()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome da unidade é obrigatório']));
        }
        $status = $this->db->insert('facilities_contas_unidades', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_item()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do item é obrigatório']));
        }
        $status = $this->db->insert('facilities_contas_itens', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome da empresa é obrigatório']));
        }

        $id = $data['id'];
        unset($data['id']);
        $status = $this->db->update('facilities_contas_empresas', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_unidade()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome da unidade é obrigatório']));
        }

        $id = $data['id'];
        unset($data['id']);
        $status = $this->db->update('facilities_contas_unidades', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_item()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do item é obrigatório']));
        }

        $id = $data['id'];
        unset($data['id']);
        $status = $this->db->update('facilities_contas_itens', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('facilities_contas_empresas', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_unidade()
    {
        $status = $this->db->delete('facilities_contas_unidades', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_item()
    {
        $status = $this->db->delete('facilities_contas_itens', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }
}
