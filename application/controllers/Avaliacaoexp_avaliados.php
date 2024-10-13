<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliacaoexp_avaliados extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar()
    {
        $sql = "SELECT a.id,
                       b.id as modelo,
                       b.nome,
                       (case b.tipo 
                        when 'A' then '1' 
                        when 'D' then '3' 
                        when 'P' then '2'
                        else '' end) AS tipo,
                        DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio, 
                        DATE_FORMAT(a.data_termino, '%d/%m/%Y') AS data_termino
                FROM avaliacao_exp a 
                INNER JOIN avaliacao_exp_modelos b ON 
                           b.id = a.id_modelo 
                WHERE a.id = {$this->uri->rsegment(3, 0)}";
        $avaliacao = $this->db->query($sql)->row();
        if (empty($avaliacao)) {
            show_404();
        }

        $empresa = $this->session->userdata('empresa');
        $arrSql = ['depto', 'area', 'setor', 'cargo', 'funcao'];

        $data = array_combine($arrSql, array_pad([], count($arrSql), []));

        foreach ($arrSql as $field) {
            $sql = "SELECT DISTINCT(TRIM($field)) AS $field 
                    FROM usuarios 
                    WHERE id_empresa = '$empresa'
                          AND status IN (1, 3)
                          AND NOT ($field IS NULL OR $field = '')";
            $rows = $this->db->query($sql)->result_array();
            $data[$field] = ['' => 'Todos'];
            foreach ($rows as $row) {
                $data[$field][$row[$field]] = $row[$field];
            }
        }

        $data['id_empresa'] = $empresa;
        $data['titulo'] = $avaliacao->nome;
        $data['id_modelo'] = $avaliacao->modelo;
        $data['id_avaliacao'] = $avaliacao->id;
        $data['id_avaliado'] = '';
        $data['tipo'] = $avaliacao->tipo;
        $data['data_inicio'] = $avaliacao->data_inicio;
        $data['data_termino'] = $avaliacao->data_termino;

        $avaliadores = $this->db
            ->select('nome, id')
            ->where('id_empresa', $empresa)
            ->where_in('status', [1, 3])
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $data['modelos'] = $this->db
            ->get_where('avaliacao_exp_modelos', ['tipo' => $data['tipo']])
            ->result();

        $data['colaboradores'] = ['' => 'selecione...'];
        $data['colaboradoresBatch'] = [];
        foreach ($avaliadores as $avaliador) {
            $data['colaboradores'][$avaliador->id] = $avaliador->nome;
            $data['colaboradoresBatch'][$avaliador->id] = $avaliador->nome;
        }

        $this->load->view('avaliacaoexp_avaliados', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        if (empty($id)) {
            $id = $this->session->userdata('empresa');
        }

        $sql = "SELECT b.nome, 
                       CONCAT_WS('/', trim(b.cargo), trim(b.funcao)) AS cargo,
                       CONCAT_WS('/', trim(b.depto), trim(b.area), trim(b.setor)) AS depto,
                       a.id
                FROM avaliacao_exp_avaliados a
                INNER JOIN usuarios b ON 
                           b.id = a.id_avaliado
                INNER JOIN avaliacao_exp c ON 
                           c.id = a.id_avaliacao
                INNER JOIN avaliacao_exp_modelos d ON 
                           d.id = c.id_modelo AND 
                           d.tipo IN ('A', 'D', 'M')
                WHERE a.id_avaliacao = '$id'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->cargo,
                $row->depto,
                '<button class="btn btn-sm btn-info" title="Gerenciar avaliadores" onclick="editAvaliado(\'' . $row->id . '\')"><i class="glyphicon glyphicon-plus"></i> Gerenciar avaliadores</button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteAvaliado(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('avaliacaoexp_avaliados/relatorio/' . $row->id) . '" title="Relatório de avaliação"><i class="glyphicon glyphicon-list-alt"></i> Relatório</a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $row = $this->db
            ->get_where('avaliacao_exp_avaliados', ['id' => $id])
            ->row();

        $data['id'] = $row->id;
        $data['id_modelo'] = $row->id_modelo;
        $data['id_avaliado'] = $row->id_avaliado;
        $data['id_supervisor'] = $row->id_supervisor;
        $data['data_atividades'] = date('d/m/Y', strtotime(str_replace('-', '/', $row->data_atividades)));
        $data['nota_corte'] = $row->nota_corte;
        $data['id_avaliacao'] = $row->id_avaliacao;

        $avaliadores = $this->db
            ->get_where('avaliacao_exp_avaliadores', ['id_avaliado' => $row->id])
            ->result();

        $data['avaliadores'] = [];
        foreach ($avaliadores as $avaliador) {
            $data['avaliadores'][] = [
                'id' => $avaliador->id,
                'id_avaliador' => $avaliador->id_avaliador,
                'data_avaliacao' => date('d/m/Y', strtotime(str_replace('-', '/', $avaliador->data_avaliacao))),
            ];
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_avaliados(string $id = null)
    {
        $sql = "SELECT a.id 
                FROM usuarios a
                INNER JOIN avaliacao_exp_avaliados b ON 
                           b.id_avaliado = a.id
                WHERE a.id_empresa = '{$this->session->userdata('empresa')}' AND 
                      b.id_avaliacao = '$id'
                ORDER BY nome ASC";
        $avaliados = $this->db->query($sql)->result();

        $data = [];
        foreach ($avaliados as $avaliado) {
            $data[] = $avaliado->id;
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_avaliadores()
    {
        $where = array_filter($this->input->post());

        $qb = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where_in('status', [1, 3]);
        foreach ($where as $field => $value) {
            $qb->where($field, $value);
        }
        $rows = $qb
            ->order_by('nome', 'ASC')
            ->get('usuarios')
            ->result();

        $options = [];
        foreach ($rows as $row) {
            $options[$row->id] = $row->nome;
        }

        $data['avaliado'] = form_dropdown('id_avaliado', ['' => 'selecione...'] + $options, '', 'id="id_avaliado" class="form-control"');
        $data['supervisor'] = form_dropdown('id_supervisor', ['' => 'selecione...'] + $options, '', 'id="id_supervisor" class="form-control"');
        $data['avaliador'] = form_dropdown('avaliador[]', ['' => 'selecione...'] + $options, '', 'class="form-control"');
        $data['avaliador1'] = '';
        $data['avaliador2'] = '';
        $data['avaliador3'] = '';

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $modelo = $this->input->post('id_modelo');
        if (empty($modelo)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de avaliação não foi encontrado']));
        }

        $avaliados = $this->input->post('id_avaliado');
        if (is_string($avaliados)) {
            $avaliados = [$avaliados];
        }

        $idSupervisor = $this->input->post('id_supervisor');
        if (strlen($idSupervisor) == 0) {
            $idSupervisor = null;
        }

        $idAvaliacao = $this->input->post('id_avaliacao');
        if (strlen($idAvaliacao) == 0) {
            $idAvaliacao = null;
        }

        $dataAtividades = date('Y-m-d', strtotime(str_replace('/', '-', $this->input->post('data_atividades'))));
        $notaCorte = $this->input->post('nota_corte');

        $dataAvaliacao = $this->input->post('data_avaliacao');

        $idAvaliados = [];

        $this->db->trans_start();

        foreach ($avaliados as $avaliado) {
            $data = [
                'id_avaliado' => $avaliado,
                'id_modelo' => $modelo,
                'id_supervisor' => $idSupervisor,
                'id_avaliacao' => $idAvaliacao,
                'data_atividades' => $dataAtividades,
                'nota_corte' => $notaCorte,
            ];

            $this->db->insert('avaliacao_exp_avaliados', $data);

            $idAvaliado = $this->db->insert_id();

            $strAvaliacaoPositiva = [];
            $strAvaliacaoNegativa = [];
            foreach ($dataAvaliacao as $rowData) {
                $strAvaliacaoPositiva[] = $rowData . chr(10) . 'Insira aspectos positivos referentes a esta data.';
                $strAvaliacaoNegativa[] = $rowData . chr(10) . 'Insira aspectos negativos referentes a esta data.';
            }
            $strAvaliacaoPositiva = implode(chr(10), $strAvaliacaoPositiva);
            $strAvaliacaoNegativa = implode(chr(10), $strAvaliacaoNegativa);
            if (strlen($strAvaliacaoPositiva) == 0) {
                $strAvaliacaoPositiva = null;
            }
            if (strlen($strAvaliacaoNegativa) == 0) {
                $strAvaliacaoNegativa = null;
            }

            $data2 = [
                'id_avaliado' => $idAvaliado,
                'pontos_fortes' => $strAvaliacaoPositiva,
                'pontos_fracos' => $strAvaliacaoNegativa,
            ];

            $this->db->insert('avaliacao_exp_periodos', $data2);
            $idAvaliados[] = $idAvaliado;
        }

        $avaliadores = array_filter($this->input->post('avaliador'));

        $eventos = [];

        foreach ($idAvaliados as $idAvaliado) {
            foreach ($avaliadores as $k => $avaliador) {
                $data = [
                    'id_avaliado' => $idAvaliado,
                    'id_avaliador' => $avaliador,
                    'data_avaliacao' => date('Y-m-d', strtotime(str_replace('/', '-', $dataAvaliacao[$k]))),
                ];

                $this->db->insert('avaliacao_exp_avaliadores', $data);
                $id = $this->db->insert_id();

                if ($this->db->affected_rows() > 0) {
                    $eventos[$idAvaliado][$id] = null;
                }
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        $result['status'] = $status !== false;

        if ($status !== false) {
            foreach ($eventos as $idAvaliado => $evento) {
                $getAvaliado = $this->getAvaliado($idAvaliado);
                $result = [
                    'modelo' => $getAvaliado->modelo,
                    'avaliado' => $getAvaliado->avaliado,
                    'avaliadores' => $evento,
                ];
                $this->ajax_notificar($result);
            }
        }

        echo json_encode(['status' => $status !== false]);

    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $avaliadores = $this->input->post('avaliador');
        if (count(array_filter($avaliadores)) == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A avaliação necessita ao menos de um avaliador']));
        }

        $id = $this->input->post('id');
        $data = [
            'id_modelo' => $this->input->post('id_modelo'),
            'id_avaliado' => $this->input->post('id_avaliado'),
            'data_atividades' => date('Y-m-d', strtotime(str_replace('/', '-', $this->input->post('data_atividades')))),
            'nota_corte' => $this->input->post('nota_corte'),
        ];
        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de avaliação não foi encontrado']));
        }

        $idSupervisor = $this->input->post('id_supervisor');
        if ($idSupervisor) {
            $data['id_supervisor'] = $idSupervisor;
        }
        $idAvaliacao = $this->input->post('id_avaliacao');
        if ($idAvaliacao) {
            $data['id_avaliacao'] = $idAvaliacao;
        }

        $this->db->trans_start();

        $updateString = $this->db->update_string('avaliacao_exp_avaliados', $data, ['id' => $id]);
        $this->db->query($updateString);

        $dataAvaliacao = $this->input->post('data_avaliacao');

        $strAvaliacaoPositiva = [];
        $strAvaliacaoNegativa = [];
        foreach ($dataAvaliacao as $rowData) {
            $strAvaliacaoPositiva[] = $rowData . chr(10) . 'Insira aspectos positivos referentes a esta data.';
            $strAvaliacaoNegativa[] = $rowData . chr(10) . 'Insira aspectos negativos referentes a esta data.';
        }
        $strAvaliacaoPositiva = implode(chr(10), $strAvaliacaoPositiva);
        $strAvaliacaoNegativa = implode(chr(10), $strAvaliacaoNegativa);
        if (strlen($strAvaliacaoPositiva) == 0) {
            $strAvaliacaoPositiva = null;
        }
        if (strlen($strAvaliacaoNegativa) == 0) {
            $strAvaliacaoNegativa = null;
        }

        $periodo = $this->db
            ->where('id_avaliado', $id)
            ->get('avaliacao_exp_periodos')
            ->num_rows();

        $data2 = [
            'id_avaliado' => $id,
            'pontos_fortes' => $periodo->pontos_fortes ?? $strAvaliacaoPositiva,
            'pontos_fracos' => $periodo->pontos_fracos ?? $strAvaliacaoNegativa,
        ];
        if ($periodo) {
            $this->db->update('avaliacao_exp_periodos', $data2, ['id_avaliado' => $id]);
        } else {
            $this->db->insert('avaliacao_exp_periodos', $data2);
        }

        $idAvaliador = $this->input->post('id_avaliador');

        $eventos = [];

        foreach ($avaliadores as $k => $avaliador) {
            $data = [
                'id_avaliado' => $id,
                'id_avaliador' => $avaliador,
                'data_avaliacao' => date('Y-m-d', strtotime(str_replace('/', '-', $dataAvaliacao[$k]))),
            ];

            if ($idAvaliador[$k]) {
                $row = $this->db->query("SELECT id_evento FROM avaliacao_exp_avaliadores WHERE id = $idAvaliador[$k]")->row();
                $idEvento = $row ? $row->id_evento : null;

                if ($avaliador) {
                    $this->db->update('avaliacao_exp_avaliadores', $data, ['id' => $idAvaliador[$k]]);
                    if ($this->db->affected_rows() > 0 || empty($idEvento)) {
                        $eventos[$idAvaliador[$k]] = $idEvento;
                    }
                } else {
                    $this->db->delete('avaliacao_exp_avaliadores', ['id' => $idAvaliador[$k]]);
                    if ($this->db->affected_rows() > 0) {
                        $eventos[$idAvaliador[$k]] = $idEvento;
                    }
                }
            } elseif ($avaliador) {
                $this->db->insert('avaliacao_exp_avaliadores', $data);
                $id = $this->db->insert_id();

                if ($this->db->affected_rows() > 0) {
                    $eventos[$id] = null;
                }
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        $result['status'] = $status !== false;

        if ($status !== false and $eventos) {
            $avaliado = $this->getAvaliado($id);
            $result = [
                'modelo' => $avaliado->modelo,
                'avaliado' => $avaliado->avaliado,
                'avaliadores' => $eventos,
            ];
            $this->ajax_notificar($result);
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $idAvaliado = null)
    {
        $avaliado = $this->getAvaliado($idAvaliado);

        $this->db->trans_start();

        $sql = "SELECT id, 
                       id_evento
                FROM avaliacao_exp_avaliadores 
                WHERE id_avaliado = '$idAvaliado'";
        $rows = $this->db->query($sql)->result();

        $eventos = [];
        foreach ($rows as $row) {
            $eventos[$row->id] = $row->id_evento;
        }

        $this->db->query("DELETE FROM avaliacao_exp_avaliados WHERE id = '$idAvaliado'");
        $this->db->trans_complete();

        $status = $this->db->trans_status();

        $result['status'] = $status !== false;

        if ($status !== false and $eventos) {
            $result = [
                'modelo' => $avaliado->modelo,
                'avaliado' => $avaliado->avaliado,
                'avaliadores' => $eventos,
            ];
            $this->ajax_notificar($result);
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function relatorio(string $idAvaliado = null, ?bool $pdf = false)
    {
        if (empty($idAvaliado)) {
            $idAvaliado = $this->uri->rsegment(3);
        }

        $vars['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $sql = "SELECT b.nome,
                       b.tipo,
                       (case when b.tipo IN ('P', 'M')
                        then 'Avaliação Período de Experiência' 
                        else 'Avaliação Periódica de Desempenho' end) AS titulo,
                       d.id AS id_colaborador,
                       d.nome AS colaborador,
                       f.cargo,
                       d.funcao,
                       d.depto,
                       d.area,
                       d.setor,
                       (case b.tipo when 'P'
                        then DATE_FORMAT(a.data_atividades,'%d/%m/%Y') 
                        else DATE_FORMAT(c.data_inicio,'%d/%m/%Y') end) AS data_inicio,
                       DATE_FORMAT(MAX(g.data_avaliacao),'%d/%m/%Y') AS data_termino, 
                       DATE_FORMAT(curdate(),'%d/%m/%Y') AS data_atual,
                       a.nota_corte,
                       null AS resultado_final,
                       h.pontos_fortes,
                       h.pontos_fracos,
                       h.feedback1,
                       h.feedback2,
                       h.feedback3,
                       DATE_FORMAT(h.data_feedback1,'%d/%m/%Y') AS data_feedback1,
                       DATE_FORMAT(h.data_feedback2,'%d/%m/%Y') AS data_feedback2,
                       DATE_FORMAT(h.data_feedback3,'%d/%m/%Y') AS data_feedback3,
                       h.parecer_final
                FROM avaliacao_exp_avaliados a
                INNER JOIN avaliacao_exp_modelos b ON
                            b.id = a.id_modelo 
                LEFT JOIN avaliacao_exp c ON
                            c.id_modelo = b.id
                LEFT JOIN usuarios d ON
                            d.id = a.id_avaliado 
                LEFT JOIN funcionarios_cargos e ON
                            e.id_usuario = d.id 
                LEFT JOIN cargos f ON
                            f.id = e.id_cargo
                LEFT JOIN avaliacao_exp_avaliadores g ON
                          g.id_avaliado = a.id
                LEFT JOIN avaliacao_exp_periodos h ON
                          h.id_avaliado = a.id
                WHERE a.id = '$idAvaliado'";

        $vars['dadosAvaliacao'] = $this->db->query($sql)->row();

        $query = "SELECT a.id,
                         DATE_FORMAT(a.data_avaliacao,'%d/%m/%Y') AS data_avaliacao,
                         b.nome,
                         (SELECT DATE_FORMAT(MAX(x.data_avaliacao),'%d/%m/%Y')
                          FROM avaliacao_exp_resultados x
                          WHERE x.id_avaliador = a.id) AS data_realizacao,
                         '' AS resultado,
                         c.pontos_fortes,
                         c.pontos_fracos,
                         c.observacoes
                 FROM avaliacao_exp_avaliadores a 
                 LEFT JOIN usuarios b ON
                            b.id = a.id_avaliador
                 LEFT JOIN avaliacao_exp_desempenhos c ON
                           c.id_avaliador = a.id
                 WHERE a.id_avaliado = '$idAvaliado' 
                 GROUP BY a.data_avaliacao, a.id
                 ORDER BY a.data_avaliacao ASC, 
                          a.id ASC";

        $avaliadores = $this->db->query($query)->result();
        $datasRealizacoes = [];
        foreach ($avaliadores as $avaliador) {
            $avaliador->resultado = array_pad([], 6, 0);
            if (is_null($avaliador->data_realizacao) == false) {
                $datasRealizacoes[] = $avaliador->data_realizacao;
            }
        }

        $vars['alternativas'] = [];

        if ($vars['dadosAvaliacao']->tipo == 'P') {

            $select = "SELECT a.alternativa AS nome, 
                              a.peso,
                              null as media
                       FROM avaliacao_exp_alternativas a
                       INNER JOIN avaliacao_exp_modelos b ON
                                  b.id = a.id_modelo
                       INNER JOIN avaliacao_exp_avaliados c ON
                                  c.id_modelo = b.id
                       WHERE c.id = '$idAvaliado' 
                       ORDER BY a.id ASC";

            $vars['alternativas'] = $this->db->query($select)->result();

            foreach ($vars['alternativas'] as $k => $result) {
                $vars['alternativas'][$k]->media = array_pad([], 3, null);
            }
        }

        $select = "SELECT a.id,
                          a.pergunta,
                          a.tipo
                  FROM avaliacao_exp_perguntas a
                  INNER JOIN avaliacao_exp_modelos b ON
                             b.id = a.id_modelo
                  INNER JOIN avaliacao_exp_avaliados c ON
                             c.id_modelo = b.id
                  LEFT JOIN avaliacao_exp_resultados d ON 
                            d.id_avaliador = c.id AND d.id_pergunta = a.id
                  WHERE c.id = '$idAvaliado' 
                  ORDER BY a.id ASC";
        $perguntas = $this->db->query($select)->result();

        $data = [];

        $somaPesos = 0;

        foreach ($perguntas as $p => $pergunta) {
            $arrResultados = $this->db
                ->select('resposta')
                ->where('id_pergunta', $pergunta->id)
                ->where_in('id_avaliador', array_column($avaliadores, 'id') + [0])
                ->get('avaliacao_exp_resultados')
                ->result_array();

            $resultados = [];
            for ($i = 0; $i < 3; $i++) {
                $resultados[] = $arrResultados[$i]['resposta'] ?? null;
            }

            $data[$p] = [
                'id' => $pergunta->id,
                'pergunta' => $pergunta->pergunta,
                'tipo' => $pergunta->tipo,
                'alternativas' => [],
                'respostas' => $resultados,
            ];

            $select = "SELECT a.id,
                              a.alternativa,
                              a.peso
                       FROM avaliacao_exp_perguntas b 
                       LEFT JOIN avaliacao_exp_alternativas a ON
                                  b.id_modelo = a.id_modelo AND 
                                  (b.id = a.id_pergunta OR a.id_pergunta IS NULL)
                       WHERE b.id = '$pergunta->id' OR CHAR_LENGTH('$pergunta->id') = 0
                       ORDER BY a.id ASC, 
                                a.peso ASC";

            $alternativas = $this->db->query($select)->result();

            $maxPeso = 1;

            foreach ($alternativas as $a => $alternativa) {
                $data[$p]['alternativas'][$a] = [
                    'id' => $alternativa->id,
                    'alternativa' => $alternativa->alternativa,
                    'peso' => $alternativa->peso,
                    'respostas' => array_pad([], 3, null)
                ];

                $maxPeso = max($maxPeso, $alternativa->peso);

                foreach ($avaliadores as $k => $avaliador) {
                    $resposta = $this->db
                        ->select('d.peso as resposta')
                        ->join('avaliacao_exp_resultados b', 'b.id_avaliador = a.id')
                        ->join('avaliacao_exp_perguntas c', 'c.id = b.id_pergunta')
                        ->join('avaliacao_exp_alternativas d', "d.id = b.id_alternativa AND d.id = '$alternativa->id'", 'left')
                        ->where('a.id', $avaliador->id)
                        ->where('c.id', $pergunta->id)
                        ->get('avaliacao_exp_avaliadores a')
                        ->row();

                    if (!empty($resposta->resposta)) {
                        $avaliador->resultado[$a] += $resposta->resposta;
                    }
                    $data[$p]['alternativas'][$a]['respostas'][$k] = $resposta->resposta ?? 'null';

                    if ($vars['dadosAvaliacao']->tipo == 'P') {
                        $vars['alternativas'][$a]->media[$k] += (!empty($resposta->resposta) ? 1 : 0);
                    }
                }
            }
            $somaPesos += $maxPeso;
        }

        foreach ($vars['alternativas'] as $a => $alternativa) {
            foreach ($alternativa->media as $r => $respostas) {
                $peso = $vars['alternativas'][$a]->peso;
                if ($respostas > 0 and count($perguntas) > 0) {
                    $vars['alternativas'][$a]->media[$r] = round($peso * $respostas / count($perguntas), 1);
                }
            }
        }

        $avaliador0 = new stdClass();
        $avaliador0->data_avaliacao = '';
        $avaliador0->nome = '';
        $avaliador0->data_realizacao = '';
        $avaliador0->resultado = array_pad([], 6, '');
        $avaliador0->pontos_fortes = '';
        $avaliador0->pontos_fracos = '';
        $avaliador0->observacoes = '';
        $vars['dadosAvaliadores'] = array_pad([], 3, $avaliador0);

        foreach ($avaliadores as $k => $avaliador) {
            foreach ($avaliador->resultado as $r => $resultado) {
                if (in_array($vars['dadosAvaliacao']->tipo, ['P', 'M'])) {
                    $avaliador->resultado[$r] = count($perguntas) > 0 ? $resultado / count($perguntas) : 0;
                } else {

                    $avaliador->resultado[$r] = $somaPesos > 0 ? $resultado * 100 / $somaPesos : '';
                }
            }
            $vars['dadosAvaliacao']->resultado_final += array_sum($avaliador->resultado);
            $vars['dadosAvaliadores'][$k] = $avaliador;
        }
        $vars['dadosAvaliacao']->resultado_final = count($datasRealizacoes) > 0 ? round($vars['dadosAvaliacao']->resultado_final / count($datasRealizacoes), 1) : 0;
        $vars['dadosAvaliado'] = [];
        $vars['questoesDissertativas'] = [];
        foreach ($data as $row) {
            if ($vars['dadosAvaliacao']->tipo == 'M' and $row['tipo'] == 'A') {
                $vars['questoesDissertativas'][] = $row;
            } else {
                $vars['dadosAvaliado'][] = $row;
            }
        }

        $vars['is_pdf'] = $pdf;

        $this->load->helper('url');

        if ($pdf) {
            $vars['ocultar_avaliadores'] = $this->input->get('ocultar_avaliadores');
            return $this->load->view('getavaliacaoexp_relatorio', $vars, true);
        }

        $this->load->view('avaliacaoexp_relatorio', $vars);
    }

    //--------------------------------------------------------------------

    public function pdf_relatorio()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.avaliado thead th { font-size: 11px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= 'table.avaliado tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.avaliado tbody tr th { font-size: 11px; padding: 2px; } ';
        $stylesheet .= 'table.avaliado tbody tr:nth-child(2) td { border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.avaliado tbody td { font-size: 11px; padding: 5px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.avaliado tbody td strong { font-weight: bold; } ';

        $stylesheet .= 'table.avaliadores thead tr th { padding: 5px; background-color: #f5f5f5; } ';
        $stylesheet .= 'table.avaliadores thead tr:nth-child(0) th { font-size: 11px; } ';
        $stylesheet .= 'table.avaliadores tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= 'table.avaliadores tbody td.text-center + td { text-align: center; }';
        $stylesheet .= 'table.avaliadores tbody td.text-right + td { text-align: right; }';
        $stylesheet .= 'table.avaliadores tfoot td { font-size: 18px; font-weight: bold; }';

        $stylesheet .= 'table.avaliacao tr th, table.avaliacao tr td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= 'table.avaliacao th.active { background-color: #f5f5f5; } ';

        $stylesheet .= 'table.resultado tr th, table.resultado tr td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= 'table.resultado tr th.active { font-size: 11px; padding: 5px; background-color: #f5f5f5; } ';

        $stylesheet .= 'table.parecer_final tr th, table.parecer_final tr td { font-size: 12px; padding: 5px; } ';

        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio($this->uri->rsegment(3), true));

        $sql = "SELECT (CASE m.tipo WHEN 'P'
                        THEN 'APE' 
                        ELSE 'APR' 
                        END) AS tipo,
                        u.nome AS avaliado
                FROM avaliacao_exp_avaliados a 
                INNER JOIN usuarios u ON 
                           u.id = a.id_avaliado 
                INNER JOIN avaliacao_exp_modelos m ON 
                           m.id = a.id_modelo
                WHERE a.id = {$this->uri->rsegment(3)}";
        $row = $this->db->query($sql)->row();

        $this->m_pdf->pdf->Output($row->tipo . ' - ' . $row->avaliado . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    private function getAvaliado(?int $idAvaliado)
    {
        $sql = "SELECT b.nome AS modelo,
                       c.nome AS avaliado
                FROM avaliacao_exp_avaliados a
                INNER JOIN avaliacao_exp_modelos b ON 
                           b.id = a.id_modelo
                INNER JOIN usuarios c ON
                           c.id = a.id_avaliado
                WHERE a.id = '$idAvaliado'";

        return $this->db->query($sql)->row();
    }

    //--------------------------------------------------------------------

    public function ajax_notificar(array $busca = [])
    {
        $avaliadores = $busca['avaliadores'];
        if (empty($avaliadores)) {
            exit(json_encode(['erro' => 'Nenhum avaliador notificado']));
        }

        $this->load->helper(['date']);

        $nomeAvaliacao = $busca['modelo'];
        $nomeAvaliado = $busca['avaliado'];

        $data['title'] = $nomeAvaliacao;
        $data['date_from'] = mdate('%Y-%m-%d %H:%i:%s');
        $data['id_usuario'] = $this->session->userdata('id');

        $email['id_remetente'] = $data['id_usuario'];
        $email['titulo'] = $nomeAvaliacao;
        $email['data_cadastro'] = $data['date_from'];
        $msgRemetente = '';

        $usuario = $this->db
            ->select('foto')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();
        $email['logoEmpresa'] = 'imagens/usuarios/' . $usuario->foto;

        $dadosDestinatarios = [];

        foreach ($avaliadores as $id => $idEvento) {
            $query = "SELECT a.id_avaliador, 
                             d.nome, 
                             b.nome AS nome_avaliador,
                             c.id_avaliado, 
                             a.data_avaliacao, 
                             e.id_usuario_referenciado, 
                             f.nome AS nome_referenciado, 
                             e.date_to 
                      FROM avaliacao_exp_avaliadores a
                      INNER JOIN usuarios b ON 
                                 b.id = a.id_avaliador
                      INNER JOIN avaliacao_exp_avaliados c ON
                                 c.id = a.id_avaliado
                      INNER JOIN usuarios d ON 
                                 d.id = c.id_avaliado
                      LEFT JOIN eventos e ON 
                                e.id = a.id_evento
                      LEFT JOIN usuarios f ON 
                                 f.id = e.id_usuario_referenciado
                      WHERE a.id = '$id' AND 
                            a.id_evento " . ($idEvento ? "= '$idEvento'" : 'IS NULL');
            $row = $this->db->query($query)->row();

            if ($row) {
                $dataAvaliacao = date('d/m/Y', strtotime(str_replace('-', '/', $row->data_avaliacao)));
                $data['date_to'] = $row->data_avaliacao;
                $data['description'] = "Avaliado(a) : $nomeAvaliado<br>Avaliador(a): $row->nome_avaliador";
                $data['link'] = 'avaliacaoexp_avaliador/periodo';
                $data['id_usuario_referenciado'] = $row->id_avaliador;

                if ($idEvento) {
                    #update
                    $this->db->update('eventos', $data, ['id' => $idEvento]);
                    $dateTo = date('d/m/Y', strtotime(str_replace('-', '/', $row->date_to)));

                    if ($row->id_avaliador !== $row->id_usuario_referenciado) {

                        $msg = "<p>Você deve avaliar o(a) colaborador(a) $nomeAvaliado no lugar de $row->nome_referenciado.</p>";

                        $msgRemetente .= $msg;

                        $dadosDestinatarios[$row->id_usuario_referenciado]['delete'][$row->nome_referenciado][] = $dateTo;
                        $dadosDestinatarios[$row->id_avaliador]['update'][$row->nome_avaliador][] = $dataAvaliacao;
                    } elseif ($dataAvaliacao !== $dateTo) {

                        $msg = "<p>Você deve avaliar o(a) colaborador(a) $nomeAvaliado.</p>";

                        $msgRemetente .= $msg;

                        $dadosDestinatarios[$row->id_avaliador]['update'][$row->nome_avaliador][] = $dataAvaliacao;
                    }
                } else {
                    #insert
                    $this->db->insert('eventos', $data);
                    $evento = $this->db->insert_id();
                    $this->db->update('avaliacao_exp_avaliadores', ['id_evento' => $evento], ['id' => $id]);

                    $msg = "<p>Você deve avaliar o(a) colaborador(a) $nomeAvaliado.</p>";

                    $msgRemetente .= $msg;

                    $dadosDestinatarios[$row->id_avaliador]['insert'][$row->nome_avaliador][] = $dataAvaliacao;
                }
            } else {
                #delete
                $sql = "SELECT b.nome, 
                               DATE_FORMAT(a.date_to,'%d/%m/%Y') AS date_to, 
                               a.id_usuario_referenciado 
                        FROM eventos a 
                        INNER JOIN usuarios b ON 
                                   b.id = a.id_usuario_referenciado 
                        WHERE a.id = '$idEvento'";
                $evento = $this->db->query($sql)->row();
                if ($evento) {
                    $this->db->delete('eventos', ['id' => $idEvento]);

                    $msg = "<p>A avaliação de $nomeAvaliado foi removida.</p>";

                    $msgRemetente .= $msg;

                    $dadosDestinatarios[$evento->id_usuario_referenciado]['delete'][$evento->nome][] = $evento->date_to;
                }
            }
        }

        foreach ($dadosDestinatarios as $idDestinatario => $dadosDestinatario) {
            $email['id_destinatario'] = $idDestinatario;
            $msgDestinatario = ['1' => '', '2' => '', '3' => ''];
            if (!empty($dadosDestinatario['insert'])) {
                foreach ($dadosDestinatario['insert'] as $datas) {
                    $msgDestinatario['1'] .= "<p>Informamos que você tem nova(s) avaliação(ões) de período de experiência do colaborador $nomeAvaliado, na(s) datas abaixo</p>";
                    $msgDestinatario['1'] .= '<p>' . implode('<br>', $datas) . '</p><br>';
                }
            }
            if (!empty($dadosDestinatario['update'])) {
                foreach ($dadosDestinatario['update'] as $datas) {
                    $msgDestinatario['2'] .= "<p>Informamos que você tem alteração(ões) nas avaliação(ões) de período de experiência do colaborador $nomeAvaliado, na(s) datas abaixo</p>";
                    $msgDestinatario['2'] .= '<p>' . implode('<br>', $datas) . '</p><br>';
                }
            }
            if (!empty($dadosDestinatario['delete'])) {
                foreach ($dadosDestinatario['delete'] as $datas) {
                    $msgDestinatario['3'] .= "<p>Informamos que foram removidas suas avaliação(ões) de período de experiência para o colaborador $nomeAvaliado, na(s) datas abaixo</p>";
                    $msgDestinatario['3'] .= '<p>' . implode('<br>', $datas) . '</p><br>';
                }
            }

            $email['mensagem'] = implode('<br>', $msgDestinatario);
            $this->enviarEmail($email);
        }

        $email['id_destinatario'] = $email['id_remetente'];
        $email['titulo'] = "$nomeAvaliacao - $nomeAvaliado";
        $email['mensagem'] = $msgRemetente;
        $this->enviarEmail($email);
    }

    //--------------------------------------------------------------------

    private function enviarEmail(array $data): void
    {
        if ($this->load->is_loaded('email') == false) {
            $this->load->library('email');
        }

        $remetente = $this->db
            ->select('a.nome, a.email, b.email AS email_empresa', false)
            ->join('usuarios b', 'b.id = a.id_empresa', 'left')
            ->where('a.id', $data['id_remetente'])
            ->get('usuarios a')
            ->row();

        $destinatario = $this->db
            ->select('email')
            ->get_where('usuarios', ['id' => $data['id_destinatario']])
            ->row();

        if ($remetente and $destinatario) {
            $this->email
                ->set_mailtype('html')
                ->from($remetente->email, $remetente->nome)
                ->to($destinatario->email)
                ->subject($data['titulo'])
                ->message($this->load->view('avaliacaoexp_template_email', $data, true));

            if ($this->email->send()) {
                unset($data['logoEmpresa']);
                $data['mensagem'] = "<p>Caro colaborador,</p><br><br>{$data['mensagem']}<p>Favor ver a sua agenda.</p>";
                $this->db->insert('mensagens_recebidas', $data);
                $this->db->insert('mensagens_enviadas', $data);
            }
        }

        $this->email->clear();
    }

    //--------------------------------------------------------------------

    public function status(string $tipo = null)
    {
        $empresa = $this->session->userdata('empresa');
        $arrSql = ['depto', 'area', 'setor', 'cargo', 'funcao'];

        $data = array_combine($arrSql, array_pad([], count($arrSql), []));
        $data['nivel'] = $this->session->userdata('nivel');

        foreach ($arrSql as $field) {
            $sql = "SELECT DISTINCT(TRIM(a.$field)) AS $field 
                    FROM usuarios a
                    INNER JOIN avaliacao_exp_avaliados b ON
                               b.id_avaliado = a.id
                    LEFT JOIN avaliacao_exp_modelos c ON
                               c.id = b.id_modelo AND 
                               c.tipo = '$tipo'
                    WHERE a.id_empresa = '$empresa' AND
                          CHAR_LENGTH($field) > 0";
            if ($this->session->userdata('tipo') == 'funcionario' and in_array($field, ['depto', 'area', 'setor'])) {
                if (in_array($data['nivel'], [9, 10])) {
                    $sql .= " AND a.depto = (SELECT depto 
                                             FROM usuarios 
                                             WHERE id = {$this->session->userdata('id')})";
                } elseif ($data['nivel'] == 11) {
                    $sql .= ' AND a.nivel_acesso = 4';
                    if ($field == 'setor') {
                        $sql .= " AND (a.setor = (SELECT setor 
                                             FROM usuarios 
                                             WHERE id = {$this->session->userdata('id')}) OR a.setor = 'backup')";
                    } else {
                        $sql .= " AND a.$field = (SELECT $field 
                                             FROM usuarios 
                                             WHERE id = {$this->session->userdata('id')})";
                    }
                }
            }

            $rows = $this->db->query($sql)->result_array();
            if ($data['nivel'] == 11 and in_array($field, ['depto', 'area'])) {
                $data[$field] = [];
            } else {
                $data[$field] = ['' => 'Todos'];
            }

            foreach ($rows as $row) {
                $data[$field][$row[$field]] = $row[$field];
            }
            if ($this->session->userdata('tipo') == 'funcionario' and $field == 'depto' and in_array($data['nivel'], [9, 10, 11])) {
                unset($data[$field]['']);
            }
        }

        $data['tipo'] = $tipo;

        $this->load->view('avaliacaoexp_status', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_filtro()
    {
        $nivel = $this->session->userdata('nivel');

        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');
        $cargo = $this->input->post('cargo');
        $funcao = $this->input->post('funcao');

        $filtro = $this->get_filtros_usuarios($depto, $area, $setor, $cargo, $funcao);
        if ($this->session->userdata('tipo') == 'funcionario') {
            if (!in_array($this->session->userdata('nivel'), [9, 10])) {
                unset($filtro['area'][''], $filtro['setor']['']);
            }
            unset($filtro['depto']['']);
        }

        $data = [
            'cargo' => form_dropdown('cargo', $filtro['cargo'], $cargo, 'onchange="atualizarFiltro()" class="form-control input-sm"'),
            'funcao' => form_dropdown('funcao', $filtro['funcao'], $funcao, 'onchange="atualizarFiltro()" class="form-control input-sm"'),
        ];
        if ($nivel != 11) {
            $data['area'] = form_dropdown('area', $filtro['area'], $area, 'onchange="atualizarFiltro()" class="form-control input-sm"');
            $data['setor'] = form_dropdown('setor', $filtro['setor'], $setor, 'onchange="atualizarFiltro()" class="form-control input-sm"');
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function montar_estrutura()
    {
        $nivel = $this->session->userdata('nivel');

        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');
        $cargo = $this->input->post('cargo');
        $funcao = $this->input->post('funcao');

        $filtro = $this->get_filtros_usuarios($depto, $area, $setor, $cargo, $funcao);
        if ($this->session->userdata('tipo') == 'funcionario') {
            if (!in_array($this->session->userdata('nivel'), [9, 10])) {
                unset($filtro['area']['']);
                unset($filtro['setor']['']);
            }
            unset($filtro['depto']['']);
        }
        foreach ($filtro as $k => $row) {
            if (array_key_exists('', $row)) {
                $filtro[$k][''] = 'selecione...';
            }
        }

        $data = [
            'cargo' => form_dropdown('cargo', $filtro['cargo'], $cargo, 'class="form-control input-sm"'),
            'funcao' => form_dropdown('funcao', $filtro['funcao'], $funcao, 'class="form-control input-sm"'),
        ];
        if ($nivel != 11) {
            $data['area'] = form_dropdown('area', $filtro['area'], $area, 'class="form-control input-sm"');
            $data['setor'] = form_dropdown('setor', $filtro['setor'], $setor, 'class="form-control input-sm"');
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_status(string $tipo = null)
    {
        $empresa = $this->session->userdata('empresa');
        parse_str($this->input->post('busca'), $busca);
        $nivel = $this->session->userdata('nivel');

        $sql = "SELECT b.nome,
                       c.data_avaliacao AS data_programada, 
                       d.nome AS avaliador, 
                       MAX(h.data_avaliacao) AS data_realizacao, 
                       CASE e.tipo WHEN 'P' 
                            THEN SUM(i.peso) / (SELECT COUNT(p.id) FROM avaliacao_exp_perguntas p WHERE p.id_modelo = e.id)
                            ELSE SUM(i.peso) * 100 / (SELECT SUM(z.peso) FROM (SELECT MAX(k.peso) AS peso FROM avaliacao_exp_alternativas k INNER JOIN avaliacao_exp_perguntas x ON x.id = k.id_pergunta WHERE k.id_modelo = 10 GROUP BY x.id) z)
                            END AS nota_aproveitamento,
                       a.observacoes, 
                       a.id, 
                       a.id_avaliado,
                       DATE_FORMAT(c.data_avaliacao,'%d/%m/%Y') AS data_programada_de,
                       DATE_FORMAT(MAX(h.data_avaliacao),'%d/%m/%Y') AS data_realizacao_de,
                       b.matricula,
                       a.data_atividades
                FROM avaliacao_exp_avaliados a 
                INNER JOIN usuarios b ON 
                            b.id = a.id_avaliado
                INNER JOIN avaliacao_exp_modelos e ON 
                            e.id = a.id_modelo
                INNER JOIN avaliacao_exp_avaliadores c ON 
                            c.id_avaliado = a.id
                INNER JOIN usuarios d ON 
                            d.id = c.id_avaliador
                LEFT JOIN avaliacao_exp_resultados h ON 
                        h.id_avaliador = c.id
                LEFT JOIN avaliacao_exp_alternativas i ON 
                        i.id = h.id_alternativa
                WHERE b.id_empresa = '$empresa'";
        if ($nivel == 11) {
            $sql .= " AND c.id_avaliador = {$this->session->userdata('id')}";
        }
        if ($busca['depto']) {
            $sql .= " AND b.depto = '{$busca['depto']}'";
        }
        if ($busca['area']) {
            $sql .= " AND b.area = '{$busca['area']}'";
        }
        if ($busca['setor'] == 'backup') {
            $sql .= " AND b.setor = '{$busca['setor']}'";
        } elseif ($busca['setor']) {
            $sql .= " AND (b.setor = '{$busca['setor']}' OR b.setor = 'backup')";
        }
        if ($busca['cargo']) {
            $sql .= " AND b.cargo = '{$busca['cargo']}'";
        }
        if ($busca['funcao']) {
            $sql .= " AND b.funcao = '{$busca['funcao']}'";
        }
        if (strlen($busca['data_avaliacao'])) {
            $sql .= " AND c.data_avaliacao >= '" . date('Y-m-d', strtotime(str_replace('/', '-', $busca['data_avaliacao']))) . "'";
        }
        if (strlen($busca['data_termino_avaliacao'])) {
            $sql .= " AND c.data_avaliacao <= '" . date('Y-m-d', strtotime(str_replace('/', '-', $busca['data_termino_avaliacao']))) . "'";
        }
        if (isset($busca['resultado']) and !empty($busca['resultado'])) {
            $sql .= ' AND h.id_avaliador IS NULL';
        }
        if (isset($busca['status']) and !empty($busca['status'])) {
            $sql .= ' AND b.status = ' . ($tipo == '2' ? '3' : '1');
        }
        if (isset($busca['ultimo_semestre']) and !empty($busca['ultimo_semestre'])) {
            $sql .= ' AND c.data_avaliacao >= SUBDATE(NOW(), INTERVAL 50 DAY)';
        }
        if ($tipo == '1') {
            $sql .= " AND e.tipo = 'A'";
        } elseif ($tipo == '2') {
            $sql .= " AND e.tipo = 'P'";
        }
        $sql .= ' GROUP BY c.id';

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($this->session->userdata('tipo') == 'funcionario') {
                $acoes = '<a class="btn btn-sm btn-info" href="' . site_url('avaliacaoexp_avaliados/relatorio/' . $row->id) . '" target="_blank" title="Relatório de avaliação"><i class="glyphicon glyphicon-list-alt"></i></a>
                          <button class="btn btn-sm btn-warning" title="Notificar avaliador(es)" onclick="notificar(\'' . $row->id . '\')"><i class="glyphicon glyphicon-bell"></i></button>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info" title="Editar observação" onclick="editStatus(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                          <a class="btn btn-sm btn-primary" href="' . site_url('funcionario/editar/' . $row->id_avaliado) . '" title="Gerenciar avaliado"><i class="glyphicon glyphicon-plus"></i> Gerenciar</a>
                          <a class="btn btn-sm btn-primary" href="' . site_url('avaliacaoexp_avaliados/relatorio/' . $row->id) . '" target="_blank" title="Relatório de avaliação"><i class="glyphicon glyphicon-list-alt"></i></a>
                          <button class="btn btn-sm btn-warning" title="Notificar avaliador(es)" onclick="notificar(\'' . $row->id . '\')"><i class="glyphicon glyphicon-bell"></i></button>';
            }

            $data[] = [
                $row->nome,
                $row->data_programada_de,
                $row->avaliador,
                $row->data_realizacao_de,
                $row->nota_aproveitamento !== null ? round($row->nota_aproveitamento, 1) . '%' : '',
                $row->observacoes,
                $acoes,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function edit_status()
    {
        $empresa = $this->session->userdata('empresa');
        $id = $this->input->post('id');

        $data = $this->db
            ->select('a.id, b.nome, a.observacoes')
            ->join('usuarios b', 'b.id = a.id_avaliado')
            ->where('b.id_empresa', $empresa)
            ->where('a.id', $id)
            ->get_where('avaliacao_exp_avaliados a')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function update_status()
    {
        $data = ['observacoes' => $this->input->post('observacoes')];
        if (strlen($data['observacoes']) == 0) {
            $data['observacoes'] = null;
        }
        $where = ['id' => $this->input->post('id')];

        $this->db->trans_start();

        $this->db->update('avaliacao_exp_avaliados', $data, $where);

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function status_notificar()
    {
        $tipo = $this->input->post('tipo');
        $idAvaliado = $this->input->post('id_avaliado');
        $idAvaliador = $this->input->post('id_avaliador');

        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db
            ->select('a.id AS id_avaliado, b.nome as avaliado, d.nome as avaliacao')
            ->select("CASE c.tipo WHEN 'A' THEN 'periódica de desempenho' WHEN 'P' THEN 'por período de experiência' END AS modelo", false)
            ->join('usuarios b', 'b.id = a.id_avaliado')
            ->join('avaliacao_exp_modelos c', 'c.id = a.id_modelo')
            ->join('avaliacao_exp d', 'd.id = a.id_avaliacao', 'left');
        if ($idAvaliado) {
            $qb->where('a.id', $idAvaliado);
        }
        if ($tipo) {
            $qb->where('c.tipo', $tipo == 1 ? 'A' : ($tipo == 2 ? 'P' : null));
        }
        if ($busca['depto']) {
            $qb->where('b.depto', $busca['depto']);
        }
        if ($busca['area']) {
            $qb->where('b.area', $busca['area']);
        }
        if ($busca['setor']) {
            $qb->where('b.setor', $busca['setor']);
        }
        if ($busca['cargo']) {
            $qb->where('b.cargo', $busca['cargo']);
        }
        if ($busca['funcao']) {
            $qb->where('b.funcao', $busca['funcao']);
        }
        $rows = $qb
            ->get('avaliacao_exp_avaliados a')
            ->result();

        if (count($rows) == 0) {
            exit(json_encode(['msg' => 'Não há colaboradores a serem avaliados.']));
        }

        $this->load->helper(['date']);

        $email['id_remetente'] = $this->session->userdata('id');
        $email['data_cadastro'] = mdate('%Y-%m-%d %H:%i:%s');
        $email['mensagem'] = '<p>Caro colaborador, existem avaliações (Período de Experiência) sob sua responsabilidade para serem realizadas. Por gentileza, utilize o menu lateral para acessar estas avaliações.</p><p>Saudações - Gestão de Pessoas</p>';

        $status = true;

        foreach ($rows as $row) {
            $email['titulo'] = 'Avaliação ' . $row->modelo . ': ' . implode(' - ', [$row->avaliacao, $row->avaliado]);

            $qb = $this->db
                ->select('a.id AS id_avaliador, b.nome, b.email')
                ->join('usuarios b', 'b.id = a.id_avaliador')
                ->join('avaliacao_exp_resultados c', 'c.id_avaliador = a.id', 'left')
                ->where('a.id_avaliado', $row->id_avaliado);
            if ($idAvaliador) {
                $qb->where('a.id', $idAvaliador);
            }
            $qb->group_by('b.id')
                ->having('count(c.id)', 0);
            if ($busca['data_avaliacao']) {
                $qb->where('a.data_avaliacao >=', date('Y-m-d', strtotime(str_replace('/', '-', $busca['data_avaliacao']))));
            }
            $avaliadores = $this->db
                ->get('avaliacao_exp_avaliadores a')
                ->result();

            $remetente = $this->db
                ->select('a.nome, a.email, IFNULL(b.email, a.email) AS email_empresa', false)
                ->join('usuarios b', 'b.id = a.id_empresa', 'left')
                ->where('a.id', $this->session->userdata('id'))
                ->get('usuarios a')
                ->row();

            $this->load->library('email');

            foreach ($avaliadores as $avaliador) {

                $this->email->from($remetente->email, $remetente->nome);
                $this->email->to($avaliador->email);
                $this->email->subject($email['titulo']);
                $this->email->message($email['mensagem']);

                if ($this->email->send()) {
                    $email['id_destinatario'] = $avaliador->id_avaliador;
                    $this->db->query($this->db->insert_string('mensagens_recebidas', $email));
                    $this->db->query($this->db->insert_string('mensagens_enviadas', $email));
                } else {
                    exit(json_encode(['msg' => 'Erro ao notificar avaliador ' . $avaliador->nome]));
                }

                $this->email->clear();
            }
        }

        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function notificar_avaliador()
    {
        $id = $this->input->post('id');

        $row = $this->db
            ->select('id_avaliado, id_evento')
            ->get_where('avaliacao_exp_avaliadores', ['id' => $id])
            ->row();

        $status = !empty($row);
        if ($status) {
            $avaliado = $this->getAvaliado($row->id_avaliado);

            $this->load->helper('date');

            $empresa = $this->db->select('foto')
                ->where('id', $this->session->userdata('empresa'))
                ->get('usuarios')
                ->row();

            $email = [
                'logoEmpresa' => 'imagens/usuarios/' . $empresa->foto,
                'id_remetente' => $this->session->userdata('id'),
                'titulo' => $avaliado->modelo,
                'data_cadastro' => mdate('%Y-%m-%d %H:%i:%s'),
            ];

            $query = "SELECT a.id_avaliador, 
                             b.nome, 
                             c.id_avaliado, 
                             a.data_avaliacao, 
                             d.id_usuario_referenciado, 
                             e.nome AS nome_referenciado, 
                             d.date_to 
                      FROM avaliacao_exp_avaliadores a
                      INNER JOIN usuarios b ON 
                                 b.id = a.id_avaliador
                      INNER JOIN avaliacao_exp_avaliados c ON
                                 c.id = a.id_avaliado
                      LEFT JOIN eventos d ON 
                                d.id = a.id_evento
                      LEFT JOIN usuarios e ON 
                                 e.id = d.id_usuario_referenciado
                      WHERE a.id = '$id' AND 
                            a.id_evento " . ($row->id_evento ? "= '$row->id_evento'" : 'IS NULL');
            $row2 = $this->db->query($query)->row();

            $msgRemetente = '';

            if ($row->id_evento) {
                $data = [
                    'title' => $avaliado->modelo,
                    'date_from' => $email['data_cadastro'],
                    'id_usuario' => $this->session->userdata('id'),
                    'date_to' => $row2->data_avaliacao,
                    'description' => "Avaliado(a): $avaliado->avaliado<br>Avaliador(a) : $row2->nome",
                    'link' => 'avaliacaoexp_avaliador/periodo',
                    'id_usuario_referenciado' => $row2->id_avaliador,
                ];
                $this->db->update('eventos', $data, ['id' => $row->id_evento]);

                $email['id_destinatario'] = $row2->id_avaliador;
                $msg = "<p>Você deve avaliar o(a) colaborador(a) $avaliado->avaliado.</p>";
                $dataAvaliacao = date('d/m/Y', strtotime(str_replace('-', '/', $row2->data_avaliacao)));
                $email['mensagem'] = "Você tem uma avaliação do período de experiência marcada para o dia $dataAvaliacao. $msg";
                $email['data_cadastro'] = mdate('%Y-%m-%d %H:%i:%s');
                $this->enviarEmail($email);

                $msgRemetente .= $msg;
            }

            $email['id_destinatario'] = $email['id_remetente'];
            $email['titulo'] = "$avaliado->modelo - $avaliado->avaliado";
            $email['mensagem'] = $msgRemetente;
            $this->enviarEmail($email);
        }

        echo json_encode(['status' => $status]);
    }
}
