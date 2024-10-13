<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_usuario_model extends MY_Model
{
    protected $table = 'recrutamento_usuarios';
    protected $createdField = 'data_inscricao';
    protected $updatedField = 'data_edicao';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'data_nascimento' => 'valid_date',
        'sexo' => 'max_length[1]',
        'estado_civil' => 'integer|max_length[11]',
        'nome_mae' => 'max_length[255]',
        'nome_pai' => 'max_length[255]',
        'cpf' => 'max_length[14]',
        'rg' => 'max_length[13]',
        'pis' => 'max_length[14]',
        'logradouro' => 'max_length[255]',
        'numero' => 'integer|max_length[11]',
        'complemento' => 'max_length[255]',
        'bairro' => 'max_length[50]',
        'cidade' => 'integer|max_length[11]',
        'estado' => 'integer|max_length[2]',
        'cep' => 'max_length[9]',
        'escolaridade' => 'integer|max_length[11]',
        'deficiencia' => 'integer|max_length[11]',
        'foto' => 'max_length[255]',
        'telefone' => 'required|max_length[255]',
        'email' => 'max_length[255]',
        'senha' => 'max_length[32]',
        'token' => 'required|max_length[255]',
        'data_inscricao' => 'valid_datetime',
        'fonte_contratacao' => 'max_length[30]',
        'resumo_cv' => 'max_length[4294967295]',
        'data_edicao' => 'valid_datetime',
        'nivel_acesso' => 'required|exact_length[1]',
        'observacoes' => 'max_length[4294967295]',
        'arquivo_curriculo' => 'max_length[255]',
        'arquivo_laudo_medico' => 'max_length[255]',
        'status' => 'required|exact_length[1]',
        'status_aceite' => 'integer|exact_length[1]',
        'data_hora_aceite' => 'valid_datetime',
    ];

    public const SEXOS = [
        'M' => 'Masculino',
        'F' => 'Feminino',
    ];
    public const ESTADOS_CIVIS = [
        '1' => 'Solteiro(a)',
        '2' => 'Casado(a)',
        '3' => 'Desquitado(a)',
        '4' => 'Divorciado(a)',
        '5' => 'Viúvo(a)',
        '6' => 'Outro',
    ];
    public const STATUS = [
        'A' => 'Ativo',
        'E' => 'Excluído',
        'F' => 'Formação acadêmica pendente',
        'H' => 'Histórico profissional pendente',
        'O' => 'Objetivo profissional pendente',
        'D' => 'Documentação pendente',
    ];
    public const NIVEIS_ACESSO = [
        'C' => 'Candidato interno',
        'E' => 'Candidato externo',
    ];

    //--------------------------------------------------------------------

}
