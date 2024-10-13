<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pesquisa_clima extends MY_Controller
{
    public function index()
    {
        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipo' => '',
            'nome' => 'Modelo de pesquisa',
        ];

        $this->load->view('pesquisa_clima', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $sql = "SELECT b.nome, 
                       b.data_inicio,
                       b.data_termino,
                       a.id
                FROM pesquisa_avaliadores a 
                INNER JOIN pesquisa b ON
                           b.id = a.id_pesquisa
                INNER JOIN pesquisa_modelos c ON 
                           c.id = b.id_modelo AND 
                           c.tipo = 'C'
                WHERE a.id_avaliador = {$this->session->userdata('id')}";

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
            $data[] = [
                $row->nome,
                $row->data_inicio ? date($dateFormat, strtotime(str_replace('-', '/', $row->data_inicio))) : '',
                $row->data_termino ? date($dateFormat, strtotime(str_replace('-', '/', $row->data_termino))) : '',
                '<button class="btn btn-sm btn-info" title="Responder pesquisa de Clima Organizacional" onclick="editPesquisa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-plus"></i>' . $responderPesquisa . '</button>',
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
                         b.categoria,
                         a.pergunta
                  FROM pesquisa_perguntas a
                  INNER JOIN pesquisa_categorias b ON
                             b.id = a.id_categoria
                  INNER JOIN pesquisa_modelos c ON
                             c.id = a.id_modelo
                  WHERE c.id = '$avaliador->id_modelo' 
                  ORDER BY a.id ASC";

        $perguntas = $this->db->query($query)->result();

        $data = [];

        foreach ($perguntas as $p => $pergunta) {

            $select = "SELECT a.id,
                              a.id_pergunta,
                              a.alternativa,
                              a.peso
                       FROM pesquisa_alternativas a
                       INNER JOIN pesquisa_perguntas b ON
                                  b.id_modelo = a.id_modelo AND
                                  a.id_pergunta IS NULL
                       WHERE b.id = '$pergunta->id' 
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

            $select2 = "SELECT b.id_alternativa AS resposta
                        FROM pesquisa_avaliadores a
                        LEFT JOIN pesquisa_resultados b ON
                                  b.id_avaliador = a.id
                        INNER JOIN pesquisa_perguntas c ON
                                   c.id = b.id_pergunta
                        INNER JOIN pesquisa_alternativas d ON
                                   d.id = b.id_alternativa AND 
                                   d.id in ($questionarios)
                        WHERE c.id = '$pergunta->id' AND 
                              a.id = '$id' 
                        UNION ALL 
                        SELECT null AS resposta 
                        FROM dual 
                        LIMIT 1";

            $resposta = $this->db->query($select2)->row();

            $respostas = form_hidden("id_pergunta[$p]", $pergunta->id);
            foreach ($arrAlternativas as $k => $arrAlternativa) {
                $respostas .= '<div><label>';
                $respostas .= form_radio("id_alternativa[$p]", $k, $k == $resposta->resposta);
                $respostas .= ' ' . $arrAlternativa . ' </label></div>';
            }

            $data[$p] = [$pergunta->categoria, $pergunta->pergunta, $respostas];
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
        $idPergunta = $this->input->post('id_pergunta');
        $idAlternativa = $this->input->post('id_alternativa');
        $avaliador = $this->input->post('id_avaliador');

        $perguntas = implode(',', $idPergunta);
        $alternativas = implode(',', $idAlternativa);

        $delete = "DELETE FROM pesquisa_resultados 
                   WHERE id_avaliador = '$avaliador' AND NOT
                         (id_pergunta IN ($perguntas) AND
                          id_alternativa IN ($alternativas))";

        $this->db->trans_begin();

        $this->db->query($delete);

        $select = "SELECT id_pergunta
                   FROM pesquisa_resultados 
                   WHERE id_avaliador = '$avaliador'";

        $rows = $this->db->query($select)->result();

        $arrPergunta = [];
        foreach ($rows as $row) {
            $arrPergunta[] = $row->id_pergunta;
        }

        foreach ($idPergunta as $k => $pergunta) {

            if (in_array($pergunta, $arrPergunta) == false) {
                $data = [
                    'id_avaliador' => $avaliador,
                    'id_pergunta' => $pergunta,
                    'id_alternativa' => $idAlternativa[$k],
                    'data_avaliacao' => date('Y-m-d H:i:s'),
                ];

                $query = $this->db->insert_string('pesquisa_resultados', $data);

                $this->db->query($query);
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
