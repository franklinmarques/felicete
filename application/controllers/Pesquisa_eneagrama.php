<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pesquisa_eneagrama extends MY_Controller
{
    public function index()
    {
        $data['id_usuario'] = $this->session->userdata('id');
        $data['id_empresa'] = $this->session->userdata('empresa');

        $this->load->view('pesquisa_eneagrama1', $data);
    }

    //--------------------------------------------------------------------

    public function gerenciar(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }
        $data['id_usuario'] = $this->session->userdata('id');

        $pesquisa = $this->db
            ->get_where('pesquisa_modelos', ['id' => $id])
            ->row();

        $data['id_modelo'] = $pesquisa->id;
        $data['modelo'] = $pesquisa->nome;
        switch ($pesquisa->tipo) {
            case 'C':
                $data['tipo'] = 'de clima';
                break;
            case 'E':
                $data['tipo'] = 'de personalidade';
                break;
            case 'P':
                $data['tipo'] = 'de perfil';
                break;
            default:
                $data['tipo'] = 'de clima';
        }
        $data['id_usuario'] = $this->session->userdata('id');
        $data['id_empresa'] = $this->session->userdata('empresa');

        $this->load->view('pesquisa_eneagrama1', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        if (empty($id)) {
            $id = $this->session->userdata('empresa');
        }

        if ($this->session->userdata('tipo') != 'empresa') {
            $idUsuario = $this->session->userdata('id');
        } else {
            $idUsuario = '';
        }

        $sql = "SELECT a.nome,
                       b.nome AS modelo,
                       a.data_inicio,
                       a.data_termino,
                       c.id,
                       d.nome AS avaliador,
                       (case b.tipo 
                        when 'E' then 'Personalidade' 
                        else '' end) AS tipo,
                       (CASE WHEN (now() BETWEEN a.data_inicio AND a.data_termino) AND COUNT(e.id_avaliador) = 0
                        THEN 'ok'  
                        WHEN now() < a.data_inicio
                        THEN 'espera' 
                        WHEN now() > a.data_termino
                        THEN 'expirada' 
                        WHEN COUNT(e.id_avaliador) > 0
                        THEN 'concluido' 
                        ELSE '' END) AS data_valida
                FROM pesquisa a
                INNER JOIN pesquisa_modelos b ON 
                            b.id = a.id_modelo
                LEFT JOIN pesquisa_avaliadores c
                        ON c.id_pesquisa = a.id
                        AND b.tipo = 'E'
                LEFT JOIN usuarios d
                        ON d.id = c.id_avaliador
                LEFT JOIN pesquisa_resultados e 
                        ON e.id_avaliador = c.id
                WHERE b.id_empresa = '$id'
                    AND ('$idUsuario' = c.id_avaliador OR CHAR_LENGTH('$idUsuario') = 0)
                    AND b.tipo = 'E'
                GROUP BY c.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            switch ($row->data_valida) {
                case 'ok':
                    $acao = '<a class="btn btn-sm btn-primary btn-block" href="pesquisa_eneagrama/teste/' . $row->id . '" target="_blank" title="Iniciar teste">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Iniciar</a>';
                    break;
                case 'executando':
                    $acao = '<a class="btn btn-sm btn-primary btn-block" href="pesquisa_eneagrama/teste/' . $row->id . '" target="_blank" title="Iniciar teste">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Em anddamento</a>';
                    break;
                case 'espera':
                    $acao = '<a class="btn btn-sm btn-warning btn-block disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Data agendada&nbsp;</a>';
                    break;
                case 'expirada':
                    $acao = '<a class="btn btn-sm btn-danger btn-block disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Data expirada&nbsp;</a>';
                    break;
                case 'esgotado':
                    $acao = '<a class="btn btn-sm btn-danger btn-block disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Tempo esgotaddo&nbsp;</a>';
                    break;
                case 'concluido':
                    $acao = '<a class="btn btn-sm btn-success btn-block disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Teste concluído&nbsp;</a>';
                    break;
                default:
                    $acao = '<a class="btn btn-sm btn-primary btn-block disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Iniciar</a>';
            }

            $data[] = [
                $row->nome,
                $row->modelo,
                $row->data_inicio ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_inicio))) : '',
                $row->data_termino ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_termino))) : '',
                $acao,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function teste(string $id = null)
    {
        $empresa = $this->session->userdata('empresa');
        $usuario = $this->session->userdata('id');

        $sql = "SELECT a.id,
                       c.id_modelo,
                       c.data_inicio,
                       c.data_termino,
                       d.instrucoes,
                       d.tipo,
                       e.data_avaliacao
                FROM pesquisa_avaliadores a
                INNER JOIN usuarios b ON
                           b.id = a.id_avaliador
                INNER JOIN pesquisa c ON
                           c.id = a.id_pesquisa
                INNER JOIN pesquisa_modelos d ON
                           d.id = c.id_modelo
                LEFT JOIN pesquisa_resultados e ON
                          e.id_avaliador = a.id
                WHERE b.id = '$usuario' AND 
                      d.id_empresa = '$empresa' AND 
                      a.id = '$id'";

        $data['teste'] = $this->db->query($sql)->row();

        if (empty($data['teste'])) {
            redirect(site_url('home'));
        }

        $this->db->trans_begin();

        $perguntas = $this->db
            ->select('id, pergunta')
            ->where('id_modelo', $data['teste']->id_modelo)
            ->order_by('id', 'asc')
            ->get('pesquisa_perguntas')
            ->result();

        $total = 0;
        foreach ($perguntas as $pergunta) {
            $sql = "SELECT a.id,
                           a.alternativa,
                           a.peso,
                           d.peso AS resposta
                    FROM pesquisa_alternativas a
                    INNER JOIN pesquisa_modelos b ON
                               b.id = a.id_modelo
                    LEFT JOIN pesquisa_resultados c ON
                              c.id_alternativa = a.id AND
                              c.id_avaliador = '{$data['teste']->id}'
                    LEFT JOIN pesquisa_alternativas d ON
                              d.id = c.id_alternativa
                    WHERE a.id_pergunta IS NULL 
                          AND a.id_modelo = '{$data['teste']->id_modelo}'";

            $rows = $this->db->query($sql)->result();

            $respostas = '';
            foreach ($rows as $row) {
                $respostas .= '<li><label style="font-weight: normal">';
                $respostas .= form_radio("alternativa[$pergunta->id]", $row->id, false);
                $respostas .= ' ' . $row->alternativa . '</label></li>';
            }
            $pergunta->alternativas = $respostas;
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();

            redirect(site_url('home'));
        } else {
            $this->db->trans_commit();
        }

        $data['perguntas'] = $perguntas;

        $data['teste']->total = round($total, 2);
        $data['tempo_restante'] = null;

        $this->load->view('pesquisa_eneagrama_teste', $data);
    }

    //--------------------------------------------------------------------

    public function finalizar(string $idAvaliador = null)
    {
        $arrPergunta = $this->input->post('pergunta');
        $alternativas = $this->input->post('alternativa');
        $valor = $this->input->post('valor');
        $arrRespostas = $this->input->post('resposta');
        $respostas = [];
        if (is_array($arrRespostas)) {
            foreach ($arrRespostas as $pergunta1 => $resposta1) {
                if (strlen($resposta1) > 0) {
                    $respostas[$pergunta1] = $resposta1;
                }
            }
        } elseif ($arrRespostas) {
            $respostas[$arrPergunta] = $arrRespostas;
        }

        $rowsPeso = $this->db
            ->select('id, peso')
            ->where_in('id', $alternativas)
            ->get('pesquisa_alternativas')
            ->result();

        $peso = [];
        foreach ($rowsPeso as $rowPeso) {
            $peso[$rowPeso->id] = $rowPeso->peso;
        }

        $dataEnvio = date('Y-m-d H:i:s');

        $this->db->trans_start();

        $this->db
            ->where('id_avaliador', $idAvaliador)
            ->delete('pesquisa_resultados');

        $data = [];
        if ($alternativas) {
            foreach ($alternativas as $pergunta => $idAlternativa) {
                $data[] = [
                    'id_avaliador' => $idAvaliador,
                    'id_pergunta' => $pergunta,
                    'id_alternativa' => $idAlternativa,
                    'valor' => ($valor[$pergunta] ?? null),
                    'resposta' => $peso[$idAlternativa],
                    'data_avaliacao' => $dataEnvio,
                ];
            }
        } elseif ($respostas) {
            foreach ($respostas as $pergunta => $resposta) {
                $data[] = [
                    'id_avaliador' => $idAvaliador,
                    'id_pergunta' => $pergunta,
                    'valor' => ($valor[$pergunta] ?? null),
                    'resposta' => $resposta,
                    'data_avaliacao' => $dataEnvio,
                ];
            }
        }

        $this->db->insert_batch('pesquisa_resultados', $data);

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_list_resposta(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $sql = "SELECT a.alternativa,
                       a.peso, 
                       a.id
                FROM pesquisa_alternativas a
                INNER JOIN pesquisa_modelos b ON
                           b.id = a.id_modelo
                WHERE a.id_modelo = '$id' AND
                      a.id_pergunta IS NULL 
                GROUP by a.id";

        $this->load->library('dataTables', ['limit' => [0, 6]]);
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->alternativa,
                $row->peso,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db
            ->where('id', $id)
            ->get('pesquisa_perguntas')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_resposta(string $id = null)
    {
        $sql = "SELECT a.id,
                       a.alternativa,
                       a.peso
                FROM pesquisa_alternativas a
                INNER JOIN pesquisa_modelos b ON
                           b.id = a.id_modelo
                WHERE b.id = '$id'
                LIMIT 0, 6";

        $data = $this->db->query($sql)->result();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = [
            'id_modelo' => $this->input->post('id_modelo'),
            'pergunta' => $this->input->post('pergunta'),
            'tipo_resposta' => 'N',
            'prefixo_resposta' => $this->input->post('prefixo_resposta'),
            'valor_min' => 1,
            'valor_max' => 5,
        ];

        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de pesquisa não foi encontrado']));
        }

        $this->db->trans_begin();

        $this->db->query($this->db->insert_string('pesquisa_perguntas', $data));

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }
        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = [
            'id_modelo' => $this->input->post('id_modelo'),
            'pergunta' => $this->input->post('pergunta'),
            'prefixo_resposta' => $this->input->post('prefixo_resposta'),
        ];

        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de pesquisa não foi encontrado']));
        }

        $this->db->trans_begin();

        $updateString = $this->db->update_string('pesquisa_perguntas', $data, ['id' => $this->input->post('id')]);
        $this->db->query($updateString);

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $this->db->trans_begin();

        $this->db->query('DELETE FROM pesquisa_perguntas WHERE id = ?', $id);

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_resposta()
    {
        $idModelo = $this->input->post('id_modelo');

        if (empty($idModelo)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de avaliação não foi encontrado']));
        }

        $idAlternativas = $this->input->post('id_alternativa');
        $alternativas = $this->input->post('alternativa');
        $peso = $this->input->post('peso');

        $this->db->trans_begin();

        foreach ($alternativas as $k => $alternativa) {
            $data = [
                'id_modelo' => $idModelo,
                'alternativa' => $alternativa,
                'peso' => $peso[$k],
            ];

            if ($alternativa) {
                if ($idAlternativas[$k]) {
                    $where = [
                        'id' => $idAlternativas[$k],
                        'id_modelo' => $idModelo,
                    ];

                    $updateString = $this->db->update_string('pesquisa_alternativas', $data, $where);

                    $this->db->query($updateString);
                } else {
                    $insertString = $this->db->insert_string('pesquisa_alternativas', $data);

                    $this->db->query($insertString);
                }
            } elseif ($idAlternativas[$k]) {
                $this->db->query("DELETE FROM pesquisa_alternativas WHERE id = $idAlternativas[$k]");
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function relatorio(string $id = null, ?bool $pdf = false)
    {
        $empresa = $this->db
            ->select('id, foto, foto_descricao')
            ->get_where('usuarios', ['id' => $this->session->userdata('empresa')])
            ->row();

        $data['foto'] = 'imagens/usuarios/' . $empresa->foto;
        $data['foto_descricao'] = 'imagens/usuarios/' . $empresa->foto_descricao;

        $sql = "SELECT c.nome, 
                       c.id AS id_teste,
                       d.id AS id_modelo, 
                       d.nome AS modelo,
                       DATE_FORMAT(c.data_inicio, '%d/%m/%Y') AS data_inicio, 
                       DATE_FORMAT(c.data_termino, '%d/%m/%Y') AS data_termino,
                       b.nome AS candidato, 
                       b.cargo, 
                       b.funcao
                FROM pesquisa_avaliadores a
                INNER JOIN usuarios b ON 
                           b.id = a.id_avaliador
                INNER JOIN pesquisa c ON
                           c.id = a.id_pesquisa
                INNER JOIN pesquisa_modelos d ON
                           d.id = c.id_modelo
                WHERE a.id = '$id'";

        $data['teste'] = $this->db->query($sql)->row();

        $perguntas = $this->db
            ->select('a.tipo_eneagrama, b.peso')
            ->join('pesquisa_resultados c', "c.id_pergunta = a.id AND c.id_avaliador = '$id'", 'left')
            ->join('pesquisa_alternativas b', 'b.id_modelo = a.id_modelo AND b.id = c.id_alternativa', 'left')
            ->where('a.id_modelo', $data['teste']->id_modelo)
            ->group_by('a.id')
            ->get('pesquisa_perguntas a')
            ->result();

        $eneagramas = [
            '1' => 0,
            '2' => 0,
            '3' => 0,
            '4' => 0,
            '5' => 0,
            '6' => 0,
            '7' => 0,
            '8' => 0,
            '9' => 0,
        ];

        foreach ($perguntas as $pergunta) {
            if (isset($eneagramas[$pergunta->tipo_eneagrama])) {
                $eneagramas[$pergunta->tipo_eneagrama] += $pergunta->peso;
            }
        }

        $data['eneagrama'] = $eneagramas;
        $data['eneagrama_max'] = max($eneagramas);
        $tipos = [
            '1' => 'Perfeccionista',
            '2' => 'Prestativo',
            '3' => 'Competitivo',
            '4' => 'Romântico',
            '5' => 'Observador',
            '6' => 'Questionador',
            '7' => 'Sonhador',
            '8' => 'Confrontador',
            '9' => 'Preservacionista',
        ];
        $data['tipos'] = array_intersect_key($tipos, array_filter($eneagramas));

        $notasMaximas = [];
        $notasMaximas2 = [];
        $notasMaximas3 = [];
        arsort($eneagramas);
        foreach ($eneagramas as $idComp => $eneagrama) {
            if ($eneagrama >= max($eneagramas)) {
                $notasMaximas[$idComp] = $eneagrama;
            } elseif ($eneagrama >= max(array_diff($eneagramas, $notasMaximas))) {
                $notasMaximas2[$idComp] = $eneagrama;
            } elseif ($eneagrama >= max(array_diff($eneagramas, $notasMaximas, $notasMaximas2))) {
                $notasMaximas3[$idComp] = $eneagrama;
            } else {
                break;
            }
        }

        $data['notas_maximas'] = array_keys($notasMaximas);
        $data['notas_maximas2'] = array_keys($notasMaximas2);
        $data['notas_maximas3'] = array_keys($notasMaximas3);
        $data['descritivos'] = array_intersect($data['notas_maximas'], array_keys(array_filter($eneagramas)));

        if ($pdf) {
            return $this->load->view('pesquisa_pdf_eneagrama', $data, true);
        }

        $this->load->view('pesquisa_relatorio_eneagrama', $data);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.recrutamento thead th { font-size: 14px; padding: 5px; text-align: center; font-weight: bold; } ';
        $stylesheet .= 'table.recrutamento thead tr, table.recrutamento tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.recrutamento tbody tr th { font-size: 13px; padding: 2px; } ';
        $stylesheet .= 'table.recrutamento tbody tr:nth-child(2) td { border-top: 1px solid #ddd; } ';
        $stylesheet .= 'table.recrutamento tbody td { font-size: 12px; padding: 5px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.recrutamento tbody td strong { font-weight: bold; } ';
        $stylesheet .= 'table.recrutamento { border-bottom: 5px solid #ddd; } ';

        $stylesheet .= 'table.resultado tr th, table.resultado tr td { font-size: 13px; padding: 5px; } ';
        $stylesheet .= 'table.resultado thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.resultado thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.resultado tbody tr td.success { background-color: #dff0d8; } ';
        $stylesheet .= 'table.resultado tbody tr td:nth-child(1) { vertical-align: top; word-wrap: break-word; width: 45%; } ';
        $stylesheet .= 'table.resultado tbody tr td:nth-child(2) { vertical-align: top; word-wrap: break-word;  width: 45%; word-break: break-all; } ';

        $this->m_pdf->pdf->setTopMargin(60);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio($this->uri->rsegment(3), true));

        $sql = "SELECT c.nome
                FROM pesquisa a
                INNER JOIN pesquisa_avaliadores b ON
                           b.id_pesquisa = a.id
                INNER JOIN usuarios c ON 
                           c.id = b.id_avaliador
                WHERE b.id = {$this->uri->rsegment(3)}";

        $row = $this->db->query($sql)->row();

        $this->m_pdf->pdf->Output("Eneagrama - $row->nome.pdf", 'D');
    }
}
