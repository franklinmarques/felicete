<?php

defined('BASEPATH') or exit('No direct scrit accpess allowed');

class Supervisores extends MY_Controller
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
            ->select('DISTINCT(a.depto) AS nome', false)
            ->join('cd_escolas b', 'b.id_diretoria = a.id')
            ->join('cd_supervisores c', 'c.id_escola = b.id')
            ->where('a.id_empresa', $empresa);
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('c.id_supervisor', $idUsuario);
            $data['busca_depto'] = [];
        } else {
            $data['busca_depto'] = ['' => 'Todos'];
        }
        $buscaDeptos = $qb
            ->order_by('a.depto', 'asc')
            ->get('cd_diretorias a')
            ->result();

        foreach ($buscaDeptos as $buscaDepto) {
            $data['busca_depto'][$buscaDepto->nome] = $buscaDepto->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome', false)
            ->join('cd_escolas b', 'b.id_diretoria = a.id')
            ->join('cd_supervisores c', 'c.id_escola = b.id')
            ->where('a.id_empresa', $empresa);
        if ($data['depto_selecionado']) {
            $qb->where('a.depto', $data['depto_selecionado']);
        }
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('c.id_supervisor', $idUsuario);
            $data['busca_diretoria'] = [];
        } else {
            $data['busca_diretoria'] = ['' => 'Todas'];
        }
        $buscaDiretorias = $qb
            ->order_by('a.depto', 'asc')
            ->get('cd_diretorias a')
            ->result();

        foreach ($buscaDiretorias as $buscaDiretoria) {
            $data['busca_diretoria'][$buscaDiretoria->id] = $buscaDiretoria->nome;
        }

        $qb = $this->db
            ->select('c.id_supervisor AS id, d.nome', false)
            ->join('cd_diretorias b', 'b.id = a.id_diretoria')
            ->join('cd_supervisores c', 'c.id_escola = a.id')
            ->join('usuarios d', 'd.id = c.id_supervisor')
            ->where('b.id_empresa', $empresa);
        if ($data['depto_selecionado']) {
            $qb->where('b.depto', $data['depto_selecionado']);
        }
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('c.id_supervisor', $idUsuario);
            $data['busca_supervisor'] = [];
        } else {
            $data['busca_supervisor'] = ['' => 'Todos'];
        }
        $buscaSupervisores = $qb
            ->order_by('d.nome', 'asc')
            ->group_by('c.id_supervisor')
            ->get('cd_escolas a')
            ->result();

        foreach ($buscaSupervisores as $buscaSupervisor) {
            $data['busca_supervisor'][$buscaSupervisor->id] = $buscaSupervisor->nome;
        }

        $deptos = $this->db
            ->select('DISTINCT(depto) AS nome', false)
            ->where('id_empresa', $empresa)
            ->where('depto', $data['depto_selecionado'])
            ->order_by('depto', 'asc')
            ->get('usuarios')
            ->result();

        if (count($deptos) == 0) {
            $data['depto'] = ['' => 'selecione...'];
        }
        foreach ($deptos as $depto) {
            $data['depto'][$depto->nome] = $depto->nome;
        }

        $qb = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->where('nivel_acesso', '10');
        if ($data['depto_selecionado']) {
            $qb->where('depto', $data['depto_selecionado']);
        }
        $supervisores = $qb
            ->where('area', 'supervisao')
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $data['id_supervisor'] = ['' => 'selecione...'];
        foreach ($supervisores as $supervisor) {
            $data['id_supervisor'][$supervisor->id] = $supervisor->nome;
        }

        $diretorias = $this->db
            ->select('a.id, a.nome')
            ->where('a.id_empresa', $empresa)
            ->order_by('a.nome', 'asc')
            ->get('cd_diretorias a')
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

        $data['escolas_manha'] = [];
        $data['escolas_tarde'] = [];
        $data['escolas_noite'] = [];
        foreach ($escolas as $escola) {
            $data['escolas_manha'][$escola->id] = $escola->nome;
            $data['escolas_tarde'][$escola->id] = $escola->nome;
            $data['escolas_noite'][$escola->id] = $escola->nome;
        }

        $this->load->view('cd/supervisores', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_filtro()
    {
        $empresa = $this->session->userdata('empresa');
        $busca = $this->input->post('busca');
        $filtro = [];

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_escolas b', 'b.id_diretoria = a.id')
            ->join('cd_supervisores c', 'c.id_escola = b.id')
            ->where('a.id_empresa', $empresa);
        if ($busca['depto']) {
            $qb->where('a.depto', $busca['depto']);
        }
        $diretorias = $qb
            ->order_by('a.nome', 'asc')
            ->get('cd_diretorias a')
            ->result();

        $filtro['diretoria'] = ['' => 'Todas'];
        foreach ($diretorias as $diretoria) {
            $filtro['diretoria'][$diretoria->id] = $diretoria->nome;
        }

        $qb = $this->db
            ->select('d.id_supervisor AS id, b.nome', false)
            ->join('cd_supervisores d', 'd.id_escola = a.id')
            ->join('usuarios b', 'b.id = d.id_supervisor')
            ->join('cd_diretorias c', 'c.id = a.id_diretoria')
            ->where('c.id_empresa', $empresa)
            ->where_in('b.status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA]);
        if ($busca['depto']) {
            $qb->where('c.depto', $busca['depto']);
        }
        if ($busca['diretoria']) {
            $qb->where('c.id', $busca['diretoria']);
        }
        $supervisores = $qb
            ->order_by('b.nome', 'asc')
            ->group_by('d.id_supervisor')
            ->get('cd_escolas a')
            ->result();

        $filtro['supervisor'] = ['' => 'Todos'];
        foreach ($supervisores as $supervisor) {
            $filtro['supervisor'][$supervisor->id] = $supervisor->nome;
        }

        $data['diretoria'] = form_dropdown('busca[diretoria]', $filtro['diretoria'], $busca['diretoria'], 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['supervisor'] = form_dropdown('busca[supervisor]', $filtro['supervisor'], $busca['supervisor'], 'onchange="atualizarFiltro()" class="form-control input-sm"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function atualizar_supervisores()
    {
        $empresa = $this->session->userdata('empresa');
        $idUsuario = $this->session->userdata('id');
        $depto = $this->input->post('depto');

        $qb = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->where('tipo', 'funcionario');
        if ($depto) {
            $qb->where('depto', $depto);
        }
        if (in_array($this->session->userdata('nivel'), [NIVEL_ACESSO_COLABORADOR_CLT, NIVEL_ACESSO_SUPERVISOR, NIVEL_ACESSO_ENCARREGADO])) {
            $qb->where('id', $idUsuario);
        }
        $rows = $qb
            ->where_in('nivel_acesso', [NIVEL_ACESSO_COORDENADOR, NIVEL_ACESSO_SUPERVISOR])
            ->where_in('status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA])
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $supervisores = ['' => 'selecione...'];
        foreach ($rows as $row) {
            $supervisores[$row->id] = $row->nome;
        }

        $rows2 = $this->db
            ->select('DISTINCT(depto) AS nome', false)
            ->where('id_empresa', $empresa)
            ->order_by('depto', 'asc')
            ->get('cd_diretorias')
            ->result();

        $deptos = [];
        if (empty($depto) and count($rows2) == 0) {
            $deptos = ['' => 'selecione...'];
        }
        foreach ($rows2 as $row2) {
            $deptos[$row2->nome] = $row2->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_escolas b', 'b.id_diretoria = a.id')
            ->join('cd_supervisores c', 'c.id_escola = b.id', 'left')
            ->where('a.id_empresa', $empresa);
        if ($depto) {
            $qb->where('a.depto', $depto);
        }
        if (in_array($this->session->userdata('nivel'), [NIVEL_ACESSO_COLABORADOR_CLT, NIVEL_ACESSO_SUPERVISOR, NIVEL_ACESSO_ENCARREGADO])) {
            $qb->where('c.id_supervisor', $idUsuario);
        }
        $rows3 = $qb
            ->group_by('a.id', 'asc')
            ->order_by('a.nome', 'asc')
            ->get('cd_diretorias a')
            ->result();

        $diretorias = ['' => 'selecione...'];
        foreach ($rows3 as $row3) {
            $diretorias[$row3->id] = $row3->nome;
        }

        $data['id_supervisor'] = form_dropdown('id_supervisor', $supervisores, '', 'id="id_supervisor" class="form-control input-sm"');
        $data['depto'] = form_dropdown('', $deptos, $depto, 'id="depto" class="form-control input-sm"');
        $data['id_diretoria'] = form_dropdown('id_diretoria', $diretorias, '', 'id="id_diretoria" class="form-control input-sm"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function atualizar_unidades()
    {
        $idDiretoria = $this->input->post('id_diretoria');
        $idSupervisor = $this->input->post('id_supervisor');

        $qb = $this->db
            ->join('cd_escolas b', 'b.id = a.id_escola')
            ->where('a.id_supervisor', $idSupervisor)
            ->where('b.id_diretoria', $idDiretoria);
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('a.id_supervisor', $this->session->userdata('id'));
        }
        $row = $qb
            ->get('cd_supervisores a')
            ->num_rows();

        if ($row > 0) {
            exit(json_encode(['erro' => 'O vínculo entre Diretoria de Ensino e Supervisor(a) selecionados já existe! Para vincular novas escolas, utilize o botão vincular escolas.']));
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_supervisores b', "b.id_escola = a.id AND b.turno = 'M'", 'left');
        if ($idDiretoria) {
            $qb->where('a.id_diretoria', $idDiretoria);
        }
        $rowsManha = $qb
            ->where('b.id', null)
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('cd_escolas a')
            ->result();

        $unidadesManha = [];
        foreach ($rowsManha as $rowManha) {
            $unidadesManha[$rowManha->id] = $rowManha->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_supervisores b', "b.id_escola = a.id AND b.turno = 'T'", 'left');
        if ($idDiretoria) {
            $qb->where('a.id_diretoria', $idDiretoria);
        }
        $rowsTarde = $qb
            ->where('b.id', null)
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('cd_escolas a')
            ->result();

        $unidadesTarde = [];
        foreach ($rowsTarde as $rowTarde) {
            $unidadesTarde[$rowTarde->id] = $rowTarde->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_supervisores b', "b.id_escola = a.id AND b.turno = 'N'", 'left');
        if ($idDiretoria) {
            $qb->where('a.id_diretoria', $idDiretoria);
        }
        $rowsNoite = $qb
            ->where('b.id', null)
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('cd_escolas a')
            ->result();

        $unidadesNoite = [];
        foreach ($rowsNoite as $rowNoite) {
            $unidadesNoite[$rowNoite->id] = $rowNoite->nome;
        }

        $data['id_manha'] = form_multiselect('id[M]', $unidadesManha, [], 'id="id_manha" class="demo2" size="8"');
        $data['id_tarde'] = form_multiselect('id[T]', $unidadesTarde, [], 'id="id_tarde" class="demo2" size="8"');
        $data['id_noite'] = form_multiselect('id[N]', $unidadesNoite, [], 'id="id_noite" class="demo2" size="8"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $arrBusca);
        $busca = $arrBusca['busca'] ?? [];

        $qb = $this->db
            ->select('a.nome, d.nome AS supervisor')
            ->select("(CASE c.turno WHEN 'M' THEN 1 WHEN 'T' THEN 2 WHEN 'N' THEN 3 ELSE 4 END) AS ordem_turno", false)
            ->select('b.nome AS escola, a.id, c.turno, c.id_supervisor')
            ->join('cd_escolas b', 'b.id_diretoria = a.id')
            ->join('cd_supervisores c', 'c.id_escola = b.id')
            ->join('usuarios d', 'd.id = c.id_supervisor')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($busca['depto'])) {
            $qb->where('a.depto', $busca['depto']);
        }
        if (!empty($busca['diretoria'])) {
            $qb->where('a.id', $busca['diretoria']);
        }
        if (!empty($busca['supervisor'])) {
            $qb->where('c.id_supervisor', $busca['supervisor']);
        }
        $sql = $qb
            ->group_by(['a.id', 'c.id_supervisor', 'c.turno', 'b.id '])
            ->order_by('a.id', 'asc')
            ->order_by('c.id_supervisor', 'asc')
            ->order_by('c.turno', 'asc')
            ->get_compiled_select('cd_diretorias a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $this->load->model('cd_supervisor_model', 'CdSupervisorModel');
        $turnos = $this->CdSupervisorModel::TURNOS;

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->supervisor,
                $turnos[$row->turno] ?? null,
                $row->escola,
                '<button type="button" class="btn btn-sm btn-info" onclick="editSupervisores(\'' . $row->id . '\', \'' . $row->id_supervisor . '\')" title="Vincular escolas"><i class="glyphicon glyphicon-plus"></i> Vincular escolas</button>
                 <button type="button" class="btn btn-sm btn-danger" onclick="deleteSupervisores(\'' . $row->id . '\', \'' . $row->id_supervisor . '\')" title="Desvincular escolas"><i class="glyphicon glyphicon-minus"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $empresa = $this->session->userdata('empresa');
        $idDiretoria = $this->input->post('diretoria');
        $idSupervisor = $this->input->post('supervisor');

        $row = $this->db
            ->select('d.depto, c.id_diretoria, d.nome AS diretoria', false)
            ->select('b.id_supervisor, a.nome AS supervisor, a.depto AS id_depto', false)
            ->join('cd_supervisores b', 'b.id_supervisor = a.id')
            ->join('cd_escolas c', 'c.id = b.id_escola')
            ->join('cd_diretorias d', 'd.id = c.id_diretoria')
            ->where('a.id_empresa', $empresa)
            ->where('a.id', $idSupervisor)
            ->where('d.id', $idDiretoria)
            ->get('usuarios a')
            ->row();

        $filtro = [
            'depto' => [$row->id_depto => $row->depto],
            'diretoria' => [$row->id_diretoria => $row->diretoria],
            'supervisor' => [$row->id_supervisor => $row->supervisor],
        ];

        $data = [];

        $data['depto'] = form_dropdown('', $filtro['depto'], $row->id_depto, 'id="depto" class="form-control input-sm"');
        $data['id_supervisor'] = form_dropdown('id_supervisor', $filtro['supervisor'], $idSupervisor, 'id="id_supervisor" class="form-control input-sm"');
        $data['id_diretoria'] = form_dropdown('id_diretoria', $filtro['diretoria'], $idDiretoria, 'id="id_diretoria" class="form-control input-sm"');

        $rowsManha = $this->db
            ->select('a.id, a.nome, b.id_supervisor')
            ->join('cd_supervisores b', "b.id_escola = a.id AND b.turno = 'M'", 'left')
            ->where('a.id_diretoria', $idDiretoria)
            ->where("(b.id IS NULL OR b.id_supervisor = '$row->id_supervisor')")
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('cd_escolas a')
            ->result();

        $unidadesManha = [];
        $selecionadosManha = [];
        foreach ($rowsManha as $rowManha) {
            $unidadesManha[$rowManha->id] = $rowManha->nome;
            if ($rowManha->id_supervisor) {
                $selecionadosManha[] = $rowManha->id;
            }
        }

        $rowsTarde = $this->db
            ->select('a.id, a.nome, b.id_supervisor')
            ->join('cd_supervisores b', "b.id_escola = a.id AND b.turno = 'T'", 'left')
            ->where('a.id_diretoria', $idDiretoria)
            ->where("(b.id IS NULL OR b.id_supervisor = '$row->id_supervisor')")
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('cd_escolas a')
            ->result();

        $unidadesTarde = [];
        $selecionadosTarde = [];
        foreach ($rowsTarde as $rowTarde) {
            $unidadesTarde[$rowTarde->id] = $rowTarde->nome;
            if ($rowTarde->id_supervisor) {
                $selecionadosTarde[] = $rowTarde->id;
            }
        }

        $rowsNoite = $this->db
            ->select('a.id, a.nome, b.id_supervisor')
            ->join('cd_supervisores b', "b.id_escola = a.id AND b.turno = 'N'", 'left')
            ->where('a.id_diretoria', $idDiretoria)
            ->where("(b.id IS NULL OR b.id_supervisor = '$row->id_supervisor')")
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('cd_escolas a')
            ->result();

        $unidadesNoite = [];
        $selecionadosNoite = [];
        foreach ($rowsNoite as $rowNoite) {
            $unidadesNoite[$rowNoite->id] = $rowNoite->nome;
            if ($rowNoite->id_supervisor) {
                $selecionadosNoite[] = $rowNoite->id;
            }
        }

        $data['id_manha'] = form_multiselect('id[M]', $unidadesManha, $selecionadosManha, 'id="id_manha" class="demo2" size="8"');
        $data['id_tarde'] = form_multiselect('id[T]', $unidadesTarde, $selecionadosTarde, 'id="id_tarde" class="demo2" size="8"');
        $data['id_noite'] = form_multiselect('id[N]', $unidadesNoite, $selecionadosNoite, 'id="id_noite" class="demo2" size="8"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $idDiretoria = $this->input->post('id_diretoria');
        $idSupervisor = $this->input->post('id_supervisor');

        $idEscolasManha = $this->input->post('id_manha');
        $idEscolasTarde = $this->input->post('id_tarde');
        $idEscolasNoite = $this->input->post('id_noite');
        if (is_array($idEscolasManha) == false) {
            $idEscolasManha = [$idEscolasManha];
        }
        if (is_array($idEscolasTarde) == false) {
            $idEscolasTarde = [$idEscolasTarde];
        }
        if (is_array($idEscolasNoite) == false) {
            $idEscolasNoite = [$idEscolasNoite];
        }
        $strEscolasManha = "'" . implode("','", $idEscolasManha) . "'";
        $strEscolasTarde = "'" . implode("','", $idEscolasTarde) . "'";
        $strEscolasNoite = "'" . implode("','", $idEscolasNoite) . "'";

        $delete = "DELETE FROM cd_supervisores
                   WHERE id_supervisor = '$idSupervisor' 
                         AND id_escola IN (SELECT id FROM cd_escolas WHERE id_diretoria = '$idDiretoria')
                         AND ((turno = 'M' AND id_escola NOT IN ($strEscolasManha))
                           OR (turno = 'T' AND id_escola NOT IN ($strEscolasTarde))
                           OR (turno = 'N' AND id_escola NOT IN ($strEscolasNoite)))";
        $this->db->query($delete);
        $this->db->trans_start();

        $dataManha = $this->db
            ->select("'$idSupervisor' AS id_supervisor, a.id AS id_escola, 'M' AS turno", false)
            ->join('cd_supervisores b', "b.id_escola = a.id AND b.id_supervisor = '$idSupervisor' AND b.turno = 'M'", 'left')
            ->where_in('a.id', $idEscolasManha)
            ->where('b.id', null)
            ->get('cd_escolas a')
            ->result_array();

        if ($dataManha) {
            $this->db->insert_batch('cd_supervisores', $dataManha);
        }

        $dataTarde = $this->db
            ->select("'$idSupervisor' AS id_supervisor, a.id AS id_escola, 'T' AS turno", false)
            ->join('cd_supervisores b', "b.id_escola = a.id AND b.id_supervisor = '$idSupervisor' AND b.turno = 'T'", 'left')
            ->where_in('a.id', $idEscolasTarde)
            ->where('b.id', null)
            ->get('cd_escolas a')
            ->result_array();

        if ($dataTarde) {
            $this->db->insert_batch('cd_supervisores', $dataTarde);
        }

        $dataNoite = $this->db
            ->select("'$idSupervisor' AS id_supervisor, a.id AS id_escola, 'N' AS turno", false)
            ->join('cd_supervisores b', "b.id_escola = a.id AND b.id_supervisor = '$idSupervisor' AND b.turno = 'N'", 'left')
            ->where_in('a.id', $idEscolasNoite)
            ->where('b.id', null)
            ->get('cd_escolas a')
            ->result_array();

        if ($dataNoite) {
            $this->db->insert_batch('cd_supervisores', $dataNoite);
        }

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $idDiretoria = $this->input->post('id_diretoria');
        $idSupervisor = $this->input->post('id_supervisor');

        $this->db->trans_start();

        $delete = "DELETE FROM cd_supervisores 
                   WHERE id_supervisor = '$idSupervisor'
                         AND id_escola IN (SELECT id 
                                           FROM cd_escolas 
                                           WHERE id_diretoria = '$idDiretoria')";

        $this->db->query($delete);

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }
}
