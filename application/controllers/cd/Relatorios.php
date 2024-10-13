<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Relatorios extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        setlocale(LC_ALL, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
        date_default_timezone_set('America/Sao_Paulo');
    }

    //--------------------------------------------------------------------

    public function index()
    {
        $this->funcionarios();
    }

    //--------------------------------------------------------------------

    public function funcionarios($pdf = false)
    {
        $data = $this->input->get();

        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $supervisor = $this->input->get('supervisor');
        $diretoria = $this->input->get('diretoria');
        $departamento = $this->input->get('departamento');

        $qb = $this->db
            ->select('a.nome AS supervisor, d.nome AS diretoria, d.depto, d.contrato')
            ->join('cd_supervisores b', 'b.id_supervisor = a.id', 'left')
            ->join('cd_escolas c', 'c.id = b.id_escola', 'left')
            ->join('cd_diretorias d', 'd.id = c.id_diretoria', 'left');
        if ($supervisor) {
            $qb->where('a.id', $supervisor);
        }
        if ($diretoria) {
            $qb->where('d.id', $diretoria);
        }
        if ($departamento) {
            $qb->where('d.depto', $departamento);
        }
        $row = $qb
            ->get('usuarios a')
            ->row();

        $data['departamento'] = $departamento ? $row->depto : '';
        $data['diretoria'] = $diretoria ? $row->diretoria : '';
        $data['supervisor'] = $supervisor ? $row->supervisor : '';
        $data['contrato'] = $row->contrato ?? '';

        $data['postos'] = false;
        if (!empty($data['area'])) {
            if (strpos($data['area'], 'Ipesp') !== false) {
                $data['postos'] = true;
            }
        }

        $data['dias'] = date('t', mktime(0, 0, 0, $data['mes'], 1, $data['ano']));
        $this->load->library('Calendar');
        $data['mes_nome'] = $this->calendar->get_month_name($data['mes']);
        $data['calculo_totalizacao'] = $data['calculo_totalizacao'] ?? '1';
        $data['apontamentos'] = $this->ajaxList();

        $sql = "SELECT h.numero, h.nome 
                FROM (SELECT @rownum:= @rownum + 1 AS numero, s.data, s.id_cuidador_sub, s.nome 
                      FROM (SELECT a.id_cuidador_sub, b.id, a.data, d.nome 
                            FROM cd_apontamentos a 
                            INNER JOIN cd_alocados b ON b.id = a.id_alocado 
                            INNER JOIN cd_alocacoes c ON c.id = b.id_alocacao 
                            LEFT JOIN usuarios d ON d.id = a.id_cuidador_sub 
                            WHERE a.id_cuidador_sub IS NOT NULL 
                            GROUP BY a.id_cuidador_sub 
                            ORDER BY d.nome) s, 
                           (SELECT @rownum:= 0) x) h
                WHERE DATE_FORMAT(h.data, '%Y-%m') = '{$data['ano']}-{$data['mes']}'";
        $legendas = $this->db->query($sql)->result();

        $data['legendas'] = [];
        foreach ($legendas as $legenda) {
            $data['legendas'][$legenda->numero] = $legenda->nome;
        }
        $data['funcionarios'] = $this->ajaxFuncionarios();
        $data['observacoes'] = $this->ajaxObservacoes();
        $data['is_pdf'] = $pdf;
        $data['query_string'] = 'q?' . http_build_query($this->input->get());

        if ($pdf) {
            return $this->load->view('cd/relatorio', $data, true);
        }
        $this->load->view('cd/relatorio', $data);
    }

    //--------------------------------------------------------------------

    public function escolas($pdf = false)
    {
        if ($pdf !== true) {
            $pdf = false;
        }
        $data = $this->input->get();

        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $supervisor = $this->input->get('supervisor');
        $diretoria = $this->input->get('diretoria');
        $departamento = $this->input->get('departamento');

        $qb = $this->db
            ->select('a.nome AS supervisor, d.nome AS diretoria, d.depto, d.contrato')
            ->join('cd_supervisores b', 'b.id_supervisor = a.id', 'left')
            ->join('cd_escolas c', 'c.id = b.id_escola', 'left')
            ->join('cd_diretorias d', 'd.id = c.id_diretoria', 'left');
        if ($supervisor) {
            $qb->where('a.id', $supervisor);
        }
        if ($diretoria) {
            $qb->where('d.id', $diretoria);
        }
        if ($departamento) {
            $qb->where('d.depto', $departamento);
        }
        $row = $qb
            ->get('usuarios a')
            ->row();

        $data['departamento'] = $departamento ? $row->depto : '';
        $data['diretoria'] = $diretoria ? $row->diretoria : '';
        $data['supervisor'] = $supervisor ? $row->supervisor : '';
        $data['contrato'] = $row->contrato ?? '';

        $data['postos'] = false;
        if (!empty($data['area'])) {
            if (strpos($data['area'], 'Ipesp') !== false) {
                $data['postos'] = true;
            }
        }

        $data['dias'] = date('t', mktime(0, 0, 0, $data['mes'], 1, $data['ano']));
        $this->load->library('Calendar');
        $data['mes_nome'] = $this->calendar->get_month_name($data['mes']);
        $data['calculo_totalizacao'] = $data['calculo_totalizacao'] ?? '1';
        $data['apontamentos'] = $this->ajaxList();

        $sql = "SELECT h.numero, h.nome 
                FROM (SELECT @rownum:= @rownum + 1 AS numero, s.data, s.id_cuidador_sub, s.nome 
                      FROM (SELECT a.id_cuidador_sub, b.id, a.data, d.nome 
                            FROM cd_apontamentos a 
                            INNER JOIN cd_alocados b ON b.id = a.id_alocado 
                            INNER JOIN cd_alocacoes c ON c.id = b.id_alocacao 
                            LEFT JOIN usuarios d ON d.id = a.id_cuidador_sub 
                            WHERE a.id_cuidador_sub IS NOT NULL 
                            GROUP BY a.id_cuidador_sub 
                            ORDER BY d.nome) s, 
                           (SELECT @rownum:= 0) x) h
                WHERE DATE_FORMAT(h.data, '%Y-%m') = '{$data['ano']}-{$data['mes']}'";
        $legendas = $this->db->query($sql)->result();

        $data['legendas'] = [];
        foreach ($legendas as $legenda) {
            $data['legendas'][$legenda->numero] = $legenda->nome;
        }
        $data['funcionarios'] = $this->ajaxFuncionarios();
        $data['observacoes'] = $this->ajaxObservacoes();
        $data['is_pdf'] = $pdf;
        $data['query_string'] = 'q?' . http_build_query($this->input->get());

        if ($pdf) {
            return $this->load->view('cd/relatorio_escolas', $data, true);
        }
        $this->load->view('cd/relatorio_escolas', $data);
    }

    //--------------------------------------------------------------------

    public function insumos($pdf = false)
    {
        if ($pdf !== true) {
            $pdf = false;
        }
        $data = $this->input->get();

        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $supervisor = $this->input->get('supervisor');
        $diretoria = $this->input->get('diretoria');
        $departamento = $this->input->get('departamento');

        $qb = $this->db
            ->select('a.nome AS supervisor, d.nome AS diretoria, d.depto, d.contrato')
            ->join('cd_supervisores b', 'b.id_supervisor = a.id', 'left')
            ->join('cd_escolas c', 'c.id = b.id_escola', 'left')
            ->join('cd_diretorias d', 'd.id = c.id_diretoria', 'left');
        if ($supervisor) {
            $qb->where('a.id', $supervisor);
        }
        if ($diretoria) {
            $qb->where('d.id', $diretoria);
        }
        if ($departamento) {
            $qb->where('d.depto', $departamento);
        }
        $row = $qb
            ->get('usuarios a')
            ->row();

        $data['departamento'] = $departamento ? $row->depto : '';
        $data['diretoria'] = $diretoria ? $row->diretoria : '';
        $data['supervisor'] = $supervisor ? $row->supervisor : '';
        $data['contrato'] = $row->contrato ?? '';

        $data['postos'] = false;
        if (!empty($data['area'])) {
            if (strpos($data['area'], 'Ipesp') !== false) {
                $data['postos'] = true;
            }
        }

        $data['dias'] = date('t', mktime(0, 0, 0, $data['mes'], 1, $data['ano']));
        $this->load->library('Calendar');
        $data['mes_nome'] = $this->calendar->get_month_name($data['mes']);
        $data['calculo_totalizacao'] = $data['calculo_totalizacao'] ?? '1';
        $data['apontamentos'] = $this->ajaxList();

        $sql = "SELECT h.numero, h.nome 
                FROM (SELECT @rownum:= @rownum + 1 AS numero, s.data, s.id_cuidador_sub, s.nome 
                      FROM (SELECT a.id_cuidador_sub, b.id, a.data, d.nome 
                            FROM cd_apontamentos a 
                            INNER JOIN cd_alocados b ON b.id = a.id_alocado 
                            INNER JOIN cd_alocacoes c ON c.id = b.id_alocacao 
                            LEFT JOIN usuarios d ON d.id = a.id_cuidador_sub 
                            WHERE a.id_cuidador_sub IS NOT NULL 
                            GROUP BY a.id_cuidador_sub 
                            ORDER BY d.nome) s, 
                           (SELECT @rownum:= 0) x) h
                WHERE DATE_FORMAT(h.data, '%Y-%m') = '{$data['ano']}-{$data['mes']}'";
        $legendas = $this->db->query($sql)->result();

        $data['legendas'] = [];
        foreach ($legendas as $legenda) {
            $data['legendas'][$legenda->numero] = $legenda->nome;
        }
        $data['funcionarios'] = $this->ajaxFuncionarios();
        $insumos = $this->ajaxInsumos();
        $data['titulos'] = $insumos['titulos'];
        $data['insumos'] = $insumos['registros'];
        $data['is_pdf'] = $pdf;
        $data['query_string'] = 'q?' . http_build_query($this->input->get());

        if ($pdf) {
            return $this->load->view('cd/relatorio_insumos', $data, true);
        }
        $this->load->view('cd/relatorio_insumos', $data);
    }

    //--------------------------------------------------------------------

    private function ajaxList(): array
    {
        $busca = $this->input->get();

        $sql = 'SELECT s.escola, 
                       s.municipio,
                       s.turno,
                       s.nome,
                       s.numero,
                       s.dia_01,
                       s.dia_02,
                       s.dia_03,
                       s.dia_04,
                       s.dia_05,
                       s.dia_06,
                       s.dia_07,
                       s.dia_08,
                       s.dia_09,
                       s.dia_10,
                       s.dia_11,
                       s.dia_12,
                       s.dia_13,
                       s.dia_14,
                       s.dia_15,
                       s.dia_16,
                       s.dia_17,
                       s.dia_18,
                       s.dia_19,
                       s.dia_20,
                       s.dia_21,
                       s.dia_22,
                       s.dia_23,
                       s.dia_24,
                       s.dia_25,
                       s.dia_26,
                       s.dia_27,
                       s.dia_28,
                       s.dia_29,
                       s.dia_30,
                       s.dia_31,
                       s.sub_01,
                       s.sub_02,
                       s.sub_03,
                       s.sub_04,
                       s.sub_05,
                       s.sub_06,
                       s.sub_07,
                       s.sub_08,
                       s.sub_09,
                       s.sub_10,
                       s.sub_11,
                       s.sub_12,
                       s.sub_13,
                       s.sub_14,
                       s.sub_15,
                       s.sub_16,
                       s.sub_17,
                       s.sub_18,
                       s.sub_19,
                       s.sub_20,
                       s.sub_21,
                       s.sub_22,
                       s.sub_23,
                       s.sub_24,
                       s.sub_25,
                       s.sub_26,
                       s.sub_27,
                       s.sub_28,
                       s.sub_29,
                       s.sub_30,
                       s.sub_31
                FROM (SELECT b.nome AS escola, 
                             c.municipio, 
                             a.turno, 
                             d.nome, 
                             d.rownum AS numero,                            
                             ';
        for ($i = 1; $i <= 31; $i++) {
            $dia = str_pad($i, 2, '0', STR_PAD_LEFT);
            if (strtotime("{$busca['ano']}-{$busca['mes']}-$dia") <= strtotime(date('Y-m-d'))) {
                $sql .= "(SELECT h.status
                          FROM cd_apontamentos h
                          LEFT JOIN usuarios k ON
                                    k.id = h.id_cuidador_sub
                          WHERE h.id_alocado = e.id AND 
                                DATE_FORMAT(h.data, '%Y-%m') = DATE_FORMAT(f.data, '%Y-%m') AND 
                                DATE_FORMAT(h.data, '%d') = '$dia') AS dia_$dia,
                         (CASE WHEN d.id = g.id_cuidador_sub THEN d.rownum END) AS sub_$dia,
                         (SELECT h.rownum 
                          FROM (SELECT @rownum_$dia:= @rownum_$dia + 1 AS rownum, s.data, s.id_cuidador_sub, s.id
                               FROM (SELECT a.id_cuidador_sub, b.id, a.data 
                                     FROM cd_apontamentos a 
                                     INNER JOIN cd_alocados b ON b.id = a.id_alocado 
                                     INNER JOIN cd_alocacoes c ON c.id = b.id_alocacao 
                                     LEFT JOIN usuarios d ON d.id = a.id_cuidador_sub 
                                     WHERE a.id_cuidador_sub IS NOT NULL 
                                     GROUP BY a.id_cuidador_sub 
                                     ORDER BY d.nome) s, 
                                    (SELECT @rownum_$dia:= 0) x) h
                          WHERE h.id = e.id AND
                                DATE_FORMAT(h.data, '%Y-%m') = DATE_FORMAT(f.data, '%Y-%m') AND 
                                DATE_FORMAT(h.data, '%d') = '$dia') AS ub_$dia,";
            } else {
                $sql .= "'' AS dia_$dia, '' AS sub_$dia, ";
            }
        }
        $sql .= "d.nome AS nome_cuidador
                 FROM cd_cuidadores a
                 INNER JOIN cd_escolas b ON 
                            b.id = a.id_escola
                 INNER JOIN cd_diretorias c ON 
                            c.id = b.id_diretoria
                 INNER JOIN (SELECT @rownum:= @rownum + 1 AS rownum, a.* 
                             FROM (SELECT b.*
                                   FROM cd_cuidadores a
                                   INNER JOIN usuarios b ON b.id = a.id_cuidador
                                   GROUP BY a.id_cuidador
                                   ORDER BY b.nome) a, (SELECT @rownum:= 0) s) d ON 
                            d.id = a.id_cuidador
                 INNER JOIN cd_alocados e ON 
                            e.id_vinculado = a.id
                 INNER JOIN cd_alocacoes f ON 
                            f.id = e.id_alocacao
                 LEFT JOIN cd_apontamentos g ON 
                           g.id_alocado = e.id AND 
                           DATE_FORMAT(g.data, '%Y-%m') = DATE_FORMAT(f.data, '%Y-%m')
                 LEFT JOIN cd_supervisores h ON
                           h.id_escola = b.id
                 WHERE c.id_empresa = {$this->session->userdata('empresa')} AND 
                            DATE_FORMAT(f.data, '%Y-%m') = '{$busca['ano']}-{$busca['mes']}'";
        if (!empty($busca['depto'])) {
            $sql .= " AND c.depto = '{$busca['depto']}'";
        }
        if (!empty($busca['diretoria'])) {
            $sql .= " AND c.id = '{$busca['diretoria']}'";
        }
        if (!empty($busca['supervisor'])) {
            $sql .= " AND h.id_supervisor = '{$busca['supervisor']}'";
        }
        $sql .= ' GROUP BY a.id) s ORDER BY s.escola ASC';
        $data = $this->db->query($sql)->result();

        return $data ?: [];
    }

    //--------------------------------------------------------------------

    private function ajaxFuncionarios(): array
    {
        $busca = $this->input->get();

        $sql = 'SELECT s.id,
                       s.nome,
                       s.municipio,
                       s.turno,
                       s.num_turno,
                       s.dia_01,
                       s.dia_02,
                       s.dia_03,
                       s.dia_04,
                       s.dia_05,
                       s.dia_06,
                       s.dia_07,
                       s.dia_08,
                       s.dia_09,
                       s.dia_10,
                       s.dia_11,
                       s.dia_12,
                       s.dia_13,
                       s.dia_14,
                       s.dia_15,
                       s.dia_16,
                       s.dia_17,
                       s.dia_18,
                       s.dia_19,
                       s.dia_20,
                       s.dia_21,
                       s.dia_22,
                       s.dia_23,
                       s.dia_24,
                       s.dia_25,
                       s.dia_26,
                       s.dia_27,
                       s.dia_28,
                       s.dia_29,
                       s.dia_30,
                       s.dia_31
                FROM (SELECT a.id,
                             d.nome,
                             f.municipio,
                             c.turno,';
        for ($i = 1; $i <= 31; $i++) {
            $dia = str_pad($i, 2, '0', STR_PAD_LEFT);
            if (strtotime("{$busca['ano']}-{$busca['mes']}-$dia") <= strtotime(date('Y-m-d'))) {
                $sql .= "(SELECT CASE WHEN (h.status = 'FE' OR h.data <= CURDATE())
                                      THEN CONCAT('[', GROUP_CONCAT(
                                                CONCAT('\"', h.id, '\",'), 
                                                CONCAT('\"', IFNULL(h.id_cuidador_sub, ''), '\",'), 
                                                CONCAT('\"', IFNULL(h.qtde_dias, ''), '\",'), 
                                                CONCAT('\"', IFNULL(DATE_FORMAT(h.apontamento_asc, '%H:%i'), ''), '\",'), 
                                                CONCAT('\"', IFNULL(DATE_FORMAT(h.apontamento_desc, '%H:%i'), ''), '\",'), 
                                                CONCAT('\"', IFNULL(h.saldo, ''), '\",'), 
                                                CONCAT('\"', IFNULL(h.observacoes, ''), '\",'), 
                                                CONCAT('\"', IFNULL(h.status, ''), '\",'), 
                                                CONCAT('\"', IFNULL(k.nome, ''), '\"')
                                           ),']') 
                                      ELSE '[\"\"]' END
                          FROM cd_apontamentos h
                          INNER JOIN cd_alocados i ON 
                                     i.id = h.id_alocado
                          LEFT JOIN cd_cuidadores j ON
                                    j.id = i.id_vinculado
                          LEFT JOIN usuarios k ON
                                    k.id = h.id_cuidador_sub
                          WHERE h.id_alocado = a.id AND 
                                DATE_FORMAT(h.data, '%Y-%m') = DATE_FORMAT(b.data, '%Y-%m') AND 
                                DATE_FORMAT(h.data, '%d') = '$dia') AS dia_$dia, ";
            } else {
                $sql .= "'' AS dia_$dia, ";
            }
        }
        $sql .= " CASE c.turno WHEN 'M' THEN 1
                               WHEN 'T' THEN 2
                               WHEN 'N' THEN 3 
                               ELSE 0 END AS num_turno
                      FROM cd_alocados a 
                      INNER JOIN cd_alocacoes b ON 
                                 b.id = a.id_alocacao
                      INNER JOIN cd_cuidadores c ON 
                      c.id = a.id_vinculado
                      INNER JOIN usuarios d ON
                      d.id = c.id_cuidador
                      INNER JOIN cd_escolas e ON 
                      e.id = c.id_escola
                      INNER JOIN cd_diretorias f ON 
                                 f.id = e.id_diretoria
                      LEFT JOIN cd_supervisores g ON
                                g.id_escola = e.id
                      WHERE f.id_empresa = {$this->session->userdata('empresa')} AND 
                            DATE_FORMAT(b.data, '%Y-%m') = '{$busca['ano']}-{$busca['mes']}'";
        if (!empty($busca['depto'])) {
            $sql .= " AND f.depto = '{$busca['depto']}'";
        }
        if (!empty($busca['diretoria'])) {
            $sql .= " AND f.id = '{$busca['diretoria']}'";
        }
        if (!empty($busca['supervisor'])) {
            $sql .= " AND g.id_supervisor = '{$busca['supervisor']}'";
        }
        $sql .= ') s';
        $data = $this->db->query($sql)->result();

        return $data ?: [];
    }

    //--------------------------------------------------------------------

    private function ajaxInsumos(): array
    {
        $depto = $this->input->get('depto');
        $diretoria = $this->input->get('diretoria');
        $supervisor = $this->input->get('supervisor');
        $mes = $this->input->get('mes');
        $ano = $this->input->get('ano');

        $sqlColunas = "SELECT GROUP_CONCAT(CONCAT(' SUM(IF(h.id = ',  s.id, ', g.qtde, NULL)) AS \'', LCASE(REPLACE(REPLACE(s.nome, '-', ''), ' ', '_'))), '\''
                        ) AS insumo
               FROM (SELECT * FROM cd_insumos ORDER BY nome) s";

        $rowColunas = $this->db->query($sqlColunas)->row();
        $colunas = convert_accented_characters($rowColunas->insumo);

        $sql = "SELECT d.id AS id_escola, 
                       a.escola, 
                       (SELECT COUNT(DISTINCT(s.id_aluno)) 
                        FROM cd_matriculados s 
                        WHERE s.escola = d.nome AND 
                              s.id_alocacao = b.id) AS total_alunos,
                       a.aluno AS aluno,
                       $colunas, 
                       SUM(g.qtde) AS total
                FROM cd_matriculados a 
                INNER JOIN cd_alocacoes b ON
                           b.id = a.id_alocacao
                INNER JOIN cd_diretorias c ON
                           c.nome = b.diretoria AND 
                           c.id_empresa = b.id_empresa
                INNER JOIN cd_escolas d ON
                           d.id_diretoria = c.id AND 
                           d.nome = a.escola
                LEFT JOIN cd_frequencias f ON
                          f.id_matriculado = a.id
                LEFT JOIN cd_consumos g ON
                          g.id_frequencia = f.id
                LEFT JOIN cd_insumos h ON
                          h.id = g.id_insumo
                WHERE (b.depto = '$depto' OR CHAR_LENGTH('$depto') = 0)
                      AND (c.id = '$diretoria' OR CHAR_LENGTH('$diretoria') = 0)
                      AND (b.supervisor = (SELECT nome 
                                           FROM usuarios 
                                           WHERE id = '$supervisor') 
                          OR CHAR_LENGTH('$supervisor') = 0)
                      AND DATE_FORMAT(b.data, '%Y-%m') = '$ano-$mes'
                GROUP BY a.escola, a.aluno
                ORDER BY a.escola, a.aluno";

        $data['registros'] = $this->db->query($sql)->result_array();

        $sqlNomeColunas = "SELECT LCASE(REPLACE(REPLACE(a.nome, '-', ''), ' ', '_')) AS id, 
                                  IF(SUM(s.qtde) > 0, CONCAT(a.nome, ' (', SUM(s.qtde), ')'), a.nome) AS nome 
                           FROM cd_insumos a 
                           LEFT JOIN (SELECT b.id_insumo, 
                                             b.qtde 
                                      FROM cd_consumos b 
                                      INNER JOIN cd_frequencias c 
                                                 ON c.id = b.id_frequencia 
                                                 AND DATE_FORMAT(c.data, '%Y-%m') = '$ano-$mes' 
                                      INNER JOIN cd_matriculados d 
                                                 ON d.id = c.id_matriculado
                                      INNER JOIN cd_alocacoes e 
                                                 ON e.id = d.id_alocacao 
                                                 AND DATE_FORMAT(e.data, '%Y-%m') = '$ano-$mes'
                                      INNER JOIN cd_diretorias f 
                                                 ON f.nome = e.diretoria 
                                                 AND f.id_empresa = e.id_empresa
                                                 AND (f.depto = '$depto' OR CHAR_LENGTH('$depto') = 0) 
                                                 AND (f.id = '$diretoria' OR CHAR_LENGTH('$diretoria') = 0)
                                      INNER JOIN cd_escolas g 
                                                 ON g.id_diretoria = f.id 
                                                 AND g.nome = d.escola
                                      INNER JOIN cd_supervisores h
                                                 ON h.id_escola = g.id
                                                 AND h.turno = d.turno
                                                 AND (h.id_supervisor = '$supervisor' OR CHAR_LENGTH('$supervisor') = 0)) s 
                                     ON s.id_insumo = a.id
                           GROUP BY a.id ORDER BY a.nome";

        $rows = $this->db->query($sqlNomeColunas)->result();
        $data['titulos'] = [];
        foreach ($rows as $row) {
            $data['titulos'][convert_accented_characters($row->id)] = $row->nome;
        }

        return $data;
    }

    //--------------------------------------------------------------------

    private function ajaxObservacoes(): array
    {
        $busca = $this->input->get();

        $sqlSemana = "SELECT DAY(CASE WEEKDAY(a.data) 
                                      WHEN 5 THEN DATE_ADD(a.data, INTERVAL 2 DAY)
                                      WHEN 6 THEN DATE_ADD(a.data, INTERVAL 1 DAY)
                                      ELSE a.data END) AS data_ini,
			     DAY(LAST_DAY(a.data)) AS data_fim
                      FROM (SELECT STR_TO_DATE('{$busca['ano']}-{$busca['mes']}-01','%Y-%m-%d') as data) a";
        $dias = $this->db->query($sqlSemana)->row();

        $primeiraSemana = 8 - date('N', strtotime($busca['ano'] . '-' . $busca['mes'] . '-01'));
        $semana = [];
        for ($i = $dias->data_ini; $i <= $dias->data_fim; $i += $primeiraSemana) {
            $semana[] = [
                'data_ini' => $i,
                'data_fim' => min($i + ($i > $dias->data_ini ? 4 : $primeiraSemana - 3), $dias->data_fim),
            ];
            if ($i > $dias->data_ini) {
                $primeiraSemana = 7;
            }
            if ($i > $dias->data_fim) {
                break;
            }
        }

        $data = ['semanas' => $semana];

        $sql = "SELECT a.status, 
                       CASE a.status
                            WHEN 'FA' THEN 'Falta com atestado'
                            WHEN 'FS' THEN 'Falta sem atestado'
                            WHEN 'FE' THEN 'Feriado escola'
                            WHEN 'EM' THEN 'Emenda Feriado'
                            WHEN 'AA' THEN 'Aluno ausente'
                            WHEN 'AF' THEN 'Afastamento'
                            WHEN 'AP' THEN 'Apontamento'
                            WHEN 'AD' THEN 'Funcionário admitido'
                            WHEN 'AT' THEN 'Acidente de trabalho'
                            WHEN 'DE' THEN 'Funcionário demitido'
                            WHEN 'FC' THEN 'Feriado escola/cuidador'
                            WHEN 'IA' THEN 'Intercorrência de alunos'
                            WHEN 'IC' THEN 'Intercorrência de cuidadores'
                            WHEN 'ID' THEN 'Intercorrência de diretoria'
                            WHEN 'NA' THEN 'Funcionário não-alocado'
                            WHEN 'RE' THEN 'Funcionário remanejado'
                            WHEN 'SL' THEN 'Sábado letivo'
                            ELSE 'Outro' END AS nome_status, 
                       CASE (DAY(a.data) + (CASE WHEN WEEKDAY(DATE_SUB(a.data, INTERVAL (DAY(a.data) - 1) DAY)) < 5 
                                                 THEN WEEKDAY(DATE_SUB(a.data, INTERVAL (DAY(a.data) - 1) DAY)) 
                                                 ELSE 0 END) + (6 - WEEKDAY(a.data))) / 7 
                            WHEN 1 THEN 'semana1' 
                            WHEN 2 THEN 'semana2' 
                            WHEN 3 THEN 'semana3' 
                            WHEN 4 THEN 'semana4'
                            WHEN 5 THEN 'semana5' 
                            END as semana, 
                       e.id, 
                       e.nome, 
                       a.id_alocado, 
                       a.observacoes, 
                       DAY(a.data) AS dia
                FROM cd_apontamentos a
                INNER JOIN cd_alocados b ON 
                           b.id = a.id_alocado
                INNER JOIN cd_alocacoes c ON 
                           c.id = b.id_alocacao
                INNER JOIN cd_cuidadores d on 
                           d.id = b.id_vinculado
                INNER JOIN usuarios e ON 
                           e.id = d.id_cuidador
                INNER JOIN cd_escolas f ON 
                           f.id = d.id_escola
                INNER JOIN cd_diretorias g ON 
                           g.id = f.id_diretoria
                LEFT JOIN cd_supervisores h ON
                          h.id_escola = f.id
                WHERE DATE_FORMAT(c.data, '%Y-%m') = '{$busca['ano']}-{$busca['mes']}'";
        if (isset($busca['depto'])) {
            $sql .= " AND g.depto = '{$busca['depto']}'";
        }
        if (isset($busca['diretoria'])) {
            $sql .= " AND g.id = '{$busca['diretoria']}'";
        }
        if (isset($busca['supervisor'])) {
            $sql .= " AND h.id_supervisor = '{$busca['supervisor']}'";
        }
        $sql .= ' ORDER BY a.status, a.data';

        $rows = $this->db->query($sql)->result();

        $arrObservacoes = [];

        foreach ($rows as $row) {
            $data[$row->status] = [
                'status' => $row->nome_status,
                'semana1' => [],
                'semana2' => [],
                'semana3' => [],
                'semana4' => [],
                'semana5' => [],
            ];
            $arrObservacoes[] = $row->observacoes;
        }

        $arrObservacoes = array_unique($arrObservacoes);

        foreach ($rows as $row2) {
            $data[$row2->status][$row2->semana][$row2->id]['nome'] = $row2->nome;

            $keyObs = array_search($row2->observacoes, $arrObservacoes);

            $data[$row2->status][$row2->semana][$row2->id]['observacoes'][$keyObs]['nome'] = $row2->observacoes;
            $data[$row2->status][$row2->semana][$row2->id]['observacoes'][$keyObs]['dias'][] = $row2->dia;
        }

        return $data;
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '#funcionarios { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#funcionarios thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#funcionarios tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $stylesheet .= '#legenda { border: 0px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#legenda thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border-bottom: 2px solid #444; } ';
        $stylesheet .= '#legenda tbody td { font-size: 12px; padding: 4px; vertical-align: top; border-bottom: 1px solid #444; } ';
        $stylesheet .= '#legenda tbody tr:nth-child(8) td { font-size: 13px; padding: 5px; font-weight: bold; background-color: #f5f5f5; } ';

        $stylesheet .= '#observacoes { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#observacoes thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#observacoes tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $this->m_pdf->pdf->setTopMargin(38);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->funcionarios(true));

        $data = $this->input->get();

        $this->load->library('Calendar');
        $this->calendar->month_type = 'short';
        $nome = 'Medição de Funcionários - ' . $this->calendar->get_month_name($data['mes']) . '_' . $data['ano'];

        $this->m_pdf->pdf->Output($nome . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_escolas()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '#escolas { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#escolas thead th { font-size: 12px; padding: 4px; background-color: #DFF0D8; border: 1px solid #444; } ';
        $stylesheet .= '#escolas thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#escolas tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $stylesheet .= '#legenda { border: 0px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#legenda thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border-bottom: 2px solid #444; } ';
        $stylesheet .= '#legenda tbody td { font-size: 12px; padding: 4px; vertical-align: top; border-bottom: 1px solid #444; } ';
        $stylesheet .= '#legenda tbody tr:nth-child(8) td { font-size: 13px; padding: 5px; font-weight: bold; background-color: #f5f5f5; } ';

        $stylesheet .= '#observacoes { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#observacoes thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#observacoes tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $this->m_pdf->pdf->setTopMargin(38);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->escolas(true));

        $data = $this->input->get();

        $this->load->library('Calendar');
        $this->calendar->month_type = 'short';
        $nome = 'Medição de Escolas - ' . $this->calendar->get_month_name($data['mes']) . '_' . $data['ano'];

        $this->m_pdf->pdf->Output($nome . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_insumos()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '#insumos { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#insumos thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#insumos tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $this->m_pdf->pdf->setTopMargin(38);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->insumos(true));

        $data = $this->input->get();

        $this->load->library('Calendar');
        $this->calendar->month_type = 'short';
        $nome = 'Apontamento de Insumos - ' . $this->calendar->get_month_name($data['mes']) . '_' . $data['ano'];

        $this->m_pdf->pdf->Output($nome . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_cuidadores()
    {
        $idEmpresa = $this->session->userdata('empresa');
        $diretoria = $this->input->get('diretoria');
        $depto = $this->input->get('depto');
        $supervisor = $this->input->get('supervisor');
        $mes = $this->input->get('mes');
        $ano = $this->input->get('ano');

        $empresa = $this->db
            ->select('foto, foto_descricao')
            ->get_where('usuarios', ['id' => $idEmpresa])
            ->row();

        if (is_file('imagens/usuarios/' . $empresa->foto)) {
            $empresa->foto = base_url('imagens/usuarios/' . $empresa->foto);
        }
        if (is_file('imagens/usuarios/' . $empresa->foto_descricao)) {
            $empresa->foto_descricao = base_url('imagens/usuarios/' . $empresa->foto_descricao);
        }
        $data['empresa'] = $empresa;

        $sql = "SELECT s.id,
                       s.municipio_escola,
                       s.cuidador,
                       s.data_admissao,
                       s.vale_transporte,
                       s.id_turno,
                       s.aluno,
                       s.hipotese_diagnostica,
                       s.turno
                FROM (SELECT a.id,
                             CONCAT(a.municipio, ' &emsp; <strong>Escola:</strong> ', b.escola) AS municipio_escola,
                             (CASE b.turno 
				                   WHEN 'M' THEN 1
				                   WHEN 'T' THEN 2
				                   WHEN 'N' THEN 3
				                   END) AS id_turno,
                             (CASE b.turno 
                                   WHEN 'M' THEN 'Manhã'
                                   WHEN 'T' THEN 'Tarde'
                                   WHEN 'N' THEN 'Noite'
                                   END) AS turno,
				             GROUP_CONCAT(CONCAT('<strong>• </strong>', b.cuidador) ORDER BY b.cuidador SEPARATOR '<br>') AS cuidador,
                             DATE_FORMAT(c.data_admissao, '%d/%m/%Y') AS data_admissao,
                             GROUP_CONCAT(CONCAT('<strong>• </strong>',
                             IF(CHAR_LENGTH(c.valor_vt) > 0,CONCAT(c.nome_cartao, ' (', c.valor_vt, ')'), TRIM(c.nome_cartao)))
                              ORDER BY b.cuidador SEPARATOR '<br>') AS vale_transporte,
                             d.aluno,
                             d.hipotese_diagnostica
                      FROM cd_alocacoes a
                      INNER JOIN cd_alocados b 
                                 ON b.id_alocacao = a.id
                      INNER JOIN (SELECT c1.*, c2.id AS id_vinculado 
                                  FROM usuarios c1 
                                  INNER JOIN cd_cuidadores c2 
                                             ON c2.id_cuidador = c1.id) c 
                                 ON c.id_vinculado = b.id_vinculado
                      INNER JOIN cd_matriculados d 
                                 ON d.id_alocacao = a.id 
                                 AND d.escola = b.escola
                                 AND d.supervisor = b.supervisor
                                 AND d.turno = b.turno
                                 AND d.status IN ('A','N')
                      WHERE a.id_empresa = '$idEmpresa'
                            AND DATE_FORMAT(a.data, '%Y-%m') = '$ano-$mes'
                            AND (a.depto = '$depto' OR CHAR_LENGTH('$depto') = 0)
                            AND (CHAR_LENGTH('$diretoria') = 0
                                 OR a.diretoria = (SELECT nome 
                                                   FROM cd_diretorias 
                                                   WHERE id = '$diretoria'))
                            AND (CHAR_LENGTH('$supervisor') = 0
                                 OR b.supervisor = (SELECT nome 
                                                    FROM usuarios 
                                                    WHERE id = '$supervisor'))
                      GROUP BY d.aluno, d.turno
                      ORDER BY a.municipio, 
                               b.cuidador, 
                               b.escola, 
                               b.turno, 
                               d.aluno) s";

        $data['rows'] = $this->db->query($sql)->result();

        $this->load->library('m_pdf');

        $stylesheet = '#cuidadores thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#cuidadores thead tr, #cuidadores tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#cuidadores tbody td { font-size: 10px; padding: 5px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 10px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('cd/escolas_pdf', $data, true));

        $this->m_pdf->pdf->Output('Relação de Escolas.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function resultados($pdf = false)
    {
        if ($pdf !== true) {
            $pdf = false;
        }

        $get = $this->input->get();

        $this->db->query("SET lc_time_names = 'pt_BR'");

        $rows = $this->db
            ->select("a.*, DATE_FORMAT(b.data, '%m') AS mes", false)
            ->join('cd_alocacoes b', 'b.id = a.id_alocacao')
            ->join('cd_diretorias c', 'c.nome = b.diretoria AND c.depto = b.depto')
            ->join('cd_escolas d', 'd.id_diretoria = c.id')
            ->join('cd_supervisores e', 'e.id_escola = d.id')
            ->join('usuarios f', 'f.id = e.id_supervisor AND f.nome = a.supervisor')
            ->where('c.id', $get['diretoria'])
            ->where('c.depto', $get['depto'])
            ->where('e.id_supervisor', $get['supervisor'])
            ->where("DATE_FORMAT(b.data, '%Y') =", $get['ano'])
            ->order_by('b.data', 'asc')
            ->get('cd_observacoes a')
            ->result();

        $data = [];
        $data['total_meses'] = 14;

        $diretoria = $this->db
            ->select('nome, depto')
            ->get_where('cd_diretorias', ['id' => $get['diretoria']])
            ->row();

        $data['departamento'] = $diretoria->depto;
        $data['diretoria'] = $diretoria->nome;

        $supervisor = $this->db
            ->select('nome')
            ->get_where('usuarios', ['id' => $get['supervisor']])
            ->row();

        $data['supervisor'] = $supervisor->nome;

        $data['meses'] = [
            '01' => 'Jan',
            '02' => 'Fev',
            '03' => 'Mar',
            '04' => 'Abr',
            '05' => 'Mai',
            '06' => 'Jun',
            '07' => 'Jul',
            '08' => 'Ago',
            '09' => 'Set',
            '10' => 'Out',
            '11' => 'Nov',
            '12' => 'Dez',
        ];

        $data['ano'] = $get['ano'];
        $data['is_pdf'] = $pdf;
        $data['query_string'] = http_build_query($get);
        $data['modo'] = 'normal';

        $mesesVazios = [
            '01' => null,
            '02' => null,
            '03' => null,
            '04' => null,
            '05' => null,
            '06' => null,
            '07' => null,
            '08' => null,
            '09' => null,
            '10' => null,
            '11' => null,
            '12' => null,
        ];

        $data['total_faltas'] = $mesesVazios;
        $data['total_faltas_justificadas'] = $mesesVazios;
        $data['turnover_substituicao'] = $mesesVazios;
        $data['turnover_aumento_quadro'] = $mesesVazios;
        $data['turnover_desligamento_empresa'] = $mesesVazios;
        $data['turnover_desligamento_solicitacao'] = $mesesVazios;
        $data['intercorrencias_diretoria'] = $mesesVazios;
        $data['intercorrencias_cuidador'] = $mesesVazios;
        $data['intercorrencias_alunos'] = $mesesVazios;
        $data['acidentes_trabalho'] = $mesesVazios;
        $data['total_escolas'] = $mesesVazios;
        $data['total_alunos'] = $mesesVazios;
        $data['dias_letivos'] = $mesesVazios;
        $data['total_cuidadores'] = $mesesVazios;
        $data['total_cuidadores_cobrados'] = $mesesVazios;
        $data['total_cuidadores_ativos'] = $mesesVazios;
        $data['total_cuidadores_afastados'] = $mesesVazios;
        $data['total_supervisores'] = $mesesVazios;
        $data['total_supervisores_cobrados'] = $mesesVazios;
        $data['total_supervisores_ativos'] = $mesesVazios;
        $data['total_supervisores_afastados'] = $mesesVazios;
        $data['faturamentos_projetados'] = $mesesVazios;
        $data['faturamentos_realizados'] = $mesesVazios;

        foreach ($rows as $row) {
            $mes = $row->mes;
            $data['total_faltas'][$mes] = $row->total_faltas;
            $data['total_faltas_justificadas'][$mes] = $row->total_faltas_justificadas;
            $data['turnover_substituicao'][$mes] = $row->turnover_substituicao;
            $data['turnover_aumento_quadro'][$mes] = $row->turnover_aumento_quadro;
            $data['turnover_desligamento_empresa'][$mes] = $row->turnover_desligamento_empresa;
            $data['turnover_desligamento_solicitacao'][$mes] = $row->turnover_desligamento_solicitacao;
            $data['intercorrencias_diretoria'][$mes] = $row->intercorrencias_diretoria;
            $data['intercorrencias_cuidador'][$mes] = $row->intercorrencias_cuidador;
            $data['intercorrencias_alunos'][$mes] = $row->intercorrencias_alunos;
            $data['acidentes_trabalho'][$mes] = $row->acidentes_trabalho;
            $data['total_escolas'][$mes] = $row->total_escolas;
            $data['total_alunos'][$mes] = $row->total_alunos;
            $data['dias_letivos'][$mes] = $row->dias_letivos;
            $data['total_cuidadores'][$mes] = $row->total_cuidadores;
            $data['total_cuidadores_cobrados'][$mes] = $row->total_cuidadores_cobrados;
            $data['total_cuidadores_ativos'][$mes] = $row->total_cuidadores_ativos;
            $data['total_cuidadores_afastados'][$mes] = $row->total_cuidadores_afastados;
            $data['total_supervisores'][$mes] = $row->total_supervisores;
            $data['total_supervisores_cobrados'][$mes] = $row->total_supervisores_cobrados;
            $data['total_supervisores_ativos'][$mes] = $row->total_supervisores_ativos;
            $data['total_supervisores_afastados'][$mes] = $row->total_supervisores_afastados;
            $data['faturamentos_projetados'][$mes] = $row->faturamento_projetado;
            $data['faturamentos_realizados'][$mes] = $row->faturamento_realizado;
        }

        if ($pdf) {
            return $this->load->view('cd/relatorio_resultados', $data, true);
        }
        $this->load->view('cd/relatorio_resultados', $data);
    }

    //--------------------------------------------------------------------

    public function resultados_diretorias($pdf = false)
    {
        if ($pdf !== true) {
            $pdf = false;
        }

        $get = $this->input->get();

        $this->db->query("SET lc_time_names = 'pt_BR'");

        $rows = $this->db
            ->select("DATE_FORMAT(b.data, '%m') AS mes", false)
            ->select('SUM(a.total_faltas) AS total_faltas', false)
            ->select('SUM(a.total_faltas_justificadas) AS total_faltas_justificadas', false)
            ->select('SUM(a.turnover_substituicao) AS turnover_substituicao', false)
            ->select('SUM(a.turnover_aumento_quadro) AS turnover_aumento_quadro', false)
            ->select('SUM(a.turnover_desligamento_empresa) AS turnover_desligamento_empresa', false)
            ->select('SUM(a.turnover_desligamento_solicitacao) AS turnover_desligamento_solicitacao', false)
            ->select('SUM(a.intercorrencias_diretoria) AS intercorrencias_diretoria', false)
            ->select('SUM(a.intercorrencias_cuidador) AS intercorrencias_cuidador', false)
            ->select('SUM(a.intercorrencias_alunos) AS intercorrencias_alunos', false)
            ->select('SUM(a.acidentes_trabalho) AS acidentes_trabalho', false)
            ->select('SUM(a.total_escolas) AS total_escolas', false)
            ->select('SUM(a.total_alunos) AS total_alunos', false)
            ->select('SUM(a.total_cuidadores) AS total_cuidadores', false)
            ->select('SUM(a.total_cuidadores_cobrados) AS total_cuidadores_cobrados', false)
            ->select('SUM(a.total_cuidadores_ativos) AS total_cuidadores_ativos', false)
            ->select('SUM(a.total_cuidadores_afastados) AS total_cuidadores_afastados', false)
            ->select('SUM(a.total_supervisores) AS total_supervisores', false)
            ->select('SUM(a.total_supervisores_cobrados) AS total_supervisores_cobrados', false)
            ->select('SUM(a.total_supervisores_ativos) AS total_supervisores_ativos', false)
            ->select('SUM(a.total_supervisores_afastados) AS total_supervisores_afastados', false)
            ->select('SUM(a.faturamento_projetado) AS faturamento_projetado', false)
            ->select('SUM(a.faturamento_realizado) AS faturamento_realizado', false)
            ->join('cd_alocacoes b', 'b.id = a.id_alocacao')
            ->join('cd_diretorias c', 'c.nome = b.diretoria AND c.depto = b.depto AND c.municipio = b.municipio')
            ->where('c.id', $get['diretoria'])
            ->where('c.depto', $get['depto'])
            ->where("DATE_FORMAT(b.data, '%Y') =", $get['ano'])
            ->group_by('b.data')
            ->order_by('b.data', 'asc')
            ->get('cd_observacoes a')->result();

        $data = [];
        $data['total_meses'] = 14;

        $diretoria = $this->db
            ->select('nome, depto')
            ->get_where('cd_diretorias', ['id' => $get['diretoria']])
            ->row();

        $data['departamento'] = $diretoria->depto;
        $data['diretoria'] = $diretoria->nome;

        $supervisores = $this->db
            ->select('supervisor AS nome', false)
            ->where("DATE_FORMAT(data, '%Y') =", $get['ano'])
            ->where('depto', $diretoria->depto)
            ->where('diretoria', $diretoria->nome)
            ->group_by('supervisor')
            ->order_by('supervisor', 'asc')
            ->get('cd_alocacoes')
            ->result();

        foreach ($supervisores as $supervisor) {
            $data['supervisor'][] = $supervisor->nome;
        }

        $data['meses'] = [
            '01' => 'Jan',
            '02' => 'Fev',
            '03' => 'Mar',
            '04' => 'Abr',
            '05' => 'Mai',
            '06' => 'Jun',
            '07' => 'Jul',
            '08' => 'Ago',
            '09' => 'Set',
            '10' => 'Out',
            '11' => 'Nov',
            '12' => 'Dez',
        ];

        $data['ano'] = $get['ano'];
        $data['is_pdf'] = $pdf;
        $data['query_string'] = http_build_query($get);
        $data['modo'] = 'diretorias';

        $mesesVazios = [
            '01' => null,
            '02' => null,
            '03' => null,
            '04' => null,
            '05' => null,
            '06' => null,
            '07' => null,
            '08' => null,
            '09' => null,
            '10' => null,
            '11' => null,
            '12' => null,
        ];

        $data['total_faltas'] = $mesesVazios;
        $data['total_faltas_justificadas'] = $mesesVazios;
        $data['turnover_substituicao'] = $mesesVazios;
        $data['turnover_aumento_quadro'] = $mesesVazios;
        $data['turnover_desligamento_empresa'] = $mesesVazios;
        $data['turnover_desligamento_solicitacao'] = $mesesVazios;
        $data['intercorrencias_diretoria'] = $mesesVazios;
        $data['intercorrencias_cuidador'] = $mesesVazios;
        $data['intercorrencias_alunos'] = $mesesVazios;
        $data['acidentes_trabalho'] = $mesesVazios;
        $data['total_escolas'] = $mesesVazios;
        $data['total_alunos'] = $mesesVazios;
        $data['dias_letivos'] = null;
        $data['total_cuidadores'] = $mesesVazios;
        $data['total_cuidadores_cobrados'] = $mesesVazios;
        $data['total_cuidadores_ativos'] = $mesesVazios;
        $data['total_cuidadores_afastados'] = $mesesVazios;
        $data['total_supervisores'] = $mesesVazios;
        $data['total_supervisores_cobrados'] = $mesesVazios;
        $data['total_supervisores_ativos'] = $mesesVazios;
        $data['total_supervisores_afastados'] = $mesesVazios;
        $data['faturamentos_projetados'] = $mesesVazios;
        $data['faturamentos_realizados'] = $mesesVazios;

        foreach ($rows as $row) {
            $mes = $row->mes;
            $data['total_faltas'][$mes] = $row->total_faltas;
            $data['total_faltas_justificadas'][$mes] = $row->total_faltas_justificadas;
            $data['turnover_substituicao'][$mes] = $row->turnover_substituicao;
            $data['turnover_aumento_quadro'][$mes] = $row->turnover_aumento_quadro;
            $data['turnover_desligamento_empresa'][$mes] = $row->turnover_desligamento_empresa;
            $data['turnover_desligamento_solicitacao'][$mes] = $row->turnover_desligamento_solicitacao;
            $data['intercorrencias_diretoria'][$mes] = $row->intercorrencias_diretoria;
            $data['intercorrencias_cuidador'][$mes] = $row->intercorrencias_cuidador;
            $data['intercorrencias_alunos'][$mes] = $row->intercorrencias_alunos;
            $data['acidentes_trabalho'][$mes] = $row->acidentes_trabalho;
            $data['total_escolas'][$mes] = $row->total_escolas;
            $data['total_alunos'][$mes] = $row->total_alunos;
            $data['total_cuidadores'][$mes] = $row->total_cuidadores;
            $data['total_cuidadores_cobrados'][$mes] = $row->total_cuidadores_cobrados;
            $data['total_cuidadores_ativos'][$mes] = $row->total_cuidadores_ativos;
            $data['total_cuidadores_afastados'][$mes] = $row->total_cuidadores_afastados;
            $data['total_supervisores'][$mes] = $row->total_supervisores;
            $data['total_supervisores_cobrados'][$mes] = $row->total_supervisores_cobrados;
            $data['total_supervisores_ativos'][$mes] = $row->total_supervisores_ativos;
            $data['total_supervisores_afastados'][$mes] = $row->total_supervisores_afastados;
            $data['faturamentos_projetados'][$mes] = $row->faturamento_projetado;
            $data['faturamentos_realizados'][$mes] = $row->faturamento_realizado;
        }

        if ($pdf) {
            return $this->load->view('cd/relatorio_resultados', $data, true);
        }
        $this->load->view('cd/relatorio_resultados', $data);
    }

    //--------------------------------------------------------------------

    public function pdf_resultados()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#recursos_alocados thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '#recursos_alocados { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#recursos_alocados thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#recursos_alocados tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $stylesheet .= '#faltas { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#faltas thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#faltas tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $stylesheet .= '#movimentacoes { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#movimentacoes thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#movimentacoes tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $stylesheet .= '#faturamento { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#faturamento thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#faturamento tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $this->m_pdf->pdf->setTopMargin(38);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->resultados(true));

        $data = $this->input->get();

        $this->load->library('Calendar');
        $this->calendar->month_type = 'short';
        $nome = 'Cuidadores - Acompanhamento mensal ' . $this->calendar->get_month_name($data['mes']) . '_' . $data['ano'];

        $this->m_pdf->pdf->Output($nome . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function resultados_consolidados($pdf = false)
    {
        if ($pdf !== true) {
            $pdf = false;
        }

        $get = $this->input->get();

        $this->db->query("SET lc_time_names = 'pt_BR'");

        $rows = $this->db
            ->select("DATE_FORMAT(b.data, '%m') AS mes", false)
            ->select('SUM(a.total_faltas) AS total_faltas', false)
            ->select('SUM(a.total_faltas_justificadas) AS total_faltas_justificadas', false)
            ->select('SUM(a.turnover_substituicao) AS turnover_substituicao', false)
            ->select('SUM(a.turnover_aumento_quadro) AS turnover_aumento_quadro', false)
            ->select('SUM(a.turnover_desligamento_empresa) AS turnover_desligamento_empresa', false)
            ->select('SUM(a.turnover_desligamento_solicitacao) AS turnover_desligamento_solicitacao', false)
            ->select('SUM(a.intercorrencias_diretoria) AS intercorrencias_diretoria', false)
            ->select('SUM(a.intercorrencias_cuidador) AS intercorrencias_cuidador', false)
            ->select('SUM(a.intercorrencias_alunos) AS intercorrencias_alunos', false)
            ->select('SUM(a.acidentes_trabalho) AS acidentes_trabalho', false)
            ->select('SUM(a.total_escolas) AS total_escolas', false)
            ->select('SUM(a.total_alunos) AS total_alunos', false)
            ->select('SUM(a.total_cuidadores) AS total_cuidadores', false)
            ->select('SUM(a.total_cuidadores_cobrados) AS total_cuidadores_cobrados', false)
            ->select('SUM(a.total_cuidadores_ativos) AS total_cuidadores_ativos', false)
            ->select('SUM(a.total_cuidadores_afastados) AS total_cuidadores_afastados', false)
            ->select('SUM(a.total_supervisores) AS total_supervisores', false)
            ->select('SUM(a.total_supervisores_cobrados) AS total_supervisores_cobrados', false)
            ->select('SUM(a.total_supervisores_ativos) AS total_supervisores_ativos', false)
            ->select('SUM(a.total_supervisores_afastados) AS total_supervisores_afastados', false)
            ->select('SUM(a.faturamento_projetado) AS faturamento_projetado', false)
            ->select('SUM(a.faturamento_realizado) AS faturamento_realizado', false)
            ->join('cd_alocacoes b', 'b.id = a.id_alocacao')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where("DATE_FORMAT(b.data, '%Y') =", $get['ano'])
            ->group_by('b.data')
            ->order_by('b.data', 'asc')
            ->get('cd_observacoes a')
            ->result();

        $data = [];
        $data['total_meses'] = 14;
        $data['meses'] = [
            '01' => 'Jan',
            '02' => 'Fev',
            '03' => 'Mar',
            '04' => 'Abr',
            '05' => 'Mai',
            '06' => 'Jun',
            '07' => 'Jul',
            '08' => 'Ago',
            '09' => 'Set',
            '10' => 'Out',
            '11' => 'Nov',
            '12' => 'Dez',
        ];

        $data['ano'] = $get['ano'];
        $data['is_pdf'] = $pdf;
        $data['query_string'] = http_build_query($get);
        $data['modo'] = 'consolidado';

        $mesesVazios = [
            '01' => null,
            '02' => null,
            '03' => null,
            '04' => null,
            '05' => null,
            '06' => null,
            '07' => null,
            '08' => null,
            '09' => null,
            '10' => null,
            '11' => null,
            '12' => null,
        ];

        $data['total_faltas'] = $mesesVazios;
        $data['total_faltas_justificadas'] = $mesesVazios;
        $data['turnover_substituicao'] = $mesesVazios;
        $data['turnover_aumento_quadro'] = $mesesVazios;
        $data['turnover_desligamento_empresa'] = $mesesVazios;
        $data['turnover_desligamento_solicitacao'] = $mesesVazios;
        $data['intercorrencias_diretoria'] = $mesesVazios;
        $data['intercorrencias_cuidador'] = $mesesVazios;
        $data['intercorrencias_alunos'] = $mesesVazios;
        $data['acidentes_trabalho'] = $mesesVazios;
        $data['total_escolas'] = $mesesVazios;
        $data['total_alunos'] = $mesesVazios;
        $data['dias_letivos'] = null;
        $data['total_cuidadores'] = $mesesVazios;
        $data['total_cuidadores_cobrados'] = $mesesVazios;
        $data['total_cuidadores_ativos'] = $mesesVazios;
        $data['total_cuidadores_afastados'] = $mesesVazios;
        $data['total_supervisores'] = $mesesVazios;
        $data['total_supervisores_cobrados'] = $mesesVazios;
        $data['total_supervisores_ativos'] = $mesesVazios;
        $data['total_supervisores_afastados'] = $mesesVazios;
        $data['faturamentos_projetados'] = $mesesVazios;
        $data['faturamentos_realizados'] = $mesesVazios;

        foreach ($rows as $row) {
            $mes = $row->mes;
            $data['total_faltas'][$mes] = $row->total_faltas;
            $data['total_faltas_justificadas'][$mes] = $row->total_faltas_justificadas;
            $data['turnover_substituicao'][$mes] = $row->turnover_substituicao;
            $data['turnover_aumento_quadro'][$mes] = $row->turnover_aumento_quadro;
            $data['turnover_desligamento_empresa'][$mes] = $row->turnover_desligamento_empresa;
            $data['turnover_desligamento_solicitacao'][$mes] = $row->turnover_desligamento_solicitacao;
            $data['intercorrencias_diretoria'][$mes] = $row->intercorrencias_diretoria;
            $data['intercorrencias_cuidador'][$mes] = $row->intercorrencias_cuidador;
            $data['intercorrencias_alunos'][$mes] = $row->intercorrencias_alunos;
            $data['acidentes_trabalho'][$mes] = $row->acidentes_trabalho;
            $data['total_escolas'][$mes] = $row->total_escolas;
            $data['total_alunos'][$mes] = $row->total_alunos;
            $data['total_cuidadores'][$mes] = $row->total_cuidadores;
            $data['total_cuidadores_cobrados'][$mes] = $row->total_cuidadores_cobrados;
            $data['total_cuidadores_ativos'][$mes] = $row->total_cuidadores_ativos;
            $data['total_cuidadores_afastados'][$mes] = $row->total_cuidadores_afastados;
            $data['total_supervisores'][$mes] = $row->total_supervisores;
            $data['total_supervisores_cobrados'][$mes] = $row->total_supervisores_cobrados;
            $data['total_supervisores_ativos'][$mes] = $row->total_supervisores_ativos;
            $data['total_supervisores_afastados'][$mes] = $row->total_supervisores_afastados;
            $data['faturamentos_projetados'][$mes] = $row->faturamento_projetado;
            $data['faturamentos_realizados'][$mes] = $row->faturamento_realizado;
        }

        if ($pdf) {
            return $this->load->view('cd/relatorio_resultados', $data, true);
        }
        $this->load->view('cd/relatorio_resultados', $data);
    }

    //--------------------------------------------------------------------

    public function pdf_resultados_consolidados()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#recursos_alocados thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '#recursos_alocados { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#recursos_alocados thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#recursos_alocados tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $stylesheet .= '#faltas { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#faltas thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#faltas tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $stylesheet .= '#movimentacoes { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#movimentacoes thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#movimentacoes tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $stylesheet .= '#faturamento { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#faturamento thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#faturamento tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $this->m_pdf->pdf->setTopMargin(38);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->resultados_consolidados(true));

        $data = $this->input->get();

        $this->load->library('Calendar');
        $this->calendar->month_type = 'short';
        $nome = 'Cuidadores - Acompanhamento mensal consolidado ' . $this->calendar->get_month_name($data['mes']) . '_' . $data['ano'];

        $this->m_pdf->pdf->Output($nome . '.pdf', 'D');
    }
}
