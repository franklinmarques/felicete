<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Atividades_workflow_boards extends MY_Controller
{
    public function index()
    {
        $data = $this->getFiltros();
        $this->load->view('atividades_workflow_boards', $data);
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
            'workflow' => ['' => 'Selecione...'] + array_column($workflow, 'nome', 'id'),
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
            ->select('b.nome AS nome_etapa, b.id AS id_etapa')
            ->select('c.nome AS nome_atividade, c.id AS id_atividade')
            ->select('(SELECT count(d.id) FROM atividades_atividades d WHERE d.id_etapa = b.id) AS total_etapas', false)
            ->join('atividades_etapas b', 'b.id_workflow = a.id', 'left')
            ->join('atividades_atividades c', 'c.id_etapa = b.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id', $idWorkflow);
        if ($idEtapa) {
            $qb->where('b.id', $idEtapa);
        }
        if ($idAtividade) {
            $qb->where('c.id', $idAtividade);
        }
        $rows = $qb
            ->order_by('b.nome')
            ->order_by('c.nome')
            ->get('atividades_workflow a')
            ->result();

        $this->load->library('table');

        if ($rows) {

            $etapas = [];
            $atividades = [];
            
            foreach($rows as $k => $row) {
                $etapas[$row->nome_etapa] = ['data' => $row->nome_etapa, 'class' => 'text-center', 'colspan' => $row->total_etapas];
                $atividades[$row->id_atividade] = $row->nome_atividade;
                
            }
            
            $this->table->set_heading($etapas);
            $this->table->add_row($atividades);
            $this->table->add_row(array_pad([], count($atividades), '<br><br><br><br><br><br>'));
            
        } else {
            $this->table->add_row(['data' => 'Nenhuma atividade selecionada', 'class' => 'text-center text-muted']);
        }
        
        $filtros = $this->getFiltros($idWorkflow, $idEtapa);

        $data = [
            'workflow' => form_dropdown('', $filtros['workflow'], $idWorkflow),
            'etapas' => form_dropdown('', $filtros['etapas'], $idEtapa),
            'atividades' => form_dropdown('', $filtros['atividades'], $idAtividade),
            'table' => $this->table->generate(),
        ];
        
        echo json_encode($data);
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
