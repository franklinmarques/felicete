<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cursos_funcionario extends MY_Controller
{
    public function index()
    {
        if ($this->session->userdata('tipo') == 'empresa') {
            $usuario = $this->uri->rsegment(3, 0);
        } else {
            $usuario = null;
        }
        $row = $this->db
            ->get_where('usuarios', ['id' => $usuario])
            ->row();
        if (!$row) {
            redirect(site_url('home/funcionarios'));
        }

        $this->load->view('ead/cursos_funcionario', ['row' => $row]);
    }

    //--------------------------------------------------------------------

    public function novo()
    {
        $data['row'] = $this->db
            ->select('id, nome')
            ->where('id', $this->uri->rsegment(3, 0))
            ->get('usuarios')
            ->row();

        $data['cursos'] = ['' => 'Selecione...'];
        $sql = "SELECT a.id, a.nome 
                FROM ead_cursos a
                WHERE a.id_empresa = {$this->session->userdata('empresa')} AND 
                      a.id NOT IN (SELECT b.id_curso 
                                   FROM ead_usuarios b 
                                   WHERE b.id_usuario = {$data['row']->id})";
        $rows = $this->db->query($sql)->result();
        foreach ($rows as $row) {
            $data['cursos'][$row->id] = $row->nome;
        }

        $this->load->view('ead/novo_curso_funcionario', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        $data['id_usuario'] = $this->uri->rsegment(3);
        $data['id_curso'] = $this->input->post('id_curso');
        if (empty($data['id_curso'])) {
            $data['id_curso'] = null;
        }
        $data['data_inicio'] = $this->input->post('data_inicio');
        if ($data['data_inicio']) {
            $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        }
        $data['data_maxima'] = $this->input->post('data_maxima');
        if ($data['data_maxima']) {
            $data['data_maxima'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_maxima'])));
        }
        if (($data['data_inicio'] && $data['data_maxima']) && $data['data_inicio'] > $data['data_maxima']) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A data de início deve ser igual ou menor do que a data de término!']));
        }
        $data['nota_aprovacao'] = $this->input->post('nota_aprovacao');
        $data['data_cadastro'] = mdate('%Y-%m-%d %H:%i:%s');
        $data['nome'] = $this->input->post('nome');
        if (empty($data['nome'])) {
            $data['nome'] = null;
        }
        $data['tipo_treinamento'] = $this->input->post('tipo_treinamento');
        if (empty($data['tipo_treinamento'])) {
            $data['tipo_treinamento'] = null;
        }
        $data['local_treinamento'] = $this->input->post('local_treinamento');
        if (empty($data['local_treinamento'])) {
            $data['local_treinamento'] = null;
        }
        $data['carga_horaria_presencial'] = $this->input->post('carga_horaria_presencial');
        if ($data['carga_horaria_presencial']) {
            $data['carga_horaria_presencial'] = date('H:i', strtotime($data['carga_horaria_presencial']));
        } else {
            $data['carga_horaria_presencial'] = null;
        }
        $data['avaliacao_presencial'] = $this->input->post('avaliacao_presencial');
        if (empty($data['avaliacao_presencial'])) {
            $data['avaliacao_presencial'] = null;
        }
        $data['nome_fornecedor'] = $this->input->post('nome_fornecedor');
        if (empty($data['nome_fornecedor'])) {
            $data['nome_fornecedor'] = null;
        }
        $data['observacoes'] = $this->input->post('observacoes');
        if (empty($data['observacoes'])) {
            $data['observacoes'] = null;
        }
        $total = 0;
        $permissoes = 0;

        $verificausuario = $this->db->query('SELECT * FROM usuarios WHERE id = ?', [$this->uri->rsegment(3)])->row();

        if ($verificausuario->id_empresa != $this->session->userdata('id')) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse usuário não é válido!']));
        }

        if (empty($data['id_curso']) and empty($data['nome'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Selecione o campo "Treinamento"']));
        }

        $verifcacurso = $this->db->query('SELECT a.* FROM ead_cursos a INNER JOIN usuarios b ON b.id = a.id_empresa WHERE a.id = ? AND ((b.tipo = ? AND a.publico = ?) OR (b.id = ?))', [$data['id_curso'], 'administrador', 0, $this->session->userdata('id')])->num_rows();
        $verificacursoliberado = $this->db->query('SELECT * FROM ead_usuarios WHERE id_usuario = ?  AND id_curso = ?', [$this->session->userdata('id'), $data['id_curso']]);

        if ($data['id_curso'] && $verifcacurso == 0 && $verificacursoliberado->num_rows() == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse treinamento não é válido!']));
        }

        //Verificar quantidade de colaboradores
        foreach ($verificacursoliberado->result() as $row) {
            $permissoes = $row->colaboradores_maximo;
            $total += $this->db->query('SELECT * FROM ead_usuarios WHERE id_usuario IN (SELECT id FROM usuarios WHERE id_empresa = ? OR id = ?) AND id_curso = ?', [$this->session->userdata('id'), $this->session->userdata('id'), $data['id_urso']])->num_rows();
        }

        $total -= 1;

        if ($data['id_curso'] && $permissoes <> 0 && $total >= $permissoes) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Número máximo de colaboradores excede ao limite contratado, para aumentar este número contate o gestor da plataforma via "Fale Conosco" ou envie um email para contato@peoplenetcorp.com.br']));
        }

        if (!$this->db->query($this->db->insert_string('ead_usuarios', $data))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro de treinamento para funcionário, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de treinamento para funcionário efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('ead/cursos_funcionario/index/' . $data['id_usuario'])]);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $idUsuario = null)
    {
        $sql = "SELECT CASE WHEN b.id IS NOT NULL 
                            THEN b.nome ELSE a.nome END AS nome,
                       CASE a.tipo_treinamento 
                            WHEN 'P' THEN 'Presencial' 
                            WHEN 'E' THEN 'EAD' 
                            ELSE 'EAD' END AS tipo,
                       CASE a.local_treinamento 
                            WHEN 'I' THEN 'Interno' 
                            WHEN 'E' THEN 'Externo' 
                            ELSE 'Online' END AS local,
                       a.data_inicio,
                       a.data_maxima,
                       CASE WHEN b.id IS NULL 
                            THEN a.avaliacao_presencial
                            ELSE ROUND(SUM(j.peso) * 100 / SUM(k.peso), 2) 
                            END AS avaliacao_final,
                       a.id,
                       DATE_FORMAT(a.data_inicio,'%d/%m/%Y') AS data_inicio_de,
                       DATE_FORMAT(a.data_maxima,'%d/%m/%Y') AS data_maxima_de,
                       a.nota_aprovacao,
                       a.id_curso
                FROM ead_usuarios a
                LEFT JOIN ead_cursos b
                          ON b.id = a.id_curso
                LEFT JOIN ead_cursos_paginas d ON 
                          d.id_curso = b.id 
                LEFT JOIN ead_cursos_questoes e ON
                          e.id_pagina = d.id AND 
                          (e.tipo = 1 OR e.tipo = 3) AND
                          (d.modulo = 'quiz' OR d.modulo = 'atividades') 
                LEFT JOIN ead_cursos_alternativas g ON 
                          g.id_questao = e.id
                LEFT JOIN ead_acessos h ON 
                          h.id_curso_usuario = a.id AND 
                          h.id_pagina = e.id_pagina AND 
                          h.data_finalizacao IS NOT NULL
                LEFT JOIN ead_cursos_resultados i ON 
                          i.id_acesso = h.id AND 
                          i.id_questao = e.id AND 
                          i.id_alternativa = g.id
                LEFT JOIN ead_cursos_alternativas j ON
                          j.id = i.id_alternativa 
                LEFT JOIN (SELECT id, MAX(peso) AS peso 
                           FROM ead_cursos_alternativas 
                           GROUP BY id_questao) k ON
                          k.id = g.id
                WHERE a.id_usuario = '$idUsuario'
                GROUP BY a.id
                ORDER BY b.nome ASC";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->avaliacao_final < $row->nota_aprovacao or empty($row->id_curso)) {
                $acoes = '<button type="button" class="btn btn-sm btn-info" onclick="editTreinamento(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i> </button>
                          <button type="button" class="btn btn-sm btn-danger" onclick="deleteTreinamento(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i> </button>
                          <a class="btn btn-sm btn-primary" href="' . site_url('ead/treinamento/status/' . $row->id) . '" title="Excluir"><i class="glyphicon glyphicon-align-center"></i> Andamento</a>
                          <button class="btn btn-sm btn-primary disabled"><i class="fa fa-lock"></i><span class="hidden-xs hidden-sm"> Certificado</span></button>';
            } else {
                $acoes = '<button type="button" class="btn btn-sm btn-info" onclick="editTreinamento(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i> </button>
                          <button type="button" class="btn btn-sm btn-danger" onclick="deleteTreinamento(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i> </button>
                          <a class="btn btn-sm btn-primary" href="' . site_url('ead/treinamento/status/' . $row->id) . '" title="Excluir"><i class="glyphicon glyphicon-align-center"></i> Andamento</a>
                          <a class="btn btn-sm btn-primary"  href="' . site_url('ead/treinamento/certificado/' . $row->id) . '"target="_blank"><i class="fa fa-print"></i><span class="hidden-xs hidden-sm"> Certificado</span></a>';
            }
            $data[] = [
                $row->nome,
                $row->tipo,
                $row->local,
                $row->data_inicio_de,
                $row->data_maxima_de,
                number_format($row->avaliacao_final, 2, ',', ''),
                $acoes,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function get_cursos(string $idUsuario = null, string $idCursoUsuario = null)
    {
        $empresa = $this->session->userdata('empresa');

        $cursoUsuario = $this->db
            ->select('a.id, a.id_curso, a.nota_aprovacao, a.tipo_treinamento, a.local_treinamento')
            ->select('a.nome_fornecedor, a.avaliacao_presencial, a.observacoes')
            ->select('IF(b.id IS NOT NULL, b.nome, a.nome) AS nome', false)
            ->select("DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio", false)
            ->select("DATE_FORMAT(a.data_maxima, '%d/%m/%Y') AS data_maxima", false)
            ->select("TIME_FORMAT(a.carga_horaria_presencial, '%H:%i') AS carga_horaria_presencial", false)
            ->join('usuarios c', 'c.id = a.id_usuario')
            ->join('ead_cursos b', 'b.id = a.id_curso', 'left')
            ->where('a.id', $idCursoUsuario)
            ->where('c.id_empresa', $empresa)
            ->group_by('a.id')
            ->get('ead_usuarios a')
            ->row();

        $idCurso = $cursoUsuario->id_curso ?? '';
        $data['id'] = $cursoUsuario->id ?? null;
        $data['nome'] = $cursoUsuario->nome ?? null;
        $data['tipo_treinamento'] = $cursoUsuario->tipo_treinamento ?? null;
        $data['local_treinamento'] = $cursoUsuario->local_treinamento ?? null;
        $data['data_inicio'] = $cursoUsuario->data_inicio ?? null;
        $data['data_maxima'] = $cursoUsuario->data_maxima ?? null;
        $data['nota_aprovacao'] = $cursoUsuario->nota_aprovacao ?? null;
        $data['carga_horaria_presencial'] = $cursoUsuario->carga_horaria_presencial ?? null;
        $data['avaliacao_presencial'] = $cursoUsuario->avaliacao_presencial ?? null;
        $data['nome_fornecedor'] = $cursoUsuario->nome_fornecedor ?? null;
        $data['observacoes'] = $cursoUsuario->observacoes ?? null;

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('ead_usuarios b', "b.id_curso = a.id AND b.id_usuario = '$idUsuario'", 'left')
            ->where('a.id_empresa =', $empresa);
        if ($idCursoUsuario) {
            $qb->where("(b.id IS NULL OR b.id_curso = '$idCursoUsuario')");
        }
        if ($idCurso) {
            $qb->or_where('a.id', $idCurso);
            $data['nome'] = '';
        } else {
            $data['nome'] = $cursoUsuario->nome ?? null;
        }
        $rows = $qb
            ->group_by(['a.id', 'a.nome'])
            ->order_by('a.nome', 'ASC')
            ->get('ead_cursos a')
            ->result();

        $options = ['' => 'selecione...'];
        foreach ($rows as $row) {
            $options[$row->id] = $row->nome;
        }

        $data['cursos'] = form_dropdown('id_curso', $options, $idCurso, 'class="form-control"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar()
    {
        $data['row'] = $this->db
            ->select('a.id, a.id_usuario, b.nome, a.id_curso, a.tipo_treinamento, a.local_treinamento, a.nota_aprovacao')
            ->select("CASE a.tipo_treinamento WHEN 'P' THEN a.nome ELSE c.nome END AS nome_curso", false)
            ->select('a.carga_horaria_presencial, a.avaliacao_presencial, a.nome_fornecedor')
            ->select("DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio", false)
            ->select("DATE_FORMAT(a.data_maxima, '%d/%m/%Y') AS data_maxima", false)
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('ead_cursos c', 'c.id = a.id_curso', 'left')
            ->where('a.id', $this->uri->rsegment(3, 0))
            ->get('ead_usuarios a')
            ->row();

        $data['cursos'] = ['' => 'Selecione...'];

        $sql = "SELECT a.id, a.nome 
                FROM ead_cursos a
                WHERE a.id_empresa = {$this->session->userdata('empresa')} AND 
                      a.id NOT IN (SELECT b.id_curso 
                                   FROM ead_usuarios b 
                                   WHERE b.id_usuario = {$data['row']->id_usuario} AND 
                                         b.id != {$data['row']->id})";
        $rows = $this->db->query($sql)->result();
        foreach ($rows as $row) {
            $data['cursos'][$row->id] = $row->nome;
        }

        $this->load->view('ead/editar_curso_funcionario', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        $id = $this->input->post('id');
        $data['id_usuario'] = $this->uri->rsegment(3);
        $data['id_curso'] = $this->input->post('id_curso');
        if (empty($data['id_curso'])) {
            $data['id_curso'] = null;
        }
        $data['data_inicio'] = $this->input->post('data_inicio');
        if ($data['data_inicio']) {
            $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        }
        $data['data_maxima'] = $this->input->post('data_maxima');
        if ($data['data_maxima']) {
            $data['data_maxima'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_maxima'])));
        }
        if (($data['data_inicio'] && $data['data_maxima']) && $data['data_inicio'] > $data['data_maxima']) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A data de início deve ser igual ou menor do que a data de término!']));
        }
        $data['nota_aprovacao'] = $this->input->post('nota_aprovacao');
        $data['nome'] = $this->input->post('nome');
        if (empty($data['nome'])) {
            $data['nome'] = null;
        }
        $data['tipo_treinamento'] = $this->input->post('tipo_treinamento');
        if (empty($data['tipo_treinamento'])) {
            $data['tipo_treinamento'] = null;
        }
        $data['local_treinamento'] = $this->input->post('local_treinamento');
        if (empty($data['local_treinamento'])) {
            $data['local_treinamento'] = null;
        }
        $data['carga_horaria_presencial'] = $this->input->post('carga_horaria_presencial');
        if ($data['carga_horaria_presencial']) {
            $data['carga_horaria_presencial'] = date('H:i', strtotime($data['carga_horaria_presencial']));
        } else {
            $data['carga_horaria_presencial'] = null;
        }
        $data['avaliacao_presencial'] = $this->input->post('avaliacao_presencial');
        if (empty($data['avaliacao_presencial'])) {
            $data['avaliacao_presencial'] = null;
        }
        $data['nome_fornecedor'] = $this->input->post('nome_fornecedor');
        if (empty($data['nome_fornecedor'])) {
            $data['nome_fornecedor'] = null;
        }
        $data['observacoes'] = $this->input->post('observacoes');
        if (empty($data['observacoes'])) {
            $data['observacoes'] = null;
        }

        $total = 0;
        $permissoes = 0;

        $verificausuario = $this->db->query('SELECT * FROM usuarios WHERE id = ?', [$this->uri->rsegment(3)])->row();

        if ($verificausuario->id_empresa != $this->session->userdata('id')) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse usuário não é válido!']));
        }

        if (empty($data['id_curso']) and empty($data['nome'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Selecione o campo "Treinamento"']));
        }

        $verifcacurso = $this->db->query('SELECT a.* FROM ead_cursos a INNER JOIN usuarios b ON b.id = a.id_empresa WHERE a.id = ? AND ((b.tipo = ? AND a.publico = ?) OR (b.id = ?))', [$data['id_curso'], 'administrador', 0, $this->session->userdata('id')])->num_rows();
        $verificacursoliberado = $this->db->query('SELECT * FROM ead_usuarios WHERE id = ?', [$id]);

        if ($data['id_curso'] && $verifcacurso == 0 && $verificacursoliberado->num_rows() == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse treinamento não é válido!']));
        }

        //Verificar quantidade de colaboradores
        foreach ($verificacursoliberado->result() as $row) {
            $permissoes += $row->colaboradores_maximo;
            $total += $this->db->query('SELECT * FROM ead_usuarios WHERE id_usuario IN (SELECT id FROM usuarios WHERE id_empresa = ? OR id = ?) AND id_curso = ?', [$this->session->userdata('id'), $this->session->userdata('id'), $data['id_curso']])->num_rows();
        }

        $total -= 1;

        if ($data['id_curso'] && $permissoes <> 0 && $total >= $permissoes) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Número máximo de colaboradores excede ao limite contratado, para aumentar este número contate o gestor da plataforma via "Fale Conosco" ou envie um email para contato@peoplenetcorp.com.br']));
        }

        $verificacursofuncionario = $this->db->query('SELECT id_curso FROM ead_usuarios WHERE id = ?', [$id])->row();

        if ($verificacursofuncionario->id_curso != $data['id_curso']) {
            $data['data_cadastro'] = mdate('%Y-%m-%d %H:%i:%s');
        }

        if (!$this->db->query($this->db->update_string('ead_usuarios', $data, ['id' => $id]))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar edição de treinamento para funcionário, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Edição de treinamento para funcionário efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('ead/cursos_funcionario/index/' . $data['id_usuario'])]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $id = $this->input->post('id');
        $status = $this->db->delete('ead_usuarios', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function enviar_email()
    {
        $idUsuario = $this->input->post('id');
        $mensagem = $this->input->post('mensagem');

        $this->load->helper(['date']);

        $email['titulo'] = 'E-mail de convocação para Treinamentoo';
        $email['id_remetente'] = $this->session->userdata('id');
        $email['data_cadastro'] = mdate('%Y-%m-%d %H:%i:%s');

        $status = true;

        $qb = $this->db
            ->select('a.id_usuario, b.nome, b.email')
            ->select("DATE_FORMAT(MIN(a.data_inicio), '%d/%m/%Y') AS data_inicio", false)
            ->join('usuarios b', 'b.id = a.id_usuario');
        if ($idUsuario) {
            $qb->where('a.id_usuario', $idUsuario);
        }
        $destinatarios = $qb
            ->where('a.data_maxima <= NOW()')
            ->group_by('a.id_usuario')
            ->get('ead_usuarios a')
            ->result();

        $remetente = $this->db
            ->select('a.nome, a.email, IFNULL(b.email, a.email) AS email_empresa', false)
            ->join('usuarios b', 'b.id = a.id_empresa', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->get('usuarios a')
            ->row();

        $this->load->library('email');

        foreach ($destinatarios as $destinatario) {
            if ($mensagem) {
                $email['mensagem'] = $mensagem;
            } else {
                $email['mensagem'] = "Caro colaborador, você está convocado para realizar treinamento na data de: $destinatario->data_programada. Favor verificar com o Departamento de Gestão de Pessoas";
            }

            $this->email->from($remetente->email, $remetente->nome);
            $this->email->to($destinatario->email);
            $this->email->cc($remetente->email_empresa);
            $this->email->bcc('contato@rhsuite.com.br');

            $this->email->subject($email['titulo']);
            $this->email->message($email['mensagem']);

            if ($this->email->send()) {
                $email['id_destinatario'] = $destinatario->id_usuario;
                $this->db->query($this->db->insert_string('mensagens_recebidas', $email));
                $this->db->query($this->db->insert_string('mensagens_enviadas', $email));
            } else {
                $status = false;
            }

            $this->email->clear();
        }

        echo json_encode(['status' => $status]);
    }
}
