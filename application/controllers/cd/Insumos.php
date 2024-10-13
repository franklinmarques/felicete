<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Insumos extends MY_Controller
{
    public function index()
    {
        $data['id_empresa'] = $this->session->userdata('empresa');
        $this->load->view('cd/insumos', $data);
    }

    //--------------------------------------------------------------------

    public function gerenciar(string $idAluno = null)
    {
        $data['id_empresa'] = $this->session->userdata('empresa');
        $this->load->view('cd/insumos', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $sql = $this->db
            ->select('nome, tipo, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get_compiled_select('cd_insumos');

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
        $data = $this->db->get_where('cd_insumos', ['id' => $this->input->post('id')])->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        unset($data['id']);
        $status = $this->db->insert('cd_insumos', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        $id = $data['id'];
        unset($data['id']);
        $status = $this->db->update('cd_insumos', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('cd_insumos', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }
}
