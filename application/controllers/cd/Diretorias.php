<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Diretorias extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!in_array($this->session->userdata('nivel'), [0, 7, 8, 9])) {
            redirect(site_url('home'));
        }
    }

    //--------------------------------------------------------------------

    public function index()
    {
        $empresa = $this->session->userdata('empresa');

        $data = [];

        $deptosDisponiveis = $this->db
            ->select('DISTINCT(depto) AS nome', false)
            ->where('id_empresa', $empresa)
            ->where('CHAR_LENGTH(depto) >', 0)
            ->order_by('depto', 'asc')
            ->get('usuarios')
            ->result();

        $data['deptos_disponiveis'] = ['' => 'selecione...'];
        foreach ($deptosDisponiveis as $deptoDisponivel) {
            $data['deptos_disponiveis'][$deptoDisponivel->nome] = $deptoDisponivel->nome;
        }

        $data['cuidadores'] = '';
        $data['coordenadores'] = ['' => 'selecione...'];

        $cuidadores = $this->db
            ->select('DISTINCT(depto) AS nome', false)
            ->where('id_empresa', $empresa)
            ->where('depto', 'cuidadores')
            ->get('usuarios')
            ->row();

        if ($cuidadores) {
            $data['cuidadores'] = $cuidadores->nome;

            $usuarios = $this->db
                ->select('id, nome')
                ->where('id_empresa', $empresa)
                ->where('depto', $cuidadores->nome)
                ->order_by('nome', 'asc')
                ->get('usuarios')
                ->result();

            foreach ($usuarios as $usuario) {
                $data['coordenadores'][$usuario->id] = $usuario->nome;
            }
        }

        $deptos = $this->db
            ->select('DISTINCT(depto) AS nome', false)
            ->where('id_empresa', $empresa)
            ->order_by('depto', 'asc')
            ->get('cd_diretorias')
            ->result();

        $data['depto'] = ['' => 'Todos'];
        foreach ($deptos as $depto) {
            $data['depto'][$depto->nome] = $depto->nome;
        }

        $diretorias = $this->db
            ->select('DISTINCT(nome) AS nome', false)
            ->where('id_empresa', $empresa)
            ->order_by('nome', 'asc')
            ->get('cd_diretorias')
            ->result();

        $data['diretoria'] = ['' => 'Todas'];
        foreach ($diretorias as $diretoria) {
            $data['diretoria'][$diretoria->nome] = $diretoria->nome;
        }

        $coordenadores = $this->db
            ->select('a.id_coordenador AS id, b.nome', false)
            ->join('usuarios b', 'b.id = a.id_coordenador')
            ->where('a.id_empresa', $empresa)
            ->order_by('b.nome', 'asc')
            ->group_by('a.id_coordenador')
            ->get('cd_diretorias a')
            ->result();

        $data['coordenador'] = ['' => 'Todos'];
        foreach ($coordenadores as $coordenador) {
            $data['coordenador'][$coordenador->id] = $coordenador->nome;
        }

        $contratos = $this->db
            ->select('DISTINCT(contrato) AS nome', false)
            ->where('id_empresa', $empresa)
            ->order_by('contrato', 'asc')
            ->get('cd_diretorias')
            ->result();

        $data['contrato'] = ['' => 'Todos'];
        foreach ($contratos as $contrato) {
            $data['contrato'][$contrato->nome] = $contrato->nome;
        }

        $this->load->view('cd/diretorias', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_filtro()
    {
        $empresa = $this->session->userdata('empresa');
        $busca = $this->input->post('busca');
        $filtro = [];

        $qb = $this->db
            ->select('DISTINCT(nome) AS nome', false)
            ->where('id_empresa', $empresa);
        if ($busca['depto']) {
            $qb->where('depto', $busca['depto']);
        }
        $diretorias = $qb
            ->order_by('nome', 'asc')
            ->get('cd_diretorias')
            ->result();

        $filtro['diretoria'] = ['' => 'Todas'];
        foreach ($diretorias as $diretoria) {
            $filtro['diretoria'][$diretoria->nome] = $diretoria->nome;
        }

        $qb = $this->db
            ->select('a.id_coordenador AS id, b.nome', false)
            ->join('usuarios b', 'b.id = a.id_coordenador')
            ->where('a.id_empresa', $empresa);
        if ($busca['depto']) {
            $qb->where('a.depto', $busca['depto']);
        }
        if ($busca['diretoria']) {
            $qb->where('a.nome', $busca['diretoria']);
        }
        $coordenadores = $this->db
            ->order_by('b.nome', 'asc')
            ->group_by('a.id_coordenador')
            ->get('cd_diretorias a')
            ->result();

        $filtro['coordenador'] = ['' => 'Todos'];
        foreach ($coordenadores as $coordenador) {
            $filtro['coordenador'][$coordenador->id] = $coordenador->nome;
        }

        $qb = $this->db
            ->select('DISTINCT(contrato) AS nome', false)
            ->where('id_empresa', $empresa);
        if ($busca['depto']) {
            $qb->where('depto', $busca['depto']);
        }
        if ($busca['diretoria']) {
            $qb->where('nome', $busca['diretoria']);
        }
        if ($busca['coordenador']) {
            $qb->where('id_coordenador', $busca['coordenador']);
        }
        $contratos = $qb
            ->order_by('contrato', 'asc')
            ->get('cd_diretorias')
            ->result();

        $filtro['contrato'] = ['' => 'Todos'];
        foreach ($contratos as $contrato) {
            $filtro['contrato'][$contrato->nome] = $contrato->nome;
        }

        $data['diretoria'] = form_dropdown('diretoria', $filtro['diretoria'], $busca['diretoria'], 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['coordenador'] = form_dropdown('coordenador', $filtro['coordenador'], $busca['coordenador'], 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['contrato'] = form_dropdown('contrato', $filtro['contrato'], $busca['contrato'], 'onchange="atualizarFiltro()" class="form-control input-sm"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $arrBusca);
        $busca = $arrBusca['busca'] ?? [];

        $qb = $this->db
            ->select('a.nome, a.contrato, a.id')
            ->join('usuarios b', 'b.id = a.id_empresa')
            ->join('usuarios c', 'c.id = a.id_coordenador', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($busca['depto'])) {
            $qb->where('a.depto', $busca['depto']);
        }
        if (!empty($busca['diretoria'])) {
            $qb->where('a.nome', $busca['diretoria']);
        }
        if (!empty($busca['coordenador'])) {
            $qb->where('a.id_coordenador', $busca['coordenador']);
        }
        if (!empty($busca['contrato'])) {
            $qb->where('a.contrato', $busca['contrato']);
        }
        $sql = $qb
            ->group_by('a.id')
            ->get_compiled_select('cd_diretorias a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->contrato,
                '<button type="button" class="btn btn-sm btn-info" onclick="editDiretoria(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i> </button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('cd/escolas/gerenciar/' . $row->id) . '" title="Gerenciar unidades de ensino"><i class="glyphicon glyphicon-plus"></i> Unidade Ensino</a>
                 <button type="button" class="btn btn-sm btn-danger" onclick="deleteDiretoria(\'' . $row->id . '\')" title="excluir"><i class="glyphicon glyphicon-trash"></i> </button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $data = $this->db->get_where('cd_diretorias', ['id' => $this->input->post('id')])->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_estrutura()
    {
        $depto = $this->input->post('depto');
        $id = $this->input->post('id_coordenador');

        $usuarios = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $depto)
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $coordenadores = ['' => 'selecione...'];
        foreach ($usuarios as $usuario) {
            $coordenadores[$usuario->id] = $usuario->nome;
        }

        $data['id_coordenador'] = form_dropdown('id_coordenador', $coordenadores, $id, 'id="id_coordenador" class="form-control"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        $data['id_empresa'] = $this->session->userdata('empresa');
        unset($data['id']);
        if (empty($data['alias'])) {
            $data['alias'] = null;
        }

        $status = $this->db->insert('cd_diretorias', $data);
        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        $data['id_empresa'] = $this->session->userdata('empresa');
        $id = $data['id'];
        unset($data['id']);
        if (empty($data['alias'])) {
            $data['alias'] = null;
        }

        $status = $this->db->update('cd_diretorias', $data, ['id' => $id]);
        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('cd_diretorias', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }
}
