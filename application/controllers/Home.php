<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Home extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('Auth');
    }

    public function index()
    {
        $this->load->helper(['date']);

        $paginaInicial = $this->session->flashdata('pagina_inicial');

        if ($paginaInicial) {
            $this->session->keep_flashdata('recolher_menu');
            redirect(base_url(str_replace(base_url(), '', $paginaInicial)));
        }

        $view = '';
        if ($this->session->userdata('tipo') == 'administrador') {
            $view = 'index_administrador';
        } elseif ($this->session->userdata('tipo') == 'empresa') {
            $view = 'index_empresa';
        } elseif ($this->session->userdata('tipo') == 'funcionario') {
            if ($this->session->userdata('nivel') == NIVEL_ACESSO_PACIENTE) {
                $view = 'index_paciente';
            } else {
                $view = 'index_funcionario';
            }
        } elseif ($this->session->userdata('tipo') == 'cliente') {
            redirect(site_url('ead/treinamento_cliente'));
        } elseif ($this->session->userdata('tipo') == 'selecionador') {
            $view = 'index_empresa';
        } elseif ($this->session->userdata('tipo') == 'candidato') {
            $usuario = $this->db
                ->where('id', $this->session->userdata('id'))
                ->get('recrutamento_usuarios')
                ->row();
            if ($usuario->status == 'P') {
                redirect(site_url('recrutamento_candidatos/meu_perfil'));
                // redirect(site_url('vagas/novo_candidato'));
            } else {
                redirect(site_url('recrutamento_candidatos/meu_perfil'));
            }
        } elseif ($this->session->userdata('tipo') == 'candidato_externo') {
            $usuario = $this->db
                ->where('id', $this->session->userdata('id'))
                ->get('recrutamento_usuarios')
                ->row();
            if ($usuario->status == 'P') {
                redirect(site_url('vagas/novo_candidato'));
            } else {
                redirect(site_url('candidato/painel_de_vagas'));
                // redirect(site_url('candidato_vagas'));
            }
        }

        $deptos = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome')
            ->get('empresa_departamentos')
            ->result_array();

        $data = [
            'deptos' => ['' => 'selecione...'] + array_column($deptos, 'nome', 'id'),
            'areas' => ['' => 'selecione...'],
            'usuarios' => ['' => 'selecione...'],
            'scheduler' => $this->notificar(),
        ];

        if ($this->session->userdata('tipo') == 'funcionario') {
            $this->load->library('calendar');
            $data['meses'] = [
                '01' => 'Janeiro',
                '02' => 'Fevereiro',
                '03' => 'Março',
                '04' => 'Abril',
                '05' => 'Maio',
                '06' => 'Junho',
                '07' => 'Julho',
                '08' => 'Agosto',
                '09' => 'Setembro',
                '10' => 'Outubro',
                '11' => 'Novembro',
                '12' => 'Dezembro',
            ];

            $data['id_profissional'] = $data['id_cliente'] = null;
            if ($this->session->userdata('tipo') == 'funcionario') {
                if ($this->session->userdata('nivel') == NIVEL_ACESSO_PACIENTE) {
                    $cliente = $this->db
                        ->select('id, id_profissional')
                        ->where('id_empresa', $this->session->userdata('empresa'))
                        ->where('email_contato_principal', $this->session->userdata('email'))
                        ->get('icom_clientes')
                        ->row_array();
                    $data['id_profissional'] = $cliente['id_profissional'] ?? null;
                    $idUsuario = $cliente['id_profissional'];
                    $data['id_cliente'] = $cliente['id'];
                } else {
                    $idUsuario = $this->session->userdata('id');
                }
            }

            $qb = $this->db
                ->select('id, nome')
                ->where('id_empresa', $this->session->userdata('empresa'))
                ->where('id_profissional', $idUsuario) /// userdata ou id_profissional
                ->where('tipo', '1');
            if (!is_null($data['id_cliente'])) {
                $qb->where('id', $data['id_cliente']);
            }
            $filtroClientes = $qb
                ->order_by('nome', 'asc')
                ->get('icom_clientes')
                ->result();
            $data['filtroClientes'] = array_column($filtroClientes, 'nome', 'id');
            if (is_null($data['id_cliente'])) {
                $data['filtroClientes'] = ['' => 'Todos'] + $data['filtroClientes'];
            }

            $this->load->model('icom_sessao_libras_model', 'IcomSessaoLibrasModel');
            $this->load->model('icom_contrato_model', 'IcomContratoModel');
            $data['status'] = $this->IcomSessaoLibrasModel::STATUS;
            $this->load->model('icom_sessao_pagamento_model', 'IcomSessaoPagamentoModel');
            $data['pagamento_status'] = ['' => 'selecione...'] + $this->IcomSessaoPagamentoModel::STATUS;
            $data['contratos'] = $this->IcomContratoModel->findColumn('codigo', 'codigo', 'selecione...');
            $data['tipo_recursao'] = ['' => 'selecione...'] + $this->IcomSessaoLibrasModel::TIPOS_RECURSAO;

            $qb = $this->db
                ->select('id, nome')
                ->where('id_empresa', $this->session->userdata('empresa'));
            if ($this->session->userdata('tipo') == 'funcionario') {
                $qb->where('id_profissional', $idUsuario);
                if (!is_null($data['id_cliente'])) {
                    $qb->where('id', $data['id_cliente']);
                }
            }
            $queryClientes = $qb
                ->order_by('nome', 'asc')
                ->get('icom_clientes')
                ->result_array();
            $data['profissionais'] = array_column($queryClientes, 'nome', 'id');
            if ($this->session->userdata('tipo') != 'funcionario') {
                $data['profissionais'] = ['' => 'Todos'] + $data['profissionais'];
            }
        }

        $this->load->view($view, $data);
    }

    public function notificar()
    {
        $data = $this->db
            ->select('DAY(NOW()) AS dia', false)
            ->select(['(WEEK(NOW()) - WEEK(DATE_SUB(NOW(), INTERVAL DAY(NOW()) DAY)) + 1) AS semana'], false)
            ->select('MONTH(NOW()) AS mes', false)
            ->get()
            ->row_array();

        if (!$this->session->flashdata('scheduler')) {
            $data['atividades'] = null;
            $data['total'] = 0;
            return $data;
        }

        $timestampInicial = strtotime('last Friday');
        $timestampLimite = strtotime('last Monday');
        if ($timestampLimite < $timestampInicial) {
            $timestampLimite = strtotime('next Monday');
        }
        $dataInicial = date('Y-m-d', $timestampInicial);
        $dataLimite = date('Y-m-d', $timestampLimite);

        $subQuery = $this->db
            ->select("GROUP_CONCAT(id SEPARATOR '-') AS id, atividade, dia, mes", false)
            ->select("STR_TO_DATE(CONCAT(YEAR(NOW()), '-', IFNULL(mes, MONTH(NOW())), '-', IFNULL(dia, DAY(NOW()))), '%Y-%m-%d') AS data_evento", false)
            ->select("(CASE dia WHEN '{$data['dia']}' THEN 'scheduler_dia' END) AS class_dia", false)
            ->select("(CASE semana WHEN '{$data['semana']}' THEN 'scheduler_semana' END) AS class_semana", false)
            ->select("(CASE mes WHEN '{$data['mes']}' THEN 'scheduler_mes' END) AS class_mes", false)
            ->select("GROUP_CONCAT(DISTINCT objetivos ORDER BY objetivos ASC SEPARATOR '<br>') AS objetivos", false)
            ->where('id_usuario', $this->session->userdata('id'))
            ->where('lembrar', 1)
            ->group_by(['mes', 'semana', 'dia', 'atividade'])
            ->order_by('IFNULL(mes, MONTH(NOW()))', 'asc', false)
            ->order_by('IFNULL(dia, DAY(NOW()))', 'asc', false)
            ->order_by('atividade', 'asc')
            ->get_compiled_select('atividades_scheduler');

        $data['atividades'] = $this->db
            ->select('s.*', false)
            ->select("IF(DATE_FORMAT(s.data_evento, '%w') IN (0, 6), 1, 0) AS final_semana", false)
            ->select("IF(s.data_evento BETWEEN '$dataInicial' AND '$dataLimite' AND DATE(NOW()) BETWEEN '$dataInicial' AND '$dataLimite', 1, 0) AS semana_valida", false)
            ->from("($subQuery) s")
            ->get()
            ->result();

        return $data;
    }

    public function atualizar_scheduler()
    {
        $dia = $this->input->post('dia');
        $mes = $this->input->post('mes');

        $this->db->trans_start();

        $this->db
            ->set('lembrar', 0)
            ->where('id_usuario', $this->session->userdata('id'))
            ->where("(dia = '$dia' OR mes = '$mes')")
            ->where('lembrar', 1)
            ->update('atividades_scheduler');

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(['erro' => 'Erro ao atualizar notificação.']);
        }

        echo json_encode(['status' => true]);
    }

    public function excluir_scheduler()
    {
        $idAtividades = explode('-', $this->input->post('id'));

        $documentos = $this->db
            ->where_in('id', $idAtividades)
            ->get('atividades_scheduler')
            ->result();

        if (empty($documentos)) {
            exit(json_encode(['erro' => 'A atividade não foi encontrada ou já foi excluída.']));
        }

        $this->db->trans_start();

        $this->db
            ->where_in('id', $idAtividades)
            ->delete('atividades_scheduler');

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => 'Não foi possível excluir a atividade.']));
        }

        foreach ($documentos as $documento) {
            @unlink('./arquivos/pdf/' . $documento->documento_1);
            @unlink('./arquivos/pdf/' . $documento->documento_2);
            @unlink('./arquivos/pdf/' . $documento->documento_3);
        }

        echo json_encode(['status' => true]);
    }

    public function alterarsenha()
    {
        $data['token'] = $this->uri->rsegment(3);

        if (empty($data['token'])) {
            redirect(site_url('home'));
        }

        $usuario = $this->db->query('SELECT * FROM usuarios WHERE token = ?', $data);

        if ($usuario->num_rows() == 0) {
            redirect(site_url('home'));
        }

        $data['nome'] = $usuario->row()->nome;

        $this->load->view('alterar_senha', $data);
    }

    public function alterarsenha_json()
    {
        header('Content-type: text/json');
        $this->load->helper('date');

        $data = $this->input->post();
        $data['token'] = $this->uri->rsegment(3);
        $data['novotoken'] = uniqid();

        if (empty($data['token'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O token não pode ficar em branco']));
        }
        if (empty($data['novasenha'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A nova senha não pode ficar em branco']));
        }
        if (empty($data['confirmarsenha'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo confirmar senha não pode ficar em branco']));
        }
        if ($data['novasenha'] !== $data['confirmarsenha']) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A senha não pode ser diferente da confirmar senha']));
        }

        $data['senha'] = $this->auth->encryptPassword($data['novasenha']);

        $usuario = $this->db->query('SELECT * FROM usuarios WHERE token = ?', $data['token']);

        if ($usuario->num_rows() == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Não existe nenhum usuário cadastrado com esse token']));
        }

        if (!$this->db->where('id', $usuario->row()->id)->update('usuarios', ['senha' => $data['senha'], 'token' => $data['novotoken'], 'data_editado' => mdate('%Y-%m-%d %H:%i:%s')])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao alterar senha, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Senha alterada com sucesso', 'redireciona' => 1, 'pagina' => site_url('home')]);
    }

    public function meuperfil()
    {
        $data['row'] = $this->db->query('SELECT * FROM usuarios WHERE id = ?', $this->session->userdata('id'))->row();

        $data['fundo_tela_inicial'] = [
            '1' => 'Imagem padrão',
            '3' => 'Imagem personalizada',
            '4' => 'Vídeo personalizado',
        ];

        $data['tipo_conta_bancaria'] = [
            '' => 'selecione...',
            'C' => 'Corrente',
            'P' => 'Poupança',
        ];

        $data['pessoa_conta_bancaria'] = [
            '' => 'selecione...',
            'F' => 'Pessoa física',
            'J' => 'Pessoa jurídica',
        ];

        $this->load->view('meu_perfil', $data);
    }

    public function editarmeuperfil_json()
    {
        header('Content-type: text/json');

        $query = $this->db->query('SELECT * FROM usuarios WHERE id = ?', $this->session->userdata('id'));

        if (!$query->num_rows()) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Usuário não encontrado']));
        }

        $usuario = $query->row();
        $usuario->foto = utf8_decode($usuario->foto);

        $data['nome'] = $this->input->post('nome');
        if (empty($data['nome'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Nome" não pode ficar em branco']));
        }
        if ($this->session->userdata('tipo') == 'funcionario') {
            $data['url'] = $this->input->post('url');
            if (empty($data['url'])) {
                $data['url'] = null;
            }
        }

        $data['email'] = $this->input->post('email');
        if (empty($data['email'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "E-mail" não pode ficar em branco']));
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "E-mail" deve ser um e-mail válido']));
        }
        $emailExistente = $this->db->query('SELECT email FROM usuarios WHERE email = ? AND id != ?', [$data['email'], $this->session->userdata('id')])->num_rows();
        if ($emailExistente) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "E-mail" já possui um e-mail de outro usuário.']));
        }

        $novaSenha = $this->input->post('novasenha');
        $confirmarNovaSenha = $this->input->post('confirmarnovasenha');

        if ($novaSenha or $confirmarNovaSenha) {
            if (empty($novaSenha) and $confirmarNovaSenha) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Nova Senha" não pode ficar em branco']));
            }

            if ($novaSenha and empty($confirmarNovaSenha)) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Confirmar Nova Senha" não pode ficar em branco']));
            }

            if ($novaSenha !== $confirmarNovaSenha) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Nova Senha" não confere com o "Confirmar Nova Senha"']));
            }

            $data['senha'] = $this->auth->encryptPassword($novaSenha);
        }

        if (!empty($_FILES['foto'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['foto']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('foto')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $foto = $this->upload->data();
            $data['foto'] = utf8_encode($foto['file_name']);

            if ($usuario->foto != 'avatar.jpg' && is_file('./imagens/usuarios/' . $usuario->foto) && $usuario->foto != $foto['file_name']) {
                unlink('./imagens/usuarios/' . $usuario->foto);
            }
        }

        if (!empty($_FILES['foto_descricao']) and $this->session->userdata('tipo') !== 'funcionario') {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['foto_descricao']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('foto_descricao')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $fotoDescricao = $this->upload->data();
            $data['foto_descricao'] = utf8_encode($fotoDescricao['file_name']);

            if ($usuario->foto_descricao != 'avatar.jpg' && is_file('./imagens/usuarios/' . $usuario->foto_descricao) && $usuario->foto_descricao != $fotoDescricao['file_name']) {
                unlink('./imagens/usuarios/' . $usuario->foto_descricao);
            }
        }

        $setValue = function ($field = '') {
            if (strlen($value = $this->input->post($field)) == 0) {
                return null;
            }
            return $value;
        };

        $data['telefone'] = $setValue('telefone');
        $data['cor_tema'] = $setValue('cor_tema');
        $data['cor_texto'] = $setValue('cor_texto');
        $data['nome_banco'] = $setValue('nome_banco');
        $data['agencia_bancaria'] = $setValue('agencia_bancaria');
        $data['conta_bancaria'] = $setValue('conta_bancaria');
        $data['operacao_conta_bancaria'] = $setValue('operacao_conta_bancaria');
        $data['tipo_conta_bancaria'] = $setValue('tipo_conta_bancaria');
        $data['pessoa_conta_bancaria'] = $setValue('pessoa_conta_bancaria');

        $data['imagem_fundo'] = $usuario->imagem_fundo;
        $data['video_fundo'] = $usuario->video_fundo;
        $data['tipo_tela_inicial'] = $setValue('tipo_tela_inicial');
        switch ($data['tipo_tela_inicial']) {
            case '1':
                $data['imagem_fundo'] = 'fdmrh3.jpg';
                break;
            case '2':
                $data['video_fundo'] = 'fdmrh3.jpg';
                break;
            case '3':
                if (!empty($_FILES['imagem_fundo'])) {
                    $config['upload_path'] = './imagens/usuarios/';
                    $config['allowed_types'] = 'jpg|png';
                    $config['file_name'] = utf8_decode($_FILES['imagem_fundo']['name']);

                    $this->load->library('upload', $config);

                    if (!$this->upload->do_upload('imagem_fundo')) {
                        exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
                    }

                    $imagemFundo = $this->upload->data();
                    $data['imagem_fundo'] = utf8_encode($imagemFundo['file_name']);

                    if ($usuario->imagem_fundo != 'avatar.jpg' && is_file('./imagens/usuarios/' . $usuario->imagem_fundo) && $usuario->imagem_fundo != $imagemFundo['file_name']) {
                        unlink('./imagens/usuarios/' . $usuario->imagem_fundo);
                    }
                }
                break;
            case '4':
                if (!empty($_FILES['video_fundo'])) {
                    $config['upload_path'] = './videos/usuarios/';
                    $config['allowed_types'] = 'mp4';
                    $config['file_name'] = utf8_decode($_FILES['video_fundo']['name']);

                    $this->load->library('upload', $config);

                    if (!$this->upload->do_upload('video_fundo')) {
                        exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors() . 'aa', 'redireciona' => 0, 'pagina' => '']));
                    }

                    $videoFundo = $this->upload->data();
                    $data['video_fundo'] = utf8_encode($videoFundo['file_name']);

                    if ($usuario->video_fundo != 'avatar.jpg' && is_file('./videos/usuarios/' . $usuario->video_fundo) && $usuario->video_fundo != $videoFundo['file_name']) {
                        unlink('./videos/usuarios/' . $usuario->video_fundo);
                    }
                }
                break;
        }

        if (!empty($_FILES['assinatura-digital'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['assinatura-digital']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('assinatura-digital')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $assinaturaDigital = $this->upload->data();
            $data['assinatura_digital'] = utf8_encode($assinaturaDigital['file_name']);
            if ($usuario->assinatura_digital != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $usuario->assinatura_digital) && $usuario->assinatura_digital != $data['assinatura_digital']) {
                @unlink('./imagens/usuarios/' . $usuario->assinatura_digital);
            }
        }

        $data['visualizacao_pilula_conhecimento'] = $this->input->post('visualizacao_pilula_conhecimento') ? 1 : null;

        $this->load->helper(['date']);

        $data['data_editado'] = mdate('%Y-%m-%d %H:%i:%s');
        $data['cabecalho'] = $setValue('cabecalho');

        if (!$this->db->where('id', $this->session->userdata('id'))->update('usuarios', $data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar meu perfil, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        $customUrl = $this->session->userdata('url');
        if (strlen($customUrl) > 0) {
            $customUrl = '_' . $customUrl;
        } else {
            $customUrl = '_rhsuite';
        }

        $filename = FCPATH . 'assets/css/custom' . $customUrl . '.css';
        $css = file_get_contents(base_url('assets/css/custom.css'));
        if ($data['cor_tema']) {
            $novaCor = [
                $data['cor_tema'],
                $this->rgba2rgb($data['cor_tema'], 0.5),
                $this->rgba2rgb($data['cor_tema'], 0.75)
            ];
            $css = str_replace(['#111343', '#758fb0', '#54677E'], $novaCor, $css);
        }
        if ($data['cor_texto']) {
            $css = str_replace([
                'color: #EBEBEB; /*texto*/',
                'color: #FFF; /*texto*/',
                'color: #FFF !important; /*texto*/',
                'background: #FFF; /*texto*/',
            ], [
                "color: {$data['cor_texto']};",
                "color: {$data['cor_texto']};",
                "color: {$data['cor_texto']} !important;",
                "background: {$data['cor_texto']};",
            ], $css);
        }
        file_put_contents($filename, $css);

        $this->session->set_userdata('nome', $data['nome']);
        if (!empty($data['cabecalho'])) {
            $this->session->set_userdata('cabecalho', $data['cabecalho']);
        }
        if (isset($data['foto'])) {
            $this->session->set_userdata('foto', $data['foto']);
            if ($this->session->userdata('tipo') !== 'funcionario') {
                $this->session->set_userdata('logomarca', $data['foto']);
            }
        }
        if (isset($data['foto_descricao'])) {
            if ($this->session->userdata('tipo') !== 'funcionario') {
                $this->session->set_userdata('foto_descricao', $data['foto_descricao']);
            }
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Meu perfil foi editado com sucesso', 'redireciona' => 1, 'pagina' => site_url('home')]);
    }

    private function rgba2rgb($hex, $alpha)
    {
        if (strstr($hex, '#') === false) {
            $hex = '#' . $hex;
        }
        if (strlen($hex) > 4) {
            list($r, $g, $b) = sscanf($hex, "#%02x%02x%02x");
        } else {
            list($r, $g, $b) = sscanf($hex, "#%01x%01x%01x");
        }
        $cor1 = round((1 - $alpha) * 255 + $alpha * $r);
        $cor2 = round((1 - $alpha) * 255 + $alpha * $g);
        $cor3 = round((1 - $alpha) * 255 + $alpha * $b);

        return '#' . dechex($cor1) . dechex($cor2) . dechex($cor3);
    }

    public function atualizar_filtro()
    {
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');
        $cargo = $this->input->post('cargo');
        $funcao = $this->input->post('funcao');

        $filtro = $this->get_filtros_usuarios($depto, $area, $setor, $cargo, $funcao);

        if ($this->session->userdata('tipo') == 'funcionario') {
            if (!in_array($this->session->userdata('nivel'), [9, 10])) {
                unset($filtro['area'][''], $filtro['setor']['']);
            }
            unset($filtro['depto']['']);
        }

        $data['area'] = form_dropdown('area', $filtro['area'], $area, 'class="form-control input-sm"');
        $data['setor'] = form_dropdown('setor', $filtro['setor'], $setor, 'class="form-control input-sm"');
        $data['cargo'] = form_dropdown('cargo', $filtro['cargo'], $cargo, 'class="form-control input-sm"');
        $data['funcao'] = form_dropdown('funcao', $filtro['funcao'], $funcao, 'class="form-control input-sm"');

        echo json_encode($data);
    }

    public function sair()
    {
        $this->auth->logout();
    }

    public function novabiblioteca()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            redirect(site_url('home'));
        }

        $data['categoria'] = $this->db->query('SELECT * FROM categoria ORDER BY id ASC');

        $this->load->view('nova_biblioteca', $data);
    }

    public function novabiblioteca_json()
    {
        header('Content-type: text/json');

        $this->load->helper(['date']);

        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!"']));
        }

        $data['id_usuario'] = $this->session->userdata('id');
        $data['titulo'] = $_POST['titulo'];
        $data['tipo'] = $_POST['tipo'];
        $data['id_categoria'] = $_POST['id_categoria'];
        $data['descricao'] = $_POST['descricao'];
        $data['link'] = $_POST['link'];
        $data['disciplina'] = $_POST['disciplina'];
        $data['ano_serie'] = $_POST['ano_serie'];
        $data['tema_curricular'] = $_POST['tema_curricular'];
        $data['uso'] = $_POST['uso'];
        $data['licenca'] = $_POST['licenca'];
        $data['produzido_por'] = $_POST['produzido_por'];
        $data['tags'] = $_POST['tags'];
        $data['data_cadastro'] = mdate('%Y-%m-%d %H:%i:%s');

        if (empty($data['titulo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O título não pode ficar em branco']));
        }

        if (empty($data['tipo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O tipo não pode ficar em branco']));
        }

        if (empty($data['categoria'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A categoria não pode ficar em branco']));
        }

        if (empty($data['link'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O link não pode ficar em branco']));
        }

        if (!filter_var($data['link'], FILTER_VALIDATE_URL)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O link informado não é válido']));
        }

        if (!$this->db->query($this->db->insert_string('biblioteca', $data))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro da biblioteca, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro da biblioteca efetuada com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/biblioteca')]);
    }

    public function biblioteca()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            redirect(site_url('home'));
        }

        $this->load->view('biblioteca');
    }

    public function biblioteca_html()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            redirect(site_url('home'));
        }

        $sql = $this->db->get_compiled_select('biblioteca');

        $config = [
            'select' => ['titulo', 'disciplina', 'id'],
            'search' => ['titulo', 'disciplina', 'anoserie', 'temacurricular'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->titulo,
                $row->disciplina,
                '<a class="btn btn-primary btn-sm" href="' . site_url('home/editarbiblioteca/' . $row->id) . '"><i class="fa fa-pencil"></i> Editar</a>
                 <a class="btn btn-danger btn-sm" onclick="deleteBiblioteca(\'' . $row->id . '\')"><i class="fa fa-trash"></i> Excluir</a>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    public function editarbiblioteca()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            redirect(site_url('home'));
        }

        $data['row'] = $this->db->query('SELECT * FROM biblioteca WHERE id = ?', [$this->uri->rsegment(3)])->row();
        $data['categoria'] = $this->db->query('SELECT * FROM categoria ORDER BY id ASC');

        $this->load->view('editar_biblioteca', $data);
    }

    public function editarbiblioteca_json()
    {
        header('Content-type: text/json');

        $this->load->helper(['date']);

        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!"']));
        }

        $data['titulo'] = $_POST['titulo'];
        $data['tipo'] = $_POST['tipo'];
        $data['id_categoria'] = $_POST['id_categoria'];
        $data['descricao'] = $_POST['descricao'];
        $data['link'] = $_POST['link'];
        $data['disciplina'] = $_POST['disciplina'];
        $data['ano_serie'] = $_POST['ano_serie'];
        $data['tema_curricular'] = $_POST['tema_curricular'];
        $data['uso'] = $_POST['uso'];
        $data['licenca'] = $_POST['licenca'];
        $data['produzido_por'] = $_POST['produzido_por'];
        $data['tags'] = $_POST['tags'];
        $data['data_editado'] = mdate('%Y-%m-%d %H:%i:%s');

        if (empty($data['titulo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O título não pode ficar em branco']));
        }

        if (empty($data['tipo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O tipo não pode ficar em branco']));
        }

        if (empty($data['id_categoria'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A categoria não pode ficar em branco']));
        }

        if (empty($data['link'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O link não pode ficar em branco']));
        }

        if (!filter_var($data['link'], FILTER_VALIDATE_URL)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O link informado não é válido']));
        }

        if (!$this->db->where('id', $this->uri->rsegment(3))->update('biblioteca', $data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar biblioteca, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Biblioteca editada com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/biblioteca')]);
    }


    public function excluir_biblioteca()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            redirect(site_url('home'));
        }

        $this->db
            ->where('id', $this->input->post('id'))
            ->delete('biblioteca');

        echo json_encode(['status' => true]);
    }


    public function getempresas()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            redirect(site_url('home'));
        }

        $sql = $this->db
            ->select("nome, email, IF(status = 0, 'Bloqueado', 'Ativo') AS status, id", false)
            ->where('tipo', 'empresa')
            ->get_compiled_select('usuarios');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->email,
                $row->status,
                '<button class="btn btn-info btn-sm"><i class="fa fa-line-chart"></i> Estatísticas</button>
                 <a class="btn btn-primary btn-sm" href="' . site_url('home/cursosempresa/' . $row->id) . '"><i class="fa fa-book"></i> Treinamentos</a>
                 <a class="btn btn-primary btn-sm" href="' . site_url('home/editarempresa/' . $row->id) . '"><i class="fa fa-pencil"></i> Editar</a>
                 <a class="btn btn-danger btn-sm" onclick="deleteEmpresa(\'' . $row->id . '\')"><i class="fa fa-trash"></i> Excluir</a>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    public function empresas()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            redirect(site_url('home'));
        }

        $this->load->view('empresas');
    }

    public function cursosempresa()
    {
        $data['row'] = $this->db->query('SELECT * FROM usuarios WHERE id = ?', [$this->uri->rsegment(3)])->row();

        $this->load->view('cursos_empresa', $data);
    }

    public function getcursosempresa()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            redirect(site_url('home'));
        }

        $idEmpresa = $this->input->post('id_empresa');

        $sql = $this->db
            ->select('publico, nome, id')
            ->where('id_empresa', $idEmpresa)
            ->get_compiled_select('ead_cursos');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            if (!$row->publico) {
                $btn = '<a class="btn btn-primary btn-sm" href="' . site_url('home/editarcursoempresa/' . $idEmpresa . '/' . $row->id) . '"><i class="fa fa-key"></i> Atualizar Licença</a>
                        <button class="btn btn-danger btn-sm" onclick="deleteCursoEmpresa(\'' . $row->id . '\')"><i class="fa fa-trash"></i> Excluir</button>';
            } else {
                $btn = '<button class="btn btn-primary btn-sm" disabled><i class="fa fa-key"></i> Atualizar Licença</button>
                        <button class="btn btn-danger btn-sm" disabled><i class="fa fa-trash"></i> Excluir</button>';
            }

            $data[] = [
                $row->publico ? 'Sim' : 'Não',
                $row->nome,
                $btn,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    public function excluircursosempresa()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            redirect(site_url('home'));
        }

        $this->db->query('DELETE FROM usuarioscursos WHERE usuario = ? AND curso = ?', [$this->uri->rsegment(3), $this->uri->rsegment(4)]);

        redirect(site_url('home/cursosempresa/' . $this->uri->rsegment(3)));
    }

    public function novocursoempresa()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            redirect(site_url('home'));
        }

        $data['row'] = $this->db->query('SELECT * FROM usuarios WHERE id = ?', [$this->uri->rsegment(3)])->row(0);
        $data['cursos'] = $this->db->query('SELECT * FROM ead_cursos WHERE usuario = ? AND status = ? OR publico = ? AND status = ? AND gratuito = ? ORDER BY curso ASC', [$this->session->userdata('id'), 1, 0, 1, 1]);

        $this->load->view('novo_curso_empresa', $data);
    }

    public function novocursoempresa_json()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!"']));
        }

        $data['usuario'] = $this->uri->rsegment(3);
        $data['curso'] = $_POST['curso'];
        $data['datacadastro'] = mdate('%Y-%m-%d %H:%i:%s');
        $data['data_maxima'] = implode('-', array_reverse(explode('/', $_POST['data_maxima'])));
        $dataValidacao = explode('/', $_POST['data_maxima']);
        $data['colaboradores_maximo'] = (int)$_POST['colaboradores_maximo'];

        if (empty($data['curso'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Selecione o campo "Treinamento"']));
        }

        if (empty($data['data_maxima']) || !checkdate($dataValidacao[1], $dataValidacao[0], $dataValidacao[2])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Prencha o campo "Data máxima de acesso" corretamente']));
        }

        $verifcacurso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$data['curso']])->row();

        if ($verifcacurso->tipo != 'administrador' && $verifcacurso->publico != 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse treinamento não é válido!']));
        }

        $verificacursoempresa = $this->db->query('SELECT * FROM usuarioscursos WHERE usuario = ? AND curso = ?', $data);

        if ($verificacursoempresa->num_rows() > 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse treinamento já está vinculado para essa empresa!']));
        }

        if (!$this->db->query($this->db->insert_string('usuarioscursos', $data))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro de treinamento para empresa, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de treinamento para empresa efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/cursosempresa/' . $data['usuario'])]);
    }

    public function editarcursoempresa($empresa, $curso)
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            redirect(site_url('home'));
        }

        $query = $this->db->query('SELECT * FROM usuarios WHERE id = ? AND tipo = ? ', [$empresa, 'empresa']);
        $data['row'] = $query->row();
        $data['cursos'] = $this->db->query('SELECT * FROM ead_cursos WHERE id_empresa = ? AND status = ? OR publico = ? AND status = ? AND gratuito = ? ORDER BY nome ASC', [$this->session->userdata('id'), 1, 0, 1, 1]);
        $queryEdicao = $this->db->query('SELECT a.* FROM ead_usuarios a JOIN usuarios b ON b.id = a.id_usuario WHERE b.id_empresa = ? AND a.id_curso = ?', [$data['row']->id, $curso]);
        $data['curso_edicao'] = $queryEdicao->row();

        if ($query->num_rows() < 1 || $queryEdicao->num_rows() < 1) {
            redirect(site_url('home/empresas'));
        }

        $this->load->view('editar_curso_empresa', $data);
    }

    public function editarcursoempresa_json()
    {
        header('Content-type: text/json');

        $this->load->helper(['date']);

        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!"']));
        }

        $data['usuario'] = $this->uri->rsegment(3);
        $data['curso'] = $_POST['curso'];
        $data['data_maxima'] = implode('-', array_reverse(explode('/', $_POST['data_maxima'])));
        $dataValidacao = explode('/', $_POST['data_maxima']);
        $data['colaboradores_maximo'] = (int)$_POST['colaboradores_maximo'];

        if (empty($data['curso'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Selecione o campo "Treinamento"']));
        }

        if (empty($data['data_maxima']) || !checkdate($dataValidacao[1], $dataValidacao[0], $dataValidacao[2])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Prencha o campo "Data máxima de acesso" corretamente']));
        }

        $verifcacurso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$data['curso']])->row();

        if ($verifcacurso->tipo != 'administrador' && $verifcacurso->publico != 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse treinamento não é válido!']));
        }

        $verificacursoempresa = $this->db->query('SELECT * FROM usuarioscursos WHERE usuario = ? AND curso = ?', $data);

        if ($verificacursoempresa->num_rows() <> 1) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse treinamento já está vinculado para essa empresa!']));
        }

        if (!$this->db->where('id', $verificacursoempresa->row(0)->id)->update('usuarioscursos', $data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro de treinamento para empresa, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Edição de treinamento para empresa efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/cursosempresa/' . $data['usuario'])]);
    }

    public function novaempresa()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            redirect(site_url('home'));
        }

        $this->load->view('nova_empresa');
    }

    public function novaempresa_json()
    {
        header('Content-type: text/json');

        $this->load->helper(['date']);

        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!"']));
        }

        $data['tipo'] = 'empresa';
        $data['url'] = $_POST['url'];
        $data['nome'] = $_POST['empresa'];
        $data['foto'] = 'avatar.jpg';
        $data['email'] = $_POST['email'];
        $data['senha'] = $_POST['senha'];
        $data['token'] = uniqid();
        $data['data_cadastro'] = mdate('%Y-%m-%d %H:%i:%s');
        $data['status'] = $_POST['status'];
        $data['max_colaboradores'] = $_POST['max_colaboradores'];
        if (empty($data['max_colaboradores'])) {
            $data['max_colaboradores'] = null;
        }

        if (empty($data['url'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "URL" não pode ficar em branco']));
        }

        $verificaURL = $this->db->query('SELECT * FROM usuarios WHERE url = ?', [$data['url']]);
        if ($verificaURL->num_rows() > 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Já existe uma empresa com essa URL!']));
        }

        if (empty($data['nome'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Empresa" não pode ficar em branco']));
        }

        if (empty($data['email'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "E-mail" não pode ficar em branco']));
        }

        if (strlen($data['max_colaboradores']) > 0 and $data['max_colaboradores'] < 1) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Qtde. máxima colaboradores" não pode ter valor inferior a 1']));
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Endereço de e-mail inválido']));
        }

        $verificaemail = $this->db->query('SELECT * FROM usuarios WHERE email = ?', [$data['email']]);
        if ($verificaemail->num_rows() > 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse endereço de e-mail já está em uso']));
        }

        if (empty($data['senha'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Senha" não pode ficar em branco']));
        }

        if ($data['senha'] != $_POST['confirmarsenha']) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Senha" não confere com o "Confirmar Senha"']));
        }

        $data['senha'] = $this->auth->encryptPassword($data['senha']);

        /* Logomarca */
        if (!empty($_FILES['logo'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['logo']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('logo')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $foto = $this->upload->data();
            $data['foto'] = utf8_encode($foto['file_name']);
        }
        /* Foto da descrição da empresa */
        if (!empty($_FILES['logo_descricao'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['logo_descricao']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('logo_descricao')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $fotoDescricao = $this->upload->data();
            $data['foto_descricao'] = utf8_encode($fotoDescricao['file_name']);
        }

        /* Imagem Inicial */
        if (!empty($_FILES['imagem-inicial'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['imagem-inicial']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('imagem-inicial')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $imagemInicial = $this->upload->data();
            $data['imagem_inicial'] = utf8_encode($imagemInicial['file_name']);
        }

        /* Imagem de Fundo */
        $imagemFundoPadrao = $this->input->post('imagem_fundo_padrao');
        if ($imagemFundoPadrao) {
            $data['imagem_fundo'] = 'fdmrh3.jpg';
        } elseif (!empty($_FILES['imagem_fundo'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'jpg|png';
            $config['file_name'] = utf8_decode($_FILES['imagem_fundo']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('imagem_fundo')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $imagemFundo = $this->upload->data();
            $data['imagem_fundo'] = utf8_encode($imagemFundo['file_name']);
        }

        /* Assinatura Digital */
        if (!empty($_FILES['assinatura-digital'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['assinatura-digital']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('assinatura-digital')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $assinaturaDigital = $this->upload->data();
            $data['assinatura_digital'] = utf8_encode($assinaturaDigital['file_name']);
        }

        $visualizacaoPilulaConhecimento = $this->input->post('visualizacao_pilula_conhecimento');
        if ($visualizacaoPilulaConhecimento) {
            $data['visualizacao_pilula_conhecimento'] = $visualizacaoPilulaConhecimento;
        }

        $visualizacaoRodape = $this->input->post('visualizacao_rodape');
        if ($visualizacaoRodape) {
            $data['visualizacao_rodape'] = $visualizacaoRodape;
        }

        if (!$this->db->query($this->db->insert_string('usuarios', $data))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro de empresa, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        $hashAcesso = $this->input->post('hash_acesso');
        if ($hashAcesso) {
            $id = $this->db->insert_id();
            $data['hash_acesso'] = json_encode($hashAcesso);

            $this->db->update('usuarios', ['hash_acesso' => $data['hash_acesso']], ['id' => $id]);
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de empresa efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/empresas')]);
    }

    public function editarempresa()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            redirect(site_url('home'));
        }

        $empresa = $this->db->query('SELECT * FROM usuarios WHERE tipo = ? AND id = ?', ['empresa', $this->uri->rsegment(3)]);

        if ($empresa->num_rows() == 0) {
            redirect(site_url('home/empresas'));
        }

        $data['row'] = $empresa->row(0);

        if (!$data['row']->hash_acesso) {
            $data['row']->hash_acesso = 'null';
        }

        $data['total_colaboradores'] = $this->db
            ->where('id_empresa', $data['row']->id)
            ->where('tipo', 'funcionario')
            ->get('usuarios')
            ->num_rows();

        $this->load->view('editar_empresa', $data);
    }

    public function editarempresa_json()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!"']));
        }

        $empresa = $this->db->query('SELECT * FROM usuarios WHERE tipo = ?  AND id = ?', ['empresa', $this->uri->rsegment(3)])->row();
        if (isset($empresa->foto)) {
            $empresa->foto = utf8_decode($empresa->foto);
        }

        $data['url'] = $_POST['url'];
        $data['nome'] = $_POST['empresa'];
        $data['data_editado'] = mdate('%Y-%m-%d %H:%i:%s');
        $data['status'] = $_POST['status'];
        $data['email'] = $_POST['email'];
        $data['max_colaboradores'] = $_POST['max_colaboradores'];
        if (empty($data['max_colaboradores'])) {
            $data['max_colaboradores'] = null;
        }

        if (empty($data['url'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "URL" não pode ficar em branco']));
        }

        $verificaURL = $this->db->query('SELECT * FROM usuarios WHERE id <> ? AND url = ?', [$this->uri->rsegment(3), $data['url']]);
        if ($verificaURL->num_rows() > 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Já existe uma empresa com essa URL!']));
        }

        $verificaEmail = $this->db->query('SELECT * FROM usuarios WHERE email = ? AND id <> ?', [$data['email'], $this->uri->rsegment(3)]);
        if ($verificaEmail->num_rows() > 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Já existe um usuário com esse email!']));
        }

        if (empty($data['nome'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Empresa" não pode ficar em branco']));
        }

        if (strlen($data['max_colaboradores']) > 0 and $data['max_colaboradores'] < 1) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Qtde. máxima colaboradores" não pode ter valor inferior a 1']));
        }

        $maxColaboradores = $this->db
            ->where('id_empresa', $empresa->id)
            ->where('tipo', 'funcionario')
            ->get('usuarios')
            ->num_rows();

        if (strlen($data['max_colaboradores']) > 0 and $data['max_colaboradores'] < $maxColaboradores) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Qtde. máxima colaboradores" não pode ter valor inferior a ' . $maxColaboradores]));
        }

        if ($_POST['senha'] != '') {
            if (empty($_POST['senha'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Senha" não pode ficar em branco']));
            }

            if ($_POST['senha'] != $_POST['confirmarsenha']) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Senha" não confere com o "Confirmar Senha"']));
            }

            $data['senha'] = $this->auth->encryptPassword($_POST['senha']);
        }

        /* Logomarca */
        if (!empty($_FILES['logo'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['logo']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('logo')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $foto = $this->upload->data();
            $data['foto'] = utf8_encode($foto['file_name']);
            if ($empresa->foto != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $empresa->foto) && $empresa->foto != $foto['file_name']) {
                @unlink('./imagens/usuarios/' . $empresa->foto);
            }
        }

        /* Foto da descrição da empresa */
        if (!empty($_FILES['logo_descricao'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['logo_descricao']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('logo_descricao')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $fotoDescricao = $this->upload->data();
            $data['foto_descricao'] = utf8_encode($fotoDescricao['file_name']);
            if ($empresa->foto_descricao != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $empresa->foto_descricao) && $empresa->foto_descricao != $data['foto_descricao']) {
                @unlink('./imagens/usuarios/' . $empresa->foto_descricao);
            }
        }

        /* Imagem Inicial */
        if (!empty($_FILES['imagem-inicial'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['imagem-inicial']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('imagem-inicial')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $imagemInicial = $this->upload->data();
            $data['imagem_inicial'] = utf8_encode($imagemInicial['file_name']);
            if ($empresa->imagem_inicial != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $empresa->imagem_inicial) && $empresa->imagem_inicial != $data['imagem_inicial']) {
                @unlink('./imagens/usuarios/' . $empresa->imagem_inicial);
            }
        }

        /* Imagem de Fundo */
        $imagemFundoPadrao = $this->input->post('imagem_fundo_padrao');
        if ($imagemFundoPadrao) {
            $data['imagem_fundo'] = 'fdmrh3.jpg';
        } elseif (!empty($_FILES['imagem_fundo'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'jpg|png';
            $config['file_name'] = utf8_decode($_FILES['imagem_fundo']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('imagem-inicial')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $imagemFundo = $this->upload->data();
            $data['imagem_fundo'] = utf8_encode($imagemFundo['file_name']);
            if ($empresa->imagem_fundo != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $empresa->imagem_fundo) && $empresa->imagem_fundo != $data['imagem_fundo']) {
                @unlink('./imagens/usuarios/' . $empresa->imagem_fundo);
            }
        }

        /* Assinatura Digital */
        if (!empty($_FILES['assinatura-digital'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['assinatura-digital']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('assinatura-digital')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $assinaturaDigital = $this->upload->data();
            $data['assinatura_digital'] = utf8_encode($assinaturaDigital['file_name']);
            if ($empresa->assinatura_digital != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $empresa->assinatura_digital) && $empresa->assinatura_digital != $data['assinatura_digital']) {
                @unlink('./imagens/usuarios/' . $empresa->assinatura_digital);
            }
        }

        $visualizacaoPilulaConhecimento = $this->input->post('visualizacao_pilula_conhecimento');
        if ($visualizacaoPilulaConhecimento) {
            $data['visualizacao_pilula_conhecimento'] = $visualizacaoPilulaConhecimento;
        } else {
            $data['visualizacao_pilula_conhecimento'] = null;
        }

        $visualizacaoRodape = $this->input->post('visualizacao_rodape');
        if ($visualizacaoRodape) {
            $data['visualizacao_rodape'] = $visualizacaoRodape;
        } else {
            $data['visualizacao_rodape'] = null;
        }

        $hashAcesso = $this->input->post('hash_acesso');
        if ($hashAcesso) {
            $data['hash_acesso'] = json_encode($hashAcesso);
        } else {
            $data['hash_acesso'] = null;
        }

        if (!$this->db->where('id', $empresa->id)->update('usuarios', $data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar empresa, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Empresa editada com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/empresas')]);
    }

    public function excluirempresa()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador'])) {
            redirect(site_url('home'));
        }

        $empresa = $this->db->query('SELECT * FROM usuarios WHERE tipo = ? AND id = ?', ['empresa', $this->input->post('id')]);

        if ($empresa->num_rows() == 0) {
            exit(json_encode(['erro' => 'Registro não encontrado.']));
        }

        $empresa = $empresa->row();

        if ($empresa->foto != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $empresa->foto)) {
            @unlink('./imagens/usuarios/' . $empresa->foto);
        }
        if ($empresa->foto_descricao != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $empresa->foto_descricao)) {
            @unlink('./imagens/usuarios/' . $empresa->foto_descricao);
        }

        $this->db
            ->where('id', $empresa->id)
            ->delete('usuarios');

        echo json_encode(['status' => true]);
    }

    public function cursos()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $data['categorias'] = $this->db->query('SELECT categoria FROM ead_cursos WHERE CHAR_LENGTH(categoria) > 0 GROUP BY categoria');
        $data['areas_conhecimento'] = $this->db->query('SELECT area_conhecimento FROM ead_cursos WHERE CHAR_LENGTH(area_conhecimento) > 0 GROUP BY area_conhecimento');

        $this->load->view('cursos', $data);
    }

    public function getcursos()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        header('Content-Type: text/html; charset=utf-8');

        $this->load->library('pagination');

        $query = $this->input->post('busca');
        $areaConhecimento = $this->input->post('area_conhecimento');
        $categoria = $this->input->post('categoria');
        $busca = $this->input->post('busca');

        $queryCategoria = null;
        $queryAreaConhecimento = null;
        $queryBusca = null;

        # Verificar preenchimento dos filtros
        if (!empty($categoria)) {
            $queryCategoria = ' AND c.categoria = ? ';
        }
        if (!empty($areaConhecimento)) {
            $queryAreaConhecimento = ' AND c.area_conhecimento = ? ';
        }
        if (!empty($busca)) {
            $queryBusca = " AND c.curso LIKE '" . $busca . "%' ";
        }

        if ($this->session->userdata('tipo') == 'administrador') {
            $queryWhere = "WHERE c.usuario = ? $queryCategoria $queryAreaConhecimento $queryBusca";
        } else {
            $queryWhere = "(SELECT c.* FROM ead_cursos c INNER JOIN usuarios u ON u.id = c.usuario WHERE c.publico = 1 $queryCategoria $queryAreaConhecimento $queryBusca) UNION (SELECT c.* FROM ead_cursos c INNER JOIN usuarios u ON u.id = c.usuario WHERE c.status = 1 AND c.publico = 1 $queryCategoria $queryAreaConhecimento $queryBusca) UNION (SELECT c.* FROM ead_cursos c INNER JOIN usuarios u ON u.id = c.usuario WHERE c.tipo = 'administrador'AND c.status = 1 $queryCategoria $queryAreaConhecimento $queryBusca)";
        }
        # Definir os filtros
        $dataWhere[] = $this->session->userdata('id');
        if (!empty($queryCategoria)) {
            $dataWhere[] = $categoria;
        }
        if (!empty($queryAreaConhecimento)) {
            $dataWhere[] = $areaConhecimento;
        }

        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';
        $config['first_link'] = 'Primeira';
        $config['first_tag_open'] = '<li>';
        $config['first_tag_close'] = '</li>';

        $config['last_link'] = 'Última';
        $config['last_tag_open'] = '<li>';
        $config['last_tag_close'] = '</li>';

        $config['next_link'] = '&gt;';
        $config['next_tag_open'] = '<li>';
        $config['next_tag_close'] = '</li>';

        $config['prev_link'] = '&lt;';
        $config['prev_tag_open'] = '<li>';
        $config['prev_tag_close'] = '</li>';

        $config['cur_tag_open'] = '<li class="active"><a href="#">';
        $config['cur_tag_close'] = '</a></li>';

        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';

        $config['base_url'] = site_url('home/getcursos');

        if ($this->session->userdata('tipo') != 'administrador') {
            $config['total_rows'] = $this->db->query("(SELECT c.* FROM ead_cursos c WHERE c.usuario = 1 $queryCategoria $queryAreaConhecimento $queryBusca) UNION $queryWhere", $dataWhere)->num_rows();
        } else {
            $config['total_rows'] = $this->db->query('SELECT c.* FROM ead_cursos c WHERE c.usuario = ?', $dataWhere)->num_rows();
        }

        $config['per_page'] = 20;

        $this->pagination->initialize($config);

        $dataWhere[] = (int)$this->uri->rsegment(3, 0);
        $dataWhere[] = $config['per_page'];
        $data['total'] = $config['total_rows'];
        $data['busca'] = "busca=$query&{$this->security->get_csrf_token_name()}={$this->security->get_csrf_hash()}";

        if ($this->session->userdata('tipo') != 'administrador') {
            $data['query'] = $this->db->query("(SELECT c.* FROM ead_cursos c INNER JOIN usuarios u ON u.id = c.usuario WHERE c.usuario = ? $queryCategoria $queryAreaConhecimento $queryBusca) UNION $queryWhere ORDER BY usuario = ? DESC, curso ASC LIMIT ?,?", $dataWhere);
        } else {
            $data['query'] = $this->db->query("SELECT c.* FROM ead_cursos c INNER JOIN usuarios u ON u.id = c.usuario $queryWhere ORDER BY c.id ASC LIMIT ?,?", $dataWhere);
        }

        $this->load->view('getcursos', $data);
    }

    public function paginascurso()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $curso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$this->uri->rsegment(3)])->row();

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->usuario != $this->session->userdata('id')) {
                redirect(site_url('home/cursos'));
            }
        }

        $data['row'] = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$this->uri->rsegment(3)])->row();

        $this->load->view('paginas_curso', $data);
    }

    public function getpaginascurso()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $this->load->library('pagination');

        $curso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$this->uri->rsegment(3)])->row();

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->usuario != $this->session->userdata('id')) {
                exit('Você não tem acesso a essa página!');
            }
        }

        $query = $_POST['busca'];

        $queryWhere = 'WHERE curso = ? ';
        $dataWhere[] = $curso->id;

        if (!empty($query)) {
            $queryWhere .= 'AND (titulo LIKE ?)';
            $dataWhere[] = "%$query%";
        }

        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';

        $config['first_link'] = 'Primeira';
        $config['first_tag_open'] = '<li>';
        $config['first_tag_close'] = '</li>';

        $config['last_link'] = 'Última';
        $config['last_tag_open'] = '<li>';
        $config['last_tag_close'] = '</li>';

        $config['next_link'] = '&gt;';
        $config['next_tag_open'] = '<li>';
        $config['next_tag_close'] = '</li>';

        $config['prev_link'] = '&lt;';
        $config['prev_tag_open'] = '<li>';
        $config['prev_tag_close'] = '</li>';

        $config['cur_tag_open'] = '<li class="active"><a href="#">';
        $config['cur_tag_close'] = '</a></li>';

        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';

        $config['base_url'] = site_url('home/getpaginascurso/' . $curso->id);
        $config['total_rows'] = $this->db->query("SELECT * FROM paginas $queryWhere", $dataWhere)->num_rows();
        $config['per_page'] = 9999;
        $config['uri_segment'] = 4;

        $this->pagination->initialize($config);

        $dataWhere[] = (int)$this->uri->rsegment(4, 0);
        $dataWhere[] = $config['per_page'];

        $data['total'] = $this->db->query('SELECT * FROM paginas WHERE curso = ?', [$curso->id])->num_rows();
        $data['busca'] = "busca=$query&{$this->security->get_csrf_token_name()}={$this->security->get_csrf_hash()}";
        $data['query'] = $this->db->query("SELECT * FROM paginas $queryWhere ORDER BY ordem ASC LIMIT ?,?", $dataWhere);

        $this->load->view('getpaginascurso', $data);
    }

    public function ordempaginascurso()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $curso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$this->uri->rsegment(3)])->row();

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->usuario != $this->session->userdata('id')) {
                redirect(site_url('home/cursos'));
            }
        }

        $ordem = 0;
        foreach ($_POST['table-dnd'] as $row) {
            $pagina = $this->db->query('SELECT * FROM paginas WHERE id = ?', [$row])->row();
            if ($pagina->curso == $curso->id) {
                $this->db
                    ->where('id', $row)
                    ->update('paginas', ['ordem' => $ordem]);

                $ordem++;
            }
        }
    }

    public function getbiblioteca_html()
    {
        $this->load->library('pagination');

        $query = $_POST['busca'];

        $categoria = $_POST['categoria'];
        $titulo = $_POST['titulo'];
        $tag = $_POST['tag'];

        $queryWhere = 'WHERE tipo = ? ';
        $dataWhere[] = $this->uri->rsegment(3);

        if (!empty($categoria)) {
            $queryWhere .= 'AND categoria = ? ';
            $dataWhere[] = $categoria;
        }

        if (!empty($titulo)) {
            $queryWhere .= 'AND titulo LIKE ? ';
            $dataWhere[] = "%$titulo%";
        }

        if (!empty($tag)) {
            $queryWhere .= 'AND tags LIKE ? ';
            $dataWhere[] = "%$tag%";
        }

        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';

        $config['first_link'] = 'Primeira';
        $config['first_tag_open'] = '<li>';
        $config['first_tag_close'] = '</li>';

        $config['last_link'] = 'Última';
        $config['last_tag_open'] = '<li>';
        $config['last_tag_close'] = '</li>';

        $config['next_link'] = '&gt;';
        $config['next_tag_open'] = '<li>';
        $config['next_tag_close'] = '</li>';

        $config['prev_link'] = '&lt;';
        $config['prev_tag_open'] = '<li>';
        $config['prev_tag_close'] = '</li>';

        $config['cur_tag_open'] = '<li class="active"><a href="#">';
        $config['cur_tag_close'] = '</a></li>';

        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';

        $config['base_url'] = site_url('home/getbiblioteca_html/' . $this->uri->rsegment(3) . '/' . $this->uri->rsegment(4));
        $config['total_rows'] = $this->db->query("SELECT * FROM biblioteca $queryWhere", $dataWhere)->num_rows();
        $config['per_page'] = 20;
        $config['uri_segment'] = 5;

        $this->pagination->initialize($config);

        $dataWhere[] = (int)$this->uri->rsegment(5, 0);
        $dataWhere[] = $config['per_page'];

        $data['total'] = $this->db->query('SELECT * FROM biblioteca WHERE tipo = ?', [$this->uri->rsegment(3)])->num_rows();
        $data['busca'] = "busca=$query&{$this->security->get_csrf_token_name()}={$this->security->get_csrf_hash()}";
        $data['query'] = $this->db->query("SELECT * FROM biblioteca $queryWhere ORDER BY titulo LIMIT ?,?", $dataWhere);

        $this->load->view('getbibliotecapagina', $data);
    }

    public function novapaginacurso()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $curso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$this->uri->rsegment(3)])->row();

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->usuario != $this->session->userdata('id')) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
            }
        }

        $data['row'] = $curso;

        $data['categoria'] = $this->db->query('SELECT * FROM categoria ORDER BY id ASC');

        $this->load->view('nova_pagina_curso', $data);
    }

    public function novapaginacurso_json()
    {
        @ini_set('upload_max_filesize', '100M');
        @ini_set('post_max_size', '100M');
        @ini_set('max_execution_time', '300');

        header('Content-type: text/json');
        $this->load->helper(['date']);

        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!"']));
        }

        $queryCurso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$this->uri->rsegment(3)]);

        if ($queryCurso->num_rows() == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Curso não encontrado']));
        }

        $curso = $queryCurso->row();

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->usuario != $this->session->userdata('id')) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
            }
        }

        $pagina = $this->db->query('SELECT * FROM paginas WHERE curso = ? ORDER BY ordem DESC LIMIT 1', [$curso->id]);

        if ($pagina->num_rows() == 0) {
            $ordem = 0;
        } else {
            $pagina = $pagina->row(0);
            $ordem = $pagina->ordem + 1;
        }

        //Áudio e Vídeo
        $data['audio'] = $this->input->post('arquivo_audio');
        $data['video'] = $this->input->post('arquivo_video');

        $data['modulo'] = $this->input->post('modulo');
        $data['curso'] = $curso->id;
        $data['titulo'] = $this->input->post('titulo');
        $data['ordem'] = $ordem;
        $data['datacadastro'] = mdate('%Y-%m-%d %H:%i:%s');

        if (empty($data['modulo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Módulo" não pode ficar em branco']));
        }

        if (!in_array($data['modulo'], ['ckeditor', 'arquivos-pdf', 'quiz', 'atividades', 'video-youtube', 'aula-digital', 'jogos', 'livros-digitais', 'experimentos', 'softwares', 'audios', 'links-externos', 'multimidia'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Módulo" não é válido']));
        }

        if (empty($data['titulo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Título" não pode ficar em branco']));
        }

        $idQuiz = [];

        if ($data['modulo'] == 'ckeditor') {
            $data['conteudo'] = $this->input->post('conteudo');
            $data['pdf'] = '';
            $data['youtube'] = '';

            if (empty($data['conteudo'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Conteúdo" não pode ficar em branco']));
            }
        } elseif ($data['modulo'] == 'arquivos-pdf') {
            if (!empty($_FILES['arquivo']) == false) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Arquivo" não pode ficar em branco']));
            }

            $config['upload_path'] = './arquivos/pdf/';
            $config['allowed_types'] = 'pdf|doc|docx|txt|ppt|pptx';
            $config['file_name'] = utf8_decode($_FILES['arquivo']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('arquivo')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $arquivo = $this->upload->data();
            $data['pdf'] = utf8_encode($arquivo['file_name']);
            $data['conteudo'] = '';
            $data['youtube'] = '';

            if ($arquivo['file_ext'] === '.doc' || $arquivo['file_ext'] === '.docx' || $arquivo['file_ext'] === '.txt' || $arquivo['file_ext'] === '.ppt' || $arquivo['file_ext'] === '.pptx') {
                shell_exec('unoconv -f pdf ' . $config['upload_path'] . $arquivo['file_name']);
                $data['pdf'] = utf8_encode($arquivo['raw_name']) . '.pdf';
            }
        } elseif ($data['modulo'] == 'video-youtube') {
            $data['conteudo'] = $this->input->post('descricaoyoutube');
            $data['youtube'] = '';

            $urlVideo = $this->input->post('videoyoutube');
            if (empty($urlVideo)) {
                if (!empty($_FILES['arquivoVideo']) == false) {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Arquivo" não pode ficar em branco']));
                }

                $config['upload_path'] = './arquivos/videos/';
                $config['allowed_types'] = '*';
                $config['upload_max_filesize'] = '10240';
                $config['file_name'] = utf8_decode($_FILES['arquivoVideo']['name']);

                $this->load->library('upload', $config);

                if (!$this->upload->do_upload('arquivoVideo')) {
                    exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
                }

                $arquivo = $this->upload->data();
                $data['arquivoVideo'] = utf8_encode($arquivo['file_name']);

                if ($arquivo['file_ext'] != '.mp4') {
                    $aviso = 'Apenas vídeos .mp4 são suportados!';
                    exit(json_encode(['retorno' => 0, 'aviso' => "Arquivo {$arquivo['file_ext']}.$aviso", 'redireciona' => 0, 'pagina' => '']));
                }
            } else {
                $urlFinal = $urlVideo;

                switch ($urlVideo) {
                    # Youtube anterior
                    case strpos($urlVideo, 'youtube') > 0:
                        parse_str(parse_url($_POST['videoyoutube'], PHP_URL_QUERY), $url);
                        // Verifica se a url está correta
                        if (isset($url['v'])) {
                            $urlFinal = 'https://www.youtube.com/watch?v=' . $url['v'];
                        }
                        break;
                    # Youtube novo
                    case strpos($urlVideo, 'youtu.be') > 0:
                        $urlVideo = explode('/', $urlVideo);
                        $_POST['videoyoutube'] = 'https://www.youtube.com/watch?v=' . $urlVideo[3];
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

                $data['youtube'] = $urlFinal;
                $data['conteudo'] = $this->input->post('descricaoyoutube');
                $data['pdf'] = '';
                $data['arquivoVideo'] = '';

                if (empty($_POST['videoyoutube'])) {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Endereço da URL" não pode ficar em branco']));
                }

                if (empty($data['youtube'])) {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Endereço da URL" não é válido']));
                }
            }
        } elseif ($data['modulo'] == 'quiz') {
            $quiz = [];

            $perguntas = $this->input->post('perguntas');

            foreach ($perguntas as $pid => $pergunta) {
                $quiz[$pid] = ['pid' => $pid, 'pergunta' => $pergunta, 'tipoquestao' => $_POST['tipoquestao'][$pid], 'respostacorreta' => $_POST['respostacorreta'][$pid], 'respostaerrada' => $_POST['respostaerrada'][$pid], 'quantidade' => count($_POST['alternativas'][$pid])];
                if (!empty($pergunta) && $_POST['tipoquestao'][$pid] == 1) {
                    $alternativas = $_POST['alternativas'][$pid];
                    foreach ($alternativas as $aid => $alternativa) {
                        if (!empty($alternativa)) {
                            $quiz[$pid]['perguntas'][] = [
                                'aid' => $aid,
                                'alternativa' => $alternativa,
                                'correta' => isset($_POST['corretas'][$aid]) ? 1 : 0,
                            ];
                        }
                    }
                }
            }

            foreach ($quiz as $row) {
                if ($row['tipoquestao'] == 1) {

                    if ($row['quantidade'] == 0) {
                        exit(json_encode(['retorno' => 0, 'aviso' => "A pergunta \"{$row['pergunta']}\" não tem nenhuma alternativa!"]));
                    }

                    $alternativaCorretas = 0;
                    foreach ($row['perguntas'] as $col) {
                        if ($col['correta'] == 1) {
                            $alternativaCorretas++;
                        }
                    }

                    if ($alternativaCorretas == 0) {
                        exit(json_encode(['retorno' => 0, 'aviso' => "A pergunta \"{$row['pergunta']}\" não tem nenhuma alternativa correta!"]));
                    }
                }
            }

            foreach ($quiz as $row) {
                $dataQuizPerguntas['pergunta'] = $row['pergunta'];
                $dataQuizPerguntas['tipo'] = $row['tipoquestao'];
                $dataQuizPerguntas['respostacorreta'] = $row['respostacorreta'];
                $dataQuizPerguntas['respostaerrada'] = $row['respostaerrada'];

                if ($this->db->query($this->db->insert_string('quizperguntas', $dataQuizPerguntas))) {
                    $dataQuizAlternativas['quiz'] = $this->db->insert_id();
                    $idQuiz[] = $dataQuizAlternativas['quiz'];

                    foreach ($row['perguntas'] as $col) {
                        $dataQuizAlternativas['alternativa'] = $col['alternativa'];
                        $dataQuizAlternativas['correta'] = $col['correta'];

                        $this->db->query($this->db->insert_string('quizalternativas', $dataQuizAlternativas));
                    }
                }
            }
        } elseif ($data['modulo'] == 'atividades') {
            $quiz = [];

            $perguntas = $_POST['perguntas'];

            foreach ($perguntas as $pid => $pergunta) {
                $quiz[$pid] = ['pid' => $pid, 'pergunta' => $pergunta, 'tipoquestao' => $_POST['tipoquestao'][$pid], 'respostacorreta' => $_POST['respostacorreta'][$pid], 'respostaerrada' => $_POST['respostaerrada'][$pid], 'quantidade' => count($_POST['alternativas'][$pid])];
                if (!empty($pergunta) && $_POST['tipoquestao'][$pid] == 1) {
                    $alternativas = $_POST['alternativas'][$pid];
                    foreach ($alternativas as $aid => $alternativa) {
                        if (!empty($alternativa)) {
                            $quiz[$pid]['perguntas'][] = [
                                'aid' => $aid,
                                'alternativa' => $alternativa,
                                'correta' => isset($_POST['corretas'][$aid]) ? 1 : 0,
                            ];
                        }
                    }
                }
            }

            foreach ($quiz as $row) {
                if ($row['tipoquestao'] == 1) {

                    if ($row['quantidade'] == 0) {
                        exit(json_encode(['retorno' => 0, 'aviso' => "A pergunta \"{$row['pergunta']}\" não tem nenhuma alternativa!"]));
                    }

                    $alternativaCorretas = 0;
                    foreach ($row['perguntas'] as $col) {
                        if ($col['correta'] == 1) {
                            $alternativaCorretas++;
                        }
                    }

                    if ($alternativaCorretas == 0) {
                        exit(json_encode(['retorno' => 0, 'aviso' => "A pergunta \"{$row['pergunta']}\" não tem nenhuma alternativa correta!"]));
                    }
                }
            }

            foreach ($quiz as $row) {
                $dataQuizPerguntas['pergunta'] = $row['pergunta'];
                $dataQuizPerguntas['tipo'] = $row['tipoquestao'];
                $dataQuizPerguntas['respostacorreta'] = $row['respostacorreta'];
                $dataQuizPerguntas['respostaerrada'] = $row['respostaerrada'];

                if ($this->db->query($this->db->insert_string('atividadesperguntas', $dataQuizPerguntas))) {
                    $dataQuizAlternativas['quiz'] = $this->db->insert_id();
                    $idQuiz[] = $dataQuizAlternativas['quiz'];

                    foreach ($row['perguntas'] as $col) {
                        $dataQuizAlternativas['alternativa'] = $col['alternativa'];
                        $dataQuizAlternativas['correta'] = $col['correta'];

                        $this->db->query($this->db->insert_string('atividadesalternativas', $dataQuizAlternativas));
                    }
                }
            }
        } elseif (in_array($data['modulo'], ['aula-digital', 'jogos', 'livros-digitais', 'experimentos', 'softwares', 'audios', 'links-externos', 'multimidia'])) {
            $data['categoria_biblioteca'] = $_POST['categoria_biblioteca'];
            $data['titulo_biblioteca'] = $_POST['titulo_biblioteca'];
            $data['tags_biblioteca'] = $_POST['tags_biblioteca'];
            $data['biblioteca'] = $_POST['biblioteca'];

            if (empty($_POST['biblioteca'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Selecione um item da Biblioteca para continuar']));
            }
        }

        if (!$this->db->query($this->db->insert_string('paginas', $data))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro da página, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        if (count(@$data['audio']) > 0) {
            # Apaga arquivos temporários
            $arquivosTemp = $this->db->query('
                SELECT * FROM arquivos_temp
                WHERE id_usuario = ? AND arquivo = ?', [$this->session->userdata('id'), './arquivos/media/' . $data['audio']]);

            foreach ($arquivosTemp->result() as $linha) {
                $this->db
                    ->where('id', $linha->id)
                    ->delete('arquivos_temp');
            }
        }

        $idPagina = $this->db->insert_id();
        if ($data['modulo'] == 'quiz') {
            foreach ($idQuiz as $idQuizUnico) {
                $this->db
                    ->where('id', $idQuizUnico)
                    ->update('quizperguntas', ['pagina' => $idPagina]);
            }
        } elseif ($data['modulo'] == 'atividades') {
            foreach ($idQuiz as $idQuizUnico) {
                $this->db
                    ->where('id', $idQuizUnico)
                    ->update('atividadesperguntas', ['pagina' => $idPagina]);
            }
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro da página efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/paginascurso/' . $curso->id)]);
    }

    public function editarpaginacurso()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $pagina = $this->db->query('SELECT * FROM paginas WHERE id = ?', [$this->uri->rsegment(3)])->row();
        $curso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$pagina->curso])->row();

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->usuario != $this->session->userdata('id')) {
                redirect(site_url('home/cursos'));
            }
        }

        $data['curso'] = $curso;
        $data['row'] = $pagina;

        $data['quizperguntas'] = $this->db->query('SELECT * FROM quizperguntas WHERE pagina = ? ORDER BY id ASC', [$pagina->id]);
        foreach ($data['quizperguntas']->result() as $quiz) {
            $data['quizalternativas'][$quiz->id] = $this->db->query('SELECT * FROM quizalternativas WHERE quiz = ? ORDER BY id ASC', [$quiz->id]);
        }
        $data['atividadesperguntas'] = $this->db->query('SELECT * FROM atividadesperguntas WHERE pagina = ? ORDER BY id ASC', [$pagina->id]);
        foreach ($data['atividadesperguntas']->result() as $alternativa) {
            $data['atividadesalternativas'][$alternativa->id] = $this->db->query('SELECT * FROM atividadesalternativas WHERE quiz = ? ORDER BY id ASC', [$alternativa->id]);
        }
        $data['categoria'] = $this->db->query('SELECT * FROM categoria ORDER BY id ASC');

        $this->load->view('editar_pagina_curso', $data);
    }

    public function editarpaginacurso_json()
    {
        @ini_set('upload_max_filesize', '100M');
        @ini_set('post_max_size', '100M');
        @ini_set('max_execution_time', '300');

        header('Content-type: text/json');
        $this->load->helper(['date']);

        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!"']));
        }

        $queryPagina = $this->db->query('SELECT * FROM paginas WHERE id = ?', [$this->uri->rsegment(3)]);

        if ($queryPagina->num_rows() == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Usuário não encontrado']));
        }

        $pagina = $queryPagina->row();
        $pagina->pdf = utf8_decode($pagina->pdf);

        $queryCurso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$pagina->curso]);

        if ($queryCurso->num_rows() == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Curso não encontrado']));
        }

        $curso = $queryCurso->row();

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->usuario != $this->session->userdata('id')) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
            }
        }

        //Áudio e Vídeo
        if (isset($_POST['arquivo_audio'])) {
            $data['audio'] = $_POST['arquivo_audio'];
        }
        if (isset($_POST['arquivo_video'])) {
            $data['video'] = $_POST['arquivo_video'];
        }

        $data['curso'] = $curso->id;
        $data['modulo'] = $_POST['modulo'];
        $data['titulo'] = $_POST['titulo'];
        $data['dataeditado'] = mdate('%Y-%m-%d %H:%i:%s');

        if (empty($data['modulo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Módulo" não pode ficar em branco']));
        }

        if (!in_array($data['modulo'], ['ckeditor', 'arquivos-pdf', 'quiz', 'atividades', 'video-youtube', 'aula-digital', 'jogos', 'livros-digitais', 'experimentos', 'softwares', 'audios', 'links-externos', 'multimidia'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Módulo" não é válido']));
        }

        if (empty($data['titulo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Título" não pode ficar em branco']));
        }

        if ($data['modulo'] == 'ckeditor') {
            $data['conteudo'] = $_POST['conteudo'];
            $data['pdf'] = '';
            $data['youtube'] = '';

            if (empty($data['conteudo'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Conteúdo" não pode ficar em branco']));
            }
        } elseif ($data['modulo'] == 'arquivos-pdf') {
            if (!empty($_FILES['arquivo'])) {
                $config['upload_path'] = './arquivos/pdf/';
                $config['allowed_types'] = 'pdf|doc|docx|txt|ppt|pptx';
                $config['file_name'] = utf8_decode($_FILES['arquivo']['name']);

                $this->load->library('upload', $config);

                if (!$this->upload->do_upload('arquivo')) {
                    exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
                }

                $arquivo = $this->upload->data();
                $data['pdf'] = utf8_encode($arquivo['file_name']);
                $data['conteudo'] = '';
                $data['youtube'] = '';

                if (in_array($arquivo['file_ext'], ['.pdf', '.doc', '.docx', '.txt', '.ppt', '.pptx'])) {
                    shell_exec('unoconv -f pdf ' . $config['upload_path'] . $arquivo['file_name']);
                    $data['pdf'] = utf8_encode($arquivo['raw_name']) . '.pdf';
                }

                if (is_file('./arquivos/pdf/' . $pagina->pdf) && $pagina->pdf != $data['pdf']) {
                    @unlink('./arquivos/pdf/' . $pagina->pdf);
                }
            } elseif ($pagina->pdf == '') {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Arquivo" não pode ficar em branco']));
            }
        } elseif ($data['modulo'] == 'video-youtube') {
            $data['conteudo'] = $_POST['descricaoyoutube'];
            $data['youtube'] = '';

            if (empty($_POST['videoyoutube'])) {
                if (!empty($_FILES['arquivoVideo'])) {
                    $config['upload_path'] = './arquivos/videos/';
                    $config['allowed_types'] = '*';
                    $config['upload_max_filesize'] = '10240';
                    $config['file_name'] = utf8_decode($_FILES['arquivoVideo']['name']);

                    $this->load->library('upload', $config);

                    if ($this->upload->do_upload('arquivoVideo')) {
                        $arquivo = $this->upload->data();
                        $data['arquivoVideo'] = utf8_encode($arquivo['file_name']);

                        if ($arquivo['file_ext'] != '.mp4') {
                            $aviso = 'Apenas vídeos .mp4 são suportados!';
                            exit(json_encode(['retorno' => 0, 'aviso' => "Arquivo {$arquivo['file_ext']}.$aviso", 'redireciona' => 0, 'pagina' => '']));
                        }
                    } else {
                        exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
                    }
                } elseif (empty($pagina->arquivoVideo)) {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Arquivo" não pode ficar em branco']));
                }
            } else {
                $urlVideo = $_POST['videoyoutube'];
                $urlFinal = $_POST['videoyoutube'];

                switch ($urlVideo) {
                    # Youtube anterior
                    case strpos($urlVideo, 'youtube') > 0:
                        parse_str(parse_url($_POST['videoyoutube'], PHP_URL_QUERY), $url);
                        // Verifica se a url está correta
                        if (isset($url['v'])) {
                            $urlFinal = 'https://www.youtube.com/watch?v=' . $url['v'];
                        }
                        break;
                    # Youtube novo
                    case strpos($urlVideo, 'youtu.be') > 0:
                        $urlVideo = explode('/', $urlVideo);
                        $_POST['videoyoutube'] = 'https://www.youtube.com/watch?v=' . $urlVideo[3];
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

                $data['youtube'] = $urlFinal;
                $data['conteudo'] = $_POST['descricaoyoutube'];
                $data['pdf'] = '';
                $data['arquivoVideo'] = '';

                if (empty($_POST['videoyoutube'])) {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Endereço da URL" não pode ficar em branco']));
                }

                if (empty($data['youtube'])) {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Endereço da URL" não é válido']));
                }
            }
        } elseif ($data['modulo'] == 'quiz') {
            $pIds = [];
            $aIds = [];
            $quiz = [];

            $perguntas = $_POST['perguntas'];

            foreach ($perguntas as $pid => $pergunta) {
                $pIds[] = $pid;
                $quiz[$pid] = ['pid' => $pid, 'pergunta' => $pergunta, 'tipoquestao' => $_POST['tipoquestao'][$pid], 'respostacorreta' => $_POST['respostacorreta'][$pid], 'respostaerrada' => $_POST['respostaerrada'][$pid], 'quantidade' => isset($_POST['alternativas'][$pid]) ? count($_POST['alternativas'][$pid]) : 0];
                if (!empty($pergunta) && $_POST['tipoquestao'][$pid] == 1) {
                    $alternativas = $_POST['alternativas'][$pid];
                    foreach ($alternativas as $aid => $alternativa) {
                        $aIds[] = $aid;
                        if (!empty($alternativa)) {
                            $quiz[$pid]['perguntas'][] = [
                                'aid' => $aid,
                                'alternativa' => $alternativa,
                                'correta' => isset($_POST['corretas'][$aid]) ? 1 : 0,
                            ];
                        }
                    }
                }
            }

            foreach ($quiz as $row) {
                if ($row['tipoquestao'] == 1) {

                    if ($row['quantidade'] == 0) {
                        exit(json_encode(['retorno' => 0, 'aviso' => "A pergunta \"{$row['pergunta']}\" não tem nenhuma alternativa!"]));
                    }

                    $alternativaCorretas = 0;
                    foreach ($row['perguntas'] as $col) {
                        if ($col['correta'] == 1) {
                            $alternativaCorretas++;
                        }
                    }

                    if ($alternativaCorretas == 0) {
                        exit(json_encode(['retorno' => 0, 'aviso' => "A pergunta \"{$row['pergunta']}\" não tem nenhuma alternativa correta!"]));
                    }
                }
            }

            $quizPerguntas = $this->db->query('SELECT * FROM quizperguntas WHERE pagina = ? ORDER BY id ASC', [$pagina->id]);

            $quizPIds = [];
            $quizAIds = [];

            foreach ($quizPerguntas->result() as $row) {
                $quizPIds[] = $row->id;
                $quizAlternativas = $this->db->query('SELECT * FROM quizalternativas WHERE quiz = ? ORDER BY id ASC', [$row->id]);
                foreach ($quizAlternativas->result() as $col) {
                    $quizAIds[] = $col->id;
                }
            }

            $pidExcluidos = array_diff($quizPIds, $pIds);
            $aidExcluidos = array_diff($quizAIds, $aIds);

            foreach ($pidExcluidos as $row) {
                $pergunta = $this->db->query('SELECT * FROM quizperguntas WHERE id = ?', [$row])->row();
                if ($pergunta->pagina == $pagina->id) {
                    $this->db->delete('quizperguntas', ['id' => $pergunta->id]);
                    $this->db->delete('quizalternativas', ['quiz' => $pergunta->id]);
                }
            }

            foreach ($aidExcluidos as $row) {
                $alternativa = $this->db->query('SELECT quizperguntas.pagina, quizalternativas.* FROM quizalternativas JOIN quizperguntas ON quizperguntas.id = quizalternativas.quiz WHERE quizalternativas.id = ?', [$row])->row();
                if ($alternativa->pagina == $pagina->id) {
                    $this->db->delete('quizalternativas', ['id' => $alternativa->id]);
                }
            }

            foreach ($quiz as $row) {
                $verificaPergunta = $this->db->query('SELECT * FROM quizperguntas WHERE id = ? AND pagina = ?', [$row['pid'], $pagina->id])->num_rows();

                if ($verificaPergunta > 0) {
                    $this->db
                        ->where('id', $row['pid'])
                        ->update('quizperguntas', ['pergunta' => $row['pergunta'], 'tipo' => $row['tipoquestao'], 'respostacorreta' => $row['respostacorreta'], 'respostaerrada' => $row['respostaerrada']]);

                    if (isset($row['perguntas'])) {
                        foreach ($row['perguntas'] as $col) {
                            $verificaAlternativa = $this->db->query('SELECT * FROM quizalternativas WHERE id = ? AND quiz = ?', [$col['aid'], $row['pid']])->num_rows();

                            if ($verificaAlternativa > 0) {
                                $this->db
                                    ->where('id', $col['aid'])
                                    ->update('quizalternativas', ['alternativa' => $col['alternativa'], 'correta' => $col['correta']]);
                            } else {
                                $dataQuizAlternativas['quiz'] = $row['pid'];
                                $dataQuizAlternativas['alternativa'] = $col['alternativa'];
                                $dataQuizAlternativas['correta'] = $col['correta'];
                                $this->db->query($this->db->insert_string('quizalternativas', $dataQuizAlternativas));
                            }
                        }
                    }
                } else {
                    $dataQuizPerguntas['pagina'] = $pagina->id;
                    $dataQuizPerguntas['pergunta'] = $row['pergunta'];
                    $dataQuizPerguntas['tipo'] = $row['tipoquestao'];
                    $dataQuizPerguntas['respostacorreta'] = $row['respostacorreta'];
                    $dataQuizPerguntas['respostaerrada'] = $row['respostaerrada'];

                    if ($this->db->query($this->db->insert_string('quizperguntas', $dataQuizPerguntas))) {
                        $dataQuizAlternativas['quiz'] = $this->db->insert_id();

                        foreach ($row['perguntas'] as $col) {
                            $dataQuizAlternativas['alternativa'] = $col['alternativa'];
                            $dataQuizAlternativas['correta'] = $col['correta'];

                            $this->db->query($this->db->insert_string('quizalternativas', $dataQuizAlternativas));
                        }
                    }
                }
            }
        } elseif ($data['modulo'] == 'atividades') {
            $pIds = [];
            $aIds = [];
            $quiz = [];

            $perguntas = $_POST['perguntas'];

            foreach ($perguntas as $pid => $pergunta) {
                $pIds[] = $pid;
                $quiz[$pid] = ['pid' => $pid, 'pergunta' => $pergunta, 'tipoquestao' => $_POST['tipoquestao'][$pid], 'respostacorreta' => $_POST['respostacorreta'][$pid], 'respostaerrada' => $_POST['respostaerrada'][$pid], 'quantidade' => (isset($_POST['alternativas'][$pid]) ? count($_POST['alternativas'][$pid]) : 0)];
                if (!empty($pergunta) && $_POST['tipoquestao'][$pid] == 1) {
                    $alternativas = $_POST['alternativas'][$pid];
                    foreach ($alternativas as $aid => $alternativa) {
                        $aIds[] = $aid;
                        if (!empty($alternativa)) {
                            $quiz[$pid]['perguntas'][] = [
                                'aid' => $aid,
                                'alternativa' => $alternativa,
                                'correta' => isset($_POST['corretas'][$aid]) ? 1 : 0,
                            ];
                        }
                    }
                }
            }

            foreach ($quiz as $row) {
                if ($row['tipoquestao'] == 1) {

                    if ($row['quantidade'] == 0) {
                        exit(json_encode(['retorno' => 0, 'aviso' => "A pergunta \"{$row['pergunta']}\" não tem nenhuma alternativa!"]));
                    }

                    $alternativaCorretas = 0;
                    foreach ($row['perguntas'] as $col) {
                        if ($col['correta'] == 1) {
                            $alternativaCorretas++;
                        }
                    }

                    if ($alternativaCorretas == 0) {
                        exit(json_encode(['retorno' => 0, 'aviso' => "A pergunta \"{$row['pergunta']}\" não tem nenhuma alternativa correta!"]));
                    }
                }
            }

            $quizPerguntas = $this->db->query('SELECT * FROM atividadesperguntas WHERE pagina = ? ORDER BY id ASC', [$pagina->id]);

            $quizPIds = [];
            $quizAIds = [];

            foreach ($quizPerguntas->result() as $row) {
                $quizPIds[] = $row->id;
                $quizAlternativas = $this->db->query('SELECT * FROM atividadesalternativas WHERE quiz = ? ORDER BY id ASC', [$row->id]);
                foreach ($quizAlternativas->result() as $col) {
                    $quizAIds[] = $col->id;
                }
            }

            $pidExcluidos = array_diff($quizPIds, $pIds);
            $aidExcluidos = array_diff($quizAIds, $aIds);

            foreach ($pidExcluidos as $row) {
                $pergunta = $this->db->query('SELECT * FROM atividadesperguntas WHERE id = ?', [$row])->row();
                if ($pergunta->pagina == $pagina->id) {
                    $this->db->delete('atividadesperguntas', ['id' => $pergunta->id]);
                    $this->db->delete('atividadesalternativas', ['quiz' => $pergunta->id]);
                }
            }

            foreach ($aidExcluidos as $row) {
                $alternativa = $this->db->query('SELECT atividadesperguntas.pagina, atividadesalternativas.* FROM atividadesalternativas JOIN atividadesperguntas ON atividadesperguntas.id = atividadesalternativas.quiz WHERE atividadesalternativas.id = ?', [$row])->row();
                if ($alternativa->pagina == $pagina->id) {
                    $this->db->delete('atividadesalternativas', ['id' => $alternativa->id]);
                }
            }

            foreach ($quiz as $row) {
                $verificaPergunta = $this->db->query('SELECT * FROM atividadesperguntas WHERE id = ? AND pagina = ?', [$row['pid'], $pagina->id])->num_rows();

                if ($verificaPergunta > 0) {
                    $this->db
                        ->where('id', $row['pid'])
                        ->update('atividadesperguntas', ['pergunta' => $row['pergunta'], 'tipo' => $row['tipoquestao'], 'respostacorreta' => $row['respostacorreta'], 'respostaerrada' => $row['respostaerrada']]);

                    if (isset($row['perguntas'])) {
                        foreach ($row['perguntas'] as $col) {
                            $verificaAlternativa = $this->db->query('SELECT * FROM atividadesalternativas WHERE id = ? AND quiz = ?', [$col['aid'], $row['pid']])->num_rows();

                            if ($verificaAlternativa > 0) {
                                $this->db
                                    ->where('id', $col['aid'])
                                    ->update('atividadesalternativas', ['alternativa' => $col['alternativa'], 'correta' => $col['correta']]);
                            } else {
                                $dataQuizAlternativas['quiz'] = $row['pid'];
                                $dataQuizAlternativas['alternativa'] = $col['alternativa'];
                                $dataQuizAlternativas['correta'] = $col['correta'];
                                $this->db->query($this->db->insert_string('atividadesalternativas', $dataQuizAlternativas));
                            }
                        }
                    }
                } else {
                    $dataQuizPerguntas['pagina'] = $pagina->id;
                    $dataQuizPerguntas['pergunta'] = $row['pergunta'];
                    $dataQuizPerguntas['tipo'] = $row['tipoquestao'];
                    $dataQuizPerguntas['respostacorreta'] = $row['respostacorreta'];
                    $dataQuizPerguntas['respostaerrada'] = $row['respostaerrada'];

                    if ($this->db->query($this->db->insert_string('atividadesperguntas', $dataQuizPerguntas))) {
                        $dataQuizAlternativas['quiz'] = $this->db->insert_id();

                        foreach ($row['perguntas'] as $col) {
                            $dataQuizAlternativas['alternativa'] = $col['alternativa'];
                            $dataQuizAlternativas['correta'] = $col['correta'];

                            $this->db->query($this->db->insert_string('atividadesalternativas', $dataQuizAlternativas));
                        }
                    }
                }
            }
        } elseif (in_array($data['modulo'], ['aula-digital', 'jogos', 'livros-digitais', 'experimentos', 'softwares', 'audios', 'links-externos', 'multimidia'])) {
            $data['categoria_biblioteca'] = $_POST['categoria_biblioteca'];
            $data['titulo_biblioteca'] = $_POST['titulo_biblioteca'];
            $data['tags_biblioteca'] = $_POST['tags_biblioteca'];
            $data['biblioteca'] = $_POST['biblioteca'];

            if (empty($_POST['biblioteca'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Selecione um item da Biblioteca para continuar']));
            }
        }

        if ($pagina->modulo == 'upload' && $data['modulo'] != 'upload') {
            if (is_file('./arquivos/pdf/' . $pagina->pdf) && $pagina->pdf != $data['pdf']) {
                @unlink('./arquivos/pdf/' . $pagina->pdf);
            }
        }

        if (!$this->db->where('id', $pagina->id)->update('paginas', $data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar página do curso, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        if (count(@$data['audio']) > 0) {
            # Apaga arquivos temporários
            $arquivosTemp = $this->db->query('
                SELECT * FROM arquivos_temp
                WHERE id_usuario = ? AND arquivo = ?', [$this->session->userdata('id'), './arquivos/media/' . $data['audio']]);

            foreach ($arquivosTemp->result() as $linha) {
                $this->db
                    ->where('id', $linha->id)
                    ->delete('arquivos_temp');
            }

            // Verifica se houve mudança no arquivo
            if ($data['audio'] !== $pagina->audio) {
                $uploadDirectory = './arquivos/media/' . $pagina->audio;
                @unlink($uploadDirectory);
            }
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Página do curso editada com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/paginascurso/' . $curso->id)]);
    }

    public function limparArquivosTemp()
    {
        $arquivosTemp = $this->db->query('SELECT * FROM arquivos_temp WHERE id_usuario = ?', $this->session->userdata('id'));
        foreach ($arquivosTemp->result() as $linha) {
            unlink($linha->arquivo);
            $this->db->delete('arquivos_temp', ['id' => $linha->id]);
        }
    }

    public function excluirpaginacurso()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $pagina = $this->db->query('SELECT * FROM paginas WHERE id = ?', [$this->uri->rsegment(3)])->row();
        $curso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$pagina->curso])->row();

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->usuario != $this->session->userdata('id')) {
                redirect(site_url('home/cursos'));
            }
        }

        //Excluir atividades e páginas
        $this->db
            ->where('id', $pagina->id)
            ->delete('paginas');

        $this->db
            ->where('pagina', $pagina->id)
            ->delete('atividadesperguntas');

        $this->db
            ->where('pagina', $pagina->id)
            ->delete('quizperguntas');

        $this->db->query('DELETE FROM atividadesalternativas
                          WHERE quiz NOT IN (SELECT id FROM atividadesperguntas)');

        $this->db->query('DELETE FROM quizalternativas
                          WHERE quiz NOT IN (SELECT id FROM quizperguntas)');

        redirect(site_url('home/paginascurso/' . $curso->id));
    }

    public function novocurso()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $this->load->view('novo_curso');
    }

    public function novocurso_json()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!"']));
        }

        # Variaveis do post
        $data = $this->input->post();
        if (isset($data['peoplenet_token'])) {
            unset($data['peoplenet_token']);
        }
        if (isset($data['submit'])) {
            unset($data['submit']);
        }

        $data['usuario'] = $this->session->userdata('id');
        $data['tipo'] = $this->session->userdata('tipo');

        $data['publico'] = 0;
        $data['gratuito'] = 0;

        $data['datacadastro'] = mdate('%Y-%m-%d %H:%i:%s');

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

        $data['publico'] = isset($data['publico']) ? 1 : 0;
        # Validação
        if ($data['curso'] == '') {
            $name = str_replace('_', ' ', $data['curso']);
            $name = ucfirst($name);
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "' . $name . '" não pode ficar em branco']));
        }

        if (!$this->db->query($this->db->insert_string('ead_cursos', $data))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro de curso, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de curso efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/cursos')]);
    }

    public function editarcurso()
    {
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        $curso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$this->uri->rsegment(3)])->row();

        $usuarios = $this->db->query("SELECT * FROM usuarios WHERE tipo IN ('administrador', 'empresa') ORDER BY tipo ASC");

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->usuario != $this->session->userdata('id')) {
                redirect(site_url('home/cursos'));
            }
        }

        $data['row'] = $curso;
        $data['usuarios'] = $usuarios;

        $this->load->view('editar_curso', $data);
    }

    public function editarcurso_json()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!"']));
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
            if ($curso->usuario != $this->session->userdata('id')) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
            }
        }

        $data['dataeditado'] = mdate('%Y-%m-%d %H:%i:%s');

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

                if (!$this->upload->do_upload('foto_treinamento')) {
                    exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
                }

                $foto = $this->upload->data();
                $data['foto_treinamento'] = utf8_encode($foto['file_name']);
            }
        }

        # Validação
        if ($data['curso'] == '') {
            $name = str_replace('-', ' ', $data['curso']);
            $name = ucfirst($name);
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "' . $name . '" não pode ficar em branco']));
        }

        //Caso for administrador, verifica o usuário
        if ($this->session->userdata('tipo') == 'administrador') {
            # Validação usuario
            if (empty($data['usuario'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo usuário não pode ficar em branco']));
            }

            $usuario = $this->db->query('SELECT tipo FROM usuarios WHERE id = ?', $data['usuario']);

            if ($usuario->num_rows() < 1) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo usuário não pode ficar em branco']));
            }

            $tipoUsuario = $usuario->row(0);
            $data['tipo'] = $tipoUsuario->tipo;
        }

        if (!$this->db->where('id', $data['id'])->update('ead_cursos', $data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar curso, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Curso editado com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/cursos')]);
    }

    public function excluircurso()
    {
        # Listagem da pasta
        $pathPdf = 'arquivos/pdf/';
        $pathMedia = 'arquivos/media/';

        # Arquivos
        $arquivosPdf[] = null;
        $arquivosMedia[] = null;
        $localizadosPdf[] = null;
        $localizadosMedia[] = null;

        # Verificar arquivos no banco
        $paginas = $this->db->query('SELECT pdf, audio, video FROM paginas
                                    WHERE curso = ?
                                    GROUP BY pdf, audio, video', [$this->uri->rsegment(3)]);

        # Excluir arquivos
        foreach ($paginas->result() as $file) {
            if (!empty($file->pdf) || !empty($file->audio) || !empty($fileAudio)) {

                if (!empty($file->pdf)) {
                    $arquivosPdf[] = $file->pdf;
                }
                if (!empty($file->audio)) {
                    $arquivosMedia[] = $file->audio;
                }
                if (!empty($file->video)) {
                    $arquivosMedia[] = $file->video;
                }

                $arquivos = $this->db->query('SELECT pdf, audio, video FROM paginas WHERE curso != ? AND
                pdf = ? OR audio = ? OR video = ? GROUP BY pdf, audio, video', [$this->uri->rsegment(3), $file->pdf, $file->audio, $file->video]);

                # Verifica se localizou algum arquivo
                if ($arquivos->num_rows() > 0) {
                    foreach ($arquivos->result() as $files) {
                        if (!empty($files->pdf)) {
                            $localizadosPdf[] = $files->pdf;
                        }
                        if (!empty($files->audio)) {
                            $localizadosMedia[] = $files->audio;
                        }
                        if (!empty($files->video)) {
                            $localizadosMedia[] = $files->audio;
                        }
                    }
                }
            }
        }

        # Deleta os arquivos que não foram localizados
        foreach ($arquivosPdf as $pdf) {
            if (!in_array($pdf, $localizadosPdf)) {
                unlink($pathPdf . $pdf);
            }
        }
        foreach ($arquivosMedia as $media) {
            if (!in_array($media, $localizadosMedia)) {
                unlink($pathMedia . $media);
            }
        }

        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }

        # Excluir curso e páginas
        $curso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$this->uri->rsegment(3)])->row();

        if ($this->session->userdata('tipo') != 'administrador') {
            if ($curso->usuario != $this->session->userdata('id')) {
                redirect(site_url('home/cursos'));
            }
        }

        $this->db
            ->where('id', $curso->id)
            ->delete('ead_cursos');

        $this->db
            ->where('curso', $curso->id)
            ->delete('paginas');

        //Excluir atividades e quiz
        $this->db->query('DELETE FROM atividadesperguntas
                          WHERE pagina NOT IN (SELECT id FROM paginas)');

        $this->db->query('DELETE FROM quizperguntas
                          WHERE pagina NOT IN (SELECT id FROM paginas)');

        $this->db->query('DELETE FROM atividadesalternativas
                          WHERE quiz NOT IN (SELECT id FROM atividadesperguntas)');

        $this->db->query('DELETE FROM quizalternativas
                          WHERE quiz NOT IN (SELECT id FROM quizperguntas)');

        redirect(site_url('home/cursos'));
    }

    public function solicitarcurso_json()
    {
        header('Content-type: text/json');

        $this->load->helper('phpmailer');

        $curso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$this->uri->rsegment(3)])->row();

        $sucesso = 0;

        if ($this->session->userdata('tipo') == 'empresa') {
            if ($curso->tipo != 'administrador') {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
            }

            $administradores = $this->db->query('SELECT * FROM usuarios WHERE tipo = ?', ['administrador']);

            foreach ($administradores->result() as $row) {
                $nome = $row->nome;
                $email = $row->email;

                $assunto = 'LMS - Solicitação de curso';
                $mensagem = "<div style='text-align: center;'>
                <h1>LMS</h1>
                </div>
                <hr />
                <p>Prezado(a) $nome,</p>
                <p>Foi solicitado um curso, segue abaixo os dados da empresa e do curso solicitado.</p>
                <p><strong>Empresa:</strong> {$this->session->userdata('nome')} - {$this->session->userdata('email')}</p>
                <p><strong>Curso:</strong> $curso->curso</p>";

                if (mail($email, $assunto, $mensagem)) {
                    $sucesso = 1;
                }
            }
        } elseif ($this->session->userdata('tipo') == 'funcionario') {
            $usuario = $this->db->query('SELECT * FROM usuarios WHERE id = ?', [$this->session->userdata('id')])->row();
            $empresa = $this->db->query('SELECT * FROM usuarios WHERE id = ?', [$usuario->id_empresa])->row();

            if ($curso->tipo != 'administrador' && $curso->usuario != $usuario->id_empresa) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
            }

            $nome = $empresa->nome;
            $email = $empresa->email;

            $assunto = 'LMS - Solicitação de curso';
            $mensagem = "<div style='text-align: center;'>
                <h1>LMS</h1>
                </div>
                <hr />
                <p>Prezado(a) $nome,</p>
                <p>Foi solicitado um curso, segue abaixo os dados do funcionário e do curso solicitado.</p>
                <p><strong>Funcionário:</strong> {$this->session->userdata('nome')} - {$this->session->userdata('email')}</p>
                <p><strong>Curso:</strong> $curso->curso</p>";

            if (mail($email, $assunto, $mensagem)) {
                $sucesso = 1;
            }
        }

        if (!$sucesso) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao solicitar treinamento, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Treinamento solicitado com sucesso ao administrador da plataforma; em breve entraremos em contato para a liberação do mesmo']);
    }

    public function estruturas()
    {
        $this->load->view('estruturas');
    }

    public function cargo_funcao()
    {
        $this->load->view('cargo_funcao');
    }

    public function novofuncionario()
    {

        $empresa = $this->db
            ->select("id, IFNULL(max_colaboradores, 'sem limite') AS max_colaboradores", false)
            ->where('id', $this->session->userdata('id'))
            ->get('usuarios')
            ->row();

        $data['qtde_max_colaboradores'] = $empresa->max_colaboradores;

        $data['qtde_colaboradores'] = $this->db
            ->where('id_empresa', $empresa->id)
            ->where('tipo', 'funcionario')
            ->get('usuarios')
            ->num_rows();

        $usuarios = $this->db
            ->select('nome')
            ->where('id_empresa', $empresa->id)
            ->group_by('id')
            ->get('usuarios')
            ->result();

        $data['funcionarios'] = ['' => 'digite ou selecione...'];
        foreach ($usuarios as $usuario) {
            $data['funcionarios'][$usuario->nome] = $usuario->nome;
        }

        $deptos = $this->db
            ->select('DISTINCT(depto) AS nome')
            ->where('id_empresa', $empresa->id)
            ->where('CHAR_LENGTH(depto) >', 0)
            ->get('usuarios')
            ->result();

        $data['depto'] = ['' => 'digite ou selecione...'];
        foreach ($deptos as $depto) {
            $data['depto'][$depto->nome] = $depto->nome;
        }

        $areas = $this->db
            ->select('DISTINCT(area) AS nome')
            ->where('id_empresa', $empresa->id)
            ->where('CHAR_LENGTH(area) >', 0)
            ->get('usuarios')
            ->result();

        $data['area'] = ['' => 'digite ou selecione...'];
        foreach ($areas as $area) {
            $data['area'][$area->nome] = $area->nome;
        }

        $setores = $this->db
            ->select('DISTINCT(setor) AS nome')
            ->where('id_empresa', $empresa->id)
            ->where('CHAR_LENGTH(setor) >', 0)
            ->get('usuarios')
            ->result();

        $data['setor'] = ['' => 'digite ou selecione...'];
        foreach ($setores as $setor) {
            $data['setor'][$setor->nome] = $setor->nome;
        }

        $contratos = $this->db
            ->select('DISTINCT(contrato) AS nome')
            ->where('id_empresa', $empresa->id)
            ->where('CHAR_LENGTH(contrato) >', 0)
            ->get('usuarios')
            ->result();

        $data['contrato'] = ['' => 'digite ou selecione...'];
        foreach ($contratos as $contrato) {
            $data['contrato'][$contrato->nome] = $contrato->nome;
        }

        $centroCustos = $this->db
            ->select('DISTINCT(centro_custo) AS nome')
            ->where('id_empresa', $empresa->id)
            ->where('CHAR_LENGTH(centro_custo) >', 0)
            ->get('usuarios')
            ->result();

        $data['centro_custo'] = ['' => 'digite ou selecione...'];
        foreach ($centroCustos as $centroCusto) {
            $data['centro_custo'][$centroCusto->nome] = $centroCusto->nome;
        }

        $cargos = $this->db
            ->select('DISTINCT(cargo) AS nome')
            ->where('id_empresa', $empresa->id)
            ->where('CHAR_LENGTH(cargo) >', 0)
            ->get('usuarios')
            ->result();

        $data['cargo'] = ['' => 'digite ou selecione...'];
        foreach ($cargos as $cargo) {
            $data['cargo'][$cargo->nome] = $cargo->nome;
        }

        $funcoes = $this->db
            ->select('DISTINCT(funcao) AS nome')
            ->where('id_empresa', $empresa->id)
            ->where('CHAR_LENGTH(funcao) >', 0)
            ->get('usuarios')
            ->result();

        $data['funcao'] = ['' => 'digite ou selecione...'];
        foreach ($funcoes as $funcao) {
            $data['funcao'][$funcao->nome] = $funcao->nome;
        }

        $this->load->view('novo_funcionario', $data);
    }

    public function getfuncionarios()
    {
        $this->load->library('pagination');

        $query = $this->input->post('busca');
        $pdi = $this->input->post('pdi');
        $status = $this->input->post('status');

        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');
        $cargo = $this->input->post('cargo');
        $funcao = $this->input->post('funcao');
        $contrato = $this->input->post('contrato');

        $queryWhere = ' WHERE id_empresa = ? AND tipo in (?, ?)';
        $dataWhere[] = $this->session->userdata('empresa');
        $dataWhere[] = 'funcionario';
        $dataWhere[] = 'selecionador';

        if (!empty($query)) {
            $queryWhere .= ' AND (nome LIKE ? OR email LIKE ?)';
            $dataWhere[] = "%$query%";
            $dataWhere[] = "%$query%";
        }

        if (!empty($pdi)) {
            $queryWhere .= ' AND (id in (select id_usuario from pdi where status = ?))';
            $dataWhere[] = $pdi;
        }

        if ($status !== '') {
            $queryWhere .= ' AND status = ?';
            $dataWhere[] = $status;
        }

        if (!empty($depto)) {
            $queryWhere .= ' AND depto = ?';
            $dataWhere[] = $depto;
        }

        if (!empty($area)) {
            $queryWhere .= ' AND area = ?';
            $dataWhere[] = $area;
        }

        if (!empty($setor)) {
            $queryWhere .= ' AND setor = ?';
            $dataWhere[] = $setor;
        }

        if (!empty($cargo)) {
            $queryWhere .= ' AND cargo = ?';
            $dataWhere[] = $cargo;
        }

        if (!empty($funcao)) {
            $queryWhere .= 'AND funcao = ?';
            $dataWhere[] = $funcao;
        }

        if (!empty($contrato)) {
            $queryWhere .= ' AND contrato = ?';
            $dataWhere[] = $contrato;
        }

        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';

        $config['first_link'] = 'Primeira';
        $config['first_tag_open'] = '<li>';
        $config['first_tag_close'] = '</li>';

        $config['last_link'] = 'Última';
        $config['last_tag_open'] = '<li>';
        $config['last_tag_close'] = '</li>';

        $config['next_link'] = '&gt;';
        $config['next_tag_open'] = '<li>';
        $config['next_tag_close'] = '</li>';

        $config['prev_link'] = '&lt;';
        $config['prev_tag_open'] = '<li>';
        $config['prev_tag_close'] = '</li>';

        $config['cur_tag_open'] = '<li class="active"><a href="#">';
        $config['cur_tag_close'] = '</a></li>';

        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';

        $config['base_url'] = site_url('home/getfuncionarios');
        $config['total_rows'] = $this->db->query("SELECT * FROM usuarios $queryWhere", $dataWhere)->num_rows();
        $config['per_page'] = 1000;

        $this->pagination->initialize($config);

        $dataWhere[] = (int)$this->uri->rsegment(3, 0);
        $dataWhere[] = $config['per_page'];

        $data['total'] = $this->db->query('SELECT * FROM usuarios WHERE id_empresa = ? AND tipo in (?, ?)', [$this->session->userdata('id'), 'funcionario', 'selecionador'])->num_rows();
        $data['busca'] = "busca=$query&pdi=$pdi&status=$status";
        $data['busca'] .= "&depto=$depto&area=$area&setor=$setor&cargo=$cargo&funcao=$funcao&contrato=$contrato";
        $data['busca'] .= "&{$this->security->get_csrf_token_name()}={$this->security->get_csrf_hash()}";
        $data['query'] = $this->db->query("SELECT * FROM usuarios $queryWhere ORDER BY nome ASC LIMIT ?, ?", $dataWhere);

        $this->load->view('getfuncionarios', $data);
    }

    public function getfuncionarios1()
    {
        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db
            ->select('*', false)
            ->select("CONCAT_WS('/', depto, area, setor) AS estrutura", false)
            ->select("CONCAT(cargo, '/', funcao) AS cargo_funcao", false)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where_in('tipo', ['funcionario', 'selecionador']);
        if (!empty($busca['busca'])) {
            $qb
                ->group_start()
                ->like('nome', $busca['busca'])
                ->or_like('email', $busca['busca'])
                ->or_like('matricula', $busca['busca'])
                ->or_like('codigo_pj', $busca['busca'])
                ->or_like('municipio', $busca['busca'])
                ->group_end();
        }
        if (!empty($busca['pdi'])) {
            $qb->where("id IN (SELECT id_usuario FROM pdi WHERE status = '{$busca['pdi']}')", null, false);
        }
        if (!empty($busca['status'])) {
            $qb->where('status', $busca['status']);
        }
        if (!empty($busca['depto'])) {
            $qb->where('depto', $busca['depto']);
        }
        if (!empty($busca['area'])) {
            $qb->where('area', $busca['area']);
        }
        if (!empty($busca['setor'])) {
            $qb->where('setor', $busca['setor']);
        }
        if (!empty($busca['cargo'])) {
            $qb->where('cargo', $busca['cargo']);
        }
        if (!empty($busca['funcao'])) {
            $qb->where('funcao', $busca['funcao']);
        }
        if (!empty($busca['contrato'])) {
            $qb->where('contrato', $busca['contrato']);
        }
        if (!empty($busca['tipo_vinculo'])) {
            $qb->where('tipo_vinculo', $busca['tipo_vinculo']);
        }
        if (!empty($busca['matricula'])) {
            $qb->where('matricula', $busca['matricula']);
        }
        if (!empty($busca['nivel_acesso'])) {
            $qb->where('nivel_acesso', $busca['nivel_acesso']);
        }
        $sql = $qb->get_compiled_select('usuarios');

        $config = [
            'select' => ['id', 'nome', 'status', 'matricula', 'estrutura', 'nivel_acesso', 'cargo_funcao'],
            'search' => ['id', 'nome', 'matricula', 'email', 'codigo_pj', 'municipio'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->query($sql);

        $this->load->model('usuario_model', 'UsuarioModel');

        $status = $this->UsuarioModel::STATUS;
        $niveisAcesso = $this->UsuarioModel::NIVEIS_ACESSO;

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->nome,
                $status[$row->status] ?? null,
                $row->matricula,
                implode('/', array_filter(explode('/', $row->estrutura))),
                $niveisAcesso[$row->nivel_acesso] ?? null,
                implode('/', array_filter(explode('/', $row->cargo_funcao))),
                '<a class="btn btn-primary btn-xs" href="' . site_url('funcionario/editar/' . $row->id) . '"><i class="fa fa-pencil"></i> Editar</a>
				 <button class="btn btn-success btn-xs" onclick="duplicarFuncionario(\'' . $row->id . '\')"><i class="fa fa-clone"></i> Duplicar</button>
				 <button class="btn btn-danger btn-xs excluir" onclick="deleteFuncionario(\'' . $row->id . '\')"><i class="fa fa-trash"></i> Excluir</button>',
            ];
        }

        $output->data = $data;

        $filtro = $this->get_filtros_usuarios($busca['depto'], $busca['area'], $busca['setor'], $busca['cargo'], $busca['funcao']);
        if ($this->session->userdata('tipo') == 'funcionario') {
            if (!in_array($this->session->userdata('nivel'), [9, 10])) {
                unset($filtro['area'][''], $filtro['setor']['']);
            }
            unset($filtro['depto']['']);
        }

        $output->areas = form_dropdown('', $filtro['area'], $busca['area']);
        $output->setores = form_dropdown('', $filtro['setor'], $busca['setor']);
        $output->cargos = form_dropdown('', $filtro['cargo'], $busca['cargo']);
        $output->funcoes = form_dropdown('', $filtro['funcao'], $busca['funcao']);

        echo json_encode($output);
    }


    public function getavaliado1()
    {
        $sql = "SELECT id,
                       nome 
                FROM usuarios 
                WHERE id = {$this->uri->rsegment(3)}";
        $avaliado = $this->db->query($sql)->row();

        $empresa = $this->session->userdata('empresa');
        $arrSql = ['depto', 'area', 'setor', 'cargo', 'funcao'];

        $data = array_combine($arrSql, array_pad([], count($arrSql), []));

        foreach ($arrSql as $field) {
            $sql = "SELECT DISTINCT(TRIM($field)) AS $field 
                    FROM usuarios 
                    WHERE id_empresa = '$empresa' AND NOT
                          ($field IS NULL OR $field = '')";

            $rows = $this->db->query($sql)->result_array();

            $data[$field] = ['' => 'Todos'];
            foreach ($rows as $row) {
                $data[$field][$row[$field]] = $row[$field];
            }
        }
        $data['titulo'] = 'Avaliação por Período de Experiência';
        $data['id_avaliado'] = '';
        $data['avaliado'] = '';
        if ($avaliado) {
            $data['id_avaliado'] = $avaliado->id;
            $data['titulo'] = "Avaliações Colaborador - $avaliado->nome";
        }
        $data['id_empresa'] = $empresa;
        $data['id_avaliacao'] = '';
        $data['tipo'] = '2';
        $data['data_inicio'] = '';
        $data['data_termino'] = '';

        $modelos = $this->db
            ->get_where('avaliacao_exp_modelos', ['tipo' => 'P'])
            ->result();

        $data['id_modelo'] = ['' => 'selecione...'];
        foreach ($modelos as $modelo) {
            $data['id_modelo'][$modelo->id] = $modelo->nome;
        }

        $avaliadores = $this->db
            ->select('nome, id')
            ->where('id_empresa', $empresa)
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $data['colaboradores'] = ['' => 'selecione...'];
        foreach ($avaliadores as $avaliador) {
            $data['colaboradores'][$avaliador->id] = $avaliador->nome;
        }

        return $data;
    }

    public function getpdi1(): array
    {
        $row = $this->db
            ->get_where('usuarios', ['id' => $this->uri->rsegment(3)])
            ->row();

        $data['id_usuario'] = $row->id;
        $data['nome_usuario'] = $row->nome;
        $data['funcao_usuario'] = $row->funcao;

        return $data;
    }

    public function funcionarios()
    {
        $empresa = $this->session->userdata('empresa');
        $arrSql = ['depto', 'area', 'setor', 'cargo', 'funcao', 'contrato'];

        $data = array_combine($arrSql, array_pad([], count($arrSql), []));

        foreach ($arrSql as $field) {
            $sql = "SELECT DISTINCT(TRIM($field)) AS $field 
                    FROM usuarios 
                    WHERE id_empresa = '$empresa' AND NOT
                          ($field IS NULL OR $field = '')";

            $rows = $this->db->query($sql)->result_array();

            $data[$field] = ['' => 'Todos'];
            foreach ($rows as $row) {
                $data[$field][$row[$field]] = $row[$field];
            }
        }

        $this->load->view('funcionarios', $data);
    }

    public function funcionarios1()
    {
        $empresa = $this->session->userdata('empresa');
        $arrSql = ['depto', 'area', 'setor', 'matricula', 'cargo', 'funcao', 'contrato', 'matricula', 'nivel_acesso'];
        $data = array_combine($arrSql, array_pad([], count($arrSql), []));

        foreach ($arrSql as $field) {
            $rows = $this->db
                ->select("DISTINCT(TRIM($field)) AS $field", false)
                ->where('id_empresa', $empresa)
                ->where("CHAR_LENGTH($field) >", 0)
                ->order_by($field, 'asc')
                ->get('usuarios')
                ->result();

            if (in_array($field, ['area', 'funcao', 'matricula'])) {
                $data[$field] = ['' => 'Todas'] + array_column($rows, $field, $field);
            } else {
                $data[$field] = ['' => 'Todos'] + array_column($rows, $field, $field);
            }
        }

        $this->load->model('usuario_model', 'UsuarioModel');

        $nivelAcesso = ['' => 'Todos'] + $this->UsuarioModel::NIVEIS_ACESSO;
        $data['nivel_acesso'] = array_intersect_key($nivelAcesso, $data['nivel_acesso']);

        $this->load->view('funcionarios1', $data);
    }

    public function cursosfuncionario()
    {
        $data['row'] = $this->db->query('SELECT * FROM usuarios WHERE id = ?', [$this->uri->rsegment(3)])->row();

        $this->load->view('cursos_funcionario', $data);
    }

    public function getcursosfuncionario()
    {
        $this->load->library('pagination');

        $query = $_POST['busca'];

        $queryWhere = 'WHERE id IN (SELECT curso FROM usuarioscursos WHERE usuario = ?) ';
        $dataWhere[] = $this->uri->rsegment(3);

        if (!empty($query)) {
            $queryWhere .= 'AND (curso LIKE ?)';
            $dataWhere[] = "%$query%";
        }

        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';

        $config['first_link'] = 'Primeira';
        $config['first_tag_open'] = '<li>';
        $config['first_tag_close'] = '</li>';

        $config['last_link'] = 'Última';
        $config['last_tag_open'] = '<li>';
        $config['last_tag_close'] = '</li>';

        $config['next_link'] = '&gt;';
        $config['next_tag_open'] = '<li>';
        $config['next_tag_close'] = '</li>';

        $config['prev_link'] = '&lt;';
        $config['prev_tag_open'] = '<li>';
        $config['prev_tag_close'] = '</li>';

        $config['cur_tag_open'] = '<li class="active"><a href="#">';
        $config['cur_tag_close'] = '</a></li>';

        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';

        $config['base_url'] = site_url('home/getcursosfuncionario/' . $this->uri->rsegment(3));
        $config['total_rows'] = $this->db->query("SELECT * FROM ead_cursos $queryWhere", $dataWhere)->num_rows();
        $config['per_page'] = 20;
        $config['uri_segment'] = 4;

        $this->pagination->initialize($config);

        $dataWhere[] = (int)$this->uri->rsegment(4, 0);
        $dataWhere[] = $config['per_page'];

        $data['total'] = $this->db->query('SELECT * FROM ead_cursos WHERE id IN (SELECT curso FROM usuarioscursos WHERE usuario = ?)', [$this->uri->rsegment(3)])->num_rows();
        $data['busca'] = "busca=$query&{$this->security->get_csrf_token_name()}={$this->security->get_csrf_hash()}";
        $data['query'] = $this->db->query("SELECT c.*,
                                            (SELECT COUNT(*) FROM paginas p WHERE p.curso = c.id AND p.modulo = 'atividades') AS total_atividades
                                           FROM ead_cursos c $queryWhere ORDER BY c.id DESC LIMIT ?,?", $dataWhere);

        # Separa a quantidade de alternativas e acertos
        foreach ($data['query']->result() as $row) {
            $data['atividades'][$row->id] = $this->db->query('SELECT status, pagina
                                                              FROM usuariosatividades
                                                              WHERE curso = ? AND usuario = ?
                                                              ', [$row->id, $this->uri->rsegment(3)])->result();
        }

        $this->load->view('getcursosfuncionario', $data);
    }

    public function novocursofuncionario()
    {
        $data['row'] = $this->db->query('SELECT * FROM usuarios WHERE id = ?', [$this->uri->rsegment(3)])->row();
        $data['cursos'] = $this->db->query('SELECT * FROM ead_cursos WHERE usuario = ? AND id NOT IN
                                            (SELECT curso FROM usuarioscursos WHERE usuario = ?) ||
                                            id IN (SELECT curso FROM usuarioscursos WHERE usuario = ? AND usuario <> ?)', [$this->session->userdata('empresa'), $this->uri->rsegment(3),
            $this->session->userdata('empresa'), $this->uri->rsegment(3)]);

        $this->load->view('novo_curso_funcionario', $data);
    }

    public function novocursofuncionario_json()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        $data['usuario'] = $this->uri->rsegment(3);
        $data['curso'] = $this->input->post('curso');
        $data['data_inicio'] = $this->input->post('data_inicio');
        if ($data['data_inicio']) {
            $data['data_inicio'] = strToDate($data['data_inicio']);
        }
        $data['data_maxima'] = $this->input->post('data_maxima');
        if ($data['data_maxima']) {
            $data['data_maxima'] = strToDate($data['data_maxima']);
        }

        if (($data['data_inicio'] && $data['data_maxima']) && $data['data_inicio'] > $data['data_maxima']) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A data de início deve ser igual ou menor do que a data de término!']));
        }

        $data['nota_aprovacao'] = $this->input->post('nota_aprovacao');
        $data['datacadastro'] = mdate('%Y-%m-%d %H:%i:%s');
        $total = 0;
        $permissoes = 0;

        $verificausuario = $this->db->query('SELECT * FROM usuarios WHERE id = ?', [$this->uri->rsegment(3)])->row();

        if ($verificausuario->id_empresa != $this->session->userdata('id')) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse usuário não é válido!']));
        }

        if (empty($data['curso'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Selecione o campo "Treinamento"']));
        }

        $verifcacurso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ? AND ((tipo = ? AND publico = ?) OR (usuario = ?))', [$data['curso'], 'administrador', 0, $this->session->userdata('id')])->num_rows();
        $verificacursoliberado = $this->db->query('SELECT * FROM usuarioscursos WHERE usuario = ?  AND curso = ?', [$this->session->userdata('id'), $data['curso']]);

        if ($verifcacurso == 0 && $verificacursoliberado->num_rows() == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse treinamento não é válido!']));
        }

        //Verificar quantidade de colaboradores
        foreach ($verificacursoliberado->result() as $row) {
            $permissoes = $row->colaboradores_maximo;
            $total += $this->db->query('SELECT * FROM usuarioscursos WHERE usuario IN (SELECT id FROM usuarios WHERE id_empresa = ? OR id = ?) AND curso = ?', [$this->session->userdata('id'), $this->session->userdata('id'), $data['curso']])->num_rows();
        }

        $total -= 1;

        if ($permissoes <> 0 && $total >= $permissoes) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Número máximo de colaboradores excede ao limite contratado, para aumentar este número contate o gestor da plataforma via "Fale Conosco" ou envie um email para contato@peoplenetcorp.com.br']));
        }

        $verificacursofuncionario = $this->db->query('SELECT * FROM usuarioscursos WHERE usuario = ? AND curso = ?', [$data['usuario'], $data['curso']]);

        if ($verificacursofuncionario->num_rows() > 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse treinamento já está vinculado para esse funcionário!']));
        }

        if (!$this->db->query($this->db->insert_string('usuarioscursos', $data))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro de treinamento para funcionário, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de treinamento para funcionário efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/cursosfuncionario/' . $data['usuario'])]);
    }

    public function editarcursofuncionario()
    {
        $data['usuario'] = $this->db->query('SELECT * FROM usuarios WHERE id = ?', [$this->uri->rsegment(3)])->row();

        $data['row'] = $this->db->query("SELECT a.id,
                                                a.curso, 
                                                b.curso AS nome_curso,
                                                DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio, 
                                                DATE_FORMAT(a.data_maxima, '%d/%m/%Y') AS data_maxima,
                                                a.nota_aprovacao
                                         FROM usuarioscursos a 
                                         INNER JOIN ead_cursos b ON b.id = a.curso
                                         WHERE a.usuario = ? AND a.curso = ?", [$this->uri->rsegment(3), $this->uri->rsegment(4)])->row();

        $data['cursos'] = $this->db->query('SELECT * FROM ead_cursos WHERE usuario = ? AND id NOT IN
                                            (SELECT curso FROM usuarioscursos WHERE usuario = ?) ||
                                            id IN (SELECT curso FROM usuarioscursos WHERE usuario = ? AND usuario <> ?)', [$this->session->userdata('empresa'), $this->uri->rsegment(3),
            $this->session->userdata('empresa'), $this->uri->rsegment(3)]);

        $this->load->view('editar_curso_funcionario', $data);
    }

    public function editarcursofuncionario_json()
    {
        header('Content-type: text/json');

        $this->load->helper(['date']);

        $id = $this->input->post('id');
        $data['usuario'] = $this->uri->rsegment(3);
        $data['curso'] = $this->input->post('curso');
        $data['data_inicio'] = strToDate($this->input->post('data_inicio'));
        $data['data_maxima'] = strToDate($this->input->post('data_maxima'));

        if (($data['data_inicio'] && $data['data_maxima']) && $data['data_inicio'] > $data['data_maxima']) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A data de início deve ser igual ou menor do que a data de término!']));
        }

        $data['nota_aprovacao'] = $this->input->post('nota_aprovacao');

        $total = 0;
        $permissoes = 0;

        $verificausuario = $this->db->query('SELECT * FROM usuarios WHERE id = ?', [$this->uri->rsegment(3)])->row();

        if ($verificausuario->id_empresa != $this->session->userdata('id')) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse usuário não é válido!']));
        }

        if (empty($data['curso'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Selecione o campo "Treinamento"']));
        }

        $verifcacurso = $this->db->query('SELECT * FROM ead_cursos WHERE id = ? AND ((tipo = ? AND publico = ?) OR (usuario = ?))', [$data['curso'], 'administrador', 0, $this->session->userdata('id')])->num_rows();

        $verificacursoliberado = $this->db->query('SELECT * FROM usuarioscursos WHERE id = ?', [$id]);

        if ($verifcacurso == 0 && $verificacursoliberado->num_rows() == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse treinamento não é válido!']));
        }

        //Verificar quantidade de colaboradores
        foreach ($verificacursoliberado->result() as $row) {
            $permissoes += $row->colaboradores_maximo;
            $total += $this->db->query('SELECT * FROM usuarioscursos WHERE usuario IN (SELECT id FROM usuarios WHERE id_empresa = ? OR id = ?) AND curso = ?', [$this->session->userdata('id'), $this->session->userdata('id'), $data['curso']])->num_rows();
        }

        $total -= 1;

        if ($permissoes <> 0 && $total >= $permissoes) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Número máximo de colaboradores excede ao limite contratado, para aumentar este número contate o gestor da plataforma via "Fale Conosco" ou envie um email para contato@peoplenetcorp.com.br']));
        }

        $verificacursofuncionario = $this->db->query('SELECT curso FROM usuarioscursos WHERE id = ?', [$id])->row();

        if ($verificacursofuncionario->curso != $data['curso']) {
            $data['datacadastro'] = mdate('%Y-%m-%d %H:%i:%s');
        }

        if (!$this->db->query($this->db->update_string('usuarioscursos', $data, ['id' => $id]))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar edição de treinamento para funcionário, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Edição de treinamento para funcionário efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/cursosfuncionario/' . $data['usuario'])]);
    }

    public function excluircursosfuncionario()
    {
        $veririficafuncionario = $this->db->query('SELECT * FROM usuarios WHERE id = ?', [$this->uri->rsegment(3)])->row();

        if ($veririficafuncionario->id_empresa != $this->session->userdata('id')) {
            redirect(site_url('home/funcionarios'));
        }

        $this->db->query('DELETE FROM usuarioscursos WHERE usuario = ? AND curso = ?', [$this->uri->rsegment(3), $this->uri->rsegment(4)]);

        redirect(site_url('home/cursosfuncionario/' . $this->uri->rsegment(3)));
    }

    public function novofuncionario_json()
    {
        header('Content-type: text/json');

        $this->load->helper(['date']);

        $qtdeColaboradores = $this->db
            ->where('id_empresa', $this->session->userdata('id'))
            ->where('tipo', 'funcionario')
            ->get('usuarios')
            ->num_rows();

        $maxColaboradores = $this->db
            ->select('max_colaboradores')
            ->where('id', $this->session->userdata('id'))
            ->get('usuarios')
            ->row()
            ->max_colaboradores ?? null;

        if (!empty($maxColaboradores) and $qtdeColaboradores >= $maxColaboradores) {
            exit(json_encode(['retorno' => 0, 'aviso' => "O limite máximo de colaboradores é de <strong>$maxColaboradores</strong>.<br>Para aumentar esse número, você deve solicitar ao administrador da plataforma."]));
        }

        $data['id_empresa'] = $this->session->userdata('id');
        $data['tipo'] = 'funcionario';
        $data['nome'] = $_POST['funcionario'];
        $data['foto'] = 'avatar.jpg';
        $data['telefone'] = $_POST['telefone'];
        $data['email'] = $_POST['email'];
        $data['senha'] = $_POST['senha'];
        $data['depto'] = $_POST['depto'];
        $data['area'] = $_POST['area'];
        $data['setor'] = $_POST['setor'];
        $data['contrato'] = $_POST['contrato'];
        $data['centro_custo'] = $_POST['centro_custo'];
        $data['cargo'] = $_POST['cargo'];
        $data['funcao'] = $_POST['funcao'];
        $data['nome_cartao'] = $this->input->post('nome_cartao');
        $data['valor_vt'] = $this->input->post('valor_vt');
        $data['nivel_acesso'] = $_POST['nivel_acesso'];
        $data['tipo_demissao'] = $_POST['tipo_demissao'];
        $data['tipo'] = $data['nivel_acesso'] === '6' ? 'selecionador' : 'funcionario';
        $data['status'] = $_POST['status'];
        $data['token'] = uniqid();
        $data['data_cadastro'] = mdate('%Y-%m-%d %H:%i:%s');
        $data['data_admissao'] = strToDate($_POST['data_admissao']);
        if ($_POST['data_demissao']) {
            $data['data_demissao'] = strToDate($_POST['data_demissao']);
        } else {
            $data['data_demissao'] = null;
        }
        if (empty($_POST['tipo_demissao'])) {
            $data['tipo_demissao'] = null;
        }

        if (empty($data['nome'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Funcionário" não pode ficar em branco']));
        }

        if (empty($data['email'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "E-mail" não pode ficar em branco']));
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Endereço de e-mail inválido']));
        }

        $verificaemail = $this->db->query('SELECT * FROM usuarios WHERE email = ?', [$data['email']]);

        if ($verificaemail->num_rows() > 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse endereço de e-mail já está em uso']));
        }

        if (empty($data['senha'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Senha" não pode ficar em branco']));
        }

        if ($data['senha'] != $_POST['confirmarsenha']) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Senha" não confere com o "Confirmar Senha"']));
        }

        $data['senha'] = $this->auth->encryptPassword($data['senha']);

        if (!empty($_FILES['logo'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['logo']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('logo')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $foto = $this->upload->data();
            $data['foto'] = utf8_encode($foto['file_name']);
        }

        /* Foto da descrição da empresa */
        if (!empty($_FILES['logo_descricao'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['logo_descricao']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('logo_descricao')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $fotoDescricao = $this->upload->data();
            $data['foto_descricao'] = utf8_encode($fotoDescricao['file_name']);
        }

        if (!$this->db->query($this->db->insert_string('usuarios', $data))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro de funcionário, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        $hashAcesso = $this->input->post('hash_acesso');
        if ($hashAcesso) {
            $id = $this->db->insert_id();
            $data['hash_acesso'] = json_encode($hashAcesso);
            $this->db->update('usuarios', ['hash_acesso' => $data['hash_acesso']], ['id' => $id]);
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de funcionário efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/funcionarios')]);
    }

    public function editarfuncionario()
    {
        $funcionario = $this->db
            ->where('id', $this->uri->rsegment(3, 0))
            ->where_in('tipo', ['funcionario', 'selecionador'])
            ->get('usuarios')
            ->row();

        if (empty($funcionario)) {
            redirect(site_url('home/funcinarios'));
        }

        if ($funcionario->id_empresa != $this->session->userdata('id')) {
            redirect(site_url('home/funcinarios'));
        }
        if (!$funcionario->hash_acesso) {
            $funcionario->hash_acesso = 'null';
        }

        $dataFormatada = datetimeFormat($funcionario->data_admissao);
        $dataFormatada2 = datetimeFormat($funcionario->data_cadastro);
        $funcionario->data_admissao = $dataFormatada;
        $funcionario->data_cadastro = $dataFormatada2;
        $data['row'] = $funcionario;

        $usuarios = $this->db
            ->select('nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->group_by('id')
            ->get('usuarios')
            ->result();

        $data['funcionarios'] = ['' => 'digite ou selecione...'];
        foreach ($usuarios as $usuario) {
            $data['funcionarios'][$usuario->nome] = $usuario->nome;
        }

        $data['nivel_acesso'] = [
            '1' => 'Administrador',
            '7' => 'Presidente',
            '8' => 'Gerente',
            '9' => 'Coordenador',
            '10' => 'Supervisor',
            '11' => 'Encarregado',
            '12' => 'Líder',
            '4' => 'Colaborador',
            '13' => 'Cuidador Comunitário',
            '3' => 'Gestor',
            '2' => 'Multiplicador',
            '6' => 'Selecionador',
            '5' => 'Cliente',
            '23' => 'Fornecedor',
        ];

        $data['status'] = [
            '1' => 'Ativo',
            '2' => 'Inativo',
            '3' => 'Em experiência',
            '4' => 'Em desligamento',
            '5' => 'Desligado',
            '6' => 'Afastado (maternidade)',
            '7' => 'Afastado (aposentadoria/invalidez)',
            '8' => 'Afastado (doença)',
            '9' => 'Afastado (acidente)',
        ];

        $deptos = $this->db
            ->select('DISTINCT(depto) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(depto) >', 0)
            ->get('usuarios')
            ->result();

        $data['depto'] = ['' => 'digite ou selecione...'];
        foreach ($deptos as $depto) {
            $data['depto'][$depto->nome] = $depto->nome;
        }

        $areas = $this->db
            ->select('DISTINCT(area) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $funcionario->depto)
            ->where('CHAR_LENGTH(area) >', 0)
            ->get('usuarios')
            ->result();

        $data['area'] = ['' => 'digite ou selecione...'];
        foreach ($areas as $area) {
            $data['area'][$area->nome] = $area->nome;
        }

        $setores = $this->db
            ->select('DISTINCT(setor) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $funcionario->depto)
            ->where('area', $funcionario->area)
            ->where('CHAR_LENGTH(setor) >', 0)
            ->get('usuarios')
            ->result();

        $data['setor'] = ['' => 'digite ou selecione...'];
        foreach ($setores as $setor) {
            $data['setor'][$setor->nome] = $setor->nome;
        }

        $contratos = $this->db
            ->select('DISTINCT(contrato) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(contrato) >', 0)
            ->get('usuarios')
            ->result();

        $data['contrato'] = ['' => 'digite ou selecione...'];
        foreach ($contratos as $contrato) {
            $data['contrato'][$contrato->nome] = $contrato->nome;
        }

        $centroCustos = $this->db
            ->select('DISTINCT(centro_custo) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(centro_custo) >', 0)
            ->get('usuarios')
            ->result();

        $data['centro_custo'] = ['' => 'digite ou selecione...'];
        foreach ($centroCustos as $centroCusto) {
            $data['centro_custo'][$centroCusto->nome] = $centroCusto->nome;
        }

        $cargos = $this->db
            ->select('DISTINCT(cargo) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(cargo) >', 0)
            ->get('usuarios')
            ->result();

        $data['cargo'] = ['' => 'digite ou selecione...'];
        foreach ($cargos as $cargo) {
            $data['cargo'][$cargo->nome] = $cargo->nome;
        }

        $funcoes = $this->db
            ->select('DISTINCT(funcao) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('cargo', $funcionario->cargo)
            ->where('CHAR_LENGTH(funcao) >', 0)
            ->get('usuarios')
            ->result();

        $data['funcao'] = ['' => 'digite ou selecione...'];
        foreach ($funcoes as $funcao) {
            $data['funcao'][$funcao->nome] = $funcao->nome;
        }

        $this->load->view('editar_funcionario', $data);
    }

    public function editarfuncionario1()
    {
        $funcionario = $this->db
            ->where('id', $this->uri->rsegment(3, 0))
            ->where_in('tipo', ['funcionario', 'selecionador'])
            ->get('usuarios')
            ->row();

        if (empty($funcionario)) {
            redirect(site_url('home/funcinarios'));
        }

        if ($funcionario->id_empresa != $this->session->userdata('id')) {
            redirect(site_url('home/funcinarios'));
        }
        if (!$funcionario->hash_acesso) {
            $funcionario->hash_acesso = 'null';
        }

        $dataFormatada = datetimeFormat($funcionario->data_admissao);
        $dataFormatada2 = datetimeFormat($funcionario->data_cadastro);
        $funcionario->data_admissao = $dataFormatada;
        $funcionario->data_cadastro = $dataFormatada2;
        $data['row'] = $funcionario;

        $usuarios = $this->db
            ->select('nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->group_by('id')
            ->get('usuarios')
            ->result();

        $data['funcionarios'] = ['' => 'digite ou selecione...'];
        foreach ($usuarios as $usuario) {
            $data['funcionarios'][$usuario->nome] = $usuario->nome;
        }

        $data['nivel_acesso'] = [
            '1' => 'Administrador',
            '7' => 'Presidente',
            '8' => 'Gerente',
            '9' => 'Coordenador',
            '10' => 'Supervisor',
            '11' => 'Encarregado',
            '12' => 'Líder',
            '4' => 'Colaborador',
            '13' => 'Cuidador Comunitário',
            '3' => 'Gestor',
            '2' => 'Multiplicador',
            '6' => 'Selecionador',
            '5' => 'Cliente',
            '23' => 'Fornecedor',
        ];

        $data['status'] = [
            '1' => 'Ativo',
            '2' => 'Inativo',
            '3' => 'Em experiência',
            '4' => 'Em desligamento',
            '5' => 'Desligado',
            '6' => 'Afastado (maternidade)',
            '7' => 'Afastado (aposentadoria/invalidez)',
            '8' => 'Afastado (doença)',
            '11' => 'Afastado (auxílio doença - atestado)',
            '9' => 'Afastado (acidente)',
            '10' => 'Desistiu da vaga',
        ];

        $data['tipo_demissao'] = [
            '1' => 'Demissão sem justa causa',
            '2' => 'Demissão por justa causa',
            '3' => 'Pedido de demissão',
            '4' => 'Término do contrato',
            '5' => 'Rescisão antecipada pelo empregado',
            '6' => 'Rescisão antecipada pelo empregador',
        ];

        $deptos = $this->db
            ->select('DISTINCT(depto) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(depto) >', 0)
            ->get('usuarios')
            ->result();

        $data['depto'] = ['' => 'digite ou selecione...'];
        foreach ($deptos as $depto) {
            $data['depto'][$depto->nome] = $depto->nome;
        }

        $areas = $this->db
            ->select('DISTINCT(area) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $funcionario->depto)
            ->where('CHAR_LENGTH(area) >', 0)
            ->get('usuarios')
            ->result();

        $data['area'] = ['' => 'digite ou selecione...'];
        foreach ($areas as $area) {
            $data['area'][$area->nome] = $area->nome;
        }

        $setores = $this->db
            ->select('DISTINCT(setor) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $funcionario->depto)
            ->where('area', $funcionario->area)
            ->where('CHAR_LENGTH(setor) >', 0)
            ->get('usuarios')
            ->result();

        $data['setor'] = ['' => 'digite ou selecione...'];
        foreach ($setores as $setor) {
            $data['setor'][$setor->nome] = $setor->nome;
        }

        $contratos = $this->db
            ->select('DISTINCT(contrato) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(contrato) >', 0)
            ->get('usuarios')
            ->result();

        $data['contrato'] = ['' => 'digite ou selecione...'];
        foreach ($contratos as $contrato) {
            $data['contrato'][$contrato->nome] = $contrato->nome;
        }

        $centroCustos = $this->db
            ->select('DISTINCT(centro_custo) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(centro_custo) >', 0)
            ->get('usuarios')
            ->result();

        $data['centro_custo'] = ['' => 'digite ou selecione...'];
        foreach ($centroCustos as $centroCusto) {
            $data['centro_custo'][$centroCusto->nome] = $centroCusto->nome;
        }

        $cargos = $this->db
            ->select('DISTINCT(cargo) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(cargo) >', 0)
            ->get('usuarios')
            ->result();

        $data['cargo'] = ['' => 'digite ou selecione...'];
        foreach ($cargos as $cargo) {
            $data['cargo'][$cargo->nome] = $cargo->nome;
        }

        $funcoes = $this->db
            ->select('DISTINCT(funcao) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('cargo', $funcionario->cargo)
            ->where('CHAR_LENGTH(funcao) >', 0)
            ->get('usuarios')
            ->result();

        $data['funcao'] = ['' => 'digite ou selecione...'];
        foreach ($funcoes as $funcao) {
            $data['funcao'][$funcao->nome] = $funcao->nome;
        }

        $data['data_avaliado1'] = $this->getavaliado1();

        $data['data_pdi1'] = $this->getpdi1();

        $this->load->view('editar_funcionario1', $data);
    }

    /**
     * @throws ImagickException
     */
    public function editarfuncionario_json()
    {
        header('Content-type: text/json');

        $this->load->helper(['date']);

        $funcionario = $this->db
            ->where('id', $this->uri->rsegment(3, 0))
            ->where_in('tipo', ['funcionario', 'selecionador'])
            ->get('usuarios')
            ->row();

        if ($funcionario->id_empresa != $this->session->userdata('id')) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
        }
        if (isset($funcionario->foto)) {
            $funcionario->foto = utf8_decode($funcionario->foto);
        }

        $data['nome'] = $_POST['funcionario'];
        $data['depto'] = $_POST['depto'];
        $data['area'] = $_POST['area'];
        $data['setor'] = $_POST['setor'];
        $data['contrato'] = $_POST['contrato'];
        $data['centro_custo'] = $_POST['centro_custo'];
        $data['cargo'] = $_POST['cargo'];
        $data['funcao'] = $_POST['funcao'];
        $data['telefone'] = $_POST['telefone'];
        $data['email'] = $_POST['email'];
        $data['nome_cartao'] = $this->input->post('nome_cartao');
        $data['valor_vt'] = $this->input->post('valor_vt');
        $data['data_cadastro'] = $_POST['data_cadastro'];
        $data['data_editado'] = mdate('%Y-%m-%d %H:%i:%s');
        $data['data_admissao'] = strToDate($_POST['data_admissao']);
        if ($_POST['data_demissao']) {
            $data['data_demissao'] = strToDate($_POST['data_demissao']);
        } else {
            $data['data_demissao'] = null;
        }
        if (empty($_POST['tipo_demissao'])) {
            $data['tipo_demissao'] = null;
        }
        $data['nivel_acesso'] = $_POST['nivel_acesso'];
        $data['tipo'] = $data['nivel_acesso'] === '6' ? 'selecionador' : 'funcionario';
        $data['status'] = $_POST['status'];

        $hashAcesso = $this->input->post('hash_acesso');
        if ($hashAcesso) {
            $data['hash_acesso'] = json_encode($hashAcesso);
        } else {
            $data['hash_acesso'] = null;
        }

        if (empty($data['nome'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Funcionário" não pode ficar em branco']));
        }

        if ($_POST['senha'] != '') {
            if (empty($_POST['senha'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Senha" não pode ficar em branco']));
            }

            if ($_POST['senha'] != $_POST['confirmarsenha']) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Senha" não confere com o "Confirmar Senha"']));
            }

            $data['senha'] = $this->auth->encryptPassword($_POST['senha']);
        }

        if (!empty($_FILES['logo'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['logo']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('logo')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $foto = $this->upload->data();
            $data['foto'] = utf8_encode($foto['file_name']);

            $image = new Imagick($foto['full_path']); // default 72 dpi image
            $image->setImageResolution(150, 150);
            $image->writeImage($data['foto']);

            if ($funcionario->foto != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $funcionario->foto) && $funcionario->foto != $foto['file_name']) {
                @unlink('./imagens/usuarios/' . $funcionario->foto);
            }
        }

        /* Foto da descrição da empresa */
        if (!empty($_FILES['logo_descricao'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['logo_descricao']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('logo_descricao')) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $fotoDescricao = $this->upload->data();
            $data['foto_descricao'] = utf8_encode($fotoDescricao['file_name']);
            if ($funcionario->foto_descricao != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $funcionario->foto_descricao) && $funcionario->foto_descricao != $data['foto_descricao']) {
                @unlink('./imagens/usuarios/' . $funcionario->foto_descricao);
            }
        }

        if (!$this->db->where('id', $funcionario->id)->update('usuarios', $data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar funcionário, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Funcionário editado com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/funcionarios')]);
    }

    public function excluirfuncionario()
    {
        $funcionario = $this->db
            ->where('id', $this->input->post('id'))
            ->get('usuarios')
            ->row();

        if ($funcionario->id_empresa != $this->session->userdata('id')) {
            exit(json_encode(['erro' => 'Registro não encontrado.']));
        }

        $this->db->trans_begin();

        $this->db
            ->where('id', $funcionario->id)
            ->delete('usuarios');

        if ($this->db->trans_status() == false) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => 'Não foi possível excluir o registro.']));
        }

        if ($funcionario->foto != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $funcionario->foto)) {
            @unlink('./imagens/usuarios/' . $funcionario->foto);
        }

        $this->db->trans_commit();

        echo json_encode(['status' => true]);
    }


    public function meuscursos()
    {
        if (!in_array($this->session->userdata('tipo'), ['funcionario'])) {
            redirect(site_url('home'));
        }

        $data['categorias'] = $this->db->query('SELECT categoria FROM ead_cursos WHERE CHAR_LENGTH(categoria) > 0 GROUP BY categoria');

        $data['areas_conhecimento'] = $this->db->query('SELECT area_conhecimento FROM ead_cursos WHERE CHAR_LENGTH(area_conhecimento) > 0 GROUP BY area_conhecimento');

        $this->load->view('meus_cursos', $data);
    }

    public function getmeuscursos()
    {
        if (!in_array($this->session->userdata('tipo'), ['funcionario'])) {
            redirect(site_url('home'));
        }

        $this->load->library('pagination');

        $areaConhecimento = $_POST['area_conhecimento'];
        $categoria = $_POST['categoria'];
        $busca = $_POST['busca'];

        $queryCategoria = null;
        $queryAreaConhecimento = null;
        $queryBusca = null;

        # Verificar preenchimento dos filtros
        if (!empty($categoria)) {
            $queryCategoria = ' AND categoria = ? ';
        }
        if (!empty($areaConhecimento)) {
            $queryAreaConhecimento = ' AND area_conhecimento = ? ';
        }
        if (!empty($busca)) {
            $queryBusca = " AND curso LIKE '" . $busca . "%' ";
        }

        $queryWhere = " WHERE c.id IN (SELECT curso FROM usuarioscursos WHERE usuario = ?) $queryCategoria $queryAreaConhecimento $queryBusca";
        $dataWhere[] = $this->session->userdata('id');

        # Definir os filtros
        if (!empty($queryCategoria)) {
            $dataWhere[] = $categoria;
        }
        if (!empty($queryAreaConhecimento)) {
            $dataWhere[] = $areaConhecimento;
        }

        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';

        $config['first_link'] = 'Primeira';
        $config['first_tag_open'] = '<li>';
        $config['first_tag_close'] = '</li>';

        $config['last_link'] = 'Última';
        $config['last_tag_open'] = '<li>';
        $config['last_tag_close'] = '</li>';

        $config['next_link'] = '&gt;';
        $config['next_tag_open'] = '<li>';
        $config['next_tag_close'] = '</li>';

        $config['prev_link'] = '&lt;';
        $config['prev_tag_open'] = '<li>';
        $config['prev_tag_close'] = '</li>';

        $config['cur_tag_open'] = '<li class="active"><a href="#">';
        $config['cur_tag_close'] = '</a></li>';

        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';

        $config['base_url'] = site_url('home/getmeuscursos');
        $config['total_rows'] = $this->db->query("SELECT c.* FROM ead_cursos c $queryWhere", $dataWhere)->num_rows();
        $config['per_page'] = 20;

        $this->pagination->initialize($config);

        array_unshift($dataWhere, $this->session->userdata('id'));
        $dataWhere[] = (int)$this->uri->rsegment(3, 0);
        $dataWhere[] = $config['per_page'];

        $queryWhereTotal = 'WHERE c.id IN (SELECT curso FROM usuarioscursos WHERE usuario = ?) ';
        $dataWhereTotal[] = $this->session->userdata('id');

        $data['total'] = $this->db->query("SELECT c.* FROM ead_cursos c $queryWhereTotal", $dataWhereTotal)->num_rows();
        $data['busca'] = "busca=$busca&{$this->security->get_csrf_token_name()}={$this->security->get_csrf_hash()}";
        $data['query'] = $this->db->query("SELECT c.*,
                                            (SELECT uc.data_maxima FROM usuarioscursos uc WHERE uc.curso = c.id AND uc.usuario = ?) AS data_maxima,
                                            (SELECT COUNT(*) FROM paginas p WHERE p.curso = c.id AND p.modulo = 'atividades') AS total_atividades
                                           FROM ead_cursos c $queryWhere GROUP BY c.id ORDER BY c.id DESC LIMIT ?,?", $dataWhere);

        # Separa a quantidade de alternativas e acertos
        foreach ($data['query']->result() as $row) {
            $data['atividades'][$row->id] = $this->db->query('SELECT status, pagina
                                                              FROM usuariosatividades
                                                              WHERE curso = ? AND usuario = ?
                                                              ', [$row->id, $this->session->userdata('id')])->result();
        }

        $this->load->view('getmeuscursos', $data);
    }

    public function solicitarcursos()
    {
        if (!in_array($this->session->userdata('tipo'), ['funcionario'])) {
            redirect(site_url('home'));
        }

        $data['categorias'] = $this->db->query('SELECT categoria FROM ead_cursos WHERE CHAR_LENGTH(categoria) > 0 GROUP BY categoria');

        $data['areas_conhecimento'] = $this->db->query('SELECT area_conhecimento FROM ead_cursos WHERE CHAR_LENGTH(area_conhecimento) > 0 GROUP BY area_conhecimento');

        $this->load->view('solicitar_cursos', $data);
    }

    public function getsolicitarcursos()
    {
        if (!in_array($this->session->userdata('tipo'), ['funcionario'])) {
            redirect(site_url('home'));
        }

        $this->load->library('pagination');

        $query = $_POST['busca'];
        $areaConhecimento = $_POST['area_conhecimento'];
        $categoria = $_POST['categoria'];
        $busca = $_POST['busca'];

        $queryCategoria = null;
        $queryAreaConhecimento = null;
        $queryBusca = null;

        # Verificar preenchimento dos filtros
        if (!empty($categoria)) {
            $queryCategoria = ' AND categoria = ? ';
        }
        if (!empty($areaConhecimento)) {
            $queryAreaConhecimento = ' AND area_conhecimento = ? ';
        }
        if (!empty($busca)) {
            $queryBusca = " AND curso LIKE '" . $busca . "%' ";
        }

        $queryWhere = "WHERE status = 1 AND publico = 1 AND id NOT IN (SELECT curso FROM usuarioscursos WHERE usuario = ?) $queryCategoria $queryAreaConhecimento $queryBusca || status = 1 AND tipo = ? AND id NOT IN (SELECT curso FROM usuarioscursos WHERE usuario = ?) $queryCategoria $queryAreaConhecimento $queryBusca";
        $dataWhere[] = $this->session->userdata('id');

        # Definir os filtros
        if (!empty($queryCategoria)) {
            $dataWhere[] = $categoria;
        }
        if (!empty($queryAreaConhecimento)) {
            $dataWhere[] = $areaConhecimento;
        }

        $dataWhere[] = 'administrador';
        $dataWhere[] = $this->session->userdata('id');

        # Definir os filtros
        if (!empty($queryCategoria)) {
            $dataWhere[] = $categoria;
        }
        if (!empty($queryAreaConhecimento)) {
            $dataWhere[] = $areaConhecimento;
        }

        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';

        $config['first_link'] = 'Primeira';
        $config['first_tag_open'] = '<li>';
        $config['first_tag_close'] = '</li>';

        $config['last_link'] = 'Última';
        $config['last_tag_open'] = '<li>';
        $config['last_tag_close'] = '</li>';

        $config['next_link'] = '&gt;';
        $config['next_tag_open'] = '<li>';
        $config['next_tag_close'] = '</li>';

        $config['prev_link'] = '&lt;';
        $config['prev_tag_open'] = '<li>';
        $config['prev_tag_close'] = '</li>';

        $config['cur_tag_open'] = '<li class="active"><a href="#">';
        $config['cur_tag_close'] = '</a></li>';

        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';

        $config['base_url'] = site_url('home/getsolicitarcursos');
        $config['total_rows'] = $this->db->query("SELECT * FROM ead_cursos $queryWhere", $dataWhere)->num_rows();
        $config['per_page'] = 20;

        $this->pagination->initialize($config);

        $dataWhere[] = (int)$this->uri->rsegment(3, 0);
        $dataWhere[] = $config['per_page'];

        $queryWhereTotal = 'WHERE status = 1 AND id NOT IN (SELECT curso FROM usuarioscursos WHERE usuario = ?) ';
        $dataWhereTotal[] = $this->session->userdata('id');

        $data['total'] = $this->db->query("SELECT * FROM ead_cursos $queryWhereTotal", $dataWhereTotal)->num_rows();
        $data['busca'] = "busca=$query&{$this->security->get_csrf_token_name()}={$this->security->get_csrf_hash()}";
        $data['query'] = $this->db->query("SELECT * FROM ead_cursos $queryWhere ORDER BY id DESC LIMIT ?,?", $dataWhere);

        $this->load->view('getsolicitarcursos', $data);
    }

    public function acessarcurso()
    {
        if ($this->session->userdata('tipo') === 'funcionario') {
            $verificacurso = $this->db->query('SELECT * FROM usuarioscursos WHERE usuario = ? AND curso = ?', [$this->session->userdata('id'), $this->uri->rsegment(3)])->num_rows();
            if ($verificacurso == 0) {
                redirect(site_url('home/meuscursos'));
            }
        }

        $data['curso'] = $this->db->query('SELECT * FROM ead_cursos WHERE id = ?', [$this->uri->rsegment(3)])->row();
        $data['paginas'] = $this->db->query('SELECT * FROM paginas WHERE curso = ? ORDER BY ordem ASC', [$this->uri->rsegment(3)]);

        $data['ultimapagina'] = $this->db->query('SELECT * FROM paginas WHERE curso = ?', [$this->uri->rsegment(3)])->num_rows() - 1;
        $data['datacadastro'] = date('%Y-%m-%d %H:%i:%s');

        $pagina = $this->uri->rsegment(4, 0);

        if ($this->session->userdata('tipo') === 'funcionario') {
            $sql = "SELECT p.*,
                           (SELECT COUNT(*) 
                            FROM usuariospaginas pg
                            WHERE pg.curso = p.curso AND 
                                  pg.pagina = p.id AND 
                                  pg.usuario = '{$this->session->userdata['id']}') AS total,
                           (SELECT COUNT(*) 
                            FROM usuariospaginas up
                            WHERE up.curso = p.curso AND
                                  up.usuario = '{$this->session->userdata['id']}' AND
                                  up.status = 1) AS andamento,
                           (SELECT COUNT(*) 
                            FROM usuariospaginas up
                            WHERE up.curso = p.curso AND 
                                  up.pagina = p.id AND 
                                  up.usuario = '{$this->session->userdata['id']}' AND 
                                  up.status = 1) AS conclusao
                    FROM paginas p
                    WHERE p.curso = ?
                    ORDER BY p.ordem ASC LIMIT ?,1";
        } else {
            $sql = "SELECT p.*,
                           '0' AS total,
                           '0' AS andamento,
                           '0' AS conclusao
                    FROM paginas p
                    WHERE p.curso = ?
                    ORDER BY p.ordem ASC LIMIT ?,1";
        }

        $data['paginaatual'] = $this->db->query($sql, [$this->uri->rsegment(3), (int)$pagina])->row();

        if ($_SERVER['SERVER_PORT'] == 443 && preg_match('/<iframe>|<\/iframe>/i', $data['paginaatual']->conteudo)) {
            $qtdeIframes = substr_count($data['paginaatual']->conteudo, '<iframe>');
            $qtdeHTTPS = substr_count($data['paginaatual']->conteudo, 'https://');
            if ($qtdeIframes != $qtdeHTTPS) {
                header('Location: ' . str_replace('https', 'http', current_url()));
            }
        }

        $data['andamento'] = 0;
        if ($pagina > 0 && $data['paginaatual']->ordem > 0) {
            $data['andamento'] = (int)$data['paginaatual']->andamento / (int)($data['paginas']->num_rows() - 1) * 100;
        }

        if ($data['paginaatual']->modulo == 'quiz') {

            $perguntas = $this->db->query('SELECT * FROM quizperguntas WHERE pagina = ? ORDER BY id ASC', [$data['paginaatual']->id])->result();
            foreach ($perguntas as $row) {
                $row->alternativas = $this->db->query('SELECT * FROM quizalternativas WHERE quiz = ? ORDER BY id ASC', [$row->id])->result();
            }

            $data['perguntas'] = $perguntas;
        } elseif ($data['paginaatual']->modulo == 'atividades') {

            $perguntas = $this->db->query('SELECT * FROM atividadesperguntas WHERE pagina = ? ORDER BY id ASC', [$data['paginaatual']->id])->result();
            foreach ($perguntas as $row) {
                $row->alternativas = $this->db->query('SELECT * FROM atividadesalternativas WHERE quiz = ? ORDER BY id ASC', [$row->id])->result();
            }

            $data['perguntas'] = $perguntas;
        }

        if ($data['paginaatual']->modulo == 'video-youtube') {
            $data['url_final'] = $data['paginaatual']->youtube;

            switch ($data['paginaatual']->youtube) {
                # Youtube novo
                case strpos($data['paginaatual']->youtube, 'youtube') > 0:
                    $urlVideo = explode('?v=', $data['paginaatual']->youtube);
                    $data['url_final'] = 'https://www.youtube.com/embed/' . $urlVideo[1] . '?enablejsapi=1';
                    break;
                # Vimeo
                case strpos($data['paginaatual']->youtube, 'vimeo') > 0:
                    $urlVideo = explode('/', $data['paginaatual']->youtube);
                    $data['url_final'] = 'https://player.vimeo.com/video/' . $urlVideo[3];
                    break;
            }
        }
        if (in_array($data['paginaatual']->modulo, ['mapas', 'simuladores', 'aula-digital', 'jogos', 'livros-digitais', 'infograficos', 'experimentos', 'softwares', 'audios', 'links-externos', 'multimidia'])) {
            $data['biblioteca'] = $this->db->query('SELECT * FROM biblioteca WHERE id = ?', [$data['paginaatual']->biblioteca])->row();
        }

        $arrStatus = [];
        if ($this->session->userdata('tipo') === 'funcionario') {
            $this->iniciaCurso($data['paginaatual'], $this->session->userdata['id']);

            $status = $this->db
                ->where('curso', $data['curso']->id)
                ->get('usuariospaginas')
                ->result();

            foreach ($status as $row) {
                $arrStatus[$row->pagina] = $row;
            }
        }
        foreach ($data['paginas']->result() as $pagina) {
            $pagina->status = isset($arrStatus[$pagina->id]) ? $arrStatus[$pagina->id]->status : 0;
        }

        $this->load->view('acessar_curso', $data);
    }

    public function iniciaCurso($dados = [], $usuario = 0)
    {
        //Dados para inserção e verificação no banco
        $dataInsert = [];
        $total = 1;

        //Pegar dados enviados pelo sql
        foreach ($dados as $key => $value) {
            if ($key == 'id') {
                $dataInsert['pagina'] = (int)$value;
            } elseif ($key == 'curso' || $key == 'ordem') {
                //Separar id do curso e total de linhas
                $dataInsert[$key] = (int)$value;
            } elseif ($key == 'total') {
                //Separar id do curso e total de linhas
                $total = (int)$value;
            } else {
                unset($dataInsert[$key]);
            }
        }

        $dataInsert['datacadastro'] = date('Y-m-d H:i:s');
        $dataInsert['dataconclusao'] = date('Y-m-d H:i:s');
        $dataInsert['usuario'] = (int)$usuario;

        //Verifica id do usuário, se a página já está cadastrada e não insere as "capas"
        if ($usuario > 0 && $total == 0 && $dataInsert['ordem'] >= 0) {
            //Capa do curso
            if ($dataInsert['ordem'] > 0) {
                unset($dataInsert['dataconclusao']);
            }
            unset($dataInsert['ordem']);

            $this->db->insert('usuariospaginas', $dataInsert);
        }
    }

    public function manutencao()
    {
        $this->load->view('manutencao');
    }

    public function copiaCursos()
    {
        if (isset($_GET) && !empty($_GET['valor'])) {
            $valor = 0;

            foreach ($_GET as $campoGet => $valorGet) {
                $$campoGet = (int)$valorGet;
            }

            $resultado = $this->db->query("SELECT * FROM ead_cursos WHERE id = '$valor'")->num_rows();

            if (empty($resultado)) {
                echo json_encode('O curso não pode ser copiado');
            }

            #Copiar curso
            $this->db->query("INSERT INTO ead_cursos
                                (usuario, tipo, publico, curso, descricao, data_cadastro, data_editado,
                                duracao, objetivos, competencias_genericas, competencias_especificas,
                                competencias_comportamentais, consultor, foto_consultor, curriculo,
                                foto_treinamento, pre_requisitos)
                                SELECT c.usuario, c.tipo, c.publico, CONCAT('Copia ' , c.curso), c.descricao, c.data_cadastro, '0000-00-00 00:00:00',
                                c.duracao, c.objetivos, c.competencias_genericas, c.competencias_especificas,
                                c.competencias_comportamentais, c.consultor, c.foto_consultor, c.curriculo,
                                c.foto_treinamento, c.pre_requisitos
                                FROM ead_cursos c
                                WHERE id = '$valor'
                                LIMIT 1
                                ");

            $id = $this->db->query('SELECT LAST_INSERT_ID() as id_final FROM paginas GROUP BY id_final');
            $idCurso = $id->row()->id_final;

            #Copiar páginas
            $this->db->query("INSERT INTO paginas
                                (curso, ordem, modulo, titulo, conteudo, pdf, youtube, categoria_biblioteca,
                                titulo_biblioteca, tags_biblioteca, biblioteca, data_cadastro, data_editado, copia_de)
                                SELECT $idCurso, p.ordem, p.modulo, p.titulo, p.conteudo, p.pdf, p.youtube, p.categoria_biblioteca,
                                p.titulo_biblioteca, p.tags_biblioteca, p.biblioteca, p.data_cadastro, '0000-00-00 00:00:00', p.id
                                FROM paginas p
                                WHERE p.curso = '$valor'
                                ");

            $paginasAtv = $this->db->query('SELECT copia_de, id FROM paginas WHERE curso = ?', $idCurso);

            if ($paginasAtv->num_rows() > 0) {
                $paginasAtv = $paginasAtv->result_object();

                #Copiar quiz e atividades
                foreach ($paginasAtv as $pagina) {
                    # ---------------------- Quiz ----------------------
                    #Quiz Perguntas
                    $this->db->query("INSERT INTO quizperguntas
                                        (pagina, tipo, pergunta, respostacorreta, respostaerrada, copia_de)
                                        SELECT $pagina->id, q.tipo, q.pergunta, q.respostacorreta, q.respostaerrada, q.id
                                        FROM quizperguntas q
                                        WHERE q.pagina = '$pagina->copia_de'
                                        ");

                    $quizs = $this->db->query("SELECT copia_de, id FROM quizperguntas
                                      WHERE pagina = '$pagina->id'
                                      ");

                    #Quiz Alternativas
                    if ($quizs->num_rows() > 0) {
                        $quizs = $quizs->result_object();

                        foreach ($quizs as $quiz) {
                            $this->db->query("INSERT INTO quizalternativas
                                                (quiz, alternativa, correta)
                                                SELECT $quiz->id, q.alternativa, q.correta
                                                FROM quizalternativas q
                                                WHERE q.quiz = '$quiz->copia_de'
                                                ");
                        }
                    }

                    # ---------------------- Atividades ----------------------
                    #Atividades Perguntas
                    $this->db->query("INSERT INTO atividadesperguntas
                                        (pagina, tipo, pergunta, respostacorreta, respostaerrada, copia_de)
                                        SELECT $pagina->id, q.tipo, q.pergunta, q.respostacorreta, q.respostaerrada, q.id
                                        FROM atividadesperguntas q
                                        WHERE q.pagina = '$pagina->copia_de'
                                        ");

                    $quizs = $this->db->query("SELECT id, copia_de FROM atividadesperguntas
                                                  WHERE pagina = '$pagina->id'
                                                  ");

                    #Atividades Alternativas
                    if ($quizs->num_rows() > 0) {
                        $quizs = $quizs->result_object();

                        foreach ($quizs as $quiz) {
                            $this->db->query("INSERT INTO atividadesalternativas
                                                (quiz, alternativa, correta)
                                                SELECT $quiz->id, q.alternativa, q.correta
                                                FROM atividadesalternativas q
                                                WHERE q.quiz = '$quiz->copia_de'
                                                ");
                        }
                    }
                }
            }

            echo json_encode('sucesso');
        }
    }

    public function preview()
    {
        $aula = $this->db->query('SELECT * FROM paginas WHERE id = ?', [$this->uri->rsegment(3)])->row();
        $data['row'] = $aula;

        $this->load->view('preview_aula', $data);
    }

    public function copiar_pagina()
    {
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $paginas = $this->db->query("SELECT * FROM paginas WHERE id LIKE '" . $id . "' ");

            if ($paginas->num_rows() == 0) {
                exit(json_encode('ERROR: Nenhuma página solicitada foi encontrada!'));
            }

            $this->db->query("INSERT INTO paginas
                                    (curso, ordem, modulo, titulo, conteudo, pdf, youtube, categoria_biblioteca,
                                    titulo_biblioteca, tags_biblioteca, biblioteca, data_cadastro, data_editado)
                                    SELECT p.curso, o.ordem + 1 AS pagFinal, p.modulo, CONCAT('Copia ' , p.titulo), p.conteudo, p.pdf, p.youtube, p.categoria_biblioteca,
                                    p.titulo_biblioteca, p.tags_biblioteca, p.biblioteca, p.data_cadastro, '0000-00-00 00:00:00'
                                    FROM paginas p
                                    INNER JOIN paginas o ON o.curso = p.curso
                                    WHERE p.id = " . $id . '
                                    ORDER BY o.ordem DESC LIMIT 1;');

            $paginasAtv = $this->db->query('SELECT LAST_INSERT_ID() as id_final FROM paginas GROUP BY id_final');

            if ($paginasAtv->num_rows() > 0) {
                $paginasAtv = $paginasAtv->result_object();

                #Copiar quiz e atividades
                foreach ($paginasAtv as $pagina) {
                    # ---------------------- Quiz ----------------------
                    #Quiz Perguntas
                    $this->db->query("INSERT INTO quizperguntas
                                            (pagina, tipo, pergunta, respostacorreta, respostaerrada, copia_de)
                                            SELECT $pagina->id_final, q.tipo, q.pergunta, q.respostacorreta, q.respostaerrada, q.id
                                            FROM quizperguntas q
                                            WHERE q.pagina = '$id'
                                            ");

                    $quizs = $this->db->query("SELECT copia_de, id FROM quizperguntas
                                      WHERE pagina = '$pagina->id_final'
                                      ");

                    #Quiz Alternativas
                    if ($quizs->num_rows() > 0) {
                        $quizs = $quizs->result_object();

                        foreach ($quizs as $quiz) {
                            $this->db->query("INSERT INTO quizalternativas
                                                (quiz, alternativa, correta)
                                                SELECT $quiz->id, q.alternativa, q.correta
                                                FROM quizalternativas q
                                                WHERE q.quiz = '$quiz->copia_de'
                                                ");
                        }
                    }

                    # ---------------------- Atividades ----------------------
                    #Atividades Perguntas
                    $this->db->query("INSERT INTO atividadesperguntas
                                        (pagina, tipo, pergunta, respostacorreta, respostaerrada, copia_de)
                                        SELECT $pagina->id_final, q.tipo, q.pergunta, q.respostacorreta, q.respostaerrada, q.id
                                        FROM atividadesperguntas q
                                        WHERE q.pagina = '$id'
                                        ");

                    $quizs = $this->db->query("SELECT id, copia_de FROM atividadesperguntas
                                                  WHERE pagina = '$pagina->id_final'
                                                  ");

                    #Atividades Alternativas
                    if ($quizs->num_rows() > 0) {
                        $quizs = $quizs->result_object();

                        foreach ($quizs as $quiz) {
                            $this->db->query("INSERT INTO atividadesalternativas
                                                (quiz, alternativa, correta)
                                                SELECT $quiz->id, q.alternativa, q.correta
                                                FROM atividadesalternativas q
                                                WHERE q.quiz = '$quiz->copia_de'
                                                ");
                        }
                    }
                }
            }
            echo json_encode('success');
        }
    }

    public function paginaCargosFuncionarios()
    {
        $data['id'] = $this->session->userdata('id');

        $this->load->view('cargos_funcionarios', $data);
    }

    public function paginaCargos()
    {
        $data['id'] = $this->session->userdata('id');

        $this->load->view('cargos', $data);
    }

    public function paginaAvaliacao()
    {
        $data['id'] = $this->session->userdata('id');

        $this->load->view('avaliacao', $data);
    }

    public function paginaAvaliador()
    {
        $data['id'] = $this->session->userdata('id');

        $this->load->view('avaliador_avaliacao', $data);
    }
}
