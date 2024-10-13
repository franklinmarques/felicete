<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_telefone_emergencial_model extends MY_Model
{
    protected $table = 'icom_sp_telefones_emergenciais';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome_servico' => 'required|max_length[255]',
        'id_estado' => 'required|is_natural_no_zero|max_length[11]',
        'id_municipio' => 'required|is_natural_no_zero|max_length[11]',
        'localidade' => 'required|max_length[50]',
        'codigo_numerico' => 'required|is_natural_no_zero|max_length[2]',
        'nome_prestadora' => 'required|max_length[255]',
        'codigo_tridigito' => 'required|is_natural_no_zero|max_length[3]',
        'telefone_1' => 'required|max_length[255]',
        'telefone_alternativo_1' => 'max_length[255]',
        'telefone_alternativo_2' => 'max_length[255]',
    ];

    //--------------------------------------------------------------------

}
