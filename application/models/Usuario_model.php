<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Usuario_model extends MY_Model
{
    protected $table = 'usuarios';
    protected $createdField = 'data_cadastro';
    protected $updatedField = 'data_editado';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'is_natural_no_zero|max_length[11]',
        'tipo' => 'required|max_length[20]',
        'url' => 'required|max_length[255]',
        'nome' => 'required|max_length[255]',
        'data_nascimento' => 'valid_date',
        'sexo' => 'max_length[1]',
        'depto' => 'max_length[255]',
        'area' => 'max_length[255]',
        'setor' => 'max_length[255]',
        'cargo' => 'max_length[255]',
        'funcao' => 'max_length[255]',
        'municipio' => 'max_length[255]',
        'local_trabalho' => 'max_length[255]',
        'id_depto' => 'is_natural_no_zero|max_length[11]',
        'id_area' => 'is_natural_no_zero|max_length[11]',
        'id_setor' => 'is_natural_no_zero|max_length[11]',
        'id_cargo' => 'is_natural_no_zero|max_length[11]',
        'id_funcao' => 'is_natural_no_zero|max_length[11]',
        'foto' => 'required|max_length[255]',
        'foto_descricao' => 'max_length[255]',
        'cabecalho' => 'max_length[65535]',
        'imagem_inicial' => 'required|max_length[65535]',
        'tipo_tela_inicial' => 'required|numeric|max_length[1]',
        'pagina_inicial' => 'max_length[255]',
        'recolher_menu' => 'is_natural_no_zero|exact_length[1]',
        'imagem_fundo' => 'max_length[65535]',
        'video_fundo' => 'max_length[65535]',
        'assinatura_digital' => 'max_length[65535]',
        'tipo_vinculo' => 'integer|max_length[1]',
        'rg' => 'max_length[13]',
        'cpf' => 'max_length[14]',
        'cnpj' => 'max_length[18]',
        'pis' => 'max_length[14]',
        'razao_social' => 'max_length[255]',
        'nome_fantasia' => 'max_length[255]',
        'nome_mae' => 'max_length[255]',
        'nome_pai' => 'max_length[255]',
        'endereco' => 'max_length[255]',
        'numero' => 'is_natural_no_zero|max_length[11]',
        'complemento' => 'max_length[255]',
        'bairro' => 'max_length[255]',
        'id_cidade' => 'is_natural_no_zero|max_length[11]',
        'id_estado' => 'is_natural_no_zero|max_length[11]',
        'cep' => 'max_length[9]',
        'telefone' => 'max_length[255]',
        'email' => 'required|max_length[255]',
        'senha' => 'required|max_length[32]',
        'token' => 'required|max_length[255]',
        'email_anterior' => 'max_length[255]',
        'endereco_ip1' => 'valid_ip',
        'endereco_ip2' => 'valid_ip',
        'geolocalizacao_1' => 'max_length[30]',
        'geolocalizacao_2' => 'max_length[30]',
        'matricula' => 'max_length[255]',
        'codigo_pj' => 'max_length[10]',
        'contrato' => 'max_length[255]',
        'centro_custo' => 'max_length[255]',
        'nome_banco' => 'max_length[255]',
        'agencia_bancaria' => 'max_length[255]',
        'conta_bancaria' => 'max_length[255]',
        'tipo_conta_bancaria' => 'in_list[C,P]',
        'operacao_conta_bancaria' => 'max_length[200]',
        'pessoa_conta_bancaria' => 'in_list[F,J]',
        'nome_cartao' => 'max_length[200]',
        'chave_pix' => 'max_length[255]',
        'valor_vt' => 'max_length[200]',
        'data_cadastro' => 'required|valid_datetime',
        'data_editado' => 'valid_datetime',
        'data_admissao' => 'valid_datetime',
        'data_demissao' => 'valid_date',
        'tipo_demissao' => 'integer|max_length[11]',
        'observacoes_demissao' => 'max_length[4294967295]',
        'nivel_acesso' => 'required|integer|max_length[11]',
        'hash_acesso' => 'max_length[4294967295]',
        'max_colaboradores' => 'integer|max_length[11]',
        'observacoes_historico' => 'max_length[4294967295]',
        'observacoes_avaliacao_exp' => 'max_length[4294967295]',
        'status' => 'integer|max_length[2]',
        'saldo_apontamentos' => 'valid_time',
        'data_hora_ultimo_apontamento' => 'valid_datetime',
        'banco_horas_icom' => 'max_length[10]',
        'banco_horas_icom_2' => 'max_length[10]',
        'visualizacao_pilula_conhecimento' => 'numeric|max_length[1]',
        'visualizacao_rodape' => 'numeric|max_length[1]',
    ];
    protected $beforeInsert = ['encriptarSenha', 'gerarToken'];
    protected $beforeUpdate = ['encriptarSenha'];

    protected $uploadConfig = [
        'foto' => ['upload_path' => './imagens/usuarios/', 'allowed_types' => 'gif|jpg|png'],
        'foto_descricao' => ['upload_path' => './imagens/usuarios/', 'allowed_types' => 'gif|jpg|png'],
        'imagem_inicial' => ['upload_path' => './imagens/usuarios/', 'allowed_types' => 'gif|jpg|png'],
        'imagem_fundo' => ['upload_path' => './imagens/usuarios/', 'allowed_types' => 'jpg|png'],
        'video_fundo' => ['upload_path' => './videos/usuarios/', 'allowed_types' => 'mp4'],
        'assinatura_digital' => ['upload_path' => './imagens/usuarios/', 'allowed_types' => 'gif|jpg|png']
    ];

    public const TIPOS = [
        'administrador' => 'administrador',
        'empresa' => 'empresa',
        'funcionario' => 'funcionario',
        'selecionador' => 'selecionador',
    ];
    public const SEXOS = [
        'M' => 'Masculino',
        'F' => 'Feminino',
    ];
    public const TIPOS_TELA_INICIAL = [
        '1' => 'Imagem padrão',
        '2' => 'Vídeo padrão',
        '3' => 'Imagem personalizada',
        '4' => 'Vídeo personalizado',
    ];
    public const TIPOS_CONTA_BANCARIA = [
        'C' => 'Corrente',
        'P' => 'Poupança',
    ];
    public const TIPOS_PESSOA_CONTA_BANCARIA = [
        'F' => 'Pessoa física',
        'J' => 'Pessoa jurídica',
    ];
    public const TIPOS_VINCULO = [
        '1' => 'CLT',
        '2' => 'MEI',
        '7' => 'MEI - Esporádico',
        '3' => 'PJ',
        '4' => 'Autônomo',
        '5' => 'ME',
        '6' => 'LTDA',
        '8' => 'Temporário',
        '9' => 'Cliente',
    ];
    public const TIPOS_DEMISSAO = [
        '1' => 'Demissão sem justa causa',
        '2' => 'Demissão por justa causa',
        '3' => 'Pedido de demissão',
        '4' => 'Término do contrato',
        '5' => 'Rescisão antecipada pelo empregado',
        '6' => 'Rescisão antecipada pelo empregador',
        '7' => 'Desistiu da vaga',
        '8' => 'Rescisão estagiário',
        '9' => 'Rescisão por acordo',
        '10' => 'Distrato temporário',
        '11' => 'Distrato',
        '12' => 'Falecimento',
    ];
    public const NIVEIS_ACESSO = [
        NIVEL_ACESSO_ADMINISTRADOR => 'Administrador',
        NIVEL_ACESSO_PRESIDENTE => 'Presidente',
        NIVEL_ACESSO_DIRETOR => 'Diretor',
        NIVEL_ACESSO_GERENTE => 'Gerente',
        NIVEL_ACESSO_COORDENADOR => 'Coordenador',
        NIVEL_ACESSO_REPRESENTANTE => 'Representante',
        NIVEL_ACESSO_SUPERVISOR => 'Supervisor',
        NIVEL_ACESSO_SUPERVISOR_REQUISITANTE => 'Supervisor requisitante',
        NIVEL_ACESSO_ENCARREGADO => 'Encarregado',
        NIVEL_ACESSO_LIDER => 'Líder',
        NIVEL_ACESSO_COLABORADOR_CLT => 'Colaborador CLT',
        NIVEL_ACESSO_COLABORADOR_MEI => 'Colaborador MEI',
        NIVEL_ACESSO_COLABORADOR_ME => 'Colaborador ME',
        NIVEL_ACESSO_COLABORADOR_PJ => 'Colaborador PJ',
        NIVEL_ACESSO_COLABORADOR_LTDA => 'Colaborador LTDA',
        NIVEL_ACESSO_CUIDADOR_COMUNITARIO => 'Cuidador Comunitário',
        NIVEL_ACESSO_GESTOR => 'Gestor',
        NIVEL_ACESSO_MULTIPLICADOR => 'Multiplicador',
        NIVEL_ACESSO_SELECIONADOR => 'Selecionador',
        NIVEL_ACESSO_CLIENTE_NIVEL_0 => 'Cliente Nível 0',
        NIVEL_ACESSO_CLIENTE_NIVEL_1 => 'Cliente Nível 1',
        NIVEL_ACESSO_CLIENTE_NIVEL_2 => 'Cliente Nível 2',
        NIVEL_ACESSO_VISTORIADOR => 'Vistoriador',
        NIVEL_ACESSO_AUTONOMO => 'Autônomo',
        NIVEL_ACESSO_FORNECEDOR => 'Fornecedor',
        NIVEL_ACESSO_PACIENTE => 'Paciente',
    ];
    public const STATUS = [
        USUARIO_ATIVO => 'Ativo',
        USUARIO_ATIVAR => 'Ativar',
        USUARIO_INATIVO => 'Inativo',
        USUARIO_EM_EXPERIENCIA => 'Em experiência',
        USUARIO_EM_DESLIGAMENTO => 'Em desligamento',
        USUARIO_DESLIGADO => 'Desligado',
        USUARIO_AFASTADO_MATERNIDADE => 'Afastado (maternidade)',
        USUARIO_AFASTADO_APOSENTADORIA => 'Afastado (aposentadoria/invalidez)',
        USUARIO_AFASTADO_INSS => 'Afastado (auxílio doença - INSS)',
        USUARIO_AFASTADO_ATESTADO => 'Afastado (auxílio doença - atestado)',
        USUARIO_AFASTADO_ACIDENTE => 'Afastado (acidente)',
        USUARIO_DESISTIU_VAGA => 'Desistiu da vaga',
        USUARIO_DISTRATO_TEMPORARIO => 'Distrato temporário',
        USUARIO_DISTRATO => 'Distrato',
    ];
    public const STATUS_EMPRESA = [
        '1' => 'Ativa',
        '0' => 'Bloqueada',
    ];

    //--------------------------------------------------------------------

    protected function encriptarSenha($data)
    {
        if (array_key_exists('senha', $data['data'] ?? []) === false) {
            return $data;
        }

        if (strlen($data['data']['senha']) > 0) {
            if ($this->load->is_loaded('Auth') == false) {
                $this->load->library('Auth');
            }

            $data['data']['senha'] = $this->auth->encryptPassword($data['data']['senha']);
        } else {
            unset($data['data']['senha']);
        }

        return $data;
    }

    //--------------------------------------------------------------------

    protected function gerarToken($data)
    {
        if (array_key_exists('data', $data) == false) {
            return $data;
        }

        $data['data']['token'] = uniqid();

        return $data;
    }

}
