<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliacaoexp_avaliador extends MY_Controller
{
    public function index()
    {
        $data = [
            'id_usuario' => $this->session->userdata('id'),
            'titulo' => 'Avaliações de Experiência',
            'tipo_modelo' => '',
        ];

        $this->load->view('avaliacaoexp_avaliador', $data);
    }

    //--------------------------------------------------------------------

    public function avaliacoes_periodicas()
    {
        $data = [
            'id_usuario' => $this->session->userdata('id'),
            'titulo' => 'Avaliações Periódicas',
            'tipo_modelo' => '1',
        ];

        $this->load->view('avaliacaoexp_avaliador', $data);
    }

    //--------------------------------------------------------------------

    public function desempenho()
    {
        $data = [
            'titulo' => 'Avaliações de Desempenho',
            'tipo_modelo' => '3',
        ];
        $data['id_usuario'] = $this->session->userdata('id');

        $this->load->view('avaliacaoexp_avaliador', $data);
    }

    //--------------------------------------------------------------------

    public function periodo()
    {
        $data = [
            'id_usuario' => $this->session->userdata('id'),
            'titulo' => 'Avaliações do Período de Experiência',
            'tipo_modelo' => '2',
        ];

        $this->load->view('avaliacaoexp_avaliador', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null, string $tipo = '')
    {
        if (empty($id) and $this->session->userdata('tipo') == 'empresa') {
            $id = $this->session->userdata('id');
        }

        parse_str($this->input->post('busca'), $busca);

        $sql = "SELECT u.nome,
                       c.cargo,
                       CONCAT_WS('/', u.depto, u.area, u.setor) AS depto,
                       d.data_avaliacao AS data_programada,
                       (SELECT MAX(i.data_avaliacao)
                        FROM avaliacao_exp_resultados i
                        WHERE i.id_avaliador = d.id) AS data_realizacao,
                       a.id,
                       b.nome AS avaliacao,
                       d.id AS avaliador,
                       IF(COUNT(h.id) > 0, 1, 0) AS resultado,
                       IF((b.tipo = 'A' OR b.tipo = 'D') AND COUNT(k.id_avaliador) > 0, 1, 0) AS desempenho,
                       IF((b.tipo = 'P' OR b.tipo = 'M') AND COUNT(j.id_avaliado) > 0, 0, 0) AS periodo
                FROM avaliacao_exp_avaliados a
                INNER JOIN avaliacao_exp_modelos b ON
                           b.id = a.id_modelo
                INNER JOIN avaliacao_exp_avaliadores d ON
                           d.id_avaliado = a.id 
                INNER JOIN usuarios u ON
                           u.id = a.id_avaliado
                LEFT JOIN funcionarios_cargos f ON 
                          f.id_usuario = u.id
                LEFT JOIN cargos c ON 
                          c.id = f.id_cargo
                LEFT JOIN avaliacao_exp_resultados h ON 
                          h.id_avaliador = d.id
                LEFT JOIN avaliacao_exp_desempenhos k ON 
                          k.id_avaliador = d.id
                LEFT JOIN avaliacao_exp_periodos j ON 
                          j.id_avaliado = a.id";
        if ($this->session->userdata('tipo') == 'empresa') {
            $sql .= " WHERE u.id_empresa = '$id'";
        } else {
            $sql .= " WHERE(d.id_avaliador = '$id' OR CHAR_LENGTH('$id') = 0)";
        }
        if (isset($busca['resultado']) and !empty($busca['resultado'])) {
            $sql .= ' AND h.id_avaliador IS NULL';
        }
        if (isset($busca['programados']) and !empty($busca['programados'])) {
            $sql .= ' AND (d.data_avaliacao BETWEEN DATE_SUB(NOW(), INTERVAL 70 DAY) AND NOW())';
        }
        if (!empty($busca['mes'])) {
            $sql .= " AND MONTH(d.data_avaliacao) = '{$busca['mes']}'";
        }
        if (!empty($busca['ano'])) {
            $sql .= " AND YEAR(d.data_avaliacao) = '{$busca['ano']}'";
        }
        if ($tipo) {
            if ($tipo == '1') {
                $tipo = 'A';
            } elseif ($tipo == '2') {
                $tipo = 'P';
            } elseif ($tipo == '3') {
                $tipo = 'D';
            }
            if ($tipo == 'P') {
                $sql .= " AND (b.tipo = '$tipo' OR b.tipo = 'M')";
            } else {
                $sql .= " AND b.tipo = '$tipo'";
            }
        }
        $sql .= ' GROUP BY a.id, d.id';

        $this->load->library('dataTables', ['search' => ['codigo', 'nome']]);
        $output = $this->datatables->query($sql);

        $avaliacaoParte1 = $this->agent->is_mobile() ? '<sup>1</sup>' : ' Avaliação parte 1';
        $avaliacaoParte2 = $this->agent->is_mobile() ? '<sup>2</sup>' : ' Avaliação parte 2';
        $relatorio = $this->agent->is_mobile() ? '' : 'Relatório';

        $data = [];
        foreach ($output->data as $row) {
            if ($row->resultado) {
                $acoes = '<button class="btn btn-sm btn-info disabled" title="Avaliação parte 1"><i class="glyphicon glyphicon-ok"></i>' . $avaliacaoParte1 . '</button>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info" onclick="editAvaliacao(\'' . $row->avaliador . '\')" title="Avaliação parte 1"><i class="glyphicon glyphicon-plus"></i>' . $avaliacaoParte1 . '</button>';
            }
            if ($tipo === 'P') {
                if ($row->periodo) {
                    $acoes .= '
                            <button class="btn btn-sm btn-info disabled" title="Avaliação parte 2"><i class="glyphicon glyphicon-ok"></i>' . $avaliacaoParte2 . '</button>';
                } else {
                    $acoes .= '
                            <button class="btn btn-sm btn-info" onclick="editPeriodo(\'' . $row->id . '\')" title="Avaliação parte 2"><i class="glyphicon glyphicon-plus"></i>' . $avaliacaoParte2 . '</button>';
                }
                $acoes .= '
                         <a class="btn btn-sm btn-primary" href="' . site_url('avaliacaoexp_avaliados/relatorio/' . $row->id) . '" title="Relatório de avaliação"><i class="glyphicon glyphicon-list-alt"></i> ' . $relatorio . '</a>';
            } else {
                if ($row->desempenho) {
                    $acoes .= '
                            <button class="btn btn-sm btn-info disabled" title="Avaliação parte 2"><i class="glyphicon glyphicon-ok"></i>' . $avaliacaoParte2 . '</button>';
                } else {
                    $acoes .= '
                            <button class="btn btn-sm btn-info" onclick="editDesempenho(\'' . $row->avaliador . '\')" title="Avaliação parte 2"><i class="glyphicon glyphicon-plus"></i>' . $avaliacaoParte2 . '</button>';
                }
                if ($tipo === 'A') {
                    $acoes .= '
                            <a class="btn btn-sm btn-primary" href="' . site_url('avaliacaoexp_avaliados/relatorio/' . $row->id) . '" title="Relatório de avaliação"><i class="glyphicon glyphicon-list-alt"></i> ' . $relatorio . '</a>';
                } else {
                    $acoes .= '
                            <button type="button" class="btn btn-sm btn-primary" disabled title="Relatório de avaliação"><i class="glyphicon glyphicon-list-alt"></i> ' . $relatorio . '</button>';
                }
            }

            $data[] = [
                $row->nome,
                $row->cargo,
                $row->depto,
                $row->data_programada ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_programada))) : '',
                $row->data_realizacao ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_realizacao))) : '',
                $acoes,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $sql = "SELECT a.id_modelo
                FROM avaliacao_exp_avaliados a
                INNER JOIN avaliacao_exp_modelos b ON
                           b.id = a.id_modelo
                INNER JOIN avaliacao_exp_avaliadores c ON
                           c.id_avaliado = a.id
                WHERE c.id = '$id'";
        $avaliador = $this->db->query($sql)->row();

        $query = "SELECT a.id,
                         a.pergunta,
                         a.tipo
                  FROM avaliacao_exp_perguntas a
                  INNER JOIN avaliacao_exp_modelos b ON
                             b.id = a.id_modelo
                  WHERE b.id = '$avaliador->id_modelo' 
                  ORDER BY a.id ASC";
        $perguntas = $this->db->query($query)->result();

        $data = [];

        foreach ($perguntas as $p => $pergunta) {

            if ($pergunta->tipo == 'U' or $pergunta->tipo == 'M') {

                $select = "SELECT a.id,
                              a.id_pergunta,
                              a.alternativa,
                              a.peso
                       FROM avaliacao_exp_alternativas a
                       INNER JOIN avaliacao_exp_modelos b ON
                                  b.id = a.id_modelo
                       INNER JOIN avaliacao_exp_perguntas c ON
                                  c.id_modelo = b.id
                       WHERE c.id = '$pergunta->id' AND 
                                  (a.id_pergunta = c.id OR a.id_pergunta IS NULL)
                       ORDER BY a.id ASC, 
                                a.peso ASC";

                $alternativas = $this->db->query($select)->result();

                $arrAlternativas = [];
                $arrQuestionario = [];

                foreach ($alternativas as $alternativa) {
                    $arrAlternativas[$alternativa->id] = $alternativa->alternativa;
                    $arrQuestionario[] = $alternativa->id;
                }

                $questionarios = implode(',', $arrQuestionario);

                $select2 = "SELECT b.id_alternativa,
                                   b.resposta
                            FROM avaliacao_exp_avaliadores a
                            LEFT JOIN avaliacao_exp_resultados b ON
                                      b.id_avaliador = a.id
                            INNER JOIN avaliacao_exp_perguntas c ON
                                       c.id = b.id_pergunta
                            INNER JOIN avaliacao_exp_alternativas d ON
                                       d.id = b.id_alternativa AND 
                                       d.id in ($questionarios)
                            WHERE c.id = '$pergunta->id' AND 
                                  a.id = '$id' 
                            UNION ALL 
                            SELECT null AS id_alternativa,
                                   null AS resposta
                            FROM dual 
                            LIMIT 1";

                $resposta = $this->db->query($select2)->row();

                $respostas = form_hidden("id_pergunta[$p]", $pergunta->id);
                foreach ($arrAlternativas as $k => $arrAlternativa) {
                    $respostas .= '<div><label>';
                    $respostas .= form_radio("id_alternativa[$p]", $k, $k == $resposta->id_alternativa);
                    $respostas .= ' ' . $arrAlternativa . ' </label></div>';
                }
            } else {

                $select2 = "SELECT b.id_alternativa,
                                   b.resposta
                            FROM avaliacao_exp_avaliadores a
                            LEFT JOIN avaliacao_exp_resultados b ON
                                      b.id_avaliador = a.id
                            INNER JOIN avaliacao_exp_perguntas c ON
                                       c.id = b.id_pergunta
                            WHERE c.id = '$pergunta->id' AND 
                                  a.id = '$id' AND 
                                  b.id_alternativa IS NULL
                            UNION ALL 
                            SELECT null AS id_alternativa,
                                   null AS resposta
                            FROM dual 
                            LIMIT 1";
                $resposta = $this->db->query($select2)->row();
                $respostas = form_hidden("id_pergunta[$p]", $pergunta->id);
                $input = [
                    'name' => "resposta[$p]",
                    'class' => 'form-control',
                    'value' => $resposta->resposta,
                ];
                if ($pergunta->tipo == 'N') {
                    $input['type'] = 'number';
                    $respostas .= form_input($input);
                } else {
                    $input['rows'] = 2;
                    $respostas .= form_textarea($input);
                }
            }

            $data[$p] = [$pergunta->pergunta, $respostas];
        }

        $output = [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
            'data' => $data,
        ];
        //output to json format
        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_desempenho(string $id = null)
    {
        $query = "SELECT a.*, 
                         b.id
                  FROM avaliacao_exp_desempenhos a
                  RIGHT JOIN avaliacao_exp_avaliadores b ON
                             b.id = a.id_avaliador
                  WHERE b.id = '$id'";
        $data = $this->db->query($query)->row();

        if (empty($data->id_avaliador)) {
            $data->id_avaliador = $data->id;
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_periodo(string $id = null)
    {
        $query = "SELECT a.*, 
                         b.id
                  FROM avaliacao_exp_periodos a
                  RIGHT JOIN avaliacao_exp_avaliados b ON
                             b.id = a.id_avaliado
                  WHERE b.id = '$id'";
        $data = $this->db->query($query)->row();

        if ($data->data_feedback1) {
            $data->data_feedback1 = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_feedback1)));
        }
        if ($data->data_feedback2) {
            $data->data_feedback2 = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_feedback2)));
        }
        if ($data->data_feedback3) {
            $data->data_feedback3 = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_feedback3)));
        }
        if (empty($data->id_avaliado)) {
            $data->id_avaliado = $data->id;
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $avaliador = $this->input->post('id_avaliador');
        $idPergunta = $this->input->post('id_pergunta');
        $idAlternativa = $this->input->post('id_alternativa');
        $resposta = $this->input->post('resposta');

        $select = "SELECT id_pergunta
                   FROM avaliacao_exp_resultados 
                   WHERE id_avaliador = '$avaliador'";
        $rows = $this->db->query($select)->result();

        $arrPergunta = [];
        foreach ($rows as $row) {
            $arrPergunta[] = $row->id_pergunta;
        }

        $this->db->trans_begin();
        foreach ($idPergunta as $k => $pergunta) {
            if (!isset($idAlternativa[$k]) and !isset($resposta[$k])) {
                continue;
            }

            $data = [
                'id_avaliador' => $avaliador,
                'id_pergunta' => $pergunta,
                'id_alternativa' => $idAlternativa[$k] ?? null,
                'resposta' => $resposta[$k] ?? null,
                'data_avaliacao' => date('Y-m-d H:i:s'),
            ];

            if (in_array($pergunta, $arrPergunta)) {
                $where = [
                    'id_avaliador' => $avaliador,
                    'id_pergunta' => $pergunta,
                ];
                $query = $this->db->update_string('avaliacao_exp_resultados', $data, $where);
            } else {
                $query = $this->db->insert_string('avaliacao_exp_resultados', $data);
            }
            $this->db->query($query);
        }

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_desempenho()
    {
        $data = $this->input->post();
        $where = ['id_avaliador' => $data['id_avaliador']];

        $select = $this->db
            ->select(implode(',', array_keys($data)))
            ->get_where('avaliacao_exp_desempenhos', $where)
            ->row();

        if (array_diff($data, (array)$select)) {
            $data['data'] = date('Y-m-d H:i:s');
        }

        $count = $this->db
            ->get_where('avaliacao_exp_desempenhos', $where)
            ->num_rows();

        if ($count) {
            $status = $this->db->update('avaliacao_exp_desempenhos', $data, $where);
        } else {
            $status = $this->db->insert('avaliacao_exp_desempenhos', $data);
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_periodo()
    {
        $data = $this->input->post();
        if (empty($data['feedback1'])) {
            $data['feedback1'] = null;
        }
        if (empty($data['feedback2'])) {
            $data['feedback2'] = null;
        }
        if (empty($data['feedback3'])) {
            $data['feedback3'] = null;
        }
        $where = ['id_avaliado' => $data['id_avaliado']];

        $select = $this->db
            ->select(implode(',', array_keys($data)))
            ->get_where('avaliacao_exp_periodos', $where)
            ->row();

        if (!(isset($select->feedback1) and $data['feedback1'] === $select->feedback1)) {
            $data['data_feedback1'] = date('Y-m-d H:i:s');
        }
        if (!(isset($select->feedback2) and $data['feedback1'] === $select->feedback2)) {
            $data['data_feedback2'] = date('Y-m-d H:i:s');
        }
        if (!(isset($select->feedback3) and $data['feedback1'] === $select->feedback3)) {
            $data['data_feedback3'] = date('Y-m-d H:i:s');
        }
        if (array_diff($data, (array)$select)) {
            $data['data'] = date('Y-m-d H:i:s');
        }

        $count = $this->db
            ->get_where('avaliacao_exp_periodos', $where)
            ->num_rows();

        if ($count) {
            $status = $this->db->update('avaliacao_exp_periodos', $data, $where);
        } else {
            $status = $this->db->insert('avaliacao_exp_periodos', $data);
        }

        echo json_encode(['status' => $status !== false]);
    }
}
