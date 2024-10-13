<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Paginas_visitadas extends MY_Controller
{
    public function index()
    {
        $rows = $this->db
            ->select('a.id_usuario, a.nome_usuario')
            ->select('b.id_depto, c.nome AS nome_depto')
            ->join('usuarios b', 'b.id = a.id_usuario', 'left')
            ->join('empresa_departamentos c', 'c.id = b.id_depto', 'left')
            ->get('abcbr304_paginas_visitadas a')
            ->result_array();

        $usuarios = array_column($rows, 'nome_usuario', 'id_usuario');
        asort($usuarios);
        $deptos = array_filter(array_column($rows, 'nome_depto', 'id_depto'));
        asort($deptos);

        $data = [
            'usuarios' => ['' => 'Todos'] + $usuarios,
            'deptos' => ['' => 'Todos'] + $deptos,
        ];

        $this->load->view('paginas_visitadas', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db
            ->select('a.id_usuario, a.nome_usuario, a.tipo_usuario')
            ->select('a.url_pagina, a.data_hora_acesso, a.id, b.tipo_vinculo')
            ->join('usuarios b', 'b.id = a.id_usuario', 'left');
        if ($busca['id_usuario']) {
            $qb->where('a.id_usuario', $busca['id_usuario']);
        }
        if ($busca['id_depto']) {
            $qb->where('b.id_depto', $busca['id_depto']);
        }
        if ($busca['data_inicio']) {
            $dataInicio = date('Y-m-d 00:00:00', strtotime(str_replace('/', '-', $busca['data_inicio'])));
            $qb->where('a.data_hora_acesso >=', $dataInicio);
        }
        if ($busca['data_termino']) {
            $dataTermino = date('Y-m-d 23:59:59', strtotime(str_replace('/', '-', $busca['data_termino'])));
            $qb->where('a.data_hora_acesso <=', $dataTermino);
        }
        $sql = $qb->get_compiled_select('abcbr304_paginas_visitadas a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];
        $habilitarDelecao = in_array($this->session->userdata('tipo'), ['administrador', 'empresa']);

        $this->load->model('usuario_model', 'UsuarioModel');

        $tiposVinculo = $this->UsuarioModel::TIPOS_VINCULO;

        foreach ($output->data as $row) {
            if ($habilitarDelecao) {
                $acao = '<button class="btn btn-sm btn-danger" onclick="deleteAcesso(\'' . $row->id . '\')" title="Excluir acesso"><i class="glyphicon glyphicon-trash"></i></button>';
            } else {
                $acao = '<button class="btn btn-sm btn-danger" disabled title="Excluir acesso"><i class="glyphicon glyphicon-trash"></i></button>';
            }

            $data[] = [
                $row->id_usuario,
                $row->nome_usuario,
                $tiposVinculo[$row->tipo_vinculo] ?? str_replace('_', ' ', ucfirst($row->tipo_usuario)),
                $row->url_pagina,
                datetimeFormat($row->data_hora_acesso, true, true),
                $acao,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('abcbr304_paginas_visitadas', ['id' => $this->input->post('id')]);

        if (!$status) {
            die(json_encode(['erro' => 'Erro ao excluir o registro.']));
        }

        echo json_encode($status !== false);
    }

    //--------------------------------------------------------------------

    public function limpar_tudo()
    {
        $idUsuario = $this->input->post('id_usuario');
        $dataInicio = $this->input->post('data_inicio');
        $dataTermino = $this->input->post('data_termino');

        $qb = $this->db->where('1 = 1');
        if ($idUsuario) {
            $qb->where('id_usuario', $idUsuario);
        }
        if ($dataInicio) {
            $dataInicio = date('Y-m-d 00:00:00', strtotime(str_replace('/', '-', $dataInicio)));
            $qb->where('data_hora_acesso >=', $dataInicio);
        }
        if ($dataTermino) {
            $dataTermino = date('Y-m-d 23:59:59', strtotime(str_replace('/', '-', $dataTermino)));
            $qb->where('data_hora_acesso <=', $dataTermino);
        }
        if ($this->session->userdata('tipo') == 'funcionario') {
            $qb->where('id_empresa', $this->session->userdata('empresa'));
        }
        $status = $qb->delete('abcbr304_paginas_visitadas');

        if (!$status) {
            die(json_encode(['erro' => 'Erro ao apagar os registros.']));
        }

        echo json_encode($status !== false);
    }
}
