<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pesquisa_jung extends MY_Controller
{
    public function index()
    {
        $data['id_usuario'] = $this->session->userdata('id');
        $data['id_empresa'] = $this->session->userdata('empresa');

        $this->load->view('pesquisa_jung2', $data);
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

        if ($pesquisa->exclusao_bloqueada) {
            redirect(site_url('pesquisa_modelos'));
            exit;
        }

        $data['id_modelo'] = $pesquisa->id;
        $data['modelo'] = $pesquisa->nome;
        $data['id_usuario'] = $this->session->userdata('id');
        $data['id_empresa'] = $this->session->userdata('empresa');

        $this->load->view('pesquisa_jung', $data);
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
                       (CASE b.tipo 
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
                      AND b.tipo = 'Q'
                GROUP BY c.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            switch ($row->data_valida) {
                case 'ok':
                    $acao = '<a class="btn btn-sm btn-primary btn-block" href="pesquisa_jung/teste/' . $row->id . '" target="_blank" title="Iniciar teste">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Iniciar teste</a>';
                    break;
                case 'executando':
                    $acao = '<a class="btn btn-sm btn-primary btn-block" href="pesquisa_jung/teste/' . $row->id . '" target="_blank" title="Iniciar teste">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Finalizado</a>';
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
                    $acao = '<a class="btn btn-sm btn-success btn-block disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Teste concluído&nbsp;</a>';
                    break;
                default:
                    $acao = '<a class="btn btn-sm btn-primary btn-block disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Iniciar teste</a>';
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

    public function ajax_list2(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $sql = "SELECT b.pergunta,
                       c.alternativa,
                       c.peso,
                       b.id,
                       NULL AS escala
                FROM pesquisa_modelos a
                INNER JOIN pesquisa_perguntas b ON
                           b.id_modelo = a.id
                INNER JOIN pesquisa_alternativas c ON
                           c.id_pergunta = b.id
                WHERE a.id = '$id' 
                ORDER BY b.id, 
                         c.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->pergunta,
                $row->alternativa,
                $row->peso,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editPergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deletePergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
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

        $sql = "SELECT a.id,
                       a.alternativa,
                       a.peso
                FROM pesquisa_alternativas a
                INNER JOIN pesquisa_perguntas b ON
                           b.id = a.id_pergunta AND
                           b.id_modelo = a.id_modelo
                WHERE a.id_pergunta = '$data->id'";

        $data->alternativas = $this->db->query($sql)->result();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_estilo()
    {
        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->get('pesquisa_jung_estilos')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_caracteristica()
    {
        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->get('pesquisa_jung_caracteristicas')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = [
            'id_modelo' => $this->input->post('id_modelo'),
            'pergunta' => $this->input->post('pergunta'),
            'tipo_resposta' => 'U',
        ];
        if (empty($data['id_modelo'])) {
            exit(json_encode(['erro' => 'O modelo de pesquisa não foi encontrado']));
        }

        $this->db->trans_begin();

        $this->db->query($this->db->insert_string('pesquisa_perguntas', $data));

        $idModelo = $data['id_modelo'];
        $idPergunta = $this->db->insert_id();
        $alternativas = array_filter($this->input->post('alternativa'));
        $peso = $this->input->post('peso');

        foreach ($alternativas as $k => $alternativa) {
            $data = [
                'id_modelo' => $idModelo,
                'id_pergunta' => $idPergunta,
                'alternativa' => $alternativa,
                'peso' => $peso[$k],
            ];

            $this->db->query($this->db->insert_string('pesquisa_alternativas', $data));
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

    public function ajax_add_estilo()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do estilo é obrigatório']));
        }
        if (!empty($data['perfil_preponderante']) == false) {
            exit(json_encode(['erro' => 'O campo Perfil preponderante é obrigatório']));
        }
        if (!empty($data['atitude_primaria']) == false) {
            exit(json_encode(['erro' => 'O campo Atitude primária é obrigatório']));
        }
        if (!empty($data['atitude_secundaria']) == false) {
            exit(json_encode(['erro' => 'O campo Atitude secundária é obrigatório']));
        }
        if (strlen($data['laudo_comportamental_padrao']) == 0) {
            $data['laudo_comportamental_padrao'] = null;
        }
        $data['id_empresa'] = $this->session->userdata('empresa');

        $status = $this->db->insert('pesquisa_jung_estilos', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_caracteristica()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome da característica comportamental é obrigatório']));
        }
        if (empty($data['tipo_comportamental'])) {
            exit(json_encode(['erro' => 'O tipo comportamental é obrigatório']));
        }

        $count = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('tipo_comportamental', $data['tipo_comportamental'])
            ->where('nome', $data['nome'])
            ->get('pesquisa_jung_caracteristicas')
            ->num_rows();

        if ($count > 0) {
            exit(json_encode(['erro' => 'A característica comportamental já está cadastrada']));
        }

        $status = $this->db->insert('pesquisa_jung_caracteristicas', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = [
            'id_modelo' => $this->input->post('id_modelo'),
            'pergunta' => $this->input->post('pergunta'),
            'tipo_resposta' => 'U',
        ];
        if (empty($data['id_modelo'])) {
            exit(json_encode(['erro' => 'O modelo de pesquisa não foi encontrado']));
        }

        $this->db->trans_begin();

        $updateString = $this->db->update_string('pesquisa_perguntas', $data, ['id' => $this->input->post('id')]);
        $this->db->query($updateString);

        $idModelo = $data['id_modelo'];
        $idPergunta = $this->input->post('id');
        $idAlternativa = $this->input->post('id_alternativa');
        $alternativas = $this->input->post('alternativa');
        $peso = $this->input->post('peso');

        foreach ($alternativas as $k => $alternativa) {
            $data = [
                'id_modelo' => $idModelo,
                'id_pergunta' => $idPergunta,
                'alternativa' => $alternativa,
                'peso' => $peso[$k],
            ];
            if ($alternativa) {
                if ($idAlternativa[$k]) {
                    $updateString = $this->db->update_string('pesquisa_alternativas', $data, ['id' => $idAlternativa[$k]]);
                    $this->db->query($updateString);
                } else {
                    $insertString = $this->db->insert_string('pesquisa_alternativas', $data);
                    $this->db->query($insertString);
                }
            } elseif ($idAlternativa[$k]) {
                $this->db->query("DELETE FROM pesquisa_alternativas WHERE id = $idAlternativa[$k]");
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

    public function ajax_update_estilo()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do estilo é obrigatório']));
        }
        if (!empty($data['perfil_preponderante']) == false) {
            exit(json_encode(['erro' => 'O campo Perfil preponderante é obrigatório']));
        }
        if (!empty($data['atitude_primaria']) == false) {
            exit(json_encode(['erro' => 'O campo Atitude primária é obrigatório']));
        }
        if (!empty($data['atitude_secundaria']) == false) {
            exit(json_encode(['erro' => 'O campo Atitude secundária é obrigatório']));
        }

        if (strlen($data['laudo_comportamental_padrao']) == 0) {
            $data['laudo_comportamental_padrao'] = null;
        }
        $data['id_empresa'] = $this->session->userdata('empresa');
        $id = $data['id'];
        unset($data['id']);

        $status = $this->db->update('pesquisa_jung_estilos', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_caracteristica()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome da característica comportamental é obrigatória']));
        }
        if (empty($data['tipo_comportamental'])) {
            exit(json_encode(['erro' => 'O tipo comportamental é obrigatório']));
        }
        $id = $data['id'];
        unset($data['id']);

        $count = $this->db
            ->where('id !=', $id)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('tipo_comportamental', $data['tipo_comportamental'])
            ->where('nome', $data['nome'])
            ->get('pesquisa_jung_caracteristicas')
            ->num_rows();

        if ($count > 0) {
            exit(json_encode(['erro' => 'A característica comportamental já está cadastrada']));
        }

        $status = $this->db->update('pesquisa_jung_caracteristicas', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $sql = 'DELETE a FROM pesquisa_alternativas a
                INNER JOIN pesquisa_perguntas b ON
                           b.id = a.id_pergunta AND
                           b.id_modelo = a.id_modelo
                WHERE a.id_pergunta = ?';

        $this->db->trans_begin();

        $this->db->query($sql, $id);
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
        $status = $this->db->delete('pesquisa_jung_estilos', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_caracteristica()
    {
        $status = $this->db->delete('pesquisa_jung_caracteristicas', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function estilos()
    {
        $this->load->view('pesquisa_jung_estilos');
    }

    //--------------------------------------------------------------------

    public function caracteristicas()
    {
        $data['idEmpresa'] = $this->session->userdata('empresa');

        $this->load->view('pesquisa_jung_caracteristicas', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_estilos()
    {
        $rows = $this->db
            ->select('id, nome')
            ->select("(CASE perfil_preponderante WHEN 'X' THEN 'Introvertido' WHEN 'Y' THEN 'Extrovertido' END) AS perfil_preponderante")
            ->select("(CASE atitude_primaria WHEN 'I' THEN 'Intuitivo' WHEN 'S' THEN 'Sensitivo' WHEN 'R' THEN 'Racional' WHEN 'E' THEN 'Emocional' END) AS atitude_primaria")
            ->select("(CASE atitude_secundaria WHEN 'I' THEN 'Intuitivo' WHEN 'S' THEN 'Sensitivo' WHEN 'R' THEN 'Racional' WHEN 'E' THEN 'Emocional' END) AS atitude_secundaria")
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('pesquisa_jung_estilos')
            ->result();

        $data = [];
        foreach ($rows as $row) {
            $data[] = [
                $row->nome,
                $row->perfil_preponderante,
                $row->atitude_primaria,
                $row->atitude_secundaria,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editEstilo(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteEstilo(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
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

    public function ajax_caracteristicas()
    {
        $post = $this->input->post();

        $qb = $this->db
            ->select('nome')
            ->select("CASE tipo_comportamental WHEN 'X' THEN 'Introvertido' WHEN 'Y' THEN 'Extrovertido' WHEN 'I' THEN 'Intuitivo' WHEN 'S' THEN 'Sensitivo' WHEN 'R' THEN 'Racional' WHEN 'E' THEN 'Emocional' END AS tipo_comportamental", false)
            ->select('id')
            ->where('id_empresa', $post['id_empresa']);
        if ($post['tipo_comportamental']) {
            $qb->where('tipo_comportamental', $post['tipo_comportamental']);
        }
        $sql = $qb
            ->get_compiled_select('pesquisa_jung_caracteristicas');

        $this->load->library('dataTables', ['search' => ['nome']]);
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->tipo_comportamental,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editCaracteristica(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteCaracteristica(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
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

        $sql = "SELECT a.id, 
                       'Personalidade - Tipologia de JUNG' AS modelo,
                       DATE_FORMAT(c.data_inicio, '%d/%m/%Y') AS data_inicio, 
                       DATE_FORMAT(c.data_termino, '%d/%m/%Y') AS data_termino,
                       b.nome AS candidato, 
                       CONCAT_WS('/', b.cargo , b.funcao) AS cargo_funcao,
                       a.laudo_comportamental_padrao,
                       d.id AS id_modelo
                FROM pesquisa_avaliadores a
                INNER JOIN usuarios b ON 
                           b.id = a.id_avaliador
                INNER JOIN pesquisa c ON
                           c.id = a.id_pesquisa
                INNER JOIN pesquisa_modelos d ON
                           d.id = c.id_modelo
                WHERE a.id = '$id'";

        $data['teste'] = $this->db->query($sql)->row();

        $sql2 = "SELECT SUM(IF(s.tipo = 'X', 1, 0)) AS X,
                        SUM(IF(s.tipo = 'Y', 1, 0)) AS Y,
                        SUM(IF(s.tipo = 'I', 1, 0)) AS I,
                        SUM(IF(s.tipo = 'S', 1, 0)) AS S,
                        SUM(IF(s.tipo = 'R', 1, 0)) AS R,
                        SUM(IF(s.tipo = 'E', 1, 0)) AS E
                 FROM (SELECT CASE WHEN (b.rownum % 3) = 1 and c.rownum = 1 THEN 'X'
                                   WHEN (b.rownum % 3) = 1 and c.rownum = 2 THEN 'Y'
                                   WHEN (b.rownum % 3) = 2 and c.rownum = 1 THEN 'I'
                                   WHEN (b.rownum % 3) = 2 and c.rownum = 2 THEN 'S'
                                   WHEN (b.rownum % 3) = 0 and c.rownum = 1 THEN 'R'
                                   WHEN (b.rownum % 3) = 0 and c.rownum = 2 THEN 'E'
                                   END AS tipo
                       FROM pesquisa_resultados a
                       INNER JOIN (SELECT @rownum:= IF(@id_pergunta = b2.id, @rownum, @rownum + 1) as rownum,
                                          @id_pergunta:= b2.id, b2.*
                                   FROM pesquisa_perguntas b2,
                                   (SELECT @rownum:= 0, @id_pergunta:= 0) x
                                   WHERE b2.id_modelo = '{$data['teste']->id_modelo}') b ON 
                                  b.id = a.id_pergunta
                       INNER JOIN (SELECT @rownum2:= IF(@id_pergunta2 = c2.id_pergunta, @rownum2 + 1, 1) as rownum,
                                          @id_pergunta2:= c2.id_pergunta, c2.*
                                   FROM pesquisa_alternativas c2,
                                   (SELECT @rownum2:= 0, @id_pergunta2:= 0) y
                                   WHERE c2.id_modelo = '{$data['teste']->id_modelo}') c ON 
                                  c.id = a.id_alternativa
                       WHERE a.id_avaliador = '$id') s";

        $estilo = $this->db->query($sql2)->row_array();

        $data['totalTipos'] = $estilo;
        $interacao = array_intersect_key($estilo, array_flip(['X', 'Y']));
        $percepcao = array_intersect_key($estilo, array_flip(['I', 'S']));
        $decisao = array_intersect_key($estilo, array_flip(['R', 'E']));

        $perfilPreponderante = array_search(max($interacao), $interacao);
        $maxPercepcao = array_search(max($percepcao), $percepcao);
        $maxDecisao = array_search(max($decisao), $decisao);

        if ($decisao[$maxDecisao] < $percepcao[$maxPercepcao]) {
            $atitudePrimaria = $maxPercepcao;
            $atitudeSecundaria = $maxDecisao;
        } else {
            $atitudePrimaria = $maxDecisao;
            $atitudeSecundaria = $maxPercepcao;
        }

        $data['laudoPerfil'] = $this->db
            ->select('a.nome, a.laudo_comportamental_padrao')
            ->select(["GROUP_CONCAT(DISTINCT b.nome ORDER BY b.nome SEPARATOR ';<br>') AS perfil_preponderante"], false)
            ->select(["GROUP_CONCAT(DISTINCT c.nome ORDER BY c.nome SEPARATOR ';<br>') AS atitude_primaria"], false)
            ->select(["GROUP_CONCAT(DISTINCT d.nome ORDER BY d.nome SEPARATOR ';<br>') AS atitude_secundaria"], false)
            ->join('pesquisa_jung_caracteristicas b', 'b.tipo_comportamental = a.perfil_preponderante', 'left')
            ->join('pesquisa_jung_caracteristicas c', 'c.tipo_comportamental = a.atitude_primaria', 'left')
            ->join('pesquisa_jung_caracteristicas d', 'd.tipo_comportamental = a.atitude_secundaria', 'left')
            ->where('a.id_empresa', $empresa->id)
            ->where('a.perfil_preponderante', $perfilPreponderante)
            ->where('a.atitude_primaria', $atitudePrimaria)
            ->where('a.atitude_secundaria', $atitudeSecundaria)
            ->get('pesquisa_jung_estilos a')
            ->row();

        if (!empty($data['teste']->laudo_comportamental_padrao)) {
            $data['laudoPerfil']->laudo_comportamental_padrao = $data['teste']->laudo_comportamental_padrao;
        }

        if ($pdf) {
            return $this->load->view('pesquisa_pdf_jung', $data, true);
        }

        $this->load->view('pesquisa_relatorio_jung', $data);
    }

    //--------------------------------------------------------------------

    public function save_perfil_comportamento(string $idAvaliador = null)
    {
        $laudoComportamentalPadrao = $this->input->post('laudo_comportamental_padrao');
        if (strlen($laudoComportamentalPadrao) == 0) {
            $laudoComportamentalPadrao = null;
        }

        $status = $this->db
            ->set('laudo_comportamental_padrao', $laudoComportamentalPadrao)
            ->where('id', $idAvaliador)
            ->update('pesquisa_avaliadores');

        if ($status !== true) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao salvar o laudo', 'redireciona' => 0, 'pagina' => '']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Laudo salvo com sucesso', 'redireciona' => 1, 'pagina' => site_url('pesquisa_lifo/relatorio/' . $idAvaliador)]);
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
                       IF(a.data_acesso IS NOT NULL, IF(TIME_TO_SEC(TIMEDIFF(NOW(), a.data_acesso)) > 5400, '00:00:00', TIMEDIFF('01:30:00', TIMEDIFF(NOW(), a.data_acesso))), null) AS data_acesso,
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

            $data['tempo_restante'] = '01:30:00';
        }

        $this->load->view('pesquisa_jung_teste', $data);
    }

    //--------------------------------------------------------------------

    public function finalizar(string $idAvaliador = null)
    {
        $respostas = $this->input->post('resposta');

        $rows = $this->db
            ->select('id, peso')
            ->where_in('id', array_values($respostas))
            ->get('pesquisa_alternativas')
            ->result();

        $pesos = array_column($rows, 'peso', 'id');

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

        foreach ($respostas as $idPergunta => $idAlternativa) {
            $data[] = [
                'id_avaliador' => $idAvaliador,
                'id_pergunta' => $idPergunta,
                'id_alternativa' => $idAlternativa,
                'valor' => $pesos[$idAlternativa],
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

        $this->m_pdf->pdf->Output("JUNG - $row->nome.pdf", 'D');
    }
}
