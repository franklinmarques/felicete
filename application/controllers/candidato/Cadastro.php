<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cadastro extends MY_Controller
{
    public function index()
    {
        $fields = $this->db
            ->get('recrutamento_usuarios')
            ->list_fields();

        $data = array_combine($fields, array_pad([], count($fields), ''));
        $data['id_empresa'] = $this->session->userdata('empresa');

        $data['estado'] = ESTADO_DEFAULT;
        $data['cidade'] = CIDADE_DEFAULT;
        $data['escolaridade'] = 4; # Ensino médio completo
        $data['deficiencia'] = 0; # Nenhuma

        $data['estados'] = ['' => 'selecione ...'];
        $data['cidades'] = ['' => 'selecione ...'];
        $data['escolaridades'] = ['' => 'selecione ...'];
        $data['deficiencias'] = ['' => 'selecione ...'];

        $data['sexos'] = [
            '' => 'selecione...',
            'M' => 'Masculino',
            'F' => 'Feminino',
        ];

        $data['estados_civis'] = [
            '' => 'selecione...',
            '1' => 'Solteiro(a)',
            '2' => 'Casado(a)',
            '3' => 'Desquitado(a)',
            '4' => 'Divorciado(a)',
            '5' => 'Viúvo(a)',
            '6' => 'Outro',
        ];

        $data['candidato'] = $this->db
            ->select(["a.*, DATE_FORMAT(a.data_nascimento, '%d/%m/%Y') AS data_nascimento_de"], false)
            ->where('a.id', $this->session->userdata('id'))
            ->get('recrutamento_usuarios a')
            ->row();

        if (empty($data['candidato'])) {
            redirect(site_url('login'));
        }

        $estados = $this->db
            ->order_by('uf', 'asc')
            ->get('estados')
            ->result();

        foreach ($estados as $estado) {
            $data['estados'][$estado->cod_uf] = $estado->uf;
        }

        $qb = $this->db;
        if (empty($cidades)) {
            $qb->where('cod_uf', $data['estado']);
        } else {
            $qb->where('cod_uf', $data['candidato']->estado);
        }
        $cidades = $this->db
            ->get('municipios')
            ->result();

        foreach ($cidades as $cidade) {
            $data['cidades'][$cidade->cod_mun] = $cidade->municipio;
        }

        $escolaridade = $this->db
            ->get('escolaridades')
            ->result();

        foreach ($escolaridade as $nivel) {
            $data['escolaridades'][$nivel->id] = $nivel->nome;
        }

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

        if (in_array($this->session->userdata('tipo'), ['candidato', 'candidato_externo'])) {
            $idUsuarioFormacao = $this->session->userdata('id');
        } else {
            $idUsuarioFormacao = $this->uri->rsegment(3);
        }

        $formacoes = $this->db
            ->select('a.*, b.nome AS escolaridade', false)
            ->join('escolaridades b', 'b.id = a.id_escolaridade')
            ->where('a.id_usuario', $idUsuarioFormacao)
            ->order_by('a.id_escolaridade', 'asc')
            ->order_by('a.ano_conclusao', 'asc')
            ->get('recrutamento_formacoes_academicas a')
            ->result();

        $formacaoNiveis = [
            '1' => '1',
            '2' => '1',
            '3' => '1',
            '4' => '2',
            '5' => '2',
            '6' => '2',
            '7' => '3',
            '8' => '3',
            '9' => '3',
            '10' => '4',
            '11' => '4',
            '12' => '4',
            '13' => '5',
            '14' => '5',
            '15' => '5',
            '16' => '6',
            '17' => '6',
            '18' => '6',
        ];

        foreach ($formacoes as $formacao) {
            $data['formacoes'][$formacaoNiveis[$formacao->id_escolaridade]][] = $formacao;
        }

        foreach ($formacaoNiveis as $row) {
            if (!isset($data['formacoes'][$row])) {
                $data['formacoes'][$row][] = (object)[
                    'id' => null,
                    'id_usuario' => $idUsuarioFormacao,
                    'id_escolaridade' => null,
                    'curso' => null,
                    'tipo' => null,
                    'instituicao' => null,
                    'ano_conclusao' => null,
                    'status' => null,
                    'concluido' => null,
                    'escolaridade' => null,
                ];
            }
        }

        $data['historicosProfissionais'] = $this->db
            ->select('id, instituicao, cargo_entrada, cargo_saida, motivo_saida, realizacoes')
            ->select("DATE_FORMAT(data_entrada, '%d/%m/%Y') AS data_entrada", false)
            ->select("DATE_FORMAT(data_saida, '%d/%m/%Y') AS data_saida", false)
            ->select("FORMAT(salario_entrada, 2, 'de_DE') AS salario_entrada", false)
            ->select("FORMAT(salario_saida, 2, 'de_DE') AS salario_saida", false)
            ->where('id_usuario', $idUsuarioFormacao)
            ->order_by('data_entrada', 'desc')
            ->order_by('data_saida', 'desc')
            ->get('recrutamento_experiencias_profissionais')
            ->result();

        $objetivosProfissionais = $this->db
            ->where('id_usuario', $idUsuarioFormacao)
            ->get('recrutamento_objetivos_profissionais')
            ->row();

        if (empty($objetivosProfissionais)) {
            $objetivosProfissionais = new stdClass();
            $objetivosProfissionais->id = null;
            $objetivosProfissionais->objetivos = null;
            $objetivosProfissionais->areas_interesse = null;
            $objetivosProfissionais->pretensao_salarial = null;
        }
        $data['objetivosProfissionais'] = $objetivosProfissionais;

        $data['documentacao'] = $this->db
            ->where('id_usuario', $idUsuarioFormacao)
            ->get('recrutamento_documentacoes')
            ->result();

        if ($this->session->userdata('tipo') == 'cliente') {
            $data['usuario'] = $this->session->userdata('id');
        } else {
            $data['usuario'] = null;
        }

        $data['id_empresa'] = $this->session->userdata('empresa');

        $this->load->view('candidato/cadastro', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $id = $this->session->userdata('id');

        $query = $this->db
            ->select(["a.id_requisicao_pessoal, a.data_abertura, CONCAT(b.nome, '/', c.nome) AS cargo_funcao"], false)
            ->select('a.quantidade, a.cidade_vaga, e.status')
            ->select(["DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura_de, e.id AS id_candidatura"], false)
            ->select(["FORMAT(a.remuneracao, 2, 'de_DE') AS remuneracao"], false)
            ->select(["(CASE a.tipo_vinculo WHEN 1 THEN 'CLT' WHEN 2 THEN 'PJ/MEI' WHEN 3 THEN 'Autônomo' END) AS tipo_vinculo"], false)
            ->select('b.nome AS cargo, c.nome AS funcao, a.codigo')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->join('empresa_funcoes c', 'c.id = a.id_funcao AND c.id_cargo = b.id')
            ->join('requisicoes_pessoal d', 'd.id = a.id_requisicao_pessoal', 'left')
            ->join('requisicoes_pessoal_candidatos e', "e.id_requisicao = d.id AND e.id_usuario = '$id'", 'left')
            ->where('a.status', 1)
            ->get('gestao_vagas a');

        $config = [
            'search' => ['codigo', 'cidade_vaga', 'cargo', 'funcao'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->id_candidatura) {
                $btn = '<button class="btn btn-sm btn-info" title="Detalhes da vaga" onclick="visualizarVaga(\'' . $row->codigo . '\')">+ Detalhes</button>
                        <button class="btn btn-sm btn-warning" title="Descandidatar" onclick="descandidatar(\'' . $row->id_candidatura . '\')">Descandidatar-se</button>';
            } else {
                $btn = '<button class="btn btn-sm btn-info" title="Detalhes da vaga" onclick="visualizarVaga(\'' . $row->codigo . '\')">+ Detalhes</button>
                        <button class="btn btn-sm btn-success" title="Candidatar" onclick="candidatar(\'' . $row->codigo . '\')">Candidatar-se</button>';
            }

            $data[] = [
                $row->id_requisicao_pessoal,
                $btn,
                $row->data_abertura_de,
                $row->funcao,
                $row->quantidade,
                $row->cidade_vaga,
                $row->remuneracao,
                $row->tipo_vinculo,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_documentos($id = null)
    {
        $query = $this->db
            ->select('tipo, arquivo, id')
            ->where('id_usuario', $id ?? $this->session->userdata('id'))
            ->get('recrutamento_documentacoes');

        $this->load->library('dataTables', ['search' => ['nome', 'arquivo']]);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->tipo,
                $row->arquivo,
                '<button class="btn btn-sm btn-info" onclick="editDocumento(\'' . $row->id . '\')" title="Editar documento"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button class="btn btn-sm btn-info" onclick="visualizarDocumento(\'' . urlencode($row->arquivo) . '\')" title="Visualizar documento">Visualizar</button>
                 <button class="btn btn-sm btn-danger" onclick="deleteDocumento(\'' . $row->id . '\')" title="Excluir documento"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_testes()
    {
        $sql = "SELECT a.id_requisicao_pessoal, d.id_requisicao, b.nome AS funcao,
                       IFNULL(f.nome, e.nome) AS nome, e.data_inicio, e.data_termino,
                       d.id AS id_candidatura, d.status, a.codigo, e.id,
                       DATE_FORMAT(e.data_inicio, '%d/%m/%Y') AS data_inicio_de,
                       DATE_FORMAT(e.data_termino, '%d/%m/%Y') AS data_termino_de,
                       (CASE WHEN (now() BETWEEN e.data_inicio AND e.data_termino) AND e.data_acesso is null AND e.data_envio is null
                             THEN 'ok' 
                             WHEN (now() BETWEEN e.data_inicio AND e.data_termino) AND (e.minutos_duracao * 60 > TIMESTAMPDIFF(SECOND, e.data_acesso, now())) AND e.data_envio is null
                             THEN 'executando'  
                             WHEN now() < e.data_inicio
                             THEN 'espera' 
                             WHEN now() > e.data_termino
                             THEN 'expirada' 
                             WHEN (e.minutos_duracao * 60 < TIMESTAMPDIFF(SECOND, e.data_acesso, now()))
                             THEN 'esgotado' 
                             WHEN e.data_envio is not null
                             THEN 'concluido' 
                             ELSE '' END) AS data_valida
                FROM gestao_vagas a
                INNER JOIN empresa_funcoes b ON b.id = a.id_funcao
                INNER JOIN requisicoes_pessoal c ON c.id = a.id_requisicao_pessoal
                INNER JOIN requisicoes_pessoal_candidatos d ON d.id_requisicao = c.id
                LEFT JOIN requisicoes_pessoal_testes e ON e.id_candidato = d.id
                LEFT JOIN recrutamento_modelos f ON f.id = e.id_modelo
                WHERE d.id_usuario = '{$this->session->userdata('id')}'";

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            switch ($row->data_valida) {
                case 'ok':
                    $btnTeste = '<button class="btn btn-sm btn-success" title="Iniciar teste" onclick="verificarTeste(\'' . $row->id . '\')">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Realizar teste</button>';
                    break;
                case 'executando':
                    $btnTeste = '<button class="btn btn-sm btn-success" title="Iniciar teste" onclick="verificarTeste(\'' . $row->id . '\')">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Finalizado</button>';
                    break;
                case 'espera':
                    $btnTeste = '<a class="btn btn-sm btn-warning disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Data agendada&nbsp;</a>';
                    break;
                case 'expirada':
                    $btnTeste = '<a class="btn btn-sm btn-danger disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Data expirada&nbsp;</a>';
                    break;
                case 'esgotado':
                    $btnTeste = '<a class="btn btn-sm btn-danger disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Tempo esgotaddo&nbsp;</a>';
                    break;
                case 'concluido':
                    $btnTeste = '<a class="btn btn-sm btn-success disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Teste concluído&nbsp;</a>';
                    break;
                default:
                    $btnTeste = '<a class="btn btn-sm btn-success disabled">&nbsp;<i class="glyphicon glyphicon-pencil"></i> Iniciar</a>';
            }
            if ($row->id_candidatura) {
                $btn = '<button class="btn btn-sm btn-info" title="Detalhes da vaga" onclick="visualizarVaga(\'' . $row->codigo . '\')">+ Detalhes</button>
                        <button class="btn btn-sm btn-warning" title="Descandidatar" onclick="descandidatar(\'' . $row->id_candidatura . '\')">Descandidatar-se</button>';
            } else {
                $btn = '<button class="btn btn-sm btn-info" title="Detalhes da vaga" onclick="visualizarVaga(\'' . $row->codigo . '\')">+ Detalhes</button>
                        <button class="btn btn-sm btn-warning" disabled title="Descandidatar">Descandidatar-se</button>';
            }

            $data[] = [
                $btn,
                $row->id_requisicao_pessoal,
                $row->data_inicio_de,
                $row->funcao,
                $row->nome,
                $btnTeste,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function candidatar()
    {
        $vaga = $this->db
            ->select('id_requisicao_pessoal')
            ->where('codigo', $this->input->post('codigo_vaga'))
            ->get('gestao_vagas')
            ->row();

        $data = [
            'id_requisicao' => $vaga->id_requisicao_pessoal,
            'id_usuario' => $this->session->userdata('id'),
            'status' => 'E',
        ];

        $status = $this->db->insert('requisicoes_pessoal_candidatos', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function descandidatar()
    {
        $id = $this->input->post('id_candidatura');

        $status = $this->db->delete('requisicoes_pessoal_candidatos', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function editar_perfil()
    {
        $fields = $this->db
            ->get('candidatos')
            ->list_fields();

        $data = array_combine($fields, array_pad([], count($fields), ''));
        $data['id_empresa'] = $this->session->userdata('empresa');

        $data['estado'] = ESTADO_DEFAULT;
        $data['cidade'] = CIDADE_DEFAULT;
        $data['escolaridade'] = 4; # Ensino médio completo
        $data['deficiencia'] = 0; # Nenhuma

        $data['estados'] = ['' => 'selecione ...'];
        $data['cidades'] = ['' => 'selecione ...'];
        $data['escolaridades'] = ['' => 'selecione ...'];
        $data['deficiencias'] = ['' => 'selecione ...'];

        $data['sexos'] = [
            '' => 'selecione...',
            'M' => 'Masculino',
            'F' => 'Feminino',
        ];

        $data['estados_civis'] = [
            '' => 'selecione...',
            '1' => 'Solteiro(a)',
            '2' => 'Casado(a)',
            '3' => 'Desquitado(a)',
            '4' => 'Divorciado(a)',
            '5' => 'Viúvo(a)',
            '6' => 'Outro',
        ];

        $estados = $this->db
            ->order_by('uf', 'asc')
            ->get('estados')
            ->result();

        foreach ($estados as $estado) {
            $data['estados'][$estado->cod_uf] = $estado->uf;
        }

        $cidades = $this->db
            ->get_where('municipios', ['cod_uf' => $data['estado']])
            ->result();

        foreach ($cidades as $cidade) {
            $data['cidades'][$cidade->cod_mun] = $cidade->municipio;
        }

        $escolaridade = $this->db
            ->get('escolaridades')
            ->result();

        foreach ($escolaridade as $nivel) {
            $data['escolaridades'][$nivel->id] = $nivel->nome;
        }

        $deficiencias = $this->db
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

        $data['candidato'] = $this->db
            ->select(["a.*, DATE_FORMAT(a.data_nascimento, '%d/%m/%Y') AS data_nascimento_de"], false)
            ->get_where('candidatos a', ['a.id' => $this->session->userdata('id')])
            ->row();

        $formacoes = $this->db
            ->select('a.*, b.nome AS escolaridade', false)
            ->join('escolaridades b', 'b.id = a.id_escolaridade')
            ->where('a.id_candidato', $this->uri->rsegment(3))
            ->order_by('a.id_escolaridade', 'asc')
            ->order_by('a.ano_conclusao', 'asc')
            ->get('candidatos_formacoes a')
            ->result();

        $formacaoCampos = (object)array_fill_keys($this->db->get('candidatos_formacoes')->list_fields(), null);
        $data['formacao'] = [];
        for ($i = 0; $i <= 12; $i++) {
            $data['formacao'][$i] = $formacaoCampos;
        }

        $ensinoFundamental = [];
        $ensinoMedio = [];
        $graduacao = [];
        $posGraduacao = [];
        $mestrado = [];
        foreach ($formacoes as $formacao) {
            switch ($formacao->id_escolaridade) {
                case 1:
                case 2:
                    $ensinoFundamental[] = $formacao;
                    break;
                case 3:
                case 4:
                    $ensinoMedio[] = $formacao;
                    break;
                case 5:
                case 6:
                    $graduacao[] = $formacao;
                    break;
                case 7:
                case 8:
                    $posGraduacao[] = $formacao;
                    break;
                default:
                    $mestrado[] = $formacao;
            }
        }
        array_splice($data['formacao'], 0, count($ensinoFundamental), $ensinoFundamental);
        array_splice($data['formacao'], 1, count($ensinoMedio), $ensinoMedio);
        array_splice($data['formacao'], 4, count($graduacao), $graduacao);
        array_splice($data['formacao'], 7, count($posGraduacao), $posGraduacao);
        array_splice($data['formacao'], 10, count($mestrado), $mestrado);

        $expProfissional = $this->db
            ->select('id, instituicao, cargo_entrada, cargo_saida, motivo_saida, realizacoes')
            ->select("DATE_FORMAT(data_entrada, '%d/%m/%Y') AS data_entrada", false)
            ->select("DATE_FORMAT(data_saida, '%d/%m/%Y') AS data_saida", false)
            ->select("FORMAT(salario_entrada, 2, 'de_DE') AS salario_entrada", false)
            ->select("FORMAT(salario_saida, 2, 'de_DE') AS salario_saida", false)
            ->where('id_candidato', $this->uri->rsegment(3))
            ->order_by('data_entrada', 'desc')
            ->order_by('data_saida', 'desc')
            ->limit(7)
            ->get('candidatos_historicos_profissionais')
            ->result();

        $expProfissionalCampos = (object)array_fill_keys($this->db->get('candidatos_historicos_profissionais')->list_fields(), null);
        $data['historicoProfissional'] = [];
        for ($i = 0; $i <= 6; $i++) {
            $data['historicoProfissional'][$i] = $expProfissionalCampos;
        }
        array_splice($data['historicoProfissional'], 0, count($expProfissional), $expProfissional);

        $this->load->view('candidato_perfil', $data);
    }

    //--------------------------------------------------------------------

    public function salvar_dados_cadastrais()
    {
        $data = $this->input->post();

        if (in_array($this->session->userdata('tipo'), ['candidato', 'candidato_externo'])) {
            $data['id'] = $this->session->userdata('id');
        }
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O nome é obrigatório.']));
        }
        if (strlen($data['email']) == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O e-mail é obrigatório.']));
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O e-mail é inválido.']));
        }
        if (strlen($data['senha']) or strlen($data['confirmar_senha'])) {
            if (strlen($data['senha']) == 0) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'A senha é obrigatória.']));
            }
            if (strlen($data['confirmar_senha']) == 0) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'A confirmação de senha é obrigatória.']));
            }
            if ($data['senha'] !== $data['confirmar_senha']) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'A confirmação de senha deve ser igual ao campo senha.']));
            }
        } else {
            unset($data['senha']);
        }

        if (strlen($data['cpf']) > 0) {
            $qtdeCPF = $this->db
                ->where('cpf', $data['cpf'])
                ->where('id !=', $data['id'])
                ->get('candidatos')
                ->num_rows();

            if ($qtdeCPF) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Esse CPF já esá em uso.']));
            }
        } else {
            unset($data['cpf']);
        }
        if (strlen($data['data_nascimento']) > 0) {
            $data['data_nascimento'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_nascimento'])));
        }

        $this->db->trans_begin();

        $this->load->library('Auth');

        $id = $this->session->userdata('id');

        $data['id_empresa'] = $this->session->userdata('empresa');
        if (isset($data['senha'])) {
            $data['senha'] = $this->auth->encryptPassword($data['senha']);
        }
        $data['data_edicao'] = date('Y-m-d H:i:s');
        if (strlen($data['data_nascimento'])) {
            $data['data_nascimento'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_nascimento'])));
        }
        unset($data['confirmar_senha']);

        $row = $this->db
            ->get_where('candidatos', ['id' => $id])
            ->row();

        $fotoAtual = $row ? utf8_decode($row->foto) : '';

        if (!isset($_FILES['foto'])) {
            $data['foto'] = 'avatar.jpg';
        }

        $this->db->update('recrutamento_usuarios', $data, ['id' => $id]);

        if ($this->db->trans_status()) {
            if (isset($_FILES['foto'])) {
                $config = [
                    'upload_path' => './imagens/usuarios/',
                    'allowed_types' => 'gif|jpg|png',
                    'file_name' => utf8_decode($_FILES['foto']['name']),
                ];

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto') == false) {
                    $this->db->trans_rollback();
                    exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
                }

                $foto = $this->upload->data();
                if ($fotoAtual != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $fotoAtual) && $fotoAtual != $foto['file_name']) {
                    @unlink('./imagens/usuarios/' . $fotoAtual);
                }

                $this->db
                    ->set('foto', utf8_encode($foto['file_name']))
                    ->where('id', $id)
                    ->update('recrutamento_usuarios');
            }
        }

        if ($this->db->trans_status() == false) {
            $this->db->trans_rollback();
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro de candidato, tente novamente. Se o erro persistir entre em contato com o administrador.']));
        }

        $this->db->trans_commit();

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de candidato efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url(lcfirst(get_class($this)))]);
    }

    //--------------------------------------------------------------------

    public function salvar_formacoes()
    {
        $posts = $this->input->post();
        unset($posts['escolaridade']);

        $rows = [];
        foreach ($posts as $key => $post) {
            $idEscolaridade = substr(strrchr($key, '_'), 1);
            $campo = preg_replace('/_\d/', '', $key);
            foreach ($post as $key2 => $value) {
                $rows[$idEscolaridade . '.' . $key2][$campo] = $campo == 'id_escolaridade' ? $idEscolaridade : $value;
            }
        }

        $arrData = [];
        foreach ($rows as $row) {
            $arrData[] = $row;
        }

        $idUsuario = $this->session->userdata('id');
        $escolaridade = $this->input->post('escolaridade');
        unset($rows['id_usuario'], $rows['escolaridade']);

        $arrId = array_filter(array_column($arrData, 'id'));

        $this->db->trans_start();

        $this->db
            ->set('escolaridade', $escolaridade)
            ->where('id', $idUsuario)
            ->update('recrutamento_usuarios');

        if ($arrId) {
            $this->db
                ->where('id_usuario', $idUsuario)
                ->where_not_in('id', $arrId)
                ->delete('recrutamento_formacoes_academicas');
        }

        $statusNiveis = [
            ['0', '14', '15', '12', '16', '17', '18',],
            ['0', '1', '3', '11', '5', '7', '9',],
            ['0', '2', '4', '13', '6', '8', '10',],
        ];

        foreach ($arrData as $data) {
            if (strlen($data['instituicao']) == 0) {
                continue;
            }

            $data['id_escolaridade'] = $statusNiveis[$data['status']][$data['id_escolaridade']] ?? null;

            $data['id_usuario'] = $idUsuario;
            $data['id_escolaridade'] = $escolaridade;
            if (!(isset($data['curso']) and strlen($data['curso']) > 0)) {
                $data['curso'] = null;
            }
            if (!empty($data['tipo']) == false) {
                $data['tipo'] = null;
            }
            if (strlen($data['ano_conclusao']) == 0) {
                $data['ano_conclusao'] = null;
            }
            if ($data['id']) {
                $this->db->update('recrutamento_formacoes_academicas', $data, ['id' => $data['id']]);
            } else {
                $this->db->insert('recrutamento_formacoes_academicas', $data);
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao cadastrar formações do candidato, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de formação do candidato efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url(lcfirst(get_class($this)))]);
    }

    //--------------------------------------------------------------------

    public function salvar_historico_profissional()
    {
        $rows = $this->input->post();
        $idUsuario = $this->session->userdata('id');
        unset($rows['id_usuario']);

        $arrId = array_filter($rows['id']);

        $this->db->trans_start();

        if ($arrId) {
            $this->db
                ->where('id_usuario', $idUsuario)
                ->where_not_in('id', $arrId)
                ->delete('recrutamento_experiencias_profissionais');
        }

        $arrData = [];
        foreach ($rows as $column => $values) {
            foreach ($values as $row => $value) {
                $arrData[$row][$column] = $value;
            }
        }

        foreach ($arrData as $data) {
            if (strlen($data['instituicao']) == 0) {
                continue;
            }
            if (empty($data['data_entrada'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'A data de entrada é obrigatória', 'redireciona' => 0, 'pagina' => '']));
            }
            if (empty($data['cargo_entrada'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O cargo de entrada é obrigatório', 'redireciona' => 0, 'pagina' => '']));
            }
            if (empty($data['salario_entrada'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O salário de entrada é obrigatório', 'redireciona' => 0, 'pagina' => '']));
            }

            $data['id_usuario'] = $idUsuario;
            $data['data_entrada'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_entrada'])));
            if ($data['data_saida']) {
                $data['data_saida'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_saida'])));
            } else {
                $data['data_saida'] = null;
            }
            $data['salario_entrada'] = str_replace(['.', ','], ['', '.'], $data['salario_entrada']);
            if ($data['salario_saida']) {
                $data['salario_saida'] = str_replace(['.', ','], ['', '.'], $data['salario_saida']);
            } else {
                $data['salario_saida'] = null;
            }
            if ($data['id']) {
                $this->db->update('recrutamento_experiencias_profissionais', $data, ['id' => $data['id']]);
            } else {
                $this->db->insert('recrutamento_experiencias_profissionais', $data);
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao cadastrar histórico profissional do candidato, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de formação do candidato efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url(lcfirst(get_class($this)))]);
    }

    //--------------------------------------------------------------------

    public function salvar_objetivos_profissionais()
    {
        $data = $this->input->post();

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

        if (strlen($data['pretensao_salarial']) > 0) {
            $data['pretensao_salarial'] = str_replace(['.', ','], ['', '.'], $data['pretensao_salarial']);
        } else {
            $data['pretensao_salarial'] = null;
        }

        $objetivosExistente = $this->db
            ->where('id', $data['id'])
            ->get('recrutamento_objetivos_profissionais')
            ->row_array();

        if (!empty($objetivosExistente)) {
            $this->db->update('recrutamento_objetivos_profissionais', $data, ['id' => $objetivosExistente['id']]);
        } else {
            $data['id_usuario'] = $this->session->userdata('id');
            $this->db->insert('recrutamento_objetivos_profissionais', $data);
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function editar_documento()
    {
        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->get('recrutamento_documentacoes')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Erro ao recuperar o documnto']));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_documento()
    {
        $data = $this->input->post();

        $documentacao = $this->db
            ->where('id', $data['id'])
            ->get('recrutamento_documentacoes')
            ->row();

        $this->db->trans_begin();

        if ($data['id']) {
            $this->db->update('recrutamento_documentacoes', $data, ['id' => $data['id']]);
        } else {
            $this->db->insert('recrutamento_documentacoes', $data);
            $data['id'] = $this->db->insert_id();
        }

        if ($this->db->trans_status() == false) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => 'Não foi possível salvar o documento']));
        }

        $status = true;
        if (!empty($_FILES['arquivo']['tmp_name'])) {
//            var_dump($_FILES);exit;

            $config = [
                'upload_path' => './arquivos/curriculos/',
                'allowed_types' => 'pdf',
                'file_name' => slug($_FILES['arquivo']['name']),
            ];

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('arquivo') == false) {
                $this->db->trans_rollback();
                exit(json_encode(['erro' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }

            if (!empty($documentacao->arquivo)) {
                $status = @unlink('./arquivos/curriculos/' . $documentacao->arquivo);
            }

            $data['arquivo'] = $this->upload->data('file_name');
            $this->db->update('recrutamento_documentacoes', $data, ['id' => $data['id']]);
        }

        if ($status == false or $this->db->trans_status() == false) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => 'Não foi possível salvar o arquivo']));
        }

        $this->db->trans_commit();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_documento()
    {
        $id = $this->input->post('id');

        $documentacao = $this->db
            ->select('arquivo')
            ->where('id', $id)
            ->get('recrutamento_documentacoes')
            ->row();

        if (empty($documentacao)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Documento não encontrado.', 'redireciona' => 0, 'pagina' => '']));
        }

        $status = true;
        $this->db->trans_begin();

        if ($documentacao->arquivo) {
            $status = @unlink('./arquivos/curriculos/' . $documentacao->arquivo);
        }

        $this->db->delete('recrutamento_documentacoes', ['id' => $id]);

        if ($status == false or $this->db->trans_status() == false) {
            $this->db->trans_rollback();
            exit(json_encode(['retorno' => 0, 'aviso' => 'Não foi possível excluir o arquivo.', 'redireciona' => 0, 'pagina' => '']));
        }

        $this->db->trans_commit();

        echo json_encode(['retorno' => 1, 'aviso' => 'Exclusão de currículo efetuada com sucesso', 'redireciona' => 1, 'pagina' => site_url(lcfirst(get_class($this)))]);
    }

    public function excluir()
    {
        $candidato = $this->db->get_where('recrutamento_usuarios', ['id' => $this->session->userdata('id')])->row();
        $documentos = $this->db->get_where('recrutamento_documentacoes', ['id_usuario' => $this->session->userdata('id')])->result();
        $this->load->library('Auth');
        $this->db->trans_begin();
        $this->db->delete('recrutamento_usuarios', ['id' => $this->session->userdata('id')]);
        $this->db->trans_complete();
        $status = $this->db->trans_status();
        if ($status and strlen($candidato->foto) > 0) {
            $status = file_exists('./imagens/usuarios/' . $candidato->foto);
        }
        if ($status and strlen($candidato->arquivo_curriculo) > 0) {
            $status = file_exists('./imagens/usuarios/' . $candidato->arquivo_curriculo);
        }
        if ($status and strlen($candidato->arquivo_laudo_medico) > 0) {
            $status = file_exists('./imagens/usuarios/' . $candidato->arquivo_laudo_medico);
        }
        foreach ($documentos as $documento) {
            if ($status === false) {
                break;
            }
            if (strlen($documento->arquivo) > 0) {
                $status = file_exists('./arquivos/curriculos/' . $documento->arquivo);
            }
        }
        if ($status) {
            @unlink('./imagens/usuarios/' . $candidato->foto);
            @unlink('./imagens/usuarios/' . $candidato->arquivo_curriculo);
            @unlink('./imagens/usuarios/' . $candidato->arquivo_laudo_medico);
            foreach ($documentos as $documento) {
                @unlink('./arquivos/curriculos/' . $documento->arquivo);
            }
            $this->db->trans_commit();
            $this->auth->logout();
        } else {
            $this->db->trans_rollback();
            redirect(site_url('candidato/cadastro'));
        }
    }
}
