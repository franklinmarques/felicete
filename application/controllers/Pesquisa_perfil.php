<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pesquisa_perfil extends MY_Controller
{
    public function index()
    {
        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipo' => '',
            'nome' => 'Modelo de pesquisa',
        ];

        $this->load->view('pesquisa_perfil', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $sql = "SELECT s.nome, 
                       s.cargo,
                       s.depto,
                       s.data_programada,
                       s.data_realizacao,
                       s.id,
                       s.data_ok
                FROM (SELECT e.nome, 
                             CONCAT_WS('/', trim(e.cargo), trim(e.funcao)) AS cargo,
                             CONCAT_WS('/', trim(e.depto), trim(e.area), trim(e.setor)) AS depto,
                             c.data_inicio AS data_programada,
                             c.data_termino AS data_realizacao,
                             a.id,
                             CASE WHEN NOW() BETWEEN c.data_inicio AND c.data_termino THEN 1 END AS data_ok,
                             (SELECT COUNT(p.id) 
                                FROM pesquisa_perguntas p 
                                INNER JOIN pesquisa_modelos m ON 
                                           m.id = p.id_modelo 
                                WHERE m.id = c.id_modelo) AS qtde_perguntas,
                             (SELECT COUNT(r.id_pergunta) 
                                FROM pesquisa_resultados r 
                                WHERE r.id_avaliador = a.id) AS qtde_respostas
                      FROM pesquisa_avaliadores a 
                      INNER JOIN pesquisa_avaliados b ON
                                 b.id = a.id_avaliado
                      INNER JOIN pesquisa c ON
                                 c.id = a.id_pesquisa
                      INNER JOIN pesquisa_modelos d ON 
                                 d.id = c.id_modelo AND 
                                 d.tipo = 'P'
                      INNER JOIN usuarios e ON 
                                 e.id = b.id_avaliado
                      WHERE a.id_avaliador = {$this->session->userdata('id')}) s 
                WHERE s.qtde_perguntas > 0 AND
                      s.qtde_respostas = 0";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        if ($this->agent->is_mobile()) {
            $responderPesquisa = ' Resp.';
            $dateFormat = 'd/m/y';
        } else {
            $responderPesquisa = ' Responder pesquisa';
            $dateFormat = 'd/m/Y';
        }

        $data = [];
        foreach ($output->data as $row) {
            if ($row->data_ok) {
                $acao = '<button class="btn btn-sm btn-info" title="Responder pesquisa de Perfil Profissional" onclick="editPesquisa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-plus"></i>' . $responderPesquisa . '</button>';
            } else {
                $acao = '<button class="btn btn-sm btn-info disabled" title="Responder pesquisa de Perfil Profissional"><i class="glyphicon glyphicon-plus"></i>' . $responderPesquisa . '</button>';
            }
            $data[] = [
                $row->nome,
                $row->cargo,
                $row->depto,
                $row->data_programada ? date($dateFormat, strtotime(str_replace('-', '/', $row->data_programada))) : '',
                $row->data_realizacao ? date($dateFormat, strtotime(str_replace('-', '/', $row->data_realizacao))) : '',
                $acao,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $sql = "SELECT a.id_modelo,
                       a.nome,
                       b.instrucoes
                FROM pesquisa a
                INNER JOIN pesquisa_modelos b ON
                           b.id = a.id_modelo
                INNER JOIN pesquisa_avaliadores c ON
                           c.id_pesquisa = a.id
                WHERE c.id = '$id'";

        $avaliador = $this->db->query($sql)->row();

        $query = "SELECT a.id,
                         a.pergunta,
                         a.tipo_resposta,
                         a.valor_min,
                         a.valor_max
                  FROM pesquisa_perguntas a
                  INNER JOIN pesquisa_modelos b ON
                             b.id = a.id_modelo
                  WHERE b.id = '$avaliador->id_modelo' 
                  ORDER BY a.id ASC";

        $perguntas = $this->db->query($query)->result();

        $data = [];

        foreach ($perguntas as $p => $pergunta) {
            $select = "SELECT a.id,
                              a.id_pergunta,
                              a.alternativa,
                              a.peso
                       FROM pesquisa_alternativas a
                       LEFT JOIN pesquisa_perguntas b ON
                                 b.id_modelo = a.id_modelo AND
                                 (b.id = a.id_pergunta OR a.id_pergunta IS NULL)
                       WHERE b.id = '$pergunta->id' 
                       ORDER BY a.id ASC, 
                                a.peso ASC";

            $alternativas = $this->db->query($select)->result();

            $arrAlternativas = [];
            $arrQuestionario = [];

            foreach ($alternativas as $alternativa) {
                $arrAlternativas[$alternativa->id] = $alternativa;
                $arrQuestionario[] = "$alternativa->id";
            }

            $questionarios = $arrQuestionario ? implode(',', $arrQuestionario) : "''";

            $select2 = "SELECT b.id_alternativa, 
                               b.valor,
                               b.resposta
                        FROM pesquisa_avaliadores a
                        LEFT JOIN pesquisa_resultados b ON
                                  b.id_avaliador = a.id
                        INNER JOIN pesquisa_perguntas c ON
                                   c.id = b.id_pergunta
                        LEFT JOIN pesquisa_alternativas d ON
                                  d.id = b.id_alternativa AND 
                                  d.id in ($questionarios)
                        WHERE c.id = '$pergunta->id' AND 
                              a.id = '$id'";

            if ($this->db->query($select2)->num_rows() == 0) {
                $select2 = 'SELECT null AS id_alternativa, 
                                   null AS valor,
                                   null AS resposta
                            FROM dual';
            }

            $rows = $this->db->query($select2)->result();

            $resultado = [];
            foreach ($rows as $row) {
                $resultado[$row->id_alternativa + 0] = $row;
            }

            $respostas = form_hidden("id_pergunta[$p]", $pergunta->id);

            switch ($pergunta->tipo_resposta) {
                case 'A':
                    $respostas .= form_textarea([
                        'name' => "resposta[$p]",
                        'class' => 'form-control',
                        'value' => $resultado[0]->resposta,
                        'rows' => '1',
                    ]);
                    break;
                case 'N':
                    $respostas .= form_input([
                        'name' => "valor[$p]",
                        'type' => 'number',
                        'class' => 'form-control text-right',
                        'value' => $resultado[0]->valor,
                        'min' => $pergunta->valor_min,
                        'max' => $pergunta->valor_max,
                        'style' => 'width: 30%;',
                    ]);
                    break;
                case 'U':
                    foreach ($arrAlternativas as $k => $arrAlternativa) {
                        $respostas .= '<div><label>';
                        $respostas .= form_radio("id_alternativa[$p]", $k, isset($resultado[$k]->id_alternativa));
                        $respostas .= ' ' . $arrAlternativa->alternativa . ' </label></div>';
                    }
                    break;
                case 'M':
                    foreach ($arrAlternativas as $k => $arrAlternativa) {
                        $respostas .= '<div><label>';
                        $respostas .= form_checkbox("id_alternativa[$p][]", $k, isset($resultado[$k]->id_alternativa));
                        $respostas .= ' ' . $arrAlternativa->alternativa . ' </label></div>';
                    }
                    break;
                case 'V':
                    foreach ($arrAlternativas as $k => $arrAlternativa) {
                        $respostas .= form_hidden("id_alternativa[$p][]", $k);
                        $respostas .= '<p><div>' . $arrAlternativa->alternativa . ' </div>';
                        $respostas .= '<div class="col-sm-offset-1">';
                        if (strlen($arrAlternativa->peso)) {
                            $respostas .= '<label class="radio-inline">';
                            $respostas .= form_radio("valor[$p][$k]", 1, isset($resultado[$k]->valor) ? $resultado[$k]->valor == 1 : '');
                            $respostas .= 'Verdadeiro</label><label class="radio-inline">';
                            $respostas .= form_radio("valor[$p][$k]", 0, isset($resultado[$k]->valor) ? $resultado[$k]->valor == 0 : '');
                            $respostas .= 'Falso</label>';
                        } else {
                            $respostas .= form_input([
                                'name' => "resposta[$p][$k]",
                                'class' => 'form-control input-sm',
                                'value' => $resultado[$k]->resposta ?? '',
                                'rows' => '1',
                                'style' => 'width: 100%;',
                            ]);
                        }
                        $respostas .= '</div></p>';
                    }
            }

            $data[] = [$pergunta->pergunta, $respostas];
        }

        $output = [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
            'data' => $data,
            'title' => $avaliador->nome,
            'instrucoes' => $avaliador->instrucoes
        ];
        //output to json format
        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $avaliador = $this->input->post('id_avaliador');
        $idPerguntas = $this->input->post('id_pergunta');
        $idAlternativa = $this->input->post('id_alternativa');
        $arrValor = $this->input->post('valor');
        $arrResposta = $this->input->post('resposta');

        $this->db->trans_begin();

        foreach ($idPerguntas as $k => $pergunta) {
            $alternativas = $idAlternativa[$k] ?? null;
            $valor = $arrValor[$k] ?? null;
            $resposta = $arrResposta[$k] ?? null;

            $rows = [];
            $where = [];

            if ($alternativas) {
                if (is_string($alternativas)) {
                    $alternativas = [$alternativas];
                }
                $strAlternativas = implode(',', $alternativas);

                $delete = "DELETE FROM pesquisa_resultados 
                           WHERE id_avaliador = '$avaliador' AND 
                                 id_pergunta = '$pergunta' AND NOT
                                 (id_alternativa IN ($strAlternativas))";

                $this->db->query($delete);

                $sql = "SELECT id_alternativa
                        FROM pesquisa_resultados 
                        WHERE id_avaliador = '$avaliador' AND 
                              id_pergunta = '$pergunta' AND
                              id_alternativa IN ($strAlternativas)";

                $select = $this->db->query($sql)->result();

                $updateWhere = [];
                foreach ($select as $column) {
                    $updateWhere[] = $column->id_alternativa;
                }

                foreach ($alternativas as $a => $alternativa) {
                    $rows[$a] = [
                        'id_alternativa' => $alternativa,
                        'valor' => isset($valor[$alternativa]) and is_array($valor) ? $valor[$alternativa] : $valor,
                        'resposta' => isset($resposta[$alternativa]) and is_array($resposta) ? $resposta[$alternativa] : $resposta,
                    ];

                    if (in_array($alternativa, $updateWhere)) {
                        $where[$a] = [
                            'id_avaliador' => $avaliador,
                            'id_pergunta' => $pergunta,
                            'id_alternativa' => $alternativa,
                        ];
                    }
                }
            } elseif (strlen($valor) > 0 or strlen($resposta) > 0) {
                $rows[] = [
                    'id_alternativa' => null,
                    'valor' => $valor,
                    'resposta' => $resposta,
                ];

                $sql = "SELECT id_alternativa
                        FROM pesquisa_resultados 
                        WHERE id_avaliador = '$avaliador' AND 
                              id_pergunta = '$pergunta'";

                if ($this->db->query($sql)->num_rows()) {
                    $where[] = [
                        'id_avaliador' => $avaliador,
                        'id_pergunta' => $pergunta,
                    ];
                }
            } else {
                $delete = "DELETE FROM pesquisa_resultados 
                           WHERE id_avaliador = '$avaliador' AND 
                                 id_pergunta = '$pergunta'";

                $this->db->query($delete);
            }

            foreach ($rows as $a => $row) {
                $data = $row;
                $data['data_avaliacao'] = date('Y-m-d H:i:s');
                if (isset($where[$a])) {
                    $query = $this->db->update_string('pesquisa_resultados', $data, $where[$a]);
                } else {
                    $data['id_avaliador'] = $avaliador;
                    $data['id_pergunta'] = $pergunta;

                    $query = $this->db->insert_string('pesquisa_resultados', $data);
                }

                $this->db->query($query);

                if ($this->db->trans_status() == false) {
                    break;
                }
            }
        }

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }
}
