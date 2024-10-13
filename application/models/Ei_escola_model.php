<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_escola_model extends MY_Model
{
    protected $table = 'ei_escolas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[100]',
        'id_diretoria' => 'required|is_natural_no_zero|max_length[11]',
        'codigo' => 'integer|max_length[4]',
        'endereco' => 'max_length[255]',
        'numero' => 'integer|max_length[11]',
        'complemento' => 'max_length[255]',
        'bairro' => 'max_length[50]',
        'municipio' => 'required|max_length[100]',
        'id_estado' => 'is_natural_no_zero|max_length[11]',
        'telefone' => 'max_length[30]',
        'telefone_contato' => 'max_length[30]',
        'email' => 'max_length[255]',
        'cep' => 'max_length[20]',
        'geolocalizacao_1' => 'max_length[30]',
        'geolocalizacao_2' => 'max_length[30]',
        'pessoas_contato' => 'max_length[4294967295]',
        'periodo_manha' => 'integer|max_length[1]',
        'periodo_tarde' => 'integer|max_length[1]',
        'periodo_noite' => 'integer|max_length[1]',
        'nome_diretor' => 'max_length[255]',
        'email_diretor' => 'valid_email|max_length[255]',
        'nome_coordenador' => 'max_length[255]',
        'email_coordenador' => 'valid_email|max_length[255]',
        'nome_administrativo' => 'max_length[255]',
        'email_administrativo' => 'valid_email|max_length[255]',
        'unidade_apoio_1' => 'max_length[100]',
        'codigo_apoio_1' => 'integer|max_length[4]',
        'unidade_apoio_2' => 'max_length[100]',
        'codigo_apoio_2' => 'integer|max_length[4]',
        'unidade_apoio_3' => 'max_length[100]',
        'codigo_apoio_3' => 'integer|max_length[4]',
    ];

    //--------------------------------------------------------------------

}
