<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Geolocalizacao_model extends MY_Model
{
    protected $table = 'geolocalizacoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'local' => 'max_length[255]',
        'endereco' => 'max_length[255]',
        'numero' => 'is_natural_no_zero|max_length[11]',
        'bairro' => 'max_length[255]',
        'id_cidade' => 'is_natural_no_zero|max_length[11]',
        'id_estado' => 'is_natural_no_zero|max_length[11]',
        'latitude' => 'max_length[10]',
        'longitude' => 'max_length[10]',
        'email' => 'valid_email|max_length[255]',
        'usuario' => 'max_length[255]',
        'senha' => 'max_length[255]',
        'ativo' => 'exact_length[1]',
    ];

    //--------------------------------------------------------------------

}
