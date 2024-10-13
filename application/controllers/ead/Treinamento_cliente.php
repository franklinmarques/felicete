<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Treinamento_cliente extends MY_Controller
{
    public function index()
    {
        if ($this->session->userdata('tipo') == 'cliente') {
            $usuario = $this->session->userdata('id');
        } else {
            $usuario = null;
        }

        $row = $this->db
            ->get_where('ead_clientes', ['id' => $usuario])
            ->row();

        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['categorias'] = $this->db->query("SELECT distinct(a.categoria) FROM ead_cursos a INNER JOIN ead_clientes_treinamentos b ON b.id_curso = a.id INNER JOIN ead_clientes c ON c.id = b.id_usuario WHERE c.email = '$row->email' AND CHAR_LENGTH(a.categoria) > 0");
        $data['areas_conhecimento'] = $this->db->query("SELECT distinct(a.area_conhecimento) FROM ead_cursos a INNER JOIN ead_clientes_treinamentos b ON b.id_curso = a.id INNER JOIN ead_clientes c ON c.id = b.id_usuario WHERE c.email = '$row->email' AND CHAR_LENGTH(a.area_conhecimento) > 0");
        $this->load->view('ead/treinamento_cliente', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);
        $categoria = $busca['categoria'];
        $areaConhecimento = $busca['area_conhecimento'];
        $email = $this->session->userdata('email');

        $sql = "SELECT c.nome, 
                       a.data_inicio,
                       a.data_maxima,
                       a.id, 
                       c.categoria, 
                       c.area_conhecimento, 
                       a.nota_aprovacao, 
                       ROUND(SUM(j.peso) * 100 / SUM(g.peso), 2) AS resultado
                FROM ead_clientes_treinamentos a 
                INNER JOIN ead_clientes b ON 
                           b.id = a.id_usuario 
                INNER JOIN ead_cursos c ON c.id = a.id_curso 
                INNER JOIN ead_cursos_paginas d ON 
                           d.id_curso = c.id 
                LEFT JOIN ead_cursos_questoes e ON
                          e.id_pagina = d.id AND 
                          d.modulo = 'atividades' 
                LEFT JOIN biblioteca_questoes f ON 
                          f.id = e.id_biblioteca AND 
                          f.tipo = 1
                LEFT JOIN biblioteca_alternativas g ON 
                          g.id_questao = f.id AND 
                          g.peso > 0 
                LEFT JOIN ead_acessos h ON 
                          h.id_curso_usuario = a.id AND 
                          h.id_pagina = e.id_pagina AND 
                          h.data_finalizacao IS NOT NULL
                LEFT JOIN ead_cursos_resultados i ON 
                          i.id_acesso = h.id AND 
                          i.id_questao = f.id AND 
                          i.id_alternativa = g.id
                LEFT JOIN biblioteca_alternativas j ON 
                          j.id = i.id_alternativa 
                WHERE b.email = '$email' AND 
                      (c.categoria = '$categoria' OR CHAR_LENGTH('$categoria') = 0) AND
                      (c.area_conhecimento = '$areaConhecimento' OR CHAR_LENGTH('$areaConhecimento') = 0)
                      GROUP BY a.id 
                      ORDER by a.id DESC";

        $this->load->library('dataTables', ['search' => ['nome']]);

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $btn = '';
            if (date('Ymd', strtotime(str_replace('/', '-', $row->data_maxima))) >= date('Ymd') || empty($row->data_maxima)) {
                $btn .= '<a class="btn btn-warning btn-sm" target="_blank" title="Acessar" href="' . site_url('ead/treinamento_cliente/acessar/' . $row->id) . '"><i class="fa fa-book"></i><span class="hidden-xs hidden-sm"> Acessar</span></a>';
            } else {
                $btn .= '<button class="btn btn-warning btn-sm disabled" title="Acessar"><i class="fa fa-book"></i><span class="hidden-xs hidden-sm"> Acessar</span></button>';
            }
            $btn .= '<a class="btn btn-info btn-sm" title="Andamento" href="' . site_url('ead/treinamento_cliente/status/' . $row->id) . '"><i class="glyphicon glyphicon-align-center"></i> <span class="hidden-xs hidden-sm"> Andamento</span></a>';
            if ($this->agent->is_mobile() == false) {
                if ($row->nota_aprovacao > 0 and $row->resultado < $row->nota_aprovacao) {
                    $btn .= '<button class="btn btn-sm disabled" title="Certificado"><i class="fa fa-lock text-danger"></i> <span class="hidden-xs hidden-sm"> Certificado</span></button>';
                } else {
                    $btn .= '<a class="btn btn-success btn-sm" title="Certificado" href="' . site_url('ead/treinamento_cliente/certificado/' . $row->id) . '" target="_blank"><i class="fa fa-print"></i><span class="hidden-xs hidden-sm"> Certificado</span></a>';
                }
            }
            $data[] = [
                $row->nome,
                datetimeFormat($row->data_inicio),
                datetimeFormat($row->data_maxima),
                $btn,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function acessar()
    {
        $sql = "SELECT s.id, 
                       s.nome, 
                       s.id_curso_usuario, 
                       s.progressao_linear,
                       MIN(s.ordem) AS pagina_inicial,
                       MAX(s.ordem) AS pagina_final,
                       MAX(s.ultima_pagina_acessada) AS ultima_pagina_acessada,
                       MAX(s.ultima_pagina_finalizada) AS ultima_pagina_finalizada,                  
                       MIN(s.acesso_pendente) AS acesso_pendente,
                       MIN(s.finalizacao_pendente) AS finalizacao_pendente
                FROM (SELECT a.id, 
                             a.nome, 
                             c.id AS id_curso_usuario, 
                             a.progressao_linear,
                             b.ordem,
                             CASE WHEN d.data_acesso = (SELECT MAX(e.data_acesso) 
                                                        FROM ead_acessos e 
                                                        WHERE e.id_curso_usuario = {$this->uri->rsegment(3, 0)}) 
                                  THEN b.ordem 
                                  ELSE NULL END as ultima_pagina_acessada, 
                             CASE WHEN d.data_acesso IS NULL
                                  THEN b.ordem END AS acesso_pendente,
                             CASE WHEN d.data_finalizacao = (SELECT MAX(f.data_finalizacao) 
                                                             FROM ead_acessos f 
                                                             WHERE f.id_curso_usuario = {$this->uri->rsegment(3, 0)}) 
                                  THEN b.ordem 
                                  ELSE NULL END as ultima_pagina_finalizada,
                             CASE WHEN d.data_finalizacao IS NULL
                                  THEN b.ordem END AS finalizacao_pendente
                      FROM ead_cursos a 
                      INNER JOIN ead_cursos_paginas b ON 
                                 b.id_curso = a.id 
                      INNER JOIN ead_clientes_treinamentos c ON 
                                 c.id_curso = a.id 
                      INNER JOIN ead_clientes c2 ON 
                                 c2.id = c.id_usuario
                      LEFT JOIN ead_clientes_acessos d ON 
                                d.id_curso_usuario = c.id AND 
                                d.id_pagina = b.id 
                      WHERE c.id = {$this->uri->rsegment(3, 0)} AND 
                            c2.email = '{$this->session->userdata('email')}') s";
        $curso = $this->db->query($sql)->row();

        if (empty($curso)) {
            redirect(site_url('ead/treinamento'));
        }

        if ($curso->ultima_pagina_finalizada === null and $curso->ultima_pagina_acessada === null) {
            $proximaPagina = $curso->pagina_inicial;
        } else {
            $qb = $this->db
                ->select('ordem')
                ->where('id_curso', $curso->id);
            if ($curso->ultima_pagina_finalizada === null) {
                $qb->where('ordem >', $curso->ultima_pagina_acessada);
            } else {
                $qb->where('ordem >', $curso->ultima_pagina_finalizada);
            }
            $ultimaPagina = $this->db
                ->limit(1)
                ->get('ead_cursos_paginas')
                ->row();

            if ($ultimaPagina) {
                $proximaPagina = $ultimaPagina->ordem;
            } elseif ($curso->acesso_pendente) {
                $proximaPagina = $curso->acesso_pendente;
            } elseif ($curso->finalizacao_pendente) {
                $proximaPagina = $curso->finalizacao_pendente;
            } else {
                $proximaPagina = $curso->pagina_final;
            }
        }

        $paginaAtual = $this->db
            ->select('a.*, c.id_curso_usuario')
            ->select('(CASE WHEN c.data_acesso IS NOT NULL THEN 1 ELSE 0 END) AS acesso', false)
            ->select('(CASE WHEN c.data_finalizacao IS NOT NULL THEN 1 ELSE 0 END) AS status', false)
            ->select('(SELECT MAX(e.ordem) FROM ead_cursos_paginas e WHERE e.id_curso = a.id_curso AND e.ordem < a.ordem) AS anterior', false)
            ->select('(SELECT MIN(e.ordem) FROM ead_cursos_paginas e WHERE e.id_curso = a.id_curso AND e.ordem > a.ordem) AS proxima', false)
            ->select('COUNT(d.id) AS resultado', false)
            ->join('ead_clientes_treinamentos b', 'b.id_curso = a.id_curso')
            ->join('ead_clientes b2', 'b2.id = b.id_usuario')
            ->join('ead_clientes_acessos c', 'c.id_curso_usuario = b.id AND c.id_pagina = a.id', 'left')
            ->join('ead_clientes_resultados d', 'd.id_acesso = c.id', 'left')
            ->where('a.id_curso', $curso->id)
            ->where('b2.email', $this->session->userdata('email'))
            ->where('a.ordem', $this->uri->rsegment(4, $proximaPagina))
            ->get('ead_cursos_paginas a')
            ->row();

        switch ($paginaAtual->modulo) {
            case 'quiz':
            case 'atividades':
                $qb = $this->db
                    ->select('a.*, null AS alternativas, null AS resposta', false)
                    ->join('ead_cursos_paginas b', 'b.id = a.id_pagina');
                if ($paginaAtual->aleatorizacao == 'T' || $paginaAtual->aleatorizacao == 'P') {
                    $qb->order_by('rand()');
                } else {
                    $qb->order_by('a.id', 'asc');
                }
                $perguntas = $qb
                    ->get_where('ead_cursos_questoes a', ['b.id' => $paginaAtual->id])
                    ->result();

                $sql2 = "SELECT c.id_questao, c.id_alternativa, c.resposta 
                         FROM ead_clientes_acessos a 
                         INNER JOIN ead_cursos_paginas b ON 
                                    b.id = a.id_pagina
                         INNER JOIN ead_clientes_resultados c ON 
                                    c.id_acesso = a.id
                         WHERE a.id_curso_usuario = '$paginaAtual->id_curso_usuario' AND
                               b.ordem = '$paginaAtual->ordem'";
                $sqlRespostas = $this->db->query($sql2)->result();
                $resposta = [];
                foreach ($sqlRespostas as $sqlResposta) {
                    $resposta[$sqlResposta->id_questao] = $sqlResposta;
                }

                foreach ($perguntas as $pergunta) {
                    $checked = $resposta[$pergunta->id]->id_alternativa ?? 'NULL';

                    $qb = $this->db
                        ->select('a.id, a.alternativa, a.peso')
                        ->select("CASE WHEN $checked = a.id THEN 1 ELSE 0 END AS checked", false)
                        ->join('ead_cursos_questoes b', 'b.id = a.id_questao')
                        ->where('b.id', $pergunta->id);
                    if ($paginaAtual->aleatorizacao == 'T' || $paginaAtual->aleatorizacao == 'A') {
                        $qb->order_by('rand()');
                    } else {
                        $qb->order_by('a.id', 'asc');
                    }
                    $pergunta->alternativas = $qb
                        ->get('ead_cursos_alternativas a')
                        ->result();

                    $pergunta->resposta = $resposta[$pergunta->id]->resposta ?? '';
                }

                $data['perguntas'] = $perguntas;
                break;
            case 'url':
                $data['url_final'] = $paginaAtual->url;

                switch ($paginaAtual->url) {
                    # Youtube novo
                    case strpos($paginaAtual->url, 'youtube') > 0:
                        $urlVideo = explode('?v=', $paginaAtual->url);
                        $data['url_final'] = 'https://www.youtube.com/embed/' . $urlVideo[1] . '?enablejsapi=1';
                        break;
                    # Vimeo
                    case strpos($paginaAtual->url, 'vimeo') > 0:
                        $urlVideo = explode('/', $paginaAtual->url);
                        $data['url_final'] = 'https://player.vimeo.com/video/' . $urlVideo[3];
                        break;
                }
                break;
            case 'mapas':
            case 'simuladores':
            case 'aula-digital':
            case 'jogos':
            case 'livros-digitais':
            case 'infograficos':
            case 'experimentos':
            case 'softwares':
            case 'audios':
            case 'multimidia':
            case 'links-externos':
                $data['biblioteca'] = $this->db
                    ->get_where('biblioteca', ['id' => $paginaAtual->biblioteca])
                    ->row();
        }

        if ($paginaAtual->acesso == 0) {
            $arrAcesso = [
                'id_curso_usuario' => $curso->id_curso_usuario,
                'id_pagina' => $paginaAtual->id,
                'data_acesso' => date('Y-m-d H:i:s'),
                'data_finalizacao' => ($paginaAtual->ordem === '0' ? date('Y-m-d H:i:s') : null),
            ];
            $this->db->insert('ead_clientes_acessos', $arrAcesso);
            $curso->id_acesso = $this->db->insert_id();
        } else {
            $arrAcesso = [
                'data_atualizacao' => date('Y-m-d H:i:s'),
            ];
            $where = [
                'id_curso_usuario' => $curso->id_curso_usuario,
                'id_pagina' => $paginaAtual->id,
            ];
            $this->db->update('ead_clientes_acessos', $arrAcesso, $where);
        }

        $data['curso'] = $curso;
        $data['paginaatual'] = $paginaAtual;
        $data['andamento'] = 100;

        $data['paginas'] = $this->db
            ->select('a.id, a.ordem, a.titulo')
            ->select('(CASE WHEN c.data_acesso IS NOT NULL THEN 1 ELSE 0 END) AS acesso', false)
            ->select('(CASE WHEN c.data_finalizacao IS NOT NULL THEN 1 ELSE 0 END) AS status', false)
            ->join('ead_clientes_treinamentos b', 'b.id_curso = a.id_curso')
            ->join('ead_clientes b2', 'b2.id = b.id_usuario')
            ->join('ead_clientes_acessos c', 'c.id_curso_usuario = b.id AND c.id_pagina = a.id', 'left')
            ->where('a.id_curso', $curso->id)
            ->where('b2.email', $this->session->userdata('email'))
            ->order_by('a.ordem', 'asc')
            ->get('ead_cursos_paginas a')
            ->result();

        $this->load->view('ead/acessar_curso_cliente', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_tempo_estudo()
    {
        $idCurso = $this->input->post('id_curso');
        $idPagina = $this->input->post('id_pagina');

        $row = $this->db
            ->select('a.id, a.data_acesso, a.data_atualizacao')
            ->join('ead_clientes_treinamentos b', 'b.id = a.id_curso_usuario')
            ->join('ead_clientes b2', 'b2.id = b.id_usuario')
            ->join('ead_cursos_paginas c', 'c.id = a.id_pagina')
            ->where('b.id_curso', $idCurso)
            ->where('a.id_pagina', $idPagina)
            ->where('b2.email', $this->session->userdata('email'))
            ->get('ead_clientes_acessos a')
            ->row();

        if ($row) {
            $this->load->helper(['date']);

            $qb = $this->db
                ->set('data_atualizacao', mdate('%Y-%m-%d %H:%i:%s'));
            if ($row->data_atualizacao) {
                $qb->set('tempo_estudo', "ADDTIME(IFNULL(`tempo_estudo`, 0), TIMEDIFF('" . mdate('%Y-%m-%d %H:%i:%s') . "', '$row->data_atualizacao'))", false);
            } else {
                $qb->set('tempo_estudo', "ADDTIME(IFNULL(`tempo_estudo`, 0), TIMEDIFF('" . mdate('%Y-%m-%d %H:%i:%s') . "', '$row->data_acesso'))", false);
            }
            $status = $qb
                ->where('id', $row->id)
                ->update('ead_clientes_acessos');
        } else {
            $status = false;
        }

        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function avaliar_atividade()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        $idCurso = $this->input->post('id_curso');
        $idPagina = $this->input->post('id_pagina');

        $row = $this->db
            ->select('a.id, c.nota_corte, c.id_pagina_aprovacao, c.id_pagina_reprovacao')
            ->join('ead_clientes_treinamentos b', 'b.id = a.id_curso_usuario')
            ->join('ead_clientes b2', 'b2.id = b.id_usuario')
            ->join('ead_cursos_paginas c', 'c.id = a.id_pagina')
            ->where('b.id_curso', $idCurso)
            ->where('a.id_pagina', $idPagina)
            ->where('b2.email', $this->session->userdata('email'))
            ->get('ead_clientes_acessos a')
            ->row();

        if (empty($row)) {
            exit(json_encode('Erro ao validar o questionário!'));
        }

        $numRows = $this->db
            ->where('id_acesso', $row->id)
            ->get('ead_clientes_resultados')
            ->num_rows();

        if ($numRows) {
            exit(json_encode('Atividade realizada anteriormente!'));
        }

        $biblioteca = $this->input->post('pergunta');
        $tipo = $this->input->post('tipo');
        $data = [];
        foreach ($biblioteca as $idQuestao => $resposta) {
            $questoes = $this->db
                ->select('a.id as id_questao, b.id AS id_alternativa, b.peso')
                ->join('ead_cursos_alternativas b', 'b.id_questao = a.id', 'left')
                ->where('a.id', $idQuestao)
                ->where('b.id', $tipo[$idQuestao] == 2 ? null : $resposta)
                ->get('ead_cursos_questoes a')
                ->row();

            if (empty($questoes)) {
                exit(json_encode('Erro ao validar o resultado!'));
            }

            if ($tipo[$idQuestao] == 2) {
                $data[] = [
                    'id_acesso' => $row->id,
                    'id_questao' => $questoes->id_questao,
                    'id_alternativa' => null,
                    'resposta' => $resposta,
                    'nota' => null,
                    'data_avaliacao' => mdate('%Y-%m-%d %H:%i:%s'),
                ];
            } else {
                $data[] = [
                    'id_acesso' => $row->id,
                    'id_questao' => $questoes->id_questao,
                    'id_alternativa' => $questoes->id_alternativa,
                    'resposta' => null,
                    'nota' => $questoes->peso,
                    'data_avaliacao' => mdate('%Y-%m-%d %H:%i:%s'),
                ];
            }
        }

        $this->db->insert_batch('ead_clientes_resultados', $data);
        echo json_encode('Atividade finalizada com sucesso!');
    }

    //--------------------------------------------------------------------

    public function finalizar_pagina()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        $idCurso = $this->input->post('id_curso');
        $idPagina = $this->input->post('id_pagina');

        $row = $this->db
            ->select('a.id, a.data_acesso, a.data_atualizacao')
            ->select('c.ordem, c.modulo, c.nota_corte, c.id_pagina_aprovacao, c.id_pagina_reprovacao')
            ->join('ead_clientes_treinamentos b', 'b.id = a.id_curso_usuario')
            ->join('ead_clientes b2', 'b2.id = b.id_usuario')
            ->join('ead_cursos_paginas c', 'c.id = a.id_pagina')
            ->where('b.id_curso', $idCurso)
            ->where('a.id_pagina', $idPagina)
            ->where('b2.email', $this->session->userdata('email'))
            ->get('ead_clientes_acessos a')
            ->row();

        if (empty($row)) {
            exit(json_encode('Erro ao finalizar a página!'));
        }

        $qb = $this->db
            ->set('data_finalizacao', mdate('%Y-%m-%d %H:%i:%s'));
        if ($row->data_atualizacao) {
            $qb->set('tempo_estudo', "ADDTIME(IFNULL(`tempo_estudo`, 0), TIMEDIFF('" . mdate('%Y-%m-%d %H:%i:%s') . "', '$row->data_atualizacao'))", false);
        } else {
            $qb->set('tempo_estudo', "ADDTIME(IFNULL(`tempo_estudo`, 0), TIMEDIFF('" . mdate('%Y-%m-%d %H:%i:%s') . "', '$row->data_acesso'))", false);
        }
        $qb->where('id', $row->id)
            ->update('ead_clientes_acessos');

        if ($row->modulo == 'quiz' || $row->modulo == 'atividades') {
            $sql = "SELECT SUM(b.peso) AS total, 
                           SUM(d.peso) AS nota_atividade
                    FROM ead_cursos_questoes a 
                    INNER JOIN ead_cursos_alternativas b ON 
                               b.id_questao = a.id
                    LEFT JOIN ead_clientes_resultados c ON 
                              c.id_questao = a.id AND 
                              c.id_alternativa = b.id AND 
                              c.id_acesso = '$row->id'
                    LEFT JOIN ead_cursos_alternativas d ON 
                              d.id = c.id_alternativa
                    WHERE a.id_pagina = '$idPagina'";
            $resultado = $this->db->query($sql)->row();

            $qb = $this->db
                ->select('ordem');
            if (($resultado->total / 100 * $resultado->nota_atividade) < $row->nota_corte) {
                $qb->where('id', $row->id_pagina_reprovacao);
            } else {
                $qb->where('id', $row->id_pagina_aprovacao);
            }
            $proximaPagina = $qb
                ->get('ead_cursos_paginas')
                ->row();

            if ($proximaPagina) {
                $row->ordem = $proximaPagina->ordem;
            }
        }

        $ultimaPagina = $this->db
            ->select('ordem')
            ->where('id_curso', $idCurso)
            ->where('ordem >', $row->ordem)
            ->limit(1)
            ->get('ead_cursos_paginas')
            ->row();

        if ($ultimaPagina) {
            $result['proxima'] = $ultimaPagina->ordem;
        } else {
            $result['proxima'] = null;
        }

        echo json_encode($result);
    }

    //--------------------------------------------------------------------

    public function status(string $id = null)
    {
        $sql = "SELECT a.titulo,
                       a.modulo,
                       d.tipo,
                       DATE_FORMAT(f.data_acesso, '%d/%m/%Y') AS data_acesso,
                       DATE_FORMAT(f.data_finalizacao, '%d/%m/%Y') AS data_finalizacao,
                       IFNULL(f.tempo_estudo, ABCBR304_SEC_TO_TIME(TIMESTAMPDIFF(SECOND, f.data_acesso, f.data_finalizacao))) AS tempo_estudo,
                       SUM(IF(h.peso < 0, 0, h.peso)) * 100 / SUM(IF(e.peso < 0, 0, e.peso)) AS nota_avaliacao
                FROM ead_cursos_paginas a 
                INNER JOIN ead_cursos b ON 
                           b.id = a.id_curso
                INNER JOIN ead_clientes_treinamentos c ON 
                           c.id_curso = b.id
                INNER JOIN ead_clientes c2 ON 
                           c2.id = c.id_usuario
                LEFT JOIN ead_cursos_questoes d ON 
                          d.id_pagina = a.id AND 
                          (d.tipo = 1 OR d.tipo = 3) AND
                          (a.modulo = 'quiz' OR a.modulo = 'atividades')
                LEFT JOIN ead_cursos_alternativas e ON 
                          e.id_questao = d.id
                LEFT JOIN ead_clientes_acessos f ON 
                          f.id_curso_usuario = c.id AND 
                          f.id_pagina = a.id 
                LEFT JOIN ead_clientes_resultados g ON 
                          g.id_acesso = f.id AND 
                          g.id_questao = d.id AND 
                          g.id_alternativa = e.id
                LEFT JOIN ead_cursos_alternativas h ON 
                          h.id = g.id_alternativa 
                WHERE c.id = '$id' 
                GROUP BY a.id 
                ORDER BY a.ordem ASC";
        $data['rows'] = $this->db->query($sql)->result();

        $total = "SELECT s.id_usuario,
                         100 / count(s.id) * count(s.data_finalizacao) AS finalizado, 
                         CASE WHEN s.tempo_estudo IS NOT NULL 
                         THEN ABCBR304_SEC_TO_TIME(SUM(s.tempo_estudo)) 
                         ELSE '00:00:00' END AS tempo_curso,
                         avg(s.resultado) AS nota_final
                  FROM (SELECT a.id, 
                               c.id_usuario,
                               f.data_finalizacao, 
                               TIMESTAMPDIFF(SECOND, f.data_acesso, f.data_finalizacao) AS tempo_estudo,
                               CASE WHEN a.modulo = 'atividades' 
                                    THEN SUM(IF(h.peso < 0, 0, h.peso)) * 100 / SUM(IF(e.peso < 0, 0, e.peso)) 
                                    ELSE null END AS resultado
                        FROM ead_cursos_paginas a 
                        INNER JOIN ead_cursos b ON 
                                   b.id = a.id_curso
                        INNER JOIN ead_clientes_treinamentos c ON 
                                   c.id_curso = b.id
                        INNER JOIN ead_clientes c2 ON 
                                   c2.id = c.id_usuario
                        LEFT JOIN ead_cursos_questoes d ON 
                                  d.id_pagina = a.id AND 
                                  (d.tipo = 1 OR d.tipo = 3) AND
                                  (a.modulo = 'quiz' OR a.modulo = 'atividades')
                        LEFT JOIN ead_cursos_alternativas e ON 
                                  e.id_questao = d.id
                        LEFT JOIN ead_clientes_acessos f ON 
                                  f.id_curso_usuario = c.id AND 
                                  f.id_pagina = a.id
                        LEFT JOIN ead_clientes_resultados g ON 
                                  g.id_acesso = f.id AND 
                                  g.id_questao = d.id AND 
                                  g.id_alternativa = e.id
                        LEFT JOIN ead_cursos_alternativas h ON 
                                  h.id = g.id_alternativa 
                        WHERE c.id = '$id' 
                        GROUP BY a.id 
                        ORDER BY a.ordem ASC) s";
        $data['total'] = $this->db->query($total)->row();

        $this->load->view('ead/status_treinamento', $data);
    }

    //--------------------------------------------------------------------

    public function certificado(string $id = null)
    {
        $sql = "SELECT b.*, 
                       MIN(f.data_acesso) AS data_acesso, 
                       MAX(f.data_finalizacao) AS data_finalizacao,
                       IFNULL(TIME_FORMAT(ABCBR304_SEC_TO_TIME(SUM(TIMESTAMPDIFF(SECOND, f.data_acesso, f.data_finalizacao))), '%H'), 0) AS duracao,
                       b.horas_duracao,
                       a2.nome AS nome_usuario, 
                       a2.id_empresa, 
                       a2.foto,
                       h.assinatura_digital, 
                       h.nome AS empresa_emissora, 
                       h.foto AS foto_empresa_emissora,
                       h.assinatura_digital AS assinatura_emissora,
                       a.data_inicio,
                       a.data_maxima,
                       a.nota_aprovacao,
                       e.peso,
                       100 / e.peso * SUM(CASE WHEN g.id IS NOT NULL THEN 1 ELSE NULL END) as resultado
                FROM ead_clientes_treinamentos a 
                INNER JOIN ead_clientes a2 ON 
                           a2.id = a.id_usuario
                INNER JOIN ead_cursos b ON 
                           b.id = a.id_curso
                INNER JOIN ead_cursos_paginas c ON 
                           c.id_curso = b.id
                LEFT JOIN ead_cursos_questoes d ON 
                          d.id_pagina = a.id AND 
                          c.modulo = 'atividades'
                LEFT JOIN ead_cursos_alternativas e ON 
                          e.id_questao = d.id AND 
                          e.peso > 0
                LEFT JOIN ead_clientes_acessos f ON 
                          f.id_curso_usuario = a.id AND 
                          f.id_pagina = c.id AND 
                          f.data_finalizacao IS NOT NULL
                LEFT JOIN ead_clientes_resultados g ON 
                          g.id_acesso = f.id AND 
                          g.id_questao = d.id AND 
                          g.id_alternativa = e.id              
                INNER JOIN usuarios h ON
                           h.id = a2.id_empresa
                WHERE a.id = '$id'";

        $row = $this->db->query($sql)->row();

        if (empty($row->id) or ($row->peso !== null && $row->resultado < $row->nota_aprovacao)) {
            redirect(site_url('home'));
        }

        setlocale(LC_ALL, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
        date_default_timezone_set('America/Sao_Paulo');

        $dataAcesso = strtotime($row->data_inicio);
        $dataFinalizacao = strtotime($row->data_maxima);

        if (date('Y', $dataAcesso) !== date('Y', $dataFinalizacao)) {
            $dataInicial = strftime('%d de %B de %Y a ', $dataAcesso);
        } elseif (date('m', $dataAcesso) !== date('m', $dataFinalizacao)) {
            $dataInicial = strftime('%d de %B a ', $dataAcesso);
        } elseif (date('d', $dataAcesso) !== date('d', $dataFinalizacao)) {
            $dataInicial = strftime('%d a ', $dataAcesso);
        } else {
            $dataInicial = '';
        }

        $data = [
            'nome' => $row->nome_usuario,
            'nome_treinamento' => $row->nome,
            'duracao' => $row->horas_duracao,
            'data_inicial' => utf8_encode($dataInicial),
            'data_final' => utf8_encode(strftime('%d de %B de %Y', $dataFinalizacao)),
        ];

        if ($row->id_empresa) {
            $data['empresa'] = $row->empresa_emissora;
            $data['foto'] = $row->foto_empresa_emissora;
            $data['assinatura'] = $row->assinatura_emissora;
        } else {
            $data['empresa'] = $row->nome_usuario;
            $data['foto'] = $row->foto;
            $data['assinatura'] = $row->assinatura_digital;
        }

        $this->load->library('m_pdf');

        $html = $this->load->view('certificado_view', $data, true);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($html);

        $this->m_pdf->pdf->Output('certificado.pdf', 'I');
    }
}
