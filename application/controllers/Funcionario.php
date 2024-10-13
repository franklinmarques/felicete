<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Funcionario extends MY_Controller
{
    public function atualizar_estrutura()
    {
        $empresa = $this->session->userdata('empresa');
        $filtro = [
            'depto' => $this->input->post('depto'),
            'area' => $this->input->post('area'),
            'setor' => $this->input->post('setor'),
        ];
        $option = [
            'area' => ['' => 'selecione...'],
            'setor' => ['' => 'selecione...'],
        ];

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $empresa);
        if ($filtro['depto']) {
            $qb->where('b.id', $filtro['depto']);
        }
        $areas = $qb
            ->order_by('a.nome', 'asc')
            ->get('empresa_areas a')
            ->result();

        foreach ($areas as $area) {
            $option['area'][$area->id] = $area->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $empresa);
        if ($filtro['depto']) {
            $qb->where('c.id', $filtro['depto']);
        }
        if ($filtro['area']) {
            $qb->where('b.id', $filtro['area']);
        }
        $setores = $qb
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        foreach ($setores as $setor) {
            $option['setor'][$setor->id] = $setor->nome;
        }

        $data = [
            'area' => form_dropdown('area', $option['area'], $filtro['area'], 'class="combobox form-control estrutura"'),
            'setor' => form_dropdown('setor', $option['setor'], $filtro['setor'], 'class="combobox form-control estrutura"'),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function filtrar_estrutura()
    {
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');

        $rowAreas = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('b.id', $depto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_areas a')
            ->result();

        $areas = array_column($rowAreas, 'nome', 'id');

        $rowSetores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('c.id', $depto)
            ->where('b.id', $area)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $setores = array_column($rowSetores, 'nome', 'id');

        $data['area'] = form_dropdown('', ['' => 'Todas'] + $areas, $area);
        $data['setor'] = form_dropdown('', ['' => 'Todos'] + $setores, $setor);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function atualizar_cargo_funcao()
    {
        $empresa = $this->session->userdata('empresa');
        $filtro = [
            'cargo' => $this->input->post('cargo'),
            'funcao' => $this->input->post('funcao'),
        ];

        $qb = $this->db
            ->select('a.id, a.nome', false)
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id_empresa', $empresa);
        if ($filtro['cargo']) {
            $qb->where('b.id', $filtro['cargo']);
        }
        $funcoes = $this->db
            ->order_by('a.nome', 'asc')
            ->get('empresa_funcoes a')
            ->result();

        $option = ['' => 'selecione...'];
        foreach ($funcoes as $funcao) {
            $option[$funcao->id] = $funcao->nome;
        }

        $data['funcao'] = form_dropdown('funcao', $option, $filtro['funcao'], 'class="combobox form-control cargo_funcao"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function novo()
    {
        $empresa = $this->db
            ->select("id, IFNULL(max_colaboradores, 'sem limite') AS max_colaboradores", false)
            ->where('id', $this->session->userdata('empresa'))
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
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $data['funcionarios'] = ['' => 'digite ou selecione...'];
        foreach ($usuarios as $usuario) {
            $data['funcionarios'][$usuario->nome] = $usuario->nome;
        }

        $deptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa->id)
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $data['depto'] = ['' => 'selecione...'];
        foreach ($deptos as $depto) {
            $data['depto'][$depto->id] = $depto->nome;
        }

        $areas = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $empresa->id)
            ->order_by('a.nome', 'asc')
            ->get('empresa_areas a')
            ->result();

        $data['area'] = ['' => 'selecione...'];
        foreach ($areas as $area) {
            $data['area'][$area->id] = $area->nome;
        }

        $setores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $empresa->id)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $data['setor'] = ['' => 'selecione...'];
        foreach ($setores as $setor) {
            $data['setor'][$setor->id] = $setor->nome;
        }

        $contratos = $this->db
            ->select('DISTINCT(contrato) AS nome')
            ->where('id_empresa', $empresa->id)
            ->where('CHAR_LENGTH(contrato) >', 0)
            ->order_by('contrato', 'asc')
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
            ->order_by('centro_custo', 'asc')
            ->get('usuarios')
            ->result();

        $data['centro_custo'] = ['' => 'digite ou selecione...'];
        foreach ($centroCustos as $centroCusto) {
            $data['centro_custo'][$centroCusto->nome] = $centroCusto->nome;
        }

        $cargos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa->id)
            ->order_by('nome', 'asc')
            ->get('empresa_cargos')
            ->result();

        $data['cargo'] = ['' => 'selecione...'];
        foreach ($cargos as $cargo) {
            $data['cargo'][$cargo->id] = $cargo->nome;
        }

        $funcoes = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id_empresa', $empresa->id)
            ->order_by('a.nome', 'asc')
            ->get('empresa_funcoes a')
            ->result();

        $data['funcao'] = ['' => 'selecione...'];
        foreach ($funcoes as $funcao) {
            $data['funcao'][$funcao->id] = $funcao->nome;
        }

        $estados = $this->db
            ->order_by('estado', 'asc')
            ->get('estados')
            ->result_array();
        $data['estados'] = ['' => 'selecione...'] + array_column($estados, 'uf', 'cod_uf');

        $this->load->model('usuario_model', 'UsuarioModel');

        $data['sexo'] = ['' => 'selecione...'] + $this->UsuarioModel::SEXOS;
        $data['status'] = $this->UsuarioModel::STATUS;
        $data['nivel_acesso'] = $this->UsuarioModel::NIVEIS_ACESSO;
        $data['tipo_vinculo'] = $this->UsuarioModel::TIPOS_VINCULO;
        $data['tipo_conta_bancaria'] = ['' => 'selecione...'] + $this->UsuarioModel::TIPOS_CONTA_BANCARIA;
        $data['pessoa_conta_bancaria'] = ['' => 'selecione...'] + $this->UsuarioModel::TIPOS_PESSOA_CONTA_BANCARIA;

        $this->load->view('novo_funcionario1', $data);
    }

    //--------------------------------------------------------------------

    public function cadastrar()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        $qtdeColaboradores = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('tipo', 'funcionario')
            ->get('usuarios')
            ->num_rows();

        $maxColaboradores = $this->db
            ->select('max_colaboradores')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row()
            ->max_colaboradores ?? null;

        if (!empty($maxColaboradores) and $qtdeColaboradores >= $maxColaboradores) {
            exit(json_encode(['retorno' => 0, 'aviso' => "O limite máximo de colaboradores é de <strong>$maxColaboradores</strong>.<br>Para aumentar esse número, você deve solicitar ao administrador da plataforma."]));
        }

        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['tipo'] = 'funcionario';
        $data['nome'] = $_POST['funcionario'];
        $data['nome_mae'] = $_POST['nome_mae'];
        $data['nome_pai'] = $_POST['nome_pai'];
        $data['sexo'] = $_POST['sexo'];
        $data['banco_horas_icom'] = $_POST['banco_horas_icom'];
        if (strlen($data['banco_horas_icom'])) {
            $data['banco_horas_icom'] .= ':00';
        }
        $data['banco_horas_icom_2'] = $_POST['banco_horas_icom_2'];
        if (strlen($data['banco_horas_icom_2'])) {
            $data['banco_horas_icom_2'] .= ':00';
        }
        $data['foto'] = 'avatar.jpg';
        $data['tipo_vinculo'] = $_POST['tipo_vinculo'];
        $data['pagina_inicial'] = $this->input->post('pagina_inicial');
        if (strlen($data['pagina_inicial']) == 0) {
            $data['pagina_inicial'] = null;
        }
        $data['recolher_menu'] = $this->input->post('recolher_menu');
        if (strlen($data['recolher_menu']) == 0) {
            $data['recolher_menu'] = null;
        }
        $data['rg'] = $this->input->post('rg');
        if (strlen($data['rg']) == 0) {
            $data['rg'] = null;
        }
        $data['cpf'] = $this->input->post('cpf');
        if (strlen($data['cpf']) == 0) {
            $data['cpf'] = null;
        }
        $data['cnpj'] = $this->input->post('cnpj');
        if (strlen($data['cnpj']) == 0) {
            $data['cnpj'] = null;
        }
        $data['pis'] = $this->input->post('pis');
        if (strlen($data['pis']) == 0) {
            $data['pis'] = null;
        }
        $data['razao_social'] = $this->input->post('razao_social');
        if (strlen($data['razao_social']) == 0) {
            $data['razao_social'] = null;
        }
        $data['nome_fantasia'] = $this->input->post('nome_fantasia');
        if (strlen($data['nome_fantasia']) == 0) {
            $data['nome_fantasia'] = null;
        }
        $data['endereco_ip1'] = $this->input->post('endereco_ip1');
        if (strlen($data['endereco_ip1']) == 0) {
            $data['endereco_ip1'] = null;
        }
        $data['endereco_ip2'] = $this->input->post('endereco_ip2');
        if (strlen($data['endereco_ip2']) == 0) {
            $data['endereco_ip2'] = null;
        }
        $data['geolocalizacao_1'] = $this->input->post('geolocalizacao_1');
        if (strlen($data['geolocalizacao_1']) == 0) {
            $data['geolocalizacao_1'] = null;
        }
        $data['geolocalizacao_2'] = $this->input->post('geolocalizacao_2');
        if (strlen($data['geolocalizacao_2']) == 0) {
            $data['geolocalizacao_2'] = null;
        }
        $data['endereco'] = $this->input->post('endereco');
        if (strlen($data['endereco']) == 0) {
            $data['endereco'] = null;
        }
        $data['numero'] = $this->input->post('numero');
        if (strlen($data['numero']) == 0) {
            $data['numero'] = null;
        }
        $data['complemento'] = $this->input->post('complemento');
        if (strlen($data['complemento']) == 0) {
            $data['complemento'] = null;
        }
        $data['bairro'] = $this->input->post('bairro');
        if (strlen($data['bairro']) == 0) {
            $data['bairro'] = null;
        }
        $data['id_cidade'] = $this->input->post('id_cidade');
        if (strlen($data['id_cidade']) == 0) {
            $data['id_cidade'] = null;
        }
        $data['id_estado'] = $this->input->post('id_estado');
        if (strlen($data['id_estado']) == 0) {
            $data['id_estado'] = null;
        }
        $data['cep'] = $this->input->post('cep');
        if (strlen($data['cep']) == 0) {
            $data['cep'] = null;
        }
        $data['local_trabalho'] = $this->input->post('local_trabalho');
        if (strlen($data['local_trabalho']) == 0) {
            $data['local_trabalho'] = null;
        }
        $data['status'] = $_POST['status'];
        $data['telefone'] = $_POST['telefone'];
        $data['email'] = $_POST['email'];
        $data['email'] = preg_replace('/^(Desligado_|Distrato_)/', '', $data['email'], 1);
        if ($data['status'] == 5) {
            $data['email'] = 'Desligado_' . $data['email'];
        } elseif (in_array($data['status'], [13, 14])) {
            $data['email'] = 'Distrato_' . $data['email'];
        }
        $data['email_anterior'] = $_POST['email_anterior'] ?? null;
        $data['senha'] = $_POST['senha'];

        $idDepto = $this->input->post('depto');
        $idArea = $this->input->post('area');
        $idSetor = $this->input->post('setor');
        $idCargo = $this->input->post('cargo');
        $idFuncao = $this->input->post('funcao');

        $data['id_depto'] = strlen($idDepto) ? $idDepto : null;
        $data['id_area'] = strlen($idArea) ? $idArea : null;
        $data['id_setor'] = strlen($idSetor) ? $idSetor : null;
        $data['id_cargo'] = strlen($idCargo) ? $idCargo : null;
        $data['id_funcao'] = strlen($idFuncao) ? $idFuncao : null;

        $data['depto'] = $this->db
            ->select('nome')
            ->where('id', $idDepto)
            ->get('empresa_departamentos')
            ->row()
            ->nome ?? null;
        $data['area'] = $this->db
            ->select('nome')
            ->where('id', $idArea)
            ->get('empresa_areas')
            ->row()
            ->nome ?? null;
        $data['setor'] = $this->db
            ->select('nome')
            ->where('id', $idSetor)
            ->get('empresa_setores')
            ->row()
            ->nome ?? null;
        $data['municipio'] = $_POST['municipio'];
        $data['contrato'] = $_POST['contrato'];
        $data['centro_custo'] = $_POST['centro_custo'];
        $data['cargo'] = $this->db
            ->select('nome')
            ->where('id', $idCargo)
            ->get('empresa_cargos')
            ->row()
            ->nome ?? null;
        $data['funcao'] = $this->db
            ->select('nome')
            ->where('id', $idFuncao)
            ->get('empresa_funcoes')
            ->row()
            ->nome ?? null;
        $data['nome_banco'] = $this->input->post('nome_banco');
        $data['agencia_bancaria'] = $this->input->post('agencia_bancaria');
        $data['conta_bancaria'] = $this->input->post('conta_bancaria');
        $data['tipo_conta_bancaria'] = $this->input->post('tipo_conta_bancaria');
        if (strlen($data['tipo_conta_bancaria']) == 0) {
            $data['tipo_conta_bancaria'] = null;
        }
        $data['pessoa_conta_bancaria'] = $this->input->post('pessoa_conta_bancaria');
        if (strlen($data['pessoa_conta_bancaria']) == 0) {
            $data['pessoa_conta_bancaria'] = null;
        }
        $data['operacao_conta_bancaria'] = $this->input->post('operacao_conta_bancaria');
        if (strlen($data['operacao_conta_bancaria']) == 0) {
            $data['operacao_conta_bancaria'] = null;
        }
        $data['nome_cartao'] = $this->input->post('nome_cartao');
        $data['chave_pix'] = $this->input->post('chave_pix');
        $data['valor_vt'] = $this->input->post('valor_vt');
        $data['nivel_acesso'] = $_POST['nivel_acesso'];
        $data['tipo'] = $data['nivel_acesso'] === '6' ? 'selecionador' : 'funcionario';
        $data['possui_apontamento_horas'] = $_POST['possui_apontamento_horas'] ?? null;
        $data['faz_somente_apontamento'] = $_POST['faz_somente_apontamento'] ?? null;
        $data['token'] = uniqid();
        $data['observacoes_historico'] = $this->input->post('observacoes_historico');
        if (strlen($data['observacoes_historico']) == 0) {
            $data['observacoes_historico'] = null;
        }
        if (strlen($_POST['matricula']) > 0) {
            $data['matricula'] = $_POST['matricula'];
        } else {
            $data['matricula'] = null;
        }
        if (strlen($_POST['codigo_pj']) > 0) {
            $data['codigo_pj'] = $_POST['codigo_pj'];
        } else {
            $data['codigo_pj'] = null;
        }
        $data['data_cadastro'] = date('Y-m-d H:i:s');
        $data['data_admissao'] = strToDate($this->input->post('data_admissao'));
        $data['data_nascimento'] = strToDate($this->input->post('data_nascimento'));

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

        $this->load->library('Auth');

        $data['senha'] = $this->auth->encryptPassword($data['senha']);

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
        /* Foto da descrição da empresa */
        if (!empty($_FILES['foto_descricao'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['foto_descricao']['name']);

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto_descricao')) {
                $fotoDescricao = $this->upload->data();
                $data['foto_descricao'] = utf8_encode($fotoDescricao['file_name']);
            } else {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }
        }

        if (!empty($_FILES['assinatura_digital'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['assinatura_digital']['name']);

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('assinatura_digital')) {
                $assinaturaDigital = $this->upload->data();
                $data['assinatura_digital'] = utf8_encode($assinaturaDigital['file_name']);
            } else {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }
        }

        if ($this->db->query($this->db->insert_string('usuarios', $data))) {
            $hashAcesso = $this->input->post('hash_acesso');
            $id = $this->db->insert_id();
            if ($hashAcesso) {
                $data['hash_acesso'] = json_encode($hashAcesso);
                $this->db->update('usuarios', ['hash_acesso' => $data['hash_acesso']], ['id' => $id]);
            }
            echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de funcionário efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('funcionario/editar/' . $id)]);
        } else {
            echo json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro de funcionário, tente novamente, se o erro persistir entre em contato com o administrador']);
        }
    }

    //--------------------------------------------------------------------

    public function editar(string $idUsuario = null)
    {
        if (empty($idUsuario)) {
            $idUsuario = $this->uri->rsegment(3, 0);
        }

        $this->load->helper('time');

        $funcionario = $this->db
            ->select('a.*, e.id AS id_cargo1, f.id AS id_funcao1', false)
            ->select('b.id AS id_depto1, c.id AS id_area1, d.id AS id_setor1', false)
            ->join('empresa_departamentos b', 'b.nome = a.depto', 'left')
            ->join('empresa_areas c', 'c.id_departamento = b.id AND c.nome = a.area', 'left')
            ->join('empresa_setores d', 'd.id_area = c.id AND d.nome = a.setor', 'left')
            ->join('empresa_cargos e', 'e.nome = a.cargo', 'left')
            ->join('empresa_funcoes f', 'f.id_cargo = e.id AND f.nome = a.funcao', 'left')
            ->where('a.id', $idUsuario)
            ->where_in('a.tipo', ['funcionario', 'selecionador'])
            ->get('usuarios a')
            ->row();

        if (empty($funcionario)) {
            redirect(site_url('home/funcionarios'));
        }
        if ($funcionario->id_empresa != $this->session->userdata('empresa')) {
            redirect(site_url('home/funcionarios'));
        }
        if (!$funcionario->hash_acesso) {
            $funcionario->hash_acesso = 'null';
        }
        if ($funcionario->data_nascimento) {
            $dataNascimento = dateFormat($funcionario->data_nascimento);
            $funcionario->data_nascimento = $dataNascimento;
        }
        if ($funcionario->data_admissao) {
            $funcionario->data_admissao = datetimeFormat($funcionario->data_admissao);
        }
        if ($funcionario->data_cadastro) {
            $funcionario->data_cadastro = datetimeFormat($funcionario->data_cadastro);
        }
        if ($funcionario->data_demissao) {
            $funcionario->data_demissao = dateFormat($funcionario->data_demissao);
        }
        $this->load->helper('time');
        if ($funcionario->banco_horas_icom) {
            $funcionario->banco_horas_icom = timeSimpleFormat($funcionario->banco_horas_icom);
        }
        if ($funcionario->banco_horas_icom_2) {
            $funcionario->banco_horas_icom_2 = timeSimpleFormat($funcionario->banco_horas_icom_2);
        }

        $data['row'] = $funcionario;

        $usuarios = $this->db
            ->select('id, nome, matricula', false)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where_in('status', [1, 3])
            ->order_by('nome', 'asc')
            ->group_by('id')
            ->get('usuarios')
            ->result();

        $data['funcionarios'] = ['' => 'selecione ou digite o nome...'];
        $data['matriculas'] = ['' => 'selecione ou digite a matrícula...'];
        $data['colaboradores'] = ['' => 'selecione...'];
        foreach ($usuarios as $usuario) {
            $data['funcionarios'][$usuario->id] = $usuario->nome;
            $data['colaboradores'][$usuario->id] = $usuario->nome;
            if ($usuario->matricula) {
                $data['matriculas'][$usuario->id] = $usuario->matricula;
            }
        }

        $data['possui_apontamento_horas'] = $funcionario->possui_apontamento_horas;
        $data['faz_somente_apontamento'] = $funcionario->faz_somente_apontamento;

        $this->load->model('usuario_model', 'UsuarioModel');

        $data['sexo'] = ['' => 'selecione...'] + $this->UsuarioModel::SEXOS;
        $data['tipo_demissao'] = ['' => 'selecione...'] + $this->UsuarioModel::TIPOS_DEMISSAO;
        $data['status'] = $this->UsuarioModel::STATUS;
        $data['nivel_acesso'] = $this->UsuarioModel::NIVEIS_ACESSO;
        $data['tipo_vinculo'] = $this->UsuarioModel::TIPOS_VINCULO;
        $data['tipo_conta_bancaria'] = ['' => 'selecione...'] + $this->UsuarioModel::TIPOS_CONTA_BANCARIA;
        $data['pessoa_conta_bancaria'] = ['' => 'selecione...'] + $this->UsuarioModel::TIPOS_PESSOA_CONTA_BANCARIA;

        $deptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $data['depto'] = ['' => 'digite ou selecione...'];
        foreach ($deptos as $depto) {
            $data['depto'][$depto->id] = $depto->nome;
        }

        $areas = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('b.nome', $funcionario->depto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_areas a')
            ->result();

        $data['area'] = ['' => 'digite ou selecione...'];
        foreach ($areas as $area) {
            $data['area'][$area->id] = $area->nome;
        }

        $setores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('c.nome', $funcionario->depto)
            ->where('b.nome', $funcionario->area)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $data['setor'] = ['' => 'digite ou selecione...'];
        foreach ($setores as $setor) {
            $data['setor'][$setor->id] = $setor->nome;
        }

        $contratos = $this->db
            ->select('DISTINCT(contrato) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(contrato) >', 0)
            ->order_by('contrato', 'asc')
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
            ->order_by('centro_custo', 'asc')
            ->get('usuarios')
            ->result();

        $data['centro_custo'] = ['' => 'digite ou selecione...'];
        foreach ($centroCustos as $centroCusto) {
            $data['centro_custo'][$centroCusto->nome] = $centroCusto->nome;
        }

        $cargos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('empresa_cargos')
            ->result();

        $data['cargo'] = ['' => 'digite ou selecione...'];
        foreach ($cargos as $cargo) {
            $data['cargo'][$cargo->id] = $cargo->nome;
        }

        $funcoes = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('b.nome', $funcionario->cargo)
            ->order_by('a.nome', 'asc')
            ->get('empresa_funcoes a')
            ->result();

        $data['funcao'] = ['' => 'digite ou selecione...'];
        foreach ($funcoes as $funcao) {
            $data['funcao'][$funcao->id] = $funcao->nome;
        }

        $estados = $this->db
            ->order_by('estado', 'asc')
            ->get('estados')
            ->result_array();

        $data['estados'] = ['' => 'selecione...'] + array_column($estados, 'uf', 'cod_uf');

        $cidades = $this->db
            ->where('cod_uf', $funcionario->id_estado)
            ->order_by('municipio', 'asc')
            ->get('municipios')
            ->result_array();

        $data['cidades'] = ['' => 'selecione...'] + array_column($cidades, 'municipio', 'cod_mun');

        $data['horarioTrabalho'] = $this->horariosTrabalho($idUsuario); // Pendente
        $data['integracao'] = $this->programaIntegracao($idUsuario); // Pendente
        $data['data_avaliado1'] = $this->periodoExperiencia($idUsuario); // Recebe parte dos dados do usuario
        $data['data_avaliado1']['colaboradores'] = $data['colaboradores'];
        $data['data_exame1'] = $this->examesPeriodicos($idUsuario); // Pendente
        $data['data_treinamento1'] = $this->treinamentos($idUsuario); // Recebe somente dados do usuario
        $data['data_afastamento1'] = $this->afastamentos($idUsuario); // Pendente
        $data['data_avaliacao1'] = $this->avaliacaoDesempenho($idUsuario); // Recebe parte dos dados do usuario
        $data['data_faltasAtrasos1'] = $this->faltasAtrasos($idUsuario); // Pendente
        $data['data_pdi1'] = $this->pdi($idUsuario); // Recebe somente dados do usuario
        $data['data_documentos1'] = $this->documentos($idUsuario); // Recebe somente dados do usuario
        $data['data_contratos1'] = ['id_usuario' => $idUsuario]; // Recebe somente dados do usuario

        $this->load->view('editar_funcionario1', $data);
    }

    //--------------------------------------------------------------------

    public function consultar_cep()
    {
        $cep = $this->input->post('cep');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://viacep.com.br/ws/$cep/json/unicode/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $resultado = json_decode(curl_exec($ch));
        curl_close($ch);

        if (!empty($resultado->erro)) {
            exit(json_encode(['erro' => $resultado->erro]));
        } elseif (!empty($resultado->cep) == false) {
            exit(json_encode(['erro' => 'CEP incorreto ou inexistente.']));
        }

        $estado = $this->db
            ->select('cod_uf')
            ->where('uf', $resultado->uf)
            ->get('estados')
            ->row();

        $cidades = $this->db
            ->where('cod_uf', $estado->cod_uf)
            ->order_by('municipio', 'asc')
            ->get('municipios')
            ->result_array();

        $cidades = ['' => 'selecione ...'] + array_column($cidades, 'municipio', 'cod_mun');

        $data = [
            'cep' => $resultado->cep,
            'endereco' => $resultado->logradouro,
            'numero' => $resultado->unidade ?? null,
            'complemento' => $resultado->complemento,
            'bairro' => $resultado->bairro,
            'id_estado' => $estado->cod_uf,
            'cidades' => form_dropdown('', $cidades, $resultado->ibge),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function filtrar_cidades()
    {
        $cidades = $this->db
            ->where('cod_uf', $this->input->post('id_estado'))
            ->order_by('municipio', 'asc')
            ->get('municipios')
            ->result_array();

        $cidades = ['' => 'selecione...'] + array_column($cidades, 'municipio', 'cod_mun');
        $data['cidades'] = form_dropdown('', $cidades, '');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function duplicar()
    {
        header('Content-type: text/json');

        $clone = $this->db
            ->where('id', $this->input->post('id'))
            ->get('usuarios')
            ->row_array();

        if (empty($clone)) {
            exit(json_encode(['erro' => 'Erro ao duplicar funcionário, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        unset($clone['id']);
        $clone['email'] = 'Copia_' . $clone['email'];
        $clone['status'] = 1;
        $clone['token'] = uniqid();

        if (!$this->db->insert('usuarios', $clone)) {
            exit(json_encode(['erro' => 'Erro ao duplicar funcionário, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    /**
     * @throws ImagickException
     */
    public function alterar(string $id = null)
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        $funcionario = $this->db
            ->where('id', $id)
            ->where_in('tipo', ['funcionario', 'selecionador'])
            ->get('usuarios')
            ->row();

        if (!$funcionario) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Funcionário não encontrado ou excluído recentemente!']));
        }
        if ($funcionario->id_empresa != $this->session->userdata('id')) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
        }
        if (isset($funcionario->foto)) {
            $funcionario->foto = utf8_decode($funcionario->foto);
        }

        $idDepto = $this->input->post('depto');
        $idArea = $this->input->post('area');
        $idSetor = $this->input->post('setor');
        $idCargo = $this->input->post('cargo');
        $idFuncao = $this->input->post('funcao');

        $data['id_depto'] = strlen($idDepto) ? $idDepto : null;
        $data['id_area'] = strlen($idArea) ? $idArea : null;
        $data['id_setor'] = strlen($idSetor) ? $idSetor : null;
        $data['id_cargo'] = strlen($idCargo) ? $idCargo : null;
        $data['id_funcao'] = strlen($idFuncao) ? $idFuncao : null;

        $data['nome'] = $_POST['funcionario'];
        $data['sexo'] = $_POST['sexo'];
        $data['banco_horas_icom'] = $_POST['banco_horas_icom'];
        if (strlen($data['banco_horas_icom'])) {
            $data['banco_horas_icom'] .= ':00';
        }
        $data['banco_horas_icom_2'] = $_POST['banco_horas_icom_2'];
        if (strlen($data['banco_horas_icom_2'])) {
            $data['banco_horas_icom_2'] .= ':00';
        }
        $data['nome_mae'] = $_POST['nome_mae'];
        $data['nome_pai'] = $_POST['nome_pai'];
        $data['depto'] = $this->db
            ->select('nome')
            ->where('id', $idDepto)
            ->get('empresa_departamentos')
            ->row()
            ->nome ?? null;
        $data['area'] = $this->db
            ->select('nome')
            ->where('id', $idArea)
            ->get('empresa_areas')
            ->row()
            ->nome ?? null;
        $data['setor'] = $this->db
            ->select('nome')
            ->where('id', $idSetor)
            ->get('empresa_setores')
            ->row()
            ->nome ?? null;
        $data['municipio'] = $_POST['municipio'];
        $data['contrato'] = $_POST['contrato'];
        $data['centro_custo'] = $_POST['centro_custo'];
        $data['cargo'] = $this->db
            ->select('nome')
            ->where('id', $idCargo)
            ->get('empresa_cargos')
            ->row()
            ->nome ?? null;
        $data['funcao'] = $this->db
            ->select('nome')
            ->where('id', $idFuncao)
            ->get('empresa_funcoes')
            ->row()
            ->nome ?? null;
        $data['tipo_vinculo'] = $_POST['tipo_vinculo'];
        $data['pagina_inicial'] = $this->input->post('pagina_inicial');
        if (strlen($data['pagina_inicial']) == 0) {
            $data['pagina_inicial'] = null;
        }
        $data['recolher_menu'] = $this->input->post('recolher_menu');
        if (strlen($data['recolher_menu']) == 0) {
            $data['recolher_menu'] = null;
        }
        $data['rg'] = $this->input->post('rg');
        if (strlen($data['rg']) == 0) {
            $data['rg'] = null;
        }
        $data['cpf'] = $this->input->post('cpf');
        if (strlen($data['cpf']) == 0) {
            $data['cpf'] = null;
        }
        $data['cnpj'] = $this->input->post('cnpj');
        if (strlen($data['cnpj']) == 0) {
            $data['cnpj'] = null;
        }
        $data['pis'] = $this->input->post('pis');
        if (strlen($data['pis']) == 0) {
            $data['pis'] = null;
        }
        $data['razao_social'] = $this->input->post('razao_social');
        if (strlen($data['razao_social']) == 0) {
            $data['razao_social'] = null;
        }
        $data['nome_fantasia'] = $this->input->post('nome_fantasia');
        if (strlen($data['nome_fantasia']) == 0) {
            $data['nome_fantasia'] = null;
        }
        $data['endereco_ip1'] = $this->input->post('endereco_ip1');
        if (strlen($data['endereco_ip1']) == 0) {
            $data['endereco_ip1'] = null;
        }
        $data['endereco_ip2'] = $this->input->post('endereco_ip2');
        if (strlen($data['endereco_ip2']) == 0) {
            $data['endereco_ip2'] = null;
        }
        $data['geolocalizacao_1'] = $this->input->post('geolocalizacao_1');
        if (strlen($data['geolocalizacao_1']) == 0) {
            $data['geolocalizacao_1'] = null;
        }
        $data['geolocalizacao_2'] = $this->input->post('geolocalizacao_2');
        if (strlen($data['geolocalizacao_2']) == 0) {
            $data['geolocalizacao_2'] = null;
        }
        $data['endereco'] = $this->input->post('endereco');
        if (strlen($data['endereco']) == 0) {
            $data['endereco'] = null;
        }
        $data['numero'] = $this->input->post('numero');
        if (strlen($data['numero']) == 0) {
            $data['numero'] = null;
        }
        $data['complemento'] = $this->input->post('complemento');
        if (strlen($data['complemento']) == 0) {
            $data['complemento'] = null;
        }
        $data['bairro'] = $this->input->post('bairro');
        if (strlen($data['bairro']) == 0) {
            $data['bairro'] = null;
        }
        $data['id_cidade'] = $this->input->post('id_cidade');
        if (strlen($data['id_cidade']) == 0) {
            $data['id_cidade'] = null;
        }
        $data['id_estado'] = $this->input->post('id_estado');
        if (strlen($data['id_estado']) == 0) {
            $data['id_estado'] = null;
        }
        $data['cep'] = $this->input->post('cep');
        if (strlen($data['cep']) == 0) {
            $data['cep'] = null;
        }
        $data['local_trabalho'] = $this->input->post('local_trabalho');
        if (strlen($data['local_trabalho']) == 0) {
            $data['local_trabalho'] = null;
        }
        $data['status'] = $_POST['status'];
        $data['telefone'] = $_POST['telefone'];
        $data['email'] = $_POST['email'];
        $data['email'] = preg_replace('/^(Desligado_|Distrato_)/', '', $data['email'], 1);
        if ($data['status'] == 5) {
            $data['email'] = 'Desligado_' . $data['email'];
        } elseif (in_array($data['status'], [13, 14])) {
            $data['email'] = 'Distrato_' . $data['email'];
        }
        $data['email_anterior'] = $_POST['email_anterior'] ?? null;
        $data['nome_banco'] = $this->input->post('nome_banco');
        $data['agencia_bancaria'] = $this->input->post('agencia_bancaria');
        $data['conta_bancaria'] = $this->input->post('conta_bancaria');
        $data['tipo_conta_bancaria'] = $this->input->post('tipo_conta_bancaria');
        if (strlen($data['tipo_conta_bancaria']) == 0) {
            $data['tipo_conta_bancaria'] = null;
        }
        $data['pessoa_conta_bancaria'] = $this->input->post('pessoa_conta_bancaria');
        if (strlen($data['pessoa_conta_bancaria']) == 0) {
            $data['pessoa_conta_bancaria'] = null;
        }
        $data['operacao_conta_bancaria'] = $this->input->post('operacao_conta_bancaria');
        if (strlen($data['operacao_conta_bancaria']) == 0) {
            $data['operacao_conta_bancaria'] = null;
        }
        $data['nome_cartao'] = $this->input->post('nome_cartao');
        $data['chave_pix'] = $this->input->post('chave_pix');
        $data['valor_vt'] = $this->input->post('valor_vt');
        $data['observacoes_demissao'] = $this->input->post('observacoes_demissao');
        if (strlen($data['observacoes_demissao']) == 0) {
            $data['observacoes_demissao'] = null;
        }
        $data['observacoes_historico'] = $this->input->post('observacoes_historico');
        if (strlen($data['observacoes_historico']) == 0) {
            $data['observacoes_historico'] = null;
        }
        $dataCadastro = strToDate($this->input->post('data_cadastro'), '');
        if ($dataCadastro != $funcionario->data_cadastro) {
            $data['data_cadastro'] = $dataCadastro;
        }
        $data['data_editado'] = mdate('%Y-%m-%d %H:%i:%s');
        $data['data_admissao'] = strToDate($this->input->post('data_admissao'));
        $data['data_nascimento'] = strToDate($this->input->post('data_nascimento'));
        $data['data_demissao'] = strToDate($this->input->post('data_demissao'));

        if ($_POST['tipo_demissao']) {
            $data['tipo_demissao'] = $_POST['tipo_demissao'];
        } else {
            $data['tipo_demissao'] = null;
        }
        $data['nivel_acesso'] = $_POST['nivel_acesso'];
        $data['tipo'] = $data['nivel_acesso'] === '6' ? 'selecionador' : 'funcionario';
        $data['possui_apontamento_horas'] = $_POST['possui_apontamento_horas'] ?? null;
        $data['faz_somente_apontamento'] = $_POST['faz_somente_apontamento'] ?? null;
        if (strlen($_POST['matricula']) > 0) {
            $data['matricula'] = $_POST['matricula'];
        } else {
            $data['matricula'] = null;
        }
        if (strlen($_POST['codigo_pj']) > 0) {
            $data['codigo_pj'] = $_POST['codigo_pj'];
        } else {
            $data['codigo_pj'] = null;
        }

        $hashAcesso = $this->input->post('hash_acesso');
        if ($hashAcesso) {
            $data['hash_acesso'] = json_encode($hashAcesso);
        } else {
            $data['hash_acesso'] = null;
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

        $verificaemail = $this->db->query('SELECT * FROM usuarios WHERE id != ? AND email = ?', [$funcionario->id, $data['email']]);
        if ($verificaemail->num_rows() > 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Esse endereço de e-mail já está em uso']));
        }

        if ($_POST['senha'] != '') {
            if (empty($_POST['senha'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Senha" não pode ficar em branco']));
            }

            if ($_POST['senha'] != $_POST['confirmarsenha']) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Senha" não confere com o "Confirmar Senha"']));
            }

            $this->load->library('Auth');
            $data['senha'] = $this->auth->encryptPassword($_POST['senha']);
        }

        if (!empty($_FILES['foto'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['foto']['name']);

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto')) {
                $foto = $this->upload->data();
                $data['foto'] = utf8_encode($foto['file_name']);


                $image = new Imagick($foto['full_path']); // default 72 dpi image
                $image->setImageResolution(150, 150);
                $image->writeImage($data['foto']);

                if ($funcionario->foto != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $funcionario->foto) && $funcionario->foto != $foto['file_name']) {
                    @unlink('./imagens/usuarios/' . $funcionario->foto);
                }
            } else {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }
        }

        /* Foto da descrição da empresa */
        if (!empty($_FILES['foto_descricao'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['foto_descricao']['name']);

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto_descricao')) {
                $fotoDescricao = $this->upload->data();
                $data['foto_descricao'] = utf8_encode($fotoDescricao['file_name']);
                if ($funcionario->foto_descricao != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $funcionario->foto_descricao) && $funcionario->foto_descricao != $data['foto_descricao']) {
                    @unlink('./imagens/usuarios/' . $funcionario->foto_descricao);
                }
            } else {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }
        }

        if (!empty($_FILES['assinatura_digital'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['assinatura_digital']['name']);

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('assinatura_digital')) {
                $assinaturaDigital = $this->upload->data();
                $data['assinatura_digital'] = utf8_encode($assinaturaDigital['file_name']);
                if ($funcionario->assinatura_digital != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $funcionario->assinatura_digital) && $funcionario->assinatura_digital != $data['assinatura_digital']) {
                    @unlink('./imagens/usuarios/' . $funcionario->assinatura_digital);
                }
            } else {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }
        }

        if ($this->db->where('id', $funcionario->id)->update('usuarios', $data)) {
            echo json_encode(['retorno' => 1, 'aviso' => 'Funcionário editado com sucesso', 'redireciona' => 1, 'pagina' => site_url('funcionario/editar/' . $id)]);
        } else {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar funcionário, tente novamente, se o erro persistir entre em contato com o administrador']));
        }
    }

    //--------------------------------------------------------------------

    public function verificar()
    {
        $idNome = $this->input->post('busca_nome');
        $idMatricula = $this->input->post('busca_matricula');

        $qb = $this->db->select('id');
        if ($idNome) {
            $qb->where('id', $idNome);
        } elseif ($idMatricula) {
            $qb->where('id', $idMatricula);
        }
        $row = $qb
            ->get('usuarios')
            ->row();

        echo json_encode(['id' => $row->id ?? null]);
    }

    //--------------------------------------------------------------------

    public function aniversariantes($pdf = false)
    {
        $data['foto'] = 'imagens/usuarios/' . $this->session->userdata('foto');
        $data['foto_descricao'] = 'imagens/usuarios/' . $this->session->userdata('foto_descricao');
        $data['is_pdf'] = $pdf;

        if ($pdf) {
            $depto = $this->input->get('depto');
            $area = $this->input->get('area');
            $setor = $this->input->get('setor');
            $mes = $this->input->get('mes');
            $orderBy = $this->input->get('order');

            $qb = $this->db
                ->select("a.nome, DATE_FORMAT(a.data_nascimento, '%d/%m/%Y') AS data_nascimento", false)
                ->join('empresa_departamentos b', 'b.id = a.id_depto', 'left')
                ->join('empresa_areas c', 'c.id = a.id_area', 'left')
                ->join('empresa_setores d', 'd.id = a.id_setor', 'left')
                ->where('a.tipo', 'funcionario');
            if ($depto) {
                $qb->where('b.id', $depto);
            }
            if ($area) {
                $qb->where('c.id', $area);
            }
            if ($setor) {
                $qb->where('d.id', $setor);
            }
            if ($mes) {
                $qb->where('MONTH(data_nascimento) =', $mes);
            }
            if (!empty($orderBy[0])) {
                $qb->order_by('a.nome', $orderBy[0][1]);
            }
            if (!empty($orderBy[1])) {
                $qb->order_by('a.data_nascimento', $orderBy[1][1]);
            }
            $data['funcionarios'] = $qb
                ->get('usuarios a')
                ->result();

            return $this->load->view('funcionarios_aniversariantes_pdf', $data, true);
        }

        $deptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $data['depto'] = ['' => 'Todos'] + array_column($deptos, 'nome', 'id');
        $data['area'] = ['' => 'Todas'];
        $data['setor'] = ['' => 'Todos'];

        $this->load->view('funcionarios_aniversariantes_relatorio', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list_aniversariantes()
    {
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');
        $mes = $this->input->post('mes');

        $qb = $this->db
            ->select('a.nome, a.data_nascimento, a.id, a.matricula')
            ->select("DATE_FORMAT(a.data_nascimento, '%d/%m/%Y') AS data_nascimento_de", false)
            ->join('empresa_departamentos b', 'b.id = a.id_depto', 'left')
            ->join('empresa_areas c', 'c.id = a.id_area', 'left')
            ->join('empresa_setores d', 'd.id = a.id_setor', 'left')
            ->where('a.tipo', 'funcionario')
            ->where('a.status', 1);
        if ($depto) {
            $qb->where('b.id', $depto);
        }
        if ($area) {
            $qb->where('c.id', $area);
        }
        if ($setor) {
            $qb->where('d.id', $setor);
        }
        if ($mes) {
            $qb->where('MONTH(a.data_nascimento) =', $mes);
        }
        $sql = $qb
            ->group_by('a.id')
            ->get_compiled_select('usuarios a');

        $this->load->library('dataTables', ['search' => ['nome', 'matricula']]);
        $output = $this->datatables->query($sql);

        $meses = [
            '' => 'Todos',
            '1' => 'Janeiro',
            '2' => 'Fevereiro',
            '3' => 'Março',
            '4' => 'Abril',
            '5' => 'Maio',
            '6' => 'Junho',
            '7' => 'Julho',
            '8' => 'Agosto',
            '9' => 'Setembro',
            '10' => 'Outubro',
            '11' => 'Novembro',
            '12' => 'Dezembro',
        ];
        $output->meses = form_dropdown('', $meses, $mes, 'id="mes" class="form-control input-sm" onchange="reloadTable()"');

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->data_nascimento_de,
                '<a class="btn btn-primary btn-sm" href="' . site_url('funcionario/editar/' . $row->id) . '" title="Prontuário de colaborador"><i class="glyphicon glyphicon-list"></i> Prontuário</a>',
                $row->id,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_save_aniversariante()
    {
        $id = $this->input->post('id');
        $dataNascimento = $this->input->post('data_nascimento');
        if ($dataNascimento) {
            $dataNascimentoDe = $dataNascimento;
            $dataNascimento = strToDate($dataNascimento);
            if ($dataNascimento != preg_replace('/(\d+)\/(\d+)\/(\d+)/', '$3-$2-$1', $dataNascimentoDe)) {
                exit(json_encode(['erro' => 'A data de nascimento é inválida']));
            }
        }

        $status = $this->db->update('usuarios', ['data_nascimento' => $dataNascimento], ['id' => $id]);
        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function pdf_aniversariantes()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.aniversariante tr { border-width: 3px; border-color: #ddd; } ';

        $stylesheet .= 'table.funcionarios tr th, table.funcionarios tr td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= 'table.funcionarios thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.funcionarios thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.funcionarios tbody tr th { background-color: #dff0d8; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->aniversariantes(true));

        $this->m_pdf->pdf->Output('Relatório de Aniversariantes.pdf', 'D');
    }

    //--------------------------------------------------------------------

    private function horariosTrabalho(?int $idUsuario): array
    {
        $data = [];
        for ($i = 1; $i <= 3; $i++) {
            $data[$i] = $this->db
                ->where(['id_usuario' => $idUsuario, 'turno' => $i])
                ->get('usuarios_horarios_trabalho')
                ->row();

            if (empty($data[$i])) {
                $fields = $this->db->list_fields('usuarios_horarios_trabalho');
                $data[$i] = (object)array_combine($fields, array_pad([], count($fields), null));
            }
        }
        return $data;
    }

    //--------------------------------------------------------------------

    private function programaIntegracao(?int $idUsuario): stdClass
    {
        $row = $this->db
            ->get_where('usuarios_integracoes', ['id_usuario' => $idUsuario])
            ->row();

        $data = new stdClass();
        $data->data_inicio = dateFormat($row->data_inicio ?? null);
        $data->data_termino = dateFormat($row->data_termino ?? null);
        $data->atividades_desenvolvidas = $row->atividades_desenvolvidas ?? null;
        $data->realizadores = $row->realizadores ?? null;
        $data->observacoes = $row->observacoes ?? null;

        return $data;
    }

    //--------------------------------------------------------------------

    private function periodoExperiencia(?int $idUsuario): array
    {
        $funcionario = $this->db
            ->select('depto, area, cargo, observacoes_avaliacao_exp')
            ->where('id', $idUsuario)
            ->get('usuarios')
            ->row();

        $deptos = $this->db
            ->select('DISTINCT(depto) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(depto) >', 0)
            ->order_by('depto', 'asc')
            ->get('usuarios')
            ->result();

        $data['depto'] = ['' => 'selecione...'];
        foreach ($deptos as $depto) {
            $data['depto'][$depto->nome] = $depto->nome;
        }

        $areas = $this->db
            ->select('DISTINCT(area) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $funcionario->depto)
            ->where('CHAR_LENGTH(area) >', 0)
            ->order_by('area', 'asc')
            ->get('usuarios')
            ->result();

        $data['area'] = ['' => 'selecione...'];
        foreach ($areas as $area) {
            $data['area'][$area->nome] = $area->nome;
        }

        $setores = $this->db
            ->select('DISTINCT(setor) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $funcionario->depto)
            ->where('area', $funcionario->area)
            ->where('CHAR_LENGTH(setor) >', 0)
            ->order_by('setor', 'asc')
            ->get('usuarios')
            ->result();

        $data['setor'] = ['' => 'selecione...'];
        foreach ($setores as $setor) {
            $data['setor'][$setor->nome] = $setor->nome;
        }

        $cargos = $this->db
            ->select('DISTINCT(cargo) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(cargo) >', 0)
            ->order_by('cargo', 'asc')
            ->get('usuarios')
            ->result();

        $data['cargo'] = ['' => 'selecione...'];
        foreach ($cargos as $cargo) {
            $data['cargo'][$cargo->nome] = $cargo->nome;
        }

        $funcoes = $this->db
            ->select('DISTINCT(funcao) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('cargo', $funcionario->cargo)
            ->where('CHAR_LENGTH(funcao) >', 0)
            ->order_by('funcao', 'asc')
            ->get('usuarios')
            ->result();

        $data['funcao'] = ['' => 'selecione...'];
        foreach ($funcoes as $funcao) {
            $data['funcao'][$funcao->nome] = $funcao->nome;
        }

        $data['id_usuario'] = $idUsuario;
        $data['id_avaliado'] = $idUsuario;
        $data['id_avaliacao'] = '';
        $data['tipo'] = '2';
        $data['data_inicio'] = '';
        $data['data_termino'] = '';
        $data['observacoes_avaliacao_exp'] = $funcionario->observacoes_avaliacao_exp;
        $modelos = $this->db
            ->where_in('tipo', ['P', 'M'])
            ->get('avaliacao_exp_modelos')
            ->result();
        $data['id_modelo'] = ['' => 'selecione...'];
        foreach ($modelos as $modelo) {
            $data['id_modelo'][$modelo->id] = $modelo->nome;
        }

        return $data;
    }

    //--------------------------------------------------------------------

    public function salvar_observacoes_avaliacao_exp()
    {
        $observacoesAvaliacaoExp = trim($this->input->post('observacoes_avaliacao_exp'));
        if (strlen($observacoesAvaliacaoExp) == 0) {
            $observacoesAvaliacaoExp = null;
        }

        $status = $this->db
            ->set('observacoes_avaliacao_exp', $observacoesAvaliacaoExp)
            ->where('id', $this->input->post('id'))
            ->update('usuarios');

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    private function examesPeriodicos(?int $idUsuario): array
    {
        return ['id_usuario' => $idUsuario];
    }

    //--------------------------------------------------------------------

    private function treinamentos(?int $idUsuario): array
    {
        return ['id_usuario' => $idUsuario];
    }

    //--------------------------------------------------------------------

    private function afastamentos(?int $idUsuario): array
    {
        $row = $this->db
            ->select('id, id_empresa')
            ->get_where('usuarios', ['id' => $idUsuario])
            ->row();

        return ['id_usuario' => $row->id, 'id_empresa' => $row->id_empresa];
    }

    //--------------------------------------------------------------------

    private function avaliacaoDesempenho(?int $idUsuario): array
    {
        $sql = "SELECT a.id AS id_avaliacao,
                       b.nome AS titulo,
                       b.id AS id_modelo,
                       (CASE b.tipo 
                        WHEN 'A' THEN '1' 
                        WHEN 'P' THEN '2'
                        WHEN 'M' THEN '3'
                        ELSE '' END) AS tipo,
                        DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio, 
                        DATE_FORMAT(a.data_termino, '%d/%m/%Y') AS data_termino
                FROM avaliacao_exp a 
                INNER JOIN avaliacao_exp_modelos b
                           ON b.id = a.id_modelo 
                WHERE a.id = {$this->uri->rsegment(3)}";
        $data = $this->db->query($sql)->row_array();

        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['id_usuario'] = $idUsuario;
        $data['id_avaliado'] = '';
        $data['modelos'] = $this->db
            ->where_in('tipo', ['A', 'M'])
            ->get('avaliacao_exp_modelos')
            ->result();

        return $data;
    }

    //--------------------------------------------------------------------

    private function faltasAtrasos(?int $idUsuario): array
    {
        return ['id_usuario' => $idUsuario];
    }

    //--------------------------------------------------------------------

    private function pdi(?int $idUsuario): array
    {
        return ['id_usuario' => $idUsuario];
    }

    //--------------------------------------------------------------------

    private function documentos(?int $idUsuario): array
    {
        $data = ['id_usuario' => $idUsuario];

        $data['tipo'] = ['' => 'selecione...'];

        $tipos = $this->db
            ->select('id, descricao')
            ->order_by('id', 'asc')
            ->get_where('documentos_tipos', ['categoria' => 1])
            ->result();

        foreach ($tipos as $tipo) {
            $data['tipo'][$tipo->id] = $tipo->descricao;
        }

        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_integracao()
    {
        $output = [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => 0,
            'recordsFiltered' => 0,
            'data' => [],
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function salvar_horarios_trabalho(string $idUsuario = null)
    {
        $this->load->model('usuario_horario_trabalho_model', 'UsuarioHorarioTrabalhoModel');

        $this->db->trans_start();

        $turnos = $this->input->post('turno');
        foreach ($turnos as $turno) {
            $post = array_filter($this->input->post(), function ($field) use ($turno) {
                return array_key_exists($turno, $field);
            });

            $post['id_usuario'] = $idUsuario;
            $post['dias_semana'] = implode(',', array_filter([
                $post['domingo'] ?? null,
                $post['segunda_feira'] ?? null,
                $post['terca_feira'] ?? null,
                $post['quarta_feira'] ?? null,
                $post['quinta_feira'] ?? null,
                $post['sexta_feira'] ?? null,
                $post['sabado'] ?? null
            ]));

            $this->UsuarioHorarioTrabalhoModel->setValidationRule('dias_semana', 'required');
            $this->UsuarioHorarioTrabalhoModel->setValidationLabel('turno', 'Qtde. Horas/Dia ' . $turno);
            $this->UsuarioHorarioTrabalhoModel->setValidationLabel('dias_semana', 'Dias de Trabalho da Semana ' . $turno);
            $this->UsuarioHorarioTrabalhoModel->setValidationLabel('horas_dia', 'Qtde. Horas/Dia ' . $turno);
            $this->UsuarioHorarioTrabalhoModel->setValidationLabel('minutos_descanso_dia', 'Qtde. Minutos Descanso/Dia ' . $turno);
            $this->UsuarioHorarioTrabalhoModel->setValidationLabel('horario_entrada', 'Horário Entrada ' . $turno);
            $this->UsuarioHorarioTrabalhoModel->setValidationLabel('horario_intervalo', 'Horário Saída Intervalo ' . $turno);
            $this->UsuarioHorarioTrabalhoModel->setValidationLabel('horario_retorno', 'Horário Entrada Intervalo ' . $turno);
            $this->UsuarioHorarioTrabalhoModel->setValidationLabel('horario_saida', 'Horário Saída ' . $turno);
            $this->UsuarioHorarioTrabalhoModel->setValidationLabel('sem_intervalo', 'Sem intervalo ' . $turno);

            $this->load->library('entities');
            $horariosTrabalho = $this->entities->create('UsuarioHorarioTrabalho', $post);

            if ($this->UsuarioHorarioTrabalhoModel->validate($horariosTrabalho) == false) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioHorarioTrabalhoModel->errors()]));
            }

            unset($horariosTrabalho->dias_semana);
            $this->UsuarioHorarioTrabalhoModel->skipValidation();

            if ($horariosTrabalho->id) {
                $horariosTrabalho->data_edicao = date('Y-m-d');
                $result = $this->UsuarioHorarioTrabalhoModel->update($horariosTrabalho->id, $horariosTrabalho);
            } else {
                $horariosTrabalho->data_cadastro = date('Y-m-d');
                $result = $this->UsuarioHorarioTrabalhoModel->insert($horariosTrabalho);
            }

            if (!$result) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar Horários de Trabalho, tente novamente, se o erro persistir entre em contato com o administrador']));
            }
        }

        for ($i = 1; $i <= 3; $i++) {
            if (!isset($turnos[$i])) {
                $this->UsuarioHorarioTrabalhoModel
                    ->where('id_usuario', $idUsuario)
                    ->where('turno', $i)
                    ->delete();
            }
        }
        $this->db->trans_complete();

        echo json_encode(['retorno' => 1, 'aviso' => 'Horários de Trabalho editados com sucesso', 'redireciona' => 1, 'pagina' => site_url('funcionario/editar/' . $idUsuario)]);
    }

    //--------------------------------------------------------------------

    public function salvar_integracao(string $idUsuario = null)
    {
        $data = $this->input->post();
        $data['id_usuario'] = $idUsuario;

        $data['data_inicio'] = strToDate($data['data_inicio']);
        if ($data['data_inicio'] === false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo Data de Início não possui uma data válida!']));
        } elseif (empty($data['data_inicio'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo Data de Início não pode ficar vazio!']));
        }
        $data['data_termino'] = strToDate($data['data_termino']);
        if ($data['data_termino'] === false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo Data de Término não possui uma data válida!']));
        } elseif (empty($data['data_termino'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo Data de Término não pode ficar vazio!']));
        }
        if (empty($data['atividades_desenvolvidas'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo Atividaddes Desenvolvidas não pode ficar vazio!']));
        }
        if (empty($data['realizadores'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo Realizadores do Programa não pode ficar vazio!']));
        }

        $row = $this->db
            ->select('id')
            ->get_where('usuarios_integracoes', ['id' => $idUsuario])
            ->row();

        if (isset($row->id)) {
            $retorno = $this->db->update('usuarios_integracoes', $data, ['id' => $row->id]);
        } else {
            $retorno = $this->db->insert('usuarios_integracoes', $data);
        }

        if (!$retorno) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar Programa de Integração, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Programa de Integração editado com sucesso', 'redireciona' => 1, 'pagina' => site_url('funcionario/editar/' . $idUsuario)]);
    }

    //--------------------------------------------------------------------

    public function importar_funcionario()
    {
        $this->load->model('usuario_model', 'UsuarioModel');

        $data = [
            'niveisAcesso' => $this->UsuarioModel::NIVEIS_ACESSO,
            'tiposVinculo' => $this->UsuarioModel::TIPOS_VINCULO,
        ];

        $this->load->view('importar_funcionario', $data);
    }

    //--------------------------------------------------------------------

    public function baixar_modelo_importacao()
    {
        $this->load->library('phpSpreadsheet');

        $this->phpspreadsheet->sheet->setCellValue('A1', 'Funcionário');
        $this->phpspreadsheet->sheet->setCellValue('B1', 'Data de nascimento');
        $this->phpspreadsheet->sheet->setCellValue('C1', 'Sexo');
        $this->phpspreadsheet->sheet->setCellValue('D1', 'Cargo');
        $this->phpspreadsheet->sheet->setCellValue('E1', 'Função');
        $this->phpspreadsheet->sheet->setCellValue('F1', 'RG');
        $this->phpspreadsheet->sheet->setCellValue('G1', 'CPF');
        $this->phpspreadsheet->sheet->setCellValue('H1', 'CNPJ');
        $this->phpspreadsheet->sheet->setCellValue('I1', 'PIS');
        $this->phpspreadsheet->sheet->setCellValue('J1', 'CEP');
        $this->phpspreadsheet->sheet->setCellValue('K1', 'Endereço');
        $this->phpspreadsheet->sheet->setCellValue('L1', 'Número');
        $this->phpspreadsheet->sheet->setCellValue('M1', 'Bairro');
        $this->phpspreadsheet->sheet->setCellValue('N1', 'Cidade');
        $this->phpspreadsheet->sheet->setCellValue('O1', 'Estado');
        $this->phpspreadsheet->sheet->setCellValue('P1', 'Telefone');
        $this->phpspreadsheet->sheet->setCellValue('Q1', 'Email');
        $this->phpspreadsheet->sheet->setCellValue('R1', 'Senha');
        $this->phpspreadsheet->sheet->setCellValue('S1', 'Contrato');
        $this->phpspreadsheet->sheet->setCellValue('T1', 'Centro de custo');
        $this->phpspreadsheet->sheet->setCellValue('U1', 'Tipo de vínculo');
        $this->phpspreadsheet->sheet->setCellValue('V1', 'Departamento');
        $this->phpspreadsheet->sheet->setCellValue('W1', 'Área/cliente');
        $this->phpspreadsheet->sheet->setCellValue('X1', 'Setor/unidade');
        $this->phpspreadsheet->sheet->setCellValue('Y1', 'Nome da mãe');
        $this->phpspreadsheet->sheet->setCellValue('Z1', 'Nome do pai');
        $this->phpspreadsheet->sheet->setCellValue('AA1', 'Município');
        $this->phpspreadsheet->sheet->setCellValue('AB1', 'Local de trabalho');
        $this->phpspreadsheet->sheet->setCellValue('AC1', 'Matrícula');
        $this->phpspreadsheet->sheet->setCellValue('AD1', 'Nível de acesso');
        $this->phpspreadsheet->sheet->setCellValue('AE1', 'Data de admissão');
        $this->phpspreadsheet->sheet->setCellValue('AF1', 'Status');

        $styleArray = [
            'font' => [
                'color' => [
                    'rgb' => '000000',
                ],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'rotation' => 90,
                'startColor' => [
                    'rgb' => 'ffff00',
                ],
            ],
        ];

        $this->phpspreadsheet->sheet->getStyle('A1:AF1')->applyFromArray($styleArray);
        foreach (range('A', 'AF') as $col) {
            $this->phpspreadsheet->sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $this->phpspreadsheet->sheet->getStyle('B2')
            ->getNumberFormat()
            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY);

        $this->phpspreadsheet->sheet->getStyle('AE2')
            ->getNumberFormat()
            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="RhSuite - Modelo de Importação de Funcionários.xlsx"');

        $this->phpspreadsheet->writer->save('php://output');
    }

    //--------------------------------------------------------------------

    public function importar_csv()
    {
        header('Content-type: text/json; charset=UTF-8');

        if (!(isset($_FILES) && !empty($_FILES) && empty($_FILES['arquivo']['error']))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro no envio do arquivo. Por favor, tente mais tarde', 'redireciona' => 0, 'pagina' => '']));
        }

        $config = [
            'upload_path' => './arquivos/csv/',
            'file_name' => utf8_decode($_FILES['arquivo']['name']),
            'allowed_types' => '*',
            'overwrite' => true,
        ];

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('arquivo')) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
        }

        $csv = $this->upload->data();
        $handle = fopen($config['upload_path'] . $csv['file_name'], 'r');

        $label = [
            'nome' => 'Funcionário',
            'data_nascimento' => 'Data de nascimento',
            'sexo' => 'Sexo',
            'cargo' => 'Cargo',
            'funcao' => 'Função',
            'rg' => 'RG',
            'cpf' => 'CPF',
            'cnpj' => 'CNPJ',
            'pis' => 'PIS',
            'cep' => 'CEP',
            'endereco' => 'Endereço',
            'numero' => 'Número',
            'bairro' => 'Bairro',
            'id_cidade' => 'Cidade',
            'id_estado' => 'Estado',
            'telefone' => 'Telefone',
            'email' => 'Email',
            'senha' => 'Senha',
            'contrato' => 'Contrato',
            'centro_custo' => 'Centro de custo',
            'tipo_vinculo' => 'Tipo de vínculo',
            'depto' => 'Departamento',
            'area' => 'Área',
            'setor' => 'Setor',
            'nome_mae' => 'Nome da mãe',
            'nome_pai' => 'Nome do pai',
            'municipio' => 'Município',
            'local_trabalho' => 'Local de trabalho',
            'matricula' => 'Matrícula',
            'nivel_acesso' => 'Nível de acesso',
            'data_admissao' => 'Data de admissão',
            'status' => 'Status',
        ];

        $ordemColunas = array_flip(array_keys($label));

        $this->load->library('form_validation');
        $this->load->library('Auth');

        $this->db->trans_begin();

        $x = 0;
        $validacao = true;
        $html = [];

        $this->load->model('usuario_model', 'UsuarioModel');

        $statusUsuario = array_map('strtolower', $this->UsuarioModel::STATUS);
        $niveisAcesso = array_map('strtolower', $this->UsuarioModel::NIVEIS_ACESSO);
        $tiposVinculo = array_map('strtolower', $this->UsuarioModel::TIPOS_VINCULO);

        $rowsEstados = $this->db
            ->get('estados')
            ->result_array();

        $estados = array_column($rowsEstados, 'estado', 'cod_uf');
        $uf = array_column($rowsEstados, 'uf', 'cod_uf');

        $rowsCidades = $this->db
            ->get('municipios')
            ->result_array();

        $cidades = [];
        foreach ($rowsCidades as $rowCidade) {
            $cidades[$rowCidade['cod_uf']][$rowCidade['cod_mun']] = $rowCidade['municipio'];
        }

        while (($row = fgetcsv($handle, 1850, ';')) !== false) {

            $x++;
            if ($x == 1) {
                if (count(array_filter($row)) == count($label)) {
                    $label = array_combine(array_keys($label), array_filter($row));
                }
                continue;
            }

            $row = array_pad($row, count($label), '');
            if (count(array_filter($row)) == 0) {
                $html[] = 'Linha ' . $x . ': registro não encontrado.<br>';
                continue;
            }

            $telefones = explode('/', $row[$ordemColunas['telefone']]);
            foreach ($telefones as $k => $telefone) {
                $telefones[$k] = trim($telefone);
            }
            $row[$ordemColunas['senha']] = trim($row[$ordemColunas['senha']]);
            $row[$ordemColunas['telefone']] = implode('/', $telefones);
            $row[$ordemColunas['nivel_acesso']] = strtolower($row[$ordemColunas['nivel_acesso']]);
            $row[$ordemColunas['tipo_vinculo']] = strtolower($row[$ordemColunas['tipo_vinculo']]);
            $row[$ordemColunas['status']] = strtolower($row[$ordemColunas['status']]);
            $row[$ordemColunas['cnpj']] = preg_replace('/\D/', '', $row[$ordemColunas['cnpj']]);
            $row[$ordemColunas['cnpj']] = preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $row[$ordemColunas['cnpj']]);
            $row[$ordemColunas['municipio']] = trim($row[$ordemColunas['municipio']]);
            $row[$ordemColunas['contrato']] = trim($row[$ordemColunas['contrato']]);
            $row[$ordemColunas['centro_custo']] = trim($row[$ordemColunas['centro_custo']]);

            $idEstado = $row[$ordemColunas['id_estado']];
            $row[$ordemColunas['id_estado']] = array_search($idEstado, $uf);
            if (empty($row[$ordemColunas['id_estado']])) {
                $row[$ordemColunas['id_estado']] = array_search($idEstado, $estados);
            }
            $row[$ordemColunas['id_cidade']] = array_search($row[$ordemColunas['id_cidade']], $cidades[$row[$ordemColunas['id_estado']]] ?? []);

            $row[$ordemColunas['nivel_acesso']] = array_search($row[$ordemColunas['nivel_acesso']], $niveisAcesso);
            $row[$ordemColunas['status']] = array_search($row[$ordemColunas['status']], $statusUsuario) ?? 1;
            $row[$ordemColunas['tipo_vinculo']] = array_search($row[$ordemColunas['tipo_vinculo']], $tiposVinculo) ?? null;

            $data = [];
            foreach ($ordemColunas as $coluna => $ordem) {
                $data[$coluna] = utf8_encode($row[$ordem]);
            }

            $_POST = $data;
            if ($this->validaCsv($label)) {
                $estrutura = $this->db
                    ->select('a.id AS id_depto, b.id AS id_area, c.id AS id_setor')
                    ->join('empresa_areas b', "b.id_departamento = a.id AND b.nome = '{$data['area']}'", 'left')
                    ->join('empresa_setores c', "c.id_area = b.id AND c.nome = '{$data['setor']}'", 'left')
                    ->where('a.id_empresa', $this->session->userdata('empresa'))
                    ->where('a.nome', $data['depto'])
                    ->get('empresa_departamentos a')
                    ->row();

                $data['id_depto'] = $estrutura->id_depto ?? null;
                $data['id_area'] = $estrutura->id_area ?? null;
                $data['id_setor'] = $estrutura->id_setor ?? null;

                $cargoFuncao = $this->db
                    ->select('a.id AS id_cargo, b.id AS id_funcao')
                    ->join('empresa_funcoes b', "b.id_cargo = b.id AND b.nome = '{$data['funcao']}'", 'left')
                    ->where('a.id_empresa', $this->session->userdata('empresa'))
                    ->where('a.nome', $data['cargo'])
                    ->get('empresa_cargos a')
                    ->row();

                $data['id_cargo'] = $cargoFuncao->id_cargo ?? null;
                $data['id_funcao'] = $cargoFuncao->id_funcao ?? null;

                $data['data_nascimento'] = strToDate($row[$ordemColunas['data_nascimento']]);
                $data['data_admissao'] = strToDate($row[$ordemColunas['data_admissao']]);
                $data['data_cadastro'] = date('Y-m-d H:i:s');
                $data['senha'] = $this->auth->encryptPassword($data['senha']);
                $data['foto'] = 'avatar.jpg';
                $data['token'] = uniqid();

                $data['tipo'] = 'funcionario';
                $data['id_empresa'] = $this->session->userdata('empresa');

                if (in_array($data['tipo_vinculo'], [null, 1])) {
                    $data['cnpj'] = null;
                }

                $this->db->insert('usuarios', $data);
            } else {
                $html[] = $this->form_validation->error_string('Linha ' . $x . ': ');
                $validacao = false;
            }
        }

        fclose($handle);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao salvar a importação', 'redireciona' => 0, 'pagina' => '']));
        }

        $this->db->trans_commit();

        if (!$validacao) {
            $html = implode('<br>', $html);
            exit(json_encode(['retorno' => 0, 'aviso' => utf8_encode('Erro no registro de alguns arquivos: <br>' . $html), 'redireciona' => 0, 'pagina' => '']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Importação de funcionários efetuada com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/funcionarios')]);
    }

    //--------------------------------------------------------------------

    private function validaCsv(array $label): bool
    {
        if ($this->load->is_loaded('form_validation') == false) {
            $this->load->library('form_validation');
        }

        $lang = [
            'required' => 'A coluna %s &eacute; obrigat&oacute;ria.',
            'max_length' => 'A coluna %s n&atilde;o deve conter mais de %s caracteres.',
            'valid_email' => 'A coluna %s deve conter um endere&ccedil;o de e-mail v&aacute;lido.',
            'is_unique' => 'A coluna %s cont&eacute;m dado j&aacute; cadastrado em outro usu&aacute;rio.',
            'valid_date' => 'A coluna %s deve conter uma data v&aacute;lida.',
            'regex_match' => 'A coluna %s n&atilde;o est&aacute; no formato correto.',
        ];

        $this->form_validation->set_message($lang);

        if ($this->load->is_loaded('UsuarioModel') == false) {
            $this->load->model('usuario_model', 'UsuarioModel');
        }

        $niveisAcesso = array_keys($this->UsuarioModel::NIVEIS_ACESSO);

        $config = [
            [
                'field' => 'nome',
                'label' => $label['nome'],
                'rules' => 'required|max_length[255]',
            ],
            [
                'field' => 'email',
                'label' => $label['email'],
                'rules' => 'required|valid_email|is_unique[usuarios.email]|max_length[255]',
            ],
            [
                'field' => 'data_admissao',
                'label' => $label['data_admissao'],
                'rules' => 'valid_date',
            ],
            [
                'field' => 'senha',
                'label' => $label['senha'],
                'rules' => 'required|max_length[32]',
            ],
            [
                'field' => 'depto',
                'label' => $label['depto'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'area',
                'label' => $label['area'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'setor',
                'label' => $label['setor'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'cargo',
                'label' => $label['cargo'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'funcao',
                'label' => $label['funcao'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'telefone',
                'label' => $label['telefone'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'nivel_acesso',
                'label' => $label['nivel_acesso'],
                'rules' => 'regex_match[/^(' . implode('|', $niveisAcesso) . ')$/i]',
            ],
            [
                'field' => 'tipo_vinculo',
                'label' => $label['tipo_vinculo'],
                'rules' => 'integer|max_length[1]',
            ],
            [
                'field' => 'cnpj',
                'label' => $label['cnpj'],
                'rules' => 'regex_match[/^[0-9]{2}\.?[0-9]{3}\.?[0-9]{3}\/?[0-9]{4}\-?[0-9]{2}$/]',
            ],
            [
                'field' => 'cep',
                'label' => $label['cep'],
                'rules' => 'regex_match[/^[0-9]{5}\-?[0-9]{3}$/]',
            ],
            [
                'field' => 'endereco',
                'label' => $label['endereco'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'numero',
                'label' => $label['numero'],
                'rules' => 'is_natural_no_zero|max_length[11]',
            ],
            [
                'field' => 'bairro',
                'label' => $label['bairro'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'id_cidade',
                'label' => $label['id_cidade'],
                'rules' => 'is_natural_no_zero|max_length[11]',
            ],
            [
                'field' => 'id_estado',
                'label' => $label['id_estado'],
                'rules' => 'is_natural_no_zero|max_length[11]',
            ],
            [
                'field' => 'municipio',
                'label' => $label['municipio'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'local_trabalho',
                'label' => $label['local_trabalho'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'contrato',
                'label' => $label['contrato'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'centro_custo',
                'label' => $label['centro_custo'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'sexo',
                'label' => $label['sexo'],
                'rules' => 'regex_match[/^(M|F)$/i]',
            ],
            [
                'field' => 'data_nascimento',
                'label' => $label['data_nascimento'],
                'rules' => 'valid_date',
            ],
        ];

        $this->form_validation->set_rules($config);

        return $this->form_validation->run();
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $get = $this->input->get();

        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $qb = $this->db
            ->select("contrato, nome, matricula, DATE_FORMAT(data_admissao, '%d/%m/%Y') AS data_admissao", false)
            ->select("CONCAT_WS('/', depto, area, setor) AS estrutura", false)
            ->select("CONCAT_WS('/', cargo, funcao) AS cargo_funcao", false)
            ->where('id_empresa', $this->session->userdata('empresa'));
        if (isset($get['busca'])) {
            $qb->like('nome', $get['busca'])
                ->or_like('email', $get['busca']);
        }
        if (isset($get['pdi'])) {
            $qb->where_in('id', "(select id_usuario from pdi where status = {$get['pdi']})");
        }
        if (isset($get['status'])) {
            $qb->where('status', $get['status']);
        }
        if (isset($get['depto'])) {
            $qb->where('depto', $get['depto']);
        }
        if (isset($get['area'])) {
            $qb->where('area', $get['area']);
        }
        if (isset($get['setor'])) {
            $qb->where('setor', $get['setor']);
        }
        if (isset($get['cargo'])) {
            $qb->where('cargo', $get['cargo']);
        }
        if (isset($get['funcao'])) {
            $qb->where('funcao', $get['funcao']);
        }
        if (isset($get['contrato'])) {
            $qb->where('contrato', $get['contrato']);
        }
        if (isset($get['tipo_vinculo'])) {
            $qb->where('tipo_vinculo', $get['tipo_vinculo']);
        }
        $data['colaboradores'] = $qb
            ->get('usuarios')
            ->result();

        $this->load->library('m_pdf');

        $stylesheet = '#table thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 4px; vertical-align: top; } ';

        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('funcionarios_pdf', $data, true));

        $this->m_pdf->pdf->Output('Colaboradores.pdf', 'D');
    }
}
