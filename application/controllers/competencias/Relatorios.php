<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Relatorios extends MY_Controller
{
    public function index()
    {
        $data['id_competencia'] = $this->uri->rsegment(3);
        $data['id_empresa'] = $this->session->userdata('id');

        $this->load->view('competencias/relatorios', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null, string $empresa = null)
    {
        $sql = "SELECT b.nome, 
                       CONCAT_WS('/', b.cargo, b.funcao) as cargo_funcao,
                       a.id,
                       b.id AS id_usuario
                FROM competencias_avaliados a 
                INNER JOIN usuarios b ON 
                           a.id_usuario = b.id
                INNER JOIN competencias c ON 
                           c.id = a.id_competencia 
                WHERE a.id_competencia = '$id' AND 
                      c.id_empresa = '$empresa'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->cargo_funcao,
                '<a class="btn btn-sm btn-primary" href="' . site_url('competencias/relatorios/analise_gap/' . $row->id) . '" title="Analise de GAPs"><i class="glyphicon glyphicon-list-alt"> </i> Analise de GAPs</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('competencias/relatorios/avaliado_avaliadores/' . $row->id) . '" title="Avaliado x Avaliadores"><i class="glyphicon glyphicon-list-alt"> </i> Avaliado x Avaliadores</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('pdi/gerenciar/' . $row->id_usuario) . '" title="PDIs - Planos de Desenvolvimento Individuais" target="_blank">PDIs</a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function analise_gap(string $idAvaliado = null, ?bool $pdf = false)
    {
        if (empty($idAvaliado)) {
            $idAvaliado = $this->uri->rsegment(3, 0);
        }

        $sql = "SELECT c.id,
                       c.nome AS competencia, 
                       c.id_cargo,
                       a.id AS id_avaliado,
                       b.id AS id_usuario, 
                       b.nome AS avaliado,                        
                       DATE_FORMAT(c.data_inicio,'%d/%m/%Y') AS data_inicio, 
                       DATE_FORMAT(c.data_termino,'%d/%m/%Y') AS data_termino, 
                       DATE_FORMAT(curdate(),'%d/%m/%Y') AS data_atual, 
                       (CASE WHEN curdate() between data_inicio and data_termino 
                        THEN 'ok' 
                        ELSE 'expirado' END) AS data_valida
                FROM competencias_avaliados a
                INNER JOIN usuarios b ON
                            b.id = a.id_usuario
                INNER JOIN competencias c ON
                           c.id = a.id_competencia
                WHERE a.id = '$idAvaliado'";
        $avaliacao = $this->db->query($sql)->row();
        if (empty($avaliacao)) {
            die();
        }

        $avaliadores = $this->db
            ->select('a.id, b.id AS id_usuario, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('a.id_avaliado', $idAvaliado)
            ->get('competencias_avaliadores a')
            ->result();

        $arrAvaliadores = [];
        foreach ($avaliadores as $avaliador) {
            $arrAvaliadores[$avaliador->id] = null;
        }
        if ($avaliadores % 2 == 1) {
            $avaliadores[] = (object)['id' => null, 'nome' => null, 'is_avaliado' => ''];
        }

        $cargo = $this->db
            ->where('id', $avaliacao->id_cargo)
            ->get('cargos')
            ->row();

        if (empty($cargo)) {
            exit('Cargo n&atilde;o encontrado!');
        }

        $cargo->ntctf = 0;
        $cargo->ntccf = 0;
        $cargo->ntct = null;
        $cargo->ntcc = null;
        $cargo->idc = null;
        $cargo->idcPerc = null;

        $competencias = $this->db
            ->where('id_cargo', $cargo->id)
            ->get('cargos_competencias')
            ->result();

        $cargoNtct = $arrAvaliadores;
        $cargoNtcc = $arrAvaliadores;
        foreach ($competencias as $competencia) {

            $idc = $arrAvaliadores;
            $idcf = null;

            $dimensoes = $this->db
                ->where('cargo_competencia', $competencia->id)
                ->get('cargos_dimensoes')
                ->result();

            foreach ($dimensoes as $dimensao) {

                $dimensao->idc = $dimensao->peso / 100 * $dimensao->atitude / 100 * $dimensao->nivel;
                $idcf += $dimensao->idc;

                $colaboradores = $this->db
                    ->select('a.id, b.nivel, b.atitude')
                    ->select("$dimensao->peso / 100 * atitude / 100 * nivel AS idc", false)
                    ->join('competencias_resultados b', "b.id_avaliador = a.id AND b.cargo_dimensao = $dimensao->id", 'left')
                    ->where_in('a.id', array_keys($arrAvaliadores))
                    ->get('competencias_avaliadores a')
                    ->result();

                $nivel = null;
                $atitude = null;
                $idco = null;
                $media = $arrAvaliadores;
                foreach ($colaboradores as $colaborador) {
                    if ($colaborador->atitude !== null || $colaborador->nivel !== null) {
                        $nivel += $colaborador->nivel;
                        $atitude += $colaborador->atitude;
                        $idco += $colaborador->idc;
                        $media[$colaborador->id] = true;
                        $idc[$colaborador->id] += $colaborador->idc;
                    }
                }

                $qtdeAvaliadores = count(array_filter($media));

                $gap = new stdClass();
                if ($qtdeAvaliadores) {
                    $gap->nivel = round($nivel / $qtdeAvaliadores, 4);
                    $gap->atitude = round($atitude / $qtdeAvaliadores, 4);
                    $gap->idc = round($idco / $qtdeAvaliadores, 4);
                    $gap->idcPerc = round(($idco / $qtdeAvaliadores) / $dimensao->idc * 100 - 100, 2);
                } else {
                    $gap->nivel = null;
                    $gap->atitude = null;
                    $gap->idc = null;
                    $gap->idcPerc = null;
                }

                $dimensao->colaborador = $gap;

                $competencia->dimensao[$dimensao->id] = $dimensao;
            }

            if ($competencia->tipo_competencia === 'T') {
                $cargo->ntctf += ($competencia->peso / 100 * $idcf);
                foreach ($idc as $k => $row) {
                    if ($row !== null) {
                        $cargoNtct[$k] += ($competencia->peso / 100 * $row);
                    }
                }
            } elseif ($competencia->tipo_competencia === 'C') {
                $cargo->ntccf += ($competencia->peso / 100 * $idcf);
                foreach ($idc as $k => $row) {
                    if ($row !== null) {
                        $cargoNtcc[$k] += ($competencia->peso / 100 * $row);
                    }
                }
            }
        }

        $cargoIdcf = ($cargo->ntctf / 100 * $cargo->peso_competencias_tecnicas) + ($cargo->ntccf / 100 * $cargo->peso_competencias_comportamentais);
        $cargo->idcf = round($cargoIdcf, 4);

        foreach ($cargoNtct as $k => $row) {
            if ($row === null) {
                unset($cargoNtct[$k]);
            }
        }
        foreach ($cargoNtcc as $k => $row) {
            if ($row === null) {
                unset($cargoNtcc[$k]);
            }
        }
        if ($cargoNtct && $cargoNtcc) {
            $mediaNtct = array_sum($cargoNtct) / count($cargoNtct);
            $mediaNtcc = array_sum($cargoNtcc) / count($cargoNtcc);
            $cargo->ntct = round($mediaNtct, 4);
            $cargo->ntcc = round($mediaNtcc, 4);

            $idc = ($mediaNtct / 100 * $cargo->peso_competencias_tecnicas) + ($mediaNtcc / 100 * $cargo->peso_competencias_comportamentais);
            $cargo->idc = round($idc, 4);
            $cargo->idcPerc = round($idc / $cargoIdcf * 100, 4) - 100;
        }

        $vars['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $vars['is_pdf'] = $pdf;
        $vars['dadosAvaliacao'] = $avaliacao;
        $vars['dadosAvaliadores'] = $avaliadores;
        $vars['dadosCargoFuncao'] = $cargo;
        $vars['dadosCompetencias'] = $competencias;

        if ($pdf) {
            $vars['exibirAvaliadores'] = $this->input->get('avaliadores');
            return $this->load->view('competencias/pdf_analise_gap', $vars, true);
        }
        $vars['exibirAvaliadores'] = true;
        $this->load->view('competencias/analise_gap', $vars);
    }

    //--------------------------------------------------------------------

    public function avaliado_avaliadores(string $idAvaliado = null, ?bool $pdf = false)
    {
        if (empty($idAvaliado)) {
            $idAvaliado = $this->uri->rsegment(3, 0);
        }

        $sql = "SELECT c.id,
                       c.nome AS competencia, 
                       c.id_cargo,
                       a.id AS id_avaliado,
                       b.id AS id_usuario, 
                       b.nome AS avaliado,                        
                       DATE_FORMAT(c.data_inicio,'%d/%m/%Y') AS data_inicio, 
                       DATE_FORMAT(c.data_termino,'%d/%m/%Y') AS data_termino, 
                       DATE_FORMAT(curdate(),'%d/%m/%Y') AS data_atual, 
                       (CASE WHEN curdate() between data_inicio and data_termino 
                        THEN 'ok' 
                        ELSE 'expirado' END) AS data_valida
                FROM competencias_avaliados a
                INNER JOIN usuarios b ON
                            b.id = a.id_usuario
                INNER JOIN competencias c ON
                           c.id = a.id_competencia
                WHERE a.id = '$idAvaliado'";
        $avaliacao = $this->db->query($sql)->row();
        if (empty($avaliacao)) {
            die();
        }

        $avaliadores = $this->db
            ->select('a.id, b.id AS id_usuario, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('a.id_avaliado', $idAvaliado)
            ->get('competencias_avaliadores a')
            ->result();

        $arrAvaliadores = [];
        foreach ($avaliadores as $avaliador) {
            $arrAvaliadores[$avaliador->id] = null;
        }
        if ($avaliadores % 2 == 1) {
            $avaliadores[] = (object)['id' => null, 'nome' => null, 'is_avaliado' => ''];
        }

        $cargo = $this->db
            ->where('id', $avaliacao->id_cargo)
            ->get('cargos')
            ->row();

        if (empty($cargo)) {
            exit('Cargo n&atilde;o encontrado!');
        }

        $cargo->ntctf = 0;
        $cargo->ntccf = 0;
        $cargo->ntct = null;
        $cargo->ntcc = null;
        $cargo->idc = null;
        $cargo->idcPerc = null;

        $competencias = $this->db
            ->where('id_cargo', $cargo->id)
            ->get('cargos_competencias')
            ->result();

        $cargoNtct = $arrAvaliadores;
        $cargoNtcc = $arrAvaliadores;
        foreach ($competencias as $competencia) {

            $idc = $arrAvaliadores;
            $idcf = null;

            $dimensoes = $this->db
                ->where('cargo_competencia', $competencia->id)
                ->get('cargos_dimensoes')
                ->result();

            foreach ($dimensoes as $dimensao) {

                $dimensao->idc = $dimensao->peso / 100 * $dimensao->atitude / 100 * $dimensao->nivel;
                $idcf += $dimensao->idc;

                $colaboradores = $this->db
                    ->select('a.id, b.nivel, b.atitude')
                    ->select("$dimensao->peso / 100 * atitude / 100 * nivel AS idc", false)
                    ->join('competencias_resultados b', "b.id_avaliador = a.id AND b.cargo_dimensao = $dimensao->id", 'left')
                    ->where_in('a.id', array_keys($arrAvaliadores))
                    ->get('competencias_avaliadores a')
                    ->result();

                foreach ($colaboradores as $colaborador) {
                    if ($colaborador->atitude !== null || $colaborador->nivel !== null) {
                        $idc[$colaborador->id] += $colaborador->idc;
                    }
                }

                $dimensao->colaboradores = $colaboradores;

                $competencia->dimensao[$dimensao->id] = $dimensao;
            }

            if ($competencia->tipo_competencia === 'T') {
                $cargo->ntctf += ($competencia->peso / 100 * $idcf);
                foreach ($idc as $k => $row) {
                    if ($row !== null) {
                        $cargoNtct[$k] += ($competencia->peso / 100 * $row);
                    }
                }
            } elseif ($competencia->tipo_competencia === 'C') {
                $cargo->ntccf += ($competencia->peso / 100 * $idcf);
                foreach ($idc as $k => $row) {
                    if ($row !== null) {
                        $cargoNtcc[$k] += ($competencia->peso / 100 * $row);
                    }
                }
            }
        }

        $cargoIdcf = ($cargo->ntctf / 100 * $cargo->peso_competencias_tecnicas) + ($cargo->ntccf / 100 * $cargo->peso_competencias_comportamentais);
        $cargo->idcf = round($cargoIdcf, 4);

        foreach ($cargoNtct as $k => $row) {
            if ($row === null) {
                unset($cargoNtct[$k]);
            }
        }
        foreach ($cargoNtcc as $k => $row) {
            if ($row === null) {
                unset($cargoNtcc[$k]);
            }
        }
        if ($cargoNtct && $cargoNtcc) {
            $mediaNtct = array_sum($cargoNtct) / count($cargoNtct);
            $mediaNtcc = array_sum($cargoNtcc) / count($cargoNtcc);
            $cargo->ntct = round($mediaNtct, 4);
            $cargo->ntcc = round($mediaNtcc, 4);

            $idc = ($mediaNtct / 100 * $cargo->peso_competencias_tecnicas) + ($mediaNtcc / 100 * $cargo->peso_competencias_comportamentais);
            $cargo->idc = round($idc, 4);
            $cargo->idcPerc = round($idc / $cargoIdcf * 100, 4) - 100;
        }

        $vars['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $vars['is_pdf'] = $pdf;
        $vars['dadosAvaliacao'] = $avaliacao;
        $vars['dadosAvaliadores'] = $avaliadores;
        $vars['dadosCargoFuncao'] = $cargo;
        $vars['dadosCompetencias'] = $competencias;

        if ($pdf) {
            $vars['exibirAvaliadores'] = $this->input->get('avaliadores');
            return $this->load->view('competencias/pdf_avaliado_avaliadores', $vars, true);
        }
        $vars['exibirAvaliadores'] = true;
        $this->load->view('competencias/avaliado_avaliadores', $vars);
    }

    //--------------------------------------------------------------------

    public function analise_comparativa(string $idAvaliacao = null, ?bool $pdf = false)
    {
        $empresa = $this->session->userdata('empresa');
        $arrSql = ['depto', 'area', 'setor'];
        $vars = array_combine($arrSql, array_pad([], count($arrSql), []));
        foreach ($arrSql as $field) {
            $sql = "SELECT DISTINCT(TRIM($field)) AS $field 
                    FROM usuarios 
                    WHERE id_empresa = '$empresa' AND NOT
                          ($field IS NULL OR $field = '')";
            $rows = $this->db->query($sql)->result_array();
            $vars[$field] = ['' => 'Todos'];
            foreach ($rows as $row) {
                $vars[$field][$row[$field]] = $row[$field];
            }
        }

        $vars['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $avaliacao = $this->db
            ->select("id, nome, DATE_FORMAT(data_inicio, '%d/%m/%Y') AS data_inicio", false)
            ->select("DATE_FORMAT(data_termino, '%d/%m/%Y') AS data_termino", false)
            ->where('id', $idAvaliacao)
            ->get('competencias')
            ->row();

        $vars['avaliacao'] = $avaliacao;
        $vars['data_atual'] = date('d/m/Y');

        $qb = $this->db
            ->select('a.id_usuario AS avaliado, d.id AS id_cargo, b.id, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('competencias c', 'c.id = a.id_competencia')
            ->join('cargos d', 'd.id = c.id_cargo')
            ->where('c.id', $idAvaliacao);
        $avaliados = $this->input->get('avaliados');
        if ($avaliados) {
            $qb->where_in('a.id_usuario', $this->input->get('avaliados'));
        }
        $vars['avaliados'] = $qb
            ->get('competencias_avaliados a')
            ->result();

        $cargos = [];
        $arrAvaliados = [];
        $vars['avaliadores'] = [];
        foreach ($vars['avaliados'] as $avaliado) {
            $vars['avaliadores'][$avaliado->id] = $avaliado->nome;
            $arrAvaliados[] = $avaliado->avaliado;
            $cargos[] = $avaliado->id_cargo;
        }
        $cargos = array_unique($cargos);
        $strAvaliados = implode(',', $arrAvaliados);

        foreach ($cargos as $k => $cargo) {
            $competencias = $this->db
                ->where('id_cargo', $cargo)
                ->get('cargos_competencias')
                ->result();

            foreach ($competencias as $competencia) {
                $competencia->dimensao = $this->db
                    ->select('id, nome, nivel, atitude')
                    ->select('(((CAST(peso AS DECIMAL) / 100) * nivel) * (atitude / 100)) AS IDc', false)
                    ->where('cargo_competencia', $competencia->id)
                    ->get('cargos_dimensoes')
                    ->result();

                foreach ($competencia->dimensao as $dimensao) {
                    if ($avaliados) {
                        $sql = "SELECT s.id, 
                                   s.nome, 
                                   SUM(s.nivel) / COUNT(s.avaliador) as nivel, 
                                   SUM(s.atitude) / COUNT(s.avaliador) as atitude,
                                   (((CAST(s.peso AS DECIMAL) / 100) * (SUM(s.nivel) / COUNT(s.avaliador))) * ((SUM(s.atitude) / COUNT(s.avaliador)) / 100)) AS IDc
                            FROM (SELECT a.id, 
                                         a.nome, 
                                         e.nivel,
                                         e.atitude, 
                                         d.id_usuario AS avaliador,
                                         f.peso
                                  FROM usuarios a
                                  INNER JOIN competencias_avaliados b ON
                                             b.id_usuario = a.id
                                  INNER JOIN competencias c ON 
                                             c.id = b.id_competencia
                                  INNER JOIN competencias_avaliadores d ON 
                                             d.id_avaliado = b.id
                                  LEFT JOIN competencias_resultados e ON 
                                            e.id_avaliador = d.id AND
                                            e.cargo_dimensao = '$dimensao->id' 
                                  LEFT JOIN cargos_dimensoes f ON 
                                            f.id = e.cargo_dimensao 
                                  WHERE c.id = '$idAvaliacao' AND a.id IN($strAvaliados)) s 
                            GROUP BY s.id";
                        $dimensao->colaboradores = $this->db->query($sql)->result();

                        foreach ($dimensao->colaboradores as $colaborador) {
                            $colaborador->nivel = $colaborador->nivel !== null ? round($colaborador->nivel, 4) : null;
                            $colaborador->atitude = $colaborador->atitude !== null ? round($colaborador->atitude, 4) : null;
                            $colaborador->IDc = $colaborador->IDc !== null ? round($colaborador->IDc, 4) : null;
                        }
                    }
                    $dimensao->nivel = $dimensao->nivel !== null ? round($dimensao->nivel, 4) : null;
                    $dimensao->atitude = $dimensao->atitude !== null ? round($dimensao->atitude, 4) : null;
                    $dimensao->IDc = $dimensao->IDc !== null ? round($dimensao->IDc, 4) : null;
                }
            }
            $vars['cargos'][$k] = $competencias;
        }

        $vars['is_pdf'] = $pdf;
        if ($pdf) {
            $vars['exibirAvaliadores'] = $this->input->get('avaliadores');
            return $this->load->view('competencias/pdf_analise_comparativa', $vars, true);
        }
        $vars['exibirAvaliadores'] = true;
        $this->load->view('competencias/analise_comparativa', $vars);
    }

    //--------------------------------------------------------------------

    public function ajax_analise_comparativa()
    {
        $idAvaliacao = $this->input->post('id_avaliacao');
        $idAvaliados = $this->input->post('avaliados');
        $vars = [];
        if ($idAvaliados) {
            $avaliados = implode(',', $idAvaliados);
        } else {
            exit(json_encode($vars));
        }

        $rows = $this->db
            ->select('distinct(c.id)')
            ->join('competencias_avaliados b', 'b.id_competencia = a.id')
            ->join('cargos c', 'c.id = a.id_cargo')
            ->where('a.id', $idAvaliacao)
            ->where_in('b.id_usuario', $idAvaliados)
            ->get('competencias a')
            ->result();

        $cargos = [];
        foreach ($rows as $row) {
            $cargos[] = $row->id;
        }

        foreach ($cargos as $cargo) {
            $competencias = $this->db
                ->select('id, nome')
                ->where('id_cargo', $cargo)
                ->get('cargos_competencias')
                ->result();

            foreach ($competencias as $competencia) {
                $competencia->dimensao = $this->db
                    ->select('id, nome, nivel, atitude', true)
                    ->select('(((CAST(peso AS DECIMAL) / 100) * nivel) * (atitude / 100)) AS IDc', false)
                    ->where('cargo_competencia', $competencia->id)
                    ->get('cargos_dimensoes')
                    ->result();

                foreach ($competencia->dimensao as $dimensao) {
                    $sql = "SELECT s.id, 
                                   s.nome, 
                                   SUM(s.nivel) / COUNT(s.nivel) as nivel, 
                                   SUM(s.atitude) / COUNT(s.atitude) as atitude,
                                   SUM(s.IDc) / COUNT(s.IDc) as IDc
                            FROM (SELECT a.id, 
                                         a.nome, 
                                         e.nivel,
                                         e.atitude, 
                                         f.peso / 100 * e.atitude / 100 * e.nivel AS IDc
                                  FROM usuarios a
                                  INNER JOIN competencias_avaliados b ON
                                             b.id_usuario = a.id
                                  INNER JOIN competencias c ON 
                                             c.id = b.id_competencia
                                  INNER JOIN competencias_avaliadores d ON 
                                             d.id_avaliado = b.id
                                  LEFT JOIN competencias_resultados e ON 
                                            e.id_avaliador = d.id AND
                                            e.cargo_dimensao = '$dimensao->id' 
                                  LEFT JOIN cargos_dimensoes f ON 
                                            f.id = e.cargo_dimensao 
                                  WHERE c.id = '$idAvaliacao' AND a.id IN($avaliados)) s 
                            GROUP BY s.id";
                    $dimensao->colaboradores = $this->db->query($sql)->result();

                    $dados = [];
                    foreach ($dimensao->colaboradores as $colaborador) {
                        if ($colaborador->nivel !== null) {
                            $colaborador->nivel = round($colaborador->nivel, 4);
                            $colaborador->gapNivel = $dimensao->nivel ? round(($colaborador->nivel / $dimensao->nivel - 1) * 100, 2) : 0;
                        } else {
                            $colaborador->nivel = null;
                            $colaborador->gapNivel = null;
                        }

                        if ($colaborador->atitude !== null) {
                            $colaborador->atitude = round($colaborador->atitude, 4);
                            $colaborador->gapAtitude = $dimensao->atitude ? round(($colaborador->atitude / $dimensao->atitude - 1) * 100, 2) : 0;
                        } else {
                            $colaborador->atitude = null;
                            $colaborador->gapAtitude = null;
                        }

                        if ($colaborador->IDc !== null) {
                            $colaborador->IDc = round($colaborador->IDc, 4);
                            $colaborador->gapIDc = $dimensao->IDc ? round(($colaborador->IDc / $dimensao->IDc - 1) * 100, 2) : 0;
                        } else {
                            $colaborador->IDc = null;
                            $colaborador->gapIDc = null;
                        }

                        $dados[] = [
                            $colaborador->nome,
                            $colaborador->nivel,
                            $colaborador->gapNivel,
                            $colaborador->atitude,
                            $colaborador->gapAtitude,
                            $colaborador->IDc,
                            $colaborador->gapIDc,
                        ];
                    }

                    $dimensao->nivel = $dimensao->nivel !== null ? round($dimensao->nivel, 4) : null;
                    $dimensao->atitude = $dimensao->atitude !== null ? round($dimensao->atitude, 4) : null;
                    $dimensao->IDc = $dimensao->IDc !== null ? round($dimensao->IDc, 4) : null;

                    $vars[] = [
                        'id' => $dimensao->id,
                        'dados' => $dados,
                    ];
                }
            }
        }

        echo json_encode($vars);
    }

    //--------------------------------------------------------------------

    public function pdf_avaliado_avaliadores()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.avaliacao thead th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= 'table.avaliacao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.avaliacao tbody tr.avaliador { border-width: 1px; border-color: #ddd; } ';
        $stylesheet .= 'table.avaliacao tbody td { font-size: 12px; padding: 5px; } ';
        $stylesheet .= 'table.avaliacao tbody tr.avaliador td { width: 50%; border-width: 1px; border-color: #ddd; } ';

        $stylesheet .= 'table.avaliado thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= 'table.avaliado tbody td { font-size: 12px; padding: 5px; text-align: right; } ';
        $stylesheet .= 'table.avaliado tbody td:nth-child(1) { text-align: left; } ';

        $stylesheet .= 'table.competencias thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5; } ';
        $stylesheet .= 'table.competencias thead tr:nth-child(1) th { background-color: #dff0d8; } ';
        $stylesheet .= 'table.competencias tbody td { font-size: 12px; padding: 5px; text-align: right; } ';
        $stylesheet .= 'table.competencias tbody td:nth-child(1) { text-align: left; }';


        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->avaliado_avaliadores($this->uri->rsegment(3), true));

        $row = $this->db
            ->select('b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('a.id', $this->uri->rsegment(3))
            ->get('competencias_avaliados a')
            ->row();

        $this->m_pdf->pdf->Output("Aval-$row->nome.pdf", 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_analise_comparativa()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.avaliacao thead th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= 'table.avaliacao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.avaliacao tbody tr.avaliador { border-width: 1px; border-color: #ddd; } ';
        $stylesheet .= 'table.avaliacao tbody td { font-size: 12px; padding: 5px; } ';
        $stylesheet .= 'table.avaliacao tbody tr.avaliador td { width: 50%; border-width: 1px; border-color: #ddd; } ';

        $stylesheet .= 'table.avaliado thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= 'table.avaliado tbody td { font-size: 12px; padding: 5px; text-align: right; } ';
        $stylesheet .= 'table.avaliado tbody td:nth-child(1) { text-align: left; } ';

        $stylesheet .= 'section.panel { border-color: #ddd; } ';
        $stylesheet .= 'section.panel panel-heading { background: #000; font-size: 14px; font-weight: bold; } ';
        $stylesheet .= 'table.competencias thead td { font-size: 12px; padding: 5px; background: #dff0d8; color: #3c763d; font-weight: bold; } ';
        $stylesheet .= 'table.competencias thead tr th { font-size: 12px; font-weight: bold; } ';
        $stylesheet .= 'table.competencias tbody td { font-size: 12px; padding: 5px; text-align: right; } ';
        $stylesheet .= 'table.competencias tbody td:nth-child(1) { text-align: left; }';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->analise_comparativa($this->uri->rsegment(3), true));

        $row = $this->db
            ->select('nome')
            ->where('id', $this->uri->rsegment(3))
            ->get('competencias')
            ->row();

        $this->m_pdf->pdf->Output('AComp_-_' . $row->nome . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_andamento()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.avaliacao thead th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= 'table.avaliacao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.avaliacao tbody tr.avaliador { border-width: 1px; border-color: #ddd; } ';
        $stylesheet .= 'table.avaliacao tbody td { font-size: 12px; padding: 5px; } ';
        $stylesheet .= 'table.avaliacao tbody tr.avaliador td { width: 50%; border-width: 1px; border-color: #ddd; } ';

        $stylesheet .= 'table.avaliado thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= 'table.avaliado tbody td { font-size: 12px; padding: 5px; text-align: right; } ';
        $stylesheet .= 'table.avaliado tbody td:nth-child(1) { text-align: left; } ';

        $stylesheet .= 'table.competencias thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5; } ';
        $stylesheet .= 'table.competencias thead tr:nth-child(1) th { background-color: #dff0d8; } ';
        $stylesheet .= 'table.competencias tbody td { font-size: 11px; padding: 5px; text-align: right; } ';
        $stylesheet .= 'table.competencias tbody td:nth-child(1) { text-align: left; }';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->andamento($this->uri->rsegment(3), true));

        $row = $this->db
            ->select('nome')
            ->where('id', $this->uri->rsegment(3))
            ->get('competencias')
            ->row();

        $this->m_pdf->pdf->Output('andamento_-_' . $row->nome . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_analise_gap()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.avaliacao thead th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= 'table.avaliacao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.avaliacao tbody tr.avaliador { border-width: 1px; border-color: #ddd; } ';
        $stylesheet .= 'table.avaliacao tbody td { font-size: 12px; padding: 5px; } ';
        $stylesheet .= 'table.avaliacao tbody tr.avaliador td { width: 50%; border-width: 1px; border-color: #ddd; } ';

        $stylesheet .= 'table.avaliado thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= 'table.avaliado tbody td { font-size: 12px; padding: 5px; text-align: right; } ';
        $stylesheet .= 'table.avaliado tbody td:nth-child(1) { text-align: left; } ';

        $stylesheet .= 'table.competencias thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5; } ';
        $stylesheet .= 'table.competencias thead tr:nth-child(1) th { background-color: #dff0d8; } ';
        $stylesheet .= 'table.competencias tbody td { font-size: 12px; padding: 5px; text-align: right; } ';
        $stylesheet .= 'table.competencias tbody td:nth-child(1) { text-align: left; }';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->analise_gap($this->uri->rsegment(3), true));

        $row = $this->db
            ->select('b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('a.id', $this->uri->rsegment(3))
            ->get('competencias_avaliados a')
            ->row();

        $this->m_pdf->pdf->Output("GAP-$row->nome.pdf", 'D');
    }

    //--------------------------------------------------------------------

    public function andamento(string $idCompetencia = null, ?bool $pdf = false)
    {
        $vars = [];

        $vars['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $sqlCabecalho = "SELECT nome, 
                                 DATE_FORMAT(data_inicio,'%d/%m/%Y') AS data_inicio, 
                                 DATE_FORMAT(data_termino,'%d/%m/%Y') AS data_termino, 
                                 DATE_FORMAT(curdate(),'%d/%m/%Y') AS data_atual, 
                                 case when curdate() between data_inicio and data_termino 
                                      then 'ok' 
                                      else 'expirado' end AS data_valida 
                          FROM competencias 
                          WHERE id = '$idCompetencia'";
        $vars['dadosAvaliacao'] = $this->db->query($sqlCabecalho)->row();

        $competencias = $this->db
            ->select("b.id, b.nome, '' AS dimensao", false)
            ->join('cargos_competencias b', 'b.id_cargo = a.id_cargo')
            ->where('a.id', $idCompetencia)
            ->get('competencias a')
            ->result();

        $arrayRel = [];
        foreach ($competencias as $competencia) {
            $competencia->dimensao = [];
            $arrayRel[$competencia->id] = $competencia;
        }

        $status = $this->input->get('status');

        $sql = "SELECT s.id, 
                       s.nome, 
                       s.avaliador, 
                       s.avaliado,
                       s.status
                FROM (SELECT a.id, 
                             a.nome,
                             h.nome AS avaliador, 
                             f.nome AS avaliado,
                             (CASE WHEN count(b.id) = count(i.id) 
                              THEN 'Avaliado'
                              ELSE 'Avaliar' END) AS status
                      FROM cargos_competencias a
                      INNER JOIN cargos_dimensoes b ON 
                                 b.cargo_competencia = a.id 
                      INNER JOIN cargos c ON 
                                 c.id = a.id_cargo
                      INNER JOIN competencias d ON 
                                 d.id_cargo = c.id
                      INNER JOIN competencias_avaliados e ON 
                                 e.id_competencia = d.id
                      INNER JOIN usuarios f ON 
                                 f.id = e.id_usuario
                      INNER JOIN competencias_avaliadores g ON 
                                 g.id_avaliado = e.id
                      INNER JOIN usuarios h ON 
                                 h.id = g.id_usuario
                      LEFT JOIN competencias_resultados i ON 
                                i.id_avaliador = g.id AND 
                                i.cargo_dimensao = b.id
                      WHERE d.id = '$idCompetencia'
                      GROUP BY a.id, 
                               g.id) s ";
        if ($status == 'avaliado') {
            $sql .= "WHERE s.status = 'avaliado'";
        } elseif ($status == 'avaliar') {
            $sql .= "WHERE s.status = 'avaliar'";
        }

        $rows = $this->db->query($sql)->result();
        foreach ($rows as $row) {
            $arrayRel[$row->id]->dimensao[] = [
                'avaliador' => $row->avaliador,
                'avaliado' => $row->avaliado,
                'status' => $row->status,
            ];
        }

        $vars['dadosAvaliadores'] = $arrayRel;
        $vars['is_pdf'] = $pdf;

        if ($pdf) {
            return $this->load->view('competencias/pdf_andamento', $vars, true);
        }
        $this->load->view('competencias/andamento', $vars);
    }

    //--------------------------------------------------------------------

    public function ajax_andamento()
    {
        $idCompetencia = $this->input->post('id');
        $status = $this->input->post('status');

        $competencias = $this->db
            ->select("b.id, b.nome, '' AS dimensao", false)
            ->join('cargos_competencias b', 'b.id_cargo = a.id_cargo')
            ->where('a.id', $idCompetencia)
            ->get('competencias a')
            ->result();

        $arrayRel = [];
        foreach ($competencias as $competencia) {
            $competencia->dimensao = [];
            $arrayRel[$competencia->id] = $competencia;
        }

        $sql = "SELECT s.id, 
                       s.nome, 
                       s.avaliador, 
                       s.avaliado,
                       s.status
                FROM (SELECT a.id, 
                             a.nome,
                             h.nome AS avaliador, 
                             f.nome AS avaliado,
                             (CASE WHEN count(b.id) = count(i.id) 
                              THEN 'Avaliado'
                              ELSE 'Avaliar' END) AS status
                      FROM cargos_competencias a
                      INNER JOIN cargos_dimensoes b ON 
                                 b.cargo_competencia = a.id 
                      INNER JOIN cargos c ON 
                                 c.id = a.id_cargo
                      INNER JOIN competencias d ON 
                                 d.id_cargo = c.id
                      INNER JOIN competencias_avaliados e ON 
                                 e.id_competencia = d.id
                      INNER JOIN usuarios f ON 
                                 f.id = e.id_usuario
                      INNER JOIN competencias_avaliadores g ON 
                                 g.id_avaliado = e.id
                      INNER JOIN usuarios h ON 
                                 h.id = g.id_usuario
                      LEFT JOIN competencias_resultados i ON 
                                i.id_avaliador = g.id AND 
                                i.cargo_dimensao = b.id
                      WHERE d.id = '$idCompetencia'
                      GROUP BY a.id, 
                               g.id) s ";
        if ($status == 'avaliado') {
            $sql .= "WHERE s.status = 'avaliado'";
        } elseif ($status == 'avaliar') {
            $sql .= "WHERE s.status = 'avaliar'";
        }
        $rows = $this->db->query($sql)->result();
        foreach ($rows as $row) {
            $arrayRel[$row->id]->dimensao[] = [
                $row->avaliador,
                $row->avaliado,
                $row->status,
            ];
        }

        $vars = [];
        foreach ($arrayRel as $rel) {
            $vars[] = [
                'id' => $rel->id,
                'dados' => $rel->dimensao,
            ];
        }

        echo json_encode($vars);
    }
}
