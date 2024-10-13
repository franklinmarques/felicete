<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Log_usuarios extends MY_Controller
{
    public function index()
    {
        $deptos = $this->db
            ->select('DISTINCT(depto) AS nome', false)
            ->where('CHAR_LENGTH(depto) >', 0)
            ->order_by('depto', 'asc')
            ->get('usuarios')
            ->result();

        $data['depto'] = ['' => 'Todos'];
        foreach ($deptos as $depto) {
            $data['depto'][$depto->nome] = $depto->nome;
        }

        $areas = $this->db
            ->select('DISTINCT(area) AS nome', false)
            ->where('CHAR_LENGTH(area) >', 0)
            ->order_by('area', 'asc')
            ->get('usuarios')
            ->result();

        $data['area'] = ['' => 'Todas'];
        foreach ($areas as $area) {
            $data['area'][$area->nome] = $area->nome;
        }

        $setores = $this->db
            ->select('DISTINCT(setor) AS nome', false)
            ->where('CHAR_LENGTH(setor) >', 0)
            ->order_by('setor', 'asc')
            ->get('usuarios')
            ->result();

        $data['setor'] = ['' => 'Todos'];
        foreach ($setores as $setor) {
            $data['setor'][$setor->nome] = $setor->nome;
        }

        $cargos = $this->db
            ->select('DISTINCT(cargo) AS nome', false)
            ->where('CHAR_LENGTH(cargo) >', 0)
            ->order_by('cargo', 'asc')
            ->get('usuarios')
            ->result();

        $data['cargo'] = ['' => 'Todos'];
        foreach ($cargos as $cargo) {
            $data['cargo'][$cargo->nome] = $cargo->nome;
        }

        $funcoes = $this->db
            ->select('DISTINCT(funcao) AS nome', false)
            ->where('CHAR_LENGTH(funcao) >', 0)
            ->order_by('funcao', 'asc')
            ->get('usuarios')
            ->result();

        $data['funcao'] = ['' => 'Todas'];
        foreach ($funcoes as $funcao) {
            $data['funcao'][$funcao->nome] = $funcao->nome;
        }

        $data['depto_atual'] = '';
        $data['area_atual'] = '';
        $data['setor_atual'] = '';

        $this->load->view('log_usuarios', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_filtro()
    {
        $post = $this->input->post();

        $qb = $this->db
            ->select('DISTINCT(area) AS nome', false)
            ->where('CHAR_LENGTH(area) >', 0);
        if ($post['depto']) {
            $qb->where('depto', $post['depto']);
        }
        $areas = $qb->group_by('depto, area')
            ->order_by('area', 'asc')
            ->get('usuarios')
            ->result();

        $options['area'] = ['' => 'Todas'];
        foreach ($areas as $area) {
            $options['area'][$area->nome] = $area->nome;
        }

        $qb = $this->db
            ->select('DISTINCT(setor) AS nome', false)
            ->where('CHAR_LENGTH(setor) >', 0);
        if ($post['depto']) {
            $qb->where('depto', $post['depto']);
        }
        if ($post['area']) {
            $qb->where('area', $post['area']);
        }
        $setores = $qb
            ->group_by('depto, area, setor')
            ->order_by('setor', 'asc')
            ->get('usuarios')
            ->result();

        $options['setor'] = ['' => 'Todos'];
        foreach ($setores as $setor) {
            $options['setor'][$setor->nome] = $setor->nome;
        }

        $qb = $this->db
            ->select('DISTINCT(cargo) AS nome', false)
            ->where('CHAR_LENGTH(cargo) >', 0);
        if ($post['depto']) {
            $qb->where('depto', $post['depto']);
        }
        if ($post['area']) {
            $qb->where('area', $post['area']);
        }
        if ($post['setor']) {
            $qb->where('setor', $post['setor']);
        }
        $cargos = $qb
            ->group_by('depto, area, setor, cargo')
            ->order_by('cargo', 'asc')
            ->get('usuarios')
            ->result();

        $options['cargo'] = ['' => 'Todos'];
        foreach ($cargos as $cargo) {
            $options['cargo'][$cargo->nome] = $cargo->nome;
        }

        $qb = $this->db
            ->select('DISTINCT(funcao) AS nome', false)
            ->where('CHAR_LENGTH(funcao) >', 0);
        if ($post['depto']) {
            $qb->where('depto', $post['depto']);
        }
        if ($post['area']) {
            $qb->where('area', $post['area']);
        }
        if ($post['setor']) {
            $qb->where('setor', $post['setor']);
        }
        if ($post['cargo']) {
            $qb->where('cargo', $post['cargo']);
        }
        $funcoes = $qb
            ->group_by('depto, area, setor, cargo, funcao')
            ->order_by('funcao', 'asc')
            ->get('usuarios')
            ->result();

        $options['funcao'] = ['' => 'Todas'];
        foreach ($funcoes as $funcao) {
            $options['funcao'][$funcao->nome] = $funcao->nome;
        }

        $data['area'] = form_dropdown('area', $options['area'], $post['area'], 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['setor'] = form_dropdown('setor', $options['setor'], $post['setor'], 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['cargo'] = form_dropdown('cargo', $options['cargo'], $post['cargo'], 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['funcao'] = form_dropdown('funcao', $options['funcao'], $post['funcao'], 'onchange="atualizarFiltro()" class="form-control input-sm"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function listar()
    {
        parse_str($this->input->post('busca'), $busca);
        $id = $this->session->userdata('id');
        $empresa = $this->session->userdata('empresa');

        $sql = "SELECT b.nome, 
                       a.data_acesso,
                       a.data_saida,
                       a.id, 
                       DATE_FORMAT(a.data_acesso, '%d/%m/%Y &emsp; %H:%i:%s') AS data_hora_acesso,
                       DATE_FORMAT(a.data_saida, '%d/%m/%Y &emsp; %H:%i:%s') AS data_hora_saida
                FROM acesso_sistema a
                INNER JOIN usuarios b
                           ON b.id = a.id_usuario
                WHERE (b.id = '$id' OR b.id_empresa = '$empresa')
                      AND (b.depto = '{$busca['depto']}' OR CHAR_LENGTH('{$busca['depto']}') = 0)
                      AND (b.area = '{$busca['area']}' OR CHAR_LENGTH('{$busca['area']}') = 0)
                      AND (b.setor = '{$busca['setor']}' OR CHAR_LENGTH('{$busca['setor']}') = 0)
                      AND (b.cargo = '{$busca['cargo']}' OR CHAR_LENGTH('{$busca['cargo']}') = 0)
                      AND (b.funcao = '{$busca['funcao']}' OR CHAR_LENGTH('{$busca['funcao']}') = 0)
                ORDER BY a.data_acesso DESC, 
                         a.data_saida DESC";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->data_hora_acesso,
                $row->data_hora_saida,
                '<button class="btn btn-sm btn-info" onclick="detalhes(\'' . $row->id . '\')" title="Detalhes"><i class="glyphicon glyphicon-info-sign"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteLog(\'' . $row->id . '\')" title="Excluir registro de log"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function detalhes()
    {
        $this->load->model('log_usuario_model', 'AcessoSistemaModel');

        $data = $this->AcessoSistemaModel->detalhes($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => 'Não foi possível recuperar os detalhes do log selecionado.']));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function excluir()
    {
        $this->load->model('log_usuario_model', 'AcessoSistemaModel');

        $status = $this->AcessoSistemaModel->delete($this->input->post('id'));

        echo json_encode($status !== false);
    }

    //--------------------------------------------------------------------

    public function limpar()
    {
        $dataInicio = $this->input->post('data_inicio');
        $dataTermino = $this->input->post('data_termino');

        if ($dataInicio) {
            $dataInicio = date('Y-m-d 00:00:00', strtotime(str_replace('/', '-', $dataInicio)));
        }
        if ($dataTermino) {
            $dataTermino = date('Y-m-d 23:59:59', strtotime(str_replace('/', '-', $dataTermino)));
        }

        $this->load->model('log_usuario_model', 'AcessoSistemaModel');

        $tableName = $this->AcessoSistemaModel->getTable();

        $empresa = $this->session->userdata('empresa');
        $sql = "DELETE FROM $tableName 
                WHERE id_usuario IN (SELECT id 
                                  FROM usuarios 
                                  WHERE id_empresa = '$empresa' 
                                        OR id = '$empresa')";
        if ($dataInicio) {
            $sql .= " AND (data_acesso >= '$dataInicio' OR (data_saida >= '$dataInicio' OR data_saida IS NULL))";
        }
        if ($dataTermino) {
            $sql .= " AND (data_acesso <= '$dataTermino' OR (data_saida <= '$dataTermino' OR data_saida IS NULL))";
        }

        $status = $this->db->query($sql);

        echo json_encode($status !== false);
    }
}
