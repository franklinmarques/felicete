<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Vagas extends CI_Controller
{
    public function index()
    {
        if ($this->session->userdata('logado')) {
            $indexPage = $this->config->item('index_page');
            $uri = !empty($indexPage) ? $indexPage : 'angel';
        } else {
            $uri = $this->uri->segment(1);
        }
        $data['nome'] = 'RhSuite';
        $data['email'] = 'contato@rhsuite.com.br';
        $data['logoempresa'] = '';
        $data['logo'] = '';
        $data['cabecalho'] = '';
        $data['imagem_fundo'] = '';
        $data['visualizacao_rodape'] = '';

        if ($uri != 'vagas') {
            $row = $this->db
                ->query('SELECT u.* 
                         FROM usuarios u
                         WHERE u.url = ?', $uri);

            if ($row->num_rows() > 0) {
                $data['nome'] = $row->row()->nome;
                $data['email'] = $row->row()->email;
                $data['logoempresa'] = $row->row()->url;
                $data['logo'] = $row->row()->foto;
                $data['cabecalho'] = $row->row()->cabecalho;
                $data['imagem_fundo'] = $row->row()->imagem_fundo;
                $data['visualizacao_rodape'] = $row->row()->visualizacao_rodape;
            } else {
                show_404();
            }
        }

        $documentosTermos = $this->db
            ->select('a.nome, a.tipo, a.arquivo')
            ->join('usuarios b', 'b.id = a.id_empresa')
            ->where('b.url', $uri)
            ->order_by('a.tipo')
            ->get('documentos_termos a')
            ->result();
        $this->load->model('documento_termo_model', 'DocumentoTermoModel');
        $path = $this->DocumentoTermoModel->getUploadConfig()['arquivo']['upload_path'];
        $data['documentos_termos'] = [];
        foreach ($documentosTermos as $documentoTermo) {
            $data['documentos_termos'][] = [
                'tipo' => $documentoTermo->tipo,
                'nome' => $documentoTermo->nome,
                'arquivo' => base_url($path . $documentoTermo->arquivo),
            ];
        }

        $this->load->view('vagas', $data);
    }

    //--------------------------------------------------------------------

    public function listar()
    {
        $query = $this->db
            ->select(['a.id_requisicao_pessoal, a.data_abertura, c.nome AS cargo_funcao'], false)
            ->select('a.quantidade, a.cidade_vaga, a.id_empresa, b.nome AS cargo, c.nome AS funcao')
            ->select(["DATE_FORMAT(a.data_abertura, '%d/%m/%y') AS data_abertura_de, d.vagas_deficiente, a.codigo"], false)
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->join('empresa_funcoes c', 'c.id = a.id_funcao AND c.id_cargo = b.id')
            ->join('requisicoes_pessoal d', 'd.id = a.id_requisicao_pessoal')
            ->where('a.status', 1)
            ->get('gestao_vagas a');

        $config = [
            'search' => ['id_requisicao_pessoal', 'cidade_vaga', 'cargo', 'funcao'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $acoes = '<button class="btn btn-sm btn-info" title="Detalhes da vaga" onclick="visualizarVaga(\'' . $row->codigo . '\')">Detalhes da vaga</button>
                      <button class="btn btn-sm btn-primary" title="Candidatar-se!" onclick="candidatar(\'' . $row->codigo . '\')">Candidatar-se!</button>';

            $iconeAcessibilidade = $row->vagas_deficiente ? '<i class="fa fa-wheelchair text-primary" style="font-size:18px; font-weight:bold;"></i> ' : '';
            $data[] = [
                $row->id_requisicao_pessoal,
                $row->data_abertura_de,
                $iconeAcessibilidade . $row->cargo_funcao,
                $row->quantidade,
                $row->cidade_vaga,
                $acoes,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function visualizar_detalhes()
    {
        $codigo = $this->input->get('codigo');

        $data = $this->db
            ->select(['a.codigo, a.id_requisicao_pessoal, c.nome AS cargo_funcao'], false)
            ->select(["DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura"], false)
            ->select('a.perfil_profissional_desejado, a.quantidade, a.cidade_vaga, a.bairro_vaga, a.tipo_vinculo')
            ->select(["FORMAT(a.remuneracao, 2, 'de_DE') AS remuneracao"], false)
            ->select('a.beneficios, a.horario_trabalho, d.nome AS formacao_minima, a.contato_selecionador, a2.observacoes_selecionador')
            ->join('requisicoes_pessoal a2', 'a2.id = a.id_requisicao_pessoal')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->join('empresa_funcoes c', 'c.id = a.id_funcao AND c.id_cargo = b.id')
            ->join('escolaridades d', 'd.id = a.formacao_minima', 'left')
            ->where('a.codigo', $codigo)
            ->get('gestao_vagas a')
            ->row();

        $this->load->model('gestao_vaga_model', 'GestaoVagaModel');

        $data->tipo_vinculo = $this->GestaoVagaModel::TIPOS_VINCULO[$data->tipo_vinculo];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function verificar_cpf()
    {
        $candidato = $this->db
            ->select('email')
            ->where('cpf', $this->input->post('cpf'))
            ->get('recrutamento_usuarios')
            ->row();

        if ($candidato) {
            exit(json_encode(['email' => $candidato->email]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function solicitar_ajuda()
    {
        $cpf = $this->input->post('cpf');
        $emailAntigo = $this->input->post('email');

        if (strlen($cpf . $emailAntigo) === 0) {
            exit(json_encode(['erro' => 'O formulário está vazio']));
        } else {
            $this->load->library('form_validation');

            $this->form_validation->set_rules('cpf', 'CPF', 'required|max_length[14]');
            $this->form_validation->set_rules('email', 'E-mail', 'required|valid_email|max_length[255]');

            if ($this->form_validation->run() == false) {
                exit(json_encode(['erro' => $this->form_validation->error_string(' ', ' ')]));
            }
        }

        $candidato = $this->db
            ->select('nome, email')
            ->where('cpf', $cpf)
            ->or_where('email', $emailAntigo)
            ->get('recrutamento_usuarios')
            ->row();

        $selecionadores = $this->db
            ->select('email')
            ->where('tipo', 'funcionario')
            ->where('nivel_acesso', 6)
            ->where('status', 1)
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->row();

        if ($selecionadores) {
            $this->load->library('email');

            $this->email
                ->from($candidato->email, $candidato->nome)
                ->to(array_column($selecionadores, 'email'))
                ->subject('Recuperação de senha de candidato')
                ->message('Necessito de ajuda para recuperar meu acesso ao portal de vagas<br>Meu CPF: ' . $cpf . '<br>Meu e-mail antigo: ' . $emailAntigo)
                ->send();
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function novo_candidato(string $codigo = null)
    {
        $cabecalho = $this->getCabecalho($codigo);

        $fields = $this->db
            ->get('recrutamento_usuarios')
            ->list_fields();

        $data = array_combine($fields, array_pad([], count($fields), ''));
//        print_r($cabecalho);exit;
        $data['nome'] = $cabecalho['nome'];
        $data['email'] = $cabecalho['email'];
        $data['codigo'] = $codigo;
        $data['titulo'] = 'Cadastro de novo candidato';
        $data['url'] = 'recrutamento_candidatos/ajax_add_perfil';
        $data['url_empresa'] = $cabecalho['url_empresa'];
        $data['logo'] = $cabecalho['logo'];
        $data['cabecalho'] = $cabecalho['cabecalho'];
        $data['imagem_fundo'] = $cabecalho['imagem_fundo'];

        $data['estado'] = ESTADO_DEFAULT;
        $data['cidade'] = CIDADE_DEFAULT;
        $data['escolaridade'] = 4; # Ensino médio completo
        $data['deficiencia'] = 0; # Nenhuma

        $data['estados'] = ['' => 'selecione ...'];
        $data['cidades'] = ['' => 'selecione ...'];
        $data['escolaridades'] = ['' => 'selecione ...'];
        $data['deficiencias'] = ['' => 'selecione ...'];

        $estados = $this->db
            ->order_by('uf', 'asc')
            ->get('estados')
            ->result();

        foreach ($estados as $estado) {
            $data['estados'][$estado->cod_uf] = $estado->uf;
        }

        $data['escolaridades'] = [
            '' => 'selecione...',
            '1' => 'Ensino Fundamental',
            '2' => 'Ensino Médio',
            '3' => 'Ensino Médio Técnico/Profissionalizante',
            '4' => 'Ensino Superior',
            '5' => 'Pós-Graduação',
            '6' => 'Mestrado',
        ];

        $deficiencias = $this->db
            ->select("id, (CASE WHEN id = 6 THEN 'Autismo' ELSE tipo END) AS tipo", false)
            ->where('id !=', 12)
            ->get('deficiencias')
            ->result();

        foreach ($deficiencias as $deficiencia) {
            $data['deficiencias'][$deficiencia->id] = $deficiencia->tipo;
        }

        $fontesContratacao = $this->db
            ->select('nome')
            ->where('id_empresa', $data['id_empresa'])
            ->order_by('nome', 'asc')
            ->get('requisicoes_pessoal_fontes')
            ->result();

        $data['fontesContratacao'] = ['' => 'selecione...'] + array_column($fontesContratacao, 'nome', 'nome');

        $this->load->model('recrutamento_usuario_model', 'RecrutamentoUsuarioModel');

        $data['sexos'] = ['' => 'selecione...'] + $this->RecrutamentoUsuarioModel::SEXOS;
        $data['estados_civis'] = ['' => 'selecione...'] + $this->RecrutamentoUsuarioModel::ESTADOS_CIVIS;

        $data['row'] = $this->getCandidatoExistente();

        $cidades = $this->db
            ->get_where('municipios', ['cod_uf' => $data['row']->estado])
            ->result();

        foreach ($cidades as $cidade) {
            $data['cidades'][$cidade->cod_mun] = $cidade->municipio;
        }

        $data['email_solicitacao'] = $cabecalho['email_solicitacao'];

        switch (true) {
            case !empty($data['row']->id_documentacao):
            case !empty($data['row']->id_objetivo):
                $data['aba'] = 5;
                break;
            case !empty($data['row']->possui_experiencias):
                $data['aba'] = 4;
                break;
            case !empty($data['row']->possui_formacoes):
                $data['aba'] = 3;
                break;
            case !empty($data['row']->id):
                $data['aba'] = 2;
                break;
            default:
                $data['aba'] = 1;
        }

        $documentosTermos = $this->db
            ->select('a.nome, a.tipo, a.arquivo')
            ->join('usuarios b', 'b.id = a.id_empresa')
            ->where('b.url', $cabecalho['url'])
            ->order_by('a.tipo')
            ->get('documentos_termos a')
            ->result();
        $this->load->model('documento_termo_model', 'DocumentoTermoModel');
        $path = $this->DocumentoTermoModel->getUploadConfig()['arquivo']['upload_path'];
        $data['documentos_termos'] = [];
        foreach ($documentosTermos as $documentoTermo) {
            $data['documentos_termos'][] = [
                'tipo' => $documentoTermo->tipo,
                'nome' => $documentoTermo->nome,
                'arquivo' => base_url($path . $documentoTermo->arquivo),
            ];
        }

        $this->load->view('vagas_curriculo', $data);
    }

    //--------------------------------------------------------------------

    private function getCabecalho(?int $codigo = null): array
    {
        if ($codigo) {
            $data = $this->db
                ->select('b.nome, b.email, b.email AS email_solicitacao')
                ->select("url, CONCAT(b.url, '/') AS url_empresa", false)
                ->select('b.foto AS logo, b.cabecalho, b.imagem_fundo')
                ->join('usuarios b', 'b.id = a.id_empresa')
                ->where('a.codigo', $codigo)
                ->get('gestao_vagas a')
                ->row_array();

            if (empty($data)) {
                show_404();
            }
        } else {
            $uri = $this->uri->segment(1);
            if ($uri === 'vagas') {
                $uri = 'angel';
            }

            $data = [
                'nome' => 'RhSuite',
                'email' => 'contato@rhsuite.com.br',
                'url' => '',
                'logo' => '',
                'url_empresa' => '',
                'cabecalho' => '',
                'imagem_fundo' => '',
                'email_solicitacao' => 'rh@angel-sp.org.br',
            ];

            $row = $this->db
                ->select('email, nome, url, foto, cabecalho, imagem_fundo')
                ->select(["CONCAT(url, '/') AS url_empresa"], false)
                ->where('url', $uri)
                ->get('usuarios')
                ->row();

            if ($row) {
                $data['nome'] = $row->nome;
                $data['email'] = $row->email;
                $data['url'] = $row->url;
                $data['url_empresa'] = $row->url_empresa;
                $data['logo'] = $row->foto;
                $data['cabecalho'] = $row->cabecalho;
                $data['imagem_fundo'] = $row->imagem_fundo;
                $data['email_solicitacao'] = $row->email;
            } else {
                show_404();
            }
        }

        return $data;
    }

    //--------------------------------------------------------------------

    private function getCandidatoExistente(): object
    {
        $data = $this->db
            ->select('a.*', false)
            ->select(["DATE_FORMAT(a.data_nascimento, '%d/%m/%Y') AS data_nascimento_f"], false)
            ->select('b.id AS id_objetivo, b.objetivos, b.areas_interesse')
            ->select(["FORMAT(b.pretensao_salarial, 2, 'de_DE') AS pretensao_salarial"], false)
            ->select('c.id AS id_documentacao, c.tipo, c.arquivo')
            ->join('recrutamento_objetivos_profissionais b', 'b.id_usuario = a.id', 'left')
            ->join('recrutamento_documentacoes c', 'c.id_usuario = a.id', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->get('recrutamento_usuarios a')
            ->row();

        if (empty($data)) {
            $row = $this->db->list_fields('recrutamento_usuarios');

            $row = array_merge($row, [
                'data_nascimento_f',
                'id_objetivo',
                'objetivos',
                'areas_interesse',
                'pretensao_salarial',
                'id_documentacao',
                'tipo',
                'arquivo',
            ]);
            $data = (object)array_combine($row, array_pad([], count($row), null));

            $formacoes = $this->db->list_fields('recrutamento_formacoes_academicas');
            $formacaoVazia = (object)array_combine($formacoes, array_pad([], count($formacoes), null));

            $data->ensino_fundamental = $formacaoVazia;
            $data->ensino_medio = $formacaoVazia;
            $data->ensinos_tecnicos = [$formacaoVazia];
            $data->graduacoes = [$formacaoVazia];
            $data->pos_graduacoes = [$formacaoVazia];
            $data->mestrados = [$formacaoVazia];

            $data->formacao = (object)['escolaridade' => null, 'status' => null];
            $data->possui_formacoes = false;

            $experiencias = $this->db->list_fields('recrutamento_experiencias_profissionais');
            $experiencias = array_merge($experiencias, [
                'data_entrada_f',
                'data_saida_f',
                'salario_entrada_f',
                'salario_saida_f',
            ]);
            $data->experiencias = [(object)array_combine($experiencias, array_pad([], count($experiencias), null))];
            $data->possui_experiencias = false;

            return $data;
        }

        $data->ensino_fundamental = $this->db
            ->select('b.*')
            ->join('recrutamento_formacoes_academicas b', 'b.id_usuario = a.id AND b.id_escolaridade IN (1, 2, 3)', 'left', false)
            ->where('a.id', $this->session->userdata('id'))
            ->get('recrutamento_usuarios a')
            ->row();

        $data->ensino_medio = $this->db
            ->select('b.*')
            ->join('recrutamento_formacoes_academicas b', 'b.id_usuario = a.id AND b.id_escolaridade IN (4, 5, 6)', 'left', false)
            ->where('a.id', $this->session->userdata('id'))
            ->get('recrutamento_usuarios a')
            ->row();

        $data->ensinos_tecnicos = $this->db
            ->select('b.*')
            ->join('recrutamento_formacoes_academicas b', 'b.id_usuario = a.id AND b.id_escolaridade IN (7, 8, 9)', 'left', false)
            ->where('a.id', $this->session->userdata('id'))
            ->order_by('b.id')
            ->get('recrutamento_usuarios a')
            ->result();

        $data->graduacoes = $this->db
            ->select('b.*')
            ->join('recrutamento_formacoes_academicas b', 'b.id_usuario = a.id AND b.id_escolaridade IN (10, 11, 12)', 'left', false)
            ->where('a.id', $this->session->userdata('id'))
            ->order_by('b.id')
            ->get('recrutamento_usuarios a')
            ->result();

        $data->pos_graduacoes = $this->db
            ->select('b.*')
            ->join('recrutamento_formacoes_academicas b', 'b.id_usuario = a.id AND b.id_escolaridade IN (13, 14, 15)', 'left', false)
            ->where('a.id', $this->session->userdata('id'))
            ->order_by('b.id')
            ->get('recrutamento_usuarios a')
            ->result();

        $data->mestrados = $this->db
            ->select('b.*')
            ->join('recrutamento_formacoes_academicas b', 'b.id_usuario = a.id AND b.id_escolaridade IN (16, 17, 18)', 'left', false)
            ->where('a.id', $this->session->userdata('id'))
            ->order_by('b.id')
            ->get('recrutamento_usuarios a')
            ->result();

        $data->formacao = $this->db
            ->select('b.id, b.status')
            ->select('CEIL(id_escolaridade / 3) AS escolaridade', false)
            ->join('recrutamento_formacoes_academicas b', 'b.id_usuario = a.id', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->order_by('b.id_escolaridade', 'desc')
            ->get('recrutamento_usuarios a')
            ->row();
        $data->possui_formacao = !empty($data->formacao->id);

        $data->experiencias = $this->db
            ->select('b.*', false)
            ->select(["DATE_FORMAT(b.data_entrada, '%d/%m/%Y') AS data_entrada_f"], false)
            ->select(["DATE_FORMAT(b.data_saida, '%d/%m/%Y') AS data_saida_f"], false)
            ->select(["FORMAT(b.salario_entrada, 2, 'de_DE') AS salario_entrada_f"], false)
            ->select(["FORMAT(b.salario_saida, 2, 'de_DE') AS salario_saida_f"], false)
            ->join('recrutamento_experiencias_profissionais b', 'b.id_usuario = a.id', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->order_by('b.id')
            ->get('recrutamento_usuarios a')
            ->result();
        $data->possui_experiencias = count($data->experiencias) > 0;

        return $data;
    }

    //--------------------------------------------------------------------

    public function consultar_cep()
    {
        $cep = $this->input->get('cep');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://viacep.com.br/ws/$cep/json/unicode/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $resultado = json_decode(curl_exec($ch));
        curl_close($ch);

        $data = [];
        if (!isset($resultado->erro) && isset($resultado->cep)) {
            $estado = $this->db
                ->select('cod_uf')
                ->get_where('estados', ['uf' => $resultado->uf])
                ->row();

            $sql = "SELECT a.cod_mun,
                           a.municipio 
                    FROM municipios a 
                    INNER JOIN estados b ON 
                               b.cod_uf = a.cod_uf 
                    WHERE a.cod_uf = '$estado->cod_uf'";

            $rows = $this->db->query($sql)->result();

            $options = ['' => 'selecione ...'];

            foreach ($rows as $row) {
                $options[$row->cod_mun] = $row->municipio;
            }

            $data = [
                'cep' => $resultado->cep,
                'logradouro' => $resultado->logradouro,
                'complemento' => $resultado->complemento,
                'bairro' => $resultado->bairro,
                'estado' => $estado->cod_uf,
                'numero' => $resultado->unidade ?? null,
                'cidade' => form_dropdown('cidade', $options, $resultado->ibge, 'id="cidade" class="form-control filtro"'),
            ];
        } elseif (isset($resultado->erro)) {
            $data['erro'] = $resultado->erro;
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function filtrar_cidades()
    {
        $estado = $this->input->post('estado');

        $cidades = $this->db
            ->where('cod_uf', $estado)
            ->order_by('municipio', 'asc')
            ->get('municipios')
            ->result_array();

        $cidades = ['' => 'selecione...'] + array_column($cidades, 'municipio', 'cod_mun');
        $data['cidades'] = form_dropdown('', $cidades, '');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function validar_candidato()
    {
        $data = $this->input->post();
        $id = $data['id'];

        $campos = [
            'nome' => 'Nome candidato',
            'telefone' => 'Telefone',
            'email' => 'E-mail',
            'senha' => 'Senha',
            'confirmar_senha' => 'Confirmar senha',
            'cep' => 'CEP',
            'logradouro' => 'Logradouro (endereço)',
            'numero' => 'Número',
            'bairro' => 'Bairro',
            'cidade' => 'Cidade',
            'estado' => 'Estado',
            'deficiencia' => 'Deficiência',
        ];

        if ($id and strlen($data['senha']) == 0 and strlen($data['confirmar_senha']) == 0) {
            unset($campos['senha']);
            unset($campos['confirmar_senha']);
        }
        foreach ($campos as $campo => $label) {
            if (strlen($data[$campo]) == 0) {
                exit(json_encode(['erro' => 'O campo "' . $label . '" não pode ficar em branco.']));
            }
        }

        if (isset($data['cpf']) and strlen($data['cpf']) > 0) {
            $verificaCpf = $this->db
                ->where('id !=', $id)
                ->where('cpf', $data['cpf'])
                ->get('recrutamento_usuarios')
                ->num_rows();

            if ($verificaCpf > 0) {
                exit(json_encode(['erro' => 'Esse CPF já está em uso.']));
            }
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            exit(json_encode(['erro' => 'Endereço de e-mail inválido.']));
        }

        $verificaEmail = $this->db
            ->where('id !=', $id)
            ->where('email', $data['email'])
            ->get('recrutamento_usuarios')
            ->num_rows();

        if ($verificaEmail > 0) {
            exit(json_encode(['erro' => 'Esse endereço de e-mail já está em uso.']));
        }

        if ($data['senha'] !== $data['confirmar_senha']) {
            exit(json_encode(['erro' => 'O campo "Senha" não confere com o "Confirmar Senha"']));
        }

        if (!empty($_FILES['foto']['tmp_name']) and !empty($_FILES['foto']['error'])) {
            exit(json_encode(['erro' => 'A foto do candidato é inválida', 'redireciona' => 0, 'pagina' => '']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function cadastrar_candidato()
    {
        $data = $this->input->post();
        $id = $data['id'];

        if (strlen($data['codigo']) > 0) {
            $vaga = $this->db
                ->select('id_empresa')
                ->where('codigo', $data['codigo'])
                ->get('gestao_vagas')
                ->row();

            $data['id_empresa'] = $vaga->id_empresa;
        } else {
            $url = substr_replace(current_url(), '', strlen(uri_string()) * (-1) - 1);

            $empresa = $this->db
                ->select('id')
                ->where('url', substr(strrchr($url, '/'), 1))
                ->get('usuarios')
                ->row();

            $data['id_empresa'] = $empresa->id ?? 78;
        }

        $data['token'] = uniqid();
        $data['data_inscricao'] = date('Y-m-d H:i:s');
        if (strlen($data['data_nascimento']) > 0) {
            $data['data_nascimento'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_nascimento'])));
        }

        if (strlen($data['cpf']) == 0) {
            $data['cpf'] = null;
        }

        unset($data['codigo'], $data['id'], $data['confirmar_senha'], $data['']);

        $senhaOriginal = $data['senha'];
        if ($id and strlen($data['senha']) == 0) {
            unset($data['senha']);
        } else {
            $this->load->library('Auth');
            $data['senha'] = $this->auth->encryptPassword($data['senha']);
        }
        $data['foto'] = 'avatar.jpg';

        $data['status_aceite'] = 1;

        $this->db->trans_begin();

        $notificacaoNovoCandidato = false;
        if ($id) {
            $oldData = $this->db
                ->select('data_hora_aceite')
                ->where('id', $id)
                ->get('recrutamento_usuarios')
                ->row();
            if (is_null(datetimeFormat($oldData->data_hora_aceite ?? null))) {
                $data['data_hora_aceite'] = date('Y-m-d H:i:s');
            }
            unset($data['status']);
            $this->db->update('recrutamento_usuarios', $data, ['id' => $id]);
        } else {
            $data['status'] = 'P';
            $data['data_hora_aceite'] = date('Y-m-d H:i:s');
            $this->db->insert('recrutamento_usuarios', $data);
            $id = $this->db->insert_id();
            $notificacaoNovoCandidato = true;
        }

        if (!empty($_FILES['foto']['tmp_name'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['foto']['name']);

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto')) {
                $foto = $this->upload->data();
                $this->db->update('recrutamento_usuarios', ['foto' => utf8_encode($foto['file_name'])], ['id' => $id]);
            } else {
                $this->db->trans_rollback();
                exit(json_encode(['erro' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }
        }

        if ($this->db->trans_status() == false) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => 'Erro ao efetuar cadastro de candidato, tente novamente.']));
        }

        $this->db->trans_commit();

        if ($notificacaoNovoCandidato) {
            $dadosEmpresa = $this->db
                ->select('foto')
                ->where('id', $data['id_empresa'])
                ->get('usuarios')
                ->row();
            $dadosEmail = [
                'logo' => base_url('imagens/usuarios/' . $dadosEmpresa->foto),
                'sexo' => $data['sexo'],
                'senha' => $senhaOriginal,
            ];
            $this->load->library('email');
            $this->email
                ->set_mailtype('html')
                ->from('contato@rhsuite.com.br', 'RhSuite')
                ->to($data['email'])
                ->subject('RhSuite - Cadastro de novo candidato')
                ->message($this->load->view('vagas_curriculo_email_notificacao', $dadosEmail, true))
                ->send();
        }

        echo json_encode(['status' => true, 'id_usuario' => $id]);
    }

    //--------------------------------------------------------------------

    public function validar_formacao_candidato()
    {
        $nivelEscolaridade = $this->input->post('escolaridade');

        $idsEscolaridade = $this->input->post('id_escolaridade');
        $instituicoes = $this->input->post('instituicao');
        $anosConclusao = $this->input->post('ano_conclusao');
        $cursos = array_merge([null, null], $this->input->post('curso'));

        if (strlen($nivelEscolaridade) == 0) {
            exit(json_encode(['erro' => 'O campo "Nível de Escolaridade" não pode ficar em branco.']));
        }

        $nomeNivel = [
            '1' => 'Ensino Fundamental',
            '2' => 'Ensino Médio',
            '3' => 'Ensino Médio Técnico/Profissionalizante',
            '4' => 'Ensino Superior',
            '5' => 'Pós-Graduação',
            '6' => 'Mestrado',
        ];

        foreach ($idsEscolaridade as $k => $idEscolaridade) {
            if ($idEscolaridade > $nivelEscolaridade) {
                break;
            }

            if ($idEscolaridade == $nivelEscolaridade) {
                if (strlen($instituicoes[$k]) == 0) {
                    exit(json_encode(['erro' => 'A instituição do ' . $nomeNivel[$nivelEscolaridade] . ' é obrigatória.']));
                }

                if (strlen($anosConclusao[$k]) == 0) {
                    exit(json_encode(['erro' => 'O ano de conclusão do ' . $nomeNivel[$nivelEscolaridade] . ' é obrigatório.']));
                } elseif (empty($anosConclusao[$k])) {
                    exit(json_encode(['erro' => 'O ano de conclusão do ' . $nomeNivel[$nivelEscolaridade] . ' é inválido.']));
                }

                if (strlen($cursos[$k] ?? '') == 0 and $nivelEscolaridade > 2) {
                    exit(json_encode(['erro' => 'O curso do ' . $nomeNivel[$nivelEscolaridade] . ' é obrigatório.']));
                }
            }

            if (strlen($instituicoes[$k]) > 255) {
                exit(json_encode(['erro' => 'A instituição do ' . $nomeNivel[$nivelEscolaridade] . ' deve possuir no máximo 255 caracteres.']));
            }

            if (strlen($cursos[$k] ?? '') > 255) {
                exit(json_encode(['erro' => 'O curso do ' . $nomeNivel[$nivelEscolaridade] . ' deve possuir no máximo 255 caracteres.']));
            }
        }

        //============================================

        $data = $this->input->post();
        $ids = $data['id'] ?? [];

        $idCandidato = $data['id_usuario'];

        $nivelEscolaridade = $data['escolaridade'];
        $statusFormacao = $data['status_formacao'] ?? null;

        $idsEscolaridade = $data['id_escolaridade'];
        $instituicoes = $data['instituicao'];
        $anosConclusao = $data['ano_conclusao'];
        $cursos = array_merge([null, null], $data['curso']);
        $tipos = $data['tipo'];

        $arrFormacao = [];

        $niveis = [
            '1' => [3, 2, 1],
            '2' => [6, 5, 4],
            '3' => [9, 8, 7],
            '4' => [12, 11, 10],
            '5' => [15, 14, 13],
            '6' => [18, 17, 16],
        ];

        $escolaridade = null;

        foreach ($idsEscolaridade as $k => $idEscolaridade) {
            if ($idEscolaridade > $nivelEscolaridade) {
                break;
            }

            $escolaridade = $niveis[$idEscolaridade][$statusFormacao] ?? null;

            $arrFormacao[] = [
                'id' => $ids[$k],
                'id_usuario' => $idCandidato,
                'id_escolaridade' => $escolaridade,
                'instituicao' => $instituicoes[$k],
                'ano_conclusao' => $anosConclusao[$k],
                'curso' => $cursos[$k],
                'tipo' => $tipos[$k] ?? null,
                'status' => $statusFormacao,
                'concluido' => $statusFormacao == 2,
            ];
        }

        $this->db->trans_begin();

        $this->db
            ->set('escolaridade', $escolaridade)
            ->where('id', $data['id_usuario'])
            ->update('recrutamento_usuarios');

        $this->db
            ->where('id_usuario', $data['id_usuario'])
            ->delete('recrutamento_formacoes_academicas');

        unset($data['id_usuario']);
        unset($data['escolaridade']);
        unset($data['status_formacao']);

        foreach ($arrFormacao as $formacao) {
            if (!empty($formacao['id'])) {
                $this->db->update('recrutamento_formacoes_academicas', $formacao, ['id' => $formacao['id']]);
            } else {
                $this->db->insert('recrutamento_formacoes_academicas', $formacao);
            }

            if ($this->db->trans_status() == false) {
                $this->db->trans_rollback();
                exit(json_encode(['erro' => 'Erro ao efetuar cadastro de formação de candidato, tente novamente.']));
            }
        }

        $this->db->trans_commit();

        echo json_encode(['status' => true, 'ids' => $ids]);
    }

    //--------------------------------------------------------------------

    public function validar_historico_profissional()
    {
        $data = $this->input->post();

        $idUsuario = $data['id_usuario'];
        unset($data['id_usuario']);

        $this->db->trans_begin();

        $this->db
            ->where('id_usuario', $idUsuario)
            ->delete('recrutamento_experiencias_profissionais');

        $arrExperiencia = [];
        foreach ($data as $column => $values) {
            foreach ($values as $row => $value) {
                $arrExperiencia[$row][$column] = $value;
            }
        }

        foreach ($arrExperiencia as $experiencia) {
            if (strlen($experiencia['instituicao']) == 0) {
                continue;
            }
            if (empty($experiencia['data_entrada'])) {
                $experiencia['data_entrada'] = null;
            }
            if (empty($experiencia['cargo_entrada'])) {
                $experiencia['cargo_entrada'] = null;
            }
            if (empty($experiencia['salario_entrada'])) {
                $experiencia['salario_entrada'] = null;
            }

            $experiencia['id_usuario'] = $idUsuario;
            $experiencia['data_entrada'] = date('Y-m-d', strtotime(str_replace('/', '-', $experiencia['data_entrada'])));
            if ($experiencia['data_saida']) {
                $experiencia['data_saida'] = date('Y-m-d', strtotime(str_replace('/', '-', $experiencia['data_saida'])));
            } else {
                $experiencia['data_saida'] = null;
            }
            $experiencia['salario_entrada'] = str_replace(['.', ','], ['', '.'], $experiencia['salario_entrada']);
            if ($experiencia['salario_saida']) {
                $experiencia['salario_saida'] = str_replace(['.', ','], ['', '.'], $experiencia['salario_saida']);
            } else {
                $experiencia['salario_saida'] = null;
            }
            if ($experiencia['id']) {
                $this->db->update('recrutamento_experiencias_profissionais', $experiencia, ['id' => $experiencia['id']]);
            } else {
                $this->db->insert('recrutamento_experiencias_profissionais', $experiencia);
            }
        }

        if ($this->db->trans_status() == false) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => 'Erro ao cadastrar histórico profissional do candidato, tente novamente.']));
        }

        $this->db->trans_commit();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function validar_objetivos_profissionais()
    {
        $data = $this->input->post();
        $id = $data['id'] ?? null;

        if (strlen($data['objetivos']) == 0) {
            exit(json_encode(['erro' => 'O campo Objetivos é obrigatório', 'redireciona' => 0, 'pagina' => '']));
        } elseif (strlen($data['objetivos']) > 65535) {
            exit(json_encode(['erro' => 'O campo Objetivos não pode ultrapassar 65535 caracteres', 'redireciona' => 0, 'pagina' => '']));
        }

        if (strlen($data['areas_interesse']) == 0) {
            exit(json_encode(['erro' => 'O campo Áreas de Interesse é obrigatório', 'redireciona' => 0, 'pagina' => '']));
        } elseif (strlen($data['areas_interesse']) > 65535) {
            exit(json_encode(['erro' => 'O campo Áreas de Interesse não pode ultrapassar 65535 caracteres', 'redireciona' => 0, 'pagina' => '']));
        }

        //============================================

        if (strlen($data['pretensao_salarial']) > 0) {
            $data['pretensao_salarial'] = str_replace(['.', ','], ['', '.'], $data['pretensao_salarial']);
        } else {
            $data['pretensao_salarial'] = null;
        }

        $objetivosExistente = $this->db
            ->where('id', $id)
            ->get('recrutamento_objetivos_profissionais')
            ->row_array();

        $this->db->trans_start();

        if (!empty($objetivosExistente)) {
            $this->db->update('recrutamento_objetivos_profissionais', $data, ['id' => $objetivosExistente['id']]);
        } else {
            $this->db->insert('recrutamento_objetivos_profissionais', $data);
            $id = $this->db->insert_id();
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Erro ao cadastrar objetivos profissionais do candidato, tente novamente.']));
        }

        echo json_encode(['status' => true, 'id' => $id]);
    }

    //--------------------------------------------------------------------

    public function salvar_candidato()
    {
        $data = $this->input->post();

        //============================================

        $this->db->trans_begin();

        if (!empty($_FILES['arquivo']['tmp_name'])) {
            $config = [
                'upload_path' => './arquivos/curriculos/',
                'allowed_types' => '*',
            ];

            $this->load->library('upload');

            $config['file_name'] = utf8_decode($_FILES['arquivo']['name']);

            $this->upload->initialize($config);

            if ($this->upload->do_upload('arquivo') == false) {
                $this->db->trans_rollback();
                exit(json_encode(['erro' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            $data['arquivo'] = $this->upload->data('file_name');
        }

        if (!empty($data['id'])) {
            $this->db->update('recrutamento_documentacoes', $data, ['id' => $data['id']]);
        } else {
            $this->db->insert('recrutamento_documentacoes', $data);
        }

        if ($this->db->trans_status() == false) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => 'Erro ao cadastrar documentação do candidato, tente novamente.']));
        }

        $this->db->update('recrutamento_usuarios', ['status' => 'A'], ['id' => $data['id_usuario']]);

        $this->db->trans_commit();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function recuperar_senha_candidato()
    {
        $email = $this->input->post('email');

        $this->load->library('form_validation');

        $this->form_validation->set_rules('email', 'E-mail', 'trim|required|valid_email|max_length[255]');

        if ($this->form_validation->run() === false) {
            exit(json_encode(['erro' => $this->form_validation->error_string(' ', ' ')]));
        }

        $candidato = $this->db
            ->get_where('recrutamento_usuarios', ['email' => $email])
            ->row();

        if (empty($candidato)) {
            exit(json_encode(['erro' => 'Não existe nenhum candidato cadastrado com esse endereço de e-mail']));
        }

        $token = uniqid();

        $this->db->trans_begin();

        $this->db->update('recrutamento_usuarios', ['token' => $token], ['id' => $candidato->id]);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => 'Erro ao editar token, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        $this->load->library('email');

        $urlAlterarSenha = site_url('vagas/editar_senha_candidato/' . $token);
        $mensagem = "<p style='text-align: center;'>
                        <h1>LMS</h1>
                    </p>
                    <hr/>
                    <p>Prezado(a) $candidato->nome,</p>
                    <p>Para alterar sua senha, acesso o endereço abaixo</p>
                    <p><a href='$urlAlterarSenha'>$urlAlterarSenha</a></p>
                    <p>Caso não tenha solicitado a alteração de senha, ignore este e-mail.</p>";

        $this->email
            ->set_mailtype('html')
            ->from('sistema@rhsuite.com.br', 'RhSuite')
            ->to($candidato->email)
            ->subject('LMS - Redefinição de senha')
            ->message($mensagem);

        if ($this->email->send() === false) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => 'Erro ao enviar e-mail, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        $this->db->trans_commit();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function editar_senha_candidato($token)
    {
        $data = $this->getCabecalho();

        if (empty($token)) {
            redirect(site_url('vagas'));
        }

        $candidato = $this->db
            ->select('nome, token')
            ->where('token', $token)
            ->get('recrutamento_usuarios')
            ->row();

        if (empty($candidato)) {
            redirect(site_url('vagas'));
        }

        $data['token'] = $candidato->token;
        $data['nome'] = $candidato->nome;

        $this->load->view('vagas_alterar_senha', $data);
    }

    //--------------------------------------------------------------------

    public function salvar_senha_candidato()
    {
        header('Content-type: text/json');

        $this->load->library('form_validation');

        $this->form_validation->set_rules('nova_senha', '<strong>Nova Senha</strong>', 'required|max_length[32]');
        $this->form_validation->set_rules('confirmar_nova_senha', '<strong>Confirmar Nova Senha</strong>', 'required|max_length[32]|matches[nova_senha]');

        if ($this->form_validation->run() === false) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->form_validation->error_string()]));
        }

        $this->load->helper('date');

        $token = $this->input->post('token');
        $data = $this->input->post();
        $data['token'] = $this->uri->rsegment(3);

        if (strlen($token) == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A alteração de senha não é permitida sem um token.']));
        }

        $candidato = $this->db
            ->select('id')
            ->where('token', $token)
            ->get('recrutamento_usuarios')
            ->row();

        if (empty($candidato)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Não existe nenhum candidato cadastrado com esse token']));
        }

        $this->load->library('Auth');
        $data = [
            'senha' => $this->auth->encryptPassword($this->input->post('nova_senha')),
            'token' => uniqid(),
            'data_edicao' => date('Y-m-d H:i:s'),
        ];

        $this->db->trans_start();

        $this->db->update('recrutamento_usuarios', $data, ['id' => $candidato->id]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao alterar senha, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Senha alterada com sucesso', 'redireciona' => 1, 'pagina' => site_url('vagas')]);
    }
}
