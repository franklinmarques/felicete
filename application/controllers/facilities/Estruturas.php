<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Estruturas extends MY_Controller
{
    public function index()
    {
        $data['id_empresa'] = $this->session->userdata('empresa');
        $this->load->view('facilities/estruturas', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $sql = $this->db
            ->select('a.id, a.nome AS empresa')
            ->select('b.id AS id_unidade, b.nome AS unidade')
            ->select('c.id AS id_andar, c.andar')
            ->select('d.id AS id_sala, d.sala')
            ->join('facilities_unidades b', 'b.id_empresa = a.id', 'left')
            ->join('facilities_andares c', 'c.id_unidade = b.id', 'left')
            ->join('facilities_salas d', 'd.id_andar = c.id', 'left')
            ->get_compiled_select('facilities_empresas a');

        $config = ['search' => ['empresa', 'unidade', 'andar', 'sala']];
        $this->load->library('dataTables', $config);
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->id_unidade) {
                $acoesUnidade = '<button class="btn btn-sm btn-info" onclick="editUnidade(\'' . $row->id_unidade . '\')" title="Editar empresa"><i class="glyphicon glyphicon-pencil"></i></button>
                                 <button class="btn btn-sm btn-danger" onclick="deleteUnidade(\'' . $row->id_unidade . '\')" title="Excluir empresa"><i class="glyphicon glyphicon-trash"></i></button>
                                 <button class="btn btn-sm btn-info" onclick="addAndar(\'' . $row->id_unidade . '\')" title="Adicionar unidade"><i class="glyphicon glyphicon-plus"></i> Andar</button>';
            } else {
                $acoesUnidade = '<button class="btn btn-sm btn-info disabled" title="Editar empresa"><i class="glyphicon glyphicon-pencil"></i></button>
                                 <button class="btn btn-sm btn-danger disabled" title="Excluir empresa"><i class="glyphicon glyphicon-trash"></i></button>
                                 <button class="btn btn-sm btn-info disabled" title="Adicionar unidade"><i class="glyphicon glyphicon-plus"></i> Andar</button>';
            }
            if ($row->id_andar) {
                $acoesAndar = '<button class="btn btn-sm btn-info" onclick="editAndar(\'' . $row->id_andar . '\')" title="Editar empresa"><i class="glyphicon glyphicon-pencil"></i></button>
                               <button class="btn btn-sm btn-danger" onclick="deleteAndar(\'' . $row->id_andar . '\')" title="Excluir empresa"><i class="glyphicon glyphicon-trash"></i></button>
                               <button class="btn btn-sm btn-info" onclick="addSala(\'' . $row->id_andar . '\')" title="Adicionar unidade"><i class="glyphicon glyphicon-plus"></i> Sala</button>';
            } else {
                $acoesAndar = '<button class="btn btn-sm btn-info disabled" title="Editar empresa"><i class="glyphicon glyphicon-pencil"></i></button>
                               <button class="btn btn-sm btn-danger disabled" title="Excluir empresa"><i class="glyphicon glyphicon-trash"></i></button>
                               <button class="btn btn-sm btn-info disabled" title="Adicionar unidade"><i class="glyphicon glyphicon-plus"></i> Sala</button>';
            }
            if ($row->id_sala) {
                $acoesSala = '<button class="btn btn-sm btn-info" onclick="editSala(\'' . $row->id_sala . '\')" title="Editar empresa"><i class="glyphicon glyphicon-pencil"></i></button>
                              <button class="btn btn-sm btn-danger" onclick="deleteSala(\'' . $row->id_sala . '\')" title="Excluir empresa"><i class="glyphicon glyphicon-trash"></i></button>
                              <a class="btn btn-sm btn-primary" href="' . site_url('facilities/itens/gerenciar/' . $row->id_sala) . '" target="_blank" title="Facilities">Facilities</a>
                              <a class="btn btn-sm btn-primary" href="' . site_url('facilities/ativos/gerenciar/' . $row->id_sala) . '" target="_blank" title="Ativos">Ativos</a>';
            } else {
                $acoesSala = '<button class="btn btn-sm btn-info disabled" title="Editar empresa"><i class="glyphicon glyphicon-pencil"></i></button>
                              <button class="btn btn-sm btn-danger disabled" title="Excluir empresa"><i class="glyphicon glyphicon-trash"></i></button>
                              <button class="btn btn-sm btn-primary disabled" title="Facilities">Facilities</button>
                              <button class="btn btn-sm btn-primary disabled" title="Ativos">Ativos</button>';
            }
            $data[] = [
                $row->empresa,
                '<button class="btn btn-sm btn-info" onclick="editEmpresa(\'' . $row->id . '\')" title="Editar empresa"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteEmpresa(\'' . $row->id . '\')" title="Excluir empresa"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="addUnidade(\'' . $row->id . '\')" title="Adicionar unidade"><i class="glyphicon glyphicon-plus"></i> Unidade</button>',
                $row->unidade,
                $acoesUnidade,
                $row->andar,
                $acoesAndar,
                $row->sala,
                $acoesSala,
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
            ->get_where('facilities_empresas', ['id' => $id])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_unidade()
    {
        $id = $this->input->post('id');
        $data = $this->db
            ->get_where('facilities_unidades', ['id' => $id])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_andar()
    {
        $id = $this->input->post('id');
        $data = $this->db
            ->get_where('facilities_andares', ['id' => $id])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_sala()
    {
        $id = $this->input->post('id');
        $data = $this->db
            ->get_where('facilities_salas', ['id' => $id])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        if (empty($data['id_empresa'])) {
            $data['id_empresa'] = $this->session->userdata('empresa');
        }
        unset($data['id']);
        $status = $this->db->insert('facilities_empresas', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_unidade()
    {
        $data = $this->input->post();
        $status = $this->db->insert('facilities_unidades', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_andar()
    {
        $data = $this->input->post();
        $status = $this->db->insert('facilities_andares', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_sala()
    {
        $data = $this->input->post();
        $status = $this->db->insert('facilities_salas', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        if (empty($data['id_empresa'])) {
            $data['id_empresa'] = $this->session->userdata('empresa');
        }
        $id = $data['id'];
        unset($data['id']);
        $status = $this->db->update('facilities_empresas', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_unidade()
    {
        $data = $this->input->post();
        if (empty($data['id_empresa'])) {
            $data['id_empresa'] = $this->session->userdata('empresa');
        }
        $id = $data['id'];
        unset($data['id']);
        $status = $this->db->update('facilities_unidades', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_andar()
    {
        $data = $this->input->post();
        $id = $data['id'];
        unset($data['id']);
        $status = $this->db->update('facilities_andares', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_sala()
    {
        $data = $this->input->post();
        $id = $data['id'];
        unset($data['id']);
        $status = $this->db->update('facilities_salas', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $id = $this->input->post('id');
        $status = $this->db->delete('facilities_empresas', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_unidade()
    {
        $id = $this->input->post('id');
        $status = $this->db->delete('facilities_unidades', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_andar()
    {
        $id = $this->input->post('id');
        $status = $this->db->delete('facilities_andares', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_sala()
    {
        $id = $this->input->post('id');
        $status = $this->db->delete('facilities_salas', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }
}
