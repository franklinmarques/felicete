<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Atividades extends MY_Controller
{
    public function index()
    {
        $avaliadores = $this->db
            ->select('nome, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('status', 1)
            ->order_by('nome', 'ASC')
            ->get('usuarios')
            ->result();

        $data['id_usuario'] = array_column($avaliadores, 'nome', 'id');

        $sql = "SELECT a.prioridade, 
                       a.status, 
                       a.id_usuario, 
                       a.data_cadastro, 
                       a.data_lembrete, 
                       a.data_limite, 
                       a.cliente_solicitante,
                       1 AS nivel
                FROM atividades a 
                WHERE a.id_usuario = {$this->session->userdata('empresa')} 
                UNION
                SELECT b.prioridade, 
                       b.status, 
                       b.id_usuario, 
                       b.data_cadastro, 
                       b.data_lembrete,
                       b.data_limite,
                       b.cliente_solicitante,
                       2 AS nivel
                FROM atividades b 
                INNER JOIN atividades c on c.id = b.id_atividade_mae 
                WHERE c.id_usuario = {$this->session->userdata('empresa')}";

        $sqlPrioridade = "SELECT DISTINCT(s.prioridade) AS id,
                                  CASE s.prioridade 
                                       WHEN 0 THEN 'Baixa'
                                       WHEN 1 THEN 'Média'
                                       WHEN 2 THEN 'Alta' END AS nome 
                           FROM($sql) s 
                           ORDER BY s.prioridade DESC";
        $prioridades = $this->db->query($sqlPrioridade)->result();

        $departamentos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome')
            ->get('empresa_departamentos')
            ->result();

        $data['deptos'] = ['' => 'Todos'] + array_column($departamentos, 'nome', 'id');
        $data['areas'] = ['' => 'Todas'];
        $data['setores'] = ['' => 'Todos'];
        $data['prioridades'] = ['' => 'Todas'];
        foreach ($prioridades as $prioridade) {
            $data['prioridades'][$prioridade->id] = $prioridade->nome;
        }

        $sqlClienteSolicitante = "SELECT DISTINCT(s.cliente_solicitante) AS cliente
                                  FROM($sql) s 
                                  ORDER BY s.cliente_solicitante ASC";
        $clienteSolicitante = $this->db->query($sqlClienteSolicitante)->result();
        $data['cliente_solicitante'] = ['' => 'Todos'] + array_column($clienteSolicitante, 'cliente', 'cliente');;

        $sqlStatus = "SELECT DISTINCT(CASE WHEN s.status = 1 THEN '1' 
                                            WHEN CURDATE() BETWEEN s.data_lembrete AND s.data_limite THEN '2' 
                                            WHEN CURDATE() > s.data_limite THEN '3' 
                                            WHEN s.status = 0 THEN '0' 
                                            ELSE s.status END) AS id,
                              CASE WHEN s.status = 1 THEN 'Finalizados' 
                                   WHEN CURDATE() BETWEEN s.data_lembrete AND s.data_limite THEN 'Próximos à data limite' 
                                   WHEN CURDATE() > s.data_limite THEN 'Limite expirado' 
                                   WHEN s.status = 0 THEN 'Abertas' 
                                   ELSE 'Não-finalizados' END AS nome 
                           FROM($sql) s 
                           ORDER BY s.status ASC";
        $status = $this->db->query($sqlStatus)->result();

        $data['status'] = ['' => 'Todos'];
        foreach ($status as $row) {
            $data['status'][$row->id] = $row->nome;
        }

        $data['estagios'] = ['' => 'Todos'];

        $sqlUsuario = "SELECT DISTINCT(s.id_usuario) AS id,
                               CONCAT(CASE WHEN s.nivel = 1 THEN '' ELSE '&squarf; ' END, u.nome) AS nome
                           FROM($sql) s 
                           INNER JOIN usuarios u ON
                                      u.id = s.id_usuario";
        $usuarios = $this->db->query($sqlUsuario)->result();

        $data['usuarios'] = ['' => 'Todos'];
        foreach ($usuarios as $usuario) {
            $data['usuarios'][$usuario->id] = $usuario->nome;
        }

        $sqlDataAtividade = "SELECT DATE_FORMAT(MIN(s.data_cadastro), '%d/%m/%Y') AS data_inicio,
                                      DATE_FORMAT(MAX(s.data_limite), '%d/%m/%Y') AS data_termino
                               FROM($sql) s";
        $dataAtividade = $this->db->query($sqlDataAtividade)->row();
        $data['data_inicio'] = $dataAtividade->data_inicio;
        $data['data_termino'] = $dataAtividade->data_termino;

        $data['id'] = $this->session->userdata('id');
        $data['tipo'] = $this->session->userdata('tipo');

        $this->load->view('atividades', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $id = $this->session->userdata('id');

        $post = $this->input->post();

        $sql = "SELECT a.id, 
                       a.atividade,
                       a.cliente_solicitante,
                       a.observacoes,
                       a.proximos_passos,
                       a.pendencias,
                       a.prioridade,
                       CASE WHEN a.status = 1 THEN '1'
                            WHEN CURDATE() BETWEEN a.data_lembrete AND a.data_limite THEN '2' 
                            WHEN CURDATE() > a.data_limite THEN '3' 
                            WHEN a.status = 0 THEN '0'                        
                            ELSE a.status END AS status,
                       b.nome, 
                       a.data_cadastro,
                       a.data_limite,
                       a.data_fechamento,
                       a.tipo,
                       DATE_FORMAT(a.data_cadastro, '%d/%m/%Y') AS data_cadastro_de,
                       DATE_FORMAT(a.data_limite, '%d/%m/%Y') AS data_limite_de,
                       DATE_FORMAT(a.data_fechamento, '%d/%m/%Y') AS data_fechamento_de,
                       a.id_atividade_mae,
                       a.id_usuario,
                       d.nome AS nome_mae,
                       CASE WHEN c.id_usuario IS NULL 
                            THEN a.id 
                            ELSE a.id_atividade_mae END AS ordem_mae,
                       CASE WHEN c.id IS NULL 
                            THEN 0 
                            ELSE a.id END AS ordem_filha,
                       (SELECT CASE WHEN COUNT(f.id_atividade_mae) > 0 
                                    THEN 1 
                                    ELSE 0 END
                        FROM atividades m 
                        LEFT JOIN atividades f ON 
                                  f.id_atividade_mae = m.id 
                        WHERE m.id = a.id AND 
                              f.id_atividade_mae IS NOT NULL) AS possui_filha,
                       (SELECT CASE WHEN COUNT(f.id) > 0 
                                    THEN 0 
                                    ELSE 1 END
                        FROM atividades m 
                        LEFT JOIN atividades f ON 
                                  f.id_atividade_mae = m.id 
                        WHERE m.id = a.id AND 
                              f.status = 0) AS filhas_finalizadas
                FROM atividades a
                INNER JOIN usuarios b ON 
                           b.id = a.id_usuario
                LEFT JOIN atividades c ON
                          c.id = a.id_atividade_mae
                LEFT JOIN usuarios d ON 
                          d.id = c.id_usuario
                LEFT JOIN empresa_departamentos e ON e.id = b.id_depto
                LEFT JOIN empresa_areas f ON f.id = b.id_area AND f.id_departamento = e.id
                LEFT JOIN empresa_setores g ON g.id = b.id_setor AND g.id_area = f.id
                WHERE 1";
        if ($post['depto']) {
            $sql .= " AND e.id = {$post['depto']}";
        }
        if ($post['area']) {
            $sql .= " AND f.id = {$post['area']}";
        }
        if ($post['setor']) {
            $sql .= " AND g.id = {$post['setor']}";
        }
        if ($post['prioridade']) {
            $sql .= " AND (a.prioridade = {$post['prioridade']} OR c.prioridade = {$post['prioridade']})";
        }
        if ($post['cliente_solicitante']) {
            $sql .= " AND a.cliente_solicitante = {$post['cliente_solicitante']}";
        }
        if ($post['status'] === '0') {
            $sql .= " AND (a.status = {$post['status']} OR c.status = {$post['status']})";
        } elseif ($post['status'] == 1) {
            $sql .= " AND (a.status = {$post['status']} OR c.status = {$post['status']})";
        } elseif ($post['status'] == 2) {
            $sql .= ' AND (CURDATE() BETWEEN a.data_lembrete AND a.data_limite OR CURDATE() BETWEEN c.data_lembrete AND c.data_limite)';
        } elseif ($post['status'] == 3) {
            $sql .= ' AND (CURDATE() > a.data_limite OR CURDATE() > c.data_limite)';
        }
        // if ($post['estagio']) {
        //     $dataInicio = date('Y-m-d', strtotime('-1 days', strtotime(str_replace('/', '-', $post['data_inicio']))));
        //     $sql .= " AND (a.data_cadastro > '$dataInicio' OR c.data_cadastro > '$dataInicio')";
        // }
        // if ($post['data_inicio']) {
        //     $dataInicio = date('Y-m-d', strtotime('-1 days', strtotime(str_replace('/', '-', $post['data_inicio']))));
        //     $sql .= " AND (a.data_cadastro > '$dataInicio' OR c.data_cadastro > '$dataInicio')";
        // }
        // if ($post['data_termino']) {
        //     $dataTermino = date('Y-m-d', strtotime('+1 days', strtotime(str_replace('/', '-', $post['data_termino']))));
        //     $sql .= " AND (a.data_limite < '$dataTermino' OR c.data_limite < '$dataTermino')";
        // }
        if ($post['usuario'] == $id) {
            $sql .= " AND a.id_usuario = '$id'";
        } elseif ($post['usuario']) {
            $sql .= " AND c.id_usuario = {$post['usuario']}";
        } else {
            $sql .= " AND (a.id_usuario = '$id' OR c.id_usuario = '$id')";
        }

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);
        $niveisAcesso = [
            NIVEL_ACESSO_PRESIDENTE,
            NIVEL_ACESSO_DIRETOR,
            NIVEL_ACESSO_GERENTE,
        ];

        $nivelAcessoPermitido = (in_array($this->session->userdata('nivel_acesso'), $niveisAcesso) or $this->session->userdata('tipo') == 'empresa');

        $data = [];

        foreach ($output->data as $row) {
            $acao = '';
            $desabilitarBotoes = $nivelAcessoPermitido ? false : $row->status === '1';

            if ($this->agent->is_mobile == false) {
                if ($row->id_atividade_mae) {
                    $acao .= '<button class="btn btn-sm btn-info" title="Editar" onclick="editAtividadeFilha(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button> ';
                } elseif ($desabilitarBotoes) {
                    $acao .= '<button class="btn btn-sm btn-info disabled"><i class="glyphicon glyphicon-pencil"></i></button> ';
                } else {
                    $acao .= '<button class="btn btn-sm btn-info" title="Editar" onclick="editAtividadeMae(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button> ';
                }
                if ($row->id_atividade_mae or $desabilitarBotoes) {
                    $acao .= ' <button class="btn btn-sm btn-info disabled"><i class="glyphicon glyphicon-plus"></i></button>';
                } else {
                    $acao .= ' <button class="btn btn-sm btn-info" title="Cadastrar atividade(s) filha(s)" onclick="addAtividadeFilha(\'' . $row->id . '\')"><i class="glyphicon glyphicon-plus"></i></button>';
                }
                if ($desabilitarBotoes) {
                    $acao .= ' <button class="btn btn-sm btn-danger disabled" title="Excluir"><i class="glyphicon glyphicon-trash"></i></button>';
                } else {
                    $acao .= ' <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteAtividade(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>';
                }
            }
            if ($desabilitarBotoes) {
                $acao .= ' <button class="btn btn-sm btn-success disabled"><i class="glyphicon glyphicon-ok"></i></button>';
            } else {
                $acao .= ' <button class="btn btn-sm btn-success" title="Finalizar" onclick="finalizaAtividade(\'' . $row->id . '\')"><i class="glyphicon glyphicon-ok"></i></button>';
            }

            $idMae = $row->id_atividade_mae ? '' : $row->id;
            $idFilha = $row->id_atividade_mae ? '<strong>(' . $row->id_atividade_mae . ' - ' . $row->nome_mae . ')</strong><br>' . $row->id . ' - ' : '';

            $data[] = [
                $idMae,
                $idFilha . $row->atividade, // . (strlen($row->observacoes) ? '<p style="margin: 8px 0 0 15px;">Obs.: ' . $row->observacoes . '</p>' : ''),
                $row->cliente_solicitante,
                $row->observacoes,
                $row->proximos_passos,
                $row->pendencias,
                $row->prioridade,
                $row->status,
                $row->nome,
                $row->data_cadastro_de,
                $row->data_limite_de,
                $row->data_fechamento_de,
                $acao,
                $row->id_atividade_mae,
                $row->id_usuario,
                $row->possui_filha,
            ];
        }

        $output->data = $data;

        $sqlAreas = $this->db
            ->select('id, nome')
            ->where('id_departamento', $post['depto'])
            ->order_by('nome')
            ->get('empresa_areas')
            ->result();

        $areas = ['' => 'Todas'] + array_column($sqlAreas, 'nome', 'id');

        $sqlSetores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->where('b.id_departamento', $post['depto'])
            ->where('a.id_area', $post['area'])
            ->order_by('a.nome')
            ->get('empresa_setores a')
            ->result();
        $setores = ['' => 'Todos'] + array_column($sqlSetores, 'nome', 'id');

        $output->dropdown = [
            'areas' => form_dropdown('', $areas, $post['area']),
            'setores' => form_dropdown('', $setores, $post['setor']),
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function atualizar_colaboradores()
    {
        $idDepto = $this->input->post('id_depto');
        $idArea = $this->input->post('id_area');
        $idSetor = $this->input->post('id_setor');
        $idUsuarios = $this->input->post('id_usuarios');
        $sqlAreas = $this->db
            ->where('id_departamento', $idDepto)
            ->order_by('nome')
            ->get('empresa_areas')
            ->result();
        $sqlSetores = $this->db
            ->where('id_area', $idArea)
            ->order_by('nome')
            ->get('empresa_setores')
            ->result();
        $areas = ['' => 'Todas'] + array_column($sqlAreas, 'nome', 'id');
        $setores = ['' => 'Todos'] + array_column($sqlSetores, 'nome', 'id');
        $sqlUsuarios = $this->db
            ->select('id, nome')
            ->group_start()
            ->where('id_depto', $idDepto)
            ->or_where("CHAR_LENGTH('$idDepto') = 0")
            ->group_end()
            ->group_start()
            ->where('id_area', $idArea)
            ->or_where("CHAR_LENGTH('$idArea') = 0")
            ->group_end()
            ->group_start()
            ->where('id_setor', $idSetor)
            ->or_where("CHAR_LENGTH('$idSetor') = 0")
            ->group_end()
            ->where_in('status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA])
            ->order_by('nome')
            ->get('usuarios')
            ->result();
        $usuarios = array_column($sqlUsuarios, 'nome', 'id');
        $data = [
            'areas' => form_dropdown('', $areas, $idArea),
            'setores' => form_dropdown('', $setores, $idSetor),
            'usuarios' => form_multiselect('id_usuario[]', $usuarios, $idUsuarios, 'size="10" id="id_usuario" class="demo2"')
        ];
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $data = $this->db
            ->select('id, id_usuario, atividade, prioridade, tipo, observacoes, id_atividade_mae')
            ->select(["DATE_FORMAT(data_limite, '%d/%m/%Y') AS data_limite"], false)
            ->select(['DATEDIFF(data_limite, data_lembrete) AS data_lembrete'], false)
            ->where('id', $this->input->post('id'))
            ->get('atividades')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Atividade não encontrada ou excluída recentemente.']));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add_mae()
    {
        $data = $this->input->post();

        if (empty($data['id_usuario'])) {
            $data['id_usuario'] = $this->session->userdata('id');
        }

        $data['id_atividade_mae'] = null;
        unset($data['atividade_mae']);

        $data['data_cadastro'] = date('Y-m-d H:i:s');
        if ($data['data_limite'] and $data['data_lembrete']) {
            $dataLimite = strtotime(str_replace('/', '-', $data['data_limite']));
            $data['data_limite'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data['data_limite'] . ' 23:59:59')));
            $data['data_lembrete'] = date('Y-m-d', strtotime("-{$data['data_lembrete']} days", $dataLimite));
        }

        if (strlen($data['cliente_solicitante']) == 0) {
            $data['cliente_solicitante'] = null;
        }

        if (strlen($data['observacoes']) == 0) {
            $data['observacoes'] = null;
        }

        if (strlen($data['proximos_passos']) == 0) {
            $data['proximos_passos'] = null;
        }

        if (strlen($data['pendencias']) == 0) {
            $data['pendencias'] = null;
        }

        $this->db->trans_start();

        $this->db->insert('atividades', $data);

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Não foi possível cadastrar a atividade mãe.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_filha()
    {
        $data = $this->input->post();

        if (empty($data['id_atividade_mae'])) {
            exit(json_encode(['erro' => 'Atividade mãe inválida ou excluída recentemente.']));
        }

        if (!isset($data['id_usuario'])) {
            exit(json_encode(['erro' => 'Nenhum(a) colaborador(a) selecionado(a).']));
        }

        unset($data['atividade_mae']);

        $data['data_cadastro'] = date('Y-m-d H:i:s');
        if ($data['data_limite'] and $data['data_lembrete']) {
            $dataLimite = strtotime(str_replace('/', '-', $data['data_limite']));
            $data['data_limite'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data['data_limite'] . ' 23:59:59')));
            $data['data_lembrete'] = date('Y-m-d', strtotime("-{$data['data_lembrete']} days", $dataLimite));
        }
        if (!empty($data['observacoes']) == false) {
            $data['observacoes'] = null;
        }
        $arrUsuario = $data['id_usuario'];

        $arrData = [];
        foreach ($arrUsuario as $idUsuario) {
            $data['id_usuario'] = $idUsuario;
            $arrData[] = $data;
        }

        $this->db->trans_start();

        $this->db->insert_batch('atividades', $arrData);

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Não foi possível cadastrar a atividade filha.']));
        }

        $this->notificar($arrData);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    private function notificar(array $rows): void
    {
        if (empty($rows)) {
            return;
        }

        $usuarios = $this->db
            ->select('id, nome, email')
            ->where_in('id', array_column($rows, 'id_usuario'))
            ->where('status', 1)
            ->get('usuarios')
            ->result();

        $emails = [];
        $nomeDestinatario = [];

        foreach ($usuarios as $usuario) {
            $emails[$usuario->id] = $usuario->email;
            $nomeDestinatario[$usuario->id] = $usuario->nome;
        }

        $data = [
            'nome' => $this->session->userdata('nome'),
            'email' => $this->session->userdata('email'),
        ];

        $this->load->library('email');
        $this->email->set_mailtype('html');

        foreach ($rows as $row) {
            $data['atividade'] = $row['atividade'];
            $data['dataLimite'] = date('d/m/Y', strtotime($row['data_limite']));

            $this->email
                ->from('contato@rhsuite.com.br', 'RhSuite')
                ->to($emails[$row['id_usuario']])
                ->subject($nomeDestinatario[$row['id_usuario']] . ' - Atribuição de nova atividade')
                ->message($this->load->view('atividades_email', $data, true))
                ->send();
        }
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();

        if (empty($data['id_atividade_mae'])) {
            $data['id_atividade_mae'] = null;
        }

        if ($data['data_limite'] and $data['data_lembrete']) {
            $dataLimite = strtotime(str_replace('/', '-', $data['data_limite']));
            $data['data_limite'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data['data_limite'] . ' 23:59:59')));
            $data['data_lembrete'] = date('Y-m-d', strtotime("-{$data['data_lembrete']} days", $dataLimite));
        }

        if (strlen($data['cliente_solicitante']) == 0) {
            $data['cliente_solicitante'] = null;
        }

        if (strlen($data['observacoes']) == 0) {
            $data['observacoes'] = null;
        }

        if (strlen($data['proximmos_passos']) == 0) {
            $data['proximmos_passos'] = null;
        }

        if (strlen($data['pendencias']) == 0) {
            $data['pendencias'] = null;
        }

        $this->db->trans_start();

        $this->db->update('atividades', $data, ['id' => $data['id']]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Não foi possível alterar a atividade.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->db->trans_start();

        $this->db->delete('atividades', ['id' => $this->input->post('id')]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Não foi possível excluir a atividade.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_finalizar()
    {
        $id = $this->input->post('id');

        $this->db->trans_start();

        $this->db->update('atividades', ['data_fechamento' => date('Y-m-d H:i:s'), 'status' => 1], ['id' => $id]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Não foi possível finalizar a atividade.']));
        }

        $email = $this->db
            ->select("CONCAT(a.id, ' - ', a.atividade) AS atividade, b.nome, b.email AS remetente", false)
            ->select("IFNULL(d.email, 'contato@rhsuite.com.br') AS destinatario", false)
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('atividades c', 'c.id = a.id_atividade_mae', 'left')
            ->join('usuarios d', 'd.id = c.id_usuario', 'left')
            ->where('a.id', $id)
            ->get('atividades a')
            ->row();

        $this->load->library('email');

        $this->email
            ->from($email->remetente, 'RhSuite')
            ->to($email->destinatario)
            ->subject('SGRH - Finalização de atividade')
            ->message('Tarefa realizada: ' . $email->atividade . '<br>Responsável:' . $email->nome)
            ->send();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function avalia_atividade()
    {
        header('Content-type: text/json');

        $this->load->helper(['date']);

        //Verifica o POST
        if (isset($_POST) && !empty($_POST)) {
            //Define variáveis
            $data = [];
            $pagina = 0;
            $curso = 0;
            $atividade['total'] = 1;

            //Pega os dados do POST
            foreach ($_POST as $indice => $valor) {
                if ($indice == 'pergunta') {
                    foreach ($valor as $key => $value) {
                        $data[$key] = $value;
                    }
                } else {
                    $$indice = $valor;
                }
            }

            //Seta valores do POST
            $dados['usuario'] = $this->session->userdata['id'];
            $dados['curso'] = $curso;
            $dados['pagina'] = $pagina;
            $dados['datacadastro'] = mdate('%Y-%m-%d %H:%i:%s');

            //Verifica página e curso
            if ($pagina > 0 && $curso > 0) {

                $cursos = $this->db->query('SELECT p.curso, p.id AS pagina, c.usuario,
                                            (SELECT COUNT(*) FROM usuariosatividades pg
                                              WHERE pg.curso = c.curso
                                              AND pg.pagina = p.id
                                              AND pg.usuario = pg.usuario
                                            ) AS total
                                            FROM paginas p
                                            INNER JOIN usuarioscursos c ON c.curso = p.curso AND c.usuario = ?
                                            WHERE p.curso = ? AND p.id = ?', [$this->session->userdata['id'], $curso, $pagina]);

                //Pega total do banco
                foreach ($cursos->result() as $row) {
                    foreach ($row as $key => $value) {
                        $atividade[$key] = $value;
                    }
                }

                //Verifica a permissão do usuário
                if ($cursos->num_rows() > 0 && $atividade['total'] < 1) {
                    foreach ($data as $key => $value) {
                        $dados['atividade'] = $key;
                        $dados['status'] = $value;

                        //Insere no banco os dados
                        $this->db->query($this->db->insert_string('usuariosatividades', $dados));

                        //Informa o resultado
                        echo json_encode('Atividade finalizada com sucesso!');
                    }
                } else {
                    echo json_encode('Atividade realizada anteriormente!');
                }
            }
        }
    }

    //--------------------------------------------------------------------

    public function relatorio(?bool $isPdf = false)
    {
        $id = $this->session->userdata('id');
        $get = $this->input->get();
        $observacoes = $get['observacoes'] ?? '';

        $sql = "SELECT (CASE WHEN a.id_atividade_mae IS NULL 
                             THEN a.id END) AS id,
                       (CASE WHEN a.id_atividade_mae IS NOT NULL 
                             THEN CONCAT(a.id, ' - ', b.nome)
                             ELSE b.nome END) AS nome,
                       CONCAT_WS('/', b.depto, b.area, b.setor) AS estrutura,
                       CASE a.prioridade 
                            WHEN 2 THEN 'AL'
                            WHEN 1 THEN 'MD'
                            ELSE 'BX' END AS prioridade,
                       a.tipo,
                       CASE WHEN a.status = 1 THEN 'F' 
                            WHEN CURDATE() BETWEEN a.data_lembrete AND a.data_limite THEN 'DL' 
                            WHEN CURDATE() > a.data_limite THEN 'L' 
                            ELSE 'NF' END AS status,
                       a.atividade,
                       a.id_atividade_mae,
                       IF(CHAR_LENGTH('$observacoes'), a.observacoes, NULL) AS observacoes,
                       DATE_FORMAT(a.data_cadastro, '%d/%m/%Y') AS data_cadastro,
                       DATE_FORMAT(a.data_limite, '%d/%m/%Y') AS data_limite,
                       DATE_FORMAT(a.data_fechamento, '%d/%m/%Y') AS data_fechamento,
                       CASE WHEN c.id_usuario IS NULL 
                            THEN a.id 
                            ELSE a.id_atividade_mae END AS ordem_mae,
                       CASE WHEN c.id IS NULL 
                            THEN 0 
                            ELSE a.id END AS ordem_filha
                      FROM atividades a
                      INNER JOIN usuarios b ON 
                                 b.id = a.id_usuario
                      LEFT JOIN atividades c ON
                                c.id = a.id_atividade_mae
                      WHERE 1";
        if (!empty($get['prioridade'])) {
            $sql .= " AND (a.prioridade = {$get['prioridade']} OR c.prioridade = {$get['prioridade']})";
        }
        if (isset($get['status'])) {
            if ($get['status'] == 1) {
                $sql .= " AND (a.status = {$get['status']} OR c.status = {$get['status']})";
            } elseif ($get['status'] == 2) {
                $sql .= ' AND (CURDATE() BETWEEN a.data_lembrete AND a.data_limite OR CURDATE() BETWEEN c.data_lembrete AND c.data_limite)';
            } elseif ($get['status'] == 3) {
                $sql .= ' AND (CURDATE() > a.data_limite OR CURDATE() > c.data_limite)';
            }
        }
        if (!empty($get['data_inicio'])) {
            $dataInicio = date('Y-m-d', strtotime('-1 days', strtotime(str_replace('/', '-', $get['data_inicio']))));
            $sql .= " AND (a.data_cadastro > '$dataInicio' OR c.data_cadastro > '$dataInicio')";
        }
        if (!empty($get['data_termino'])) {
            $dataTermino = date('Y-m-d', strtotime('+1 days', strtotime(str_replace('/', '-', $get['data_termino']))));
            $sql .= " AND (a.data_limite < '$dataTermino' OR c.data_limite < '$dataTermino')";
        }
        if (isset($get['status'])) {
            if ($get['status'] == 1) {
                $sql .= " AND (a.status = {$get['status']} OR c.status = {$get['status']})";
            } elseif ($get['status'] == 2) {
                $sql .= ' AND (CURDATE() BETWEEN a.data_lembrete AND a.data_limite OR CURDATE() BETWEEN c.data_lembrete AND c.data_limite)';
            } elseif ($get['status'] == 3) {
                $sql .= ' AND (CURDATE() > a.data_limite OR CURDATE() > c.data_limite)';
            }
        }
        if (!empty($get['usuario'])) {
            if ($get['usuario'] == $id) {
                $sql .= " AND a.id_usuario = '$id'";
            } else {
                $sql .= " AND c.id_usuario = {$get['usuario']}";
            }
        } else {
            $sql .= " AND (a.id_usuario = '$id' OR c.id_usuario = '$id')";
        }

        $data['rows'] = $this->db->query($sql)->result();

        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $data['usuario'] = $this->db
            ->select("nome, CONCAT_WS('/', depto, area, setor) AS estrutura", false)
            ->where('id', $this->session->userdata('id'))
            ->get('usuarios')
            ->row();

        if (empty($data['usuario']->estrutura)) {
            $data['usuario']->estrutura = 'Todos';
        }

        $data['is_pdf'] = $isPdf === true;

        if ($data['is_pdf']) {
            return $this->load->view('atividades_pdf', $data, true);
        }

        $sql = "SELECT a.prioridade, 
                       a.status, 
                       a.id_usuario, 
                       a.data_cadastro, 
                       a.data_lembrete, 
                       a.data_limite, 
                       1 AS nivel
                FROM atividades a 
                WHERE a.id_usuario = {$this->session->userdata('empresa')} 
                UNION
                SELECT b.prioridade, 
                       b.status, 
                       b.id_usuario, 
                       b.data_cadastro, 
                       b.data_lembrete,
                       b.data_limite,
                       2 AS nivel
                FROM atividades b 
                INNER JOIN atividades c on c.id = b.id_atividade_mae 
                WHERE c.id_usuario = {$this->session->userdata('empresa')}";

        $sqlPrioridade = "SELECT DISTINCT(s.prioridade) AS id,
                                  CASE s.prioridade 
                                       WHEN 0 THEN 'Baixa'
                                       WHEN 1 THEN 'Média'
                                       WHEN 2 THEN 'Alta' END AS nome 
                           FROM($sql) s 
                           ORDER BY s.prioridade DESC";
        $prioridades = $this->db->query($sqlPrioridade)->result();

        $data['prioridades'] = ['' => 'Todas'];
        foreach ($prioridades as $prioridade) {
            $data['prioridades'][$prioridade->id] = $prioridade->nome;
        }

        $sqlStatus = "SELECT DISTINCT(CASE WHEN s.status = 1 THEN '1' 
                                            WHEN CURDATE() BETWEEN s.data_lembrete AND s.data_limite THEN '2' 
                                            WHEN CURDATE() > s.data_limite THEN '3' 
                                            ELSE s.status END) AS id,
                              CASE WHEN s.status = 1 THEN 'Finalizados' 
                                   WHEN CURDATE() BETWEEN s.data_lembrete AND s.data_limite THEN 'Próximos à data limite' 
                                   WHEN CURDATE() > s.data_limite THEN 'Limite expirado' 
                                   ELSE 'Não-finalizados' END AS nome 
                           FROM($sql) s 
                           ORDER BY s.status ASC";
        $status = $this->db->query($sqlStatus)->result();

        $data['status'] = ['' => 'Todos'];
        foreach ($status as $row) {
            $data['status'][$row->id] = $row->nome;
        }

        $sqlUsuario = "SELECT DISTINCT(s.id_usuario) AS id,
                               CONCAT(CASE WHEN s.nivel = 1 THEN '' ELSE '&squarf; ' END, u.nome) AS nome
                           FROM($sql) s 
                           INNER JOIN usuarios u ON
                                      u.id = s.id_usuario";
        $usuarios = $this->db->query($sqlUsuario)->result();

        $data['usuarios'] = ['' => 'Todos'];
        foreach ($usuarios as $usuario) {
            $data['usuarios'][$usuario->id] = $usuario->nome;
        }

        $this->load->view('atividades_relatorio', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_relatorio()
    {
        $id = $this->session->userdata('id');
        $get = $this->input->post();

        $qb = $this->db
            ->select('a.id, b.nome, a.atividade, a.id_atividade_mae')
            ->select("(CASE a.prioridade WHEN 2 THEN 'AL'WHEN 1 THEN 'MD' ELSE 'BX' END) AS prioridade", false)
            ->select("(CASE WHEN a.status = 1 THEN 'F' 
                            WHEN CURDATE() BETWEEN a.data_lembrete AND a.data_limite THEN 'DL' 
                            WHEN CURDATE() > a.data_limite THEN 'L' 
                            ELSE 'NF' END) AS status", false)
            ->select(["DATE_FORMAT(a.data_cadastro, '%d/%m/%Y') AS data_cadastro"], false)
            ->select(["DATE_FORMAT(a.data_limite, '%d/%m/%Y') AS data_limite"], false)
            ->select(["DATE_FORMAT(a.data_fechamento, '%d/%m/%Y') AS data_fechamento"], false);
        if (!empty($get['observacoes'])) {
            $qb->select('a.observacoes');
        } else {
            $qb->select('NULL AS observacoes', false);
        }
        $qb->join('usuarios b', 'b.id = a.id_usuario')
            ->join('atividades c', 'c.id = a.id_atividade_mae', 'left');
        if (!empty($get['prioridade'])) {
            $qb->where("(a.prioridade = {$get['prioridade']} OR c.prioridade = {$get['prioridade']})", null, false);
        }
        if (!empty($get['status'])) {
            if ($get['status'] == 1) {
                $qb->where("(a.status = {$get['status']} OR c.status = {$get['status']})", null, false);
            } elseif ($get['status'] == 2) {
                $qb->where('(CURDATE() BETWEEN a.data_lembrete AND a.data_limite OR CURDATE() BETWEEN c.data_lembrete AND c.data_limite)', null, false);
            } elseif ($get['status'] == 3) {
                $qb->where('(CURDATE() > a.data_limite OR CURDATE() > c.data_limite)', null, false);
            }
        }
        if (!empty($get['data_inicio'])) {
            $dataInicio = date('Y-m-d', strtotime('-1 days', strtotime(str_replace('/', '-', $get['data_inicio']))));
            $qb->where("(a.data_cadastro > '$dataInicio' OR c.data_cadastro > '$dataInicio')", null, false);
        }
        if (!empty($get['data_termino'])) {
            $dataTermino = date('Y-m-d', strtotime('+1 days', strtotime(str_replace('/', '-', $get['data_termino']))));
            $qb->where("(a.data_limite < '$dataTermino' OR c.data_limite < '$dataTermino')", null, false);
        }
        if (!empty($get['usuario'])) {
            if ($get['usuario'] == $id) {
                $qb->where('a.id_usuario', $id);
            } else {
                $qb->where('c.id_usuario', $get['usuario']);
            }
        } else {
            $qb->where("(a.id_usuario = '$id' OR c.id_usuario = '$id')", null, false);
        }
        $query = $qb->get('atividades a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $idMae = $row->id_atividade_mae ? '' : $row->id;
            $idFilha = $row->id_atividade_mae ? '<strong>(' . $row->id_atividade_mae . ')</strong> ' . $row->id . ' - ' : '';
            $data[] = [
                $idMae,
                $idFilha . $row->nome,
                $row->prioridade,
                $row->status,
                $row->atividade . (strlen($row->observacoes) ? '<p style="margin: 8px 0 0 15px;">Obs.: ' . $row->observacoes . '</p>' : ''),
                $row->data_cadastro,
                $row->data_limite,
                $row->data_fechamento,
                $row->id_atividade_mae,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#atividades thead th { font-size: 12px; padding: 4px 0px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#atividades thead tr, #frequencia tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#atividades tbody tr td { font-size: 12px; padding: 4px; 0px; } ';
        $stylesheet .= '#atividades tbody tr.dados_paciente td { padding: 0px; 0px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 4px; vertical-align: top; } ';
        $stylesheet .= '#table tbody td:eq(0), #table tbody tr.active td { background-color: #f5f5f5; } ';

        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio(true));

        $this->m_pdf->pdf->Output('Relatório de Pendências.pdf', 'D');
    }
}
