<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_adl_model extends MY_Model
{
    protected $table = 'analise_adl';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'data' => 'required|valid_date',
        'tipo' => 'required|in_list[P,U]',
        'descricao' => 'max_length[65535]',
    ];

    public const TIPOS = [
        'P' => 'Produto',
        'U' => 'Portifólio',
    ];
    public const TIPOS_POR_EXTENSO = [
        'P' => 'Produtos',
        'U' => 'Unidade estratégica de negócios',
    ];

    //--------------------------------------------------------------------

}
