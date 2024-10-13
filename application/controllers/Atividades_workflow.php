<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Atividades_workflow extends MY_Controller
{
    public function index()
    {
        $data = $this->getFiltros();
        $this->load->view('atividades_workflow', $data);
    }

    private function getFiltros($idWorkflow = '', $idEtapa = '')
    {
        $workflow = $this->db
                        ->select('id, nome')
                        ->where('id_empresa', $this->session->userdata('empresa'))
                        ->order_by('nome')
                        ->get('atividades_workflow')
                        ->result();
        $etapas = $this->db
                        ->select('id, nome')
                        ->where('id_workflow', $idWorkflow)
                        ->order_by('nome')
                        ->get('atividades_etapas')
                        ->result();
        $atividades = $this->db
                        ->select('id, nome')
                        ->where('id_etapa', $idEtapa)
                        ->order_by('nome')
                        ->get('atividades_atividades')
                        ->result();
        $data = [
            'workflow' => ['' => 'Todos'] + array_column($workflow, 'nome', 'id'),
            'etapas' =>['' => 'Todas'] +  array_column($etapas, 'nome', 'id'),
            'atividades' => ['' => 'Todas'] + array_column($atividades, 'nome', 'id'),
        ];
        return $data;
    }

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);
        $idWorkflow = $busca['id_workflow'];
        $idEtapa = $busca['id_etapa'];
        $idAtividade = $busca['id_atividade'];

        $qb = $this->db
            ->select('a.nome AS nome_workflow, a.id AS id_workflow')
            ->select('b.nome AS nome_etapa, b.id AS id_etapa')
            ->select('c.nome AS nome_atividade, c.id AS id_atividade')
            ->join('atividades_etapas b', 'b.id_workflow = a.id', 'left')
            ->join('atividades_atividades c', 'c.id_etapa = b.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if ($idWorkflow) {
            $qb->where('a.id', $idWorkflow);
        }
        if ($idEtapa) {
            $qb->where('b.id', $idEtapa);
        }
        if ($idAtividade) {
            $qb->where('c.id', $idAtividade);
        }
        $sql = $qb->get_compiled_select('atividades_workflow a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->id_etapa) {
                $btnEtapas = '<button type="button" class="btn btn-sm btn-info" onclick="editEtapa(\'' . $row->id_etapa . '\')" title="Editar etapa"><i class="glyphicon glyphicon-pencil"></i></button>
                              <button type="button" class="btn btn-sm btn-danger" onclick="deleteEtapa(\'' . $row->id_etapa . '\')" title="Excluir etapa"><i class="glyphicon glyphicon-trash"></i></button>
                              <button type="button" class="btn btn-sm btn-info" onclick="addAtividade(\'' . $row->id_etapa . '\', \'' . $row->nome_workflow . '\', \'' . $row->nome_etapa . '\')" title="Adicionar atividade"><i class="glyphicon glyphicon-plus"></i> Atividade</button>';
            } else {
                $btnEtapas = '<button type="button" class="btn btn-sm btn-info" disabled title="Editar etapa"><i class="glyphicon glyphicon-pencil"></i></button>
                              <button type="button" class="btn btn-sm btn-danger" disabled title="Excluir etapa"><i class="glyphicon glyphicon-trash"></i></button>
                              <button type="button" class="btn btn-sm btn-info" disabled title="Adicionar atividade"><i class="glyphicon glyphicon-plus"></i> Atividade</button>';
            }
            if ($row->id_atividade) {
                $btnAtividades = '<button type="button" class="btn btn-sm btn-info" onclick="editAtividade(\'' . $row->id_atividade . '\')" title="Editar atividade"><i class="glyphicon glyphicon-pencil"></i></button>
                              <button type="button" class="btn btn-sm btn-danger" onclick="deleteAtividade(\'' . $row->id_atividade . '\')" title="Excluir atividade"><i class="glyphicon glyphicon-trash"></i></button>';
            } else {
                $btnAtividades = '<button type="button" class="btn btn-sm btn-info" disabled title="Editar atividade"><i class="glyphicon glyphicon-pencil"></i></button>
                              <button type="button" class="btn btn-sm btn-danger" disabled title="Excluir atividade"><i class="glyphicon glyphicon-trash"></i></button>';
            }
            $data[] = [
                $row->nome_workflow,
                '<button type="button" class="btn btn-sm btn-info" onclick="editWorkflow(\'' . $row->id_workflow . '\')" title="Editar workflow"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button type="button" class="btn btn-sm btn-danger" onclick="deleteWorkflow(\'' . $row->id_workflow . '\')" title="Excluir workflow"><i class="glyphicon glyphicon-trash"></i></button>
                 <button type="button" class="btn btn-sm btn-info" onclick="addEtapa(\'' . $row->id_workflow . '\', \'' . $row->nome_workflow . '\')" title="Adicionar etapa"><i class="glyphicon glyphicon-plus"></i> Etapa</button>',
                $row->nome_etapa,
                $btnEtapas,
                $row->nome_atividade,
                $btnAtividades,
            ];
        }
        $output->data = $data;

        $filtros = $this->getFiltros($idWorkflow, $idEtapa);

        $output->dropdown = [
            'workflow' => form_dropdown('', $filtros['workflow'], $idWorkflow),
            'etapas' => form_dropdown('', $filtros['etapas'], $idEtapa),
            'atividades' => form_dropdown('', $filtros['atividades'], $idAtividade),
        ];

        echo json_encode($output);
    }

    public function ajax_edit()
    {
        $data = $this->db->get_where('atividades_workflow', ['id' => $this->input->post('id')])->row();
        echo json_encode($data);
    }

    public function ajax_edit_etapa()
    {
        $data = $this->db
            ->select('a.*, b.nome AS nome_workflow')
            ->join('atividades_workflow b', 'b.id = a.id_workflow')
            ->get_where('atividades_etapas a', ['a.id' => $this->input->post('id')])->row();
        echo json_encode($data);
    }

    public function ajax_edit_atividade()
    {
        $data = $this->db
            ->select('a.*, b.nome AS nome_etapa, c.nome AS nome_workflow')
            ->join('atividades_etapas b', 'b.id = a.id_etapa')
            ->join('atividades_workflow c', 'c.id = b.id_workflow')
            ->get_where('atividades_atividades a', ['a.id' => $this->input->post('id')])->row();
        echo json_encode($data);
    }

    public function ajax_add()
    {
        $data = $this->input->post();
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $status = $this->db->insert('atividades_workflow', $data);
        echo json_encode(['status' => $status !== false]);
    }

    public function ajax_add_etapa()
    {
        $data = $this->input->post();
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $status = $this->db->insert('atividades_etapas', $data);
        echo json_encode(['status' => $status !== false]);
    }

    public function ajax_add_atividade()
    {
        $data = $this->input->post();
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $status = $this->db->insert('atividades_atividades', $data);
        echo json_encode(['status' => $status !== false]);
    }

    public function ajax_update()
    {
        $data = $this->input->post();
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $status = $this->db->update('atividades_workflow', $data, ['id' => $this->input->post('id')]);
        echo json_encode(['status' => $status !== false]);
    }

    public function ajax_update_etapa()
    {
        $data = $this->input->post();
        $data['updated_at'] = date('Y-m-d H:i:s');
        $status = $this->db->update('atividades_etapas', $data, ['id' => $this->input->post('id')]);
        echo json_encode(['status' => $status !== false]);
    }

    public function ajax_update_atividade()
    {
        $data = $this->input->post();
        $data['updated_at'] = date('Y-m-d H:i:s');
        $status = $this->db->update('atividades_atividades', $data, ['id' => $this->input->post('id')]);
        echo json_encode(['status' => $status !== false]);
    }

    public function ajax_delete()
    {
        $status = $this->db->delete('atividades_workflow', ['id' => $this->input->post('id')]);
        echo json_encode(['status' => $status !== false]);
    }

    public function ajax_delete_etapa()
    {
        $status = $this->db->delete('atividades_etapas', ['id' => $this->input->post('id')]);
        echo json_encode(['status' => $status !== false]);
    }

    public function ajax_delete_atividade()
    {
        $status = $this->db->delete('atividades_atividades', ['id' => $this->input->post('id')]);
        echo json_encode(['status' => $status !== false]);
    }
}
