<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cursos extends MY_Controller
{
    public function index()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $qb = $this->db->select('categoria');
        if ($this->session->userdata('tipo') == 'empresa') {
            $qb->where('id_empresa', $this->session->userdata('id'));
        }
        $categorias = $qb
            ->where('CHAR_LENGTH(categoria) >', 0)
            ->group_by('categoria')
            ->get('ead_cursos')
            ->result();

        $data['categorias'] = ['' => 'Todas as categorias'];
        foreach ($categorias as $categoria) {
            $data['categorias'][$categoria->categoria] = $categoria->categoria;
        }

        $qb = $this->db->select('area_conhecimento');
        if ($this->session->userdata('tipo') == 'empresa') {
            $qb->where('id_empresa', $this->session->userdata('id'));
        }
        $areas = $qb
            ->where('CHAR_LENGTH(area_conhecimento) >', 0)
            ->group_by('area_conhecimento')
            ->get('ead_cursos')
            ->result();

        $data['areas_conhecimento'] = ['' => 'Todas as áreas de conhecimeto'];
        foreach ($areas as $area) {
            $data['areas_conhecimento'][$area->area_conhecimento] = $area->area_conhecimento;
        }

        $data['tipo'] = [
            '' => 'Todos os tipos',
            '1' => 'Desenvolvido',
            '2' => 'Gratuito',
            '3' => 'Comprado',
            '4' => 'À venda',
        ];

        $data['publico'] = [
            '' => 'Todos os acessos',
            '0' => 'Oculto',
            '1' => 'Público',
        ];

        $this->load->view('ead/cursos', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $post = $this->input->post();

        $sql = "SELECT CASE a.publico WHEN 1 THEN 'Público' ELSE 'Oculto' END AS publico,
                       CASE WHEN a.id_empresa = {$this->session->userdata('id')} THEN 'Desenvolvido' 
                            WHEN b.tipo = 'Administrador' AND a.publico = 1 THEN 'Gratuito'
                            WHEN COUNT(d.id) > 0 THEN 'Comprado' 
                            ELSE 'À venda' END AS tipo,
                        a.nome,
                        a.id,
                        a.id_empresa,
                        a.status,
                        COUNT(c.id) AS qtde_paginas,
                        COUNT(d.id) AS tipo_curso
                FROM ead_cursos a
                INNER JOIN usuarios b ON
                            b.id = a.id_empresa
                LEFT JOIN ead_cursos_paginas c ON
                            c.id_curso = a.id
                LEFT JOIN ead_usuarios d ON
                        d.id_curso = a.id AND
                        d.id_usuario = {$this->session->userdata('id')}
                WHERE a.id_empresa = {$this->session->userdata('empresa')}";
        if (!empty($post['publico']) and $this->session->userdata('tipo') == 'administrador') {
            $sql .= " AND a.publico = '{$post['publico']}'";
        }
        if (!empty($post['tipo']) and $this->session->userdata('tipo') == 'empresa') {
            switch ($post['tipo']) {
                case '1':
                    $sql .= " AND a.id_empresa = {$this->session->userdata('id')}";
                    break;
                case '2':
                    $sql .= " AND a.id_empresa != {$this->session->userdata('id')} AND b.tipo = 'Administrador' AND a.publico = 1";
                    break;
                case '3':
                    $sql .= " AND NOT (a.id_empresa = {$this->session->userdata('id')} OR b.tipo = 'Administrador' AND a.publico = 1) AND d.id IS NOT NULL";
                    break;
                case '4':
                    $sql .= " AND NOT (a.id_empresa = {$this->session->userdata('id')} OR b.tipo = 'Administrador' AND a.publico = 1) AND d.id IS NULL";
            }
        }
        if ($post['categoria']) {
            $sql .= " AND a.categoria = '{$post['categoria']}'";
        }
        if ($post['area_conhecimento']) {
            $sql .= " AND a.area_conhecimento = '{$post['area_conhecimento']}'";
        }
        $sql .= ' GROUP BY a.id';

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $acoes = '';
            if ($this->session->userdata('tipo') == 'administrador' || $row->id_empresa == $this->session->userdata('id')) {
                $acoes .= '
                           <a class="btn btn-primary btn-sm" href="' . site_url('ead/cursos/editar/' . $row->id) . '"><i class="glyphicon glyphicon-pencil"></i> </a>
                           <a class="btn btn-success btn-sm" href="' . site_url('ead/pagina_curso/index/' . $row->id) . '"><i class="fa fa-file-text"></i> Páginas</a>
                           <button class="btn btn-info btn-sm" onclick="copiaCursos(\'' . $row->id . '\')"><i class="fa fa-copy"></i> Copiar</button>';
                if ($row->status == 1) {
                    $acoes .= '
                               <button class="btn btn-warning btn-sm" onclick="statusCursos(0, \'' . $row->id . '\')"><i class="fa fa-eye-slash"></i> Ocultar&nbsp;</button>';
                } else {
                    $acoes .= '
                               <button class="btn btn-success btn-sm" onclick="statusCursos(1, \'' . $row->id . '\')"><i class="fa fa-eye"></i> Publicar</button>';
                }
                if ($row->qtde_paginas > 0) {
                    $acoes .= '
                               <a class="btn btn-info btn-sm" href="' . site_url('ead/cursos/preview/' . $row->id) . '" target="_blank" ><i class="glyphicon glyphicon-eye-open"></i> Preview</a>';
                } else {
                    $acoes .= '
                               <button class="btn btn-info btn-sm disabled"><i class="glyphicon glyphicon-eye-open"></i> Preview</button>';
                }
                $acoes .= '
                           <button class="btn btn-danger btn-sm excluir" onclick="ajaxDelete(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i> </button>';
            } elseif ($row->tipo_curso > 0) {
                $acoes .= '
                           <button class="btn btn-default btn-sm" onclick="detalhesCursos(\'' . $row->id . '\')" style="background-color: #3F5AA5;">
                                <i class="glyphicon glyphicon-list"></i> Ficha do treinamento
                           </button>';
            } elseif ($row->tipo_curso == 0) {
                $acoes .= '
                           <button class="btn btn-default btn-sm" onclick="detalhesCursos(\'' . $row->id . '\')" style="background-color: #3F5AA5;">
                                <i class="glyphicon glyphicon-list"></i> Ficha do treinamento
                           </button>
                           <button class="btn btn-default btn-sm" onclick="solicitaCursos(\'' . $row->id . '\')" style="background-color: #B40ECF;">
                                <i class="fa fa-shopping-cart"></i> Comprar
                           </button>';
            } else {
                $acoes .= '<p>-</p>';
            }
            $data[] = [
                $row->publico,
                $row->tipo,
                $row->nome,
                $acoes,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function novo()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $this->load->view('ead/novo_curso');
    }

    //--------------------------------------------------------------------

    public function ajax_categorias()
    {
        $arrJson = [];
        $categoria = $this->input->get('termo');
        # Verifica se GET está vazio
        if ($categoria) {
            $query = $this->db->query("(SELECT categoria FROM ead_cursos WHERE categoria LIKE '$categoria%' AND categoria IS NOT NULL GROUP BY categoria) UNION (SELECT nome AS categoria FROM ead_categorias) ORDER BY categoria")->result();
            foreach ($query as $row) {
                array_push($arrJson, $row->categoria);
            }
        }

        echo json_encode($arrJson);
    }

    //--------------------------------------------------------------------

    public function ajax_area_conhecimento()
    {
        $arrJson = [];
        $areaConhecimento = $this->input->get('termo');
        # Verifica se GET está vazio
        if ($areaConhecimento) {
            $query = $this->db->query("(SELECT area_conhecimento FROM ead_cursos WHERE area_conhecimento LIKE '$areaConhecimento%' AND area_conhecimento IS NOT NULL GROUP BY area_conhecimento) UNION (SELECT nome AS area_conhecimento FROM ead_areas_conhecimento) ORDER BY area_conhecimento")->result();
            foreach ($query as $row) {
                array_push($arrJson, $row->area_conhecimento);
            }
        }

        echo json_encode($arrJson);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
        }

        # Variaveis do post
        $data = $this->input->post();
        if (isset($data['peoplenet_token'])) {
            unset($data['peoplenet_token']);
        }
        if (isset($data['submit'])) {
            unset($data['submit']);
        }

        $data['id_empresa'] = $this->session->userdata('id');

        $data['data_cadastro'] = mdate('%Y-%m-%d %H:%i:%s');

        if (isset($_FILES) && !empty($_FILES)) {
            if ($_FILES['foto_consultor']['error'] == 0) {
                $config['upload_path'] = './imagens/usuarios/';
                $config['allowed_types'] = 'gif|jpg|png';
                $config['file_name'] = utf8_decode($_FILES['foto_consultor']['name']);

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto_consultor')) {
                    $foto = $this->upload->data();
                    $data['foto_consultor'] = utf8_encode($foto['file_name']);
                }
            }

            if ($_FILES['foto_treinamento']['error'] == 0) {
                $config['upload_path'] = './imagens/usuarios/';
                $config['allowed_types'] = 'gif|jpg|png';
                $config['file_name'] = utf8_decode($_FILES['foto_treinamento']['name']);

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto_treinamento')) {
                    $foto = $this->upload->data();
                    $data['foto_treinamento'] = utf8_encode($foto['file_name']);
                }
            }
        }

        $data['publico'] = $data['publico'] ?? 0;
        # Validação
        if ($data['nome'] == '') {
            $name = ucfirst(str_replace('_', ' ', $data['nome']));
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "' . $name . '" não pode ficar em branco']));
        }
        if (!$this->db->query($this->db->insert_string('ead_cursos', $data))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro de curso, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de curso efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('ead/cursos')]);
    }

    //--------------------------------------------------------------------

    public function editar()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $curso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$this->uri->rsegment(3)])->row();

        $usuarios = $this->db->query("SELECT * FROM usuarios WHERE tipo IN ('administrador', 'empresa') ORDER BY tipo ASC");

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->id_empresa != $this->session->userdata('id')) {
                redirect(site_url('ead/cursos'));
            }
        }

        $data['row'] = $curso;
        $data['usuarios'] = $usuarios;

        $this->load->view('ead/editar_curso', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
        }

        # Variaveis do post
        $data = $this->input->post();
        if (isset($data['peoplenet_token'])) {
            unset($data['peoplenet_token']);
        }
        if (isset($data['submit'])) {
            unset($data['submit']);
        }
        $data['publico'] = 0;
        $data['gratuito'] = 0;
        $data['id'] = base64_decode($data['id']);

        $curso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$data['id']])->row();
        $data['foto_consultor'] = $curso->foto_consultor;
        $data['foto_treinamento'] = $curso->foto_treinamento;

        if ($this->session->userdata('tipo') == 'administrador') {
            if ($curso->id_empresa != $this->session->userdata('id')) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
            }
        }

        $data['data_editado'] = mdate('%Y-%m-%d %H:%i:%s');

        if (isset($_FILES['foto_consultor'])) {
            if (isset($_FILES['foto_consultor']['name'])) {
                $config['upload_path'] = './imagens/usuarios/';
                $config['allowed_types'] = 'gif|jpg|png';
                $config['file_name'] = utf8_decode($_FILES['foto_consultor']['name']);

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto_consultor')) {
                    $foto = $this->upload->data();
                    $data['foto_consultor'] = utf8_encode($foto['file_name']);
                } else {
                    exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
                }
            }

            if (isset($_FILES['foto_treinamento']['name'])) {
                $config['upload_path'] = './imagens/usuarios/';
                $config['allowed_types'] = 'gif|jpg|png';
                $config['file_name'] = utf8_decode($_FILES['foto_treinamento']['name']);

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto_treinamento')) {
                    $foto = $this->upload->data();
                    $data['foto_treinamento'] = utf8_encode($foto['file_name']);
                } else {
                    exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
                }
            }
        }

        # Validação
        if ($data['nome'] == '') {
            $name = ucfirst(str_replace('-', ' ', $data['nome']));
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "' . $name . '" não pode ficar em branco']));
        }

        //Caso for administrador, verifica o usuário
        if ($this->session->userdata('tipo') == 'administrador') {
            # Validação usuario
            if ($data['id_empresa'] > 0) {
                $usuario = $this->db->query('SELECT tipo FROM usuarios WHERE id = ?', $data['id_empresa']);

                if ($usuario->num_rows() < 1) {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'O campo usuário não pode ficar em branco']));
                }
            } else {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo usuário não pode ficar em branco']));
            }
        }

        if (!$this->db->where('id', $data['id'])->update('ead_cursos', $data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar curso, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Curso editado com sucesso', 'redireciona' => 1, 'pagina' => site_url('ead/cursos')]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $id = $this->input->post('id');

        # Testa a exclusão do curso antes da exclusão dos arquivos nas páginas do mesmo
        $this->db->trans_start(true);
        $delete = "DELETE FROM ead_cursos WHERE id = '$id'";
        if ($this->session->userdata('tipo') == 'empresa') {
            $delete .= " AND id_empresa = {$this->session->userdata('id')}";
        }
        $this->db->query($delete);
        $this->db->trans_complete();
        if ($this->db->trans_status() === false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Não foi possível excluir o curso']));
        }
        $this->db->trans_off();

        $sql = "(SELECT 'arquivos/pdf/' AS dir, 
                        pdf AS arquivo
                 FROM ead_cursos_paginas
                 WHERE id_curso = '$id' AND 
                       CHAR_LENGTH(pdf) > 0
                 GROUP BY pdf
                 HAVING COUNT(pdf) = 1)
                UNION
                (SELECT 'arquivos/media/' AS dir, 
                        audio AS arquivo
                 FROM ead_cursos_paginas
                 WHERE id_curso = '$id' AND 
                       CHAR_LENGTH(audio) > 0
                 GROUP BY audio
                 HAVING COUNT(audio) = 1)
                UNION
                (SELECT 'arquivos/media/' AS dir, 
                        video AS arquivo
                 FROM ead_cursos_paginas
                 WHERE id_curso = '$id' AND 
                       CHAR_LENGTH(video) > 0
                 GROUP BY video
                 HAVING COUNT(video) = 1)";
        $rows = $this->db->query($sql)->result();
        foreach ($rows as $row) {
            if (file_exists($row->dir . $row->arquivo)) {
                unlink($row->dir . $row->arquivo);
            }
        }

        $this->db->query($delete);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function duplicar()
    {
        $id = $this->input->post('id');

        $data = $this->db
            ->get_where('ead_cursos', ['id' => $id])
            ->row_array();

        if (empty($data)) {
            exit(json_encode(['status' => 'O curso não pode ser copiado']));
        }

        # Copiar curso
        $count = $this->db
            ->get_where('ead_cursos', ['id_copia' => $data['id']])
            ->num_rows();

        $data['nome'] .= ' (cópia' . ($count > 0 ? " $count" : '') . ')';
        $data['id_copia'] = $data['id'];
        unset($data['id']);
        $this->db->insert('ead_cursos', $data);
        $novoId = $this->db->insert_id();

        # Copiar páginas

        $colunasPaginas = $this->db->list_fields('ead_cursos_paginas');
        $paginas = array_combine($colunasPaginas, $colunasPaginas);
        $paginas['id_curso'] = $novoId . ' AS id_curso';
        $paginas['id_copia'] = 'id AS id_copia';
        unset($paginas['id']);

        $rows = $this->db
            ->select(implode(', ', $paginas), false)
            ->where('id_curso', $id)
            ->get('ead_cursos_paginas')
            ->result_array();

        $colunasQuestoes = $this->db->list_fields('ead_cursos_questoes');
        $questoes = array_combine($colunasQuestoes, $colunasQuestoes);
        foreach ($questoes as $k => $questao) {
            $questoes[$k] = 'c.' . $questao;
        }
        $questoes['id_copia'] = 'c.id AS id_copia';
        unset($questoes['id']);

        foreach ($rows as $row) {
            $this->db->insert('ead_cursos_paginas', $row);
            $idPaginaCopia = $this->db->insert_id();
            $questoes['id_pagina'] = "$idPaginaCopia AS id_pagina";

            $rows2 = $this->db
                ->select(implode(', ', $questoes), false)
                ->join('ead_cursos_paginas b', 'b.id = a.id_copia')
                ->join('ead_cursos_questoes c', 'c.id_pagina = b.id')
                ->where('a.id', $idPaginaCopia)
                ->get('ead_cursos_paginas a')
                ->result_array();

            foreach ($rows2 as $row2) {
                $this->db->insert('ead_cursos_questoes', $row2);
                $idQuestaoCopia = $this->db->insert_id();

                $rows3 = $this->db
                    ->select('a.id AS id_questao, c.alternativa, c.peso, c.id AS id_copia')
                    ->join('ead_cursos_questoes b', 'b.id = a.id_copia')
                    ->join('ead_cursos_alternativas c', 'c.id_questao = b.id')
                    ->where('a.id', $idQuestaoCopia)
                    ->get('ead_cursos_questoes a')
                    ->result_array();

                if ($rows3) {
                    $this->db->insert_batch('ead_cursos_alternativas', $rows3);
                }
            }
        }

        echo json_encode(['status' => 'sucesso']);
    }

    //--------------------------------------------------------------------

    public function status(string $status = null, string $id = null)
    {
        $row = $this->db
            ->get_where('ead_cursos', ['id' => $id])
            ->row();

        if ($row && $status >= 0) {
            # Verifica a permissão do usuário
            if ($row->id_empresa == $this->session->userdata('id') || $this->session->userdata('tipo') == 'administrador') {
                # Alterar o status no banco
                $this->db->query('UPDATE ead_cursos SET status = ? WHERE id = ?', [$status, $id]);
            } else {
                exit(json_encode("Você não possui permissão para essa alteração.\nPor favor, entre em contato com o administrador do sistema"));
            }
        } else {
            exit(json_encode("Erro ao localizar o treinamento.\nPor favor, entre em contato com o administrador do sistema"));
        }

        echo json_encode('sucesso');
    }

    //--------------------------------------------------------------------

    public function disponiveis()
    {
        if (!in_array($this->session->userdata('tipo'), ['funcionario', 'selecionador'])) {
            redirect(site_url('home'));
        }

        $sqlCategorias = "SELECT DISTINCT(a.categoria)
                           FROM ead_cursos a 
                           INNER JOIN usuarios b ON 
                                      b.id = a.id_empresa
                           LEFT JOIN ead_usuarios c ON 
                                     c.id_curso = a.id AND 
                                     c.id_usuario = {$this->session->userdata('id')}
                           WHERE a.status = 1 AND 
                                 (a.publico = 1 OR b.tipo = 'administrador') AND 
                                 c.id IS NULL AND 
                                 CHAR_LENGTH(a.categoria) > 0
                           ORDER BY a.categoria";
        $data['categorias'] = $this->db->query($sqlCategorias)->result();

        $sqlAreasConhecimento = "SELECT DISTINCT(a.area_conhecimento)
                                   FROM ead_cursos a 
                                   INNER JOIN usuarios b ON 
                                              b.id = a.id_empresa
                                   LEFT JOIN ead_usuarios c ON 
                                             c.id_curso = a.id AND 
                                             c.id_usuario = {$this->session->userdata('id')}
                                   WHERE a.status = 1 AND 
                                         (a.publico = 1 OR b.tipo = 'administrador') AND 
                                         c.id IS NULL AND 
                                         CHAR_LENGTH(a.area_conhecimento) > 0
                                   ORDER BY a.area_conhecimento";
        $data['areas_conhecimento'] = $this->db->query($sqlAreasConhecimento)->result();

        $this->load->view('ead/solicitar_cursos', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_disponiveis()
    {
        if (!in_array($this->session->userdata('tipo'), ['funcionario', 'selecionador'])) {
            redirect(site_url('home'));
        }

        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db
            ->select('a.nome, a.id, a.categoria, a.area_conhecimento')
            ->join('usuarios b', 'b.id = a.id_empresa', 'left')
            ->join('ead_usuarios c', "c.id_curso = a.id AND c.id_usuario = {$this->session->userdata('id')}", 'left', false)
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where_in('a.status', [1, 3])
            ->group_start()
            ->where('a.publico', 1)
            ->or_where('b.tipo', 'administrador')
            ->group_end();
        if ($busca['categoria']) {
            $qb->where('a.categoria', $busca['categoria']);
        }
        if ($busca['area_conhecimento']) {
            $qb->where('a.area_conhecimento', $busca['area_conhecimento']);
        }
        $query = $qb->get('ead_cursos a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                '<button class="btn btn-warning btn-sm" onclick="detalhesCursos(\'' . $row->id . '\')">
                    <i class="glyphicon glyphicon-align-justify"></i> Ficha do treinamento
                </button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function detalhes(string $id = null) #solicitação/detalhes
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        $curso = $this->db
            ->get_where('ead_cursos', ['id' => $id])
            ->row();

        if (empty($curso)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O id do curso não foi enviado']));
        }

        $genericas = null;
        $especificas = null;
        $comportamentais = null;
        $imagem = 'https://www.placehold.it/300x200/EFEFEF/AAAAAA&amp;text=sem+imagem';
        if (self::url_exists(base_url('imagens/usuarios/' . $curso->foto_treinamento))) {
            $imagem = base_url('imagens/usuarios/' . $curso->foto_treinamento);
        }
        $imagemConsultor = 'https://www.placehold.it/300x200/EFEFEF/AAAAAA&amp;text=sem+imagem';
        if (self::url_exists(base_url('imagens/usuarios/' . $curso->foto_consultor))) {
            $imagemConsultor = base_url('imagens/usuarios/' . $curso->foto_consultor);
        }

        $curso->objetivos = nl2br($curso->objetivos);
        $curso->descricao = nl2br($curso->descricao);
        $curso->curriculo = nl2br($curso->curriculo);

        $cpGenericas = explode(',', $curso->competencias_genericas);
        foreach ($cpGenericas as $valor) {
            $genericas .= "<p>$valor</p>";
        }

        $cpEspecificas = explode(',', $curso->competencias_especificas);
        foreach ($cpEspecificas as $valor) {
            $especificas .= "<p>$valor</p>";
        }

        $cpComportamentais = explode(',', $curso->competencias_comportamentais);
        foreach ($cpComportamentais as $valor) {
            $comportamentais .= "<p>$valor</p>";
        }

        $html = "
                <div class='row'>
                    <div class='col-md-9' style='border-right: 1px solid #EEE;'>
                        <div class='row'>
                            <div class='col-md-3'>
                                <img src='$imagem' alt='' class='img-responsive img-thumbnail'>
                            </div>
                            <div class='col-md-8'>
                                <h3>$curso->nome</h3>
                                <p>
                                    <p style='font-weight: bolder;'>Objetivos</p>
                                $curso->objetivos
                                </p>
                            </div>
                          </div>
                          <hr />
                          <div class='row'>
                            <h4 style='margin-left: 1%;'>Competências</h4>
                            <div class='col-md-4'>
                                <p>
                                    <p style='font-weight: bolder;'>Técnicas Genéricas</p>
                                    $genericas
                                    <br />
                                </p>
                            </div>
                            <div class='col-md-4'>
                                <p>
                                    <p style='font-weight: bolder;'>Técnicas Específicas</p>
                                    $especificas
                                    <br />
                                </p>
                            </div>
                            <div class='col-md-4'>
                                <p>
                                    <p style='font-weight: bolder;'>Comportamentais</p>
                                    $comportamentais
                                    <br />
                                </p>
                            </div>
                          </div>
                          <hr />
                          <div class='row'>
                            <div class='col-md-6' style='border-right: 1px solid #EEE;'>
                                <p>
                                    <p style='font-weight: bolder;'>Pré-Requisitos</p>
                                    $curso->pre_requisitos
                                </p>
                            </div>
                            <div class='col-md-3'>
                                <p>
                                    <p style='font-weight: bolder;'>Carga Horária (Horas)</p>
                                    $curso->horas_duracao
                                </p>
                            </div>
                          </div>
                          <hr style='margin-bottom: 0;'/>
                          <div class='row'>
                            <div class='col-md-9'>
                                <p>
                                    <p style='font-weight: bolder;'>Programa do Treinamento</p>
                                    $curso->descricao
                                </p>
                            </div>
                          </div>
                    </div>
                    <div class='col-md-3'>
                        <div class='row'>
                            <h4 style='margin-left: 4%;'>Dados do Consultor</h4>
                            <div class='col-md-12'>
                                <img src='$imagemConsultor' alt='' class='img-responsive img-thumbnail'>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-md-12' style='text-align: justify;'>
                                    <p>
                                        <p style='font-weight: bolder;'>Currículo</p>
                                        $curso->curriculo
                                    </p>
                            </div>
                        </div>
                    </div>
                </div>
                ";

        echo json_encode($html);
    }

    //--------------------------------------------------------------------

    public function solicitar()
    {
        $id = $this->input->post('id');

        $curso = $this->db
            ->select('a.*, b.tipo', false)
            ->join('usuarios b', 'b.id = a.id_empresa')
            ->get_where('ead_cursos a', ['a.id' => $id])
            ->row();

        $sucesso = 0;
        $this->load->helper('phpmailer');
        if ($this->session->userdata('tipo') == 'empresa') {

            if ($curso->tipo != 'administrador') {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
            }

            $administradores = $this->db->query('SELECT * FROM usuarios WHERE tipo = ?', ['administrador']);
            foreach ($administradores->result() as $row) {

                $nome = $row->nome;
                $email = $row->email;

                $assunto = 'LMS - Solicitação de curso';
                $mensagem = "<div style='text-align: center'>
                <h1>LMS</h1>
                </div>
                <hr />
                <p>Prezado(a) $nome,</p>
                <p>Foi solicitado um curso, segue abaixo os dados da empresa e do curso solicitado.</p>
                <p><strong>Empresa:</strong> {$this->session->userdata('nome')} - {$this->session->userdata('email')}</p>
                <p><strong>Curso:</strong> $curso->nome</p>";

                if (mail($email, $assunto, $mensagem)) {
                    $sucesso = 1;
                }
            }
        } elseif (in_array($this->session->userdata('tipo'), ['funcionario', 'selecionador'])) {
            $usuario = $this->db->query('SELECT * FROM usuarios WHERE id = ?', [$this->session->userdata('id')])->row();
            $empresa = $this->db->query('SELECT * FROM usuarios WHERE id = ?', [$usuario->id_empresa])->row();

            if ($curso->tipo != 'administrador' && $curso->id_empresa != $usuario->id_empresa) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
            }

            $nome = $empresa->nome;
            $email = $empresa->email;

            $assunto = 'LMS - Solicitação de curso';
            $mensagem = "<div style='text-align: center'>
                <h1>LMS</h1>
                </div>
                <hr />
                <p>Prezado(a) $nome,</p>
                <p>Foi solicitado um curso, segue abaixo os dados do funcionário e do curso solicitado.</p>
                <p><strong>Funcionário:</strong> {$this->session->userdata('nome')} - {$this->session->userdata('email')}</p>
                <p><strong>Curso:</strong> $curso->nome</p>";

            if (mail($email, $assunto, $mensagem)) {
                $sucesso = 1;
            }
        }

        if (!$sucesso) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao solicitar treinamento, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Solicitação de <strong>' . $curso->nome . '</strong> realizada com sucesso ao administrador da plataforma. <br>Em breve entraremos em contato para a liberação do treinamento.']);
    }

    //--------------------------------------------------------------------

    public function preview()
    {
        $curso = $this->db
            ->select('a.id, a.nome, MIN(b.ordem) AS primeira_pagina, MAX(b.ordem) AS ultima_pagina')
            ->join('ead_cursos_paginas b', 'b.id_curso = a.id')
            ->where('a.id', $this->uri->rsegment(3, 0))
            ->where('a.id_empresa', $this->session->userdata('id'))
            ->get('ead_cursos a')
            ->row();

        if (empty($curso)) {
            redirect(site_url('ead/treinamento'));
        }

        $paginaAtual = $this->db
            ->where('a.id_curso', $curso->id)
            ->where('a.ordem', $this->uri->rsegment(4, 0))
            ->get('ead_cursos_paginas a')
            ->row();

        switch ($paginaAtual->modulo) {
            case 'quiz':
            case 'atividades':
                $qb = $this->db
                    ->select('a.*, null AS alternativas', false)
                    ->join('ead_cursos_paginas b', 'b.id = a.id_pagina')
                    ->where('b.id', $paginaAtual->id);
                if ($paginaAtual->aleatorizacao == 'T' || $paginaAtual->aleatorizacao == 'P') {
                    $qb->order_by('rand()');
                } else {
                    $qb->order_by('a.id', 'asc');
                }
                $perguntas = $qb
                    ->get('ead_cursos_questoes a')
                    ->result();

                foreach ($perguntas as $pergunta) {
                    $qb = $this->db
                        ->select('a.*')
                        ->join('ead_cursos_questoes b', 'b.id = a.id_questao')
                        ->where('b.id', $pergunta->id);
                    if ($paginaAtual->aleatorizacao == 'T' || $paginaAtual->aleatorizacao == 'A') {
                        $qb->order_by('rand()');
                    } else {
                        $qb->order_by('a.id', 'asc');
                    }
                    $pergunta->alternativas = $qb
                        ->get('ead_cursos_alternativas a')
                        ->result();
                }

                $data['perguntas'] = $perguntas;
                break;
            case 'url':
                $data['url_final'] = $paginaAtual->url;

                switch ($paginaAtual->url) {
                    # Youtube novo
                    case strpos($paginaAtual->url, 'youtube') > 0:
                        $urlVideo = explode('?v=', $paginaAtual->url);
                        $data['url_final'] = 'https://www.youtube.com/embed/' . $urlVideo[1] . '?enablejsapi=1';
                        break;
                    # Vimeo
                    case strpos($paginaAtual->url, 'vimeo') > 0:
                        $urlVideo = explode('/', $paginaAtual->url);
                        $data['url_final'] = 'https://player.vimeo.com/video/' . $urlVideo[3];
                        break;
                }
                break;
            case 'mapas':
            case 'simuladores':
            case 'aula-digital':
            case 'jogos':
            case 'livros-digitais':
            case 'infograficos':
            case 'experimentos':
            case 'softwares':
            case 'audios':
            case 'multimidia':
            case 'links-externos':
                $data['biblioteca'] = $this->db
                    ->get_where('biblioteca', ['id' => $paginaAtual->biblioteca])
                    ->row();
        }

        $data['curso'] = $curso;
        $data['paginaatual'] = $paginaAtual;
        $data['andamento'] = 100;

        $data['paginas'] = $this->db
            ->select('id, ordem, titulo')
            ->where('id_curso', $curso->id)
            ->get('ead_cursos_paginas')
            ->result();

        $this->load->view('ead/preview_curso', $data);
    }
}
