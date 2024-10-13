<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Funcionarios extends MY_Controller
{
    public function index()
    {
        $data = [
            'depto' => ['' => 'Todos'],
            'area' => ['' => 'Todas'],
            'setor' => ['' => 'Todos'],
            'treinamento' => ['' => 'Todos'],
            'query_string' => '',
        ];

        $qb = $this->db
            ->select('DISTINCT(depto) AS nome', false)
            ->where('id_empresa', $this->session->userdata('empresa'));
        if (in_array($this->session->userdata('nivel'), [9, 10, 11])) {
            $qb->where('id', $this->session->userdata('id'));
        }
        $rowsDepto = $qb
            ->where('CHAR_LENGTH(depto) >', 0)
            ->order_by('depto', 'asc')
            ->get('usuarios')
            ->result();

        if (in_array($this->session->userdata('nivel'), [9, 10, 11]) and count($rowsDepto) == 1) {
            $data['depto'] = [];
        }
        foreach ($rowsDepto as $rowDepto) {
            $data['depto'][$rowDepto->nome] = $rowDepto->nome;
        }

        $qb = $this->db
            ->select('DISTINCT(area) AS nome', false)
            ->where('id_empresa', $this->session->userdata('empresa'));
        if (count($rowsDepto) == 1 and isset($rowsDepto[0]->nome)) {
            $qb->where('depto', $rowsDepto[0]->nome);
        }
        $rowsArea = $qb
            ->where('CHAR_LENGTH(area) >', 0)
            ->order_by('area', 'asc')
            ->get('usuarios')
            ->result();

        foreach ($rowsArea as $rowArea) {
            $data['area'][$rowArea->nome] = $rowArea->nome;
        }

        $qb = $this->db
            ->select('DISTINCT(setor) AS nome', false)
            ->where('id_empresa', $this->session->userdata('empresa'));
        if (count($rowsDepto) == 1 and isset($rowsDepto[0]->nome)) {
            $qb->where('depto', $rowsDepto[0]->nome);
        }
        $rowsSetor = $qb
            ->where('CHAR_LENGTH(setor) >', 0)
            ->order_by('setor', 'asc')
            ->get('usuarios')
            ->result();

        foreach ($rowsSetor as $rowSetor) {
            $data['setor'][$rowSetor->nome] = $rowSetor->nome;
        }

        $qb = $this->db
            ->select('DISTINCT(IFNULL(a.nome, c.nome)) AS nome', false)
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('ead_cursos c', 'c.id = a.id_curso', 'left')
            ->where('b.id_empresa', $this->session->userdata('empresa'));
        if (count($rowsDepto) == 1 and isset($rowsDepto[0]->nome)) {
            $qb->where('b.depto', $rowsDepto[0]->nome);
        }
        $rowsTreinamentos = $qb
            ->where('CHAR_LENGTH(b.setor) >', 0)
            ->order_by('nome', 'asc')
            ->get('ead_usuarios a')
            ->result();

        foreach ($rowsTreinamentos as $rowTreinamento) {
            $data['treinamento'][$rowTreinamento->nome] = $rowTreinamento->nome;
        }

        $this->load->model('usuario_model', 'usuario');
        $data['statusColaborador'] = ['' => 'Todos'] + $this->usuario::STATUS;

        $this->load->view('ead/funcionarios', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_filtro()
    {
        $empresa = $this->session->userdata('empresa');
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');
        $treinamento = $this->input->post('treinamento');

        $filtro = [
            'area' => ['' => 'Todas'],
            'setor' => ['' => 'Todos'],
            'treinamento' => ['' => 'Todos'],
        ];

        $qb = $this->db
            ->select('DISTINCT(area) AS nome', false)
            ->where('id_empresa', $empresa)
            ->where('CHAR_LENGTH(area) >', 0);
        if ($depto) {
            $qb->where('depto', $depto);
        }
        $rowsArea = $qb
            ->order_by('area', 'asc')
            ->get('usuarios')
            ->result();

        foreach ($rowsArea as $rowArea) {
            $filtro['area'][$rowArea->nome] = $rowArea->nome;
        }

        $qb = $this->db
            ->select('DISTINCT(setor) AS nome', false)
            ->where('id_empresa', $empresa)
            ->where('CHAR_LENGTH(setor) >', 0);
        if ($area) {
            $qb->where('area', $area);
        }
        if ($depto) {
            $qb->where('depto', $depto);
        }
        $rowsSetor = $qb
            ->order_by('setor', 'asc')
            ->get('usuarios')
            ->result();

        foreach ($rowsSetor as $rowSetor) {
            $filtro['setor'][$rowSetor->nome] = $rowSetor->nome;
        }

        $qb = $this->db
            ->select('DISTINCT(IFNULL(a.nome, c.nome)) AS nome', false)
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('ead_cursos c', 'c.id = a.id_curso', 'left')
            ->where('b.id_empresa', $empresa)
            ->where('CHAR_LENGTH(b.setor) >', 0);
        if ($area) {
            $qb->where('b.area', $area);
        }
        if ($depto) {
            $qb->where('b.depto', $depto);
        }
        $rowsTreinamentos = $qb
            ->order_by('nome', 'asc')
            ->get('ead_usuarios a')
            ->result();

        foreach ($rowsTreinamentos as $rowTreinamento) {
            $filtro['treinamento'][$rowTreinamento->nome] = $rowTreinamento->nome;
        }

        $data['area'] = form_dropdown('area', $filtro['area'], $area, 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['setor'] = form_dropdown('setor', $filtro['setor'], $setor, 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['treinamento'] = form_dropdown('treinamento', $filtro['treinamento'], $treinamento, 'onchange="atualizarFiltro()" class="form-control input-sm"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);
        $somenteRealizados = $busca['somente_realizados'] ?? null;

//        $sql = "SELECT s.*
//                FROM (SELECT a.id_usuario,
//                             b.nome,
//                             CASE a.tipo_treinamento
//                                  WHEN 'P' THEN a.nome
//                                  ELSE c.nome
//                                  END AS curso,
//                             MIN(h.data_acesso) AS data_acesso,
//                             MAX(h.data_finalizacao) AS data_finalizacao,
//                             a.nota_aprovacao,
//                             CASE a.tipo_treinamento
//                                  WHEN 'P' THEN a.avaliacao_presencial
//                                  ELSE ROUND(SUM(j.peso) * 100 / SUM(g.peso), 2)
//                                  END AS resultado,
//                             (CASE WHEN COUNT(d.id) = COUNT(h.id) OR a.avaliacao_presencial IS NOT NULL THEN 'Concluído'
//                                   WHEN COUNT(h.id) = 0 AND CURDATE() BETWEEN a.data_inicio AND a.data_maxima THEN 'Aberto'
//                                   WHEN COUNT(h.id) > 0 AND CURDATE() BETWEEN a.data_inicio AND a.data_maxima THEN 'Em curso'
//                                   WHEN a.data_maxima < CURDATE() THEN 'Expirado'
//                                   WHEN a.data_inicio < CURDATE() THEN 'Em espera'
//                                   END) AS status,
//                             a.id,
//                             a.tipo_treinamento,
//                             DATE_FORMAT(MIN(h.data_acesso), '%d/%m/%Y') AS data_acesso_de,
//                             DATE_FORMAT(MAX(h.data_finalizacao), '%d/%m/%Y') AS data_finalizacao_de,
//                             DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio_de,
//                             DATE_FORMAT(a.data_maxima, '%d/%m/%Y') AS data_maxima_de,
//                             (CASE WHEN COUNT(d.id) = COUNT(h.id) OR a.avaliacao_presencial IS NOT NULL THEN '3'
//                                   WHEN COUNT(h.id) = 0 AND CURDATE() BETWEEN a.data_inicio AND a.data_maxima THEN '1'
//                                   WHEN COUNT(h.id) > 0 AND CURDATE() BETWEEN a.data_inicio AND a.data_maxima THEN '2'
//                                   WHEN a.data_maxima < CURDATE() THEN '-1'
//                                   WHEN a.data_inicio < CURDATE() THEN '0'
//                                   END) AS id_status
//                      FROM ead_usuarios a
//                      INNER JOIN usuarios b ON
//                                 b.id = a.id_usuario
//                      LEFT JOIN ead_cursos c ON c.id = a.id_curso
//                      LEFT JOIN ead_cursos_paginas d ON
//                                 d.id_curso = c.id
//                      LEFT JOIN ead_cursos_questoes e ON
//                                e.id_pagina = d.id AND
//                                d.modulo = 'atividades'
//                      LEFT JOIN biblioteca_questoes f ON
//                                f.id = e.id_biblioteca AND
//                                f.tipo = 1
//                      LEFT JOIN biblioteca_alternativas g ON
//                                g.id_questao = f.id AND
//                                g.peso > 0
//                      LEFT JOIN ead_acessos h ON
//                                h.id_curso_usuario = a.id AND
//                                h.id_pagina = e.id_pagina AND
//                                h.data_finalizacao IS NOT NULL
//                      LEFT JOIN ead_cursos_resultados i ON
//                                i.id_acesso = h.id AND
//                                i.id_questao = f.id AND
//                                i.id_alternativa = g.id
//                      LEFT JOIN biblioteca_alternativas j ON
//                                j.id = i.id_alternativa
//                      WHERE b.id_empresa = {$this->session->userdata('empresa')}
//                            AND (b.depto = '{$busca['depto']}' OR CHAR_LENGTH('{$busca['depto']}') = 0)
//                            AND (b.area = '{$busca['area']}' OR CHAR_LENGTH('{$busca['area']}') = 0)
//                            AND (b.setor = '{$busca['setor']}' OR CHAR_LENGTH('{$busca['setor']}') = 0)
//                      GROUP BY a.id) s
//                WHERE (s.curso = '{$busca['treinamento']}' OR CHAR_LENGTH('{$busca['treinamento']}') = 0)
//                      AND (s.id_status = '{$busca['status']}' OR CHAR_LENGTH('{$busca['status']}') = 0)";

        $sql = "SELECT s.*
                FROM (SELECT a.id_usuario,
                             b.nome,
                             CASE a.tipo_treinamento 
                                  WHEN 'P' THEN a.nome
                                  ELSE c.nome
                                  END AS curso,
                             MIN(h.data_acesso) AS data_acesso,
                             MAX(h.data_finalizacao) AS data_finalizacao,
                             a.nota_aprovacao,
                             CASE a.tipo_treinamento 
                                  WHEN 'P' THEN a.avaliacao_presencial
                                  ELSE ROUND(SUM(j.peso) * 100 / SUM(g.peso), 2)
                                  END AS resultado,
                             (CASE WHEN COUNT(d.id) = COUNT(h.id) OR a.avaliacao_presencial IS NOT NULL THEN 'Concluído'
                                   WHEN COUNT(h.id) = 0 AND CURDATE() BETWEEN a.data_inicio AND a.data_maxima THEN 'Aberto'
                                   WHEN COUNT(h.id) > 0 AND CURDATE() BETWEEN a.data_inicio AND a.data_maxima THEN 'Em curso'
                                   WHEN a.data_maxima < CURDATE() THEN 'Expirado'
                                   WHEN a.data_inicio < CURDATE() THEN 'Em espera'
                                   END) AS status,
                             a.id, 
                             a.tipo_treinamento,
                             DATE_FORMAT(MIN(h.data_acesso), '%d/%m/%Y') AS data_acesso_de,
                             DATE_FORMAT(MAX(h.data_finalizacao), '%d/%m/%Y') AS data_finalizacao_de,
                             DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio_de,
                             DATE_FORMAT(a.data_maxima, '%d/%m/%Y') AS data_maxima_de,
                             (CASE WHEN COUNT(d.id) = COUNT(h.id) OR a.avaliacao_presencial IS NOT NULL THEN '3'
                                   WHEN COUNT(h.id) = 0 AND CURDATE() BETWEEN a.data_inicio AND a.data_maxima THEN '1'
                                   WHEN COUNT(h.id) > 0 AND CURDATE() BETWEEN a.data_inicio AND a.data_maxima THEN '2'
                                   WHEN a.data_maxima < CURDATE() THEN '-1' 
                                   WHEN a.data_inicio < CURDATE() THEN '0'
                                   END) AS id_status
                      FROM ead_usuarios a 
                      INNER JOIN usuarios b ON 
                                 b.id = a.id_usuario 
                      LEFT JOIN ead_cursos c ON c.id = a.id_curso 
                      LEFT JOIN ead_cursos_paginas d ON 
                                 d.id_curso = c.id AND 
                                 d.modulo IN ('quiz', 'atividades') 
                      LEFT JOIN ead_cursos_questoes e ON
                                e.id_pagina = d.id 
                      LEFT JOIN ead_cursos_alternativas g ON 
                                g.id_questao = e.id
                      LEFT JOIN ead_acessos h ON 
                                h.id_curso_usuario = a.id AND 
                                h.id_pagina = e.id_pagina AND 
                                h.data_finalizacao IS NOT NULL
                      LEFT JOIN ead_cursos_resultados i ON 
                                i.id_acesso = h.id AND 
                                i.id_questao = e.id AND 
                                i.id_alternativa = g.id
                      LEFT JOIN ead_cursos_alternativas j ON
                                j.id = i.id_alternativa 
                      LEFT JOIN (SELECT id, MAX(peso) AS peso 
                                 FROM ead_cursos_alternativas 
                                 GROUP BY id_questao) k ON
                                k.id = g.id
                      WHERE b.id_empresa = {$this->session->userdata('empresa')} 
                            AND (b.depto = '{$busca['depto']}' OR CHAR_LENGTH('{$busca['depto']}') = 0)
                            AND (b.area = '{$busca['area']}' OR CHAR_LENGTH('{$busca['area']}') = 0)
                            AND (b.setor = '{$busca['setor']}' OR CHAR_LENGTH('{$busca['setor']}') = 0)
                            AND (b.status = '{$busca['status_colaborador']}' OR CHAR_LENGTH('{$busca['status_colaborador']}') = 0)
                      GROUP BY a.id) s 
                WHERE (s.curso = '{$busca['treinamento']}' OR CHAR_LENGTH('{$busca['treinamento']}') = 0)
                      AND (s.id_status = '{$busca['status']}' OR CHAR_LENGTH('{$busca['status']}') = 0)
                      AND (CASE WHEN CHAR_LENGTH('$somenteRealizados') > 0 THEN (s.data_acesso IS NOT NULL AND s.data_finalizacao IS NOT NULL) ELSE 1 = 1 END)";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->resultado < $row->nota_aprovacao or $row->tipo_treinamento == 'P') {
                $acoes = '<a class="btn btn-primary btn-sm" target="_blank" href="' . site_url('ead/cursos_funcionario/editar/' . $row->id) . '" title="Editar"><i class="glyphicon glyphicon-pencil"></i></a>
                          <button class="btn btn-danger btn-sm" onclick="ajaxDelete(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i></button>
                          <a class="btn btn-primary btn-sm" target="_blank" href="' . site_url('ead/treinamento/status/' . $row->id) . '" title="Andamento"><i class="glyphicon glyphicon-align-center"></i></a>
                          <button class="btn btn-warning btn-sm disabled" title="Certificado"><i class="glyphicon glyphicon-certificate"></i></button>';
            } else {
                $acoes = '<a class="btn btn-primary btn-sm" target="_blank" href="' . site_url('ead/cursos_funcionario/editar/' . $row->id) . '" title="Editar"><i class="glyphicon glyphicon-pencil"></i></a>
                          <button class="btn btn-danger btn-sm" onclick="ajaxDelete(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i></button>
                          <a class="btn btn-primary btn-sm" target="_blank" href="' . site_url('ead/treinamento/status/' . $row->id) . '" title="Andamento"><i class="glyphicon glyphicon-align-center"></i></a>
                          <a class="btn btn-warning btn-sm" target="_blank" href="' . site_url('ead/treinamento/certificado/' . $row->id) . '" title="Certificado"><i class="glyphicon glyphicon-certificate"></i></a>';
            }
            $data[] = [
                $row->id_usuario,
                $row->nome,
                $row->curso,
                $row->data_acesso_de,
                $row->data_finalizacao_de,
                $row->nota_aprovacao ? round($row->nota_aprovacao, 2) . '%' : $row->nota_aprovacao,
                $row->resultado ? round($row->resultado, 2) . '%' : $row->resultado,
                $row->status,
                $acoes,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function relatorio()
    {
        $idEmpresa = $this->session->userdata('empresa');
        $depto = $this->input->get('depto');
        $area = $this->input->get('area');
        $setor = $this->input->get('setor');
        $status = $this->input->get('status');
        $treinamento = $this->input->get('treinamento');
        $busca = $this->input->get('busca');
        $somenteRealizados = $this->input->get('somente_realizados');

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
                       s.total_usuarios,
                       s.nome,
                       s.curso,
                       DATE_FORMAT(s.data_acesso, '%d/%m/%Y') AS data_acesso,
                       DATE_FORMAT(s.data_finalizacao, '%d/%m/%Y') AS data_finalizacao,
                       s.nota_aprovacao,
                       s.resultado,
                       s.status,
                       s.id_usuario
                FROM (SELECT a.id, 
                             a.id_usuario,
                             (SELECT COUNT(t.id) 
                              FROM ead_usuarios t 
                              WHERE t.id_usuario = b.id) AS total_usuarios,
                             b.nome,
                             CASE a.tipo_treinamento 
                                  WHEN 'P' THEN a.nome
                                  ELSE c.nome
                                  END AS curso,
                             a.data_inicio,
                             a.data_maxima,
                             MIN(h.data_acesso) AS data_acesso,
                             MAX(h.data_finalizacao) AS data_finalizacao,
                             FORMAT(a.nota_aprovacao, 'de_DE') AS nota_aprovacao,
                             CASE a.tipo_treinamento 
                                  WHEN 'P' THEN FORMAT(a.avaliacao_presencial, 'de_DE')
                                  ELSE FORMAT(ROUND(SUM(j.peso) * 100 / SUM(g.peso), 2), 'de_DE')
                                  END AS resultado,
                             (CASE WHEN COUNT(d.id) = COUNT(h.id) OR a.avaliacao_presencial IS NOT NULL THEN 'Concluído'
                                   WHEN COUNT(h.id) = 0 AND CURDATE() BETWEEN a.data_inicio AND a.data_maxima THEN 'Aberto'
                                   WHEN COUNT(h.id) > 0 AND CURDATE() BETWEEN a.data_inicio AND a.data_maxima THEN 'Em curso'
                                   WHEN a.data_maxima < CURDATE() THEN 'Expirado'
                                   WHEN a.data_inicio < CURDATE() THEN 'Em espera'
                                   END) AS status,
                             (CASE WHEN COUNT(d.id) = COUNT(h.id) OR a.avaliacao_presencial IS NOT NULL THEN '3'
                                   WHEN COUNT(h.id) = 0 AND CURDATE() BETWEEN a.data_inicio AND a.data_maxima THEN '1'
                                   WHEN COUNT(h.id) > 0 AND CURDATE() BETWEEN a.data_inicio AND a.data_maxima THEN '2'
                                   WHEN a.data_maxima < CURDATE() THEN '-1' 
                                   WHEN a.data_inicio < CURDATE() THEN '0'
                                   END) AS id_status
                      FROM ead_usuarios a 
                      INNER JOIN usuarios b ON 
                                 b.id = a.id_usuario 
                      LEFT JOIN ead_cursos c ON c.id = a.id_curso 
                      LEFT JOIN ead_cursos_paginas d ON 
                                 d.id_curso = c.id AND 
                                 d.modulo IN ('quiz', 'atividades') 
                      LEFT JOIN ead_cursos_questoes e ON
                                e.id_pagina = d.id 
                      LEFT JOIN ead_cursos_alternativas g ON 
                                g.id_questao = e.id
                      LEFT JOIN ead_acessos h ON 
                                h.id_curso_usuario = a.id AND 
                                h.id_pagina = e.id_pagina AND 
                                h.data_finalizacao IS NOT NULL
                      LEFT JOIN ead_cursos_resultados i ON 
                                i.id_acesso = h.id AND 
                                i.id_questao = e.id AND 
                                i.id_alternativa = g.id
                      LEFT JOIN ead_cursos_alternativas j ON
                                j.id = i.id_alternativa 
                      LEFT JOIN (SELECT id, MAX(peso) AS peso 
                                 FROM ead_cursos_alternativas 
                                 GROUP BY id_questao) k ON
                                k.id = g.id
                      WHERE b.id_empresa = '$idEmpresa' 
                            AND (b.depto = '$depto' OR CHAR_LENGTH('$depto') = 0)
                            AND (b.area = '$area' OR CHAR_LENGTH('$area') = 0)
                            AND (b.setor = '$setor' OR CHAR_LENGTH('$setor') = 0)
                      GROUP BY a.id) s 
                WHERE (s.id_status = '$status' OR CHAR_LENGTH('$status') = 0)
                      AND (s.curso = '$treinamento' OR CHAR_LENGTH('$treinamento') = 0)
                      AND (CASE WHEN CHAR_LENGTH('$busca') > 0 THEN (s.nome LIKE '%$busca%' OR s.curso LIKE '%$busca%') ELSE 1 = 1 END)
                      AND (CASE WHEN CHAR_LENGTH('$somenteRealizados') > 0 THEN (s.data_acesso IS NOT NULL AND s.data_finalizacao IS NOT NULL) ELSE 1 = 1 END)
                ORDER BY s.nome, 
                         s.curso, 
                         s.data_inicio, 
                         s.data_maxima";

        $data['rows'] = $this->db->query($sql)->result();

        return $this->load->view('ead/funcionarios_pdf', $data, true);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#treinamentos thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#treinamentos thead tr, #treinamentos tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#treinamentos tbody td { font-size: 10px; padding: 5px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 10px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio());

        $this->m_pdf->pdf->Output('Alocação de treinamentos.pdf', 'D');
    }
}
