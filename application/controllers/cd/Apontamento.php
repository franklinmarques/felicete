<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento extends MY_Controller
{
    public function index()
    {
        $empresa = $this->session->userdata('empresa');

        $departamentos = $this->db
            ->select('DISTINCT(depto) AS nome', false)
            ->where('id_empresa', $empresa)
            ->get('cd_diretorias')
            ->result();

        $data['depto'] = [];
        foreach ($departamentos as $depto) {
            $data['depto'][$depto->nome] = $depto->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_escolas b', 'b.id_diretoria = a.id', 'left')
            ->join('cd_supervisores c', 'c.id_escola = b.id', 'left')
            ->where('a.id_empresa', $empresa);
        if ($this->session->userdata('nivel') == 10) {
            $qb->where('c.id_supervisor', $this->session->userdata('id'));
        }
        $diretorias = $qb
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('cd_diretorias a')
            ->result();

        $data['diretoria'] = ['' => 'Todas'];

        foreach ($diretorias as $diretoria) {
            $data['diretoria'][$diretoria->id] = $diretoria->nome;
        }

        $qb = $this->db
            ->select('d.id, d.nome')
            ->join('cd_diretorias b', 'b.id = a.id_diretoria')
            ->join('cd_supervisores c', 'c.id_escola = a.id')
            ->join('usuarios d', 'd.id = c.id_supervisor')
            ->where('b.id_empresa', $empresa);
        if ($this->session->userdata('nivel') == 10) {
            $qb->where('d.id', $this->session->userdata('id'));
        }
        $supervisores = $qb
            ->order_by('d.nome', 'asc')
            ->get('cd_escolas a')
            ->result();
        if ($this->session->userdata('nivel') == 10 and count($supervisores) > 0) {
            $data['supervisor'] = [];
        } else {
            $data['supervisor'] = ['' => 'Todos'];
        }
        foreach ($supervisores as $supervisor) {
            $data['supervisor'][$supervisor->id] = $supervisor->nome;
        }

        $data['meses'] = [
            '01' => 'Janeiro',
            '02' => 'Fevereiro',
            '03' => 'Março',
            '04' => 'Abril',
            '05' => 'Maio',
            '06' => 'Junho',
            '07' => 'Julho',
            '08' => 'Agosto',
            '09' => 'Setembro',
            '10' => 'Outubro',
            '11' => 'Novembro',
            '12' => 'Dezembro',
        ];
        $data['mes'] = $data['meses'][date('m')];

        $cuidadores = $this->db
            ->select('a.id, d.nome')
            ->join('cd_alocacoes b', 'b.id = a.id_alocacao')
            ->join('cd_cuidadores c', 'c.id = a.id_vinculado')
            ->join('usuarios d', 'd.id = c.id_cuidador')
            ->where('b.id_empresa', $empresa)
            ->where("DATE_FORMAT(b.data, '%Y-%m') =", date('Y-m'))
            ->get('cd_alocados a')
            ->result();
        $data['usuarios'] = ['' => 'selecione...'];
        foreach ($cuidadores as $cuidador) {
            $data['usuarios'][$cuidador->id] = $cuidador->nome;
        }

        $modoPrivilegiado = true;
        $data['modo_privilegiado'] = $modoPrivilegiado;
        $data['depto_atual'] = count($departamentos) > 1 ? '' : 'Cuidadores';
        $data['diretoria_atual'] = '';
        if (in_array($this->session->userdata('nivel'), [9, 10])) {
            $data['supervisor_atual'] = $supervisores[0]->nome ?? '';
        } else {
            $data['supervisor_atual'] = '';
        }

        $data['id_diretoria'] = ['' => 'selecione...'];
        $data['id_escola'] = ['' => 'selecione...'];
        $data['id_alocado'] = ['' => 'selecione...'];

        $this->load->view('cd/apontamento', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_filtro()
    {
        $empresa = $this->session->userdata('empresa');
        $depto = $this->input->post('depto');
        $diretoria = $this->input->post('diretoria');
        $supervisor = $this->input->post('supervisor');

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_escolas b', 'b.id_diretoria = a.id', 'left')
            ->join('cd_supervisores c', 'c.id_escola = b.id', 'left')
            ->where('a.id_empresa', $empresa);
        if ($this->session->userdata('nivel') == 10) {
            $qb->where('c.id_supervisor', $this->session->userdata('id'));
        } elseif (!empty($depto)) {
            $qb->where('a.depto', $depto);
        }
        $rowsDiretorias = $qb
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('cd_diretorias a')
            ->result();
        $filtro['diretoria'] = ['' => 'Todas'];
        foreach ($rowsDiretorias as $rowDiretoria) {
            $filtro['diretoria'][$rowDiretoria->id] = $rowDiretoria->nome;
        }

        $qb = $this->db
            ->select('d.id, d.nome')
            ->join('cd_diretorias b', 'b.id = a.id_diretoria')
            ->join('cd_supervisores c', 'c.id_escola = a.id')
            ->join('usuarios d', 'd.id = c.id_supervisor')
            ->where('b.id_empresa', $empresa);
        if ($this->session->userdata('nivel') == 10) {
            $qb->where('d.id', $this->session->userdata('id'));
        } else {
            if (!empty($depto)) {
                $qb->where('b.depto', $depto);
            }
            if (!empty($diretoria)) {
                $qb->where('b.id', $diretoria);
            }
        }
        $rowsSupervisores = $qb
            ->group_by('c.id_supervisor')
            ->order_by('d.nome', 'asc')
            ->get('cd_escolas a')
            ->result();
        if ($this->session->userdata('nivel') == 10 and count($rowsSupervisores) > 0) {
            $filtro['supervisor'] = [];
        } else {
            $filtro['supervisor'] = ['' => 'Todos'];
        }
        foreach ($rowsSupervisores as $rowSupervisor) {
            $filtro['supervisor'][$rowSupervisor->id] = $rowSupervisor->nome;
        }

        $data['diretoria'] = form_dropdown('diretoria', $filtro['diretoria'], $diretoria, 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['supervisor'] = form_dropdown('supervisor', $filtro['supervisor'], $supervisor, 'class="form-control input-sm"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function alocar_mes()
    {
        // Prepara as variáveis auxiliares
        $empresa = $this->session->userdata('empresa');

        $depto = $this->input->post('depto');

        $idDiretoria = $this->input->post('diretoria');
        $_rowDiretoria = $this->db
            ->select('nome')
            ->get_where('cd_diretorias', ['id' => $idDiretoria])
            ->row();
        $diretoria = $_rowDiretoria->nome ?? '';

        $idSupervisor = $this->input->post('supervisor');
        $_rowSupervisor = $this->db
            ->select('nome')
            ->get_where('usuarios', ['id' => $idSupervisor])
            ->row();
        $supervisor = $_rowSupervisor->nome ?? '';

        $_mes = $this->input->post('mes');
        $_ano = $this->input->post('ano');
        $_dia = $this->input->post('dia');
        if (empty($_dia)) {
            $_dia = '01';
        }
        if (checkdate($_mes, $_dia, $_ano) == false) {
            exit(json_encode(['erro' => 'A data para alocar o mês é inválida.']));
        }
        $_timestamp = strtotime($_dia . '-' . $_mes . '-' . $_ano);
        $mesAno = date('Y-m', $_timestamp);
        $diaMesAno = date('Y-m-d', $_timestamp);

        // Verifica se existem escolas a serem alocadas
        $qb = $this->db
            ->select('a.id')
            ->join('cd_diretorias b', 'b.id = a.id_diretoria')
            ->join('cd_supervisores c', 'c.id_escola = a.id')
            ->where('b.id', $idDiretoria);
        if ($depto) {
            $qb->where('b.depto', $depto);
        }
        if ($idSupervisor) {
            $qb->where('c.id_supervisor', $idSupervisor);
        }
        $escolas = $qb->get('cd_escolas a')->num_rows();

        if (empty($escolas)) {
            exit(json_encode(['erro' => 'Nenhuma escola encontrada para alocação.']));
        }

        // Verifica se alocação já foi realizada
        $qb = $this->db
            ->where('id_empresa', $empresa)
            ->where("DATE_FORMAT(data, '%Y-%m') =", $mesAno)
            ->where('diretoria', $diretoria);
        if ($depto) {
            $qb->where('depto', $depto);
        }
        if ($supervisor) {
            $qb->where('supervisor', $supervisor);
        }
        $alocacao = $qb->get('cd_alocacoes')->num_rows();
        if ($alocacao) {
            exit(json_encode(['erro' => 'A alocação de cuidadores da diretoria ou supervisor(a) selecionados já foi realizada para este mês.']));
        }

        // Prepara subquery de exceção e recuperação do mês alocado
        $sqlAlocacao = "SELECT id, id_empresa, data, depto, diretoria, coordenador, supervisor, municipio
                FROM cd_alocacoes
                WHERE DATE_FORMAT(data, '%Y-%m') = '$mesAno'";

        // Prepara a alocação do mês
        $qb = $this->db
            ->select('a.depto, a.nome AS diretoria, d.nome AS supervisor')
            ->select("'$empresa' AS id_empresa, a.id_coordenador AS coordenador, a.municipio", false)
            ->select("STR_TO_DATE('$diaMesAno', '%Y-%m-%d') AS data", false)
            ->join('cd_escolas b', 'b.id_diretoria = a.id')
            ->join('cd_supervisores c', 'c.id_escola = b.id')
            ->join('usuarios d', 'd.id = c.id_supervisor')
            ->join("($sqlAlocacao) e", 'e.depto = a.depto AND e.diretoria = a.nome AND e.supervisor = d.nome AND e.municipio = a.municipio', 'left')
            ->where('a.id_empresa', $empresa);
        if ($depto) {
            $qb->where('a.depto', $depto);
        }
        if ($idDiretoria) {
            $qb->where('a.id', $idDiretoria);
        }
        if ($idSupervisor) {
            $qb->where('c.id_supervisor', $idSupervisor);
        } else {
            $qb->where('e.id', null);
        }
        $data = $qb
            ->group_by(['a.depto', 'a.id', 'a.id_coordenador'])
            ->order_by('a.depto ASC, a.id ASC, a.id_coordenador ASC')
            ->get('cd_diretorias a')
            ->result_array();
        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum registro encontrado para alocação.']));
        }

        $this->db->trans_start();
        $this->db->insert_batch('cd_alocacoes', $data);

        // Prepara a alocação dos cuidadores e dos alunos
        $data2 = [];
        $data3 = [];

        // Prepara resultado de alunos por turno
        $sqlAlunos = "SELECT t1.*, CAST('M' AS CHAR) AS turno FROM cd_alunos t1 WHERE t1.periodo_manha = 1 AND t1.status IN ('A','N')
              UNION
              SELECT t2.*, CAST('T' AS CHAR) AS turno FROM cd_alunos t2 WHERE t2.periodo_tarde = 1 AND t2.status IN ('A','N')
              UNION
              SELECT t3.*, CAST('N' AS CHAR) AS turno FROM cd_alunos t3 WHERE t3.periodo_noite = 1 AND t3.status IN ('A','N')";

        foreach ($data as $row) {
            // Prepara os dados dos cuidadores por alocacão
            $rows2 = $this->db
                ->select('e.id AS id_alocacao, g.id AS id_vinculado, a.municipio, a.nome AS escola', false)
                ->select("IFNULL(h.nome, 'A contratar/Remanejado') AS cuidador", false)
                ->select('e.supervisor, c.turno')
                ->join('cd_diretorias b', 'b.id = a.id_diretoria')
                ->join('cd_supervisores c', 'c.id_escola = a.id')
                ->join('usuarios d', 'd.id = c.id_supervisor')
                ->join("($sqlAlocacao) e", 'e.id_empresa = b.id_empresa AND e.depto = b.depto AND e.diretoria = b.nome AND e.supervisor = d.nome AND e.municipio = b.municipio')
                ->join('cd_cuidadores g', 'g.id_escola = a.id AND g.turno = c.turno', 'left')
                ->join('usuarios h', 'h.id = g.id_cuidador', 'left')
                ->join("($sqlAlunos) f", 'f.id_escola = a.id AND f.turno = c.turno', 'left')
                ->where('e.id_empresa', $row['id_empresa'])
                ->where('e.data', $row['data'])
                ->where('e.depto', $row['depto'])
                ->where('e.diretoria', $row['diretoria'])
                ->where('e.municipio', $row['municipio'])
                ->where('e.supervisor', $row['supervisor'])
                ->group_by('e.id, h.nome, a.nome, c.turno')
                ->order_by('a.nome', 'asc')
                ->order_by('h.nome', 'asc')
                ->order_by('f.periodo_manha', 'desc')
                ->order_by('f.periodo_tarde', 'desc')
                ->order_by('f.periodo_noite', 'desc')
                ->get('cd_escolas a')
                ->result_array();

            foreach ($rows2 as $row2) {
                $data2[] = $row2;
            }

            // Prepara os dados dos alunos por alocação
            $rows3 = $this->db
                ->select('e.id AS id_alocacao, f.id AS id_aluno, f.nome AS aluno, a.nome AS escola', false)
                ->select('f.hipotese_diagnostica, f.status, e.supervisor, c.turno')
                ->join('cd_diretorias b', 'b.id = a.id_diretoria')
                ->join('cd_supervisores c', 'c.id_escola = a.id')
                ->join('usuarios d', 'd.id = c.id_supervisor')
                ->join("($sqlAlocacao) e", 'e.id_empresa = b.id_empresa AND e.depto = b.depto AND e.diretoria = b.nome AND e.supervisor = d.nome AND e.municipio = b.municipio')
                ->join("($sqlAlunos) f", 'f.id_escola = a.id AND f.turno = c.turno')
                ->where('e.id_empresa', $row['id_empresa'])
                ->where('e.data', $row['data'])
                ->where('e.depto', $row['depto'])
                ->where('e.diretoria', $row['diretoria'])
                ->where('e.municipio', $row['municipio'])
                ->where('e.supervisor', $row['supervisor'])
                ->group_by('e.id, f.id, a.nome, c.turno')
                ->order_by('a.nome', 'asc')
                ->order_by('f.nome', 'asc')
                ->order_by('f.periodo_manha', 'desc')
                ->order_by('f.periodo_tarde', 'desc')
                ->order_by('f.periodo_noite', 'desc')
                ->get('cd_escolas a')
                ->result_array();

            foreach ($rows3 as $row3) {
                $data3[] = $row3;
            }
        }

        if ($data2) {
            $this->db->insert_batch('cd_alocados', $data2);
        }
        if ($data3) {
            $this->db->insert_batch('cd_matriculados', $data3);
        }

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function limpar_mes()
    {
        $post = $this->input->post();

        if ($post['diretoria']) {
            $diretoria = $this->db
                ->select('nome')
                ->where('id', $post['diretoria'])
                ->get('cd_diretorias')
                ->row();
            $post['diretoria'] = $diretoria->nome ?? '';
        }

        if ($post['supervisor']) {
            $supervisor = $this->db
                ->select('nome')
                ->where('id', $post['supervisor'])
                ->get('usuarios')
                ->row();
            $post['supervisor'] = $supervisor->nome ?? '';
        }

        $this->db->trans_start();

        $qb = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where("DATE_FORMAT(data, '%Y-%m') =", $post['ano'] . '-' . $post['mes']);
        if ($post['depto']) {
            $qb->where('depto', $post['depto']);
        }
        $qb->where('diretoria', $post['diretoria']);
        if ($post['supervisor']) {
            $qb->where('supervisor', $post['supervisor']);
        }
        $qb->delete('cd_alocacoes');


        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_novo_cuidador()
    {
        $diretoria = $this->input->post('diretoria');
        $escola = $this->input->post('escola');
        $vinculado = $this->input->post('vinculado');

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_diretorias b', 'b.id = a.id_diretoria');
        if (!empty($diretoria)) {
            $qb->where('b.id', $diretoria);
        }
        $rowsEscolas = $qb
            ->order_by('a.nome')
            ->get('cd_escolas a')
            ->result();

        $escolas = ['' => 'selecione...'];
        foreach ($rowsEscolas as $rowEscola) {
            $escolas[$rowEscola->id] = $rowEscola->nome;
        }

        $qb = $this->db
            ->select('d.id, d.nome')
            ->join('cd_escolas b', 'b.id = a.id_escola')
            ->join('cd_diretorias c', 'c.id = b.id_diretoria')
            ->join('usuarios d', 'd.id = a.id_cuidador');
        if (!empty($escola)) {
            $qb->where('b.id', $escola);
        }
        if (!empty($diretoria)) {
            $qb->where('c.id', $diretoria);
        }
        $rowsVinculados = $qb
            ->order_by('d.nome')
            ->get('cd_cuidadores a')
            ->result();

        $vinculados = ['' => 'selecione...'];
        foreach ($rowsVinculados as $rowVinculado) {
            $vinculados[$rowVinculado->id] = $rowVinculado->nome;
        }

        $data['id_escola'] = form_dropdown('id_escola', $escolas, $escola, 'id="id_escola" class="form-control" onchange="atualizarCuidadores();" autocomplete="off"');
        $data['id_vinculado'] = form_dropdown('id_vinculado', $vinculados, $vinculado, 'class="form-control" autocomplete="off"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_cuidador()
    {
        $empresa = $this->session->userdata('empresa');
        $idEscola = $this->input->post('id_escola');
        $ano = $this->input->post('ano');
        $mes = $this->input->post('mes');

        $this->db->trans_start();

        $sql = "SELECT g.id AS id_alocacao, 
                       a.id AS id_vinculado, 
                       b.nome AS cuidador, 
                       e.nome AS escola, 
                       e.municipio, 
                       d.nome AS supervisor, 
                       a.turno
                FROM cd_cuidadores a
                INNER JOIN usuarios b ON b.id = a.id_cuidador
                INNER JOIN cd_supervisores c ON c.id = a.id_supervisor
                INNER JOIN usuarios d ON d.id = c.id_supervisor
                INNER JOIN cd_escolas e ON e.id = c.id_escola
                INNER JOIN cd_diretorias f ON f.id = e.id_diretoria
                LEFT JOIN cd_alocacoes g 
                          ON g.depto = f.depto
                          AND g.diretoria = f.nome
                          AND g.id_empresa = f.id_empresa
                          AND g.municipio = f.municipio
                          AND g.supervisor = d.nome
                          AND DATE_FORMAT(g.data, '%Y-%m') = '$ano-$mes'
                WHERE e.id = '$idEscola' 
                      AND f.id_empresa = '$empresa'
                      AND NOT EXISTS (SELECT h.id 
                                  FROM cd_alocados h
                                  WHERE h.id_alocacao = g.id AND 
                                        h.cuidador = b.nome AND 
                                        h.escola = e.nome AND 
                                        h.supervisor = g.supervisor AND 
                                        h.turno = a.turno)";

        $data = $this->db->query($sql)->result_array();

        if (count($data) > 0) {
            $this->db->insert_batch('cd_alocados', $data);
        }

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_novo_matriculado()
    {
        $empresa = $this->session->userdata('empresa');
        $diretoria = $this->input->post('diretoria');
        $escola = $this->input->post('escola');

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_diretorias b', 'b.id = a.id_diretoria')
            ->where('id_empresa', $empresa);
        if (!empty($diretoria)) {
            $qb->where('b.id', $diretoria);
        }
        $rowsEscolas = $qb
            ->order_by('a.nome')
            ->get('cd_escolas a')
            ->result();

        $escolas = ['' => 'selecione...'];
        foreach ($rowsEscolas as $rowEscola) {
            $escolas[$rowEscola->id] = $rowEscola->nome;
        }

        $data['id_escola'] = form_dropdown('id_escola', $escolas, $escola, 'id="id_escola" class="form-control" onchange="atualizarCuidadores();" autocomplete="off"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_matriculados()
    {
        $empresa = $this->session->userdata('empresa');
        $idEscola = $this->input->post('id_escola');
        $ano = $this->input->post('ano');
        $mes = $this->input->post('mes');
        $arrTurno = $this->input->post('turno');
        $turno = $arrTurno ? implode("','", $arrTurno) : "''";

        $this->db->trans_start();

        $sql = "SELECT g.id AS id_alocacao, 
                       a.id AS id_aluno, 
                       a.nome AS aluno, 
                       b.nome AS escola, 
                       d.nome AS supervisor,
                       a.hipotese_diagnostica,
                       a.turno
                FROM (SELECT s.*, CAST('M' AS CHAR) AS turno FROM cd_alunos s WHERE s.periodo_manha = 1 AND s.status IN ('A','N')
                      UNION 
                      SELECT s.*, CAST('T' AS CHAR) AS turno FROM cd_alunos s WHERE s.periodo_tarde = 1 AND s.status IN ('A','N')
                      UNION 
                      SELECT s.*, CAST('N' AS CHAR) AS turno FROM cd_alunos s WHERE s.periodo_noite = 1 AND s.status IN ('A','N')) a
                INNER JOIN cd_escolas b ON b.id = a.id_escola
                INNER JOIN cd_supervisores c ON c.id_escola = b.id
                INNER JOIN usuarios d ON d.id = c.id_supervisor
                INNER JOIN cd_diretorias f ON f.id = b.id_diretoria
                LEFT JOIN cd_alocacoes g 
                          ON g.depto = f.depto
                          AND g.diretoria = f.nome
                          AND g.id_empresa = f.id_empresa
                          AND g.municipio = f.municipio
                          AND g.supervisor = d.nome
                          AND DATE_FORMAT(g.data, '%Y-%m') = '$ano-$mes'
                WHERE f.id_empresa = '$empresa'
                      AND b.id = '$idEscola'
                      AND a.turno IN ('$turno')
                      AND NOT EXISTS (SELECT h.id 
                                  FROM cd_matriculados h
                                  WHERE h.id_alocacao = g.id AND
                                        h.id_aluno = a.id AND 
                                        h.aluno = a.nome AND 
                                        h.escola = b.nome AND 
                                        h.supervisor = g.supervisor AND 
                                        h.turno = a.turno) 
                GROUP BY a.id, a.turno";

        $data = $this->db->query($sql)->result_array();

        if (count($data) > 0) {
            $this->db->insert_batch('cd_matriculados', $data);
        }

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_config()
    {
        $busca = $this->input->post();

        $qb = $this->db
            ->select("a.id, DATE_FORMAT(a.data, '%Y') AS mes, DATE_FORMAT(a.data, '%Y') AS ano, e.nome AS supervisor", false)
            ->select('a.diretoria, a.id AS id_alocacao, 0 AS total_faltas, 0 AS total_faltas_justificadas', false)
            ->select('0 AS turnover_substituicao, 0 AS turnover_aumento_quadro, 0 AS turnover_desligamento_empresa, 0 AS turnover_desligamento_solicitacao', false)
            ->select('0 AS intercorrencias_diretoria, 0 AS intercorrencias_cuidador, 0 AS intercorrencias_alunos, 0 AS acidentes_trabalho', false)
            ->select('0 AS total_escolas, 0 AS total_alunos, 0 AS dias_letivos', false)
            ->select('0 AS total_cuidadores, 0 AS total_cuidadores_cobrados, 0 AS total_cuidadores_ativos, 0 AS total_cuidadores_afastados', false)
            ->select('0 AS total_supervisores, 0 AS total_supervisores_cobrados, 0 AS total_supervisores_ativos, 0 AS total_supervisores_afastados', false)
            ->select('0 AS faturamento_projetado, 0 AS faturamento_realizado', false)
            ->join('cd_diretorias b', 'b.nome = a.diretoria AND b.depto = a.depto')
            ->join('cd_escolas c', 'c.id_diretoria = b.id')
            ->join('cd_supervisores d', 'd.id_escola = c.id')
            ->join('usuarios e', 'e.id = d.id_supervisor');
        if (!empty($busca['depto'])) {
            $qb->where('a.depto', $busca['depto']);
        }
        if (!empty($busca['diretoria'])) {
            $qb->where('b.id', $busca['diretoria']);
        }
        if (!empty($busca['supervisor'])) {
            $qb->where('d.id_supervisor', $busca['supervisor']);
        }
        $alocacao = $qb
            ->where("DATE_FORMAT(a.data, '%Y-%m') =", $busca['ano'] . '-' . $busca['mes'])
            ->group_by('a.id')
            ->get('cd_alocacoes a')
            ->row();

        if (empty($alocacao)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Nenhuma alocação encontrada neste mês']));
        }

        $data = $this->db
            ->select("*, '$alocacao->mes' AS mes, '$alocacao->ano' AS ano", false)
            ->where('id_alocacao', $alocacao->id)
            ->where('supervisor', $alocacao->supervisor)
            ->get('cd_observacoes')
            ->row();

        if (empty($data)) {
            $data = $alocacao;
            unset($data->id);
        }
        if ($data->faturamento_projetado) {
            $data->faturamento_projetado = number_format($data->faturamento_projetado, 2, ',', '.');
        }
        if ($data->faturamento_realizado) {
            $data->faturamento_realizado = number_format($data->faturamento_realizado, 2, ',', '.');
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_config()
    {
        $busca = $this->input->post();

        $row = $this->db
            ->select('a.nome AS diretoria, a.depto, d.nome AS supervisor', false)
            ->join('cd_escolas b', 'b.id_diretoria = a.id')
            ->join('cd_supervisores c', 'c.id_escola = b.id')
            ->join('usuarios d', 'd.id = c.id_supervisor')
            ->where('a.id', $busca['diretoria'])
            ->where('c.id_supervisor', $busca['supervisor'])
            ->get('cd_diretorias a')
            ->row();

        $faltas = $this->db
            ->select('a.id, 0 AS total_escolas, 0 AS total_alunos', false)
            ->select('0 AS total_cuidadores, 0 AS total_cuidadores_cobrados', false)
            ->select('0 AS total_cuidadores_ativos, 0 AS total_cuidadores_afastados', false)
            ->select('0 AS total_supervisores, 0 AS total_supervisores_cobrados', false)
            ->select('0 AS total_supervisores_ativos, 0 AS total_supervisores_afastados', false)
            ->select('0 AS faturamento_projetado, 0 AS faturamento_realizado', false)
            ->select("COUNT(CASE c.status WHEN 'FA' THEN c.status END) AS total_faltas_justificadas", false)
            ->select("COUNT(CASE c.status WHEN 'FS' THEN c.status END) AS total_faltas", false)
            ->select("COUNT(CASE c.status WHEN 'ID' THEN c.status END) AS intercorrencias_diretoria", false)
            ->select("COUNT(CASE c.status WHEN 'IC' THEN c.status END) AS intercorrencias_cuidador", false)
            ->select("COUNT(CASE c.status WHEN 'IA' THEN c.status END) AS intercorrencias_alunos", false)
            ->select("COUNT(CASE c.status WHEN 'AT' THEN c.status END) AS acidentes_trabalho", false)
            ->join('cd_alocados b', 'b.id_alocacao = a.id')
            ->join('cd_apontamentos c', 'c.id_alocado = b.id', 'left')
            ->where("DATE_FORMAT(a.data, '%Y-%m') =", $busca['ano'] . '-' . $busca['mes'])
            ->where('a.depto', $row->depto)
            ->where('a.diretoria', $row->diretoria)
            ->where('a.supervisor', $row->supervisor)
            ->group_by('a.id')
            ->get('cd_alocacoes a')
            ->row();

        $faltas->total_escolas = $this->db
            ->select('DISTINCT(escola)', false)
            ->where('id_alocacao', $faltas->id)
            ->get('cd_alocados')
            ->num_rows();

        $faltas->total_alunos = $this->db
            ->select('DISTINCT(aluno)', false)
            ->where('id_alocacao', $faltas->id)
            ->get('cd_matriculados')
            ->num_rows();

        $faltas->total_cuidadores_ativos = $this->db
            ->select('DISTINCT(cuidador)', false)
            ->where('id_alocacao', $faltas->id)
            ->get('cd_alocados')
            ->num_rows();
        $faltas->total_cuidadores_cobrados = $faltas->total_cuidadores_ativos;

        $faltas->total_supervisores_ativos = $this->db
            ->select('DISTINCT(a.id_supervisor)', false)
            ->join('cd_escolas b', 'b.id = a.id_escola')
            ->join('cd_diretorias c', 'c.id = b.id_diretoria')
            ->join('cd_supervisores d', 'd.id_escola = b.id')
            ->where('c.id', $busca['diretoria'])
            ->where('d.id_supervisor', $busca['supervisor'])
            ->get('cd_supervisores a')
            ->num_rows();
        $faltas->total_supervisores_cobrados = $faltas->total_supervisores_ativos;

        $sqlData = "SELECT z.dias - FLOOR(z.dias / 6) - z.feriados AS dias_uteis
                    FROM (SELECT DAY(LAST_DAY(x.data)) - FLOOR((DAY(LAST_DAY(x.data)) + WEEKDAY(x.data)) / 7) AS dias, 
                                 IFNULL(v.feriado, 0) AS feriados
                          FROM (SELECT '{$busca['ano']}-{$busca['mes']}-01' as data) x
                          LEFT JOIN (SELECT data, IF(SUM(status = 'FE') > 0, 1, 0) AS feriado 
                                     FROM cd_apontamentos 
                                     GROUP BY YEAR(data), MONTH(data), id) v
                                    ON DATE_FORMAT(v.data, '%Y-%m') = DATE_FORMAT(x.data, '%Y-%m')) z";
        $diasLetivos = $this->db->query($sqlData)->row();
        $faltas->dias_letivos = $diasLetivos->dias_uteis;
        $data = $faltas;

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_config()
    {
        $data = $this->input->post();
        $id = $data['id'];
        unset($data['id']);

        $camposAlocacao = ['depto', 'diretoria', 'mes', 'ano'];
        foreach ($camposAlocacao as $campoAlocacao) {
            if (isset($data[$campoAlocacao])) {
                unset($data[$campoAlocacao]);
            }
        }

        foreach ($data as $k => $row) {
            if (strlen($row) == 0) {
                $data[$k] = null;
            }
        }

        $supervisor = $this->db
            ->select('nome')
            ->where('id', $data['supervisor'])
            ->get('usuarios')
            ->row();

        $data['id_supervisor'] = $data['supervisor'];
        $data['supervisor'] = $supervisor->nome ?? null;
        if ($data['faturamento_projetado']) {
            $data['faturamento_projetado'] = str_replace(['.', ','], ['', '.'], $data['faturamento_projetado']);
        }
        if ($data['faturamento_realizado']) {
            $data['faturamento_realizado'] = str_replace(['.', ','], ['', '.'], $data['faturamento_realizado']);
        }

        if ($id) {
            $status = $this->db->update('cd_observacoes', $data, ['id' => $id]);
        } else {
            $status = $this->db->insert('cd_observacoes', $data);
        }

        echo json_encode(['status' => $status !== false]);
    }
}
