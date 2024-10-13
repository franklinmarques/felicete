<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pagina_curso extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $curso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$this->uri->rsegment(3)])->row();

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->id_empresa != $this->session->userdata('id')) {
                redirect(site_url('ead/cursos'));
            }
        }

        $data['row'] = $this->db->query('SELECT a.*, COUNT(b.id) AS qtde_paginas FROM ead_cursos a INNER JOIN ead_cursos_paginas b ON b.id_curso = a.id WHERE a.id = ?', [$this->uri->rsegment(3)])->row();

        $this->load->view('ead/paginas_curso', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $idCurso = $this->input->post('id');

        $sql = "SELECT a.ordem,
                       a.titulo,
                       a.id
                FROM ead_cursos_paginas a
                INNER JOIN ead_cursos b ON
                           b.id = a.id_curso
                WHERE b.id_empresa = {$this->session->userdata('empresa')} AND
                      a.id_curso = '$idCurso'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->ordem,
                $row->titulo,
                '<a class="btn btn-primary btn-sm" href="' . site_url('ead/pagina_curso/editar/' . $row->id) . '"><i class="glyphicon glyphicon-pencil"></i></a>
                 <a class="btn btn-success btn-sm" href="' . site_url('ead/pagina_curso/preview/' . $row->id) . '"><i class="glyphicon glyphicon-eye-open"></i> Preview</a>
                 <button class="btn btn-info btn-sm" onclick="copiar(\'' . $row->id . '\')"><i class="fa fa-copy"></i> Copiar</button>
                 <button class="btn btn-danger btn-sm excluir" onclick="ajaxDelete(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_questoes(string $idPagina = null)
    {
        $post = $this->input->post();
        $questoesAdd = json_decode($post['questoes_add'] ?? '[]', true);
        $questoesRemove = json_decode($post['questoes_remove'] ?? '[]', true);
        $arrAdd = [];

        if ($questoesAdd) {
            foreach ($questoesAdd as $questaoAdd) {
                $arrAdd[] = $questaoAdd['id'];
            }
        }
        if ($questoesRemove) {
            $arrAdd = array_merge($arrAdd, $questoesRemove);
        }
        $idQuestoes = implode(', ', array_filter($arrAdd));

        $sql = "SELECT a.nome,
                       b.nome AS modelo,
                       a.id,
                       NULL AS row
                FROM ead_cursos_questoes a 
                LEFT JOIN biblioteca_questoes b ON
                        b.id = a.id_biblioteca
                WHERE a.id_pagina = '$idPagina'";
        if ($idQuestoes) {
            $sql .= " AND a.id NOT IN ($idQuestoes)";
        }

        foreach ($questoesAdd as $questaoAdd) {
            $where = $questaoAdd['id_biblioteca'] ? "= '{$questaoAdd['id_biblioteca']}'" : 'IS NULL';
            $sql .= " UNION
                      SELECT '{$questaoAdd['nome']}' AS nome,
                             (SELECT nome
                              FROM biblioteca_questoes
                              WHERE id $where) AS modelo,
                             0 AS id,
                             '{$questaoAdd['row']}' AS row";
        }

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->row !== null) {
                $acoes = '<button type="button" class="btn btn-sm btn-primary" title="Editar" onclick="editQuestaoRow(\'' . $row->row . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                          <button type="button" class="btn btn-sm btn-danger" title="Excluir" onclick="deleteQuestaoRow(\'' . $row->row . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                          <button type="button" class="btn btn-sm btn-success" title="Editar questão" onclick="editConteudoRow(\'' . $row->row . '\')"><i class="glyphicon glyphicon-pencil"></i> Editar Questão</button>
                          <button type="button" class="btn btn-sm btn-success" title="Editar respostas" onclick="editRespostasRow(\'' . $row->row . '\')"><i class="glyphicon glyphicon-list"></i> Editar respostas</button>';
            } else {
                $acoes = '<button type="button" class="btn btn-sm btn-primary" title="Editar" onclick="editQuestao(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                          <button type="button" class="btn btn-sm btn-danger" title="Excluir" onclick="deleteQuestao(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                          <button type="button" class="btn btn-sm btn-success" title="Editar questão" onclick="editConteudo(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i> Editar Questão</button>
                          <button type="button" class="btn btn-sm btn-success" title="Editar respostas" onclick="editRespostas(\'' . $row->id . '\')"><i class="glyphicon glyphicon-list"></i> Editar respostas</button>';
            }
            $data[] = [
                $row->nome,
                $row->modelo,
                $acoes,
            ];
        }
        $output->data = $data;

        $questoes = $this->db
            ->select('a.id, a.nome')
            ->join('ead_cursos_questoes b', 'b.id_biblioteca = a.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('id'))
            ->where('b.id_pagina', $idPagina)
            ->where('b.id_biblioteca', null)
            ->get('biblioteca_questoes a')
            ->result();

        $options = ['' => 'selecione...'];
        foreach ($questoes as $questao) {
            if (strlen($questao->nome) > 100) {
                $questao->nome = substr($questao->nome, 0, 100) . '...';
            }
            $options[$questao->id] = $questao->nome;
        }
        $output->bibliotecas = $options;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ordenar()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $curso = $this->db->get_where('ead_cursos', ['id' => $this->uri->rsegment(3)])->row();

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->id_empresa != $this->session->userdata('id')) {
                redirect(site_url('ead/cursos'));
            }
        }

        $datas = $this->input->post('table-dnd');
        $oldData = [];
        $newData = [];
        foreach ($datas as $k => $data) {
            $oldData[$k] = $data['oldData'];
            $newData[$data['oldData'] * (-1) - 1] = $data['newData'];
        }

        $this->db
            ->set('ordem', 'ordem * (-1) - 1', false)
            ->where('id_curso', $curso->id)
            ->where_in('ordem', $oldData)
            ->update('ead_cursos_paginas');

        foreach ($newData as $ordemOld => $ordem) {
            $this->db->update('ead_cursos_paginas', ['ordem' => $ordem], ['id_curso' => $curso->id, 'ordem' => $ordemOld]);
        }
    }

    //--------------------------------------------------------------------

    public function preview()
    {
        $aula = $this->db->get_where('ead_cursos_paginas', ['id' => $this->uri->rsegment(3)])->row();

        if ($aula->modulo === 'quiz' || $aula->modulo === 'atividades') {

            $qb = $this->db
                ->select('a.*, null AS alternativas', false)
                ->join('ead_cursos_paginas b', 'b.id = a.id_pagina');
            if ($aula->aleatorizacao == 'T' || $aula->aleatorizacao == 'P') {
                $qb->order_by('rand()');
            } else {
                $qb->order_by('a.id', 'asc');
            }
            $perguntas = $qb
                ->get_where('ead_cursos_questoes a', ['b.id' => $aula->id])
                ->result();

            foreach ($perguntas as $pergunta) {
                $qb = $this->db
                    ->select('a.*')
                    ->join('ead_cursos_questoes b', 'b.id = a.id_questao')
                    ->where('b.id', $pergunta->id);
                if ($aula->aleatorizacao == 'T' || $aula->aleatorizacao == 'A') {
                    $qb->order_by('rand()');
                } else {
                    $qb->order_by('a.id', 'asc');
                }
                $pergunta->alternativas = $qb
                    ->get('ead_cursos_alternativas a')
                    ->result();
            }

            $aula->perguntas = $perguntas;
        }

        switch ($aula->url) {
            case '':
                break;
            case strpos($aula->url, 'youtube') > 0:
                $urlVideo = explode('?v=', $aula->url);
                $aula->url = 'https://www.youtube.com/embed/' . $urlVideo[1] . '?enablejsapi=1';
                break;
            case strpos($aula->url, 'vimeo') > 0:
                $urlVideo = explode('/', $aula->url);
                $aula->url = 'https://player.vimeo.com/video/' . $urlVideo[3];
                break;
        }

        $data['row'] = $aula;
        $data['biblioteca'] = $this->db->get_where('biblioteca', ['id' => $aula->biblioteca])->row();

        $this->load->view('ead/preview_aula', $data);
    }

    //--------------------------------------------------------------------

    public function novo()
    {
        $curso = $this->db->get_where('ead_cursos', ['id' => $this->uri->rsegment(3, 0)])->row();
        if (empty($curso) or !in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->id_empresa != $this->session->userdata('id')) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
            }
        }

        $data['row'] = $curso;

        $idPaginaAprovacao = $this->db
            ->select('id, ordem, titulo')
            ->where('id_curso', $curso->id)
            ->get('ead_cursos_paginas')
            ->result();

        $proximaPagina = [null => 'seguinte...'];
        foreach ($idPaginaAprovacao as $pagina) {
            $proximaPagina[$pagina->id] = $pagina->ordem . ' - ' . $pagina->titulo;
        }

        $data['row']->proxima_pagina = $proximaPagina;

        $data['categoria'] = $this->db->query('SELECT * FROM categoria ORDER BY id ASC');

        $qb = $this->db
            ->select('id, nome');
        if ($this->session->userdata('tipo') == 'empresa') {
            $qb->where('id_empresa', $this->session->userdata('id'));
        }
        $questoes = $qb
            ->get('biblioteca_questoes')
            ->result();

        $data['questao'] = ['' => 'selecione...'];
        foreach ($questoes as $questao) {
            if (strlen($questao->nome) > 100) {
                $questao->nome = substr($questao->nome, 0, 100) . '...';
            }
            $data['questao'][$questao->id] = $questao->nome;
        }

        $this->load->view('ead/nova_pagina_curso', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        @ini_set('upload_max_filesize', '100M');
        @ini_set('post_max_size', '100M');
        @ini_set('max_execution_time', '300');

        header('Content-type: text/json');
        $this->load->helper(['date']);

        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!"']));
        }

        $qb = $this->db
            ->select('a.id AS id_curso')
            ->select('CASE WHEN max(b.ordem) IS NULL THEN 0 ELSE max(b.ordem) + 1 END AS ordem', false)
            ->join('ead_cursos_paginas b', 'b.id_curso = a.id', 'left')
            ->join('usuarios c', 'c.id = a.id_empresa')
            ->where('a.id', $this->input->post('id_curso'));
        if ($this->session->userdata('tipo') != 'administrador') {
            $qb->where('c.id', $this->session->userdata('id'));
        }
        $pagina = $qb->get('ead_cursos a')->row();

        if (empty($pagina)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao acessar a página!']));
        }

        if (!empty($_FILES['arquivo_audio'])) {
            $config['upload_path'] = './arquivos/media/';
            $config['allowed_types'] = '*';
            $config['file_name'] = utf8_decode($_FILES['arquivo_audio']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('arquivo_audio')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $arquivo = $this->upload->data();
            $audio = utf8_encode($arquivo['file_name']);
        } elseif ($this->input->post('gravacao_audio')) {
            $audio = $this->input->post('gravacao_audio');
        } else {
            $audio = null;
        }

        $data = [
            'id_curso' => $pagina->id_curso,
            'ordem' => $pagina->ordem,
            'modulo' => $this->input->post('modulo'),
            'titulo' => $this->input->post('titulo'),
            'conteudo' => null,
            'pdf' => null,
            'url' => null,
            'arquivo_video' => null,
            'categoria_biblioteca' => null,
            'titulo_biblioteca' => null,
            'tags_biblioteca' => null,
            'biblioteca' => null,
            'audio' => $audio,
            'video' => $this->input->post('arquivo_video'),
            'autoplay' => (bool)$this->input->post('autoplay'),
            'nota_corte' => null,
            'id_pagina_aprovacao' => null,
            'id_pagina_reprovacao' => null,
            'aleatorizacao' => null,
            'data_cadastro' => mdate('%Y-%m-%d %H:%i:%s'),
        ];

        if (empty($data['titulo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Título" não pode ficar em branco']));
        }

        $questoesAdd = null;

        switch ($data['modulo']) {
            case '':
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Módulo" não pode ficar em branco']));

            case 'ckeditor':
                $data['conteudo'] = $this->input->post('conteudo');
                if (empty($data['conteudo'])) {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Conteúdo" não pode ficar em branco']));
                }
                break;

            case 'pdf':
                if (!empty($_FILES['pdf'])) {
                    $config['upload_path'] = './arquivos/pdf/';
                    $config['allowed_types'] = 'pdf|doc|docx|txt|ppt|pptx';
                    $config['file_name'] = utf8_decode($_FILES['pdf']['name']);

                    $this->load->library('upload', $config);

                    if ($this->upload->do_upload('pdf')) {
                        $arquivo = $this->upload->data();
                        $data['pdf'] = utf8_encode($arquivo['file_name']);

                        if ($arquivo['file_ext'] === '.doc' || $arquivo['file_ext'] === '.docx' || $arquivo['file_ext'] === '.txt' || $arquivo['file_ext'] === '.ppt' || $arquivo['file_ext'] === '.pptx') {
                            shell_exec('unoconv -f pdf ' . $config['upload_path'] . $arquivo['file_name']);
                            $data['pdf'] = utf8_encode($arquivo['raw_name']) . '.pdf';
                        }
                    } else {
                        exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
                    }
                } else {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Arquivo" não pode ficar em branco']));
                }
                break;

            case 'quiz':

            case 'atividades':
                $data['nota_corte'] = $this->input->post('nota_corte');
                $questaoAleatoria = $this->input->post('questao_aleatoria');
                $alternativaAleatoria = $this->input->post('alternativa_aleatoria');
                if ($questaoAleatoria && $alternativaAleatoria) {
                    $data['aleatorizacao'] = 'T';
                } elseif ($questaoAleatoria || $alternativaAleatoria) {
                    $data['aleatorizacao'] = max($questaoAleatoria, $alternativaAleatoria);
                }
                if ($this->input->post('id_pagina_aprovacao')) {
                    $data['id_pagina_aprovacao'] = $this->input->post('id_pagina_aprovacao');
                }
                if ($this->input->post('id_pagina_reprovacao')) {
                    $data['id_pagina_reprovacao'] = $this->input->post('id_pagina_reprovacao');
                }

                $questoesAdd = json_decode($this->input->post('questoes_add'), true);
                break;

            case 'url':
                $data['conteudo'] = $this->input->post('conteudo');

                $data['url'] = $this->input->post('url');
                if (empty($data['url'])) {
                    if (!empty($_FILES['arquivo_video'])) {

                        $config['upload_path'] = './arquivos/videos/';
                        $config['allowed_types'] = '*';
                        $config['upload_max_filesize'] = '10240';
                        $config['file_name'] = utf8_decode($_FILES['arquivo_video']['name']);

                        $this->load->library('upload', $config);

                        if ($this->upload->do_upload('arquivo_video')) {
                            $arquivo = $this->upload->data();
                            $data['arquivo_video'] = utf8_encode($arquivo['file_name']);

                            if ($arquivo['file_ext'] != '.mp4') {
                                $aviso = 'Apenas vídeos .mp4 são suportados!';
                                exit(json_encode(['retorno' => 0, 'aviso' => "Arquivo {$arquivo['file_ext']}. $aviso", 'redireciona' => 0, 'pagina' => '']));
                            }
                        } else {
                            exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
                        }
                    } else {
                        exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Arquivo" não pode ficar em branco']));
                    }
                } else {

                    $urlVideo = $data['url'];
                    $urlFinal = $urlVideo;

                    switch ($urlVideo) {
                        # Youtube anterior
                        case strpos($urlVideo, 'youtube') > 0:
                            parse_str(parse_url($data['url'], PHP_URL_QUERY), $url);
                            // Verifica se a url está correta
                            if (isset($url['v'])) {
                                $urlFinal = 'https://www.youtube.com/watch?v=' . $url['v'];
                            }
                            break;
                        # Youtube novo
                        case strpos($urlVideo, 'youtu.be') > 0:
                            $urlVideo = explode('/', $urlVideo);
                            $data['url'] = 'https://www.youtube.com/watch?v=' . $urlVideo[3];
                            parse_str(parse_url($_POST['videoyoutube'], PHP_URL_QUERY), $url);
                            // Verifica se a url está correta
                            if (isset($url['v'])) {
                                $urlFinal = 'https://www.youtube.com/watch?v=' . $url['v'];
                            }
                            break;
                        # Vimeo
                        case strpos($urlVideo, 'vimeo') > 0:
                            $urlVideo = explode('/', $urlVideo);
                            // usando file_get_contents para pegar os dados e unserializando o array
                            $video = unserialize(file_get_contents("https://vimeo.com/api/v2/video/$urlVideo[3].php"));
                            // Verifica se a url está correta
                            if (isset($video[0]['url'])) {
                                $urlFinal = $video[0]['url'];
                            }
                            break;
                        case strpos($urlVideo, 'slideshare') > 0:
                            $video = json_decode(file_get_contents("https://pt.slideshare.net/api/oembed/2?url=$urlVideo&format=json"));
                            if (isset($video->html)) {
                                $url1 = explode('src="', $video->html);
                                $url1 = explode('https://www.slideshare.net/slideshow/embed_code/key/', $url1[1]);
                                $url1 = explode('"', $url1[1]);
                                $urlFinal = 'https://pt.slideshare.net/slideshow/embed_code/key/' . $url1[0];
                            }
                            break;
                        case strpos($urlVideo, 'dailymotion') > 0:
                            $video = json_decode(file_get_contents("https://www.dailymotion.com/services/oembed?url=$urlVideo"));
                            if (isset($video->html)) {
                                $url1 = explode('src="', $video->html);
                                $url1 = explode('https://www.dailymotion.com/embed/video/', $url1[1]);
                                $url1 = explode('"', $url1[1]);
                                $urlFinal = 'https://www.dailymotion.com/embed/video/' . $url1[0];
                            }
                            break;
                    }

                    $data['url'] = $urlFinal;

                    if (empty($data['url'])) {
                        exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Endereço da URL" não pode ficar em branco']));
                    }
                }
                break;

            case 'biblioteca':

            case 'aula-digital':

            case 'jogos':

            case 'livros-digitais':

            case 'experimentos':

            case 'softwares':

            case 'audios':

            case 'links-externos':

            case 'multimidia':
                $data['biblioteca'] = $this->input->post('biblioteca');
                if (empty($data['biblioteca'])) {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'Selecione um item da Biblioteca para continuar']));
                }
                $data['categoria_biblioteca'] = $this->input->post('categoria_biblioteca');
                $data['titulo_biblioteca'] = $this->input->post('titulo_biblioteca');
                $data['tags_biblioteca'] = $this->input->post('tags_biblioteca');

                break;

            default:
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Módulo" não é válido']));
        }

        if (!$this->db->insert('ead_cursos_paginas', $data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro da página, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        if ($questoesAdd) {

            $idPagina = $this->db->insert_id();
            $alternativas = [];
            $alternativas2 = [];

            foreach ($questoesAdd as $questaoAdd) {

                $questao = [
                    'nome' => $questaoAdd['nome'],
                    'tipo' => ($questaoAdd['tipo'] ?? '') === '' ? null : $questaoAdd['tipo'],
                    'conteudo' => ($questaoAdd['conteudo'] ?? '') === '' ? null : $questaoAdd['conteudo'],
                    'feedback_correta' => ($questaoAdd['feedback_correta'] ?? '') === '' ? null : $questaoAdd['feedback_correta'],
                    'feedback_incorreta' => ($questaoAdd['feedback_incorreta'] ?? '') === '' ? null : $questaoAdd['feedback_incorreta'],
                    'observacoes' => ($questaoAdd['observacoes'] ?? '') === '' ? null : $questaoAdd['observacoes'],
                    'aleatorizacao' => ($questaoAdd['aleatorizacao'] ?? '') === '' ? null : $questaoAdd['aleatorizacao'],
                ];

                $idQuestao2 = null;
                if ($questaoAdd['criar_modelo'] and empty($questaoAdd['id_biblioteca'])) {
                    $questao['id_empresa'] = $this->session->userdata('empresa');
                    $this->db->insert('biblioteca_questoes', $questao);
                    $idQuestao2 = $this->db->insert_id();

                    foreach ($questaoAdd['alternativas'] as $row2) {
                        $alternativas2[] = [
                            'id_questao' => $idQuestao2,
                            'alternativa' => $row2['alternativa'],
                            'peso' => $row2['peso'],
                        ];
                    }
                }

                $questao['id_pagina'] = $idPagina;
                $questao['id_biblioteca'] = ($questaoAdd['id_biblioteca'] ?? '') === '' ? $idQuestao2 : $questaoAdd['id_biblioteca'];

                $this->db->insert('ead_cursos_questoes', $questao);
                $idQuestao = $this->db->insert_id();

                foreach ($questaoAdd['alternativas'] as $row) {
                    $alternativas[] = [
                        'id_questao' => $idQuestao,
                        'alternativa' => $row['alternativa'],
                        'peso' => $row['peso'],
                    ];
                }
            }

            foreach ($alternativas as $alternativa) {
                $this->db->insert('ead_cursos_alternativas', $alternativa);
            }
            foreach ($alternativas2 as $alternativa2) {
                $this->db->insert('biblioteca_alternativas', $alternativa2);
            }
        }

        if (!empty($data['audio'])) {
            # Apaga arquivos temporários
            $arquivosTemp = $this->db->query('
                SELECT * FROM arquivos_temp
                WHERE id_usuario = ? AND arquivo = ?', [$this->session->userdata('id'), './arquivos/media/' . $data['audio']]);

            foreach ($arquivosTemp->result() as $linha) {
                $this->db->where('id', $linha->id)->delete('arquivos_temp');
            }
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro da página efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('ead/pagina_curso/index/' . $pagina->id_curso)]);
    }

    //--------------------------------------------------------------------

    public function editar()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $pagina = $this->db->query('SELECT * FROM ead_cursos_paginas WHERE id = ?', [$this->uri->rsegment(3)])->row();
        $curso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$pagina->id_curso])->row();

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->id_empresa != $this->session->userdata('id')) {
                redirect(site_url('ead/cursos'));
            }
        }

        $data['curso'] = $curso;
        $data['row'] = $pagina;

        $idPaginaAprovacao = $this->db
            ->select('id, ordem, titulo')
            ->where('id_curso', $pagina->id_curso)
            ->where('id !=', $pagina->id)
            ->get('ead_cursos_paginas')
            ->result();

        $proximaPagina = [null => 'seguinte...'];
        foreach ($idPaginaAprovacao as $pagina) {
            $proximaPagina[$pagina->id] = $pagina->ordem . ' - ' . $pagina->titulo;
        }

        $data['row']->proxima_pagina = $proximaPagina;

        $data['categoria'] = $this->db->query('SELECT * FROM ead_categorias ORDER BY id ASC');

        $questoes = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('id'))
            ->get('biblioteca_questoes')
            ->result();

        $data['questao'] = ['' => 'selecione...'];
        foreach ($questoes as $questao) {
            if (strlen($questao->nome) > 100) {
                $questao->nome = substr($questao->nome, 0, 100) . '...';
            }
            $data['questao'][$questao->id] = $questao->nome;
        }

        $this->load->view('ead/editar_pagina_curso', $data);
    }

    //--------------------------------------------------------------------

    public function editar_questao()
    {
        $data = $this->db
            ->select('a.id, a.nome, a.tipo, a.conteudo, a.observacoes, a.aleatorizacao, a.id_biblioteca')
            ->get_where('ead_cursos_questoes a', ['a.id' => $this->input->post('id')])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_conteudo()
    {
        $data = $this->db
            ->select('id, conteudo')
            ->get_where('ead_cursos_questoes', ['id' => $this->input->post('id')])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_respostas()
    {
        $id = $this->input->post('id');

        $data = $this->db
            ->select('id AS id_questao, nome, tipo, feedback_correta, feedback_incorreta')
            ->where('id', $id)
            ->get('ead_cursos_questoes')
            ->row();

        $sql = "SELECT b.id,
                       b.alternativa,
                       b.peso
                FROM ead_cursos_questoes a
                LEFT JOIN ead_cursos_alternativas b ON
                          b.id_questao = a.id
                WHERE a.id = '$id'";
        $data->alternativas = $this->db->query($sql)->result();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        @ini_set('upload_max_filesize', '100M');
        @ini_set('post_max_size', '100M');
        @ini_set('max_execution_time', '300');

        header('Content-type: text/json');
        $this->load->helper(['date']);

        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!"']));
        }
        $id = $this->input->post('id');

        $qb = $this->db
            ->select('a.id, a.id_curso, a.pdf, a.modulo, a.audio')
            ->join('ead_cursos b', 'b.id = a.id_curso')
            ->join('usuarios c', 'c.id = b.id_empresa')
            ->where('a.id', $id);
        if ($this->session->userdata('tipo') != 'administrador') {
            $qb->where('c.id', $this->session->userdata('id'));
        }
        $pagina = $qb
            ->get('ead_cursos_paginas a')
            ->row();

        if (empty($pagina)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao acessar a página!']));
        }

        if (!empty($_FILES['arquivo_audio'])) {
            $config['upload_path'] = './arquivos/media/';
            $config['allowed_types'] = '*';
            $config['file_name'] = utf8_decode($_FILES['arquivo_audio']['name']);

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('arquivo_audio')) {
                $arquivo = $this->upload->data();
                $audio = utf8_encode($arquivo['file_name']);

                if (is_file('./arquivos/media/' . $pagina->audio) && $pagina->audio != $audio) {
                    @unlink('./arquivos/media/' . $pagina->audio);
                }
            } else {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }
        } elseif ($this->input->post('gravacao_audio')) {
            $audio = $this->input->post('gravacao_audio');
        } else {
            $audio = $pagina->audio;
        }

        $data = [
            'modulo' => $this->input->post('modulo'),
            'titulo' => $this->input->post('titulo'),
            'conteudo' => null,
            'pdf' => null,
            'url' => null,
            'arquivo_video' => null,
            'categoria_biblioteca' => null,
            'titulo_biblioteca' => null,
            'tags_biblioteca' => null,
            'biblioteca' => null,
            'audio' => $audio,
            'video' => $this->input->post('arquivo_video'),
            'autoplay' => (bool)$this->input->post('autoplay'),
            'nota_corte' => null,
            'id_pagina_aprovacao' => null,
            'id_pagina_reprovacao' => null,
            'aleatorizacao' => null,
            'data_editado' => mdate('%Y-%m-%d %H:%i:%s'),
        ];

        if (empty($data['titulo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Título" não pode ficar em branco']));
        }

        switch ($data['modulo']) {
            case '':
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Módulo" não pode ficar em branco']));

            case 'ckeditor':
                $data['conteudo'] = $this->input->post('conteudo');
                if (empty($data['conteudo'])) {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Conteúdo" não pode ficar em branco']));
                }
                break;

            case 'pdf':
                if (!empty($_FILES['pdf'])) {
                    $config['upload_path'] = './arquivos/pdf/';
                    $config['allowed_types'] = 'pdf|doc|docx|txt|ppt|pptx';
                    $config['file_name'] = utf8_decode($_FILES['pdf']['name']);

                    $this->load->library('upload', $config);

                    if ($this->upload->do_upload('pdf')) {
                        $arquivo = $this->upload->data();
                        $data['pdf'] = utf8_encode($arquivo['file_name']);

                        if (in_array($arquivo['file_ext'], ['.pdf', '.doc', '.docx', '.txt', '.ppt', '.pptx'])) {
                            shell_exec('unoconv -f pdf ' . $config['upload_path'] . $arquivo['file_name']);
                            $data['pdf'] = utf8_encode($arquivo['raw_name']) . '.pdf';
                        }

                        if (is_file('./arquivos/pdf/' . $pagina->pdf) && $pagina->pdf != $data['pdf']) {
                            @unlink('./arquivos/pdf/' . $pagina->pdf);
                        }
                    } else {
                        exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
                    }
                } elseif ($pagina->pdf) {
                    $data['pdf'] = $pagina->pdf;
                } else {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Arquivo" não pode ficar em branco']));
                }
                break;

            case 'quiz':

            case 'atividades':
                $data['nota_corte'] = $this->input->post('nota_corte');
                $questaoAleatoria = $this->input->post('questao_aleatoria');
                $alternativaAleatoria = $this->input->post('alternativa_aleatoria');
                if ($questaoAleatoria && $alternativaAleatoria) {
                    $data['aleatorizacao'] = 'T';
                } elseif ($questaoAleatoria || $alternativaAleatoria) {
                    $data['aleatorizacao'] = max($questaoAleatoria, $alternativaAleatoria);
                }
                if ($this->input->post('id_pagina_aprovacao')) {
                    $data['id_pagina_aprovacao'] = $this->input->post('id_pagina_aprovacao');
                }
                if ($this->input->post('id_pagina_reprovacao')) {
                    $data['id_pagina_reprovacao'] = $this->input->post('id_pagina_reprovacao');
                }

                $questoesAdd = json_decode($this->input->post('questoes_add'), true);
                $questoesRemove = json_decode($this->input->post('questoes_remove'), true);

                if ($questoesAdd) {

                    $alternativas = [];
                    $alternativas2 = [];

                    foreach ($questoesAdd as $questaoAdd) {

                        $questao = [
                            'nome' => $questaoAdd['nome'],
                            'tipo' => ($questaoAdd['tipo'] ?? '') === '' ? null : $questaoAdd['tipo'],
                            'conteudo' => ($questaoAdd['conteudo'] ?? '') === '' ? null : $questaoAdd['conteudo'],
                            'feedback_correta' => ($questaoAdd['feedback_correta'] ?? '') === '' ? null : $questaoAdd['feedback_correta'],
                            'feedback_incorreta' => ($questaoAdd['feedback_incorreta'] ?? '') === '' ? null : $questaoAdd['feedback_incorreta'],
                            'observacoes' => ($questaoAdd['observacoes'] ?? '') === '' ? null : $questaoAdd['observacoes'],
                            'aleatorizacao' => ($questaoAdd['aleatorizacao'] ?? '') === '' ? null : $questaoAdd['aleatorizacao'],
                        ];

                        $idQuestao2 = null;
                        if ($questaoAdd['criar_modelo'] and empty($questaoAdd['id_biblioteca'])) {
                            $questao['id_empresa'] = $this->session->userdata('empresa');
                            $this->db->insert('biblioteca_questoes', $questao);
                            $idQuestao2 = $this->db->insert_id();

                            foreach ($questaoAdd['alternativas'] as $row2) {
                                $alternativas2[] = [
                                    'id_questao' => $idQuestao2,
                                    'alternativa' => $row2['alternativa'],
                                    'peso' => $row2['peso'],
                                ];
                            }
                        }

                        $questao['id_pagina'] = $id;
                        $questao['id_biblioteca'] = ($questaoAdd['id_biblioteca'] ?? '') === '' ? $idQuestao2 : $questaoAdd['id_biblioteca'];

                        if ($questaoAdd['id']) {
                            $idQuestao = $questaoAdd['id'];
                            $this->db->update('ead_cursos_questoes', $questao, ['id' => $idQuestao]);
                        } else {
                            $this->db->insert('ead_cursos_questoes', $questao);
                            $idQuestao = $this->db->insert_id();
                        }

                        foreach ($questaoAdd['alternativas'] as $row) {
                            $alternativas[] = [
                                'id' => $row['id'],
                                'id_questao' => $idQuestao,
                                'alternativa' => $row['alternativa'],
                                'peso' => $row['peso'],
                            ];
                        }
                    }

                    foreach ($alternativas as $alternativa) {
                        $whereAlternativa = ['id' => $alternativa['id']];
                        unset($alternativa['id']);
                        if ($whereAlternativa['id']) {
                            if ($alternativa['alternativa']) {
                                $this->db->update('ead_cursos_alternativas', $alternativa, $whereAlternativa);
                            } else {
                                $this->db->delete('ead_cursos_alternativas', $whereAlternativa);
                            }
                        } else {
                            $this->db->insert('ead_cursos_alternativas', $alternativa);
                        }
                    }
                    foreach ($alternativas2 as $alternativa2) {
                        $this->db->insert('biblioteca_alternativas', $alternativa2);
                    }
                }

                if ($questoesRemove) {
                    $this->db
                        ->where('id_pagina', $id)
                        ->where_in('id', implode(', ', $questoesRemove))
                        ->delete('ead_cursos_questoes');
                }

                break;

            case 'url':
                $data['url'] = $this->input->post('url');
                $data['conteudo'] = $this->input->post('conteudo');

                if (empty($data['url'])) {
                    if (!empty($_FILES['arquivo_video'])) {

                        $config['upload_path'] = './arquivos/videos/';
                        $config['allowed_types'] = '*';
                        $config['upload_max_filesize'] = '10240';
                        $config['file_name'] = utf8_decode($_FILES['arquivo_video']['name']);

                        $this->load->library('upload', $config);

                        if ($this->upload->do_upload('arquivo_video')) {
                            $arquivo = $this->upload->data();
                            $data['arquivo_video'] = utf8_encode($arquivo['file_name']);

                            if ($arquivo['file_ext'] != '.mp4') {
                                $aviso = 'Apenas vídeos .mp4 são suportados!';
                                exit(json_encode(['retorno' => 0, 'aviso' => 'Arquivo ' . $arquivo['file_ext'] . '.' . $aviso, 'redireciona' => 0, 'pagina' => '']));
                            }
                        } else {
                            exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
                        }
                    } elseif ($pagina->arquivo_video) {
                        $data['arquivo_video'] = $pagina->arquivo_video;
                    } else {
                        exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Arquivo" não pode ficar em branco']));
                    }
                } else {

                    $urlVideo = $data['url'];
                    $urlFinal = $data['url'];

                    switch ($urlVideo) {
                        # Youtube anterior
                        case strpos($urlVideo, 'youtube') > 0:
                            parse_str(parse_url($data['url'], PHP_URL_QUERY), $url);
                            // Verifica se a url está correta
                            if (isset($url['v'])) {
                                $urlFinal = 'https://www.youtube.com/watch?v=' . $url['v'];
                            }
                            break;
                        # Youtube novo
                        case strpos($urlVideo, 'youtu.be') > 0:
                            $urlVideo = explode('/', $urlVideo);
                            $data['url'] = 'https://www.youtube.com/watch?v=' . $urlVideo[3];
                            parse_str(parse_url($_POST['videoyoutube'], PHP_URL_QUERY), $url);
                            // Verifica se a url está correta
                            if (isset($url['v'])) {
                                $urlFinal = 'https://www.youtube.com/watch?v=' . $url['v'];
                            }
                            break;
                        # Vimeo
                        case strpos($urlVideo, 'vimeo') > 0:
                            $urlVideo = explode('/', $urlVideo);
                            // usando file_get_contents para pegar os dados e unserializando o array
                            $video = unserialize(file_get_contents("https://vimeo.com/api/v2/video/$urlVideo[3].php"));
                            // Verifica se a url está correta
                            if (isset($video[0]['url'])) {
                                $urlFinal = $video[0]['url'];
                            }
                            break;
                        case strpos($urlVideo, 'slideshare') > 0:
                            $video = json_decode(file_get_contents("https://pt.slideshare.net/api/oembed/2?url=$urlVideo&format=json"));
                            if (isset($video->html)) {
                                $url1 = explode('src="', $video->html);
                                $url1 = explode('https://www.slideshare.net/slideshow/embed_code/key/', $url1[1]);
                                $url1 = explode('"', $url1[1]);
                                $urlFinal = 'https://pt.slideshare.net/slideshow/embed_code/key/' . $url1[0];
                            }
                            break;
                        case strpos($urlVideo, 'dailymotion') > 0:
                            $video = json_decode(file_get_contents("https://www.dailymotion.com/services/oembed?url=$urlVideo"));
                            if (isset($video->html)) {
                                $url1 = explode('src="', $video->html);
                                $url1 = explode('https://www.dailymotion.com/embed/video/', $url1[1]);
                                $url1 = explode('"', $url1[1]);
                                $urlFinal = 'https://www.dailymotion.com/embed/video/' . $url1[0];
                            }
                            break;
                    }

                    $data['url'] = $urlFinal;

                    if (empty($data['url'])) {
                        exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Endereço da URL" não pode ficar em branco']));
                    }
                }
                break;

            case 'biblioteca':

            case 'aula-digital':

            case 'jogos':

            case 'livros-digitais':

            case 'experimentos':

            case 'softwares':

            case 'audios':

            case 'links-externos':

            case 'multimidia':
                $data['biblioteca'] = $this->input->post('biblioteca');
                if (empty($data['biblioteca'])) {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'Selecione um item da Biblioteca para continuar']));
                }

                $data['categoria_biblioteca'] = $this->input->post('categoria_biblioteca');
                $data['titulo_biblioteca'] = $this->input->post('titulo_biblioteca');
                $data['tags_biblioteca'] = $this->input->post('tags_biblioteca');

                break;

            default:
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Módulo" não é válido']));
        }

        if ($pagina->modulo == 'upload' && $data['modulo'] != 'upload') {
            if (is_file('./arquivos/pdf/' . $pagina->pdf) && $pagina->pdf != $data['pdf']) {
                @unlink('./arquivos/pdf/' . $pagina->pdf);
            }
        }

        if (!$this->db->update('ead_cursos_paginas', $data, ['id' => $pagina->id])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar página do curso, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        if ($data['modulo'] != 'quiz') {
            $this->db->query("DELETE a.* FROM ead_cursos_resultados a INNER JOIN ead_acessos b ON b.id = a.id_acesso WHERE b.id_pagina = '$id'");
        }

        if (!empty($data['audio'])) {
            # Apaga arquivos temporários
            $arquivosTemp = $this->db->query('
                SELECT * FROM arquivos_temp
                WHERE id_usuario = ? AND arquivo = ?', [$this->session->userdata('id'), './arquivos/media/' . $data['audio']]);

            foreach ($arquivosTemp->result() as $linha) {
                $this->db->where('id', $linha->id)->delete('arquivos_temp');
            }

            // Verifica se houve mudança no arquivo
            if ($data['audio'] !== $pagina->audio) {
                $uploadDirectory = './arquivos/media/' . $pagina->audio;
                @unlink($uploadDirectory);
            }
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Página do curso editada com sucesso', 'redireciona' => 1, 'pagina' => site_url('ead/pagina_curso/index/' . $pagina->id_curso)]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }
        $id = $this->input->post('id');

        $pagina = $this->db
            ->select('id_curso, ordem')
            ->get_where('ead_cursos_paginas', ['id' => $id])
            ->row();

        if (empty($pagina)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao excluir página do curso, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        # Testa a exclusão da página antes da exclusão dos arquivos da mesma
        $curso = $this->db
            ->select('id_curso AS id')
            ->get_where('ead_cursos_paginas', ['id' => $id])
            ->row();

        $this->db->trans_start(true);

        $delete = "DELETE a.* FROM ead_cursos_paginas a 
                   INNER JOIN ead_cursos b ON 
                              b.id = a.id_curso 
                   WHERE a.id = '$id'";
        if ($this->session->userdata('tipo') == 'empresa') {
            $delete .= " AND b.id_empresa = {$this->session->userdata('id')}";
        }
        $this->db->query($delete);

        $this->db->trans_complete();
        if ($this->db->trans_status() === false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Não foi possível excluir a página']));
        }
        $this->db->trans_off();

        $sql = "(SELECT 'arquivos/pdf/' AS dir, 
                        pdf AS arquivo
                 FROM ead_cursos_paginas
                 WHERE id_curso = '$curso->id' AND 
                       CHAR_LENGTH(pdf) > 0
                 GROUP BY pdf
                 HAVING COUNT(pdf) = 1)
                UNION
                (SELECT 'arquivos/media/' AS dir, 
                        audio AS arquivo
                 FROM ead_cursos_paginas
                 WHERE id_curso = '$curso->id' AND 
                       CHAR_LENGTH(audio) > 0
                 GROUP BY audio
                 HAVING COUNT(audio) = 1)
                UNION
                (SELECT 'arquivos/media/' AS dir, 
                        video AS arquivo
                 FROM ead_cursos_paginas
                 WHERE id_curso = '$curso->id' AND 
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
        $this->db->query("UPDATE ead_cursos_paginas SET ordem = ordem * (-1) WHERE id_curso = '$pagina->id_curso' AND ordem > '$pagina->ordem'");
        $this->db->query("UPDATE ead_cursos_paginas SET ordem = (ordem + 1) * (-1) WHERE id_curso = '$pagina->id_curso' AND ordem < 0");

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function duplicar()
    {
        $id = $this->input->post('id');

        $data = $this->db
            ->get_where('ead_cursos_paginas', ['id' => $id])
            ->row_array();

        if (!isset($data['id'])) {
            exit(json_encode('A página não pode ser copiada'));
        }

        $count = $this->db
            ->get_where('ead_cursos_paginas', ['id_copia' => $data['id']])
            ->num_rows();

        $data['titulo'] .= ' (cópia' . ($count > 0 ? " $count" : '') . ')';
        $data['data_cadastro'] = date('Y-m-d H:i:s');
        $data['id_copia'] = $id;
        unset($data['id'], $data['data_editado']);
        $this->db->query("UPDATE ead_cursos_paginas SET ordem = ordem * (-1) -1 WHERE id_curso = {$data['id_curso']} AND ordem > {$data['ordem']}");
        $data['ordem'] += 1;
        $this->db->insert('ead_cursos_paginas', $data);
        $idCopia = $this->db->insert_id();
        $this->db->query("UPDATE ead_cursos_paginas SET ordem = ordem * (-1) WHERE id_curso = {$data['id_curso']} AND ordem < {$data['ordem']} * (-1)");

        $colunasQuestoes = $this->db->list_fields('ead_cursos_questoes');
        $questoes = array_combine($colunasQuestoes, $colunasQuestoes);
        foreach ($questoes as $k => $questao) {
            $questoes[$k] = 'a.' . $questao;
        }
        $questoes['id_pagina'] = "$idCopia AS id_pagina";
        $questoes['id_copia'] = 'a.id AS id_copia';
        unset($questoes['id']);

        $rows = $this->db
            ->select(implode(', ', $questoes), false)
            ->join('ead_cursos_paginas b', 'b.id = a.id_pagina')
            ->where('b.id', $id)
            ->get('ead_cursos_questoes a')
            ->result_array();

        foreach ($rows as $row) {
            $this->db->insert('ead_cursos_questoes', $row);
            $idQuestaoCopia = $this->db->insert_id();

            $rows2 = $this->db
                ->select('a.id AS id_questao, c.alternativa, c.peso, c.id AS id_copia')
                ->join('ead_cursos_questoes b', 'b.id = a.id_copia')
                ->join('ead_cursos_alternativas c', 'c.id_questao = b.id')
                ->where('a.id', $idQuestaoCopia)
                ->get('ead_cursos_questoes a')
                ->result_array();

            if ($rows2) {
                $this->db->insert_batch('ead_cursos_alternativas', $rows2);
            }
        }

        echo json_encode('sucesso');
    }
}
