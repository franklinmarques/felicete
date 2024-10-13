<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Empresas extends MY_Controller
{
    public function index()
    {
        $rows = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('facilities_empresas')
            ->result();

        $data['idFacilityEmpresa'] = ['' => 'selecione...'] + array_column($rows, 'nome', 'id');

        $this->load->view('facilities/empresas', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $query = $this->db
            ->select('a.id, c.id AS id_revisao, b.nome AS empresa, a.nome AS item, c.nome')
            ->select("(CASE a.ativo WHEN 1 THEN 'Ativo' WHEN 0 THEN 'Facility' END) AS categoria")
            ->select("(CASE c.tipo WHEN 'V' THEN 'Vistoria' WHEN 'M' THEN 'Manutenção' END) AS tipo")
            ->join('facilities_empresas b', 'b.id = a.id_facility_empresa')
            ->join('facilities_empresas_revisoes c', 'c.id_item = a.id', 'left')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->get('facilities_empresas_itens a');

        $config = [
            'search' => ['empresa', 'categoria', 'nome'],
            'order' => ['empresa', 'item', 'categoria', 'tipo', 'nome'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->empresa,
                $row->item,
                $row->categoria,
                '<button class="btn btn-sm btn-info" onclick="editItem(\'' . $row->id . '\')" title="Editar ativo"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteItem(\'' . $row->id . '\')" title="Excluir ativo"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="addRevisao(\'' . $row->id . '\')" title="Gerenciar vistorias do item"><i class="glyphicon glyphicon-plus"></i> Vistoria/manutenção</button>',
                $row->tipo,
                $row->nome,
                '<button class="btn btn-sm btn-info" onclick="editRevisao(\'' . $row->id_revisao . '\')" title="Editar ativo"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteRevisao(\'' . $row->id_revisao . '\')" title="Excluir ativo"><i class="glyphicon glyphicon-trash"></i></button>',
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
            ->get_where('facilities_empresas_itens', ['id' => $id])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_revisao()
    {
        $id = $this->input->post('id');

        $data = $this->db
            ->get_where('facilities_empresas_revisoes', ['id' => $id])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        if (strlen($data['id_facility_empresa']) == 0) {
            exit(json_encode(['erro' => 'A empresa é obrigatória']));
        }
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do item é obrigatório']));
        }
        if (strlen($data['ativo']) == 0) {
            exit(json_encode(['erro' => 'O tipo do item é obrigatório']));
        }

        $numRows = $this->db
            ->where('id_facility_empresa', $data['id_facility_empresa'])
            ->where('nome', $data['nome'])
            ->where('ativo', $data['ativo'])
            ->get('facilities_empresas_itens')
            ->num_rows();

        if ($numRows) {
            exit(json_encode(['erro' => 'O item a ser cadastrado já existe']));
        }

        $status = $this->db->insert('facilities_empresas_itens', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_revisao()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do item é obrigatório']));
        }
        if (strlen($data['tipo']) == 0) {
            exit(json_encode(['erro' => 'O tipo do item é obrigatório']));
        }

        $numRows = $this->db
            ->where('id_item', $data['id_item'])
            ->where('nome', $data['nome'])
            ->where('tipo', $data['tipo'])
            ->get('facilities_empresas_revisoes')
            ->num_rows();

        if ($numRows) {
            exit(json_encode(['erro' => 'O item a ser cadastrado já existe']));
        }

        $status = $this->db->insert('facilities_empresas_revisoes', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        $id = $this->input->post('id');
        if (strlen($data['id_facility_empresa']) == 0) {
            exit(json_encode(['erro' => 'A empresa é obrigatória']));
        }
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do item é obrigatório']));
        }
        if (strlen($data['ativo']) == 0) {
            exit(json_encode(['erro' => 'O tipo do item é obrigatório']));
        }

        $numRows = $this->db
            ->where('id_facility_empresa', $data['id_facility_empresa'])
            ->where('nome', $data['nome'])
            ->where('ativo', $data['ativo'])
            ->where('id !=', $id)
            ->get('facilities_empresas_itens')
            ->num_rows();

        if ($numRows) {
            exit(json_encode(['erro' => 'Já existe outro item cadstrado com as mesmas características']));
        }

        $status = $this->db->update('facilities_empresas_itens', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_revisao()
    {
        $data = $this->input->post();
        $id = $this->input->post('id');
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do item é obrigatório']));
        }
        if (strlen($data['tipo']) == 0) {
            exit(json_encode(['erro' => 'O tipo do item é obrigatório']));
        }

        $numRows = $this->db
            ->where('id_item', $data['id_item'])
            ->where('nome', $data['nome'])
            ->where('tipo', $data['tipo'])
            ->where('id !=', $id)
            ->get('facilities_empresas_revisoes')
            ->num_rows();

        if ($numRows) {
            exit(json_encode(['erro' => 'Já existe outro item cadstrado com as mesmas características']));
        }

        $status = $this->db->update('facilities_empresas_revisoes', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $id = $this->input->post('id');
        $status = $this->db->delete('facilities_empresas_itens', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_revisao()
    {
        $id = $this->input->post('id');
        $status = $this->db->delete('facilities_empresas_revisoes', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }
}
