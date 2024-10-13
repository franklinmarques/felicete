<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_presencial_testes extends MY_Controller
{
    public function matematica(string $id = null)
    {
        $this->iniciar('M', $id);
    }

    //--------------------------------------------------------------------

    public function raciocinio_logico(string $id = null)
    {
        $this->iniciar('R', $id);
    }

    //--------------------------------------------------------------------

    public function portugues(string $id = null)
    {
        $this->iniciar('P', $id);
    }

    //--------------------------------------------------------------------

    public function lideranca(string $id = null)
    {
        $this->iniciar('L', $id);
    }

    //--------------------------------------------------------------------

    public function personalidade_eneagrama(string $id = null)
    {
        $this->iniciar('C', $id);
    }

    //--------------------------------------------------------------------

    public function personalidade_jung(string $id = null)
    {
        $this->iniciar('J', $id);
    }

    //--------------------------------------------------------------------

    public function personalidade_lifo(string $id = null)
    {
        $this->iniciar('O', $id);
    }

    //--------------------------------------------------------------------

    public function digitacao(string $id = null)
    {
        $this->iniciar('D', $id);
    }

    //--------------------------------------------------------------------

    public function interpretacao(string $id = null)
    {
        $this->iniciar('I', $id);
    }

    //--------------------------------------------------------------------

    public function entrevista(string $id = null)
    {
        $this->iniciar('E', $id);
    }

    //--------------------------------------------------------------------

    public function preferencias(string $id = null)
    {
        $this->iniciar('F', $id);
    }

    //--------------------------------------------------------------------

    public function verificar_teste(string $id = null)
    {
        $sql = "SELECT (CASE WHEN (a.minutos_duracao is null or a.data_acesso is null)
                        THEN a.minutos_duracao 
                        ELSE a.minutos_duracao - TIMESTAMPDIFF(MINUTE, a.data_acesso, now())
                        END) AS tempo_duracao, 
                       DATE_FORMAT(a.data_termino, '%d/%m/%Y') AS data_termino, 
                       a.data_acesso,
                       b.tipo
                FROM requisicoes_pessoal_testes a
                INNER JOIN recrutamento_modelos b 
                           ON b.id = a.id_modelo
                WHERE a.id = '$id'";

        $result = $this->db->query($sql)->row();

        echo json_encode($result);
    }

    //--------------------------------------------------------------------

    private function iniciar(string $tipo, ?int $id): void
    {
        $empresa = $this->session->userdata('empresa');
        $candidato = $this->session->userdata('id');

        $sql = "SELECT f.id,
                       f.id_modelo,
                       f.data_inicio,
                       f.data_termino,
                       f.aleatorizacao,
                       (CASE WHEN f.data_envio is not null 
                        THEN DATE_FORMAT(f.data_envio, '%d/%m/%Y')
                        ELSE null END) AS data_envio,
                       g.tipo,
                       g.instrucoes,
                       (CASE WHEN f.data_acesso is null
                        THEN sec_to_time(f.minutos_duracao * 60 - 1) 
                        WHEN f.minutos_duracao > 0
                        THEN (CASE WHEN ((f.minutos_duracao * 60) - TIMESTAMPDIFF(SECOND, f.data_acesso, now()) - 1) > 0 
                              THEN sec_to_time((f.minutos_duracao * 60) - TIMESTAMPDIFF(SECOND, f.data_acesso, now()) - 1)
                              ELSE sec_to_time(0)
                              END)
                        ELSE NULL END) AS minutos_duracao,
                        CONCAT(a.numero, ' - ', c.nome, ': ', g.nome) AS titulo
                FROM requisicoes_pessoal a
                INNER JOIN usuarios b ON
                           b.id = a.id_empresa
                INNER JOIN empresa_cargos c ON
                           c.id = a.id_cargo
                INNER JOIN requisicoes_pessoal_candidatos d ON
                           d.id_requisicao = a.id
                INNER JOIN recrutamento_usuarios e ON
                           e.id = d.id_usuario
                INNER JOIN requisicoes_pessoal_testes f ON 
                           f.id_candidato = d.id
                INNER JOIN recrutamento_modelos g ON 
                           g.id = f.id_modelo
                LEFT JOIN requisicoes_pessoal_resultados h ON
                          h.id_teste = f.id
                WHERE e.id = '$candidato' AND 
                      b.id = '$empresa' AND 
                      f.id = '$id' AND 
                      g.tipo = '$tipo'";

        $data['teste'] = $this->db->query($sql)->row();

        if (empty($data['teste'])) {
            redirect(site_url('home'));
        }

        $this->db->trans_begin();

        $qb = $this->db
            ->select('id, pergunta, competencia, tipo_resposta')
            ->where('id_modelo', $data['teste']->id_modelo);
        if ($data['teste']->aleatorizacao === 'P' or $data['teste']->aleatorizacao === 'T') {
            $qb->order_by('rand()');
        } else {
            $qb->order_by('id', 'asc')
                ->order_by('competencia', 'asc');
        }
        $perguntas = $qb
            ->get('recrutamento_perguntas')
            ->result();

        $total = 0;

        foreach ($perguntas as $pergunta) {
            if (in_array($tipo, ['C']) == false) {
                $sql = "SELECT a.id,
                           a.alternativa,
                           a.peso,
                           d.peso AS resposta
                    FROM recrutamento_alternativas a
                    INNER JOIN recrutamento_perguntas b ON
                               b.id = a.id_pergunta
                    LEFT JOIN requisicoes_pessoal_resultados c ON
                              c.id_alternativa = a.id AND
                              c.id_teste = '{$data['teste']->id}'
                    LEFT JOIN recrutamento_alternativas d ON
                              d.id = c.id_alternativa
                    WHERE a.id_pergunta = '$pergunta->id'";
            } else {
                $sql = "SELECT a.id,
                           a.alternativa,
                           a.peso,
                           d.peso AS resposta
                    FROM recrutamento_alternativas a
                    INNER JOIN recrutamento_perguntas b ON
                               b.id_modelo = a.id_modelo
                    LEFT JOIN requisicoes_pessoal_resultados c ON
                              c.id_alternativa = a.id AND
                              c.id_teste = '{$data['teste']->id}'
                    LEFT JOIN recrutamento_alternativas d ON
                              d.id = c.id_alternativa
                    WHERE b.id = '$pergunta->id'";
            }
            if ($data['teste']->aleatorizacao === 'A' or $data['teste']->aleatorizacao === 'T') {
                $sql .= ' ORDER BY RAND()';
            }

            $rows = $this->db->query($sql)->result();

            if ($tipo == 'O') {
                $pergunta->alternativas = $rows;
            } else {
                $respostas = '';
                foreach ($rows as $row) {
                    $respostas .= '<li><label style="font-weight: normal">';
                    $respostas .= form_radio("alternativa[$pergunta->id]", $row->id, false);
                    $respostas .= ' ' . $row->alternativa . '</label></li>';
                }
                $pergunta->alternativas = $respostas;
            }
        }

        $setData = ['data_acesso' => date('Y-m-d H:i:s')];
        $where = "id = '{$data['teste']->id}' AND 
                  now() between (data_inicio AND data_termino) AND 
                  data_acesso IS NULL";

        $update = $this->db->update_string('requisicoes_pessoal_testes', $setData, $where);
        $this->db->query($update);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            redirect(site_url('home'));
        } else {
            $this->db->trans_commit();
        }

        if ($tipo == 'E') {
            $competencia = null;
            $k = -1;
            $data['competencias'] = [];
            foreach ($perguntas as $pergunta) {
                if ($pergunta->competencia != $competencia) {
                    $competencia = $pergunta->competencia;
                    $k++;
                }
                $data['competencias'][$k][] = $pergunta;
            }
        }
        $data['perguntas'] = $perguntas;

        $data['teste']->total = round($total, 2);
        $data['tempo_restante'] = $data['teste']->minutos_duracao;

        $this->load->view('recrutamento_presencial_exame', $data);
    }

    //--------------------------------------------------------------------

    public function texto_exemplo(string $id = null)
    {
        $sql = "SELECT a.pergunta, b.tipo 
                FROM recrutamento_perguntas a 
                INNER JOIN recrutamento_modelos b ON 
                           b.id = a.id_modelo 
                INNER JOIN requisicoes_pessoal_testes c ON 
                           c.id_modelo = b.id 
                WHERE c.id = '$id' AND 
                      (b.tipo = 'D' OR b.tipo = 'I')";

        $row = $this->db->query($sql)->row();

        $strTexto = $row ? nl2br($row->pergunta) : '';
        $arrTexto = explode('<br />', $strTexto);
        $baseUrl = base_url('assets/bootstrap/css/bootstrap.min.css');

        $html = "<!DOCTYPE html>
                <html lang='pt-br'>
                    <head> 
                        <link href=\"$baseUrl\" rel='stylesheet'>
                        <title></title>
                    </head>                     
                    <body oncontextmenu='return false' onselectstart='return false' ondragstart='return false'>
                        <div style='font-family: open-sans, sans-serif; text-align: justify;'>";
        foreach ($arrTexto as $texto) {
            $html .= empty(trim($texto)) ? '<br/>' : "<div style='text-indent: 23px;'>" . $texto . '</div>';
        }
        $html .= '</div>
                    </body>
                </html>';
        echo $html;
    }

    //--------------------------------------------------------------------

    public function index()
    {
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['candidato'] = $this->session->userdata('id');
        $data['candidato'] = '';
        $data['nome_candidato'] = '';

        $this->load->view('recrutamento', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $teste = null)
    {
        $tipo = '';

        switch ($teste) {
            case 'matematica':
                $tipo = 'M';
                break;
            case 'raciocinio-logico':
                $tipo = 'R';
                break;
            case 'portugues':
                $tipo = 'P';
                break;
            case 'lideranca':
                $tipo = 'L';
                break;
            case 'personalidade-eneagrama':
                $tipo = 'C';
                break;
            case 'personalidade-jung':
                $tipo = 'J';
                break;
            case 'personalidade-lifo':
                $tipo = 'O';
                break;
            case 'digitacao':
                $tipo = 'D';
                break;
            case 'interpretacao':
                $tipo = 'I';
                break;
            case 'entrevista':
                $tipo = 'E';
                break;
            case 'preferencias':
                $tipo = 'F';
                break;
        }

        $empresa = $this->session->userdata('empresa');
        $candidato = $this->session->userdata('id');

        $sql = "SELECT s.id, 
                       s.processo,
                       s.cargo,
                       s.teste,
                       s.data_inicio, 
                       s.data_termino, 
                       s.data_valida,
                       s.data_inicio_abrev, 
                       s.data_termino_abrev,
                       s.tipo
                FROM (SELECT f.id, 
                             a.nome AS processo, 
                             c.cargo, 
                             g.nome AS teste, 
                             DATE_FORMAT(f.data_inicio, '%d/%m/%Y') AS data_inicio, 
                             DATE_FORMAT(f.data_termino, '%d/%m/%Y') AS data_termino,
                             DATE_FORMAT(f.data_inicio, '%d/%m/%y') AS data_inicio_abrev, 
                             DATE_FORMAT(f.data_termino, '%d/%m/%y') AS data_termino_abrev,
                             (CASE WHEN (now() BETWEEN f.data_inicio AND f.data_termino) AND f.data_acesso is null AND f.data_envio is null
                              THEN 'ok' 
                              WHEN (now() BETWEEN f.data_inicio AND f.data_termino) AND (f.minutos_duracao * 60 > TIMESTAMPDIFF(SECOND, f.data_acesso, now())) AND f.data_envio is null
                              THEN 'executando'  
                              WHEN now() < f.data_inicio
                              THEN 'espera' 
                              WHEN now() > f.data_termino
                              THEN 'expirada' 
                              WHEN (f.minutos_duracao * 60 < TIMESTAMPDIFF(SECOND, f.data_acesso, now()))
                              THEN 'esgotado' 
                              WHEN f.data_envio is not null
                              THEN 'concluido' 
                              ELSE '' END) AS data_valida,
                              '1' as tipo
                      FROM recrutamento a
                      INNER JOIN usuarios b ON
                                 b.id = a.id_empresa
                      INNER JOIN recrutamento_cargos c ON
                                 c.id_recrutamento = a.id
                      INNER JOIN recrutamento_candidatos d ON
                                 d.id_cargo = c.id
                      INNER JOIN recrutamento_usuarios e ON
                                 e.id = d.id_usuario
                      INNER JOIN recrutamento_testes f ON 
                                f.id_candidato = d.id
                      INNER JOIN recrutamento_modelos g ON
                                g.id = f.id_modelo
                      WHERE e.id = '$candidato' AND 
                            b.id = '$empresa' AND 
                            (g.tipo = '$tipo' OR CHAR_LENGTH('$tipo') = 0)
                            
                      UNION
                      
                      SELECT f.id, 
                             a.numero AS processo, 
                             c.nome AS cargo, 
                             g.nome AS teste, 
                             DATE_FORMAT(f.data_inicio, '%d/%m/%Y') AS data_inicio, 
                             DATE_FORMAT(f.data_termino, '%d/%m/%Y') AS data_termino,
                             DATE_FORMAT(f.data_inicio, '%d/%m/%y') AS data_inicio_abrev, 
                             DATE_FORMAT(f.data_termino, '%d/%m/%y') AS data_termino_abrev,
                             (CASE WHEN (now() BETWEEN f.data_inicio AND f.data_termino) AND f.data_acesso is null AND f.data_envio is null
                              THEN 'ok' 
                              WHEN (now() BETWEEN f.data_inicio AND f.data_termino) AND (f.minutos_duracao * 60 > TIMESTAMPDIFF(SECOND, f.data_acesso, now())) AND f.data_envio is null
                              THEN 'executando'  
                              WHEN now() < f.data_inicio
                              THEN 'espera' 
                              WHEN now() > f.data_termino
                              THEN 'expirada' 
                              WHEN (f.minutos_duracao * 60 < TIMESTAMPDIFF(SECOND, f.data_acesso, now()))
                              THEN 'esgotado' 
                              WHEN f.data_envio is not null
                              THEN 'concluido' 
                              ELSE '' END) AS data_valida,
                              '2' as tipo
                      FROM requisicoes_pessoal a
                      INNER JOIN usuarios b ON
                                 b.id = a.id_empresa
                      INNER JOIN empresa_cargos c ON
                                 c.id = a.id_cargo
                      INNER JOIN requisicoes_pessoal_candidatos d ON
                                 d.id_requisicao = a.id
                      INNER JOIN recrutamento_usuarios e ON
                                 e.id = d.id_usuario
                      INNER JOIN requisicoes_pessoal_testes f ON 
                                f.id_candidato = d.id
                      INNER JOIN recrutamento_modelos g ON
                                g.id = f.id_modelo
                      WHERE e.id = '$candidato' AND 
                            b.id = '$empresa' AND 
                            (g.tipo = '$tipo' OR CHAR_LENGTH('$tipo') = 0)) s";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $isMobile = $this->agent->is_mobile();

        $data = [];
        foreach ($output->data as $row) {
            switch ($row->data_valida) {
                case 'ok':
                    if ($row->tipo === '2') {
                        $acao = '<button class="btn btn-sm btn-success btn-block" title="Iniciar teste" onclick="verificarTeste2(\'' . $row->id . '\')">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Realizar teste</button>';
                    } else {
                        $acao = '<button class="btn btn-sm btn-success btn-block" title="Iniciar teste" onclick="verificarTeste(\'' . $row->id . '\')">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Realizar teste</button>';
                    }
                    break;
                case 'executando':
                    if ($row->tipo === '2') {
                        $acao = '<button class="btn btn-sm btn-success btn-block" title="Iniciar teste" onclick="verificarTeste2(\'' . $row->id . '\')">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Finalizado</button>';
                    } else {
                        $acao = '<button class="btn btn-sm btn-success btn-block" title="Iniciar teste" onclick="verificarTeste(\'' . $row->id . '\')">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Finalizado</button>';
                    }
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
                    $acao = '<a class="btn btn-sm btn-success btn-block disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Iniciar</a>';
            }

            if ($isMobile) {
                $dataInicio = $row->data_inicio_abrev;
                $dataTermino = $row->data_termino_abrev;
            } else {
                $dataInicio = $row->data_inicio;
                $dataTermino = $row->data_termino;
            }

            $data[] = [
                $acao,
                $row->processo,
                $row->cargo,
                $row->teste,
                $dataInicio,
                $dataTermino,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function finalizar(string $idTeste = null)
    {
        $row = $this->db
            ->where('id', $this->session->userdata('id'))
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('recrutamento_usuarios')
            ->row();

        if (!($row && in_array($this->session->userdata('tipo'), ['candidato', 'candidato_externo']))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Acesso negado!']));
        }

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
            ->get('recrutamento_alternativas')
            ->result();

        $peso = [];
        foreach ($rowsPeso as $rowPeso) {
            $peso[$rowPeso->id] = $rowPeso->peso;
        }
        $dataEnvio = date('Y-m-d H:i:s');

        $this->db->trans_start();

        $this->db
            ->where('id_teste', $idTeste)
            ->delete('requisicoes_pessoal_resultados');

        $data = [];

        if ($alternativas) {
            foreach ($alternativas as $pergunta => $idAlternativa) {
                $pesoMax = $this->db
                    ->select_max('peso')
                    ->where('id_pergunta', $pergunta)
                    ->get('recrutamento_alternativas')
                    ->row();

                $nota = $this->db
                    ->select('peso')
                    ->where('id', $idAlternativa)
                    ->get('recrutamento_alternativas')
                    ->row();

                $data[$pergunta] = [
                    'id_teste' => $idTeste,
                    'id_pergunta' => $pergunta,
                    'peso_max' => $pesoMax->peso ?? null,
                    'id_alternativa' => $idAlternativa,
                    'valor' => ($valor[$pergunta] ?? null),
                    'resposta' => $peso[$idAlternativa],
                    'nota' => $nota->peso ?? null,
                    'data_avaliacao' => $dataEnvio,
                ];
            }
        }
        if ($respostas) {
            foreach ($respostas as $pergunta => $resposta) {
                $nota = $this->db
                    ->select('a.pergunta, b.tipo')
                    ->join('recrutamento_modelos b', 'b.id = a.id_modelo')
                    ->where('a.id', $pergunta)
                    ->get('recrutamento_perguntas a')
                    ->row();

                if ($nota->tipo == 'D') {
                    similar_text($nota->pergunta, $resposta, $percent);
                    $percent = $resposta !== null ? number_format($percent, 1, ',', '') : null;
                } else {
                    $percent = null;
                }

                $data[$pergunta] = [
                    'id_teste' => $idTeste,
                    'id_pergunta' => $pergunta,
                    'peso_max' => 100,
                    'id_alternativa' => null,
                    'valor' => ($valor[$pergunta] ?? null),
                    'resposta' => $resposta,
                    'nota' => $percent,
                    'data_avaliacao' => $dataEnvio,
                ];
            }
        }

        if (count($data)) {
            ksort($data);
            $data = array_values($data);
            $this->db->insert_batch('requisicoes_pessoal_resultados', $data);
        }

        if ($this->db->trans_status() !== false) {
            $this->db->update('requisicoes_pessoal_testes', ['data_envio' => $dataEnvio], ['id' => $idTeste]);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function finalizar_lifo(string $idTeste = null)
    {
        $valores = $this->input->post('valor');
        $alternativas = array_keys($valores);

        $rows = $this->db
            ->select('id, id_pergunta')
            ->where_in('id', $alternativas)
            ->get('recrutamento_alternativas')
            ->result();

        $perguntas = array_column($rows, 'id_pergunta', 'id');

        $dataAvaliacao = date('Y-m-d H:i:s');
        $data = [];

        $this->db->trans_start();

        $this->db
            ->where('id_teste', $idTeste)
            ->delete('requisicoes_pessoal_resultados');

        foreach ($valores as $alternativa => $valor) {
            $data[] = [
                'id_teste' => $idTeste,
                'id_pergunta' => $perguntas[$alternativa],
                'peso_max' => 4,
                'id_alternativa' => $alternativa,
                'valor' => $valor,
                'data_avaliacao' => $dataAvaliacao,
            ];
        }

        $this->db->insert_batch('requisicoes_pessoal_resultados', $data);

        if ($this->db->trans_status() !== false) {
            $this->db->update('requisicoes_pessoal_testes', ['data_envio' => $dataAvaliacao], ['id' => $idTeste]);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function avaliar()
    {
        $idTeste = $this->input->post('id_teste');
        $post = $this->input->post('nota');

        $rows = $this->db
            ->select('d.id, c.id AS id_pergunta')
            ->join('recrutamento_modelos b', 'b.id = a.id_modelo')
            ->join('recrutamento_perguntas c', 'b.id = c.id_modelo')
            ->join('requisicoes_pessoal_resultados d', 'a.id = d.id_teste AND d.id_pergunta = c.id', 'left')
            ->where('a.id', $idTeste)
            ->where_in('c.id', array_keys($post))
            ->get('requisicoes_pessoal_testes a')
            ->result();

        $resultados = [];
        foreach ($rows as $row) {
            $resultados[$row->id_pergunta] = $row->id;
        }

        $data = $data2 = $arrNota = [];

        $this->db->trans_start();

        foreach ($post as $idPergunta => $nota) {
            if ($resultados[$idPergunta]) {
                $data[] = [
                    'id' => $resultados[$idPergunta],
                    'nota' => (strlen($nota) > 0 ? $nota : null),
                    'data_avaliacao' => date('Y-m-d H:i:s'),
                ];
            } else {
                $data2[] = [
                    'id_teste' => $idTeste,
                    'id_pergunta' => $idPergunta,
                    'nota' => (strlen($nota) > 0 ? $nota : null),
                    'data_avaliacao' => date('Y-m-d H:i:s'),
                ];
            }

            $arrNota[] = $nota;
        }

        if ($data) {
            $this->db->update_batch('requisicoes_pessoal_resultados', $data, 'id');
        }
        if ($data2) {
            $this->db->insert_batch('requisicoes_pessoal_resultados', $data2);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao atualizar nota.']));
        }

        $total = number_format(array_sum($arrNota) / max(count($arrNota), 1), 1, ',', '');
        echo json_encode(['total' => $total]);
    }
}
