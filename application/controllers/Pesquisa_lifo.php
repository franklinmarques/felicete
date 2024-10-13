<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pesquisa_lifo extends MY_Controller
{
    public function index()
    {
        $data['id_usuario'] = $this->session->userdata('id');
        $data['id_empresa'] = $this->session->userdata('empresa');

        $this->load->view('pesquisa_lifo1', $data);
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
            case 'O':
                $data['tipo'] = 'de LIFO';
                break;
            default:
                $data['tipo'] = 'de clima';
        }
        $data['id_usuario'] = $this->session->userdata('id');
        $data['id_empresa'] = $this->session->userdata('empresa');

        $this->load->view('pesquisa_lifo1', $data);
    }

    //--------------------------------------------------------------------

    public function estilos()
    {
        $this->load->view('pesquisa_lifo_estilos');
    }

    //--------------------------------------------------------------------

    public function comportamentos(string $idEstilo = null)
    {
        $data = $this->db
            ->select('id AS idEstilo, nome', false)
            ->where('id', $idEstilo)
            ->get('pesquisa_lifo_estilos')
            ->row();
        if (empty($data)) {
            $data  = ['idEstilo' => null, 'nome' => null];
        }

        $this->load->view('pesquisa_lifo_comportamentos', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_estilos()
    {
        $rows = $this->db
            ->select('id, nome, indice_resposta')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('indice_resposta', 'asc')
            ->get('pesquisa_lifo_estilos')
            ->result();

        $data = [];
        foreach ($rows as $row) {
            $data[] = [
                $row->indice_resposta,
                $row->nome,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editEstilo(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteEstilo(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-primary" title="Gerenciar comportamentos" onclick="comportamentos(\'' . $row->id . '\')">Comportamentos</button>',
            ];
        }

        $output = [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => count($rows),
            'recordsFiltered' => count($rows),
            'data' => $data,
        ];
        //output to json format
        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_comportamentos()
    {
        $post = $this->input->post();

        $qb = $this->db
            ->select('id, nome')
            ->select("CASE situacao_comportamental WHEN 'N' THEN 'Normal' WHEN 'E' THEN 'Estresse/presão' END AS situacao_comportamental", false)
            ->where('id_estilo', $post['id_estilo']);
        if ($post['situacao_comportamental']) {
            $qb->where('situacao_comportamental', $post['situacao_comportamental']);
        }
        $sql = $qb
            ->get_compiled_select('pesquisa_lifo_comportamentos');

        $this->load->library('dataTables', ['search' => ['nome']]);
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->situacao_comportamental,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editComportamento(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteComportamento(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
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
                        WHEN 'O' THEN 'LIFO' 
                        ELSE '' END) AS tipo,
                       (CASE WHEN (NOW() BETWEEN a.data_inicio AND a.data_termino) AND COUNT(e.id_avaliador) = 0
                        THEN 'ok'  
                        WHEN NOW() < a.data_inicio
                        THEN 'espera' 
                        WHEN NOW() > a.data_termino
                        THEN 'expirada' 
                        WHEN COUNT(e.id_avaliador) > 0
                        THEN 'concluido' 
                        ELSE '' END) AS data_valida
                FROM pesquisa a
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo
                LEFT JOIN pesquisa_avaliadores c
                          ON c.id_pesquisa = a.id
                LEFT JOIN usuarios d
                          ON d.id = c.id_avaliador
                LEFT JOIN pesquisa_resultados e 
                          ON e.id_avaliador = c.id
                WHERE b.id_empresa = '$id'
                      AND ('$idUsuario' = c.id_avaliador OR CHAR_LENGTH('$idUsuario') = 0)
                      AND b.tipo = 'O'
                GROUP BY c.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            switch ($row->data_valida) {
                case 'ok':
                    $acao = '<a class="btn btn-sm btn-primary btn-block" href="pesquisa_lifo/teste/' . $row->id . '" target="_blank" title="Iniciar teste">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Iniciar teste</a>';
                    break;
                case 'executando':
                    $acao = '<a class="btn btn-sm btn-primary btn-block" href="pesquisa_lifo/teste/' . $row->id . '" target="_blank" title="Iniciar teste">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Finalizado</a>';
                    break;
                case 'espera':
                    $acao = '<a class="btn btn-sm btn-warning btn-block disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Data agendada&nbsp;</a>';
                    break;
                case 'expirada':
                    $acao = '<a class="btn btn-sm btn-danger btn-block disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Data expirada&nbsp;</a>';
                    break;
                case 'esgotado':
                    $acao = '<a class="btn btn-sm btn-danger btn-block disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Tempo esgotado&nbsp;</a>';
                    break;
                case 'concluido':
                    $acao = '<a class="btn btn-sm btn-primary btn-block disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Teste concluído&nbsp;</a>';
                    break;
                default:
                    $acao = '<a class="btn btn-sm btn-success btn-block disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Iniciar teste</a>';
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
                       e.data_avaliacao,
                       IF(a.data_acesso IS NOT NULL, IF(TIME_TO_SEC(TIMEDIFF(NOW(), a.data_acesso)) > 1800, '00:00:00', TIMEDIFF('00:30:00', TIMEDIFF(NOW(), a.data_acesso))), null) AS data_acesso,
                       a.data_finalizacao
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
        if ($data['teste']->data_finalizacao) {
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
                           e.peso AS resposta
                    FROM pesquisa_alternativas a
                    INNER JOIN pesquisa_perguntas b ON
                               b.id = a.id_pergunta
                    INNER JOIN pesquisa_modelos c ON
                               c.id = b.id_modelo
                    LEFT JOIN pesquisa_resultados d ON
                              d.id_alternativa = a.id AND
                              d.id_pergunta = b.id AND
                              d.id_avaliador = '{$data['teste']->id}'
                    LEFT JOIN pesquisa_alternativas e ON
                              e.id = d.id_alternativa
                    WHERE a.id_pergunta = '$pergunta->id'
                          AND a.id_modelo = '{$data['teste']->id_modelo}'";

            $rows = $this->db->query($sql)->result();

            $pergunta->alternativas = $rows;
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            redirect(site_url('home'));
        } else {
            $this->db->trans_commit();
        }

        $data['perguntas'] = $perguntas;

        $data['teste']->total = round($total, 2);
        if ($data['teste']->data_acesso) {
            $data['tempo_restante'] = $data['teste']->data_acesso;
        } else {
            $this->db
                ->set('data_acesso', date('Y-m-d H-i-s'))
                ->where('id', $id)
                ->update('pesquisa_avaliadores');

            $data['tempo_restante'] = '0:30:00';
        }

        $this->load->view('pesquisa_lifo_teste', $data);
    }

    //--------------------------------------------------------------------

    public function finalizar(string $idAvaliador = null)
    {
        $valores = $this->input->post('valor');
        $alternativas = array_keys($valores);

        $rows = $this->db
            ->select('id, id_pergunta')
            ->where_in('id', $alternativas)
            ->get('pesquisa_alternativas')
            ->result();

        $perguntas = array_column($rows, 'id_pergunta', 'id');

        $dataAvaliacao = date('Y-m-d H:i:s');

        $data = [];

        $this->db->trans_start();

        $this->db
            ->set('data_finalizacao', date('Y-m-d H-i-s'))
            ->where('id', $idAvaliador)
            ->update('pesquisa_avaliadores');

        $this->db
            ->where('id_avaliador', $idAvaliador)
            ->delete('pesquisa_resultados');

        foreach ($valores as $alternativa => $valor) {
            $data[] = [
                'id_avaliador' => $idAvaliador,
                'id_pergunta' => $perguntas[$alternativa],
                'id_alternativa' => $alternativa,
                'valor' => $valor,
                'resposta' => null,
                'data_avaliacao' => $dataAvaliacao,
            ];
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

        $this->load->library('dataTables', ['limit' => [0, 4]]);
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

    public function ajax_criar_estilo()
    {
        $data = $this->db
            ->select('IFNULL(MAX(indice_resposta), 0) + 1 AS indice_resposta', false)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('pesquisa_lifo_estilos')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_estilo()
    {
        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->get('pesquisa_lifo_estilos')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_comportamento()
    {
        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->get('pesquisa_lifo_comportamentos')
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
                LIMIT 0, 4";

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
            'valor_max' => 4,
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

    public function ajax_add_estilo()
    {
        $data = $this->input->post();

        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do estilo é obrigatório']));
        }
        if (empty($data['indice_resposta'])) {
            exit(json_encode(['erro' => 'O índice de resposta é obrigatório']));
        }

        $data['id_empresa'] = $this->session->userdata('empresa');

        $count = $this->db
            ->where('id_empresa', $data['id_empresa'])
            ->where('nome', $data['nome'])
            ->where('indice_resposta', $data['indice_resposta'])
            ->get('pesquisa_lifo_estilos')
            ->num_rows();

        if ($count > 0) {
            exit(json_encode(['erro' => 'O estilo já está cadastrado']));
        }

        $status = $this->db->insert('pesquisa_lifo_estilos', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_comportamento()
    {
        $data = $this->input->post();

        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do comportamento é obrigatório']));
        }
        if (empty($data['situacao_comportamental'])) {
            exit(json_encode(['erro' => 'A situação comportamental é obrigatória']));
        }

        $count = $this->db
            ->where('id_estilo', $data['id_estilo'])
            ->where('situacao_comportamental', $data['situacao_comportamental'])
            ->where('nome', $data['nome'])
            ->get('pesquisa_lifo_comportamentos')
            ->num_rows();

        if ($count > 0) {
            exit(json_encode(['erro' => 'O comportamento já está cadastrado']));
        }

        $status = $this->db->insert('pesquisa_lifo_comportamentos', $data);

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

    public function ajax_update_estilo()
    {
        $data = $this->input->post();

        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do estilo é obrigatório']));
        }
        if (empty($data['indice_resposta'])) {
            exit(json_encode(['erro' => 'O índice de resposta é obrigatório']));
        }

        if (strlen($data['estilo_personalidade_majoritario']) == 0) {
            $data['estilo_personalidade_majoritario'] = null;
        }
        if (strlen($data['estilo_personalidade_secundario']) == 0) {
            $data['estilo_personalidade_secundario'] = null;
        }
        $data['id_empresa'] = $this->session->userdata('empresa');
        $id = $data['id'];
        unset($data['id']);

        $count = $this->db
            ->where('id !=', $id)
            ->where('id_empresa', $data['id_empresa'])
            ->where('nome', $data['nome'])
            ->where('indice_resposta', $data['indice_resposta'])
            ->get('pesquisa_lifo_estilos')
            ->num_rows();

        if ($count > 0) {
            exit(json_encode(['erro' => 'O estilo já está cadastrado']));
        }

        $status = $this->db->update('pesquisa_lifo_estilos', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_comportamento()
    {
        $data = $this->input->post();

        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do comportamento é obrigatório']));
        }
        if (empty($data['situacao_comportamental'])) {
            exit(json_encode(['erro' => 'A situação comportamental é obrigatória']));
        }

        $id = $data['id'];
        unset($data['id']);

        $count = $this->db
            ->where('id !=', $id)
            ->where('id_estilo', $data['id_estilo'])
            ->where('situacao_comportamental', $data['situacao_comportamental'])
            ->where('nome', $data['nome'])
            ->get('pesquisa_lifo_comportamentos')
            ->num_rows();

        if ($count > 0) {
            exit(json_encode(['erro' => 'O comportamento já está cadastrado']));
        }

        $status = $this->db->update('pesquisa_lifo_comportamentos', $data, ['id' => $id]);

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

    public function ajax_delete_estilo()
    {
        $status = $this->db->delete('pesquisa_lifo_estilos', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_comportamento()
    {
        $status = $this->db->delete('pesquisa_lifo_comportamentos', ['id' => $this->input->post('id')]);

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

        $data['teste'] = $this->db
            ->select('a.id, d.nome AS modelo')
            ->select(["DATE_FORMAT(c.data_inicio, '%d/%m/%Y') AS data_inicio"], false)
            ->select(["DATE_FORMAT(c.data_termino, '%d/%m/%Y') AS data_termino"], false)
            ->select('b.nome AS candidato')
            ->select(["CONCAT_WS('/', b.cargo , b.funcao) AS cargo_funcao"], false)
            ->select('a.estilo_personalidade_majoritario')
            ->select('a.estilo_personalidade_secundario')
            ->join('usuarios b', 'b.id = a.id_avaliador')
            ->join('pesquisa c', 'c.id = a.id_pesquisa')
            ->join('pesquisa_modelos d', 'd.id = c.id_modelo')
            ->where('a.id', $id)
            ->get('pesquisa_avaliadores a')
            ->row();

        $sqlResultado = $this->db
            ->select('NULL', false)
            ->select(['SUM(IF(c.peso = 1, a.valor, 0)) AS sp_gv'], false)
            ->select(['SUM(IF(c.peso = 2, a.valor, 0)) AS ct_tk'], false)
            ->select(['SUM(IF(c.peso = 3, a.valor, 0)) AS cs_hd'], false)
            ->select(['SUM(IF(c.peso = 4, a.valor, 0)) AS ad_dl'], false)
            ->join('pesquisa_perguntas b', 'b.id = a.id_pergunta')
            ->join('pesquisa_alternativas c', 'c.id = a.id_alternativa')
            ->where('a.id_avaliador', $id)
            ->group_by('a.id_pergunta')
            ->order_by('a.id_pergunta', 'asc')
            ->get('pesquisa_resultados a')
            ->result_array();

        $resultadoMajoritario = [null, 'sp_gv' => null, 'ct_tk' => null, 'cs_hd' => null, 'ad_dl' => null];
        $resultadoSecundario = [null, 'sp_gv' => null, 'ct_tk' => null, 'cs_hd' => null, 'ad_dl' => null];
        foreach ($sqlResultado as $k => $row) {
            if (in_array($k, [0, 1, 2, 6, 7, 8, 12, 13, 14])) {
                $resultadoMajoritario['sp_gv'] += $row['sp_gv'];
                $resultadoMajoritario['ct_tk'] += $row['ct_tk'];
                $resultadoMajoritario['cs_hd'] += $row['cs_hd'];
                $resultadoMajoritario['ad_dl'] += $row['ad_dl'];
            } else {
                $resultadoSecundario['sp_gv'] += $row['sp_gv'];
                $resultadoSecundario['ct_tk'] += $row['ct_tk'];
                $resultadoSecundario['cs_hd'] += $row['cs_hd'];
                $resultadoSecundario['ad_dl'] += $row['ad_dl'];
            }
        }

        $indiceRespostaMajoritaria = array_search(max($resultadoMajoritario), array_values($resultadoMajoritario));
        $indiceRespostaSecundaria = array_search(max($resultadoSecundario), array_values($resultadoSecundario));

        $data['laudoPerfilPrimario'] = $this->db
            ->select("'" . array_search(max($resultadoMajoritario), $resultadoMajoritario) . "' AS tipo", false)
            ->select("'" . max($resultadoMajoritario) . "' AS nota", false)
            ->select('a.nome, a.estilo_personalidade_majoritario, a.estilo_personalidade_secundario')
            ->select(["GROUP_CONCAT(DISTINCT b.nome ORDER BY b.nome SEPARATOR ';<br>') AS comportamentos_normais"], false)
            ->select(["GROUP_CONCAT(DISTINCT c.nome ORDER BY c.nome SEPARATOR ';<br>') AS comportamentos_estresse"], false)
            ->join('pesquisa_lifo_comportamentos b', "b.id_estilo = a.id AND b.situacao_comportamental = 'N'", 'left')
            ->join('pesquisa_lifo_comportamentos c', "c.id_estilo = a.id AND c.situacao_comportamental = 'E'", 'left')
            ->where('a.id_empresa', $empresa->id)
            ->where('a.indice_resposta', $indiceRespostaMajoritaria)
            ->get('pesquisa_lifo_estilos a')
            ->row();

        $data['laudoPerfilSecundario'] = $this->db
            ->select("'" . array_search(max($resultadoSecundario), $resultadoSecundario) . "' AS tipo", false)
            ->select("'" . max($resultadoMajoritario) . "' AS nota", false)
            ->select('a.nome, a.estilo_personalidade_majoritario, a.estilo_personalidade_secundario')
            ->select(["GROUP_CONCAT(DISTINCT b.nome ORDER BY b.nome SEPARATOR ';<br>') AS comportamentos_normais"], false)
            ->select(["GROUP_CONCAT(DISTINCT c.nome ORDER BY c.nome SEPARATOR ';<br>') AS comportamentos_estresse"], false)
            ->join('pesquisa_lifo_comportamentos b', "b.id_estilo = a.id AND b.situacao_comportamental = 'N'", 'left')
            ->join('pesquisa_lifo_comportamentos c', "c.id_estilo = a.id AND c.situacao_comportamental = 'E'", 'left')
            ->where('a.id_empresa', $empresa->id)
            ->where('a.indice_resposta', $indiceRespostaSecundaria)
            ->get('pesquisa_lifo_estilos a')
            ->row();

        $resultado = array_combine([null, 1, 2, 3, 4], $sqlResultado[0] ?? [null, null, null, null, null]);

        $indiceResposta = array_search(max($resultado), $resultado);

        $data['laudoPerfil'] = $this->db
            ->select('a.nome, a.estilo_personalidade_majoritario, a.estilo_personalidade_secundario')
            ->select(["GROUP_CONCAT(DISTINCT b.nome ORDER BY b.nome SEPARATOR ';<br>') AS comportamentos_normais"], false)
            ->select(["GROUP_CONCAT(DISTINCT c.nome ORDER BY c.nome SEPARATOR ';<br>') AS comportamentos_estresse"], false)
            ->join('pesquisa_lifo_comportamentos b', "b.id_estilo = a.id AND b.situacao_comportamental = 'N'", 'left')
            ->join('pesquisa_lifo_comportamentos c', "c.id_estilo = a.id AND c.situacao_comportamental = 'E'", 'left')
            ->where('a.id_empresa', $empresa->id)
            ->where('a.indice_resposta', $indiceResposta)
            ->get('pesquisa_lifo_estilos a')
            ->row();

        if (!empty($data['teste']->estilo_personalidade_majoritario)) {
            $data['laudoPerfil']->estilo_personalidade_majoritario = $data['teste']->estilo_personalidade_majoritario;
            $data['laudoPerfilPrimario']->estilo_personalidade_majoritario = $data['teste']->estilo_personalidade_majoritario;
        }
        if (!empty($data['teste']->estilo_personalidade_secundario)) {
            $data['laudoPerfil']->estilo_personalidade_secundario = $data['teste']->estilo_personalidade_secundario;
            $data['laudoPerfilSecundario']->estilo_personalidade_secundario = $data['teste']->estilo_personalidade_secundario;
        }

        if ($pdf) {
            return $this->load->view('pesquisa_pdf_lifo', $data, true);
        }

        $this->load->view('pesquisa_relatorio_lifo', $data);
    }

    //--------------------------------------------------------------------

    public function save_perfil_comportamento(string $idAvaliador = null)
    {
        $estiloPersonalidadeMajoritario = $this->input->post('estilo_personalidade_majoritario');
        if (strlen($estiloPersonalidadeMajoritario) == 0) {
            $estiloPersonalidadeMajoritario = null;
        }
        $estiloPersonalidadeSecundario = $this->input->post('estilo_personalidade_secundario');
        if (strlen($estiloPersonalidadeSecundario) == 0) {
            $estiloPersonalidadeSecundario = null;
        }

        $status = $this->db
            ->set('estilo_personalidade_majoritario', $estiloPersonalidadeMajoritario)
            ->set('estilo_personalidade_secundario', $estiloPersonalidadeSecundario)
            ->where('id', $idAvaliador)
            ->update('pesquisa_avaliadores');

        if ($status !== true) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao salvar o laudo', 'redireciona' => 0, 'pagina' => '']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Laudo salvo com sucesso', 'redireciona' => 1, 'pagina' => site_url('pesquisa_lifo/relatorio/' . $idAvaliador)]);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.pesquisa thead th { font-size: 14px; padding: 5px; text-align: center; font-weight: bold; } ';
        $stylesheet .= 'table.pesquisa thead tr, table.recrutamento tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.pesquisa tbody tr th { font-size: 13px; padding: 2px; } ';
        $stylesheet .= 'table.pesquisa tbody tr:nth-child(2) td { border-top: 1px solid #ddd; } ';
        $stylesheet .= 'table.pesquisa tbody td { font-size: 12px; padding: 5px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.pesquisa tbody td strong { font-weight: bold; } ';
        $stylesheet .= 'table.pesquisa { border-bottom: 5px solid #ddd; } ';

        $stylesheet .= 'table.laudo tr th, table.resultado tr td { font-size: 14px !important; padding: 5px; } ';
        $stylesheet .= 'table.laudo thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.laudo thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.laudo tbody tr td.success { background-color: #dff0d8; } ';
        $stylesheet .= 'table.laudo tbody tr td:nth-child(1) { vertical-align: top; word-wrap: break-word; width: 45%; } ';
        $stylesheet .= 'table.laudo tbody tr td:nth-child(2) { vertical-align: top; word-wrap: break-word;  width: 45%; word-break: break-all; } ';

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

        $this->m_pdf->pdf->Output("LIFO - $row->nome.pdf", 'D');
    }
}
