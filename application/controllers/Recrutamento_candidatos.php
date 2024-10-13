<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_candidatos extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $paginas = [
            'perfil',
            'meu_perfil',
            'consultar_cep',
            'ajax_cidades',
            'ajax_update_perfil',
            'ajax_update_formacao',
            'ajax_update_historico',
            'ajax_update_curriculo',
            'ajax_update_objetivos',
            'ajax_delete_formacao',
            'ajax_delete_historico_profissional',
        ];

        $this->tipo_usuario = ['empresa', 'selecionador'];
        if (in_array($this->uri->rsegment(2), $paginas)) {
            $this->tipo_usuario[] = 'candidato';
        }

        if ($this->tipo_usuario && !in_array($this->session->userdata('tipo'), $this->tipo_usuario)) {
            show_error('Acesso não autorizado ' . $this->session->userdata('tipo') . '-' . implode(',', $this->tipo_usuario), 403, 'Erro 403');
        }
    }

    //--------------------------------------------------------------------

    public function index()
    {
        $empresa = $this->session->userdata('empresa');
        $data = $this->ajustarFiltros();
        $data['id_empresa'] = $empresa;

        $data['mensagem_notificacao'] = 'Prezado(a) candidato

        Você se inscreveu como candidato a uma vaga de emprego em nosso site (www.angel-sp.org.br). Visto que já se passaram mais de dois anos desde sua inscrição solicitamos que você atualize seus dados cadastrais em nosso site bem como renove o termo de consentimento de uso de seus dados para que continuemos a buscar oportunidades de emprego para você.

        A Lei Geral de Proteção de Dados (LGPD) solicita que os titulares (donos) de dados pessoais renovem periodicamente o seu consentimento para que as empresas possam continuar a usar seus dados pessoais (Nome, endereço, RG, CPF...) para determinados fins.

        Neste sentido solicitamos que acessem nosso site (www.rhsuite.com.br/angel/angel) e renovem o seu consentimento bem como atualizem seus dados cadastrais.

        A não renovação do termo de seu consentimento de uso de dados implicará na exclusão de seu cadastro de nosso banco de candidatos.
        
        Atenciosamente
        
        Recursos Humanos
        ANGEL';

        $this->load->view('recrutamento_candidatos', $data);
    }

    //--------------------------------------------------------------------

    public function novo()
    {
        $fields = $this->db->get('recrutamento_usuarios')->list_fields();

        $data = array_combine($fields, array_pad([], count($fields), ''));
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['titulo'] = 'Cadastro de novo candidato';
        $data['url'] = 'recrutamento_candidatos/ajax_add_perfil';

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
            ->order_by('tipo', 'asc')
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

        $this->load->view('recrutamento_perfil_novo', $data);
    }

    //--------------------------------------------------------------------

    public function meu_perfil()
    {
        $this->perfil($this->session->userdata('id'));
    }

    //--------------------------------------------------------------------

    public function perfil($id)
    {
        $data = $this->db
            ->where('id', $id)
            ->get('recrutamento_usuarios')
            ->row_array();

        $data['candidato'] = $this->db
            ->select(["a.*, DATE_FORMAT(a.data_nascimento, '%d/%m/%Y') AS data_nascimento_de"], false)
            ->where('a.id', $this->session->userdata('id'))
            ->get('recrutamento_usuarios a')
            ->row();

        if (empty($data['candidato'])) {
            redirect(site_url('login'));
        }

        if ($this->session->userdata('tipo') !== 'candidato') {
            $data['titulo'] = 'Cadastro de ' . $data['nome'];
        } else {
            $data['titulo'] = 'Meu perfil';
        }
        $data['data_nascimento'] = dateFormat($data['data_nascimento']);
        $data['rg_data_emissao'] = dateFormat($data['rg_data_emissao']);
        $data['data_inscricao'] = datetimeFormat($data['data_inscricao'], true);
        $data['data_edicao'] = datetimeFormat($data['data_edicao'], true);

        $this->load->model('recrutamento_usuario_model', 'RecrutamentoUsuarioModel');

        $data['sexos'] = ['' => 'selecione...'] + $this->RecrutamentoUsuarioModel::SEXOS;
        $data['estados_civis'] = ['' => 'selecione...'] + $this->RecrutamentoUsuarioModel::ESTADOS_CIVIS;

        $data['previous_url'] = $this->uri->uri_string();
        $data['url'] = 'recrutamento_candidatos/ajax_update_perfil';
        unset($data['senha']);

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

        $cidades = $this->db
            ->where('cod_uf', $data['estado'])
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
            ->order_by('tipo', 'asc')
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

        $formacoes = $this->db
            ->select('a.*, b.nome AS escolaridade', false)
            ->join('escolaridades b', 'b.id = a.id_escolaridade')
            ->where('a.id_usuario', $id)
            ->order_by('a.id_escolaridade', 'asc')
            ->order_by('a.ano_conclusao', 'asc')
            ->get('recrutamento_formacoes_academicas a')
            ->result();

        $formacaoCampos = (object)array_fill_keys($this->db->get('recrutamento_formacoes_academicas')->list_fields(), null);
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
                case 3:
                    $ensinoFundamental[] = $formacao;
                    break;
                case 4:
                case 5:
                case 6:
                case 7:
                case 8:
                case 9:
                    $ensinoMedio[] = $formacao;
                    break;
                case 10:
                case 11:
                case 12:
                    $graduacao[] = $formacao;
                    break;
                case 13:
                case 14:
                case 15:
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
            ->where('id_usuario', $id)
            ->order_by('data_entrada', 'desc')
            ->order_by('data_saida', 'desc')
            ->limit(7)
            ->get('recrutamento_experiencias_profissionais')
            ->result();

        $expProfissionalCampos = (object)array_fill_keys($this->db->get('recrutamento_experiencias_profissionais')->list_fields(), null);
        $data['historicoProfissional'] = [];
        for ($i = 0; $i <= 6; $i++) {
            $data['historicoProfissional'][$i] = $expProfissionalCampos;
        }
        array_splice($data['historicoProfissional'], 0, count($expProfissional), $expProfissional);

        $data['historicosProfissionais'] = $this->db
            ->select('id, instituicao, cargo_entrada, cargo_saida, motivo_saida, realizacoes')
            ->select("DATE_FORMAT(data_entrada, '%d/%m/%Y') AS data_entrada", false)
            ->select("DATE_FORMAT(data_saida, '%d/%m/%Y') AS data_saida", false)
            ->select("FORMAT(salario_entrada, 2, 'de_DE') AS salario_entrada", false)
            ->select("FORMAT(salario_saida, 2, 'de_DE') AS salario_saida", false)
            ->where('id_usuario', $id)
            ->order_by('data_entrada', 'desc')
            ->order_by('data_saida', 'desc')
            ->get('recrutamento_experiencias_profissionais')
            ->result();

        $objetivosProfissionais = $this->db
            ->where('id_usuario', $id)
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
            ->where('id_usuario', $id)
            ->get('recrutamento_documentacoes')
            ->result();

        $this->load->view('recrutamento_perfil', $data);
    }

    //--------------------------------------------------------------------

    private function ajustarFiltros(array $campos = []): array
    {
        $empresa = $this->session->userdata('empresa');
        $data = [
            'estado' => ['' => '--'],
            'cidade' => [],
            'bairro' => [],
            'deficiencia' => [],
            'escolaridade' => [],
        ];

        $estados = $this->db
            ->select('a.cod_uf, a.uf')
            ->join('recrutamento_usuarios b', 'b.estado = a.cod_uf')
            ->where('b.id_empresa', $empresa)
            ->get('estados a')
            ->result();

        foreach ($estados as $estado) {
            $data['estado'][$estado->cod_uf] = $estado->uf;
        }

        $qb = $this->db
            ->select('a.cod_mun, a.municipio')
            ->join('recrutamento_usuarios b', 'b.cidade = a.cod_mun')
            ->where('b.id_empresa', $empresa);
        if (!empty($campos['estado'])) {
            $qb->where('b.estado', $campos['estado']);
        }
        $cidades = $qb
            ->get('municipios a')
            ->result();

        foreach ($cidades as $cidade) {
            $data['cidade'][$cidade->cod_mun] = $cidade->municipio;
        }

        $qb = $this->db
            ->distinct('bairro')
            ->where('id_empresa', $empresa)
            ->where('CHAR_LENGTH(bairro) >', 0);
        if (!empty($campos['estado'])) {
            $qb->where('estado', $campos['estado']);
        }
        if (!empty($campos['cidade'])) {
            $qb->where_in('cidade', $campos['cidade']);
        }
        $bairros = $qb
            ->get('recrutamento_usuarios')
            ->result();

        foreach ($bairros as $bairro) {
            $data['bairro'][$bairro->bairro] = $bairro->bairro;
        }

        $qb = $this->db
            ->select('a.id, a.tipo')
            ->join('recrutamento_usuarios b', 'b.deficiencia = a.id')
            ->where('b.id_empresa', $empresa);
        if (!empty($campos['estado'])) {
            $qb->where('estado', $campos['estado']);
        }
        if (!empty($campos['cidade'])) {
            $qb->where_in('cidade', $campos['cidade']);
        }
        if (!empty($campos['bairro'])) {
            $qb->where_in('bairro', $campos['bairro']);
        }
        $deficiencias = $qb
            ->order_by('IF(a.id = 0, a.id, a.tipo) ASC')
            ->get('deficiencias a')
            ->result();

        foreach ($deficiencias as $deficiencia) {
            $data['deficiencia'][$deficiencia->id] = $deficiencia->tipo;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('recrutamento_usuarios b', 'b.escolaridade = a.id')
            ->where('b.id_empresa', $empresa);
        if (!empty($campos['estado'])) {
            $qb->where('estado', $campos['estado']);
        }
        if (!empty($campos['cidade'])) {
            $qb->where_in('cidade', $campos['cidade']);
        }
        if (!empty($campos['bairro'])) {
            $qb->where_in('bairro', $campos['bairro']);
        }
        $escolaridade = $qb
            ->get('escolaridades a')
            ->result();

        foreach ($escolaridade as $nivel) {
            $data['escolaridade'][$nivel->id] = $nivel->nome;
        }

        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        if (empty($id)) {
            $id = $this->session->userdata('empresa');
        }
        $post = $this->input->post();

        $qb = $this->db
            ->select('a.data_inscricao, a.nome, a.consentimento, a.cidade AS cod_municipal, a.bairro, a.id')
            ->select('a.profissao_cargo_funcao_1, a.profissao_cargo_funcao_2')
            ->select('a.estado, d.municipio AS cidade, e.tipo AS deficiencia, f.nome AS escolaridade, a.email', false)
            ->join('recrutamento_candidatos b', 'b.id_usuario = a.id', 'left')
            ->join('recrutamento_experiencias_profissionais b2', 'b2.id_usuario = a.id', 'left')
            ->join('recrutamento_testes c', 'c.id_candidato = b.id', 'left')
            ->join('municipios d', 'd.cod_mun = a.cidade', 'left')
            ->join('deficiencias e', 'e.id = a.deficiencia', 'left')
            ->join('escolaridades f', 'f.id = a.escolaridade', 'left')
            ->where('a.id_empresa', $id);
        if ($post['estado']) {
            $qb->where('a.estado', $post['estado']);
        }
        if (!empty($post['cidade'])) {
            $qb->where_in('a.cidade', $post['cidade']);
        }
        if (!empty($post['bairro'])) {
            $qb->where_in('a.bairro', $post['bairro']);
        }
        if (!empty($post['deficiencia'])) {
            $qb->where_in('a.deficiencia', $post['deficiencia']);
        }
        if (!empty($post['escolaridade'])) {
            $qb->where_in('a.escolaridade', $post['escolaridade']);
        }
        if ($post['sexo']) {
            $qb->where('a.sexo', $post['sexo']);
        }
        if ($post['idade_minima']) {
            $qb->where("a.data_nascimento <= SUBDATE(NOW(), INTERVAL {$post['idade_minima']} YEAR)");
        }
        if ($post['idade_maxima']) {
            $qb->where("a.data_nascimento >= SUBDATE(NOW(), INTERVAL {$post['idade_maxima']} YEAR)");
        }
        $query = $qb
            ->group_by('a.id')
            ->get_compiled_select('recrutamento_usuarios a');

        $config = [
            'search' => ['nome', 'bairro', 'cidade', 'email', 'profissao_cargo_funcao_1', 'profissao_cargo_funcao_2'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->query($query);

        $filtros = $this->ajustarFiltros($post);

        $campos = [
            'estado' => form_dropdown('estado', $filtros['estado'], $post['estado'], 'id="estado" class="form-control filtro input-sm"'),
            'cidade' => form_multiselect('cidade', $filtros['cidade'], $post['cidade'] ?? [], 'id="cidade" class="form-control filtro input-sm"'),
            'bairro' => form_multiselect('bairro', $filtros['bairro'], $post['bairro'] ?? [], 'id="bairro" class="form-control filtro input-sm"'),
            'deficiencia' => form_multiselect('deficiencia', $filtros['deficiencia'], $post['deficiencia'] ?? [], 'id="deficiencia" class="form-control filtro input-sm"'),
            'escolaridade' => form_multiselect('escolaridade', $filtros['escolaridade'], $post['escolaridade'] ?? [], 'id="escolaridade" class="form-control filtro input-sm"'),
        ];

        $output->filtros = $campos;

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                datetimeFormat($row->data_inscricao),
                $row->nome,
                intval($row->consentimento),
                $row->deficiencia,
                $row->escolaridade,
                '<a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_candidatos/perfil/' . $row->id) . '" title="Editar cadastro sumário"><i class="glyphicon glyphicon-pencil"></i></a>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteCandidato(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="visualizarProcessos(\'' . $row->id . '\')" title="Visualizar histórico de processos"><i class="glyphicon glyphicon-list-alt"></i> Histórico</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_processos()
    {
        $query = $this->db
            ->select('a.id_requisicao, a.desempenho_perfil, a.observacoes')
            ->select(['IFNULL(c.nome, b.cargo_externo) AS cargo'], false)
            ->select(['IFNULL(d.nome, b.funcao_externa) AS funcao'], false)
            ->select("(CASE a.status WHEN 'A' THEN 'Agendado' WHEN 'P' THEN 'Em processo' WHEN 'F' THEN 'Fora do perfil' WHEN 'N' THEN 'Não atende ou recado' WHEN 'R' THEN 'Não responde a mensagem' WHEN 'S' THEN 'Sem interesse' WHEN 'I' THEN 'Telefone errado ou inexistente' END) AS status", false)
            ->select('(CASE WHEN id_usuario IS NOT NULL THEN g.tipo WHEN id_usuario_banco IS NOT NULL THEN f.deficiencia END) AS deficiencia', false)
            ->select('a.data_selecao, a.resultado_selecao')
            ->select('a.data_requisitante, a.resultado_requisitante')
            ->select('a.antecedentes_criminais, a.restricoes_financeiras')
            ->select('a.data_exame_admissional, a.resultado_exame_admissional, a.data_admissao')
            ->select(["DATE_FORMAT(a.data_selecao, '%d/%m/%Y') AS data_selecao_de"], false)
            ->select(["DATE_FORMAT(a.data_requisitante, '%d/%m/%Y') AS data_requisitante_de"], false)
            ->select(["DATE_FORMAT(a.data_exame_admissional, '%d/%m/%Y') AS data_exame_admissional_de"], false)
            ->select(["DATE_FORMAT(a.data_admissao, '%d/%m/%Y') AS data_admissao_de"], false)
            ->join('requisicoes_pessoal b', 'b.id = a.id_requisicao')
            ->join('empresa_cargos c', 'c.id = b.id_cargo', 'left')
            ->join('empresa_funcoes d', 'd.id = b.id_funcao', 'left')
            ->join('recrutamento_usuarios e', 'e.id = a.id_usuario', 'left')
            ->join('recrutamento_google f', 'f.id = a.id_usuario_banco', 'left')
            ->join('deficiencias g', 'g.id = e.deficiencia', 'left')
            ->where('a.id_usuario', $this->input->post('id_candidato'))
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.id')
            ->get('requisicoes_pessoal_candidatos a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $resutadoSelecao = [
            'A' => 'Selecionado',
            'D' => 'Desistiu',
            'N' => 'Não compareceu',
            'X' => 'Aprovado',
            'R' => 'Reprovado',
            'S' => 'Stand by',
        ];
        $resultadoRequisitante = [
            'A' => 'Selecionado',
            'C' => 'Aprovado',
            'D' => 'Desistiu',
            'N' => 'Não compareceu',
            'X' => 'Aprovado',
            'R' => 'Reprovado',
            'S' => 'Stand by',
        ];
        $antecedentesCriminais = ['1' => 'Antecedentes', '0' => 'Nada consta'];
        $restricoesFinanceiras = ['1' => 'Com restrições', '0' => 'Sem restrições'];
        $resultadoExameAdmissional = ['1' => 'Apto', '0' => 'Não apto'];

        $data = [];
        foreach ($output->data as $row) {
            switch ($row->desempenho_perfil) {
                case 'A':
                    $desempenhoPerfil = '<i class="fa fa-smile-o text-success" style="font-size: 25px;"></i>';
                    break;
                case 'M':
                    $desempenhoPerfil = '<i class="fa fa-meh-o text-warning" style="font-size: 25px;"></i>';
                    break;
                case 'B':
                    $desempenhoPerfil = '<i class="fa fa-frown-o text-danger" style="font-size: 25px;"></i>';
                    break;
                default:
                    $desempenhoPerfil = '';
            }

            $data[] = [
                $row->id_requisicao,
                $desempenhoPerfil,
                $row->observacoes,
                $row->cargo,
                $row->funcao,
                $row->status,
                $row->deficiencia,
                $row->data_selecao_de,
                $resutadoSelecao[$row->resultado_selecao] ?? '',
                $row->data_requisitante_de,
                $resultadoRequisitante[$row->resultado_requisitante] ?? '',
                $antecedentesCriminais[$row->antecedentes_criminais] ?? '',
                $restricoesFinanceiras[$row->restricoes_financeiras] ?? '',
                $row->data_exame_admissional_de,
                $resultadoExameAdmissional[$row->resultado_exame_admissional] ?? '',
                $row->data_admissao_de,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db
            ->get_where('recrutamento', ['id' => $id])
            ->row();

        $data->data_inicio = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_inicio)));
        $data->data_termino = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_termino)));

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));

        $status = $this->db->insert('recrutamento', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_perfil()
    {
        $data = $this->input->post();

        $campos = [
            'nome' => 'Nome candidato',
            'telefone' => 'Telefone',
            'email' => 'E-mail',
            'senha' => 'Senha',
            'confirmarsenha' => 'Confirmar senha',
        ];

        foreach ($campos as $campo => $label) {
            if (empty($data[$campo])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "' . $label . '" não pode ficar em branco']));
            }
        }

        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['token'] = uniqid();
        $data['data_inscricao'] = date('Y-m-d H:i:s');

        if (isset($data['cpf']) and strlen($data['cpf']) > 0) {
            $verificaCpf = $this->db
                ->get_where('recrutamento_usuarios', ['cpf' => $data['cpf']])
                ->num_rows();

            if ($verificaCpf > 0) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Esse CPF já está em uso']));
            }
        } else {
            unset($data['cpf']);
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Endereço de e-mail inválido']));
        }

        $verificaEmail = $this->db
            ->get_where('recrutamento_usuarios', ['email' => $data['email']])
            ->num_rows();

        if ($verificaEmail > 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse endereço de e-mail já está em uso']));
        }

        if ($data['senha'] != $data['confirmarsenha']) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Senha" não confere com o "Confirmar Senha"']));
        }
        unset($data['confirmarsenha']);

        $this->load->library('Auth');
        $data['senha'] = $this->auth->encryptPassword($data['senha']);
        $data['foto'] = 'avatar.jpg';

        if (!empty($_FILES['foto'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['foto']['name']);

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto')) {
                $foto = $this->upload->data();
                $data['foto'] = utf8_encode($foto['file_name']);
            } else {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }
        }

        if (!$this->db->query($this->db->insert_string('recrutamento_usuarios', $data))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro de candidato, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de candidato efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('recrutamento_candidatos')]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));

        $where = ['id' => $data['id']];
        unset($data['id']);

        $status = $this->db->update('recrutamento', $data, $where);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_perfil()
    {
        $data = $this->input->post();
        $previousUrl = $data['previous_url'];
        unset($data['previous_url']);

        $data['nome'] = trim($data['nome']);
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Nome candidato" não pode ficar em branco']));
        }

        $data['nome_mae'] = trim($data['nome_mae']);
        if (strlen($data['nome_mae']) == 0) {
            $data['nome_mae'] = null;
        }

        $data['nome_pai'] = trim($data['nome_pai']);
        if (strlen($data['nome_pai']) == 0) {
            $data['nome_pai'] = null;
        }

        if (empty($data['telefone'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Telefone" não pode ficar em branco']));
        }

        $data['data_nascimento'] = strToDate($data['data_nascimento']);
        $data['rg_data_emissao'] = strToDate($data['rg_data_emissao']);

        if (strlen($data['email']) > 0) {
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Endereço de e-mail inválido']));
            }

            $verificaEmail = $this->db
                ->where('email', $data['email'])
                ->where('id !=', $data['id'])
                ->get('recrutamento_usuarios')
                ->num_rows();

            if ($verificaEmail > 0) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Esse endereço de e-mail já está em uso']));
            }
        } else {
            $data['email'] = null;
        }

        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['data_inscricao'] = strToDatetime($data['data_inscricao']);
        $data['data_edicao'] = strToDatetime($data['data_edicao']) ?? date('Y-m-d H:i:s');

        if (isset($data['cpf']) and strlen($data['cpf']) > 0) {
            $verificaCpf = $this->db
                ->where('cpf', $data['cpf'])
                ->where('id !=', $data['id'])
                ->get('recrutamento_usuarios')
                ->num_rows();

            if ($verificaCpf > 0) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Esse CPF já esá em uso']));
            }
        } else {
            unset($data['cpf']);
        }

        if (strlen($data['senha']) > 0) {
            if (empty($data['confirmarsenha'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Confirmar Senha" não pode ficar em branco']));
            }
            if ($data['senha'] != $data['confirmarsenha']) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Senha" não confere com o campo "Confirmar Senha"']));
            }

            $this->load->library('Auth');
            $data['senha'] = $this->auth->encryptPassword($data['senha']);
        } else {
            if (strlen($data['confirmarsenha']) > 0) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Confirmar Senha" não confere com o campo "Senha"']));
            }
            unset($data['senha']);
        }

        unset($data['confirmarsenha']);
        $data['foto'] = 'avatar.jpg';

        $row = $this->db
            ->select('foto')
            ->where('id', $data['id'])
            ->get('recrutamento_usuarios')
            ->row();

        $fotoAtual = $row ? utf8_decode($row->foto) : '';

        if (!empty($_FILES['foto'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['foto']['name']);

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto')) {
                $foto = $this->upload->data();
                $data['foto'] = utf8_encode($foto['file_name']);
                if ($fotoAtual != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $fotoAtual) && $fotoAtual != $foto['file_name']) {
                    @unlink('./imagens/usuarios/' . $fotoAtual);
                }
            } else {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }
        } else {
            unset($data['foto']);
        }

        if (strlen($data['profissao_cargo_funcao_1']) == 0) {
            $data['profissao_cargo_funcao_1'] = null;
        }

        if (strlen($data['profissao_cargo_funcao_2']) == 0) {
            $data['profissao_cargo_funcao_2'] = null;
        }

        $id = $data['id'];
        unset($data['id']);

        if (!$this->db->query($this->db->update_string('recrutamento_usuarios', $data, ['id' => $id]))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro de candidato, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de candidato efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url($previousUrl)]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_formacao()
    {
        $rows = $this->input->post();
        $idUsuario = $this->input->post('id_usuario');
        $escolaridade = $this->input->post('escolaridade');
        $previousUrl = $this->input->post('previous_url');
        unset($rows['id_usuario'], $rows['escolaridade'], $rows['previous_url']);

        $arrId = array_filter($rows['id']);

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

        $arrData = [];
        foreach ($rows as $column => $values) {
            foreach ($values as $row => $value) {
                $arrData[$row][$column] = $value;
            }
        }

        $gruposEscolaridade = [
            0 => [0, 1, 2, 3],
            1 => ($arrData[1]['tipo'] ?? null) == 'T' ? [7, 8, 9] : [4, 5, 6],
            2 => ($arrData[2]['tipo'] ?? null) == 'T' ? [7, 8, 9] : [4, 5, 6],
            3 => ($arrData[3]['tipo'] ?? null) == 'T' ? [7, 8, 9] : [4, 5, 6],
            4 => [10, 11, 12],
            5 => [10, 11, 12],
            6 => [10, 11, 12],
            7 => [13, 14, 15],
            8 => [13, 14, 15],
            9 => [13, 14, 15],
            10 => [16, 17, 18],
            11 => [16, 17, 18],
            12 => [16, 17, 18],
        ];
        $niveisDeEscolaridade = [];
        foreach ($gruposEscolaridade as $k => $grupoEscolaridade) {
            if ($escolaridade < min($grupoEscolaridade)) {
                break;
            }
            $niveisDeEscolaridade[$k] = min($escolaridade, max($grupoEscolaridade));
        }

        $idFormacoesAcademicas = [0];
        foreach ($arrData as $k => $data) {
            if (strlen($data['instituicao']) == 0 or !array_key_exists($k, $niveisDeEscolaridade)) {
                continue;
            }

            $data['id_usuario'] = $idUsuario;
            $data['id_escolaridade'] = $niveisDeEscolaridade[$k];
            if (!(isset($data['curso']) and strlen($data['curso']) > 0)) {
                $data['curso'] = null;
            }
            if (!!empty($data['tipo'])) {
                $data['tipo'] = null;
            }
            if (strlen($data['ano_conclusao']) == 0) {
                $data['ano_conclusao'] = null;
            }
            if ($data['id']) {
                $this->db->update('recrutamento_formacoes_academicas', $data, ['id' => $data['id']]);
                $idFormacoesAcademicas[] = $data['id'];
            } else {
                $this->db->insert('recrutamento_formacoes_academicas', $data);
                $idFormacoesAcademicas[] = $this->db->insert_id();
            }
        }

        $this->db
            ->where('id_usuario', $idUsuario)
            ->where_not_in('id', $idFormacoesAcademicas)
            ->delete('recrutamento_formacoes_academicas');

        $this->db->trans_complete();

        if (!$this->db->trans_status()) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao cadastrar formações do candidato, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de formação do candidato efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url($previousUrl)]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_formacao()
    {
        if ($this->db->delete('recrutamento_formacoes_academicas', ['id' => $this->input->post('id')]) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao excluir a formação do candidato, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Exclusão de formação do candidato efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url($this->input->post('previous_url'))]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_historico()
    {
        $rows = $this->input->post();
        $previousUrl = $this->input->post('previous_url');
        $idUsuario = $this->input->post('id_usuario');
        unset($rows['id_usuario'], $rows['previous_url']);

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
            if (strlen($data['cargo_saida']) == 0) {
                $data['cargo_saida'] = null;
            }
            $data['salario_entrada'] = str_replace(['.', ','], ['', '.'], $data['salario_entrada']);
            if ($data['salario_saida']) {
                $data['salario_saida'] = str_replace(['.', ','], ['', '.'], $data['salario_saida']);
            } else {
                $data['salario_saida'] = null;
            }
            if (strlen($data['motivo_saida']) == 0) {
                $data['motivo_saida'] = null;
            }
            if (strlen($data['realizacoes']) == 0) {
                $data['realizacoes'] = null;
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

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de histórico profissional do candidato efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url($previousUrl)]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_objetivos($id)
    {
        $data = $this->input->post();

        if (strlen($data['objetivos']) == 0) {
            exit(json_encode(['aviso' => 'O campo Objetivos é obrigatório', 'redireciona' => 0, 'pagina' => '']));
        } elseif (strlen($data['objetivos']) > 65535) {
            exit(json_encode(['aviso' => 'O campo Objetivos não pode ultrapassar 65535 caracteres', 'redireciona' => 0, 'pagina' => '']));
        }

        if (strlen($data['areas_interesse']) == 0) {
            exit(json_encode(['aviso' => 'O campo Áreas de Interesse é obrigatório', 'redireciona' => 0, 'pagina' => '']));
        } elseif (strlen($data['areas_interesse']) > 65535) {
            exit(json_encode(['aviso' => 'O campo Áreas de Interesse não pode ultrapassar 65535 caracteres', 'redireciona' => 0, 'pagina' => '']));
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
            $data['id_usuario'] = $id;
            $this->db->insert('recrutamento_objetivos_profissionais', $data);
        }

        echo json_encode(['aviso' => 'Objetivos Profissionais salvos com sucesso', 'retorno' => 1, 'redireciona' => 1, 'pagina' => site_url('recrutamento_candidatos/perfil/' . $id)]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_historico_profissional()
    {
        if ($this->db->delete('recrutamento_experiencias_profissionais', ['id' => $this->input->post('id')]) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao excluir o histórico profissional do candidato, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Exclusão de histórico profissional do candidato efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url($this->input->post('previous_url'))]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $status = $this->db->delete('recrutamento_usuarios', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_perfil()
    {
        $this->db->delete('recrutamento_usuarios', ['id' => $this->session->userdata('id')]);
        $this->load->library('Auth');
        $this->auth->logout();
    }

    //--------------------------------------------------------------------

    public function ajax_update_curriculo()
    {
        $id = $this->input->post('id');
        $previousUrl = $this->input->post('previous_url');

        $this->db->trans_begin();

        $row = $this->db
            ->select('arquivo_curriculo')
            ->where('id', $id)
            ->get('recrutamento_usuarios')
            ->row();

        $arquivoCurriculoAtual = $row->arquivo_curriculo;

        if (!empty($_FILES['arquivo_curriculo'])) {
            $config['upload_path'] = './arquivos/curriculos/';
            $config['allowed_types'] = 'pdf';
            $config['file_name'] = utf8_decode($_FILES['arquivo_curriculo']['name']);

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('arquivo_curriculo')) {
                $arquivoCurriculo = $this->upload->data();
                $data['arquivo_curriculo'] = utf8_encode($arquivoCurriculo['file_name']);

                $this->db
                    ->set('arquivo_curriculo', $data['arquivo_curriculo'])
                    ->where('id', $id)
                    ->update('recrutamento_usuarios');

                if (file_exists('./arquivos/curriculos/' . $arquivoCurriculoAtual) && $arquivoCurriculoAtual != $arquivoCurriculo['file_name']) {
                    @unlink('./arquivos/curriculos/' . $arquivoCurriculoAtual);
                }
            } else {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }
        }

        $status = $this->db->trans_status();

        if ($status == false) {
            $this->db->trans_rollback();
            exit(json_encode(['retorno' => 0, 'aviso' => 'Não foi possível importar o arquivo.', 'redireciona' => 0, 'pagina' => '']));
        }

        $this->db->trans_commit();

        echo json_encode(['retorno' => 1, 'aviso' => 'Importação de currículo efetuada com sucesso', 'redireciona' => 1, 'pagina' => site_url($previousUrl)]);
    }

    //--------------------------------------------------------------------

    public function visualizar_perfil()
    {
        $sql = "SELECT a.nome, a.foto,
                       DATE_FORMAT(a.data_nascimento, '%d/%m/%Y') AS data_nascimento,
                       (CASE a.sexo WHEN 'M' THEN 'Masculino' WHEN 'F' THEN 'Feminino' END) AS sexo,
                       (CASE a.sexo 
                             WHEN 'M' THEN (CASE a.estado_civil 
                                                 WHEN 1 THEN 'Solteiro' 
                                                 WHEN 2 THEN 'Casado' 
                                                 WHEN 3 THEN 'Desquitado' 
                                                 WHEN 4 THEN 'Divorciado' 
                                                 WHEN 5 THEN 'Viúvo' 
                                                 WHEN 6 THEN 'Outro' END)
                             WHEN 'F' THEN (CASE a.estado_civil 
                                                 WHEN 1 THEN 'Solteira' 
                                                 WHEN 2 THEN 'Casada' 
                                                 WHEN 3 THEN 'Desquitada' 
                                                 WHEN 4 THEN 'Divorciada' 
                                                 WHEN 5 THEN 'Viúva' 
                                                 WHEN 6 THEN 'Outro' END)
                             END) AS estado_civil,
                       a.telefone, a.email,
                       a.nome_mae, a.nome_pai,
                       (CASE a.status WHEN 'A' THEN 'Ativo' WHEN 'E' THEN 'Excluído' END) AS status,
                       a.cpf, a.rg, a.pis, a.cep, 
                       a.logradouro, a.numero, a.complemento, a.bairro,
                       b.municipio AS cidade,
                       c.estado,
                       d.nome AS escolaridade,
                       e.tipo AS deficiencia,
                       a.fonte_contratacao,
                       a.arquivo_curriculo
                FROM recrutamento_usuarios a
                LEFT JOIN municipios b ON b.cod_mun = a.cidade
                LEFT JOIN estados c ON c.cod_uf = a.estado
                LEFT JOIN escolaridades d ON d.id = a.escolaridade
                LEFT JOIN deficiencias e ON e.id = a.deficiencia
                WHERE a.id = '{$this->uri->rsegment(3)}'";

        $data = $this->db->query($sql)->row_array();

        $formacoes = $this->db
            ->select('a.*, b.nome AS escolaridade', false)
            ->join('escolaridades b', 'b.id = a.id_escolaridade')
            ->where('a.id_usuario', $this->uri->rsegment(3))
            ->order_by('a.id_escolaridade', 'asc')
            ->order_by('a.ano_conclusao', 'asc')
            ->get('recrutamento_formacoes_academicas a')
            ->result();

        $formacaoCampos = (object)array_fill_keys($this->db->get('recrutamento_formacoes_academicas')->list_fields(), null);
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
            ->where('id_usuario', $this->uri->rsegment(3))
            ->order_by('data_entrada', 'desc')
            ->order_by('data_saida', 'desc')
            ->limit(7)
            ->get('recrutamento_experiencias_profissionais')
            ->result();

        $expProfissionalCampos = (object)array_fill_keys($this->db->get('recrutamento_experiencias_profissionais')->list_fields(), null);
        $data['historicoProfissional'] = [];
        for ($i = 0; $i <= 6; $i++) {
            $data['historicoProfissional'][$i] = $expProfissionalCampos;
        }
        array_splice($data['historicoProfissional'], 0, count($expProfissional), $expProfissional);

        $this->load->view('recrutamento_perfil_visualizacao', $data);
    }

    //--------------------------------------------------------------------

    public function visualizar_historico()
    {
        $data = $this->db
            ->select('id AS idCandidato, nome AS nomeCandidato')
            ->where('id', $this->uri->rsegment(3))
            ->get('recrutamento_usuarios')
            ->row();

        $this->load->view('recrutamento_historico_visualizacao', $data);
    }

    //--------------------------------------------------------------------

    public function notificarAtualizacaoDados()
    {
        $mensagem = $this->input->post('mensagem');
        if (strlen($mensagem) == 0) {
            die(json_encode(['erro' => 'A mensagem está vazia']));
        }
        $qtdeAnos = $this->input->post('qtde_anos');
        if (empty($qtdeAnos)) {
            die(json_encode(['erro' => 'A quantidade de anos está vazia']));
        }
        $candidatos = $this->db
            ->select('email')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where("data_inscricao < DATE_SUB(NOW(), INTERVAL $qtdeAnos YEAR)")
            ->get('recrutamento_usuarios')
            ->result();
            
        // $this->load->library('email');
            
        try {
            $this->db->trans_start();
            $this->db
                ->set('`consentimento`', 'IFNULL(`consentimento`, 0) + 1', false)
                ->set('`data_edicao`', 'NOW()', false)
                ->where('id_empresa', $this->session->userdata('empresa'))
                ->where("data_inscricao < DATE_SUB(NOW(), INTERVAL $qtdeAnos YEAR)")
                ->where('(consentimento < 2 OR consentimento IS NULL)')
                // ->where('(data_edicao < DATE_SUB(NOW(), INTERVAL 1 WEEK) OR data_edicao IS NULL)')
                ->update('recrutamento_usuarios');

            // foreach($candidatos as $candidato) {
            //     $this->email
            //     ->set_mailtype('html')
            //     ->from('contato@rhsuite.com.br', 'RhSuite')
            //     ->to($$candidato->email)
            //     ->subject('Registro de Livro ATA')
            //     ->message($this->load->view('recrutamento_candidatos_email_notificacao', ['mensagem' => $mensagem], true))
            //     ->send();
            // }
            $this->db->trans_complete();
        } catch (Exception $e) {
            die(json_encode(['erro' => 'Alguns candidatos não puderam ser notificados']));
        }
        echo json_encode(['status' => true]);
    }

    public function limparBancoCandidatos()
    {
        try {
            $this->db
                ->set('consentimento', null)
                ->where('id_empresa', $this->session->userdata('empresa'))
                ->where('consentimento', 2)
                ->update('recrutamento_usuarios');
            // $this->db
            //     ->where('id_empresa', $this->session->userdata('empresa'))
            //     ->where('consentimento', 2)
            //     ->delete('recrutamento_usuarios');
        } catch (Exception $e) {
            die(json_encode(['erro' => 'Alguns candidatos não puderam ser excluídos']));
        }
        echo json_encode(['status' => true]);
    }
}
