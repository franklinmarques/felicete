<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cuidadores extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!in_array($this->session->userdata('nivel'), [0, 7, 8, 9, 10])) {
            redirect(site_url('home'));
        }
    }

    //--------------------------------------------------------------------

    public function index()
    {
        $empresa = $this->session->userdata('empresa');
        $idUsuario = $this->session->userdata('id');

        $data = [];

        $deptoSelecionado = $this->db
            ->select('DISTINCT(depto) AS nome', false)
            ->where('id_empresa', $empresa)
            ->where('depto', 'cuidadores')
            ->get('usuarios')
            ->row();

        $data['depto_selecionado'] = $deptoSelecionado->nome ?? '';

        $qb = $this->db
            ->select('DISTINCT(c.depto) AS nome', false)
            ->join('cd_escolas b', 'b.id = a.id_escola')
            ->join('cd_diretorias c', 'c.id = b.id_diretoria')
            ->join('cd_supervisores d', 'd.id_escola = b.id', 'left')
            ->where('c.id_empresa', $empresa);
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('d.id_supervisor', $idUsuario);
            $data['busca_depto'] = [];
        } else {
            $data['busca_depto'] = ['' => 'Todos'];
        }
        $buscaDeptos = $qb
            ->group_by('c.depto')
            ->order_by('c.depto', 'asc')
            ->get('cd_cuidadores a')
            ->result();

        foreach ($buscaDeptos as $buscaDepto) {
            $data['busca_depto'][$buscaDepto->nome] = $buscaDepto->nome;
        }

        $qb = $this->db
            ->select('c.id, c.nome', false)
            ->join('cd_escolas b', 'b.id = a.id_escola')
            ->join('cd_diretorias c', 'c.id = b.id_diretoria')
            ->join('cd_supervisores d', 'd.id_escola = b.id', 'left')
            ->where('c.id_empresa', $empresa);
        if ($data['depto_selecionado']) {
            $qb->where('c.depto', $data['depto_selecionado']);
        }
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('d.id_supervisor', $idUsuario);
            $data['busca_diretoria'] = [];
        } else {
            $data['busca_diretoria'] = ['' => 'Todas'];
        }
        $buscaDiretorias = $qb
            ->group_by('c.id')
            ->order_by('c.depto', 'asc')
            ->get('cd_cuidadores a')
            ->result();

        foreach ($buscaDiretorias as $buscaDiretoria) {
            $data['busca_diretoria'][$buscaDiretoria->id] = $buscaDiretoria->nome;
        }

        $qb = $this->db
            ->select('a.id_escola AS id, b.nome', false)
            ->join('cd_escolas b', 'b.id = a.id_escola')
            ->join('cd_diretorias c', 'c.id = b.id_diretoria')
            ->join('cd_supervisores d', 'd.id_escola = b.id', 'left')
            ->where('c.id_empresa', $empresa);
        if ($data['depto_selecionado']) {
            $qb->where('c.depto', $data['depto_selecionado']);
        }
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('d.id_supervisor', $idUsuario);
            $data['busca_escola'] = [4, 10, 11];
        } else {
            $data['busca_escola'] = ['' => 'Todas'];
        }
        $buscaEscolas = $qb
            ->group_by('b.id')
            ->order_by('b.nome', 'asc')
            ->get('cd_cuidadores a')
            ->result();

        foreach ($buscaEscolas as $buscaEscola) {
            $data['busca_escola'][$buscaEscola->id] = $buscaEscola->nome;
        }

        $diretorias = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->order_by('nome', 'asc')
            ->get('cd_diretorias')
            ->result();

        $data['id_diretoria'] = ['' => 'selecione...'];
        foreach ($diretorias as $diretoria) {
            $data['id_diretoria'][$diretoria->id] = $diretoria->nome;
        }

        $escolas = $this->db
            ->select('a.id, a.nome')
            ->join('cd_diretorias b', 'b.id = a.id_diretoria')
            ->where('b.id_empresa', $empresa)
            ->order_by('a.nome', 'asc')
            ->get('cd_escolas a')
            ->result();

        $data['id_escola'] = ['' => 'selecione...'];
        foreach ($escolas as $escola) {
            $data['id_escola'][$escola->id] = $escola->nome;
        }

        $data['supervisores_manha'] = ['' => 'selecione...'];
        $data['supervisores_tarde'] = ['' => 'selecione...'];
        $data['supervisores_noite'] = ['' => 'selecione...'];

        $data['cuidadores_manha'] = [];
        $data['cuidadores_tarde'] = [];
        $data['cuidadores_noite'] = [];

        $this->load->view('cd/cuidadores', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_filtro()
    {
        $empresa = $this->session->userdata('empresa');
        $idUsuario = $this->session->userdata('id');
        $busca = $this->input->post('busca');
        $filtro = [];

        $qb = $this->db
            ->select('c.id, c.nome')
            ->join('cd_escolas b', 'b.id = a.id_escola')
            ->join('cd_diretorias c', 'c.id = b.id_diretoria')
            ->join('cd_supervisores d', 'd.id_escola = b.id', 'left')
            ->where('c.id_empresa', $empresa);
        if ($busca['depto']) {
            $qb->where('c.depto', $busca['depto']);
        }
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('d.id_supervisor', $idUsuario);
            $filtro['diretoria'] = [];
        } else {
            $filtro['diretoria'] = ['' => 'Todas'];
        }
        $diretorias = $qb
            ->order_by('c.nome', 'asc')
            ->get('cd_cuidadores a')
            ->result();

        foreach ($diretorias as $diretoria) {
            $filtro['diretoria'][$diretoria->id] = $diretoria->nome;
        }

        $qb = $this->db
            ->select('b.id, b.nome', false)
            ->join('cd_escolas b', 'b.id = a.id_escola')
            ->join('cd_diretorias c', 'c.id = b.id_diretoria')
            ->join('cd_supervisores d', 'd.id_escola = b.id', 'left')
            ->where('c.id_empresa', $empresa);
        if ($busca['depto']) {
            $qb->where('c.depto', $busca['depto']);
        }
        if ($busca['diretoria']) {
            $qb->where('c.id', $busca['diretoria']);
        }
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('d.id_supervisor', $idUsuario);
        }
        $filtro['escola'] = ['' => 'Todas'];
        $escolas = $qb
            ->order_by('b.nome', 'asc')
            ->get('cd_cuidadores a')
            ->result();

        foreach ($escolas as $escola) {
            $filtro['escola'][$escola->id] = $escola->nome;
        }

        $data['diretoria'] = form_dropdown('busca[diretoria]', $filtro['diretoria'], $busca['diretoria'], 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['escola'] = form_dropdown('busca[escola]', $filtro['escola'], $busca['escola'], 'onchange="atualizarFiltro()" class="form-control input-sm"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function atualizar_unidades()
    {
        $empresa = $this->session->userdata('empresa');
        $idUsuario = $this->session->userdata('id');

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_escolas b', 'b.id_diretoria = a.id')
            ->join('cd_cuidadores c', 'c.id_escola = b.id', 'left')
            ->join('cd_supervisores d', 'd.id_escola = b.id', 'left')
            ->where('a.id_empresa', $empresa)
            ->where('c.id', null);
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('d.id_supervisor', $idUsuario);
        }
        $rows = $qb
            ->group_by('a.id', 'asc')
            ->order_by('a.nome', 'asc')
            ->get('cd_diretorias a')
            ->result();

        $diretorias = ['' => 'selecione...'];
        foreach ($rows as $row) {
            $diretorias[$row->id] = $row->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_diretorias b', 'b.id = a.id_diretoria')
            ->join('cd_cuidadores c', 'c.id_escola = a.id', 'left')
            ->join('cd_supervisores d', 'd.id_escola = a.id', 'left')
            ->where('b.id_empresa', $empresa)
            ->where('c.id', null);
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('d.id_supervisor', $idUsuario);
        }
        $rows2 = $qb
            ->order_by('a.nome', 'asc')
            ->get('cd_escolas a')
            ->result();

        $escolas = ['' => 'selecione...'];
        foreach ($rows2 as $row2) {
            $escolas[$row2->id] = $row2->nome;
        }

        $data['id_diretoria'] = form_dropdown('id_diretoria', $diretorias, '', 'id="id_diretoria" class="form-control input-sm"');
        $data['id_escola'] = form_dropdown('id_escola', $escolas, '', 'id="id_escola" class="form-control input-sm"');

        $data['supervisores_manha'] = form_dropdown('id_supervisor[M]', ['' => 'selecione...'], '', 'id="supervisores_manha" class="form-control input-sm"');
        $data['supervisores_tarde'] = form_dropdown('id_supervisor[T]', ['' => 'selecione...'], '', 'id="supervisores_tarde" class="form-control input-sm"');
        $data['supervisores_noite'] = form_dropdown('id_supervisor[N]', ['' => 'selecione...'], '', 'id="supervisores_noite" class="form-control input-sm"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function atualizar_cuidadores()
    {
        $empresa = $this->session->userdata('empresa');
        $idUsuario = $this->session->userdata('id');
        $idDiretoria = $this->input->post('id_diretoria');
        $idEscola = $this->input->post('id_escola');

        $qb = $this->db
            ->select('a.id, a.nome, b.depto')
            ->join('cd_diretorias b', 'b.id = a.id_diretoria')
            ->join('cd_cuidadores c', 'c.id_escola = a.id', 'left')
            ->join('cd_supervisores d', 'd.id_escola = a.id', 'left')
            ->where('b.id_empresa', $empresa)
            ->where('b.id', $idDiretoria);
//            ->where('c.id', null);
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('d.id_supervisor', $idUsuario);
        }
        $rows = $qb
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('cd_escolas a')
            ->result();

        $escolas = ['' => 'selecione...'];
        $depto = $rows[0]->depto ?? '';
        foreach ($rows as $row) {
            $escolas[$row->id] = $row->nome;
        }

        $data['id_escola'] = form_dropdown('id_escola', $escolas, $idEscola, 'id="id_escola" class="form-control input-sm"');

        $supervisores = $this->getSupervisores($depto, $idEscola);

        $supervisorManha = array_keys($supervisores['M'])[0] ?? '';
        $supervisorTarde = array_keys($supervisores['T'])[0] ?? '';
        $supervisorNoite = array_keys($supervisores['N'])[0] ?? '';

        $data['supervisores_manha'] = form_dropdown('id_supervisor[M]', $supervisores['M'], $supervisorManha, 'id="supervisores_manha" class="form-control input-sm"');
        $data['supervisores_tarde'] = form_dropdown('id_supervisor[T]', $supervisores['T'], $supervisorTarde, 'id="supervisores_tarde" class="form-control input-sm"');
        $data['supervisores_noite'] = form_dropdown('id_supervisor[N]', $supervisores['N'], $supervisorNoite, 'id="supervisores_noite" class="form-control input-sm"');

        $rowsManha = $this->db
            ->select('a.id, a.nome')
            ->join('cd_diretorias b', 'b.alias = a.area')
            ->join('cd_escolas c', 'c.id_diretoria = b.id')
            ->join('cd_cuidadores d', "d.id_cuidador = a.id AND d.turno = 'M'", 'left')
            ->where('a.id_empresa', $empresa)
            ->where_in('a.status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA])
            ->where('b.id', $idDiretoria)
            ->where('c.id', $idEscola)
            ->where('d.id', null)
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $cuidadoresManha = [];
        foreach ($rowsManha as $rowManha) {
            $cuidadoresManha[$rowManha->id] = $rowManha->nome;
        }

        $rowsTarde = $this->db
            ->select('a.id, a.nome')
            ->join('cd_diretorias b', 'b.alias = a.area')
            ->join('cd_escolas c', 'c.id_diretoria = b.id')
            ->join('cd_cuidadores d', "d.id_cuidador = a.id AND d.turno = 'T'", 'left')
            ->where('a.id_empresa', $empresa)
            ->where_in('a.status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA])
            ->where('b.id', $idDiretoria)
            ->where('c.id', $idEscola)
            ->where('d.id', null)
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $cuidadoresTarde = [];
        foreach ($rowsTarde as $rowTarde) {
            $cuidadoresTarde[$rowTarde->id] = $rowTarde->nome;
        }

        $rowsNoite = $this->db
            ->select('a.id, a.nome')
            ->join('cd_diretorias b', 'b.alias = a.area')
            ->join('cd_escolas c', 'c.id_diretoria = b.id')
            ->join('cd_cuidadores d', "d.id_cuidador = a.id AND d.turno = 'N'", 'left')
            ->where('a.id_empresa', $empresa)
            ->where_in('a.status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA])
            ->where('b.id', $idDiretoria)
            ->where('c.id', $idEscola)
            ->where('d.id', null)
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $cuidadoresNoite = [];
        foreach ($rowsNoite as $rowNoite) {
            $cuidadoresNoite[$rowNoite->id] = $rowNoite->nome;
        }

        $data['id_manha'] = form_multiselect('id_manha[]', $cuidadoresManha, [], 'id="id_manha" class="demo2" size="8"');
        $data['id_tarde'] = form_multiselect('id_tarde[]', $cuidadoresTarde, [], 'id="id_tarde" class="demo2" size="8"');
        $data['id_noite'] = form_multiselect('id_noite[]', $cuidadoresNoite, [], 'id="id_noite" class="demo2" size="8"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $arrBusca);
        $busca = $arrBusca['busca'] ?? [];

        $sql = "SELECT d.nome AS diretoria,
                       c.nome AS escola,
                       CASE a.turno WHEN 'M' THEN 'Manhã'
                                    WHEN 'T' THEN 'Tarde'
                                    WHEN 'N' THEN 'Noite'
                                    ELSE 'Integral' END AS descricao_turno,
                       f.nome AS supervisor,
                       b.nome,
                       a.id_escola
                FROM cd_cuidadores a
                INNER JOIN usuarios b ON 
                           b.id = a.id_cuidador
                INNER JOIN cd_escolas c ON 
                           c.id = a.id_escola
                INNER JOIN cd_diretorias d ON 
                           d.id = c.id_diretoria
                LEFT JOIN cd_supervisores e ON e.id_escola = c.id AND e.turno = a.turno
                LEFT JOIN usuarios f ON f.id = e.id_supervisor
                WHERE b.id_empresa = {$this->session->userdata('empresa')} AND 
                      b.status IN (" . USUARIO_ATIVO . ', ' . USUARIO_EM_EXPERIENCIA . ')';
        if (!empty($busca['depto'])) {
            $sql .= " AND d.depto = '{$busca['depto']}'";
        }
        if (!empty($busca['diretoria'])) {
            $sql .= " AND d.id = '{$busca['diretoria']}'";
        }
        if (!empty($busca['escola'])) {
            $sql .= " AND c.id = '{$busca['escola']}'";
        }
        $sql .= ' GROUP BY a.id';

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->diretoria,
                $row->escola,
                $row->descricao_turno,
                $row->supervisor,
                $row->nome,
                '<button type="button" class="btn btn-sm btn-info" onclick="editCuidadores(\'' . $row->id_escola . '\')" title="Vincular cuidadores"><i class="glyphicon glyphicon-plus"></i> Vincular cuidadores</button>&emsp;&emsp;
                 <button type="button" class="btn btn-sm btn-danger" onclick="deleteCuidadores(\'' . $row->id_escola . '\')" title="Desvincular cuidadores"><i class="glyphicon glyphicon-minus"></i> </button>',
            ];
        }
        $output->data = $data;
        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    private function getSupervisores($depto = '', $idEscola = ''): array
    {
        $empresa = $this->session->userdata('empresa');
        $turnos = ['M', 'T', 'N'];
        $data = [];

        foreach ($turnos as $turno) {

            $sql = "SELECT id, nome 
                     FROM usuarios 
                     WHERE id_empresa = '$empresa' 
                           AND depto = '$depto' 
                           AND area = 'Supervisao' 
                           AND status IN (1, 3)
                           AND nivel_acesso = 10 
                           AND NOT EXISTS 
                               (SELECT a.id, b.nome 
                                FROM cd_supervisores a 
                                INNER JOIN usuarios b 
                                           ON b.id = a.id_supervisor
                                WHERE b.id_empresa = '$empresa'
                                      AND a.id_escola = '$idEscola' 
                                      AND a.turno = '$turno')
                     UNION
                     SELECT a.id, b.nome 
                     FROM cd_supervisores a 
                     INNER JOIN usuarios b 
                                ON b.id = a.id_supervisor
                     WHERE b.id_empresa = '$empresa'
                           AND b.status IN (1, 3)
                           AND a.id_escola = '$idEscola'
                           AND a.turno = '$turno'";
            $rows = $this->db->query($sql)->result();

            $data[$turno] = count($rows) === 1 ? [] : ['' => 'selecione...'];
            foreach ($rows as $row) {
                $data[$turno][$row->id] = $row->nome;
            }
        }

        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $empresa = $this->session->userdata('empresa');
        $idEscola = $this->input->post('id_escola');

        $row = $this->db
            ->select('b.id AS id_diretoria, b.nome AS diretoria', false)
            ->select('a.id AS id_escola, a.nome AS escola, b.depto', false)
            ->join('cd_diretorias b', 'b.id = a.id_diretoria')
            ->where('b.id_empresa', $empresa)
            ->where('a.id', $idEscola)
            ->get('cd_escolas a')
            ->row();

        $diretorias = [$row->id_diretoria => $row->diretoria];
        $escolas = [$row->id_escola => $row->escola];
        $idDiretoria = $row->id_diretoria ?? '';

        $data['id_diretoria'] = form_dropdown('id_diretoria', $diretorias, $row->id_diretoria, 'id="id_diretoria" class="form-control input-sm"');
        $data['id_escola'] = form_dropdown('id_escola', $escolas, $row->id_escola, 'id="id_escola" class="form-control input-sm"');

        $supervisores = $this->getSupervisores($row->depto, $idEscola);

        $supervisorManha = array_keys($supervisores['M'])[0] ?? '';
        $supervisorTarde = array_keys($supervisores['T'])[0] ?? '';
        $supervisorNoite = array_keys($supervisores['N'])[0] ?? '';

        $data['supervisores_manha'] = form_dropdown('id_supervisor[M]', $supervisores['M'], $supervisorManha, 'id="supervisores_manha" class="form-control input-sm"');
        $data['supervisores_tarde'] = form_dropdown('id_supervisor[T]', $supervisores['T'], $supervisorTarde, 'id="supervisores_tarde" class="form-control input-sm"');
        $data['supervisores_noite'] = form_dropdown('id_supervisor[N]', $supervisores['N'], $supervisorNoite, 'id="supervisores_noite" class="form-control input-sm"');

        $rowsManha = $this->db
            ->select('a.id, a.nome, d.id_cuidador')
            ->join('cd_diretorias b', 'b.alias = a.area')
            ->join('cd_escolas c', 'c.id_diretoria = b.id')
            ->join('cd_cuidadores d', "d.id_cuidador = a.id AND d.id_escola = c.id AND d.turno = 'M'", 'left')
            ->where('b.id', $idDiretoria)
            ->where('c.id', $idEscola)
            ->where_in('a.status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA])
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $cuidadoresManha = [];
        $selecionadosManha = [];
        foreach ($rowsManha as $rowManha) {
            $cuidadoresManha[$rowManha->id] = $rowManha->nome;
            if ($rowManha->id_cuidador) {
                $selecionadosManha[] = $rowManha->id;
            }
        }

        $rowsTarde = $this->db
            ->select('a.id, a.nome, d.id_cuidador')
            ->join('cd_diretorias b', 'b.alias = a.area')
            ->join('cd_escolas c', 'c.id_diretoria = b.id')
            ->join('cd_cuidadores d', "d.id_cuidador = a.id AND d.id_escola = c.id AND d.turno = 'T'", 'left')
            ->where('b.id', $idDiretoria)
            ->where('c.id', $idEscola)
            ->where_in('a.status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA])
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $cuidadoresTarde = [];
        $selecionadosTarde = [];
        foreach ($rowsTarde as $rowTarde) {
            $cuidadoresTarde[$rowTarde->id] = $rowTarde->nome;
            if ($rowTarde->id_cuidador) {
                $selecionadosTarde[] = $rowTarde->id;
            }
        }

        $rowsNoite = $this->db
            ->select('a.id, a.nome, d.id_cuidador')
            ->join('cd_diretorias b', 'b.alias = a.area')
            ->join('cd_escolas c', 'c.id_diretoria = b.id')
            ->join('cd_cuidadores d', "d.id_cuidador = a.id AND d.id_escola = c.id AND d.turno = 'N'", 'left')
            ->where('b.id', $idDiretoria)
            ->where('c.id', $idEscola)
            ->where_in('a.status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA])
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $cuidadoresNoite = [];
        $selecionadosNoite = [];
        foreach ($rowsNoite as $rowNoite) {
            $cuidadoresNoite[$rowNoite->id] = $rowNoite->nome;
            if ($rowNoite->id_cuidador) {
                $selecionadosNoite[] = $rowNoite->id;
            }
        }

        $data['id_manha'] = form_multiselect('id_manha[]', $cuidadoresManha, $selecionadosManha, 'id="id_manha" class="demo2" size="8"');
        $data['id_tarde'] = form_multiselect('id_tarde[]', $cuidadoresTarde, $selecionadosTarde, 'id="id_tarde" class="demo2" size="8"');
        $data['id_noite'] = form_multiselect('id_noite[]', $cuidadoresNoite, $selecionadosNoite, 'id="id_noite" class="demo2" size="8"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $idEscola = $this->input->post('id_escola');

        $idSupervisor = $this->input->post('id_supervisor');

        $idManha = $this->input->post('id_manha');
        if (empty($idManha)) {
            $idManha = [0];
        }
        $idTarde = $this->input->post('id_tarde');
        if (empty($idTarde)) {
            $idTarde = [0];
        }
        $idNoite = $this->input->post('id_noite');
        if (empty($idNoite)) {
            $idNoite = [0];
        }

        $strIdManha = "'" . implode("','", is_array($idManha) ? $idManha : []) . "'";
        $strIdTarde = "'" . implode("','", is_array($idTarde) ? $idTarde : []) . "'";
        $strIdNoite = "'" . implode("','", is_array($idNoite) ? $idNoite : []) . "'";

        $this->db->trans_start();

        $delete = "DELETE s.* FROM cd_cuidadores s
                   LEFT JOIN (SELECT *
                              FROM cd_cuidadores 
                              WHERE id_escola = '$idEscola'
                                    AND ((id_cuidador IN ($strIdManha) AND turno = 'M')
                                      OR (id_cuidador IN ($strIdTarde) AND turno = 'T')
                                      OR (id_cuidador IN ($strIdNoite) AND turno = 'N'))) a ON a.id = s.id
                   WHERE s.id_escola = '$idEscola' AND 
                         a.id IS NULL";
        $this->db->query($delete);

        $this->db
            ->set('id_supervisor', $idSupervisor['M'])
            ->where('id_escola', $idEscola)
            ->where('turno', 'M')
            ->update('cd_cuidadores');

        $this->db
            ->set('id_supervisor', $idSupervisor['T'])
            ->where('id_escola', $idEscola)
            ->where('turno', 'T')
            ->update('cd_cuidadores');

        $this->db
            ->set('id_supervisor', $idSupervisor['N'])
            ->where('id_escola', $idEscola)
            ->where('turno', 'N')
            ->update('cd_cuidadores');

        $qb = $this->db
            ->select("a.id AS id_cuidador, '$idEscola' AS id_escola, 'M' AS turno", false);
        if ($idSupervisor['M']) {
            $qb->select("'{$idSupervisor['M']}' AS id_supervisor", false);
        }
        $dataManha = $qb
            ->join('cd_cuidadores b', "b.id_cuidador = a.id AND b.id_escola = '$idEscola' AND b.turno = 'M'", 'left')
            ->where_in('a.id', $idManha)
            ->where('b.id', null)
            ->get('usuarios a')
            ->result_array();

        if ($dataManha) {
            $this->db->insert_batch('cd_cuidadores', $dataManha);
        }

        $qb = $this->db->select("a.id AS id_cuidador, '$idEscola' AS id_escola, 'T' AS turno", false);
        if ($idSupervisor['T']) {
            $qb->select("'{$idSupervisor['T']}' AS id_supervisor", false);
        }
        $dataTarde = $qb
            ->join('cd_cuidadores b', "b.id_cuidador = a.id AND b.id_escola = '$idEscola' AND b.turno = 'T'", 'left')
            ->where_in('a.id', $idTarde)
            ->where('b.id', null)
            ->get('usuarios a')
            ->result_array();

        if ($dataTarde) {
            $this->db->insert_batch('cd_cuidadores', $dataTarde);
        }

        $qb = $this->db->select("a.id AS id_cuidador, '$idEscola' AS id_escola, 'N' AS turno", false);
        if ($idSupervisor['N']) {
            $qb->select("'{$idSupervisor['N']}' AS id_supervisor", false);
        }
        $dataNoite = $qb
            ->join('cd_cuidadores b', "b.id_cuidador = a.id AND b.id_escola = '$idEscola' AND b.turno = 'N'", 'left')
            ->where_in('a.id', $idNoite)
            ->where('b.id', null)
            ->get('usuarios a')
            ->result_array();

        if ($dataNoite) {
            $this->db->insert_batch('cd_cuidadores', $dataNoite);
        }

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $idEscola = $this->input->post('id_escola');

        $this->db->trans_start();

        $this->db->delete('cd_cuidadores', ['id_escola' => $idEscola]);

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }
}
