<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Itens_manutencao extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar()
    {
        $data = $this->db
            ->select('a.id AS idItem, a.nome AS nomeItem')
            ->select('b.sala, c.andar, d.nome AS unidade')
            ->join('facilities_salas b', 'b.id = a.id_sala')
            ->join('facilities_andares c', 'c.id = b.id_andar')
            ->join('facilities_unidades d', 'd.id = c.id_unidade')
            ->where('a.id', $this->uri->rsegment(3))
            ->where('a.ativo', 0)
            ->get('facilities_itens a')
            ->row();

        $this->load->view('facilities/itens_manutencao', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $idItem = $this->uri->rsegment(3);

        $qb = $this->db
            ->select('a.nome, a.id')
            ->join('facilities_itens b', 'b.id = a.id_item')
            ->where('b.ativo', 0);
        if ($idItem) {
            $qb->where('a.id_item', $idItem);
        }
        $sql = $qb->get_compiled_select('facilities_manutencoes a');

        $config = ['search' => ['nome']];
        $this->load->library('dataTables', $config);
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                '<button class="btn btn-sm btn-info" onclick="editManutencao(\'' . $row->id . '\')" title="Editar item de manutenção periódica de facilities"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteManutencao(\'' . $row->id . '\')" title="Excluir item de manutenção periódica de facilities"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $data = $this->db
            ->select('a.*', false)
            ->join('facilities_itens b', 'b.id = a.id_item')
            ->where('a.id', $this->input->post('id'))
            ->where('b.ativo', 0)
            ->get('facilities_manutencoes a')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do item é obrigatório']));
        }
        unset($data['id']);

        $status = $this->db->insert('facilities_manutencoes', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do item é obrigatório']));
        }
        $id = $data['id'];
        unset($data['id']);

        $status = $this->db->update('facilities_manutencoes', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('facilities_manutencoes', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }
}
